ALTER TABLE booking_details
ADD COLUMN train_number VARCHAR(10) AFTER zip_code,
ADD COLUMN train_name VARCHAR(100) AFTER train_number,
ADD COLUMN source_station VARCHAR(100) AFTER train_name,
ADD COLUMN destination_station VARCHAR(100) AFTER source_station,
ADD COLUMN departure_time TIME AFTER destination_station,
ADD COLUMN arrival_time TIME AFTER departure_time,
ADD COLUMN journey_date DATE AFTER arrival_time,
ADD COLUMN seat_count INT AFTER journey_date,
ADD COLUMN seat_type ENUM('AC First Class', 'AC 2 Tier', 'AC 3 Tier', 'Sleeper Class', 'Second Sitting') AFTER seat_count,
ADD COLUMN fare DECIMAL(10,2) AFTER seat_type; 