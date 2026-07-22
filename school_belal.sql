-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 21 يوليو 2026 الساعة 22:10
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `school_belal`
--

-- --------------------------------------------------------

--
-- بنية الجدول `assignments`
--

CREATE TABLE `assignments` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `grade_level` varchar(50) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `due_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `assignments`
--

INSERT INTO `assignments` (`id`, `title`, `description`, `grade_level`, `file_path`, `due_date`, `created_at`) VALUES
(1, 'واجب الفصل الاول الثانوي', '', 'الاول الثانوي', NULL, '2026-07-22', '2026-07-21 15:23:39'),
(2, 'واجب الفصل الثاني', '', 'الاول الثانوي', 'uploads/1784647453_dashboard.php', '2026-07-23', '2026-07-21 15:24:13');

-- --------------------------------------------------------

--
-- بنية الجدول `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('present','absent','late') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `attendance_date`, `status`, `created_at`) VALUES
(1, 1, '2026-07-21', 'present', '2026-07-21 15:08:55'),
(2, 5, '2026-07-21', 'present', '2026-07-21 15:08:55'),
(3, 8, '2026-07-21', 'absent', '2026-07-21 15:08:55');

-- --------------------------------------------------------

--
-- بنية الجدول `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `category` enum('مشتريات','صيانة','رواتب','مصاريف تشغيلية','أخرى') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `expense_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `expenses`
--

INSERT INTO `expenses` (`id`, `title`, `category`, `amount`, `expense_date`, `notes`, `created_at`) VALUES
(1, 'شراء كتب', 'مشتريات', 50000.00, '2026-07-21', 'تتنرنتتبرهات', '2026-07-21 15:29:37');

-- --------------------------------------------------------

--
-- بنية الجدول `grades`
--

CREATE TABLE `grades` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `max_grade` decimal(5,2) DEFAULT 100.00,
  `score` decimal(5,2) NOT NULL,
  `term` varchar(50) DEFAULT 'الفصل الدراسي الأول',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `grades`
--

INSERT INTO `grades` (`id`, `student_id`, `subject_name`, `max_grade`, `score`, `term`, `created_at`) VALUES
(1, 8, 'كيمياء', 100.00, 85.00, 'الفصل الدراسي الأول', '2026-07-21 15:19:42'),
(2, 8, 'رياضه', 100.00, 90.00, 'الفصل الدراسي الأول', '2026-07-21 19:46:12'),
(3, 8, 'اللغه العربية', 100.00, 85.00, 'الفصل الدراسي الأول', '2026-07-21 19:46:23'),
(4, 8, 'فيزياء', 100.00, 85.00, 'الفصل الدراسي الأول', '2026-07-21 19:46:33'),
(5, 8, 'الاحياء', 100.00, 85.00, 'الفصل الدراسي الأول', '2026-07-21 19:46:43'),
(6, 8, 'انجليزي', 100.00, 85.00, 'الفصل الدراسي الأول', '2026-07-21 19:47:06');

-- --------------------------------------------------------

--
-- بنية الجدول `materials`
--

CREATE TABLE `materials` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `type` enum('كتاب دراسي','محاضرة مرئية','ملخص/ملف') NOT NULL,
  `grade_level` varchar(50) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `file_or_link` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `materials`
--

INSERT INTO `materials` (`id`, `title`, `type`, `grade_level`, `subject_name`, `file_or_link`, `created_at`) VALUES
(1, 'صصسؤس', 'ملخص/ملف', 'الثاني الثانوي', 'كيمياء', 'uploads/materials/1784647801_aa.sql', '2026-07-21 15:30:01');

-- --------------------------------------------------------

--
-- بنية الجدول `schedules`
--

