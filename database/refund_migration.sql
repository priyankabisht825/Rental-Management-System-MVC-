-- Add card/upi details to payments table
ALTER TABLE payments
    ADD COLUMN card_name    VARCHAR(100)  NULL AFTER method,
    ADD COLUMN card_number  VARCHAR(20)   NULL AFTER card_name,
    ADD COLUMN card_expiry  VARCHAR(10)   NULL AFTER card_number,
    ADD COLUMN upi_id       VARCHAR(100)  NULL AFTER card_expiry;

-- Refunds table
CREATE TABLE IF NOT EXISTS refunds (
    refund_id   INT NOT NULL AUTO_INCREMENT,
    booking_id  INT NOT NULL,
    payment_id  INT NOT NULL,
    amount      DECIMAL(10,2) NOT NULL,
    status      ENUM('pending','processed') NOT NULL DEFAULT 'pending',
    refunded_at TIMESTAMP NULL,
    PRIMARY KEY (refund_id),
    CONSTRAINT fk_refunds_booking FOREIGN KEY (booking_id) REFERENCES bookings(booking_id),
    CONSTRAINT fk_refunds_payment FOREIGN KEY (payment_id) REFERENCES payments(payment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
