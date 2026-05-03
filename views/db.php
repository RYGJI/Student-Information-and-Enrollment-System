<?php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "enrollment_db";

$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    die(json_encode(['status' => 'error', 'message' => mysqli_connect_error()]));
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$database`");
mysqli_select_db($conn, $database);

$queries = [
    "CREATE TABLE IF NOT EXISTS faculty (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        course VARCHAR(50) NOT NULL,
        profile_pic VARCHAR(200) DEFAULT '',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS subjects (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(20) UNIQUE NOT NULL,
        name VARCHAR(100) NOT NULL,
        schedule VARCHAR(100) NOT NULL,
        faculty_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (faculty_id) REFERENCES faculty(id) ON DELETE SET NULL
    )",
    "CREATE TABLE IF NOT EXISTS enrollments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        subject_id INT NOT NULL,
        enrolled_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
        FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
        UNIQUE KEY unique_enrollment (student_id, subject_id)
    )",
    "INSERT IGNORE INTO faculty (name, email) VALUES
        ('Dr. Juan Dela Cruz', 'juan@school.edu'),
        ('Prof. Maria Santos', 'maria@school.edu')",
    "INSERT IGNORE INTO students (name, email, course, profile_pic) VALUES
        ('Juan Dela Cruz', 'juan@gmail.com', 'BSIT', 'juan.png'),
        ('Sean Karl Bitang', 'sean@gmail.com', 'BSIT', 'sean.jpg'),
        ('Maria Danika Cruz', 'kakeng123@gmail.com', 'BSIT', 'kakeng.png'),
        ('Jose Emmanuel Pedroso', 'jose@gmail.com', 'BSIT', 'manman.png')",
    "INSERT IGNORE INTO subjects (code, name, schedule, faculty_id) VALUES
        ('IT226', 'Web Development', 'MWF 8:00-9:30AM', 1),
        ('IT227', 'Database Design', 'TTh 10:00-11:30AM', 2)"
];

foreach ($queries as $sql) {
    mysqli_query($conn, $sql);
}