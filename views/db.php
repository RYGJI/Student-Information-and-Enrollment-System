<?php

$host     = "localhost";
$user     = "root";
$password = "";
$database = "enrollment_db";

$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$check = mysqli_query($conn, "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$database'");

if (mysqli_num_rows($check) == 0) {
    mysqli_query($conn, "CREATE DATABASE $database");
    mysqli_select_db($conn, $database);

    $queries = [
        "CREATE TABLE students (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            course VARCHAR(50) NOT NULL,
            profile_pic VARCHAR(200) DEFAULT '',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE faculty (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE subjects (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(20) UNIQUE NOT NULL,
            name VARCHAR(100) NOT NULL,
            schedule VARCHAR(100) NOT NULL,
            faculty_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (faculty_id) REFERENCES faculty(id) ON DELETE SET NULL
        )",
        "CREATE TABLE enrollments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            subject_id INT NOT NULL,
            enrolled_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
            FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
            UNIQUE KEY unique_enrollment (student_id, subject_id)
        )",

        "INSERT INTO faculty (name, email) VALUES
            ('Dr. Juan Dela Cruz', 'juan@school.edu'),
            ('Prof. Maria Santos', 'maria@school.edu')",
        "INSERT INTO subjects (code, name, schedule, faculty_id) VALUES
            ('IT226', 'Web Development', 'MWF 8:00-9:30AM', 1),
            ('IT227', 'Database Design', 'TTh 10:00-11:30AM', 2)"
    ];

    foreach ($queries as $sql) {
        mysqli_query($conn, $sql);
    }

} else {
    mysqli_select_db($conn, $database);
}
?>