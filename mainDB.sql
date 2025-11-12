
CREATE DATABASE IF NOT EXISTS project_ofWeb;
USE project_ofWeb;

DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS rentals;
DROP TABLE IF EXISTS flat_photos;
DROP TABLE IF EXISTS flats;
DROP TABLE IF EXISTS accounts;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
                       id INT AUTO_INCREMENT PRIMARY KEY,
                       national_id VARCHAR(20),
                       name VARCHAR(100),
                       address TEXT,
                       city VARCHAR(50),
                       postal_code VARCHAR(10),
                       dob DATE,
                       email VARCHAR(100),
                       phone VARCHAR(20),
                       mobile VARCHAR(20),
                       role VARCHAR(20),
                       photo_path VARCHAR(255),
                       bank_name VARCHAR(100),
                       bank_branch VARCHAR(100),
                       account_number VARCHAR(50)
);

CREATE TABLE accounts (
                          user_id INT,
                          username VARCHAR(100),
                          password VARCHAR(100),
                          PRIMARY KEY (user_id)
);

CREATE TABLE flats (
                       id INT AUTO_INCREMENT PRIMARY KEY,
                       owner_id INT,
                       ref_number VARCHAR(10),
                       address TEXT,
                       city VARCHAR(50),
                       postal_code VARCHAR(10),
                       price DECIMAL(10,2),
                       availability_start DATE,
                       availability_end DATE,
                       bedrooms INT,
                       bathrooms INT,
                       size INT,
                       heating BOOLEAN,
                       air_conditioning BOOLEAN,
                       access_control BOOLEAN,
                       parking BOOLEAN,
                       backyard VARCHAR(20),
                       playground BOOLEAN,
                       storage BOOLEAN,
                       rent_conditions TEXT,
                       approved BOOLEAN
);

CREATE TABLE flat_photos (
                             id INT AUTO_INCREMENT PRIMARY KEY,
                             flat_id INT,
                             photo_path VARCHAR(255),
                             is_primary BOOLEAN
);

CREATE TABLE rentals (
                         id INT AUTO_INCREMENT PRIMARY KEY,
                         flat_id INT,
                         customer_id INT,
                         start_date DATE,
                         end_date DATE,
                         total_price DECIMAL(10,2),
                         payment_status VARCHAR(20),
                         card_number VARCHAR(16),
                         card_name VARCHAR(100),
                         card_expiry VARCHAR(7),
                         status VARCHAR(20)
);

