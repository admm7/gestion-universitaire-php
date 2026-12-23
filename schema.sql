CREATE DATABASE IF NOT EXISTS universite CHARACTER SET utf8mb4;
USE universite;

-- Administrateurs et étudiants (différenciés par la colonne role)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'student',
    email VARCHAR(150),
    phone VARCHAR(30)
);

-- Notes des étudiants
CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    grade DECIMAL(5,2) NOT NULL,
    FOREIGN KEY (student_id) REFERENCES users(id)
);

-- Emploi du temps des étudiants
CREATE TABLE schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    day VARCHAR(20) NOT NULL,
    time VARCHAR(30) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    room VARCHAR(50) NOT NULL,
    FOREIGN KEY (student_id) REFERENCES users(id)
);
