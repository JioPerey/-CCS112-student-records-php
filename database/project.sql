CREATE DATABASE IF NOT EXISTS student_records_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE student_records_db;

DROP TABLE IF EXISTS students;

CREATE TABLE students (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_number VARCHAR(10) NOT NULL,
  first_name VARCHAR(50) NOT NULL,
  last_name VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  birth_date DATE NOT NULL,
  gender VARCHAR(20) NOT NULL,
  course VARCHAR(100) NOT NULL,
  year_level TINYINT UNSIGNED NOT NULL,
  contact_number VARCHAR(13) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_students_student_number (student_number),
  UNIQUE KEY uq_students_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO students
  (student_number, first_name, last_name, email, birth_date, gender, course, year_level, contact_number)
VALUES
  ('2026-00001', 'Raymarc', 'Pasague', 'raymarcpasague@gmail.com', '2006-03-14', 'Male', 'BS Computer Science', 1, '09171234567'),
  ('2026-00002', 'Jillian', 'Tabanganay', 'jilliantabanganay@gmail.com', '2005-11-02', 'Female', 'BS Information Technology', 2, '09281234568'),
  ('2025-00103', 'Kenneth', 'Pama', 'kennethpama@gmail.com', '2004-07-21', 'Male', 'BS Information Systems', 3, '09351234569'),
  ('2024-00045', 'Kristel', 'Rebana', 'kristelrebana@gmail.com', '2003-01-30', 'Female', 'BS Computer Science', 4, '09451234570'),
  ('2026-00007', 'Axel', 'Remojo', 'axelremojo@gmail.com', '2006-09-08', 'Prefer not to say', 'BS Entertainment and Multimedia Computing', 1, '09561234571');
