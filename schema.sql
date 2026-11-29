-- Run this in phpMyAdmin (SQL tab) or: mysql -u root < schema.sql
CREATE DATABASE IF NOT EXISTS bim_lab;
USE bim_lab;

-- Q53 (note: `rank` is a reserved word in MySQL 8, so it must be quoted with backticks)
CREATE TABLE IF NOT EXISTS student_records (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  `rank` INT NOT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  image VARCHAR(255) NULL,
  created_by VARCHAR(50),
  updated_by VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Q54 / Q55 / Q56
CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  duration VARCHAR(50) NOT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  course_id INT NOT NULL,
  fee DECIMAL(10,2) NOT NULL DEFAULT 0,
  rollno VARCHAR(20) NOT NULL UNIQUE,
  phone VARCHAR(15),
  address VARCHAR(150),
  dob DATE,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id)
);

CREATE TABLE IF NOT EXISTS marks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  subject VARCHAR(100) NOT NULL,
  full_marks INT NOT NULL DEFAULT 100,
  obtained INT NOT NULL,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Sample data
INSERT INTO courses (title, duration, status) VALUES ('BIM','4 years','active'),('BBA','4 years','active'),('BCA','4 years','inactive');
INSERT INTO students (name, course_id, fee, rollno, phone, address, dob, status) VALUES
 ('Ram Thapa',1,150000,'BIM-001','9841000001','Lalitpur','2004-03-12','active'),
 ('Sita Sharma',1,150000,'BIM-002','9841000002','Kathmandu','2004-07-21','active'),
 ('Hari Karki',2,140000,'BBA-001','9841000003','Bhaktapur','2003-11-05','inactive');
INSERT INTO marks (student_id, subject, full_marks, obtained) VALUES
 (1,'Web Technology II',100,78),(1,'Database',100,82),(1,'Networking',100,65),(1,'Accounting',100,54),(1,'Statistics',100,71),
 (2,'Web Technology II',100,91),(2,'Database',100,88),(2,'Networking',100,79),(2,'Accounting',100,85),(2,'Statistics',100,90);
