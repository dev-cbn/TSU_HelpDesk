-- =====================================================================
-- TARABA STATE UNIVERSITY (TSU) CAMPUS ONLINE HELP DESK INFORMATION SYSTEM
-- Database Schema
-- =====================================================================

CREATE DATABASE IF NOT EXISTS tsu_helpdesk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tsu_helpdesk;

-- ---------------------------------------------------------------------
-- Table: users  (students, staff, and admins all live here, split by role)
-- ---------------------------------------------------------------------
CREATE TABLE users (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    full_name       VARCHAR(100)  NOT NULL,
    email           VARCHAR(120)  NOT NULL UNIQUE,
    password        VARCHAR(255)  NOT NULL,
    id_number       VARCHAR(50)   DEFAULT NULL,   -- matric no. for students, staff ID for staff
    phone           VARCHAR(20)   DEFAULT NULL,
    department      VARCHAR(100)  DEFAULT NULL,
    role            ENUM('student','staff','admin') NOT NULL DEFAULT 'student',
    status          ENUM('active','disabled') NOT NULL DEFAULT 'active',
    created_at      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table: categories  (IT, Hostel, Academic, Finance, Exams, General, etc.)
-- ---------------------------------------------------------------------
CREATE TABLE categories (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100) NOT NULL UNIQUE,
    description     VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

INSERT INTO categories (name, description) VALUES
('IT / e-Learning', 'Portal login issues, results, e-library, wifi/network'),
('Hostel & Accommodation', 'Hostel allocation, maintenance, welfare'),
('Academic / Exams', 'Course registration, timetable, exam issues, grades'),
('Finance / Fees', 'School fees, payment receipts, refunds'),
('Admissions', 'Admission status, documentation, screening'),
('General / Others', 'Any issue not covered above');

-- ---------------------------------------------------------------------
-- Table: tickets  (the actual complaints / help requests)
-- ---------------------------------------------------------------------
CREATE TABLE tickets (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    ticket_code     VARCHAR(20) NOT NULL UNIQUE,   -- e.g. TSU-2026-0001
    user_id         INT NOT NULL,
    category_id     INT NOT NULL,
    subject         VARCHAR(150) NOT NULL,
    description     TEXT NOT NULL,
    attachment      VARCHAR(255) DEFAULT NULL,
    priority        ENUM('low','medium','high') NOT NULL DEFAULT 'medium',
    status          ENUM('open','in_progress','resolved','closed') NOT NULL DEFAULT 'open',
    assigned_to     INT DEFAULT NULL,              -- admin/staff user id handling it
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    resolved_at     TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table: ticket_replies  (conversation thread on a ticket)
-- ---------------------------------------------------------------------
CREATE TABLE ticket_replies (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id       INT NOT NULL,
    user_id         INT NOT NULL,
    message         TEXT NOT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table: faqs  (self-help knowledge base)
-- ---------------------------------------------------------------------
CREATE TABLE faqs (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    question        VARCHAR(255) NOT NULL,
    answer          TEXT NOT NULL,
    category_id     INT DEFAULT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO faqs (question, answer, category_id) VALUES
('I forgot my student portal password. What do I do?', 'Click "Forgot Password" on the portal login page and follow the reset instructions sent to your registered email. If you no longer have access to that email, submit a ticket under IT / e-Learning.', 1),
('How do I check my hostel allocation?', 'Hostel allocation status is published on the student portal under "Accommodation". If your name is missing, submit a ticket under Hostel & Accommodation.', 2),
('My result is not showing on the portal.', 'Ensure your fees for the semester are fully paid and you registered the course. If the issue persists after 48 hours, submit a ticket under Academic / Exams.', 3);

-- ---------------------------------------------------------------------
-- Default admin account
-- Email: admin@tsu.edu.ng   Password: Admin@123
-- (hash below corresponds to "Admin@123" using PHP password_hash/BCRYPT)
-- ---------------------------------------------------------------------
INSERT INTO users (full_name, email, password, id_number, department, role)
VALUES ('System Administrator', 'admin@tsu.edu.ng',
'$2y$10$U3HYlIujmBKLdJlSyawzHO9WEu10Q7.fjbaq3kNoxzATm7N8/Jzf2',
'ADM-001', 'ICT Directorate', 'admin');
