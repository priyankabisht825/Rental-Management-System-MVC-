<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../config/database.php';

/**
 * PropertyModel — database queries for all public-facing property pages.
 */
class PropertyModel
{
    private PDO $db;
    private bool $hasMigration;   // true if migration_dynamic.sql has been run

    public function __construct()
    {
        $this->db           = DB::connect();
        $this->hasMigration = $this->checkMigration();
        $this->ensureWishlistTable();
    }

    /** Check if migration columns exist */
    private function checkMigration(): bool
    {
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM properties LIKE 'beds'");
            return $stmt->rowCount() > 0;
        } catch (Throwable) {
            return false;
        }
    }

    // GRID LISTING  (search / filter / sort / pagination)
    

    public function listing(array $filters = []): array
    {
        $page    = max(1, (int) ($filters['page']    ?? 1));
        $perPage = max(1, min(24, (int) ($filters['per_page'] ?? 9)));
        $offset  = ($page - 1) * $perPage;

        [$where, $params] = $this->buildWhere($filters);
        $sort = $this->resolveSort($filters['sort'] ?? '');

        // Extra columns only when migration has run
        $extraCols = $this->hasMigration
            ? "p.property_type,
               p.listing_status,
               p.beds,
               p.baths,
               p.area_sqft,"
            : "'Property'       AS property_type,
               'For Rent'       AS listing_status,
               2                AS beds,
               1                AS baths,
               900              AS area_sqft,";

        // GROUP BY — migration columns bhi include karo
        $groupByCols = "p.property_id, p.title, p.description, p.price_per_night,
                        p.is_active, p.created_at,
                        l.city, l.state, l.country, pi.image_url";

        if ($this->hasMigration) {
            $groupByCols .= ", p.property_type, p.listing_status, p.beds, p.baths, p.area_sqft";
        }

        $countSql = "SELECT COUNT(DISTINCT p.property_id)
                     FROM properties p
                     LEFT JOIN locations l ON l.location_id = p.location_id
                     $where";

        $total = (int) $this->scalar($countSql, $params);

        $dataSql = "SELECT
                        p.property_id,
                        p.title,
                        p.description,
                        p.price_per_night,
                        $extraCols
                        p.is_active,
                        p.created_at,
                        l.city,
                        l.state,
                        l.country,
                        COALESCE(pi.image_url, '')             AS image_url,
                        COALESCE(ROUND(AVG(r.rating),1), 0)   AS avg_rating,
                        COUNT(DISTINCT r.review_id)            AS review_count
                    FROM properties p
                    LEFT JOIN locations l  ON l.location_id  = p.location_id
                    LEFT JOIN property_images pi
                           ON pi.property_id = p.property_id AND pi.is_primary = 1
                    LEFT JOIN reviews r    ON r.property_id  = p.property_id
                    $where
                    GROUP BY $groupByCols
                    ORDER BY $sort
                    LIMIT :limit OFFSET :offset";

        $dataParams           = $params;
        $dataParams['limit']  = $perPage;
        $dataParams['offset'] = $offset;

        $rows = $this->rows($dataSql, $dataParams);

        return [
            'properties'  => array_map([$this, 'formatRow'], $rows),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => (int) ceil($total / max(1, $perPage)),
            'filters'     => $filters,
        ];
    }

    public function markWishlistFlags(array $properties, int $userId): array
    {
        if ($userId <= 0 || empty($properties)) {
            return array_map(static function (array $property): array {
                $property['is_wishlisted'] = false;
                return $property;
            }, $properties);
        }

        $ids = array_values(array_filter(array_map(
            static fn(array $property): int => (int)($property['id'] ?? $property['property_id'] ?? 0),
            $properties
        )));
        if (empty($ids)) {
            return $properties;
        }

        $saved = array_flip($this->getWishlistPropertyIds($userId, $ids));
        return array_map(static function (array $property) use ($saved): array {
            $id = (int)($property['id'] ?? $property['property_id'] ?? 0);
            $property['is_wishlisted'] = isset($saved[$id]);
            return $property;
        }, $properties);
    }

    public function isWishlisted(int $userId, int $propertyId): bool
    {
        if ($userId <= 0 || $propertyId <= 0) {
            return false;
        }

        return (bool)$this->scalar(
            'SELECT COUNT(*)
             FROM wishlists
             WHERE user_id = :user_id AND property_id = :property_id',
            ['user_id' => $userId, 'property_id' => $propertyId]
        );
    }

    public function toggleWishlist(int $userId, int $propertyId): bool
    {
        if ($userId <= 0 || $propertyId <= 0) {
            return false;
        }

        if ($this->isWishlisted($userId, $propertyId)) {
            $stmt = $this->db->prepare(
                'DELETE FROM wishlists
                 WHERE user_id = :user_id AND property_id = :property_id'
            );
            $stmt->execute([':user_id' => $userId, ':property_id' => $propertyId]);
            return false;
        }

        $stmt = $this->db->prepare(
            'INSERT IGNORE INTO wishlists (user_id, property_id)
             VALUES (:user_id, :property_id)'
        );
        $stmt->execute([':user_id' => $userId, ':property_id' => $propertyId]);
        return true;
    }

    public function wishlistProperties(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        $extraCols = $this->hasMigration
            ? "p.property_type,
               p.listing_status,
               p.beds,
               p.baths,
               p.area_sqft,"
            : "'Property' AS property_type,
               'For Rent' AS listing_status,
               2 AS beds,
               1 AS baths,
               900 AS area_sqft,";

        $rows = $this->rows(
            "SELECT
                p.property_id,
                p.title,
                p.description,
                p.price_per_night,
                $extraCols
                p.is_active,
                p.created_at,
                l.city,
                l.state,
                l.country,
                COALESCE(pi.image_url, '') AS image_url,
                COALESCE(ROUND(AVG(r.rating),1), 0) AS avg_rating,
                COUNT(DISTINCT r.review_id) AS review_count,
                w.created_at AS saved_at
             FROM wishlists w
             INNER JOIN properties p ON p.property_id = w.property_id
             LEFT JOIN locations l ON l.location_id = p.location_id
             LEFT JOIN property_images pi
                    ON pi.property_id = p.property_id AND pi.is_primary = 1
             LEFT JOIN reviews r ON r.property_id = p.property_id
             WHERE w.user_id = :user_id AND p.is_active = 1
             GROUP BY p.property_id, p.title, p.description, p.price_per_night,
                      p.is_active, p.created_at, l.city, l.state, l.country,
                      pi.image_url, w.created_at" . ($this->hasMigration ? ", p.property_type, p.listing_status, p.beds, p.baths, p.area_sqft" : '') . "
             ORDER BY w.created_at DESC",
            ['user_id' => $userId]
        );

        $properties = array_map([$this, 'formatRow'], $rows);
        return $this->markWishlistFlags($properties, $userId);
    }

    /** Distinct cities for filter dropdown */
    public function locationOptions(): array
    {
        $rows = $this->rows(
            "SELECT DISTINCT l.city, l.state
             FROM locations l
             INNER JOIN properties p ON p.location_id = l.location_id
             WHERE p.is_active = 1
             ORDER BY l.city"
        );
        return array_map(fn($r) => trim($r['city'] . ', ' . $r['state']), $rows);
    }

    /** Distinct property types — DB se fetch karo, fallback hardcoded list */
    public function typeOptions(): array
    {
        // Pehle DB se try karo
        if ($this->hasMigration) {
            try {
                $rows = $this->rows(
                    "SELECT DISTINCT property_type
                     FROM properties
                     WHERE is_active = 1 AND property_type IS NOT NULL AND property_type != ''
                     ORDER BY property_type"
                );
                $dbTypes = array_column($rows, 'property_type');
                if (!empty($dbTypes)) return $dbTypes;
            } catch (Throwable) {}
        }

        // Fallback — submit form ke saath match karta hardcoded list
        return ['Villa', 'Apartment', 'Family House', 'Studio', 'Penthouse', 'Condo'];
    }

    // ─────────────────────────────────────────────
    // PROPERTY DETAIL
    // ─────────────────────────────────────────────

    public function detail(int $id): ?array
    {
        $extraCols = $this->hasMigration
            ? "p.property_type,
               p.listing_status,
               p.beds,
               p.baths,
               p.area_sqft,
               p.amenities,"
            : "'Property' AS property_type,
               'For Rent' AS listing_status,
               2          AS beds,
               1          AS baths,
               900        AS area_sqft,
               NULL       AS amenities,";

        // Only join agents table if it exists (requires migration_dynamic.sql)
        $agentCols = $this->tableExists('agents')
            ? "ag.title AS agent_title, ag.photo_url AS agent_photo, ag.agent_id,"
            : "'Property Specialist' AS agent_title, NULL AS agent_photo, NULL AS agent_id,";
        $agentJoin = $this->tableExists('agents')
            ? "LEFT JOIN agents ag ON ag.user_id = p.host_id"
            : "";

        // Build GROUP BY — must include all non-aggregate selected columns
        $groupBy = "p.property_id, p.title, p.description, p.price_per_night,
                    p.is_active, p.created_at,
                    l.city, l.state, l.country, l.pincode,
                    u.name, u.email, u.phone";

        if ($this->hasMigration) {
            $groupBy .= ", p.property_type, p.listing_status, p.beds, p.baths, p.area_sqft, p.amenities";
        }

        if ($this->tableExists('agents')) {
            $groupBy .= ", ag.title, ag.photo_url, ag.agent_id";
        }

        $row = $this->row(
            "SELECT
                 p.property_id,
                 p.title,
                 p.description,
                 p.price_per_night,
                 $extraCols
                 p.is_active,
                 p.created_at,
                 l.city,
                 l.state,
                 l.country,
                 l.pincode,
                 u.name          AS host_name,
                 u.email         AS host_email,
                 u.phone         AS host_phone,
                 $agentCols
                 COALESCE(ROUND(AVG(r.rating),1), 0)  AS avg_rating,
                 COUNT(DISTINCT r.review_id)           AS review_count
             FROM properties p
             LEFT JOIN locations l ON l.location_id = p.location_id
             LEFT JOIN users u     ON u.user_id      = p.host_id
             $agentJoin
             LEFT JOIN reviews r   ON r.property_id  = p.property_id
             WHERE p.property_id = :id
             GROUP BY $groupBy",
            ['id' => $id]
        );

        if (!$row) return null;

        // Gallery images
        $images = $this->rows(
            "SELECT image_url, is_primary
             FROM property_images
             WHERE property_id = :id
             ORDER BY is_primary DESC, image_id ASC",
            ['id' => $id]
        );

        // Reviews with reviewer names
        $reviews = $this->rows(
            "SELECT r.rating, r.review_text, r.created_at,
                    u.name AS reviewer_name
             FROM reviews r
             INNER JOIN users u ON u.user_id = r.reviewer_id
             WHERE r.property_id = :id
             ORDER BY r.created_at DESC
             LIMIT 10",
            ['id' => $id]
        );

        // Related properties (similar price)
        $relatedCols = $this->hasMigration ? 'p.listing_status,' : "'For Rent' AS listing_status,";
        $related = $this->rows(
            "SELECT p.property_id, p.title, p.price_per_night,
                    $relatedCols
                    COALESCE(pi.image_url, '') AS image_url,
                    l.city
             FROM properties p
             LEFT JOIN locations l ON l.location_id = p.location_id
             LEFT JOIN property_images pi
                    ON pi.property_id = p.property_id AND pi.is_primary = 1
             WHERE p.is_active = 1 AND p.property_id <> :id
             ORDER BY ABS(p.price_per_night - :price)
             LIMIT 3",
            ['id' => $id, 'price' => (float) $row['price_per_night']]
        );

        // Parse amenities JSON
        $amenities = [];
        if (!empty($row['amenities'])) {
            $decoded   = json_decode((string) $row['amenities'], true);
            $amenities = is_array($decoded) ? $decoded : [];
        }

        return [
            'id'           => (int)    $row['property_id'],
            'title'        => (string) $row['title'],
            'description'  => (string) ($row['description'] ?? ''),
            'price'        => '₹' . number_format((float) $row['price_per_night'], 0),
            'price_raw'    => (float)  $row['price_per_night'],
            'type'         => (string) ($row['property_type']  ?? 'Property'),
            'status'       => (string) ($row['listing_status'] ?? 'For Rent'),
            'beds'         => (int)    ($row['beds']  ?? 2),
            'baths'        => (int)    ($row['baths'] ?? 1),
            'area'         => number_format((int) ($row['area_sqft'] ?? 900)) . ' sqft',
            'amenities'    => $amenities,
            'city'         => (string) ($row['city']    ?? ''),
            'state'        => (string) ($row['state']   ?? ''),
            'country'      => (string) ($row['country'] ?? ''),
            'pincode'      => (string) ($row['pincode'] ?? ''),
            'location'     => trim(implode(', ', array_filter([$row['city'] ?? '', $row['state'] ?? '']))),
            'avg_rating'   => round((float) $row['avg_rating'], 1),
            'review_count' => (int)   $row['review_count'],
            'host_name'    => (string) ($row['host_name']   ?? 'Real Spaces Host'),
            'host_email'   => (string) ($row['host_email']  ?? ''),
            'host_phone'   => (string) ($row['host_phone']  ?? ''),
            'agent_title'  => (string) ($row['agent_title'] ?? 'Property Specialist'),
            'agent_photo'  => (string) ($row['agent_photo'] ?? ''),
            'agent_id'     => $row['agent_id'] ? (int) $row['agent_id'] : null,
            'images'       => array_column($images, 'image_url'),
            'reviews'      => $reviews,
            'related'      => $related,
            'created_at'   => (string) $row['created_at'],
        ];
    }

    // ─────────────────────────────────────────────
    // AGENTS
    // ─────────────────────────────────────────────

    public function agents(string $search = ''): array
    {
        // agents table only exists after migration
        if (!$this->tableExists('agents')) return [];

        $params = [];
        $having = '';
        if ($search !== '') {
            // PDO mein ek named param ek baar — alag naam do
            $having = "HAVING (ag.title LIKE :srch1
                             OR u.name  LIKE :srch2
                             OR u.email LIKE :srch3)";
            $srch = '%' . $search . '%';
            $params['srch1'] = $srch;
            $params['srch2'] = $srch;
            $params['srch3'] = $srch;
        }

        return $this->rows(
            "SELECT ag.agent_id,
                    ag.title,
                    ag.bio,
                    ag.phone,
                    ag.photo_url,
                    ag.expertise,
                    u.name,
                    u.email,
                    COUNT(DISTINCT p.property_id) AS property_count,
                    COALESCE(ROUND(AVG(r.rating),1), 0) AS avg_rating
             FROM agents ag
             INNER JOIN users u      ON u.user_id     = ag.user_id
             LEFT  JOIN properties p ON p.host_id     = ag.user_id AND p.is_active = 1
             LEFT  JOIN reviews r    ON r.property_id = p.property_id
             WHERE ag.is_active = 1
             GROUP BY ag.agent_id, ag.title, ag.bio, ag.phone,
                      ag.photo_url, ag.expertise, u.name, u.email
             $having
             ORDER BY property_count DESC",
            $params
        );
    }

    public function agentDetail(int $agentId): ?array
    {
        if (!$this->tableExists('agents')) return null;

        $agent = $this->row(
            "SELECT ag.agent_id, ag.title, ag.bio, ag.phone, ag.photo_url,
                    ag.expertise, u.name, u.email, u.user_id,
                    COUNT(DISTINCT p.property_id) AS property_count,
                    COALESCE(ROUND(AVG(r.rating),1), 0) AS avg_rating,
                    COUNT(DISTINCT r.review_id)         AS review_count
             FROM agents ag
             INNER JOIN users u      ON u.user_id     = ag.user_id
             LEFT  JOIN properties p ON p.host_id     = ag.user_id AND p.is_active = 1
             LEFT  JOIN reviews r    ON r.property_id = p.property_id
             WHERE ag.agent_id = :id AND ag.is_active = 1
             GROUP BY ag.agent_id, ag.title, ag.bio, ag.phone,
                      ag.photo_url, ag.expertise, u.name, u.email, u.user_id",
            ['id' => $agentId]
        );

        if (!$agent) return null;

        $extraCols = $this->hasMigration
            ? "p.listing_status, p.beds, p.baths, p.area_sqft,"
            : "'For Rent' AS listing_status, 2 AS beds, 1 AS baths, 900 AS area_sqft,";

        $properties = $this->rows(
            "SELECT p.property_id, p.title, p.price_per_night,
                    $extraCols
                    COALESCE(pi.image_url, '') AS image_url,
                    l.city
             FROM properties p
             LEFT JOIN property_images pi
                    ON pi.property_id = p.property_id AND pi.is_primary = 1
             LEFT JOIN locations l ON l.location_id = p.location_id
             WHERE p.host_id = :uid AND p.is_active = 1
             ORDER BY p.created_at DESC",
            ['uid' => (int) $agent['user_id']]
        );

        $expertise = [];
        if (!empty($agent['expertise'])) {
            $decoded   = json_decode((string) $agent['expertise'], true);
            $expertise = is_array($decoded) ? $decoded : [];
        }

        return array_merge($agent, [
            'expertise'      => $expertise,
            'avg_rating'     => round((float) $agent['avg_rating'], 1),
            'property_count' => (int) $agent['property_count'],
            'review_count'   => (int) $agent['review_count'],
            'properties'     => $properties,
        ]);
    }

    // ─────────────────────────────────────────────
    // HOME PAGE
    // ─────────────────────────────────────────────

    public function getRecentProperties(int $limit = 4): array
    {
        return $this->rows(
            "SELECT
                p.property_id,
                p.title,
                p.price_per_night,
                l.city,
                l.state,
                COALESCE(pi.image_url, '')             AS image_url,
                COALESCE(ROUND(AVG(r.rating),1), 0)   AS avg_rating,
                COUNT(DISTINCT r.review_id)            AS review_count
             FROM properties p
             LEFT JOIN locations l ON l.location_id = p.location_id
             LEFT JOIN property_images pi
                    ON pi.property_id = p.property_id AND pi.is_primary = 1
             LEFT JOIN reviews r ON r.property_id = p.property_id
             WHERE p.is_active = 1
             GROUP BY p.property_id, p.title, p.price_per_night, l.city, l.state, pi.image_url
             ORDER BY p.created_at DESC
             LIMIT :lim",
            ['lim' => $limit]
        );
    }

    public function getDestinations(int $limit = 4): array
    {
        return $this->rows(
            "SELECT
                l.city,
                l.state,
                COUNT(p.property_id) AS property_count
             FROM locations l
             INNER JOIN properties p ON p.location_id = l.location_id AND p.is_active = 1
             GROUP BY l.location_id, l.city, l.state
             ORDER BY property_count DESC
             LIMIT :lim",
            ['lim' => $limit]
        );
    }

    public function getHomeStats(): array
    {
        $properties = (int) $this->scalar("SELECT COUNT(*) FROM properties WHERE is_active = 1");
        $locations  = (int) $this->scalar("SELECT COUNT(DISTINCT location_id) FROM properties WHERE is_active = 1");
        $hosts      = (int) $this->scalar("SELECT COUNT(*) FROM user_roles WHERE role = 'host'");
        return compact('properties', 'locations', 'hosts');
    }
