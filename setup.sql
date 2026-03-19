CREATE DATABASE IF NOT EXISTS meeting_scheduler;
USE meeting_scheduler;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
-- Run create_admin.php once to insert the default admin user


CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

INSERT INTO categories (category_name) VALUES
('Project Discussion'),
('Team Standup'),
('Client Meeting'),
('HR Meeting'),
('Training Session');

CREATE TABLE IF NOT EXISTS meetings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    meeting_title VARCHAR(100) NOT NULL,
    meeting_date DATE NOT NULL,
    meeting_time TIME NOT NULL,
    participants VARCHAR(255) NOT NULL,
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);
