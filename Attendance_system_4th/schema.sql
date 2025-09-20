CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(100),
    role ENUM('admin','student'),
    course VARCHAR(100),
    year_level INT
);

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(100)
);

CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    date DATE,
    status ENUM('Present','Absent'),
    late ENUM('Yes','No'),
    FOREIGN KEY (student_id) REFERENCES users(id)
);

CREATE TABLE excuse_letters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    program VARCHAR(100) NOT NULL,
    reason TEXT NOT NULL,
    attachment VARCHAR(255), -- file path or filename
    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    date_submitted TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    CONSTRAINT fk_student FOREIGN KEY (student_id) REFERENCES users(id)
);
