-- ================================================================
--  Student Record Management System  –  Database Setup
--  Engine : MySQL 8.0+  |  Charset : utf8mb4
--  Run    : phpMyAdmin ➜ Import  OR  mysql < student_db.sql
-- ================================================================

CREATE DATABASE IF NOT EXISTS student_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_db;

-- ── admins ──────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS admins (
  id         INT          AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(100) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,       -- bcrypt hash
  full_name  VARCHAR(150) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── courses ─────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS courses (
  id          INT          AUTO_INCREMENT PRIMARY KEY,
  course_name VARCHAR(150) NOT NULL,
  course_code VARCHAR(20)  NOT NULL UNIQUE,
  duration    VARCHAR(50)  DEFAULT '4 Years',
  created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── students ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS students (
  id            INT          AUTO_INCREMENT PRIMARY KEY,
  student_id    VARCHAR(30)  NOT NULL UNIQUE,
  full_name     VARCHAR(150) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  phone         VARCHAR(20),
  gender        ENUM('Male','Female','Other') DEFAULT 'Male',
  course_id     INT,
  address       TEXT,
  profile_image VARCHAR(255) DEFAULT 'default.png',
  created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ================================================================
--  SEED DATA
-- ================================================================

-- Default admin  (password = admin123)
INSERT INTO admins (username, password, full_name, email) VALUES
('admin',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'System Administrator',
 'admin@studentms.com');

-- Courses
INSERT INTO courses (course_name, course_code, duration) VALUES
('Bachelor of Computer Science',        'BCS',  '4 Years'),
('Bachelor of Information Technology',  'BIT',  '4 Years'),
('Bachelor of Business Administration', 'BBA',  '3 Years'),
('Bachelor of Commerce',                'BCOM', '3 Years'),
('Bachelor of Arts',                    'BA',   '3 Years'),
('Bachelor of Science',                 'BSC',  '3 Years'),
('Master of Computer Science',          'MCS',  '2 Years'),
('Master of Business Administration',   'MBA',  '2 Years'),
('Bachelor of Engineering',             'BE',   '4 Years'),
('Bachelor of Medicine',                'MBBS', '5 Years');

-- Students (20 sample records)
INSERT INTO students
  (student_id, full_name, email, phone, gender, course_id, address, profile_image)
VALUES
('STU-2024-001','Aarav Sharma',   'aarav.sharma@email.com',  '9876543210','Male',  1,'12 MG Road, New Delhi 110001',       'default.png'),
('STU-2024-002','Priya Verma',    'priya.verma@email.com',   '9876543211','Female',2,'45 Park Street, Mumbai 400001',       'default.png'),
('STU-2024-003','Rohan Mehta',    'rohan.mehta@email.com',   '9876543212','Male',  3,'78 Brigade Road, Bangalore 560001',   'default.png'),
('STU-2024-004','Sneha Patel',    'sneha.patel@email.com',   '9876543213','Female',1,'23 CG Road, Ahmedabad 380001',        'default.png'),
('STU-2024-005','Karan Singh',    'karan.singh@email.com',   '9876543214','Male',  4,'56 Anna Salai, Chennai 600001',       'default.png'),
('STU-2024-006','Ananya Gupta',   'ananya.gupta@email.com',  '9876543215','Female',5,'89 Park Avenue, Kolkata 700001',      'default.png'),
('STU-2024-007','Vikram Joshi',   'vikram.joshi@email.com',  '9876543216','Male',  2,'34 Civil Lines, Jaipur 302001',       'default.png'),
('STU-2024-008','Neha Yadav',     'neha.yadav@email.com',    '9876543217','Female',6,'67 Banjara Hills, Hyderabad 500034',  'default.png'),
('STU-2024-009','Amit Kumar',     'amit.kumar@email.com',    '9876543218','Male',  7,'12 Hazratganj, Lucknow 226001',       'default.png'),
('STU-2024-010','Pooja Reddy',    'pooja.reddy@email.com',   '9876543219','Female',8,'45 Koregaon Park, Pune 411001',       'default.png'),
('STU-2024-011','Rahul Nair',     'rahul.nair@email.com',    '9876543220','Male',  9,'78 MG Road, Kochi 682001',            'default.png'),
('STU-2024-012','Divya Iyer',     'divya.iyer@email.com',    '9876543221','Female',3,'23 T Nagar, Chennai 600017',          'default.png'),
('STU-2024-013','Siddharth Roy',  'siddharth.roy@email.com', '9876543222','Male',  1,'56 Salt Lake, Kolkata 700064',        'default.png'),
('STU-2024-014','Meera Saxena',   'meera.saxena@email.com',  '9876543223','Female',2,'89 Indira Nagar, Bangalore 560038',   'default.png'),
('STU-2024-015','Arjun Chauhan',  'arjun.chauhan@email.com', '9876543224','Male',  5,'34 Sector 15, Chandigarh 160015',     'default.png'),
('STU-2024-016','Kavita Mishra',  'kavita.mishra@email.com', '9876543225','Female',4,'67 Civil Lines, Allahabad 211001',    'default.png'),
('STU-2024-017','Nikhil Bose',    'nikhil.bose@email.com',   '9876543226','Male',  6,'12 Rajarhat, Kolkata 700135',         'default.png'),
('STU-2024-018','Riya Kapoor',    'riya.kapoor@email.com',   '9876543227','Female',8,'45 Greater Kailash, New Delhi 110048','default.png'),
('STU-2024-019','Aditya Bansal',  'aditya.bansal@email.com', '9876543228','Male',  9,'78 Satellite, Ahmedabad 380015',      'default.png'),
('STU-2024-020','Shreya Tiwari',  'shreya.tiwari@email.com', '9876543229','Female',10,'23 Gomti Nagar, Lucknow 226010',    'default.png');
