
CREATE DATABASE IF NOT EXISTS student_db;
USE student_db;


CREATE TABLE IF NOT EXISTS t2024csb089 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    course VARCHAR(100),
    books_read INT,
    marks DECIMAL(5, 2),
    status VARCHAR(20) DEFAULT 'Regular'
);


INSERT INTO t2024csb089 (name, course, books_read, marks, status) VALUES
('Alice', 'B.Tech', 5, 85.50, 'Regular'),
('Bob', 'B.Sc', 2, 45.00, 'Regular'),
('Charlie', 'B.Com', 12, 92.00, 'Regular'),
('David', 'B.A.', 1, 35.00, 'Private'),
('Eve', 'B.Tech', 8, 76.50, 'Regular');