public function getSliderImages(int $limit = 5): array
{
    return $this->rows(
        "SELECT
            pi.image_url,
            p.property_id,
            p.title,
            p.price_per_night,
            l.city,
            l.state
         FROM properties p
         LEFT JOIN locations l ON l.location_id = p.location_id
         LEFT JOIN property_images pi ON pi.property_id = p.property_id AND pi.is_primary = 1
         WHERE p.is_active = 1
         ORDER BY p.created_at DESC
         LIMIT :lim",
        ['lim' => $limit]
    );
}

    // ─────────────────────────────────────────────
    // PRIVATE HELPERS
    // ─────────────────────────────────────────────

    private function buildWhere(array $filters): array
    {
        $clauses = ['p.is_active = 1'];
        $params  = [];

        // ── Location filter ──────────────────────────────────────────────
        // locationOptions() "City, State" format return karta hai
        // Agar comma hai toh city aur state alag-alag match karo
        if (!empty($filters['location'])) {
            $locRaw = trim($filters['location']);

            if (str_contains($locRaw, ',')) {
                [$cityPart, $statePart] = array_map('trim', explode(',', $locRaw, 2));
                $clauses[] = "(l.city LIKE :loc_city OR l.state LIKE :loc_state)";
                $params['loc_city']  = '%' . $cityPart . '%';
                $params['loc_state'] = '%' . $statePart . '%';
            } else {
                $loc = '%' . $locRaw . '%';
                $clauses[] = "(l.city LIKE :city1 OR l.state LIKE :city2
                               OR CONCAT(l.city, ', ', l.state) LIKE :city3)";
                $params['city1'] = $loc;
                $params['city2'] = $loc;
                $params['city3'] = $loc;
            }
        }

        // ── Check-in / Check-out availability filter ─────────────────────
        if (!empty($filters['check_in']) && !empty($filters['check_out'])) {
            try {
                $stmt = $this->db->prepare(
                    "SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES
                      WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'property_availability'"
                );
                $stmt->execute();
                $avail = (int) $stmt->fetchColumn() > 0;
            } catch (Throwable $e) {
                $avail = false;
            }
            if ($avail) {
                $clauses[] = "NOT EXISTS (
                    SELECT 1 FROM property_availability pa
                    WHERE pa.property_id = p.property_id
                      AND pa.date >= :check_in
                      AND pa.date < :check_out
                      AND pa.is_available = 0
                )";
                $params['check_in']  = $filters['check_in'];
                $params['check_out'] = $filters['check_out'];
            }
        }

        // ── Migration-dependent filters ───────────────────────────────────
        if ($this->hasMigration) {
            if (!empty($filters['status']) && $filters['status'] !== 'All Status') {
                $clauses[] = 'p.listing_status = :lstatus';
                $params['lstatus'] = $filters['status'];
            }
            if (!empty($filters['beds']) && (int) $filters['beds'] > 0) {
                $clauses[] = 'p.beds >= :beds';
                $params['beds'] = (int) $filters['beds'];
            }
            if (!empty($filters['guests']) && (int) $filters['guests'] > 0) {
                $clauses[] = '(COALESCE(p.beds, 0) * 2) >= :guests';
                $params['guests'] = (int) $filters['guests'];
            }
        }

        // ── Property type filter — migration ho ya na ho ──────────────────
        if (!empty($filters['type']) && $filters['type'] !== 'Any Type') {
            if ($this->hasMigration) {
                $clauses[] = 'p.property_type = :ptype';
            } else {
                // Migration nahi hai — title mein type search karo
                $clauses[] = 'p.title LIKE :ptype';
                $filters['type'] = '%' . $filters['type'] . '%';
            }
            $params['ptype'] = $filters['type'];
        }

        // ── Price range ───────────────────────────────────────────────────
        if (!empty($filters['min_price']) && is_numeric($filters['min_price'])) {
            $clauses[] = 'p.price_per_night >= :min_price';
            $params['min_price'] = (float) $filters['min_price'];
        }
        if (!empty($filters['max_price']) && is_numeric($filters['max_price'])) {
            $clauses[] = 'p.price_per_night <= :max_price';
            $params['max_price'] = (float) $filters['max_price'];
        }

        // ── Keyword search ────────────────────────────────────────────────
        if (!empty($filters['search'])) {
            $srch = '%' . $filters['search'] . '%';
            $clauses[] = '(p.title LIKE :srch1 OR p.description LIKE :srch2
                           OR l.city LIKE :srch3 OR l.state LIKE :srch4)';
            $params['srch1'] = $srch;
            $params['srch2'] = $srch;
            $params['srch3'] = $srch;
            $params['srch4'] = $srch;
        }

        return ['WHERE ' . implode(' AND ', $clauses), $params];
    }

    private function resolveSort(string $sort): string
    {
        return match ($sort) {
            'price_asc'  => 'p.price_per_night ASC',
            'price_desc' => 'p.price_per_night DESC',
            'oldest'     => 'p.created_at ASC',
            default      => 'p.created_at DESC',
        };
    }

    private function formatRow(array $row): array
    {
        $location = trim(implode(', ', array_filter([
            $row['city']  ?? '',
            $row['state'] ?? '',
        ])));

        $status = $row['listing_status'] ?? 'For Rent';

        return [
            'id'           => (int)    $row['property_id'],
            'title'        => (string) $row['title'],
            'type'         => (string) ($row['property_type']  ?? 'Property'),
            'status'       => 'For Rent',
            'price'        => '₹' . number_format((float) $row['price_per_night'], 0),
            'price_suffix' => '/ night',
            'beds'         => (int)    ($row['beds']       ?? 2),
            'baths'        => (int)    ($row['baths']      ?? 1),
            'area'         => number_format((int) ($row['area_sqft'] ?? 900)) . ' sqft',
            'location'     => $location ?: 'Premium Location',
            'image'        => (string) ($row['image_url']   ?? ''),
            'avg_rating'   => round((float) $row['avg_rating'], 1),
            'review_count' => (int)    $row['review_count'],
            'created_at'   => (string) $row['created_at'],
        ];
    }

    private function tableExists(string $table): bool
    {
        try {
            // SHOW TABLES LIKE mein PDO named param kaam nahi karta
            // INFORMATION_SCHEMA se check karo — reliable hai
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES
                  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t"
            );
            $stmt->execute([':t' => $table]);
            return (int) $stmt->fetchColumn() > 0;
        } catch (Throwable) {
            return false;
        }
    }

    private function ensureWishlistTable(): void
    {
        $this->db->exec(
            'CREATE TABLE IF NOT EXISTS wishlists (
                wishlist_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                user_id INT NOT NULL,
                property_id INT NOT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (wishlist_id),
                UNIQUE KEY uq_wishlist_user_property (user_id, property_id),
                INDEX idx_wishlist_user (user_id),
                INDEX idx_wishlist_property (property_id),
                CONSTRAINT fk_wishlists_user
                    FOREIGN KEY (user_id) REFERENCES users(user_id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_wishlists_property
                    FOREIGN KEY (property_id) REFERENCES properties(property_id)
                    ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }

    private function getWishlistPropertyIds(int $userId, array $propertyIds = []): array
    {
        if ($userId <= 0) {
            return [];
        }

        $params = ['user_id' => $userId];
        $filter = '';
        if (!empty($propertyIds)) {
            $placeholders = [];
            foreach (array_values(array_unique($propertyIds)) as $i => $id) {
                $key = 'pid' . $i;
                $placeholders[] = ':' . $key;
                $params[$key] = (int)$id;
            }
            $filter = ' AND property_id IN (' . implode(',', $placeholders) . ')';
        }

        $rows = $this->rows(
            'SELECT property_id
             FROM wishlists
             WHERE user_id = :user_id' . $filter,
            $params
        );

        return array_map(static fn(array $row): int => (int)$row['property_id'], $rows);
    }

    // ─────────────────────────────────────────────
    // PDO WRAPPERS
    // ─────────────────────────────────────────────

    private function rows(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, $this->pdoType($value));
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function row(string $sql, array $params = []): ?array
    {
        $result = $this->rows($sql, $params);
        return $result[0] ?? null;
    }

    private function scalar(string $sql, array $params = []): mixed
    {
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, $this->pdoType($value));
        }
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    private function pdoType(mixed $value): int
    {
        return match (true) {
            is_int($value)  => PDO::PARAM_INT,
            is_bool($value) => PDO::PARAM_BOOL,
            is_null($value) => PDO::PARAM_NULL,
            default         => PDO::PARAM_STR,
        };
    }
}
