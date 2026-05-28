<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../config/database.php';

class HostModel
{
    private PDO $db;
    private bool $hasAvatarColumn = false;

    public function __construct()
    {
        $this->db = DB::connect();
        $this->hasAvatarColumn = $this->ensureAvatarColumn();
    }

    public function requestBecomeHost(int $userId): void
    {
        $stmt = $this->db->prepare(
            "UPDATE users SET host_status = 'pending'
             WHERE user_id = :uid AND (host_status IS NULL OR host_status != 'approved')"
        );
        $stmt->execute([':uid' => $userId]);

        $ins = $this->db->prepare(
            "INSERT IGNORE INTO user_roles (user_id, role) VALUES (:uid, 'host')"
        );
        $ins->execute([':uid' => $userId]);
    }

    public function getHostStatus(int $userId): string
    {
        $stmt = $this->db->prepare('SELECT host_status FROM users WHERE user_id = :uid LIMIT 1');
        $stmt->execute([':uid' => $userId]);
        $row = $stmt->fetch();
        return $row ? (string)($row['host_status'] ?? '') : '';
    }

    public function submitProperty(int $hostId, array $data): int
    {
        $stmt = $this->db->prepare(
            'SELECT location_id FROM locations WHERE city = :city AND state = :state LIMIT 1'
        );
        $stmt->execute([':city' => $data['city'], ':state' => $data['state']]);
        $location = $stmt->fetch();

        if ($location) {
            $locationId = (int)$location['location_id'];
            // pincode update karo agar diya gaya hai
            if (!empty($data['pincode'])) {
                $this->db->prepare('UPDATE locations SET pincode = :pincode WHERE location_id = :lid')
                    ->execute([':pincode' => $data['pincode'], ':lid' => $locationId]);
            }
        } else {
            $ins = $this->db->prepare(
                'INSERT INTO locations (city, state, country, pincode) VALUES (:city, :state, :country, :pincode)'
            );
            $ins->execute([
                ':city'    => $data['city'],
                ':state'   => $data['state'],
                ':country' => $data['country'] ?? 'India',
                ':pincode' => $data['pincode'] ?? '',
            ]);
            $locationId = (int)$this->db->lastInsertId();
        }
        try {
            $chk = $this->db->query("SHOW COLUMNS FROM properties LIKE 'property_type'");
            $hasMigration = ($chk && $chk->rowCount() > 0);
        } catch (Throwable) {
            $hasMigration = false;
        }

        if ($hasMigration) {
            $amenitiesJson = !empty($data['amenities']) ? json_encode(array_values($data['amenities'])) : null;
            $stmt = $this->db->prepare(
                'INSERT INTO properties
                    (host_id, location_id, title, description, price_per_night,
                     property_type, listing_status, beds, baths, area_sqft, amenities,
                     is_active, created_at)
                 VALUES
                    (:host_id, :location_id, :title, :description, :price_per_night,
                     :property_type, :listing_status, :beds, :baths, :area_sqft, :amenities,
                     0, NOW())'
            );
            $stmt->execute([
                ':host_id'         => $hostId,
                ':location_id'     => $locationId,
                ':title'           => $data['title'],
                ':description'     => $data['description'],
                ':price_per_night' => $data['price'],
                ':property_type'   => $data['property_type']  ?? 'Apartment',
                ':listing_status'  => $data['listing_status'] ?? 'For Rent',
                ':beds'            => $data['beds']            ?? 0,
                ':baths'           => $data['baths']           ?? 0,
                ':area_sqft'       => $data['area_sqft']       ?? 0,
                ':amenities'       => $amenitiesJson,
            ]);
        } else {
            $stmt = $this->db->prepare(
                'INSERT INTO properties (host_id, location_id, title, description, price_per_night, is_active, created_at)
                 VALUES (:host_id, :location_id, :title, :description, :price_per_night, 0, NOW())'
            );
            $stmt->execute([
                ':host_id'         => $hostId,
                ':location_id'     => $locationId,
                ':title'           => $data['title'],
                ':description'     => $data['description'],
                ':price_per_night' => $data['price'],
            ]);
        }

        $propertyId = (int)$this->db->lastInsertId();

        // Multiple images save karo
        if ($propertyId > 0 && !empty($data['image_urls'])) {
            try {
                $imgStmt = $this->db->prepare(
                    'INSERT INTO property_images (property_id, image_url, is_primary) VALUES (:pid, :url, :primary)'
                );
                foreach ($data['image_urls'] as $idx => $url) {
                    $imgStmt->execute([
                        ':pid'     => $propertyId,
                        ':url'     => $url,
                        ':primary' => $idx === 0 ? 1 : 0,
                    ]);
                }
            } catch (Throwable) {}
        } elseif ($propertyId > 0 && !empty($data['image_url'])) {
            // Fallback single image
            try {
                $this->db->prepare(
                    'INSERT INTO property_images (property_id, image_url, is_primary) VALUES (:pid, :url, 1)'
                )->execute([':pid' => $propertyId, ':url' => $data['image_url']]);
            } catch (Throwable) {}
        }

        return $propertyId;
    }

