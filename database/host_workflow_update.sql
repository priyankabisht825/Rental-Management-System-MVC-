-- Run this on an existing database if users table was created before host approval was added.
ALTER TABLE users
ADD COLUMN host_status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending';

UPDATE users u
JOIN user_roles ur ON ur.user_id = u.user_id AND ur.role = 'host'
SET u.host_status = 'pending'
WHERE u.host_status IS NULL OR u.host_status = '';

UPDATE users u
JOIN user_roles ur ON ur.user_id = u.user_id AND ur.role = 'admin'
SET u.host_status = 'approved';
