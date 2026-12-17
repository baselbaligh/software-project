SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS blocked_slots;
DROP TABLE IF EXISTS booking_slots;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS facility_amenities;
DROP TABLE IF EXISTS amenities;
DROP TABLE IF EXISTS facilities;
DROP TABLE IF EXISTS menu_items;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer', 'owner') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_user_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE facilities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    sport ENUM('Football', 'Padel', 'Tennis', 'Basketball') NOT NULL,
    location VARCHAR(150) NOT NULL,
    price_per_hour DECIMAL(10,2) NOT NULL,
    description TEXT NULL,
    rating DECIMAL(2,1) NOT NULL DEFAULT 4.8,
    tag VARCHAR(30) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    INDEX idx_facilities_sport (sport),
    CONSTRAINT fk_facilities_owner FOREIGN KEY (owner_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE amenities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL,
    UNIQUE KEY uq_amenity_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE facility_amenities (
    facility_id INT NOT NULL,
    amenity_id INT NOT NULL,
    PRIMARY KEY (facility_id, amenity_id),
    CONSTRAINT fk_fa_facility FOREIGN KEY (facility_id) REFERENCES facilities(id) ON DELETE CASCADE,
    CONSTRAINT fk_fa_amenity FOREIGN KEY (amenity_id) REFERENCES amenities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(12) NOT NULL,
    user_id INT NOT NULL,
    facility_id INT NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    hours TINYINT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('Confirmed', 'Cancelled', 'Pending') NOT NULL DEFAULT 'Confirmed',
    payment_method ENUM('Card', 'Pay at venue') NOT NULL,
    payment_status ENUM('Paid', 'Unpaid', 'Refunded') NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_booking_reference (reference),
    INDEX idx_bookings_user (user_id),
    INDEX idx_bookings_facility_date (facility_id, booking_date),
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_bookings_facility FOREIGN KEY (facility_id) REFERENCES facilities(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE booking_slots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    facility_id INT NOT NULL,
    slot_date DATE NOT NULL,
    slot_hour TINYINT NOT NULL,
    UNIQUE KEY uq_slot (facility_id, slot_date, slot_hour),
    CONSTRAINT fk_bs_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    CONSTRAINT fk_bs_facility FOREIGN KEY (facility_id) REFERENCES facilities(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE blocked_slots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    facility_id INT NOT NULL,
    slot_date DATE NOT NULL,
    slot_hour TINYINT NOT NULL,
    UNIQUE KEY uq_block (facility_id, slot_date, slot_hour),
    CONSTRAINT fk_bl_facility FOREIGN KEY (facility_id) REFERENCES facilities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(50) NOT NULL,
    page VARCHAR(50) NOT NULL,
    parent_id INT NULL,
    allowed_role ENUM('any', 'guest', 'customer', 'owner') NOT NULL DEFAULT 'any',
    sort_order INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_menu_parent FOREIGN KEY (parent_id) REFERENCES menu_items(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
