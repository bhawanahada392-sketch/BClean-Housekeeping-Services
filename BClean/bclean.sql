CREATE DATABASE bclean_db;
USE bclean_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100),
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(100),
    price DECIMAL(10,2)
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    user_email VARCHAR(100) DEFAULT NULL,
    phone VARCHAR(20),
    address VARCHAR(255),
    service VARCHAR(100),
    booking_date DATE,
    booking_time TIME,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending'
);

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT
);
