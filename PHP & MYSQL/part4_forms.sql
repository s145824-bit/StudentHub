USE studenthub_db;

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(150),
    message TEXT
);





CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100),
    email VARCHAR(150),
    course_code VARCHAR(10),
    service VARCHAR(100),
    usefulness VARCHAR(30),
    comments TEXT
);






CREATE TABLE IF NOT EXISTS course_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(10),
    credit_hours INT,
    grade VARCHAR(2),
    grade_points DECIMAL(5,2)
);






CREATE TABLE IF NOT EXISTS schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(10),
    section_number VARCHAR(20),
    class_day VARCHAR(15),
    class_time TIME
);






CREATE TABLE IF NOT EXISTS budgets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    total DECIMAL(12,2),
    student_discount VARCHAR(3)
);
