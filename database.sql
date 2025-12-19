
CREATE DATABASE event_system;
USE event_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    role ENUM('organizer','participant')
);

CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(100),
    event_place VARCHAR(100),
    host_name VARCHAR(100),
    event_date DATE
);

CREATE TABLE progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT,
    task VARCHAR(255),
    status ENUM('Done','Not Done'),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

INSERT INTO users (name, username, password, role) VALUES
('Admin Organizer','admin','admin123','organizer');
