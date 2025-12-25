CREATE DATABASE IF NOT EXISTS routine_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE routine_db;

DROP TABLE IF EXISTS schedule;
DROP TABLE IF EXISTS time_slots;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS sections;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS teachers;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL,
    title VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE sections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE time_slots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    day ENUM('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') NOT NULL,
    time_slot_id INT NOT NULL,
    course_id INT NOT NULL,
    section_id INT NOT NULL,
    teacher_id INT NOT NULL,
    room_id INT NOT NULL,
    CONSTRAINT fk_schedule_time_slot FOREIGN KEY (time_slot_id) REFERENCES time_slots(id) ON DELETE CASCADE,
    CONSTRAINT fk_schedule_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    CONSTRAINT fk_schedule_section FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE CASCADE,
    CONSTRAINT fk_schedule_teacher FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    CONSTRAINT fk_schedule_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
    INDEX idx_room_conflict (day, time_slot_id, room_id),
    INDEX idx_teacher_conflict (day, time_slot_id, teacher_id)
) ENGINE=InnoDB;

INSERT INTO admins (username, password_hash) VALUES
('admin', '$2y$10$aHi8sIXcjJikdAe8Dxfbpu6DQSDonw4TGpKFLhUIwQkR4aOwuSKaW');

INSERT INTO teachers (name, email) VALUES
('Dr. Farhana Islam', 'farhana.islam@diu.edu.bd'),
('Mr. Saif Rahman', 'saif.rahman@diu.edu.bd'),
('Ms. Nabila Chowdhury', 'nabila.chowdhury@diu.edu.bd'),
('Mr. Tanvir Ahmed', 'tanvir.ahmed@diu.edu.bd');

INSERT INTO courses (code, title) VALUES
('CSE101', 'Introduction to Programming'),
('CSE102', 'Data Structures'),
('MAT110', 'Discrete Mathematics'),
('CIS210', 'Web Engineering'),
('CIS220', 'Database Systems');

INSERT INTO sections (name) VALUES
('CSE-61_A'),
('CSE-61_B');

INSERT INTO rooms (name) VALUES
('Room 301'),
('Room 302'),
('Room 303'),
('Lab 2');

INSERT INTO time_slots (start_time, end_time) VALUES
('08:30:00', '09:20:00'),
('09:30:00', '10:20:00'),
('10:30:00', '11:20:00'),
('11:30:00', '12:20:00');

INSERT INTO schedule (day, time_slot_id, course_id, section_id, teacher_id, room_id) VALUES
('Sunday', 1, 1, 1, 1, 1),
('Sunday', 2, 2, 1, 2, 2),
('Sunday', 3, 3, 2, 3, 3),
('Monday', 1, 4, 1, 4, 4),
('Monday', 2, 5, 2, 1, 1),
('Monday', 3, 1, 2, 2, 2),
('Tuesday', 1, 2, 1, 3, 3),
('Tuesday', 2, 3, 2, 4, 4),
('Wednesday', 1, 4, 1, 2, 2),
('Thursday', 2, 5, 2, 3, 3);

