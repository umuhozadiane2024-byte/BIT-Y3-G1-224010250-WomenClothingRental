CREATE DATABASE IF NOT EXISTS clothing_rental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clothing_rental;

DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS rentals;
DROP TABLE IF EXISTS outfits;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE outfits (
    outfit_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    size VARCHAR(20) NOT NULL,
    color VARCHAR(50) NOT NULL,
    rental_price DECIMAL(10,2) NOT NULL,
    available BOOLEAN NOT NULL DEFAULT TRUE,
    image_url VARCHAR(500) NOT NULL DEFAULT 'assets/images/outfit-placeholder.svg',
    CONSTRAINT chk_outfit_price CHECK (rental_price >= 0)
) ENGINE=InnoDB;

CREATE TABLE rentals (
    rental_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    outfit_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','approved','returned','cancelled') NOT NULL DEFAULT 'pending',
    CONSTRAINT fk_rental_outfit FOREIGN KEY (outfit_id) REFERENCES outfits(outfit_id),
    CONSTRAINT fk_rental_user FOREIGN KEY (user_id) REFERENCES users(user_id),
    CONSTRAINT chk_rental_dates CHECK (end_date >= start_date),
    CONSTRAINT chk_rental_total CHECK (total >= 0)
) ENGINE=InnoDB;

CREATE TABLE payments (
    payment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rental_id INT UNSIGNED NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    method ENUM('cash','mobile_money','card','bank') NOT NULL,
    paid_at DATETIME NOT NULL,
    CONSTRAINT fk_payment_rental FOREIGN KEY (rental_id) REFERENCES rentals(rental_id),
    CONSTRAINT chk_payment_amount CHECK (amount >= 0)
) ENGINE=InnoDB;
