

ALTER TABLE `admin_users`
    ADD COLUMN IF NOT EXISTS `phone`       VARCHAR(30)   DEFAULT NULL AFTER `email`,
    ADD COLUMN IF NOT EXISTS `bio`         TEXT          DEFAULT NULL AFTER `phone`,
    ADD COLUMN IF NOT EXISTS `avatar_url`  VARCHAR(500)  DEFAULT NULL AFTER `bio`,
    ADD COLUMN IF NOT EXISTS `theme`       ENUM('light','dark') NOT NULL DEFAULT 'light' AFTER `avatar_url`,
    ADD COLUMN IF NOT EXISTS `notif_email`    TINYINT(1) NOT NULL DEFAULT 1 AFTER `theme`,
    ADD COLUMN IF NOT EXISTS `notif_booking`  TINYINT(1) NOT NULL DEFAULT 1 AFTER `notif_email`,
    ADD COLUMN IF NOT EXISTS `notif_payment`  TINYINT(1) NOT NULL DEFAULT 0 AFTER `notif_booking`,
    ADD COLUMN IF NOT EXISTS `notif_system`   TINYINT(1) NOT NULL DEFAULT 1 AFTER `notif_payment`,
    ADD COLUMN IF NOT EXISTS `two_factor`     TINYINT(1) NOT NULL DEFAULT 0 AFTER `notif_system`,
    ADD COLUMN IF NOT EXISTS `updated_at`  TIMESTAMP    NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER `two_factor`;

ALTER TABLE `users`
    ADD COLUMN IF NOT EXISTS `avatar_url` VARCHAR(500) DEFAULT NULL AFTER `password_hash`;

