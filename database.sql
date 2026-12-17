-- Student Management System: database, table and sample records for MySQL (XAMPP).
-- Import this file through phpMyAdmin (see README.md).
-- It is safe to import twice: it never deletes existing students.

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS student_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE student_management;

CREATE TABLE IF NOT EXISTS students (
    student_id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name     VARCHAR(100) NOT NULL,
    father_name   VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    phone         VARCHAR(20)  NOT NULL,   -- text, so a leading 0 or + is kept
    gender        ENUM('Male', 'Female', 'Other') NOT NULL,
    date_of_birth DATE         NOT NULL,
    department    VARCHAR(100) NOT NULL,
    semester      TINYINT UNSIGNED NOT NULL,
    address       VARCHAR(255) NOT NULL,
    photo         TEXT         NULL,       -- optional: a small JPEG stored as text
    PRIMARY KEY (student_id),
    UNIQUE KEY unique_email (email)        -- two students cannot share an email
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Invented sample records. There are 12, so the table has a second page.
INSERT IGNORE INTO students
    (full_name, father_name, email, phone, gender, date_of_birth, department, semester, address)
VALUES
    ('Ayesha Khan',     'Imran Khan',      'ayesha.khan@example.com',     '0300-0000001', 'Female', '2004-03-14', 'Computer Science',       5, 'House 12, Street 4, Gulberg, Lahore'),
    ('Bilal Ahmed',     'Tariq Ahmed',     'bilal.ahmed@example.com',     '0300-0000002', 'Male',   '2003-11-02', 'Software Engineering',   6, 'Flat 8, Block C, Clifton, Karachi'),
    ('Fatima Noor',     'Noor Muhammad',   'fatima.noor@example.com',     '0300-0000003', 'Female', '2005-07-21', 'Information Technology', 3, 'House 45, Sector F-8, Islamabad'),
    ('Hamza Raza',      'Ali Raza',        'hamza.raza@example.com',      '0300-0000004', 'Male',   '2002-01-30', 'Electrical Engineering', 8, 'Street 9, Satellite Town, Rawalpindi'),
    ('Sana Malik',      'Javed Malik',     'sana.malik@example.com',      '0300-0000005', 'Female', '2004-09-09', 'Business Administration',4, 'House 3, Model Town, Multan'),
    ('Usman Tariq',     'Tariq Mehmood',   'usman.tariq@example.com',     '0300-0000006', 'Male',   '2003-05-17', 'Mathematics',            7, 'Canal Road, Faisalabad'),
    ('Maria Joseph',    'Joseph Patrick',  'maria.joseph@example.com',    '0300-0000007', 'Female', '2005-12-25', 'English',                2, 'House 27, Saddar, Karachi'),
    ('Zain Abbas',      'Ghulam Abbas',    'zain.abbas@example.com',      '0300-0000008', 'Male',   '2006-02-11', 'Physics',                1, 'Street 2, University Town, Peshawar'),
    ('Hira Siddiqui',   'Kamran Siddiqui', 'hira.siddiqui@example.com',   '0300-0000009', 'Female', '2003-08-05', 'Software Engineering',   6, 'Block 5, Gulshan-e-Iqbal, Karachi'),
    ('Omar Farooq',     'Farooq Azam',     'omar.farooq@example.com',     '0300-0000010', 'Male',   '2004-06-28', 'Computer Science',       5, 'House 81, Johar Town, Lahore'),
    ('Nimra Shah',      'Asif Shah',       'nimra.shah@example.com',      '0300-0000011', 'Female', '2005-04-03', 'Information Technology', 3, 'Jinnah Road, Quetta'),
    ('Daniyal Hussain', 'Sajid Hussain',   'daniyal.hussain@example.com', '0300-0000012', 'Male',   '2002-10-19', 'Electrical Engineering', 8, 'Street 14, Cantt, Sialkot');
