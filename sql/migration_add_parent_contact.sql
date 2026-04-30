-- Migration: Add parent_contact column to students table
ALTER TABLE students ADD COLUMN parent_contact VARCHAR(50) NULL AFTER gender;