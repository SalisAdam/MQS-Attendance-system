-- Migration: Add day column to attendance table
-- Run this SQL to add the day column if not exists

-- Add day column to attendance table
ALTER TABLE attendance ADD COLUMN day ENUM('Friday', 'Saturday', 'Sunday') NOT NULL AFTER date;

-- Create unique constraint including day (if it doesn't exist)
-- Note: This will fail if there are duplicate entries, remove first
-- ALTER TABLE attendance ADD UNIQUE KEY unique_class_date_day (class_id, date, day);