CREATE TABLE messages (
                          id INT AUTO_INCREMENT PRIMARY KEY,
                          title VARCHAR(255),
                          body TEXT,
                          sender_id INT,
                          receiver_id INT,
                          related_flat_id INT,
                          related_rental_id INT,
                          is_read BOOLEAN,
                          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE appointments (
                              id INT AUTO_INCREMENT PRIMARY KEY,
                              flat_id INT,
                              customer_id INT,
                              owner_id INT,
                              appointment_date DATETIME,
                              status VARCHAR(20),
                              notes TEXT
);
SELECT r.*, f.ref_number, u.name AS customer_name, o.name AS owner_name
FROM rentals r
         JOIN flats f ON r.flat_id = f.id
         JOIN users u ON r.customer_id = u.id
         JOIN users o ON f.owner_id = o.id;


INSERT INTO users (national_id, name, address, city, postal_code, dob, email, phone, mobile, role, photo_path, bank_name, bank_branch, account_number)
VALUES
    ('M12345678', 'System Manager', 'Birzeit University, Computer Science Department', 'Birzeit', NULL, '1980-01-01', 'manager@birzeitflatrent.com', '02-2982000', '0599123456', 'manager', NULL, NULL, NULL, NULL),
    ('O87654321', 'Flat Owner', '123 Main St, Al-Bireh', 'Ramallah', NULL, '1985-05-15', 'owner@birzeitflatrent.com', '02-2954321', '0599876543', 'owner', NULL, 'Bank of Palestine', 'Al-Bireh Branch', 'PS12ABCD3456789'),
    ('C45678912', 'Rental Customer', '45 University St, Birzeit', 'Birzeit', NULL, '1995-08-20', 'customer@birzeitflatrent.com', '02-2945678', '0598765432', 'customer', NULL, NULL, NULL, NULL);

INSERT INTO accounts (user_id, username, password)
VALUES
    (1, 'manager@birzeitflatrent.com', 'password'),
    (2, 'owner@birzeitflatrent.com', 'password'),
    (3, 'customer@birzeitflatrent.com', 'password');

INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end, bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES
    (2, 'FLT001', '15 Olive Tree St, Al-Masyoun', 'Ramallah', '00972', 500.00, '2024-06-01', '2025-05-31', 2, 1, 85, TRUE, TRUE, TRUE, TRUE, 'shared', FALSE, TRUE, 'Fully furnished, minimum 6 months rental', TRUE),
    (2, 'FLT002', '45 Al-Irsal Street', 'Ramallah', '00972', 850.00, '2024-07-01', '2025-06-30', 3, 2, 120, TRUE, TRUE, TRUE, TRUE, 'private', TRUE, TRUE, 'Minimum 1 year lease, pets allowed with deposit', TRUE),
    (2, 'FLT004', '8 Mount Gerizim View', 'Nablus', '00972', 600.00, '2024-08-01', '2025-07-31', 2, 2, 95, TRUE, TRUE, TRUE, TRUE, 'shared', FALSE, TRUE, 'Furnished, includes fiber internet', TRUE),
    (2, 'FLT009', '12 University Street', 'Birzeit', '00972', 250.00, '2024-09-01', '2025-01-31', 1, 1, 55, TRUE, FALSE, FALSE, FALSE, 'none', FALSE, FALSE, 'Students only, shared kitchen', FALSE);

INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES
    (1, 'uploads/flat_1_1.jpg', TRUE),
    (1, 'uploads/flat_1_2.jpg', TRUE),
    (1, 'uploads/flat_1_3.jpg', TRUE);

INSERT INTO rentals (flat_id, customer_id, start_date, end_date, total_price, payment_status, card_number, card_name, card_expiry, status)
VALUES
    (1, 3, '2024-06-15', '2024-12-15', 3000.00, 'paid', '123456789', 'Rental Customer', '12/2025', 'confirmed');

INSERT INTO messages (title, body, sender_id, receiver_id, related_flat_id, is_read)
VALUES
    ('Welcome to Birzeit Flat Rent', 'Thank you for registering with us!', 1, 3, NULL, FALSE),
    ('Your flat has been approved', 'Your flat listing has been approved and is now visible to customers.', 1, 2, 1, FALSE),
    ('Viewing appointment request', 'I would like to schedule a viewing for your flat.', 3, 2, 1, FALSE);

INSERT INTO appointments (flat_id, customer_id, owner_id, appointment_date, status)
VALUES
    (1, 3, 2, '2024-06-10 14:00:00', 'confirmed');

-- Additional generated flats, rentals, and photos
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT005', 'Address 5', 'City1', '00972', 350.00, '2025-01-01', '2025-12-31',
        3, 2, 60, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 5', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (5, 'uploads/flat_5_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (5, 'uploads/flat_5_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (5, 'uploads/flat_5_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT006', 'Address 6', 'City2', '00972', 360.00, '2025-01-01', '2025-12-31',
        1, 1, 62, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 6', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (6, 'uploads/flat_6_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (6, 'uploads/flat_6_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (6, 'uploads/flat_6_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT007', 'Address 7', 'City3', '00972', 370.00, '2025-01-01', '2025-12-31',
        2, 2, 64, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 7', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (7, 'uploads/flat_7_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (7, 'uploads/flat_7_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (7, 'uploads/flat_7_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT008', 'Address 8', 'City0', '00972', 380.00, '2025-01-01', '2025-12-31',
        3, 1, 66, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 8', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (8, 'uploads/flat_8_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (8, 'uploads/flat_8_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (8, 'uploads/flat_8_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT009', 'Address 9', 'City1', '00972', 390.00, '2025-01-01', '2025-12-31',
        1, 2, 68, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 9', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (9, 'uploads/flat_9_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (9, 'uploads/flat_9_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (9, 'uploads/flat_9_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT010', 'Address 10', 'City2', '00972', 400.00, '2025-01-01', '2025-12-31',
        2, 1, 70, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 10', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (10, 'uploads/flat_10_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (10, 'uploads/flat_10_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (10, 'uploads/flat_10_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT011', 'Address 11', 'City3', '00972', 410.00, '2025-01-01', '2025-12-31',
        3, 2, 72, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 11', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (11, 'uploads/flat_11_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (11, 'uploads/flat_11_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (11, 'uploads/flat_11_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT012', 'Address 12', 'City0', '00972', 420.00, '2025-01-01', '2025-12-31',
        1, 1, 74, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 12', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (12, 'uploads/flat_12_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (12, 'uploads/flat_12_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (12, 'uploads/flat_12_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT013', 'Address 13', 'City1', '00972', 430.00, '2025-01-01', '2025-12-31',
        2, 2, 76, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 13', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (13, 'uploads/flat_13_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (13, 'uploads/flat_13_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (13, 'uploads/flat_13_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT014', 'Address 14', 'City2', '00972', 440.00, '2025-01-01', '2025-12-31',
        3, 1, 78, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 14', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (14, 'uploads/flat_14_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (14, 'uploads/flat_14_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (14, 'uploads/flat_14_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT015', 'Address 15', 'City3', '00972', 450.00, '2025-01-01', '2025-12-31',
        1, 2, 80, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 15', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (15, 'uploads/flat_15_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (15, 'uploads/flat_15_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (15, 'uploads/flat_15_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT016', 'Address 16', 'City0', '00972', 460.00, '2025-01-01', '2025-12-31',
        2, 1, 82, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 16', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (16, 'uploads/flat_16_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (16, 'uploads/flat_16_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (16, 'uploads/flat_16_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT017', 'Address 17', 'City1', '00972', 470.00, '2025-01-01', '2025-12-31',
        3, 2, 84, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 17', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (17, 'uploads/flat_17_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (17, 'uploads/flat_17_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (17, 'uploads/flat_17_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT018', 'Address 18', 'City2', '00972', 480.00, '2025-01-01', '2025-12-31',
        1, 1, 86, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 18', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (18, 'uploads/flat_18_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (18, 'uploads/flat_18_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (18, 'uploads/flat_18_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT019', 'Address 19', 'City3', '00972', 490.00, '2025-01-01', '2025-12-31',
        2, 2, 88, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 19', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (19, 'uploads/flat_19_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (19, 'uploads/flat_19_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (19, 'uploads/flat_19_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT020', 'Address 20', 'City0', '00972', 500.00, '2025-01-01', '2025-12-31',
        3, 1, 90, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 20', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (20, 'uploads/flat_20_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (20, 'uploads/flat_20_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (20, 'uploads/flat_20_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT021', 'Address 21', 'City1', '00972', 510.00, '2025-01-01', '2025-12-31',
        1, 2, 92, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 21', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (21, 'uploads/flat_21_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (21, 'uploads/flat_21_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (21, 'uploads/flat_21_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT022', 'Address 22', 'City2', '00972', 520.00, '2025-01-01', '2025-12-31',
        2, 1, 94, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 22', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (22, 'uploads/flat_22_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (22, 'uploads/flat_22_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (22, 'uploads/flat_22_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT023', 'Address 23', 'City3', '00972', 530.00, '2025-01-01', '2025-12-31',
        3, 2, 96, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 23', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (23, 'uploads/flat_23_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (23, 'uploads/flat_23_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (23, 'uploads/flat_23_3.jpg', FALSE);
INSERT INTO flats (owner_id, ref_number, address, city, postal_code, price, availability_start, availability_end,
                   bedrooms, bathrooms, size, heating, air_conditioning, access_control, parking, backyard, playground, storage, rent_conditions, approved)
VALUES (2, 'FLT024', 'Address 24', 'City0', '00972', 540.00, '2025-01-01', '2025-12-31',
        1, 1, 98, TRUE, FALSE, TRUE, FALSE, 'shared', FALSE, TRUE, 'Test condition for flat 24', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (24, 'uploads/flat_24_1.jpg', TRUE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (24, 'uploads/flat_24_2.jpg', FALSE);
INSERT INTO flat_photos (flat_id, photo_path, is_primary)
VALUES (24, 'uploads/flat_24_3.jpg', FALSE);
INSERT INTO rentals (flat_id, customer_id, start_date, end_date, total_price,
                     payment_status, card_number, card_name, card_expiry, status)
VALUES (5, 3, '2025-01-01', '2025-07-01', 2100.00, 'paid', '1111222233330005', 'Rental Customer', '12/2026', 'confirmed');
INSERT INTO rentals (flat_id, customer_id, start_date, end_date, total_price,
                     payment_status, card_number, card_name, card_expiry, status)
VALUES (6, 3, '2025-01-01', '2025-07-01', 2160.00, 'paid', '1111222233330006', 'Rental Customer', '12/2026', 'confirmed');
INSERT INTO rentals (flat_id, customer_id, start_date, end_date, total_price,
                     payment_status, card_number, card_name, card_expiry, status)
VALUES (7, 3, '2025-01-01', '2025-07-01', 2220.00, 'paid', '1111222233330007', 'Rental Customer', '12/2026', 'confirmed');
INSERT INTO rentals (flat_id, customer_id, start_date, end_date, total_price,
                     payment_status, card_number, card_name, card_expiry, status)
VALUES (8, 3, '2025-01-01', '2025-07-01', 2280.00, 'paid', '1111222233330008', 'Rental Customer', '12/2026', 'confirmed');
INSERT INTO rentals (flat_id, customer_id, start_date, end_date, total_price,
                     payment_status, card_number, card_name, card_expiry, status)
VALUES (9, 3, '2025-01-01', '2025-07-01', 2340.00, 'paid', '1111222233330009', 'Rental Customer', '12/2026', 'confirmed');
INSERT INTO rentals (flat_id, customer_id, start_date, end_date, total_price,
                     payment_status, card_number, card_name, card_expiry, status)
VALUES (10, 3, '2025-01-01', '2025-07-01', 2400.00, 'paid', '1111222233330010', 'Rental Customer', '12/2026', 'confirmed');
INSERT INTO rentals (flat_id, customer_id, start_date, end_date, total_price,
                     payment_status, card_number, card_name, card_expiry, status)
VALUES (11, 3, '2025-01-01', '2025-07-01', 2460.00, 'paid', '1111222233330011', 'Rental Customer', '12/2026', 'confirmed');
INSERT INTO rentals (flat_id, customer_id, start_date, end_date, total_price,
                     payment_status, card_number, card_name, card_expiry, status)
VALUES (12, 3, '2025-01-01', '2025-07-01', 2520.00, 'paid', '1111222233330012', 'Rental Customer', '12/2026', 'confirmed');
INSERT INTO rentals (flat_id, customer_id, start_date, end_date, total_price,
                     payment_status, card_number, card_name, card_expiry, status)
VALUES (13, 3, '2025-01-01', '2025-07-01', 2580.00, 'paid', '1111222233330013', 'Rental Customer', '12/2026', 'confirmed');
INSERT INTO rentals (flat_id, customer_id, start_date, end_date, total_price,
                     payment_status, card_number, card_name, card_expiry, status)
VALUES (14, 3, '2025-01-01', '2025-07-01', 2640.00, 'paid', '1111222233330014', 'Rental Customer', '12/2026', 'confirmed');
INSERT INTO messages (title, body, sender_id, receiver_id, related_flat_id, is_read)
VALUES
    ('New Rental Inquiry', 'Hello, I am interested in Flat FLT004.', 3, 2, 3, FALSE),
    ('Rent Status', 'Your flat FLT009 was rejected due to missing documents.', 1, 2, 4, FALSE);
-- Original flat photos (flat ID 1)
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/1/flat_1_1.jpg' WHERE id = 1;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/1/flat_1_2.jpg' WHERE id = 2;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/1/flat_1_3.jpg' WHERE id = 3;

-- Flat ID 5 photos
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/5/flat_5_1.jpg' WHERE flat_id = 5 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/5/flat_5_2.jpg' WHERE flat_id = 5 AND is_primary = FALSE AND photo_path LIKE '%flat_5_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/5/flat_5_3.jpg' WHERE flat_id = 5 AND is_primary = FALSE AND photo_path LIKE '%flat_5_3%';

-- Flat ID 6 photos
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/6/flat_6_1.jpg' WHERE flat_id = 6 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/6/flat_6_2.jpg' WHERE flat_id = 6 AND is_primary = FALSE AND photo_path LIKE '%flat_6_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/6/flat_6_3.jpg' WHERE flat_id = 6 AND is_primary = FALSE AND photo_path LIKE '%flat_6_3%';

-- Continue this pattern for all flats (7-24)
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/7/flat_7_1.jpg' WHERE flat_id = 7 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/7/flat_7_2.jpg' WHERE flat_id = 7 AND is_primary = FALSE AND photo_path LIKE '%flat_7_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/7/flat_7_3.jpg' WHERE flat_id = 7 AND is_primary = FALSE AND photo_path LIKE '%flat_7_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/8/flat_8_1.jpg' WHERE flat_id = 8 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/8/flat_8_2.jpg' WHERE flat_id = 8 AND is_primary = FALSE AND photo_path LIKE '%flat_8_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/8/flat_8_3.jpg' WHERE flat_id = 8 AND is_primary = FALSE AND photo_path LIKE '%flat_8_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/9/flat_9_1.jpg' WHERE flat_id = 9 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/9/flat_9_2.jpg' WHERE flat_id = 9 AND is_primary = FALSE AND photo_path LIKE '%flat_9_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/9/flat_9_3.jpg' WHERE flat_id = 9 AND is_primary = FALSE AND photo_path LIKE '%flat_9_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/10/flat_10_1.jpg' WHERE flat_id = 10 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/10/flat_10_2.jpg' WHERE flat_id = 10 AND is_primary = FALSE AND photo_path LIKE '%flat_10_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/10/flat_10_3.jpg' WHERE flat_id = 10 AND is_primary = FALSE AND photo_path LIKE '%flat_10_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/11/flat_11_1.jpg' WHERE flat_id = 11 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/11/flat_11_2.jpg' WHERE flat_id = 11 AND is_primary = FALSE AND photo_path LIKE '%flat_11_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/11/flat_11_3.jpg' WHERE flat_id = 11 AND is_primary = FALSE AND photo_path LIKE '%flat_11_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/12/flat_12_1.jpg' WHERE flat_id = 12 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/12/flat_12_2.jpg' WHERE flat_id = 12 AND is_primary = FALSE AND photo_path LIKE '%flat_12_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/12/flat_12_3.jpg' WHERE flat_id = 12 AND is_primary = FALSE AND photo_path LIKE '%flat_12_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/13/flat_13_1.jpg' WHERE flat_id = 13 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/13/flat_13_2.jpg' WHERE flat_id = 13 AND is_primary = FALSE AND photo_path LIKE '%flat_13_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/13/flat_13_3.jpg' WHERE flat_id = 13 AND is_primary = FALSE AND photo_path LIKE '%flat_13_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/14/flat_14_1.jpg' WHERE flat_id = 14 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/14/flat_14_2.jpg' WHERE flat_id = 14 AND is_primary = FALSE AND photo_path LIKE '%flat_14_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/14/flat_14_3.jpg' WHERE flat_id = 14 AND is_primary = FALSE AND photo_path LIKE '%flat_14_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/15/flat_15_1.jpg' WHERE flat_id = 15 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/15/flat_15_2.jpg' WHERE flat_id = 15 AND is_primary = FALSE AND photo_path LIKE '%flat_15_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/15/flat_15_3.jpg' WHERE flat_id = 15 AND is_primary = FALSE AND photo_path LIKE '%flat_15_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/16/flat_16_1.jpg' WHERE flat_id = 16 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/16/flat_16_2.jpg' WHERE flat_id = 16 AND is_primary = FALSE AND photo_path LIKE '%flat_16_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/16/flat_16_3.jpg' WHERE flat_id = 16 AND is_primary = FALSE AND photo_path LIKE '%flat_16_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/17/flat_17_1.jpg' WHERE flat_id = 17 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/17/flat_17_2.jpg' WHERE flat_id = 17 AND is_primary = FALSE AND photo_path LIKE '%flat_17_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/17/flat_17_3.jpg' WHERE flat_id = 17 AND is_primary = FALSE AND photo_path LIKE '%flat_17_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/18/flat_18_1.jpg' WHERE flat_id = 18 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/18/flat_18_2.jpg' WHERE flat_id = 18 AND is_primary = FALSE AND photo_path LIKE '%flat_18_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/18/flat_18_3.jpg' WHERE flat_id = 18 AND is_primary = FALSE AND photo_path LIKE '%flat_18_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/19/flat_19_1.jpg' WHERE flat_id = 19 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/19/flat_19_2.jpg' WHERE flat_id = 19 AND is_primary = FALSE AND photo_path LIKE '%flat_19_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/19/flat_19_3.jpg' WHERE flat_id = 19 AND is_primary = FALSE AND photo_path LIKE '%flat_19_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/20/flat_20_1.jpg' WHERE flat_id = 20 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/20/flat_20_2.jpg' WHERE flat_id = 20 AND is_primary = FALSE AND photo_path LIKE '%flat_20_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/20/flat_20_3.jpg' WHERE flat_id = 20 AND is_primary = FALSE AND photo_path LIKE '%flat_20_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/21/flat_21_1.jpg' WHERE flat_id = 21 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/21/flat_21_2.jpg' WHERE flat_id = 21 AND is_primary = FALSE AND photo_path LIKE '%flat_21_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/21/flat_21_3.jpg' WHERE flat_id = 21 AND is_primary = FALSE AND photo_path LIKE '%flat_21_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/22/flat_22_1.jpg' WHERE flat_id = 22 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/22/flat_22_2.jpg' WHERE flat_id = 22 AND is_primary = FALSE AND photo_path LIKE '%flat_22_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/22/flat_22_3.jpg' WHERE flat_id = 22 AND is_primary = FALSE AND photo_path LIKE '%flat_22_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/23/flat_23_1.jpg' WHERE flat_id = 23 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/23/flat_23_2.jpg' WHERE flat_id = 23 AND is_primary = FALSE AND photo_path LIKE '%flat_23_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/23/flat_23_3.jpg' WHERE flat_id = 23 AND is_primary = FALSE AND photo_path LIKE '%flat_23_3%';

UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/24/flat_24_1.jpg' WHERE flat_id = 24 AND is_primary = TRUE;
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/24/flat_24_2.jpg' WHERE flat_id = 24 AND is_primary = FALSE AND photo_path LIKE '%flat_24_2%';
UPDATE flat_photos SET photo_path = 'C:/xampp/htdocs/webProj/uploads/flatPhotos/24/flat_24_3.jpg' WHERE flat_id = 24 AND is_primary = FALSE AND photo_path LIKE '%flat_24_3%';
ALTER TABLE flats
    ADD COLUMN title VARCHAR(255) DEFAULT NULL,
ADD COLUMN description TEXT DEFAULT NULL;
UPDATE flats
SET title = 'Cozy Apartment in Ramallah',
    description = 'A cozy 2-bedroom apartment located in the heart of Ramallah, with a shared backyard and modern amenities.'
WHERE id = 1;

UPDATE flats
SET title = 'Spacious Family Home',
    description = 'This spacious 3-bedroom family home in Al-Irsal Street comes with a private backyard and parking space.'
WHERE id = 2;

UPDATE flats
SET title = 'Modern Apartment with Scenic View',
    description = 'Located in Nablus, this 2-bedroom apartment offers a scenic view and includes heating and fiber internet.'
WHERE id = 3;

UPDATE flats
SET title = 'Affordable Student Flat',
    description = 'Ideal for students, this 1-bedroom flat in Birzeit includes a shared kitchen and is close to university amenities.'
WHERE id = 4;
INSERT INTO messages (title, body, sender_id, receiver_id, related_flat_id, is_read)
VALUES
    ('Welcome to Birzeit Flat Rent', 'Thank you for registering with us!', 1, 3, NULL, FALSE),
    ('Your flat has been approved', 'Your flat listing has been approved and is now visible to customers.', 1, 2, 1, FALSE),
    ('Viewing appointment request', 'I would like to schedule a viewing for your flat.', 3, 2, 1, FALSE);
ALTER TABLE messages ADD COLUMN receiver_role ENUM('customer', 'owner', 'manager') NULL;

INSERT INTO messages (title, body, sender_id, receiver_id, receiver_role, is_read)
VALUES
    ('Welcome to the Platform', 'Thank you for joining!', 1, NULL, 'customer', FALSE),
    ('New Flat Approval', 'Your flat listing is under review.', 1, NULL, 'owner', FALSE),
    ('Manager Alert', 'Please review the recent complaints.', 1, NULL, 'manager', FALSE),
    ('Personal Message', 'This is a direct message.', 1, 3, NULL, FALSE);
