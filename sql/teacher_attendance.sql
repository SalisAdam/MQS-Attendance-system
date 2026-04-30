-- Teacher personal attendance table
CREATE TABLE IF NOT EXISTS teacher_attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    date DATE NOT NULL,
    teacher_status ENUM('present', 'late', 'absent') NOT NULL DEFAULT 'present',
    admin_decision ENUM('present', 'late', 'absent') NULL,
    time_submitted TIME NOT NULL,
    complaint TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_teacher_date (teacher_id, date),
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Add index for faster queries
ALTER TABLE teacher_attendance ADD INDEX idx_date (date);
ALTER TABLE teacher_attendance ADD INDEX idx_teacher (teacher_id);