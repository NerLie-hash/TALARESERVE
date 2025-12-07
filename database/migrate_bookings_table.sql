-- Migration script to update existing bookings table
-- Run this to add new booking statuses and amenity_image column

-- Add amenity_image column if it doesn't exist
ALTER TABLE `bookings` 
ADD COLUMN IF NOT EXISTS `amenity_image` VARCHAR(255) DEFAULT NULL AFTER `amenity_price`;

-- Update booking_status ENUM to include all statuses
ALTER TABLE `bookings` 
MODIFY COLUMN `booking_status` ENUM('pending','approved','confirmed','rejected','cancelled','completed') NOT NULL DEFAULT 'pending';
