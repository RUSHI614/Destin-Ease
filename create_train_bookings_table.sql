CREATE TABLE IF NOT EXISTS train_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_reference VARCHAR(20) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    train_number INT NOT NULL,
    journey_date DATE NOT NULL,
    seat_number INT NOT NULL,
    from_station VARCHAR(100) NOT NULL,
    to_station VARCHAR(100) NOT NULL,
    booking_date DATETIME NOT NULL,
    status ENUM('confirmed', 'cancelled', 'completed') NOT NULL DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (train_number) REFERENCES trains_1(train_number),
    INDEX idx_booking_ref (booking_reference),
    INDEX idx_journey_date (journey_date),
    INDEX idx_train_journey (train_number, journey_date)
); 