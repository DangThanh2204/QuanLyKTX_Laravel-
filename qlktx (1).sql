-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 13, 2025 at 06:50 PM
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
-- Database: `qlktx`
--

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` enum('equipment','cleaning','security','other') NOT NULL,
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `status` enum('pending','in_progress','resolved','closed') DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `type` enum('electricity','payment','maintenance','general') NOT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `title`, `content`, `type`, `start_date`, `end_date`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Thông báo cắt điện bảo trì', 'Sẽ cắt điện toàn ký túc xá từ 8:00 đến 12:00 ngày 25/10/2025 để bảo trì hệ thống.', 'electricity', '2025-10-24 00:00:00', '2025-10-25 12:00:00', 1, 2, '2025-11-13 15:05:42', '2025-11-13 15:05:42'),
(2, 'Lịch thu tiền phòng tháng 11', 'Nhắc nhở sinh viên nộp tiền phòng tháng 11 trước ngày 05/11/2024.', 'payment', '2024-10-20 00:00:00', '2024-11-05 23:59:00', 1, 2, '2025-11-13 15:05:42', '2025-11-13 15:05:42'),
(3, 'Bảo trì hệ thống nước', 'Sẽ bảo trì hệ thống nước tầng 3 từ 14:00 đến 17:00 ngày 26/10/2024.', 'maintenance', '2024-10-25 00:00:00', '2024-10-26 17:00:00', 1, 2, '2025-11-13 15:05:42', '2025-11-13 15:05:42'),
(4, 'Thông báo chung về nội quy', 'Nhắc nhở sinh viên thực hiện đúng nội quy ký túc xá, giữ gìn vệ sinh chung.', 'general', NULL, NULL, 1, 2, '2025-11-13 15:05:42', '2025-11-13 15:05:42');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_type` varchar(255) NOT NULL,
  `month` varchar(7) NOT NULL,
  `status` enum('pending','paid','overdue') DEFAULT 'pending',
  `due_date` date NOT NULL,
  `paid_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `room_number` varchar(10) NOT NULL,
  `room_type` enum('standard','vip') DEFAULT 'standard',
  `bed_count` int(11) NOT NULL,
  `available_beds` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('available','full','maintenance') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_number`, `room_type`, `bed_count`, `available_beds`, `price`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, '101', 'standard', 4, 0, 1500000.00, 'Phòng tiêu chuẩn 4 giường, đầy đủ tiện nghi cơ bản, wifi miễn phí, nhà vệ sinh khép kín', 'full', '2025-11-13 16:11:35', '2025-11-13 10:30:36'),
