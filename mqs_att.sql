-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2026 at 10:30 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mqs_att`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `day` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `time_submitted` time NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `class_id`, `teacher_id`, `date`, `day`, `time_submitted`, `created_at`) VALUES
(18, 2, 2, '2026-04-18', 'Saturday', '12:05:07', '2026-04-27 11:05:07'),
(19, 1, 2, '2026-04-17', 'Friday', '12:09:00', '2026-04-27 11:09:00'),
(20, 1, 2, '2026-04-19', 'Sunday', '12:09:21', '2026-04-27 11:09:21'),
(21, 1, 2, '2026-04-18', 'Saturday', '12:23:48', '2026-04-27 11:23:48');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_records`
--

CREATE TABLE `attendance_records` (
  `id` int(11) NOT NULL,
  `attendance_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `status` enum('present','absent','late','sick') NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_records`
--

INSERT INTO `attendance_records` (`id`, `attendance_id`, `student_id`, `status`, `remarks`, `created_at`) VALUES
(64, 18, 9, 'present', NULL, '2026-04-27 11:05:07'),
(65, 18, 6, 'sick', NULL, '2026-04-27 11:05:07'),
(66, 18, 10, 'late', NULL, '2026-04-27 11:05:07'),
(67, 18, 7, 'absent', NULL, '2026-04-27 11:05:07'),
(68, 18, 8, 'present', NULL, '2026-04-27 11:05:07'),
(69, 19, 4, 'present', NULL, '2026-04-27 11:09:00'),
(70, 19, 5, 'present', NULL, '2026-04-27 11:09:00'),
(71, 19, 2, 'sick', NULL, '2026-04-27 11:09:00'),
(72, 19, 1, 'late', NULL, '2026-04-27 11:09:00'),
(73, 19, 3, 'absent', NULL, '2026-04-27 11:09:00'),
(74, 20, 4, 'present', NULL, '2026-04-27 11:09:21'),
(75, 20, 5, 'present', NULL, '2026-04-27 11:09:21'),
(76, 20, 2, 'present', NULL, '2026-04-27 11:09:21'),
(77, 20, 1, 'absent', NULL, '2026-04-27 11:09:21'),
(78, 20, 3, 'sick', NULL, '2026-04-27 11:09:21'),
(79, 21, 4, 'present', NULL, '2026-04-27 11:23:48'),
(80, 21, 5, 'present', NULL, '2026-04-27 11:23:48'),
(81, 21, 2, 'sick', NULL, '2026-04-27 11:23:48'),
(82, 21, 1, 'absent', NULL, '2026-04-27 11:23:48'),
(83, 21, 3, 'late', NULL, '2026-04-27 11:23:48');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `class_name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Nursery 1', 'Nursery Section', '2026-04-21 11:13:32', '2026-04-21 11:13:32'),
(2, 'Nursery 2', 'Nursery Section', '2026-04-21 11:13:32', '2026-04-21 11:13:32'),
(3, 'Nursery 3', 'Nursery Section', '2026-04-21 11:13:32', '2026-04-21 11:13:32'),
(4, 'Tahfiz 1', 'Primary Section', '2026-04-21 11:13:32', '2026-04-21 11:13:32'),
(5, 'Tahfiz 2', 'Primary Section', '2026-04-21 11:13:32', '2026-04-21 11:13:32'),
(6, 'Tahfiz 3', 'Primary Section', '2026-04-21 11:13:32', '2026-04-21 11:13:32'),
(7, 'Tahfiz 4', 'Tahfiz Section', '2026-04-22 11:47:24', '2026-04-22 11:47:24');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `class_id` int(11) NOT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT 'male',
  `parent_contact` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `class_id`, `student_id`, `gender`, `parent_contact`, `created_at`, `updated_at`) VALUES
(1, 'Salisu Adamu', 1, 'STU001', 'female', '070644097979', '2026-04-21 11:13:32', '2026-04-30 20:21:48'),
(2, 'Ibrahim Mustapha kashim', 1, 'STU002', 'male', '07064409797', '2026-04-21 11:13:32', '2026-04-30 20:21:34'),
(3, 'Yusuf Abba', 1, 'STU003', 'male', '07064409797', '2026-04-21 11:13:32', '2026-04-30 20:22:00'),
(4, 'Abubakar Mustapaha', 1, 'STU004', 'female', '070644097979', '2026-04-21 11:13:32', '2026-04-30 20:21:10'),
(5, 'Hauwa Ilyasu', 1, 'STU005', 'male', '07064409797', '2026-04-21 11:13:32', '2026-04-30 20:21:24'),
(6, 'Amina Adam', 2, 'STU006', 'female', '07064409797', '2026-04-21 11:13:32', '2026-04-30 20:22:27'),
(7, 'Uthman Adam', 2, 'STU007', 'male', '07064409797', '2026-04-21 11:13:32', '2026-04-30 20:22:53'),
(8, 'Zannah Ibarahim', 2, 'STU008', 'female', '07064409797', '2026-04-21 11:13:32', '2026-04-30 20:23:11'),
(9, 'Adamu Ali', 2, 'STU009', 'male', '07064409797', '2026-04-21 11:13:32', '2026-04-30 20:22:18'),
(10, 'Khadija Hassan', 2, 'STU010', 'female', '07064409797', '2026-04-21 11:13:32', '2026-04-30 20:22:34'),
(11, 'Hafsat Adamu', 3, 'STU011', 'male', '07064409797', '2026-04-21 11:13:32', '2026-04-30 20:23:28'),
(12, 'AIsha Yahya', 3, 'STU012', 'female', '07064409797', '2026-04-21 11:13:32', '2026-04-30 20:23:21'),
(13, 'Noah Thompson', 3, 'STU013', 'male', '07064409797', '2026-04-21 11:13:32', '2026-04-30 20:23:35'),
(21, 'Victoria Young', 5, 'STU021', 'female', NULL, '2026-04-21 11:13:32', '2026-04-21 11:13:32'),
(22, 'William King', 5, 'STU022', 'male', NULL, '2026-04-21 11:13:32', '2026-04-21 11:13:32'),
(23, 'Xena Wright', 5, 'STU023', 'female', NULL, '2026-04-21 11:13:32', '2026-04-21 11:13:32'),
(24, 'Yusuf Scott', 5, 'STU024', 'male', NULL, '2026-04-21 11:13:32', '2026-04-21 11:13:32'),
(25, 'Zoe Adams', 5, 'STU025', 'female', NULL, '2026-04-21 11:13:32', '2026-04-21 11:13:32'),
(26, 'Adam Baker', 6, 'STU026', 'male', NULL, '2026-04-21 11:13:32', '2026-04-21 11:13:32'),
(27, 'Beth Carter', 6, 'STU027', 'female', NULL, '2026-04-21 11:13:32', '2026-04-21 11:13:32'),
(29, 'Dora Green', 6, 'STU029', 'female', '07064409797', '2026-04-21 11:13:32', '2026-04-30 20:23:02'),
(30, 'Evan Hill', 6, 'STU030', 'male', '07064409797', '2026-04-21 11:13:32', '2026-04-30 20:22:43'),
(35, 'Hassana Masana', 2, 'STU0031', 'female', '09876543212', '2026-04-28 12:32:40', '2026-04-28 12:32:40'),
(36, 'Muhammad shuaib', 1, 'STU0032', 'male', '081313061002', '2026-04-28 22:21:57', '2026-04-28 22:21:57');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_attendance`
--

CREATE TABLE `teacher_attendance` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `teacher_status` enum('present','late','absent') NOT NULL DEFAULT 'present',
  `admin_decision` enum('present','late','absent') DEFAULT NULL,
  `time_submitted` time NOT NULL,
  `complaint` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teacher_attendance`
--

INSERT INTO `teacher_attendance` (`id`, `teacher_id`, `date`, `teacher_status`, `admin_decision`, `time_submitted`, `complaint`, `created_at`) VALUES
(1, 2, '2026-04-24', 'late', NULL, '00:12:21', 'Hey please i will attend schoold late thank you', '2026-04-23 22:22:26'),
(2, 2, '2026-04-28', 'present', NULL, '11:06:23', '', '2026-04-28 10:06:23'),
(3, 5, '2026-04-28', 'absent', 'present', '12:19:55', 'sorry am at hospital since morning i hope my complain will be accepted', '2026-04-28 10:56:31');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_class`
--

CREATE TABLE `teacher_class` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `academic_year` varchar(20) DEFAULT '2025-2026',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teacher_class`
--

INSERT INTO `teacher_class` (`id`, `teacher_id`, `class_id`, `academic_year`, `created_at`) VALUES
(1, 2, 1, '2025-2026', '2026-04-21 11:13:32'),
(2, 2, 2, '2025-2026', '2026-04-21 11:13:32'),
(7, 5, 7, '2025-2026', '2026-04-25 21:31:20'),
(8, 7, 7, '2025-2026', '2026-04-30 20:25:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teacher') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'System Administrator', 'admin@mqsatt.edu', '$2y$10$QNYzRcrJDOuT9MAm6oF7l.H3LYb6wg0zE9sU356GlN7QGjrF8DYB6', 'admin', '2026-04-21 11:13:30', '2026-04-22 11:37:50'),
(2, 'Salisu Adam', 'salis@mqsatt.edu', '$2y$10$0qp23r7C8oKDnuthIxX5S.0s7nmw02PJPdYwHzf8jBBfhmxchuXyS', 'teacher', '2026-04-21 11:13:32', '2026-04-30 19:56:57'),
(5, 'Lawan cs', 'lawan@gmail.com', '$2y$10$u/UfpPv0XKKbTqwXLC6Qv.ZaQ4/EVlgUBAUszCF786ZIB/eDexmSe', 'teacher', '2026-04-25 21:30:52', '2026-04-25 21:30:52'),
(6, 'Abubakar Adam', 'Abk@mqsatt.edu', '$2y$10$7WemIs5xg/JDgnZxg8mxT.UY1zJ/LzQK/lypExGkyZKuJuci2Dzoe', 'admin', '2026-04-30 20:15:03', '2026-04-30 20:15:03'),
(7, 'YusuF Abba Muh\'d', 'Yusuf@mqsatt.edu', '$2y$10$xVCURiCfZsowIb3zIGxgruORYVhG4azG/7UqbW32u7BnDNM/gv4zG', 'teacher', '2026-04-30 20:18:39', '2026-04-30 20:18:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_class_date` (`class_id`,`date`),
  ADD KEY `idx_date` (`date`),
  ADD KEY `idx_teacher_id` (`teacher_id`);

--
-- Indexes for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance_student` (`attendance_id`,`student_id`),
  ADD KEY `idx_attendance_id` (`attendance_id`),
  ADD KEY `idx_student_id` (`student_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_class_name` (`class_name`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD KEY `idx_class_id` (`class_id`),
  ADD KEY `idx_student_id` (`student_id`);

--
-- Indexes for table `teacher_attendance`
--
ALTER TABLE `teacher_attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_teacher_date` (`teacher_id`,`date`);

--
-- Indexes for table `teacher_class`
--
ALTER TABLE `teacher_class`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_teacher_class` (`teacher_id`,`class_id`,`academic_year`),
  ADD KEY `idx_teacher_id` (`teacher_id`),
  ADD KEY `idx_class_id` (`class_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `attendance_records`
--
ALTER TABLE `attendance_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `teacher_attendance`
--
ALTER TABLE `teacher_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `teacher_class`
--
ALTER TABLE `teacher_class`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD CONSTRAINT `attendance_records_ibfk_1` FOREIGN KEY (`attendance_id`) REFERENCES `attendance` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_records_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_attendance`
--
ALTER TABLE `teacher_attendance`
  ADD CONSTRAINT `teacher_attendance_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_class`
--
ALTER TABLE `teacher_class`
  ADD CONSTRAINT `teacher_class_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_class_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
