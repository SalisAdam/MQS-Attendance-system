-- Migration: Add teacher_status and admin_decision columns to teacher_attendance
-- Run this SQL to update existing table

ALTER TABLE teacher_attendance CHANGE COLUMN status teacher_status ENUM('present', 'late', 'absent') NOT NULL DEFAULT 'present';
ALTER TABLE teacher_attendance ADD COLUMN admin_decision ENUM('present', 'late', 'absent') NULL AFTER teacher_status;