CREATE TABLE `schedules` (
  `id` int(11) NOT NULL,
  `grade_level` varchar(50) NOT NULL,
  `day_of_week` enum('الأحد','الإثنين','الثلاثاء','الأربعاء','الخميس') NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `classroom` varchar(50) DEFAULT 'القاعة الرئيسية'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `schedules`
--

INSERT INTO `schedules` (`id`, `grade_level`, `day_of_week`, `subject_name`, `start_time`, `end_time`, `classroom`) VALUES
(1, 'الاول الثانوي', 'الأحد', 'الفيزياء', '09:00:00', '09:40:00', 'القاعة 1'),
(2, 'الاول الثانوي', 'الأحد', 'الكيمياء', '09:45:00', '10:15:00', 'القاعة 1'),
(3, 'الاول الثانوي', 'الأحد', 'رياضه', '10:20:00', '10:50:00', 'القاعة 1'),
(4, 'الاول الثانوي', 'الأحد', 'اللغه العربية', '11:22:00', '11:20:00', 'القاعة 1'),
(5, 'الصف الاول المتوسط ', 'الأحد', '', '00:00:00', '00:00:00', 'القاعة الرئيسية'),
(6, 'الصف الثاني المتوسط ', 'الأحد', '', '00:00:00', '00:00:00', 'القاعة الرئيسية'),
(7, 'الصف الثالث المتوسط ', '', '', '00:00:00', '00:00:00', 'القاعة الرئيسية'),
(8, 'الصف الاول الثانوي', '', '', '00:00:00', '00:00:00', 'القاعة الرئيسية'),
(9, 'الصف الثاني الثانوي', '', '', '00:00:00', '00:00:00', 'القاعة الرئيسية'),
(10, 'الصف الثالث الثانوي', '', '', '00:00:00', '00:00:00', 'القاعة الرئيسية');

-- --------------------------------------------------------

--
-- بنية الجدول `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `grade_level` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `students`
--

INSERT INTO `students` (`id`, `first_name`, `last_name`, `email`, `grade_level`, `created_at`) VALUES
(1, 'بلال', 'محمد', 'be@yahoo.com', 'الصف الثالث', '2026-07-21 14:29:26'),
(5, 'عمار', 'محمد', 'am@yahoo.com', 'الصف الثاني', '2026-07-21 14:35:18'),
(8, 'احمد', 'ELGADDAH', 'ahmed@yahoo.com', 'الصف الثالث', '2026-07-21 15:06:59');

-- --------------------------------------------------------

--
-- بنية الجدول `student_fees`
--

CREATE TABLE `student_fees` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `fee_type` enum('قسط دراسي','رسوم كتب','رسوم مواصلات','نشاط / أخرى') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `student_fees`
--

INSERT INTO `student_fees` (`id`, `student_id`, `fee_type`, `amount`, `payment_date`, `notes`, `created_at`) VALUES
(1, 8, 'رسوم كتب', 1200.00, '2026-07-21', 'كتب الترم الاول', '2026-07-21 19:21:38'),
(2, 8, 'رسوم مواصلات', 1000.00, '2026-07-21', '', '2026-07-21 19:22:07'),
(3, 8, 'رسوم كتب', 1200.00, '2026-07-21', 'الكتب الترم التاني', '2026-07-21 19:22:34');

-- --------------------------------------------------------

--
-- بنية الجدول `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `teachers`
--

INSERT INTO `teachers` (`id`, `name`, `subject`, `salary`, `created_at`) VALUES
(1, 'أحمد محمود العلي', 'الرياضيات', 1200.00, '2026-07-21 20:03:49'),
(2, 'فاطمة الزهراء السيد', 'اللغة العربية', 1100.00, '2026-07-21 20:03:49'),
(3, 'محمد عبدالرحمن مصطفى', 'العلوم والفيزياء', 1350.00, '2026-07-21 20:03:49'),
(4, 'سارة خالد النجار', 'اللغة الإنجليزية', 1150.00, '2026-07-21 20:03:49');

-- --------------------------------------------------------

--
-- بنية الجدول `teacher_salaries`
--

CREATE TABLE `teacher_salaries` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `type` enum('راتب شهري','مكافأة','خصم','سلفة / مصروفات') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `teacher_salaries`
--

INSERT INTO `teacher_salaries` (`id`, `teacher_id`, `type`, `amount`, `payment_date`, `notes`, `created_at`) VALUES
(1, 4, 'راتب شهري', 3500.00, '2026-07-21', 'راتب شهر 7', '2026-07-21 19:23:22'),
(2, 4, 'مكافأة', 1500.00, '2026-07-21', 'مكافاه تقييم', '2026-07-21 19:23:42'),
(3, 4, 'خصم', 200.00, '2026-07-21', 'خصم تاخير', '2026-07-21 19:24:03');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teacher','student') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@school.com', '$2y$10$jUY2sPTwUYY60qaw4pR0J.IDQnMOcZbZAfgTws.8hu9Pvmk4s6ZSW', 'admin', '2026-07-21 15:00:00'),
(2, 'user1', 'user1@test.com', '$2y$10$e.w2T.Y4z4XN0B4I8R.O.eZ5f8mQ3M5P7R9S1T3U5V7W9X1Y3Z5a6', 'admin', '2026-07-21 15:03:14'),
(3, 'hamdy ahmed', 'hamdy@yahoo.com', '$2y$10$pbW4C7YqPnHoogLrTUbph.YyXrP396AO.i3DUprCNUdBCeuqCCiUq', 'teacher', '2026-07-21 15:08:03'),
(4, 'belal', 'belal@yahoo.com', '$2y$10$wwFfkL32Ec8M0gOKQHcAreI75lk3xlm5zSqGmK8PvD5zfN3ckcRNy', 'teacher', '2026-07-21 15:08:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_daily_attendance` (`student_id`,`attendance_date`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `student_fees`
--
ALTER TABLE `student_fees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teacher_salaries`
--
ALTER TABLE `teacher_salaries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `student_fees`
--
ALTER TABLE `student_fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `teacher_salaries`
--
ALTER TABLE `teacher_salaries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `student_fees`
--
ALTER TABLE `student_fees`
  ADD CONSTRAINT `student_fees_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `teacher_salaries`
--
ALTER TABLE `teacher_salaries`
  ADD CONSTRAINT `teacher_salaries_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
