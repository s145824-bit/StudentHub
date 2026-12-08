-- Create and select the StudentHub database
CREATE DATABASE IF NOT EXISTS studenthub_db;
USE studenthub_db;

-- ==========================================================
-- TABLE 1: study_resources
-- ==========================================================
CREATE TABLE study_resources (
    resource_id INT PRIMARY KEY AUTO_INCREMENT,
    resource_title VARCHAR(100) NOT NULL,
    author_instructor VARCHAR(100) NOT NULL,
    course_code VARCHAR(10) NOT NULL,
    file_format VARCHAR(30) NOT NULL,
    upload_timestamp DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO study_resources (resource_id, resource_title, author_instructor, course_code, file_format, upload_timestamp) VALUES
(101, 'Web Computing Final Review', 'Dr. Ahmed', 'COMP3700', 'PDF', '2026-10-20 10:30:00'),
(102, 'Calculus III Summary Notes', 'Prof. Salim', 'MATH2107', 'Handwritten Notes', '2026-10-21 14:15:00'),
(103, 'Database Normalization Guide', 'Dr. Fatma Al Harthi', 'COMP3201', 'PDF', '2026-10-22 09:45:00'),
(104, 'Discrete Mathematics Past Exam Solutions', 'Prof. Khalid Al Hinai', 'MATH2108', 'PDF', '2026-10-23 16:20:00'),
(105, 'Introduction to Software Engineering Textbook', 'Ian Sommerville', 'COMP3501', 'Physical Book', '2026-10-24 11:00:00');

-- ==========================================================
-- TABLE 2: professors (Matches Part 3 ProfessorList)
-- ==========================================================
CREATE TABLE professors (
    professor_id INT PRIMARY KEY AUTO_INCREMENT,
    professor_name VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    rating DECIMAL(2, 1) NOT NULL CHECK (rating BETWEEN 0.0 AND 5.0)
);

INSERT INTO professors (professor_name, department, rating) VALUES
('Dr. Ahmed Soleimani', 'Computer Science', 5.0),
('Dr. Abduallah Alhajri', 'Computer Science', 5.0),
('Dr. Fatma', 'Mathematics', 1.7),
('Dr. Salim Al Habsi', 'Information Systems', 4.3),
('Prof. Maryam Al Balushi', 'Physics', 4.8);

-- ==========================================================
-- TABLE 3: events (Matches Part 3 Eventlist)
-- ==========================================================
CREATE TABLE events (
    event_id INT PRIMARY KEY AUTO_INCREMENT,
    event_title VARCHAR(100) NOT NULL,
    college VARCHAR(100) NOT NULL,
    event_date DATE NOT NULL,
    location VARCHAR(100) NOT NULL
);

INSERT INTO events (event_title, college, event_date, location) VALUES
('Programming Workshop', 'College of Science', '2026-11-10', 'Computer Science Lab'),
('Career Day', 'All Colleges', '2026-11-15', 'University Exhibition Hall'),
('Student Club Meeting', 'College of Engineering', '2026-11-20', 'Lecture Hall 1'),
('Cybersecurity Awareness Seminar', 'College of Science', '2026-11-25', 'Main Auditorium'),
('SQU Innovation & Entrepreneurship Forum', 'All Colleges', '2026-12-02', 'Cultural Center');
