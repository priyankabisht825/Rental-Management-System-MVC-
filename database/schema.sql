

CREATE TABLE IF NOT EXISTS admin_users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin') NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    user_id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    avatar_url VARCHAR(500) NULL,
    phone VARCHAR(20) NULL,
    gender ENUM('male','female','other') NULL,
    date_of_birth DATE NULL,
    id_proof_type ENUM('aadhaar','passport','driving_license','voter_id') NULL,
    id_proof_number VARCHAR(50) NULL,
    id_proof_image VARCHAR(255) NULL,
    address_line TEXT NULL,
    city VARCHAR(100) NULL,
    state VARCHAR(100) NULL,
    country VARCHAR(100) NULL,
    pincode VARCHAR(20) NULL,
    is_blocked BOOLEAN NOT NULL DEFAULT 0,
    host_status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_roles (
    role_id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    role ENUM('guest','host','admin') NOT NULL,
    assigned_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (role_id),
    UNIQUE KEY uq_user_role (user_id, role),
    CONSTRAINT fk_user_roles_user FOREIGN KEY (user_id) REFERENCES users(user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS locations (
    location_id INT NOT NULL AUTO_INCREMENT,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    pincode VARCHAR(20) NULL,
    PRIMARY KEY (location_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS properties (
    property_id INT NOT NULL AUTO_INCREMENT,
    host_id INT NOT NULL,
    location_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    is_active BOOLEAN NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (property_id),
    CONSTRAINT fk_properties_host FOREIGN KEY (host_id) REFERENCES users(user_id),
    CONSTRAINT fk_properties_location FOREIGN KEY (location_id) REFERENCES locations(location_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS property_images (
    image_id INT NOT NULL AUTO_INCREMENT,
    property_id INT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    is_primary BOOLEAN NOT NULL DEFAULT 0,
    PRIMARY KEY (image_id),
    CONSTRAINT fk_property_images_property FOREIGN KEY (property_id) REFERENCES properties(property_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS property_availability (
    avail_id INT NOT NULL AUTO_INCREMENT,
    property_id INT NOT NULL,
    date DATE NOT NULL,
    is_available BOOLEAN NOT NULL DEFAULT 1,
    PRIMARY KEY (avail_id),
    UNIQUE KEY uq_property_date (property_id, date),
    CONSTRAINT fk_availability_property FOREIGN KEY (property_id) REFERENCES properties(property_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wishlists (
    wishlist_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    property_id INT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (wishlist_id),
    UNIQUE KEY uq_wishlist_user_property (user_id, property_id),
    INDEX idx_wishlist_user (user_id),
    INDEX idx_wishlist_property (property_id),
    CONSTRAINT fk_wishlists_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    CONSTRAINT fk_wishlists_property FOREIGN KEY (property_id) REFERENCES properties(property_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bookings (
    booking_id INT NOT NULL AUTO_INCREMENT,
    guest_id INT NOT NULL,
    property_id INT NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
    booked_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (booking_id),
    CONSTRAINT fk_bookings_guest FOREIGN KEY (guest_id) REFERENCES users(user_id),
    CONSTRAINT fk_bookings_property FOREIGN KEY (property_id) REFERENCES properties(property_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payments (
    payment_id INT NOT NULL AUTO_INCREMENT,
    booking_id INT NOT NULL,
    payer_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    method ENUM('dummy','card','upi') NOT NULL DEFAULT 'card',
    status ENUM('pending','success','failed') NOT NULL DEFAULT 'pending',
    paid_at TIMESTAMP NULL,
    PRIMARY KEY (payment_id),
    UNIQUE KEY uq_payment_booking (booking_id),
    CONSTRAINT fk_payments_booking FOREIGN KEY (booking_id) REFERENCES bookings(booking_id),
    CONSTRAINT fk_payments_payer FOREIGN KEY (payer_id) REFERENCES users(user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reviews (
    review_id INT NOT NULL AUTO_INCREMENT,
    booking_id INT NOT NULL,
    reviewer_id INT NOT NULL,
    property_id INT NOT NULL,
    rating TINYINT NOT NULL,
    review_text TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (review_id),
    UNIQUE KEY uq_review_booking (booking_id),
    CONSTRAINT fk_reviews_booking FOREIGN KEY (booking_id) REFERENCES bookings(booking_id),
    CONSTRAINT fk_reviews_reviewer FOREIGN KEY (reviewer_id) REFERENCES users(user_id),
    CONSTRAINT fk_reviews_property FOREIGN KEY (property_id) REFERENCES properties(property_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sessions (
    session_id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    token VARCHAR(255) NOT NULL,
    login_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL,
    PRIMARY KEY (session_id),
    CONSTRAINT fk_sessions_user FOREIGN KEY (user_id) REFERENCES users(user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notif_types (
    type_id INT NOT NULL AUTO_INCREMENT,
    type_name VARCHAR(50) NOT NULL UNIQUE,
    PRIMARY KEY (type_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notifications (
    notif_id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    booking_id INT NULL,
    type_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN NOT NULL DEFAULT 0,
    sent_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (notif_id),
    CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(user_id),
    CONSTRAINT fk_notifications_booking FOREIGN KEY (booking_id) REFERENCES bookings(booking_id),
    CONSTRAINT fk_notifications_type FOREIGN KEY (type_id) REFERENCES notif_types(type_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO admin_users (id, name, email, password, role) VALUES
(1, 'Priyanka Bisht', 'pb035242@gmail.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT IGNORE INTO users (user_id, name, email, password_hash, phone, is_blocked, host_status, created_at) VALUES
(1, 'Priyanka Bisht', 'admin@realspaces.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+91 98765 43210', 0, 'approved', '2026-04-01 09:00:00'),
(2, 'Julian Vance', 'julian.v@realspaces.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1 310 555 0102', 0, 'pending', '2026-04-04 10:15:00'),
(3, 'David Weber', 'd.weber@luxe.de', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+49 30 555 0103', 0, 'approved', '2026-04-05 12:20:00'),
(4, 'Sarah Chen', 's.chen@outlook.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1 415 555 0104', 0, 'pending', '2026-04-20 13:45:00'),
(5, 'Elena Martinez', 'e.martinez@web.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+34 600 555 105', 0, 'pending', '2026-04-21 08:30:00'),
(6, 'Robert Wilson', 'rob.w@design.co', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1 512 555 0106', 0, 'pending', '2026-04-22 16:10:00'),
(7, 'Marcus Reed', 'marcus.reed@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1 206 555 0107', 0, 'pending', '2026-04-25 18:40:00'),
(8, 'Elena Rossi', 'elena.rossi@traveler.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+39 06 555 0108', 1, 'rejected', '2026-03-18 11:00:00');

INSERT IGNORE INTO user_roles (role_id, user_id, role) VALUES
(1, 1, 'admin'), (2, 2, 'host'), (3, 3, 'host'),
(4, 4, 'guest'), (5, 5, 'guest'), (6, 6, 'guest'),
(7, 7, 'guest'), (8, 8, 'guest');

INSERT IGNORE INTO locations (location_id, city, state, country, pincode) VALUES
(1, 'Malibu', 'California', 'USA', '90210'),
(2, 'Greenwich', 'Connecticut', 'USA', '06830'),
(3, 'New York', 'New York', 'USA', '10001'),
(4, 'Aspen', 'Colorado', 'USA', '81611'),
(5, 'Austin', 'Texas', 'USA', '78701'),
(6, 'Seattle', 'Washington', 'USA', '98101');

INSERT IGNORE INTO properties (property_id, host_id, location_id, title, description, price_per_night, is_active, created_at) VALUES
(1, 2, 1, 'The Azure Heights', 'Oceanfront glass villa with private pool and panoramic coastal views.', 2450.00, 1, '2026-04-08 10:00:00'),
(2, 2, 2, 'Emerald Estate', 'Heritage mansion with landscaped grounds and premium guest suites.', 1900.00, 1, '2026-04-09 11:00:00'),
(3, 3, 3, 'Penthouse Onyx', 'High-rise penthouse with skyline views and concierge access.', 3200.00, 1, '2026-04-10 12:00:00'),
(4, 3, 4, 'The Glass Sanctuary', 'Alpine retreat with warm interiors and floor-to-ceiling glass.', 2850.00, 0, '2026-04-11 13:00:00'),
(5, 2, 5, 'The Geometric Retreat', 'Minimalist villa with pool, smart systems, and quiet workspaces.', 1750.00, 1, '2026-04-12 14:00:00'),
(6, 3, 6, 'Skyline Glass Studio', 'Compact luxury studio near downtown with excellent city access.', 850.00, 1, '2026-04-13 15:00:00');

INSERT IGNORE INTO property_images (image_id, property_id, image_url, is_primary) VALUES
(1, 1, 'https://images.unsplash.com/photo-1613977257363-707ba9348227?auto=format&fit=crop&w=900&q=80', 1),
(2, 2, 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=900&q=80', 1),
(3, 3, 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=80', 1),
(4, 4, 'https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=900&q=80', 1),
(5, 5, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=80', 1),
(6, 6, 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=900&q=80', 1);

INSERT IGNORE INTO bookings (booking_id, guest_id, property_id, check_in, check_out, total_amount, status, booked_at) VALUES
(1, 4, 6, '2026-05-14', '2026-05-17', 2550.00, 'confirmed', '2026-05-01 09:10:00'),
(2, 5, 1, '2026-05-18', '2026-05-23', 12250.00, 'confirmed', '2026-05-02 10:20:00'),
(3, 6, 5, '2026-05-21', '2026-05-24', 5250.00, 'pending', '2026-05-03 11:30:00'),
(4, 7, 3, '2026-04-24', '2026-04-28', 12800.00, 'completed', '2026-04-18 12:40:00'),
(5, 8, 2, '2026-04-15', '2026-04-18', 5700.00, 'cancelled', '2026-04-10 13:50:00'),
(6, 4, 1, '2026-04-04', '2026-04-09', 12250.00, 'completed', '2026-03-28 15:00:00');

INSERT IGNORE INTO payments (payment_id, booking_id, payer_id, amount, method, status, paid_at) VALUES
(1, 1, 4, 2550.00, 'card', 'success', '2026-05-01 09:12:00'),
(2, 2, 5, 12250.00, 'card', 'success', '2026-05-02 10:22:00'),
(3, 3, 6, 5250.00, 'upi', 'pending', '2026-05-03 11:35:00'),
(4, 4, 7, 12800.00, 'card', 'success', '2026-04-18 12:42:00'),
(5, 5, 8, 5700.00, 'dummy', 'failed', '2026-04-10 14:00:00'),
(6, 6, 4, 12250.00, 'card', 'success', '2026-03-28 15:03:00');

INSERT IGNORE INTO reviews (review_id, booking_id, reviewer_id, property_id, rating, review_text, created_at) VALUES
(1, 4, 7, 3, 5, 'The skyline views were stunning and the check-in experience was effortless.', '2026-04-29 10:00:00'),
(2, 6, 4, 1, 5, 'The oceanfront location and interior details made the stay feel exceptional.', '2026-04-10 09:00:00'),
(3, 5, 8, 2, 3, 'Beautiful estate, but the maintenance response was slower than expected.', '2026-04-19 11:30:00');

INSERT IGNORE INTO property_availability (property_id, date, is_available) VALUES
(1, '2026-05-18', 0), (1, '2026-05-19', 0), (3, '2026-05-28', 1), (6, '2026-05-14', 0);

INSERT IGNORE INTO notif_types (type_id, type_name) VALUES
(1, 'booking'), (2, 'payment'), (3, 'review');

INSERT IGNORE INTO notifications (notif_id, user_id, booking_id, type_id, message, is_read, sent_at) VALUES
(1, 2, 2, 1, 'New confirmed booking for The Azure Heights.', 0, '2026-05-02 10:25:00'),
(2, 6, 3, 2, 'Payment is pending for The Geometric Retreat.', 0, '2026-05-03 11:36:00'),
(3, 3, 4, 3, 'A new five-star review was submitted for Penthouse Onyx.', 1, '2026-04-29 10:10:00');
