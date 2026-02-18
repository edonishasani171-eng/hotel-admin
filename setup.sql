CREATE DATABASE IF NOT EXISTS hotel_premium;
USE hotel_premium;

CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(10) NOT NULL UNIQUE,
    room_type VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    image VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    reservation_date DATE NOT NULL,
    source ENUM('online', 'admin') DEFAULT 'online',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES rooms(id)
);

INSERT INTO rooms (room_number, room_type, price, description, image) VALUES
('101', 'Deluxe Room', 150.00, 'A spacious room with a king-size bed and city view.', 'room101.jpg'),
('102', 'Standard Room', 100.00, 'Comfortable room with a queen-size bed.', 'room102.jpg'),
('201', 'Suite', 250.00, 'Luxury suite with a living area and premium amenities.', 'room201.jpg');
