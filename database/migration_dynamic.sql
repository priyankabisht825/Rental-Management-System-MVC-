
-- 1. Extend properties with type, beds, baths, area, amenities
ALTER TABLE properties
    ADD COLUMN IF NOT EXISTS property_type  ENUM('Villa','Apartment','Family House','Studio','Penthouse','Condo') NOT NULL DEFAULT 'Apartment' AFTER description,
    ADD COLUMN IF NOT EXISTS listing_status ENUM('For Rent','For Sale')  NOT NULL DEFAULT 'For Rent'   AFTER property_type,
    ADD COLUMN IF NOT EXISTS beds           TINYINT UNSIGNED NOT NULL DEFAULT 2          AFTER listing_status,
    ADD COLUMN IF NOT EXISTS baths          TINYINT UNSIGNED NOT NULL DEFAULT 1          AFTER beds,
    ADD COLUMN IF NOT EXISTS area_sqft      MEDIUMINT UNSIGNED NOT NULL DEFAULT 900      AFTER baths,
    ADD COLUMN IF NOT EXISTS amenities      JSON NULL                                    AFTER area_sqft;

-- 2. Agents table 
CREATE TABLE IF NOT EXISTS agents (
    agent_id    INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    user_id     INT           NOT NULL,
    title       VARCHAR(120)  NOT NULL DEFAULT 'Real Estate Agent',
    bio         TEXT          NULL,
    phone       VARCHAR(30)   NULL,
    photo_url   VARCHAR(500)  NULL,
    expertise   JSON          NULL,    -- ["Luxury Homes","Rentals",…]
    is_active   BOOLEAN       NOT NULL DEFAULT 1,
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (agent_id),
    UNIQUE KEY uq_agent_user (user_id),
    CONSTRAINT fk_agents_user FOREIGN KEY (user_id) REFERENCES users(user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Seed property enhancements (match existing property_ids 1-6)
UPDATE properties SET
    property_type  = 'Villa',
    listing_status = 'For Rent',
    beds = 4, baths = 3, area_sqft = 4200,
    amenities = '["Pool","WiFi","Air Conditioning","Heating","Security","Parking"]'
WHERE property_id = 1;

UPDATE properties SET
    property_type  = 'Family House',
    listing_status = 'For Sale',
    beds = 5, baths = 4, area_sqft = 6800,
    amenities = '["WiFi","Air Conditioning","Heating","Gym","Security","Garden"]'
WHERE property_id = 2;

UPDATE properties SET
    property_type  = 'Penthouse',
    listing_status = 'For Rent',
    beds = 3, baths = 3, area_sqft = 3100,
    amenities = '["Concierge","Pool","WiFi","Air Conditioning","Cable TV","Security"]'
WHERE property_id = 3;

UPDATE properties SET
    property_type  = 'Villa',
    listing_status = 'For Sale',
    beds = 4, baths = 4, area_sqft = 5000,
    amenities = '["Pool","WiFi","Heating","Air Conditioning","Fireplace","Parking"]'
WHERE property_id = 4;

UPDATE properties SET
    property_type  = 'Family House',
    listing_status = 'For Rent',
    beds = 3, baths = 2, area_sqft = 2800,
    amenities = '["Pool","WiFi","Air Conditioning","Smart Home","Security","Garden"]'
WHERE property_id = 5;

UPDATE properties SET
    property_type  = 'Studio',
    listing_status = 'For Rent',
    beds = 1, baths = 1, area_sqft = 620,
    amenities = '["WiFi","Air Conditioning","Cable TV","Security","Doorman"]'
WHERE property_id = 6;

-- 4. Seed agents (map to existing approved hosts: user_id 1 and 3)
INSERT IGNORE INTO agents (agent_id, user_id, title, bio, phone, photo_url, expertise) VALUES
(1, 1, 'Senior Real Estate Expert',
 'With over 10 years of experience in the luxury market, Priyanka specialises in premium villas and high-end residential sales across the USA.',
 '+91 98765 43210',
 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=400&q=80',
 '["Luxury Homes","Villas","Investment Properties","NYC Market"]'),

(2, 3, 'Residential Consultant',
 'David brings deep expertise in European and American real estate markets with a focus on contemporary apartment living and high-yield rentals.',
 '+49 30 555 0103',
 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=400&q=80',
 '["Apartments","Penthouses","Rentals","Commercial Properties"]');

-- 5. Add extra property images so gallery works
INSERT IGNORE INTO property_images (property_id, image_url, is_primary) VALUES
(1, 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=900&q=80', 0),
(1, 'https://images.unsplash.com/photo-1567767292278-a4f21aa2d36e?auto=format&fit=crop&w=900&q=80', 0),
(2, 'https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?auto=format&fit=crop&w=900&q=80', 0),
(3, 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=80', 0),
(5, 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=900&q=80', 0),
(6, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=900&q=80', 0);
