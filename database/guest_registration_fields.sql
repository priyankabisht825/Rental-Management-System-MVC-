ALTER TABLE users
ADD COLUMN gender ENUM('male','female','other') NULL AFTER phone,
ADD COLUMN date_of_birth DATE NULL AFTER gender,
ADD COLUMN id_proof_type ENUM('aadhaar','passport','driving_license','voter_id') NULL AFTER date_of_birth,
ADD COLUMN id_proof_number VARCHAR(50) NULL AFTER id_proof_type,
ADD COLUMN id_proof_image VARCHAR(255) NULL AFTER id_proof_number,
ADD COLUMN address_line TEXT NULL AFTER id_proof_image,
ADD COLUMN city VARCHAR(100) NULL AFTER address_line,
ADD COLUMN state VARCHAR(100) NULL AFTER city,
ADD COLUMN country VARCHAR(100) NULL AFTER state,
ADD COLUMN pincode VARCHAR(20) NULL AFTER country;
