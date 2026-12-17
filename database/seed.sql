SET NAMES utf8mb4;

-- Password for all demo users is: Pass1234
-- Regenerate with: php -r "echo password_hash('Pass1234', PASSWORD_BCRYPT, ['cost' => 10]);"
INSERT INTO users (id, name, email, password_hash, role) VALUES
(1, 'Courtly Owner', 'owner@courtly.test', '$2y$10$6efu2Eb9lGdj5cBNpkynw.UkN44zeUdVhtHFrXHwhpLABYJIp7Vnq', 'owner'),
(2, 'Omar Khaled', 'omar@courtly.test', '$2y$10$6efu2Eb9lGdj5cBNpkynw.UkN44zeUdVhtHFrXHwhpLABYJIp7Vnq', 'customer'),
(3, 'Mariam Hassan', 'mariam@courtly.test', '$2y$10$6efu2Eb9lGdj5cBNpkynw.UkN44zeUdVhtHFrXHwhpLABYJIp7Vnq', 'customer');

INSERT INTO facilities (id, owner_id, name, sport, location, price_per_hour, description, rating, tag, is_active) VALUES
(1, 1, 'Greenfield Football Arena', 'Football', 'New Cairo, Cairo', 450.00, 'A well-maintained outdoor football pitch with evening lighting and changing rooms.', 4.9, 'POPULAR', 1),
(2, 1, 'Baseline Padel Club', 'Padel', 'Maadi, Cairo', 350.00, 'Modern padel courts with quality turf, glass walls, and equipment rental available.', 4.8, 'TOP RATED', 1),
(3, 1, 'Ace Tennis Courts', 'Tennis', 'Heliopolis, Cairo', 250.00, 'Outdoor tennis courts for friendly matches and practice sessions.', 4.7, 'GREAT VALUE', 1),
(4, 1, 'Downtown Basketball Hub', 'Basketball', 'Nasr City, Cairo', 300.00, 'Full-size basketball court with quality flooring and spectator seating.', 4.6, 'INDOOR', 1);

INSERT INTO amenities (id, name) VALUES
(1, 'Floodlights'),
(2, 'Changing rooms'),
(3, 'Parking'),
(4, 'Equipment rental'),
(5, 'Showers'),
(6, 'Cafe'),
(7, 'Racket rental'),
(8, 'Lighting'),
(9, 'Indoor court'),
(10, 'Seating');

INSERT INTO facility_amenities (facility_id, amenity_id) VALUES
(1, 1), (1, 2), (1, 3),
(2, 4), (2, 5), (2, 6),
(3, 7), (3, 8), (3, 3),
(4, 9), (4, 2), (4, 10);

INSERT INTO menu_items (id, label, page, parent_id, allowed_role, sort_order) VALUES
(1, 'Find a court', 'home', NULL, 'any', 1),
(2, 'My reservations', 'my-bookings', NULL, 'customer', 2),
(3, 'Owner portal', 'owner-dashboard', NULL, 'owner', 3),
(4, 'Dashboard', 'owner-dashboard', 3, 'owner', 1),
(5, 'Facilities', 'owner-facilities', 3, 'owner', 2),
(6, 'Availability', 'owner-availability', 3, 'owner', 3),
(7, 'Reservations', 'owner-bookings', 3, 'owner', 4),
(8, 'Analytics', 'owner-analytics', 3, 'owner', 5),
(9, 'Log in', 'login', NULL, 'guest', 10),
(10, 'Create account', 'register', NULL, 'guest', 11);

INSERT INTO bookings (id, reference, user_id, facility_id, booking_date, start_time, hours, total_price, status, payment_method, payment_status) VALUES
(1, 'CR-104582', 2, 1, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '18:00:00', 1, 450.00, 'Confirmed', 'Card', 'Paid'),
(2, 'CR-104601', 3, 2, DATE_ADD(CURDATE(), INTERVAL 5 DAY), '16:00:00', 1, 350.00, 'Confirmed', 'Pay at venue', 'Unpaid');

INSERT INTO booking_slots (booking_id, facility_id, slot_date, slot_hour) VALUES
(1, 1, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 18),
(2, 2, DATE_ADD(CURDATE(), INTERVAL 5 DAY), 16);
