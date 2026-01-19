-- 1. Create the Users table (formerly intended as teachers)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL, -- Keep this NOT NULL, but we must supply data
    password VARCHAR(255) NOT NULL,
    role ENUM('teacher') NOT NULL DEFAULT 'teacher'
);

-- 2. Create the Students table
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    student_number VARCHAR(50),
    course VARCHAR(50),
    year_level VARCHAR(20),
    status VARCHAR(20) DEFAULT 'Active'
);

-- 3. Create the Attendance table
CREATE TABLE attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    date_today DATE NOT NULL,
    time_in VARCHAR(20),
    time_out VARCHAR(20),
    remarks ENUM('Present','Late','Absent') NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);

-- 4. INSERT into 'users' (Fixed table name and added Emails)
INSERT INTO users (id, fullname, username, email, password) VALUES
(1, 'Maria Santos', 'teacher1', 'maria@school.edu', 'password'),
(2, 'Juan Dela Cruz', 'teacher2', 'juan@school.edu', 'password'),
(3, 'Ana Lopez', 'teacher3', 'ana@school.edu', 'password'),
(4, 'Carlos Reyes', 'teacher4', 'carlos@school.edu', 'password'),
(5, 'Liza Mendoza', 'teacher5', 'liza@school.edu', 'password'),
(6, 'Mark Villanueva', 'teacher6', 'mark@school.edu', 'password'),
(7, 'Grace Navarro', 'teacher7', 'grace@school.edu', 'password'),
(8, 'Paul Fernandez', 'teacher8', 'paul@school.edu', 'password'),
(9, 'Jenny Ramos', 'teacher9', 'jenny@school.edu', 'password'),
(10, 'Robert Lim', 'teacher10', 'robert@school.edu', 'password');

-- (Removed the duplicate INSERT block here)

-- 5. INSERT into 'students' (Fixed column name 'id' to 'student_id')
INSERT INTO students (student_id, fullname) VALUES
(1, 'Anna Manzanares'),
(2, 'Emmy Cruz'),
(3, 'Eric Johnson'),
(4, 'John Perez'),
(5, 'Sofia Ramirez'),
(6, 'Michael Tan'),
(7, 'Karen Bautista'),
(8, 'Daniel Ong'),
(9, 'Paolo Garcia'),
(10, 'Nicole Santos');