    public function getMyProperties(int $hostId): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.property_id, p.title, p.price_per_night, p.is_active, p.created_at,
                    p.property_type, p.listing_status, p.beds, p.baths,
                    l.city, l.state,
                    pi.image_url
             FROM properties p
             LEFT JOIN locations l ON l.location_id = p.location_id
             LEFT JOIN property_images pi ON pi.property_id = p.property_id AND pi.is_primary = 1
             WHERE p.host_id = :host_id
             ORDER BY p.created_at DESC'
        );
        $stmt->execute([':host_id' => $hostId]);
        return $stmt->fetchAll();
    }

    public function getHostEarnings(int $hostId): array
    {
        $stmt = $this->db->prepare(
            'SELECT b.booking_id, b.check_in, b.check_out, b.total_amount, b.status, b.booked_at,
                    p.title AS property_title, p.property_id,
                    CONCAT(l.city, ", ", l.state) AS location,
                    u.name AS guest_name,
                    pay.payment_id, pay.method AS payment_method, pay.status AS payment_status,
                    r.refund_id, r.status AS refund_status
             FROM bookings b
             JOIN properties p  ON b.property_id = p.property_id
             JOIN locations l   ON p.location_id  = l.location_id
             JOIN users u       ON b.guest_id      = u.user_id
             LEFT JOIN payments pay ON pay.booking_id = b.booking_id
             LEFT JOIN refunds r    ON r.booking_id   = b.booking_id
             WHERE p.host_id = :host_id
             ORDER BY b.booked_at DESC'
        );
        $stmt->execute([':host_id' => $hostId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHostGuests(int $hostId): array
    {
        $stmt = $this->db->prepare(
            'SELECT u.user_id, u.name, u.email, u.phone, u.is_blocked,
                    COUNT(b.booking_id) AS total_bookings,
                    SUM(b.total_amount) AS total_spent,
                    MAX(b.booked_at) AS last_booking,
                    GROUP_CONCAT(DISTINCT p.title ORDER BY b.booked_at DESC SEPARATOR ", ") AS properties_booked
             FROM bookings b
             JOIN properties p ON b.property_id = p.property_id
             JOIN users u      ON b.guest_id    = u.user_id
             WHERE p.host_id = :host_id
             GROUP BY u.user_id, u.name, u.email, u.phone, u.is_blocked
             ORDER BY last_booking DESC'
        );
        $stmt->execute([':host_id' => $hostId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHostBookingRequests(int $hostId): array
    {
        $stmt = $this->db->prepare(
            'SELECT b.booking_id, b.guest_id, b.property_id, b.check_in, b.check_out,
                    b.total_amount, b.status, b.booked_at,
                    p.title AS property_title,
                    CONCAT(l.city, ", ", l.state) AS location,
                    u.name AS guest_name, u.email AS guest_email, u.phone AS guest_phone
             FROM bookings b
             JOIN properties p ON b.property_id = p.property_id
             JOIN locations l  ON p.location_id = l.location_id
             JOIN users u      ON b.guest_id = u.user_id
             WHERE p.host_id = :host_id
               AND b.status = "pending"
             ORDER BY b.booked_at ASC'
        );
        $stmt->execute([':host_id' => $hostId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getGuestDetailsByBooking(int $hostId, int $bookingId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.name AS guest_name, u.email AS guest_email,
                    b.check_in, b.check_out, b.total_amount,
                    p.title AS property_title
             FROM bookings b
             JOIN properties p ON b.property_id = p.property_id
             JOIN users u      ON b.guest_id     = u.user_id
             WHERE b.booking_id = :bid AND p.host_id = :hid
             LIMIT 1'
        );
        $stmt->execute([':bid' => $bookingId, ':hid' => $hostId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function approveBookingRequest(int $hostId, int $bookingId): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE bookings b
             JOIN properties p ON b.property_id = p.property_id
             SET b.status = "confirmed"
             WHERE b.booking_id = :booking_id
               AND p.host_id = :host_id
               AND b.status = "pending"'
        );
        $stmt->execute([':booking_id' => $bookingId, ':host_id' => $hostId]);

        if ($stmt->rowCount() <= 0) {
            return false;
        }

        $this->markBookingAvailability($bookingId, 0);
        return true;
    }

    public function rejectBookingRequest(int $hostId, int $bookingId): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE bookings b
             JOIN properties p ON b.property_id = p.property_id
             SET b.status = "cancelled"
             WHERE b.booking_id = :booking_id
               AND p.host_id = :host_id
               AND b.status = "pending"'
        );
        $stmt->execute([':booking_id' => $bookingId, ':host_id' => $hostId]);
        return $stmt->rowCount() > 0;
    }

    private function markBookingAvailability(int $bookingId, int $flag): void
    {
        $exists = $this->db->query(
            "SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'property_availability'"
        )->fetchColumn();
        if (!$exists) {
            return;
        }

        $bookingStmt = $this->db->prepare(
            'SELECT property_id, check_in, check_out
             FROM bookings
             WHERE booking_id = :booking_id
             LIMIT 1'
        );
        $bookingStmt->execute([':booking_id' => $bookingId]);
        $booking = $bookingStmt->fetch();
        if (!$booking) {
            return;
        }

        $stmt = $this->db->prepare(
            'UPDATE property_availability
             SET is_available = :flag
             WHERE property_id = :property_id
               AND date >= :check_in
               AND date < :check_out'
        );
        $stmt->execute([
            ':flag' => $flag,
            ':property_id' => (int)$booking['property_id'],
            ':check_in' => $booking['check_in'],
            ':check_out' => $booking['check_out'],
        ]);
    }

    public function toggleGuestBlock(int $guestId, int $block): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET is_blocked = :block WHERE user_id = :uid'
        );
        $stmt->execute([':block' => $block, ':uid' => $guestId]);
        return $stmt->rowCount() > 0;
    }

    public function getAdminEmail(): string
    {
        $stmt = $this->db->prepare("SELECT email FROM admin_users WHERE role = 'admin' LIMIT 1");
        $stmt->execute();
        $row = $stmt->fetch();
        return $row ? (string)$row['email'] : '';
    }

    public function getPropertyById(int $propertyId, int $hostId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, l.city, l.state, l.country, l.pincode
             FROM properties p
             LEFT JOIN locations l ON l.location_id = p.location_id
             WHERE p.property_id = :pid AND p.host_id = :hid
             LIMIT 1'
        );
        $stmt->execute([':pid' => $propertyId, ':hid' => $hostId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        // Saari images fetch karo — primary pehle aayegi
        $imgStmt = $this->db->prepare(
            'SELECT image_id, image_url, is_primary
             FROM property_images
             WHERE property_id = :pid
             ORDER BY is_primary DESC, image_id ASC'
        );
        $imgStmt->execute([':pid' => $propertyId]);
        $allImages = $imgStmt->fetchAll(PDO::FETCH_ASSOC);

        $row['images']    = $allImages;                                    // [{image_id, image_url, is_primary}]
        $row['image_url'] = !empty($allImages) ? $allImages[0]['image_url'] : ''; // primary thumbnail

        return $row;
    }

    public function updateProperty(int $propertyId, int $hostId, array $data): void
    {
        $stmt = $this->db->prepare(
            'SELECT location_id FROM locations WHERE city = :city AND state = :state LIMIT 1'
        );
        $stmt->execute([':city' => $data['city'], ':state' => $data['state']]);
        $location = $stmt->fetch();

        if ($location) {
            $locationId = (int)$location['location_id'];
            if (!empty($data['pincode'])) {
                $this->db->prepare('UPDATE locations SET pincode = :pincode WHERE location_id = :lid')
                    ->execute([':pincode' => $data['pincode'], ':lid' => $locationId]);
            }
        } else {
            $ins = $this->db->prepare(
                'INSERT INTO locations (city, state, country, pincode) VALUES (:city, :state, :country, :pincode)'
            );
            $ins->execute([
                ':city'    => $data['city'],
                ':state'   => $data['state'],
                ':country' => $data['country'] ?? 'India',
                ':pincode' => $data['pincode'] ?? '',
            ]);
            $locationId = (int)$this->db->lastInsertId();
        }

        $amenitiesJson = !empty($data['amenities'])
            ? json_encode(array_values($data['amenities']))
            : null;

        $stmt = $this->db->prepare(
            'UPDATE properties SET
                title           = :title,
                description     = :description,
                price_per_night = :price,
                location_id     = :location_id,
                property_type   = :property_type,
                listing_status  = :listing_status,
                beds            = :beds,
                baths           = :baths,
                area_sqft       = :area_sqft,
                amenities       = :amenities
             WHERE property_id = :pid AND host_id = :hid'
        );
        $stmt->execute([
            ':title'          => $data['title'],
            ':description'    => $data['description'],
            ':price'          => $data['price'],
            ':location_id'    => $locationId,
            ':property_type'  => $data['property_type'],
            ':listing_status' => $data['listing_status'],
            ':beds'           => $data['beds'],
            ':baths'          => $data['baths'],
            ':area_sqft'      => $data['area_sqft'],
            ':amenities'      => $amenitiesJson,
            ':pid'            => $propertyId,
            ':hid'            => $hostId,
        ]);

        if (!empty($data['image_urls'])) {
            // Nayi images APPEND karti hain — purani DELETE nahi hoti
            // (Delete/Set-Primary AJAX actions se handle hoti hai)

            // Check karo ki koi existing primary hai ya nahi
            $chkPrimary = $this->db->prepare(
                'SELECT COUNT(*) FROM property_images WHERE property_id = :pid AND is_primary = 1'
            );
            $chkPrimary->execute([':pid' => $propertyId]);
            $hasPrimary = (int)$chkPrimary->fetchColumn() > 0;

            $imgStmt = $this->db->prepare(
                'INSERT INTO property_images (property_id, image_url, is_primary) VALUES (:pid, :url, :primary)'
            );
            foreach ($data['image_urls'] as $idx => $url) {
                // Pehli nayi image tabhi primary banao jab koi existing primary na ho
                $makePrimary = ($idx === 0 && !$hasPrimary) ? 1 : 0;
                $imgStmt->execute([
                    ':pid'     => $propertyId,
                    ':url'     => $url,
                    ':primary' => $makePrimary,
                ]);
                if ($makePrimary) $hasPrimary = true;
            }
        } elseif (!empty($data['image_url'])) {
            // Single image fallback
            $imgStmt = $this->db->prepare(
                'UPDATE property_images SET image_url = :url WHERE property_id = :pid AND is_primary = 1'
            );
            $imgStmt->execute([':url' => $data['image_url'], ':pid' => $propertyId]);

            if ($imgStmt->rowCount() === 0) {
                $this->db->prepare(
                    'INSERT INTO property_images (property_id, image_url, is_primary) VALUES (:pid, :url, 1)'
                )->execute([':pid' => $propertyId, ':url' => $data['image_url']]);
            }
        }
    }


    /** Ek image delete karo (sirf usi host ki property ki) */
    public function deletePropertyImage(int $imageId, int $hostId): bool
    {
        // Pehle verify karo ki yeh image usi host ki property ki hai
        $stmt = $this->db->prepare(
            'SELECT pi.image_url FROM property_images pi
             INNER JOIN properties p ON p.property_id = pi.property_id
             WHERE pi.image_id = :iid AND p.host_id = :hid LIMIT 1'
        );
        $stmt->execute([':iid' => $imageId, ':hid' => $hostId]);
        $img = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$img) return false;

        // File disk se delete karo
        $filePath = ROOTPATH . '/app/public/uploads/properties/' . basename($img['image_url']);
        if (file_exists($filePath)) @unlink($filePath);

        $del = $this->db->prepare('DELETE FROM property_images WHERE image_id = :iid');
        $del->execute([':iid' => $imageId]);
        return $del->rowCount() > 0;
    }

    /** Kisi image ko primary set karo */
    public function setPrimaryImage(int $imageId, int $propertyId, int $hostId): bool
    {
        // Verify ownership
        $stmt = $this->db->prepare(
            'SELECT p.property_id FROM properties p
             INNER JOIN property_images pi ON pi.property_id = p.property_id
             WHERE pi.image_id = :iid AND p.property_id = :pid AND p.host_id = :hid LIMIT 1'
        );
        $stmt->execute([':iid' => $imageId, ':pid' => $propertyId, ':hid' => $hostId]);
        if (!$stmt->fetch()) return false;

        // Pehle sab ko non-primary karo
        $this->db->prepare('UPDATE property_images SET is_primary = 0 WHERE property_id = :pid')
            ->execute([':pid' => $propertyId]);
        // Phir selected ko primary karo
        $this->db->prepare('UPDATE property_images SET is_primary = 1 WHERE image_id = :iid')
            ->execute([':iid' => $imageId]);

        return true;
    }

    public function removeProperty(int $propertyId, int $hostId): bool
    {
        // Delete in correct order to avoid FK constraint errors
        $this->db->prepare('DELETE FROM payments WHERE booking_id IN (SELECT booking_id FROM bookings WHERE property_id = :pid)')
            ->execute([':pid' => $propertyId]);
        $this->db->prepare('DELETE FROM bookings WHERE property_id = :pid')
            ->execute([':pid' => $propertyId]);
        $this->db->prepare('DELETE FROM property_images WHERE property_id = :pid')
            ->execute([':pid' => $propertyId]);
        $this->db->prepare('DELETE FROM property_availability WHERE property_id = :pid')
            ->execute([':pid' => $propertyId]);

        $stmt = $this->db->prepare(
            'DELETE FROM properties WHERE property_id = :pid AND host_id = :hid'
        );
        $stmt->execute([':pid' => $propertyId, ':hid' => $hostId]);
        return $stmt->rowCount() > 0;
    }

    // ──────────────────────────────────────────────
    // HOST PROFILE (agents table)
    // ──────────────────────────────────────────────
    public function getAgentProfile(int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, u.name, u.email, u.phone, ' . ($this->hasAvatarColumn ? 'u.avatar_url' : "'' AS avatar_url") . '
             FROM agents a
             JOIN users u ON u.user_id = a.user_id
             WHERE a.user_id = :uid LIMIT 1'
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function updateAgentProfile(int $userId, array $data): void
    {
        if ($this->hasAvatarColumn) {
            $this->db->prepare(
                'UPDATE users SET name = :name, phone = :phone, avatar_url = :avatar_url WHERE user_id = :uid'
            )->execute([
                ':name'       => $data['name'],
                ':phone'      => $data['phone'],
                ':avatar_url' => $data['avatar_url'] ?? '',
                ':uid'        => $userId,
            ]);
        } else {
            $this->db->prepare(
                'UPDATE users SET name = :name, phone = :phone WHERE user_id = :uid'
            )->execute([
                ':name'  => $data['name'],
                ':phone' => $data['phone'],
                ':uid'   => $userId,
            ]);
        }

        $this->db->prepare(
            'UPDATE agents SET bio = :bio, photo_url = :photo, title = :title
             WHERE user_id = :uid'
        )->execute([
            ':bio'   => $data['bio'],
            ':photo' => $data['photo_url'],
            ':title' => $data['title'],
            ':uid'   => $userId,
        ]);
    }

    public function cancelBookingByHost(int $hostId, int $bookingId): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE bookings b
             JOIN properties p ON b.property_id = p.property_id
             SET b.status = "cancelled"
             WHERE b.booking_id = :bid AND p.host_id = :hid
               AND b.status IN ("pending","confirmed")'
        );
        $stmt->execute([':bid' => $bookingId, ':hid' => $hostId]);
        return $stmt->rowCount() > 0;
    }

    public function getBookingPaymentDetails(int $hostId, int $bookingId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT b.booking_id, b.total_amount, b.status, b.check_in, b.check_out,
                    p.title AS property_title,
                    u.name  AS guest_name, u.email AS guest_email,
                    pay.payment_id, pay.method, pay.card_name, pay.card_number,
                    pay.card_expiry, pay.upi_id, pay.amount AS paid_amount
             FROM bookings b
             JOIN properties p ON b.property_id = p.property_id
             JOIN users u      ON b.guest_id     = u.user_id
             LEFT JOIN payments pay ON pay.booking_id = b.booking_id
             WHERE b.booking_id = :bid AND p.host_id = :hid'
        );
        $stmt->execute([':bid' => $bookingId, ':hid' => $hostId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function processRefund(int $bookingId, int $paymentId, float $amount): bool
    {
        $check = $this->db->prepare('SELECT refund_id FROM refunds WHERE booking_id = :bid');
        $check->execute([':bid' => $bookingId]);
        if ($check->fetch()) return false;

        $stmt = $this->db->prepare(
            'INSERT INTO refunds (booking_id, payment_id, amount, status, refunded_at)
             VALUES (:bid, :pid, :amount, "processed", NOW())'
        );
        $stmt->execute([':bid' => $bookingId, ':pid' => $paymentId, ':amount' => $amount]);
        return $stmt->rowCount() > 0;
    }

    public function getRefundByBooking(int $bookingId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM refunds WHERE booking_id = :bid');
        $stmt->execute([':bid' => $bookingId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function ensureAvatarColumn(): bool
    {
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM users LIKE 'avatar_url'");
            if ($stmt !== false && $stmt->fetch(PDO::FETCH_ASSOC)) {
                return true;
            }
        } catch (\Throwable) {
            // Continue to fallback ALTER attempts below.
        }

        try {
            $this->db->exec(
                'ALTER TABLE users
                 ADD COLUMN IF NOT EXISTS avatar_url VARCHAR(500) NULL AFTER password_hash'
            );
        } catch (\Throwable) {
            try {
                $this->db->exec(
                    'ALTER TABLE users
                     ADD COLUMN avatar_url VARCHAR(500) NULL AFTER password_hash'
                );
            } catch (\Throwable) {
                // Keep app usable even if schema update is blocked.
            }
        }

        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM users LIKE 'avatar_url'");
            return $stmt !== false && (bool) $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Throwable) {
            return false;
        }
    }

}