(2, '102', 'standard', 4, 0, 1500000.00, 'Phòng tiêu chuẩn hướng Đông, thoáng mát, gần cầu thang và nhà vệ sinh công cộng', 'full', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(3, '103', 'standard', 4, 0, 1500000.00, 'Phòng mới sơn lại, nội thất mới, view sân trường, yên tĩnh', 'full', '2025-11-13 16:11:35', '2025-11-13 10:33:38'),
(4, '104', 'standard', 4, 3, 1500000.00, 'Phòng trống hoàn toàn, sạch sẽ, phù hợp cho nhóm bạn cùng đăng ký', 'available', '2025-11-13 16:11:35', '2025-11-13 10:47:14'),
(5, '201', 'standard', 6, 3, 1200000.00, 'Phòng 6 giường giá rẻ, tiết kiệm chi phí, đầy đủ tiện nghi cơ bản', 'available', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(6, '202', 'standard', 6, 0, 1200000.00, 'Phòng đã đầy, vị trí trung tâm, thuận tiện di chuyển', 'full', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(7, '203', 'standard', 6, 2, 1200000.00, 'Phòng view thành phố, ban công thoáng, không gian rộng rãi', 'available', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(8, '204', 'standard', 6, 6, 1200000.00, 'Phòng mới đưa vào sử dụng, nội thất hiện đại, cửa sổ lớn', 'available', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(9, '301', 'vip', 2, 1, 2500000.00, 'Phòng VIP 2 giường, máy lạnh, TV, tủ lạnh, view đẹp', 'available', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(10, '302', 'vip', 2, 0, 2500000.00, 'Phòng VIP đã đầy, không gian sang trọng, bếp mini', 'full', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(11, '303', 'vip', 2, 2, 2500000.00, 'Phòng VIP mới, nội thất cao cấp, phòng tắm khép kín hiện đại', 'available', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(12, '304', 'vip', 2, 1, 2500000.00, 'Phòng VIP góc, view toàn cảnh, yên tĩnh tuyệt đối', 'available', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(13, '401', 'vip', 4, 2, 2000000.00, 'Phòng VIP 4 giường, máy lạnh, bàn học riêng, tủ đồ rộng', 'available', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(14, '402', 'vip', 4, 0, 2000000.00, 'Phòng VIP đã kín chỗ, đầy đủ tiện nghi cao cấp', 'full', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(15, '403', 'vip', 4, 4, 2000000.00, 'Phòng VIP mới xây, thiết kế hiện đại, cửa kính cách âm', 'available', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(16, '501', 'standard', 4, 0, 1500000.00, 'Phòng đang bảo trì hệ thống điện, dự kiến hoàn thành 30/10', 'maintenance', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(17, '502', 'vip', 2, 0, 2500000.00, 'Phòng đang nâng cấp nội thất, thay mới toàn bộ giường tủ', 'maintenance', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(18, '601', 'vip', 1, 1, 3000000.00, 'Phòng đơn VIP, không gian riêng tư, đầy đủ tiện nghi cao cấp', 'available', '2025-11-13 16:11:35', '2025-11-13 16:11:35'),
(19, '602', 'standard', 8, 4, 1000000.00, 'Phòng tập thể 8 giường, giá rẻ nhất, phù hợp sinh viên có thu nhập thấp', 'available', '2025-11-13 16:11:35', '2025-11-13 16:11:35');

-- --------------------------------------------------------

--
-- Table structure for table `room_registrations`
--

CREATE TABLE `room_registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `rejected_by` bigint(20) UNSIGNED DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('Y2t2xbYlty0sppuz3fA17wAsIlWJdjzQC1YQOSKl', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSHd6aTdjS1oxSzNYaEp2SjZINFdQTUdoVVBVbE10eFBDOXZTMzc1ZyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHA6Ly9sb2NhbGhvc3QvUXVhbkx5S1RYL3B1YmxpYy9hZG1pbi9yb29tcyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1763056167);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `student_id` varchar(20) DEFAULT NULL,
  `role` enum('admin','manager','student') DEFAULT 'student',
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('active','inactive','pending') DEFAULT 'pending',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `avatar`, `phone`, `student_id`, `role`, `room_id`, `status`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'Admin', 'admin@gmail.com', '$2y$12$Jsg6wLNolRtdhn2gb/O1hemPK3qfVmacQNkEGn58P/7fsURjR9Hs2', 'Nguyễn Văn A', NULL, NULL, 'Admin1', 'admin', NULL, 'active', NULL, NULL, '2025-10-21 06:01:44', '2025-10-21 13:02:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `feedbacks_user_id_foreign` (`user_id`),
  ADD KEY `feedbacks_room_id_foreign` (`room_id`),
  ADD KEY `feedbacks_assigned_to_foreign` (`assigned_to`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_created_by_foreign` (`created_by`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_user_id_foreign` (`user_id`),
  ADD KEY `payments_room_id_foreign` (`room_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_number` (`room_number`);

--
-- Indexes for table `room_registrations`
--
ALTER TABLE `room_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_registrations_user_id_room_id_unique` (`user_id`,`room_id`),
  ADD KEY `room_registrations_room_id_foreign` (`room_id`),
  ADD KEY `room_registrations_approved_by_foreign` (`approved_by`),
  ADD KEY `room_registrations_rejected_by_foreign` (`rejected_by`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `room_registrations`
--
ALTER TABLE `room_registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD CONSTRAINT `feedbacks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `feedbacks_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedbacks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `room_registrations`
--
ALTER TABLE `room_registrations`
  ADD CONSTRAINT `room_registrations_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `room_registrations_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `room_registrations_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `room_registrations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
