CREATE DATABASE IF NOT EXISTS uni_portal CHARACTER SET utf8mb4;
USE uni_portal;

DROP TABLE IF EXISTS results, enrollments, courses, users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(20) UNIQUE,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  department VARCHAR(50) DEFAULT 'CIS',
  semester TINYINT DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(15) NOT NULL UNIQUE,
  title VARCHAR(150) NOT NULL,
  credit DECIMAL(3,1) NOT NULL DEFAULT 3.0,
  department VARCHAR(50) NOT NULL,
  semester TINYINT NOT NULL,
  capacity INT NOT NULL DEFAULT 50,
  instructor VARCHAR(100)
);

CREATE TABLE enrollments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  course_id INT NOT NULL,
  enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_enroll (user_id, course_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  enrollment_id INT NOT NULL UNIQUE,
  marks DECIMAL(5,2) NOT NULL,
  grade VARCHAR(3) NOT NULL,
  grade_point DECIMAL(3,2) NOT NULL,
  published TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE
);

-- Default accounts: admin@uni.edu / admin123 ; student@uni.edu / student123
INSERT INTO users (student_id,name,email,password,role,department,semester) VALUES
(NULL,'System Admin','admin@uni.edu','$2y$10$U0AbfyYKXDm8hKek.f8DdODjc0kz6DaAK.d2H4sI8vrogxMlN7cA6','admin','Admin',0),
('2026001','Demo Student','student@uni.edu','$2y$10$R/HZbyk3fX4SMbYTDEwdVu8EtTr18pUTrSTGHxW5OsQobq2V.r7Te','student','CIS',1);

INSERT INTO courses (code,title,credit,department,semester,capacity,instructor) VALUES
('CIS101','Introduction to Programming',3.0,'CIS',1,60,'Dr. Rahman'),
('CIS102','Programming Lab',1.5,'CIS',1,60,'Ms. Akter'),
('MAT101','Calculus I',3.0,'CIS',1,60,'Dr. Hossain'),
('PHY101','Physics I',3.0,'CIS',1,60,'Dr. Karim'),
('CIS201','Data Structures',3.0,'CIS',2,50,'Dr. Islam'),
('CIS202','Web Engineering',3.0,'CIS',2,50,'Mr. Chowdhury'),
('CIS203','Database Systems',3.0,'CIS',2,50,'Dr. Sultana');
