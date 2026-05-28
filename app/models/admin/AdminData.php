<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../config/database.php';

class AdminData
{
    private PDO $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }

    /**
     * Page wise data
     */
    public function forPage(string $page): array
    {
        switch ($page) {

            case 'dashboard':
                return $this->dashboard();

            case 'properties':
                $propertyId = (int) ($_GET['property_id'] ?? 0);
                return [
                    'properties' => $this->properties(),
                    'stats'      => $this->propertyStats(),
                    'property_detail' => $propertyId > 0 ? $this->propertyDetail($propertyId) : null,
                ];

            case 'bookings':
                return [
                    'bookings' => $this->bookings(),
                    'stats'    => $this->bookingStats()
                ];

            case 'users':
                $hostId = (int) ($_GET['host_id'] ?? 0);
                return [
                    'hosts'       => $this->users(),
                    'stats'       => $this->userStats(),
                    'host_detail' => $hostId > 0 ? $this->hostDetail($hostId) : null,
                    'message'     => (string) ($_GET['message'] ?? ''),
                ];

            case 'payments':
                return [
                    'payments' => $this->payments(),
                    'stats'    => $this->paymentStats()
                ];

            case 'reviews':
                return [
                    'reviews' => $this->reviews(),
                    'stats'   => $this->reviewStats()
                ];

            case 'settings':
                return $this->settingsData();

            default:
                return [];
        }
    }

    /**
     * Dashboard
     */
    private function dashboard(): array
    {
        return [

            'stats' => [

                'revenue' => (float) $this->value(
                    "SELECT COALESCE(SUM(amount),0)
                     FROM payments
                     WHERE status='success'"
                ),

                'month_revenue' => (float) $this->value(
                    "SELECT COALESCE(SUM(amount),0)
                     FROM payments
                     WHERE paid_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
                ),

                'active_bookings' => (int) $this->value(
                    "SELECT COUNT(*)
                     FROM bookings
                     WHERE status IN ('pending','confirmed')"
                ),

                'completed_bookings' => (int) $this->value(
                    "SELECT COUNT(*)
                     FROM bookings
                     WHERE status='completed'"
                ),

                'new_users' => (int) $this->value(
                    "SELECT COUNT(*)
                     FROM users
                     WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
                ),

                'properties' => (int) $this->value(
                    "SELECT COUNT(*)
                     FROM properties"
                ),

                'pending_hosts' => (int) $this->value(
                    "SELECT COUNT(*)
                     FROM users
                     WHERE host_status='pending'"
                ),

                'avg_rating' => (float) $this->value(
                    "SELECT COALESCE(AVG(rating),0)
                     FROM reviews"
                ),
            ],

            'recent_bookings' => $this->bookings(5)
        ];
    }

    /**
     * Properties
     */
    private function properties(int $limit = 20): array
    {
        return $this->rows(
            "SELECT
                p.property_id,
                p.title,
                p.description,
                p.price_per_night,
                p.is_active,
                p.host_id,
                p.location_id,
                p.created_at,
                l.city,
                l.state,
                l.country,
                COALESCE(
                    MAX(CASE WHEN pi.is_primary = 1 THEN pi.image_url END),
                    MAX(pi.image_url)
                )                                      AS image_url,
                COALESCE(ROUND(AVG(r.rating), 1), 0.0) AS rating,
                COUNT(r.review_id)                      AS review_count

             FROM properties p

             LEFT JOIN locations l
                ON p.location_id = l.location_id

             LEFT JOIN property_images pi
                ON p.property_id = pi.property_id

             LEFT JOIN reviews r
                ON p.property_id = r.property_id
                AND r.is_hidden = 0

             GROUP BY
                p.property_id,
                p.title,
                p.description,
                p.price_per_night,
                p.is_active,
                p.host_id,
                p.location_id,
                p.created_at,
                l.city,
                l.state,
                l.country

             ORDER BY p.created_at DESC

             LIMIT :limit",
            ['limit' => $limit]
        );
    }

    public function propertyDetail(int $propertyId): ?array
    {
        $hasMigration = (bool) $this->value("SHOW COLUMNS FROM properties LIKE 'beds'");
        $extraCols = $hasMigration
            ? "p.property_type, p.listing_status, p.beds, p.baths, p.area_sqft, p.amenities,"
            : "'Property' AS property_type, 'For Rent' AS listing_status, 2 AS beds, 1 AS baths, 900 AS area_sqft, NULL AS amenities,";

        $row = $this->row(
            "SELECT
                p.property_id,
                p.title,
                p.description,
                p.price_per_night,
                p.is_active,
                p.created_at,
                $extraCols
                l.city,
                l.state,
                l.country,
                l.pincode,
                u.user_id AS host_id,
                u.name AS host_name,
                u.email AS host_email,
                u.phone AS host_phone,
                COALESCE(ROUND(AVG(r.rating), 1), 0.0) AS rating,
                COUNT(DISTINCT r.review_id) AS review_count,
                COUNT(DISTINCT b.booking_id) AS booking_count,
                COALESCE(SUM(CASE WHEN pay.status = 'success' THEN pay.amount ELSE 0 END), 0) AS revenue
             FROM properties p
             LEFT JOIN locations l ON l.location_id = p.location_id
             LEFT JOIN users u ON u.user_id = p.host_id
             LEFT JOIN reviews r ON r.property_id = p.property_id AND r.is_hidden = 0
             LEFT JOIN bookings b ON b.property_id = p.property_id
             LEFT JOIN payments pay ON pay.booking_id = b.booking_id
             WHERE p.property_id = :id
             GROUP BY p.property_id",
            ['id' => $propertyId]
        );

        if (!$row) {
            return null;
        }

        $images = $this->rows(
            "SELECT image_url, is_primary
             FROM property_images
             WHERE property_id = :id
             ORDER BY is_primary DESC, image_id ASC",
            ['id' => $propertyId]
        );

        $reviews = $this->rows(
            "SELECT r.rating, r.review_text, r.created_at, u.name AS reviewer_name
             FROM reviews r
             LEFT JOIN users u ON u.user_id = r.reviewer_id
             WHERE r.property_id = :id
             ORDER BY r.created_at DESC
             LIMIT 10",
            ['id' => $propertyId]
        );

        $amenities = [];
        if (!empty($row['amenities'])) {
            $decoded = json_decode((string) $row['amenities'], true);
            $amenities = is_array($decoded) ? $decoded : [];
        }

        $row['images'] = $images;
        $row['reviews'] = $reviews;
        $row['amenities_list'] = $amenities;
        return $row;
    }

    /**
     * Users / Hosts
     */
    private function users(int $limit = 20): array
    {
        return $this->rows(
            "SELECT
                u.user_id,
                u.name,
                u.email,
                u.phone,
                u.host_status,
                u.created_at,

                COUNT(DISTINCT p.property_id) AS property_count,

                COALESCE(ROUND(AVG(r.rating),1),0.0) AS rating

             FROM users u

             LEFT JOIN properties p
                ON u.user_id = p.host_id

             LEFT JOIN reviews r
                ON p.property_id = r.property_id

             WHERE u.host_status IN ('pending','approved','rejected')

             GROUP BY u.user_id

             ORDER BY u.created_at DESC

             LIMIT :limit",
            ['limit' => $limit]
        );
    }

    /**
     * Payments
     */
    private function payments(int $limit = 20): array
    {
        return $this->rows(
            "SELECT
                pay.*,

                p.title AS property_title,

                u.name AS payer_name

             FROM payments pay

             LEFT JOIN bookings b
                ON pay.booking_id = b.booking_id

             LEFT JOIN properties p
                ON b.property_id = p.property_id

             LEFT JOIN users u
                ON b.guest_id = u.user_id

             ORDER BY pay.paid_at DESC

             LIMIT :limit",
            ['limit' => $limit]
        );
    }

    /**
     * Reviews
     */
    private function reviews(int $limit = 20): array
    {
        return $this->rows(
            "SELECT
                r.review_id,
                r.booking_id,
                r.reviewer_id,
                r.property_id,
                r.rating,
                r.review_text,
                r.created_at,
                COALESCE(r.is_hidden, 0) AS is_hidden,
                COALESCE(r.admin_reply, '') AS admin_reply,
                p.title AS property_title,
                l.city,
                l.state,
                l.country,
                u.name AS reviewer_name,
                GREATEST(DATEDIFF(b.check_out, b.check_in), 0) AS nights,
                COALESCE(
                    MAX(CASE WHEN pi.is_primary = 1 THEN pi.image_url END),
                    MAX(pi.image_url)
                ) AS image_url
             FROM reviews r
             LEFT JOIN properties p
                ON p.property_id = r.property_id
             LEFT JOIN locations l
                ON l.location_id = p.location_id
             LEFT JOIN users u
                ON u.user_id = r.reviewer_id
             LEFT JOIN bookings b
                ON b.booking_id = r.booking_id
             LEFT JOIN property_images pi
                ON pi.property_id = r.property_id
             GROUP BY
                r.review_id,
                r.booking_id,
                r.reviewer_id,
                r.property_id,
                r.rating,
                r.review_text,
                r.created_at,
                r.is_hidden,
                r.admin_reply,
                p.title,
                l.city,
                l.state,
                l.country,
                u.name,
                b.check_in,
                b.check_out
             ORDER BY created_at DESC
             LIMIT :limit",
            ['limit' => $limit]
        );
    }

    /**
     * Property Stats
     */
    private function propertyStats(): array
    {
        return [
            'total' => (int) $this->value(
                "SELECT COUNT(*) FROM properties"
            ),
            'portfolio_value' => (float) $this->value(
                "SELECT COALESCE(SUM(price_per_night * 365), 0) FROM properties WHERE is_active = 1"
            ),
        ];
    }

    /**
     * Booking Stats
     */
    private function bookingStats(): array
    {
        return [
            'total' => (int) $this->value(
                "SELECT COUNT(*) FROM bookings"
            )
        ];
    }

    /**
     * Bookings
     */
    private function bookings(int $limit = 20): array
    {
        return $this->rows(
            "SELECT
                b.*,

                p.title AS property_title,

                u.name AS guest_name,
                u.email AS guest_email,

                COALESCE(pay.status, 'pending') AS payment_status,

                'N/A' AS payment_method

             FROM bookings b

             LEFT JOIN properties p
                ON b.property_id = p.property_id

             LEFT JOIN users u
                ON b.guest_id = u.user_id

             LEFT JOIN payments pay
                ON b.booking_id = pay.booking_id

             ORDER BY b.booked_at DESC

             LIMIT :limit",
            ['limit' => $limit]
        );
    }

    /**
     * User Stats
     */
    private function userStats(): array
    {
        return [

            'hosts' => (int) $this->value(
                "SELECT COUNT(*)
                 FROM users
                 WHERE host_status IN ('pending','approved','rejected')"
            ),

            'pending_hosts' => (int) $this->value(
                "SELECT COUNT(*)
                 FROM users u
                 INNER JOIN user_roles ur
                    ON u.user_id = ur.user_id
                 WHERE ur.role = 'host'
                 AND u.host_status = 'pending'"
            ),

            'approved_hosts' => (int) $this->value(
                "SELECT COUNT(*)
                 FROM users u
                 INNER JOIN user_roles ur
                    ON u.user_id = ur.user_id
                 WHERE ur.role = 'host'
                 AND u.host_status = 'approved'"
            ),

            'rejected_hosts' => (int) $this->value(
                "SELECT COUNT(*)
                 FROM users u
                 INNER JOIN user_roles ur
                    ON u.user_id = ur.user_id
                 WHERE ur.role = 'host'
                 AND u.host_status = 'rejected'"
            )
        ];
    }

    /**
     * Host Detail (for admin "View" page)
     */
    public function hostDetail(int $hostId): ?array
    {
        // Basic host info
        $host = $this->row(
            "SELECT
                u.user_id,
                u.name,
                u.email,
                u.avatar_url,
                u.phone,
                u.gender,
                u.date_of_birth,
                u.id_proof_type,
                u.id_proof_number,
                u.id_proof_image,
                u.address_line,
                u.city,
                u.state,
                u.country,
                u.pincode,
                u.host_status,
                u.is_blocked,
                u.created_at,

                COUNT(DISTINCT p.property_id)             AS property_count,
                COALESCE(ROUND(AVG(r.rating), 1), 0.0)   AS rating,
                COALESCE(SUM(pay.amount), 0)              AS booking_value

             FROM users u

             INNER JOIN user_roles ur
                ON u.user_id = ur.user_id
                AND ur.role = 'host'

             LEFT JOIN properties p
                ON u.user_id = p.host_id

             LEFT JOIN reviews r
                ON p.property_id = r.property_id

             LEFT JOIN bookings b
                ON p.property_id = b.property_id

             LEFT JOIN payments pay
                ON b.booking_id = pay.booking_id
                AND pay.status = 'success'

             WHERE u.user_id = :uid

             GROUP BY u.user_id",
            ['uid' => $hostId]
        );

        if (!$host) {
            return null;
        }

        // Host ki properties
        $host['properties'] = $this->rows(
            "SELECT
                p.property_id,
                p.title,
                l.city,
                l.state,
                p.price_per_night,
                p.is_active,
                COUNT(DISTINCT b.booking_id) AS booking_count

             FROM properties p

             LEFT JOIN locations l
                ON p.location_id = l.location_id

             LEFT JOIN bookings b
                ON p.property_id = b.property_id

             WHERE p.host_id = :uid

             GROUP BY p.property_id

             ORDER BY p.created_at DESC",
            ['uid' => $hostId]
        );

        return $host;
    }

    public function setHostStatus(int $hostId, string $status): void
    {
        // 1. Update host_status in users table
        $stmt = $this->db->prepare(
            "UPDATE users SET host_status = :status WHERE user_id = :uid"
        );
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(':uid',    $hostId,  PDO::PARAM_INT);
        $stmt->execute();

        // 2. Sync user_roles table
        if ($status === 'approved') {
            // Ensure host role row exists
            $ins = $this->db->prepare(
                "INSERT IGNORE INTO user_roles (user_id, role) VALUES (:uid, 'host')"
            );
            $ins->bindValue(':uid', $hostId, PDO::PARAM_INT);
            $ins->execute();

            // 3. Auto-create agent profile (if agents table exists)
            $agentsExist = $this->db->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='agents'")->fetchColumn();
            if ($agentsExist) {
                $agentIns = $this->db->prepare(
                    "INSERT IGNORE INTO agents (user_id, title, is_active)
                     VALUES (:uid, 'Real Estate Agent', 1)"
                );
                $agentIns->bindValue(':uid', $hostId, PDO::PARAM_INT);
                $agentIns->execute();
            }

        } elseif ($status === 'rejected') {
            // Remove host role on rejection
            $del = $this->db->prepare(
                "DELETE FROM user_roles WHERE user_id = :uid AND role = 'host'"
            );
            $del->bindValue(':uid', $hostId, PDO::PARAM_INT);
            $del->execute();

            // Remove agent profile on rejection
            $agentsExist = $this->db->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='agents'")->fetchColumn();
            if ($agentsExist) {
                $agentDel = $this->db->prepare(
                    "DELETE FROM agents WHERE user_id = :uid"
                );
                $agentDel->bindValue(':uid', $hostId, PDO::PARAM_INT);
                $agentDel->execute();
            }
        }
    }

    public function deleteHost(int $hostId): void
    {
        $stmt = $this->db->prepare(
            "DELETE FROM user_roles WHERE user_id = :uid AND role = 'host'"
        );
        $stmt->bindValue(':uid', $hostId, PDO::PARAM_INT);
        $stmt->execute();
    }

    /**
     * Fetch single row
     */
    private function row(string $sql, array $params = []): ?array
    {
        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(
                ':' . $key,
                $value,
                is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
            );
        }

        $stmt->execute();
        $result = $stmt->fetch();
        return $result !== false ? $result : null;
    }

    /**
     * Payment Stats
     */
    private function paymentStats(): array
    {
        return [

            'revenue' => (float) $this->value(
                "SELECT COALESCE(SUM(amount),0)
                 FROM payments
                 WHERE status = 'success'"
            ),

            'pending' => (float) $this->value(
                "SELECT COALESCE(SUM(amount),0)
                 FROM payments
                 WHERE status = 'pending'"
            ),

            'transactions' => (int) $this->value(
                "SELECT COUNT(*)
                 FROM payments"
            ),

            'avg_rate' => (float) $this->value(
                "SELECT COALESCE(AVG(amount),0)
                 FROM payments"
            )
        ];
    }

    /**
     * Review Stats
     */
    private function reviewStats(): array
    {
        return [
            'total' => (int) $this->value(
                "SELECT COUNT(*) FROM reviews"
            ),
            'rating' => (float) $this->value(
                "SELECT COALESCE(ROUND(AVG(rating), 2), 0) FROM reviews WHERE COALESCE(is_hidden, 0) = 0"
            ),
            'attention' => (int) $this->value(
                "SELECT COUNT(*) FROM reviews WHERE rating <= 3 OR COALESCE(is_hidden, 0) = 1"
            ),
            'five_star' => (int) $this->value(
                "SELECT COUNT(*) FROM reviews WHERE rating = 5 AND COALESCE(is_hidden, 0) = 0"
            )
        ];
    }

    /**
     * Settings
     */
    private function settingsData(): array
    {
        $adminId = (int) ($_SESSION['admin_id'] ?? 0);
        $admin = $adminId > 0 ? $this->getAdminById($adminId) : null;

        return [
            'admin' => $admin ?? [
                'id'          => $adminId > 0 ? $adminId : 1,
                'name'        => $_SESSION['admin_name'] ?? 'Admin',
                'email'       => $_SESSION['admin_email'] ?? '',
                'role'        => 'admin',
                'phone'       => '',
                'bio'         => '',
                'avatar_url'  => $_SESSION['admin_avatar'] ?? '',
                'theme'       => $_SESSION['admin_theme'] ?? 'light',
                'notif_email' => 1,
                'notif_booking' => 1,
                'notif_payment' => 0,
                'notif_system' => 1,
                'two_factor'  => 0,
            ],
            'message' => (string) ($_GET['message'] ?? ''),
            'error'   => (string) ($_GET['error'] ?? ''),
        ];
    }

    /**
     * Admin By ID
     */
    public function getAdminById(int $adminId): ?array
    {
        return $this->row(
            "SELECT
                id,
                name,
                email,
                password,
                role,
                phone,
                bio,
                avatar_url,
                theme,
                notif_email,
                notif_booking,
                notif_payment,
                notif_system,
                COALESCE(two_factor, 0) AS two_factor
             FROM admin_users
             WHERE id = :id
               AND role = 'admin'
             LIMIT 1",
            ['id' => $adminId]
        );
    }

    /**
     * Fetch rows
     */
    private function rows(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {

            $stmt->bindValue(
                ':' . $key,
                $value,
                is_int($value)
                    ? PDO::PARAM_INT
                    : PDO::PARAM_STR
            );
        }

        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Single value
     */
    private function value(string $sql)
    {
        return $this->db
            ->query($sql)
            ->fetchColumn();
    }

    // ── Update property (title, price, is_active) ─
    public function updateProperty(int $propertyId, string $title, float $price, int $isActive): void
    {
        // Check previous is_active state
        $prev = $this->db->prepare('SELECT is_active FROM properties WHERE property_id = :id');
        $prev->execute([':id' => $propertyId]);
        $wasActive = (int)($prev->fetchColumn() ?? 0);

        $stmt = $this->db->prepare(
            'UPDATE properties
             SET title = :title, price_per_night = :price, is_active = :is_active
             WHERE property_id = :id'
        );
        $stmt->execute([
            ':title'     => $title,
            ':price'     => $price,
            ':is_active' => $isActive,
            ':id'        => $propertyId,
        ]);

        // Jab pehli baar property approve (activate) ho, agle 60 din ki availability insert karo
        if ($isActive === 1 && $wasActive === 0) {
            $this->seedAvailability($propertyId, 60);
        }
    }

    /**
     * Property ke liye agle $days din ki availability insert karo (is_available = 1)
     * INSERT IGNORE — agar date pehle se hai to skip karo
     */
    public function seedAvailability(int $propertyId, int $days = 60): void
    {
        $ins = $this->db->prepare(
            'INSERT IGNORE INTO property_availability (property_id, date, is_available)
             VALUES (:pid, :date, 1)'
        );
        $start = new DateTime('today');
        for ($i = 0; $i < $days; $i++) {
            $ins->execute([
                ':pid'  => $propertyId,
                ':date' => $start->format('Y-m-d'),
            ]);
            $start->modify('+1 day');
        }
    }

    // ── Get host info for a property (for mail) ───
    public function getPropertyHostInfo(int $propertyId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.name, u.email, p.title
             FROM properties p
             JOIN users u ON u.user_id = p.host_id
             WHERE p.property_id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $propertyId]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    // ── Update booking ────────────────────────────
    public function updateBooking(int $bookingId, string $checkIn, string $checkOut, float $amount, string $status): void
    {
        $stmt = $this->db->prepare(
            'UPDATE bookings
             SET check_in = :check_in, check_out = :check_out, total_amount = :amount, status = :status
             WHERE booking_id = :id'
        );
        $stmt->execute([
            ':check_in'  => $checkIn,
            ':check_out' => $checkOut,
            ':amount'    => $amount,
            ':status'    => $status,
            ':id'        => $bookingId,
        ]);
    }

    public function updateBookingStatus(int $bookingId, string $status): void
    {
        // Pehle purani status check karo
        $prev = $this->db->prepare('SELECT status FROM bookings WHERE booking_id = :id LIMIT 1');
        $prev->execute([':id' => $bookingId]);
        $oldStatus = (string)($prev->fetchColumn() ?? '');

        $stmt = $this->db->prepare('UPDATE bookings SET status = :status WHERE booking_id = :id');
        $stmt->execute([':status' => $status, ':id' => $bookingId]);

        // Availability update karo
        $chk = $this->db->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='property_availability'")->fetchColumn();
        if ($chk) {
            // Booking dates + property_id fetch karo
            $b = $this->db->prepare('SELECT property_id, check_in, check_out FROM bookings WHERE booking_id = :id LIMIT 1');
            $b->execute([':id' => $bookingId]);
            $booking = $b->fetch();

            if ($booking) {
                // Cancel → dates wapas available
                // Confirm/confirmed → dates unavailable
                if ($status === 'cancelled') {
                    $flag = 1;
                } elseif (in_array($status, ['confirmed', 'completed'], true)) {
                    $flag = 0;
                } else {
                    $flag = null;
                }

                if ($flag !== null) {
                    $upd = $this->db->prepare(
                        'UPDATE property_availability
                         SET is_available = :flag
                         WHERE property_id = :pid AND date >= :check_in AND date < :check_out'
                    );
                    $upd->execute([
                        ':flag'      => $flag,
                        ':pid'       => (int)$booking['property_id'],
                        ':check_in'  => $booking['check_in'],
                        ':check_out' => $booking['check_out'],
                    ]);
                }
            }
        }
    }

    // ── Reviews ───────────────────────────────────
    public function toggleReviewHidden(int $reviewId): void
    {
        $stmt = $this->db->prepare('UPDATE reviews SET is_hidden = NOT is_hidden WHERE review_id = :id');
        $stmt->execute([':id' => $reviewId]);
    }

    public function saveReviewReply(int $reviewId, string $reply): void
    {
        $stmt = $this->db->prepare('UPDATE reviews SET admin_reply = :reply WHERE review_id = :id');
        $stmt->execute([':reply' => $reply, ':id' => $reviewId]);
    }

    public function deleteReview(int $reviewId): void
    {
        $stmt = $this->db->prepare('DELETE FROM reviews WHERE review_id = :id');
        $stmt->execute([':id' => $reviewId]);
    }

    // ── Admin profile / settings ──────────────────
    public function updateAdminProfile(int $adminId, array $data): void
    {
        $stmt = $this->db->prepare(
            'UPDATE admin_users
             SET name = :name, email = :email, phone = :phone, bio = :bio, theme = :theme,
                 notif_email = :notif_email, notif_booking = :notif_booking,
                 notif_payment = :notif_payment, notif_system = :notif_system
             WHERE id = :id'
        );
        $stmt->execute([
            ':name'          => $data['name'],
            ':email'         => $data['email'],
            ':phone'         => $data['phone'],
            ':bio'           => $data['bio'],
            ':theme'         => $data['theme'],
            ':notif_email'   => $data['notif_email'],
            ':notif_booking' => $data['notif_booking'],
            ':notif_payment' => $data['notif_payment'],
            ':notif_system'  => $data['notif_system'],
            ':id'            => $adminId,
        ]);
    }

    public function updateAdminPassword(int $adminId, string $hash): void
    {
        $stmt = $this->db->prepare('UPDATE admin_users SET password = :password WHERE id = :id');
        $stmt->execute([':password' => $hash, ':id' => $adminId]);
    }

    public function updateAdminAvatar(int $adminId, string $avatarUrl): void
    {
        $stmt = $this->db->prepare('UPDATE admin_users SET avatar_url = :avatar_url WHERE id = :id');
        $stmt->execute([':avatar_url' => $avatarUrl, ':id' => $adminId]);
    }

    public function updateAdminTwoFactor(int $adminId, int $enabled): void
    {
        $stmt = $this->db->prepare('UPDATE admin_users SET two_factor = :enabled WHERE id = :id');
        $stmt->execute([':enabled' => $enabled, ':id' => $adminId]);
    }

}
