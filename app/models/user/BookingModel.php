<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../config/database.php';

class BookingModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = DB::connect();
    }

    public function createBooking(int $guestId, int $propertyId, string $checkIn, string $checkOut, float $totalAmount): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO bookings (guest_id, property_id, check_in, check_out, total_amount, status)
             VALUES (:guest_id, :property_id, :check_in, :check_out, :total_amount, "pending")'
        );
        $stmt->execute([
            ':guest_id'     => $guestId,
            ':property_id'  => $propertyId,
            ':check_in'     => $checkIn,
            ':check_out'    => $checkOut,
            ':total_amount' => $totalAmount,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function createPayment(int $bookingId, int $payerId, float $amount, string $method, array $details = []): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO payments (booking_id, payer_id, amount, method, card_name, card_number, card_expiry, upi_id, status, paid_at)
             VALUES (:booking_id, :payer_id, :amount, :method, :card_name, :card_number, :card_expiry, :upi_id, "success", NOW())'
        );
        $stmt->execute([
            ':booking_id'  => $bookingId,
            ':payer_id'    => $payerId,
            ':amount'      => $amount,
            ':method'      => $method,
            ':card_name'   => $details['card_name']   ?? null,
            ':card_number' => isset($details['card_number']) ? '****' . substr(str_replace(' ', '', $details['card_number']), -4) : null,
            ':card_expiry' => $details['card_expiry']  ?? null,
            ':upi_id'      => $details['upi_id']       ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function getPaymentByBooking(int $bookingId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM payments WHERE booking_id = :bid LIMIT 1');
        $stmt->execute([':bid' => $bookingId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function confirmBooking(int $bookingId): void
    {
        $stmt = $this->db->prepare('UPDATE bookings SET status = "confirmed" WHERE booking_id = :id');
        $stmt->execute([':id' => $bookingId]);

        // Booking confirm hote hi — booked dates ko unavailable mark karo
        $this->markAvailability($bookingId, 0);
    }

    /**
     * Booking ki check_in se check_out tak ki dates ki availability update karo
     * $flag = 0 → unavailable (booked), 1 → available (cancelled)
     */
    public function markAvailability(int $bookingId, int $flag): void
    {
        // Booking ki dates aur property_id fetch karo
        $stmt = $this->db->prepare(
            'SELECT property_id, check_in, check_out FROM bookings WHERE booking_id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $bookingId]);
        $booking = $stmt->fetch();
        if (!$booking) return;

        // Check karo availability table exist karti hai
        $chk = $this->db->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='property_availability'")->fetchColumn();
        if (!$chk) return;

        $upd = $this->db->prepare(
            'UPDATE property_availability
             SET is_available = :flag
             WHERE property_id = :pid AND date >= :check_in AND date < :check_out'
        );
        $upd->execute([
            ':flag'     => $flag,
            ':pid'      => (int)$booking['property_id'],
            ':check_in' => $booking['check_in'],
            ':check_out'=> $booking['check_out'],
        ]);
    }

    public function cancelBooking(int $bookingId): void
    {
        $stmt = $this->db->prepare('UPDATE bookings SET status = "cancelled" WHERE booking_id = :id');
        $stmt->execute([':id' => $bookingId]);

        // Cancel hone par dates wapas available mark karo
        $this->markAvailability($bookingId, 1);
    }

    // ── User se cancel — ownership + status check ─
    public function cancelBookingByUser(int $bookingId, int $userId): bool
    {
        // Sirf confirmed/pending bookings cancel ho sakti hain, sirf apni
        $stmt = $this->db->prepare(
            'UPDATE bookings
             SET status = "cancelled"
             WHERE booking_id = :id
               AND guest_id   = :uid
               AND status     IN ("confirmed", "pending")'
        );
        $stmt->execute([':id' => $bookingId, ':uid' => $userId]);

        if ($stmt->rowCount() > 0) {
            // Dates wapas available karo
            $this->markAvailability($bookingId, 1);
            return true;
        }
        return false;
    }

    public function getBookingById(int $bookingId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT b.*, p.title AS property_title, p.price_per_night,
                    CONCAT(l.city, ", ", l.state) AS location,
                    pi.image_url
             FROM bookings b
             JOIN properties p ON b.property_id = p.property_id
             JOIN locations l ON p.location_id = l.location_id
             LEFT JOIN property_images pi ON pi.property_id = p.property_id AND pi.is_primary = 1
             WHERE b.booking_id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $bookingId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function isPropertyBooked(int $propertyId, string $checkIn, string $checkOut): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM bookings
             WHERE property_id = :pid
               AND status NOT IN ("cancelled")
               AND check_in < :check_out
               AND check_out > :check_in'
        );
        $stmt->execute([':pid' => $propertyId, ':check_in' => $checkIn, ':check_out' => $checkOut]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function getUserBookings(int $userId): array
    {
        // ── Auto-complete: confirmed bookings jinka checkout past ho gaya ──
        $this->db->prepare(
            'UPDATE bookings
             SET status = "completed"
             WHERE guest_id  = :uid
               AND status    = "confirmed"
               AND check_out < CURDATE()'
        )->execute([':uid' => $userId]);

        // ── Fetch all bookings with review status ─────────────────────────
        $stmt = $this->db->prepare(
            'SELECT b.*,
                    p.title AS property_title,
                    CONCAT(l.city, ", ", l.state) AS location,
                    pi.image_url,
                    pay.method,
                    pay.status AS payment_status,
                    IF(r.review_id IS NOT NULL, 1, 0) AS has_review
             FROM bookings b
             JOIN properties p  ON b.property_id  = p.property_id
             JOIN locations l   ON p.location_id  = l.location_id
             LEFT JOIN property_images pi ON pi.property_id = p.property_id AND pi.is_primary = 1
             LEFT JOIN payments pay       ON pay.booking_id = b.booking_id
             LEFT JOIN reviews r          ON r.booking_id   = b.booking_id
             WHERE b.guest_id = :uid
             ORDER BY b.booked_at DESC'
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    // ── Property ki future booked date ranges fetch karo ─
    public function getBookedRanges(int $propertyId): array
    {
        $stmt = $this->db->prepare(
            'SELECT check_in, check_out
             FROM bookings
             WHERE property_id = :pid
               AND status NOT IN ("cancelled")
               AND check_out >= CURDATE()
             ORDER BY check_in ASC'
        );
        $stmt->execute([':pid' => $propertyId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function completeBooking(int $bookingId, int $userId): bool
    {
        // Sirf confirmed bookings complete ho sakti hain
        // aur sirf wahi user jo guest hai
        $stmt = $this->db->prepare(
            'UPDATE bookings
             SET status = "completed"
             WHERE booking_id = :id
               AND guest_id   = :uid
               AND status     = "confirmed"'
        );
        $stmt->execute([':id' => $bookingId, ':uid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    // ── Review submit karo ────────────────────────
    public function submitReview(int $bookingId, int $userId, int $propertyId, int $rating, string $text): bool
    {
        // Sirf completed bookings pe review allowed hai
        $check = $this->db->prepare(
            'SELECT booking_id FROM bookings
             WHERE booking_id = :id AND guest_id = :uid AND status = "completed"
             LIMIT 1'
        );
        $check->execute([':id' => $bookingId, ':uid' => $userId]);
        if (!$check->fetch()) return false;

        // Duplicate review check (UNIQUE KEY uq_review_booking)
        $stmt = $this->db->prepare(
            'INSERT IGNORE INTO reviews
                (booking_id, reviewer_id, property_id, rating, review_text)
             VALUES
                (:booking_id, :reviewer_id, :property_id, :rating, :review_text)'
        );
        $stmt->execute([
            ':booking_id'   => $bookingId,
            ':reviewer_id'  => $userId,
            ':property_id'  => $propertyId,
            ':rating'       => max(1, min(5, $rating)),
            ':review_text'  => trim($text),
        ]);
        return $stmt->rowCount() > 0;
    }

    // ── Check karo review already diya hai ya nahi ─
    public function hasReview(int $bookingId): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM reviews WHERE booking_id = :id'
        );
        $stmt->execute([':id' => $bookingId]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
