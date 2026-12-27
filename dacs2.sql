-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th3 08, 2024 lúc 11:32 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `dacs2`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `batterys`
--

CREATE TABLE `batterys` (
  `id` int(11) NOT NULL,
  `name_battery` varchar(100) NOT NULL,
  `size` varchar(100) NOT NULL,
  `shape` varchar(100) NOT NULL,
  `point` double(255,2) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `batterys`
--

INSERT INTO `batterys` (`id`, `name_battery`, `size`, `shape`, `point`, `image`, `created_at`, `updated_at`) VALUES
(32, 'PIN AA', '2x2x4', 'Trụ tròn', 2.00, '1708511122', '2024-02-21 10:25:22', '2024-02-24 08:24:13'),
(34, 'PIN C', '10x2x4', 'Trụ tròn', 3.00, '1708762996', '2024-02-24 08:23:16', '2024-02-24 08:23:59'),
(35, 'PIN AAA', '8x8x9', 'Trụ tròn', 2.00, '1708952280', '2024-02-26 12:58:00', '2024-02-26 12:58:00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `content` varchar(1000) NOT NULL,
  `idUser` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `blogs`
--

INSERT INTO `blogs` (`id`, `content`, `idUser`, `created_at`, `updated_at`) VALUES
(10, '<p>bảo nguy&ecirc;n</p>', 26, '2024-03-05 14:32:42', '2024-03-05 14:32:42');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `iduser` bigint(20) UNSIGNED NOT NULL,
  `address` varchar(100) NOT NULL,
  `total` int(11) NOT NULL,
  `token` varchar(100) DEFAULT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `cart`
--

INSERT INTO `cart` (`id`, `iduser`, `address`, `total`, `token`, `image`, `created_at`, `updated_at`) VALUES
(54, 26, '68 Lê Đình Chinh, Hoà Quý, Ngũ Hành Sơn, Đà Nẵng', 20, 'NULL', 'NULL', '2024-02-26 12:58:20', '2024-02-26 12:58:56'),
(56, 26, '68 Lê Đình Chinh, Hòa Quý, Ngũ Hành Sơn, Đà Nẵng', 21, 'NULL', 'NULL', '2024-02-27 15:31:13', '2024-02-27 15:40:53'),
(58, 26, 'Lê Đình Chinh', 21, 'NULL', 'NULL', '2024-02-27 15:49:42', '2024-02-27 15:52:38'),
(64, 26, 'Lê Đình Chinh', 36, 'NULL', 'NULL', '2024-02-28 04:09:20', '2024-02-28 04:10:06'),
(66, 26, 'Lê Đình Chinh', 28, 'NULL', 'NULL', '2024-02-28 04:17:31', '2024-02-28 04:18:43'),
(68, 63, 'Lê Đình Chinh', 19, 'NULL', 'NULL', '2024-02-28 04:28:01', '2024-02-28 04:29:17'),
(72, 26, '68 Lê Đình Chinh, Hoà Quý, Ngũ Hành Sơn, Đà Nẵng', 15, 'NULL', 'NULL', '2024-02-28 04:50:35', '2024-02-28 04:51:18'),
(73, 26, '68 Lê Đình Chinh, Hoà Quý, Ngũ Hành Sơn, Đà Nẵng', 6, 'NULL', 'NULL', '2024-02-28 04:53:10', '2024-02-28 04:53:32'),
(76, 63, 'Lê Đình Chinh', 21, 'NULL', 'NULL', '2024-02-28 04:56:49', '2024-02-28 04:59:37'),
(91, 63, 'Lê Đình Chinh', 15, 'NULL', 'NULL', '2024-02-28 08:22:10', '2024-02-28 08:23:08'),
(97, 26, '68 Lê Đình Chinh, Hoà Quý, Ngũ Hành Sơn, Đà Nẵng', 16, 'NULL', 'NULL', '2024-02-28 09:26:02', '2024-02-28 09:27:21'),
(104, 26, 'Lê Đình Chinh', 19, 'NULL', 'NULL', '2024-02-28 10:40:30', '2024-02-28 10:40:57'),
(106, 26, 'Lê Đình Chinh', 44, '100921886826', '170911882420240228', '2024-02-28 11:13:44', '2024-02-28 11:13:44'),
(107, 26, 'Trần Đại Nghĩa', 19, '39148318526', '170917930320240229', '2024-02-29 04:01:43', '2024-02-29 04:01:43'),
(108, 26, 'Lê Đình Chinh', 25, '106213352126', '170948117720240303', '2024-03-03 15:52:57', '2024-03-03 15:52:57');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `detail`
--

CREATE TABLE `detail` (
  `id` int(11) NOT NULL,
  `idcart` int(11) NOT NULL,
  `idbatterys` int(11) NOT NULL,
  `count` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `detail`
--

INSERT INTO `detail` (`id`, `idcart`, `idbatterys`, `count`) VALUES
(97, 54, 32, 4),
(98, 54, 34, 2),
(99, 54, 35, 3),
(100, 56, 34, 5),
(101, 56, 35, 3),
(104, 58, 34, 5),
(105, 58, 35, 3),
(116, 64, 34, 6),
(117, 64, 35, 9),
(120, 66, 34, 6),
(121, 66, 32, 5),
(124, 68, 34, 3),
(125, 68, 32, 5),
(130, 72, 32, 3),
(131, 72, 34, 3),
(132, 73, 35, 3),
(137, 76, 34, 5),
(138, 76, 35, 3),
(156, 91, 34, 5),
(162, 97, 32, 2),
(163, 97, 34, 2),
(164, 97, 35, 3),
(165, 104, 34, 3),
(166, 104, 32, 5),
(170, 106, 34, 8),
(171, 106, 35, 5),
(172, 106, 32, 5),
(173, 107, 34, 3),
(174, 107, 32, 5),
(175, 108, 34, 5),
(176, 108, 32, 5);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_11_07_072207_create_sessions_table', 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `cccd` varchar(12) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(6) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci DEFAULT NULL,
  `pob` varchar(100) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci DEFAULT NULL,
  `address` varchar(100) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci DEFAULT NULL,
  `point` int(11) NOT NULL DEFAULT 0,
  `token` varchar(100) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `status`, `cccd`, `dob`, `gender`, `pob`, `address`, `point`, `token`, `remember_token`, `created_at`, `updated_at`) VALUES
(26, 'Hồ Bảo Nguyên', 'hbnguyen132@gmail.com', NULL, '$2y$10$Ou.GmGfDDc5qmS11uJnF2u1/GSgylIgDfOhOZ8Q.w5nwIuyD1ROyq', 4, '048204007137', '2004-02-13', 'Male', 'Bà Rịa - Vũng Tàu', '68 Lê Đình Chinh, Hoà Quý, Ngũ Hành Sơn, Đà Nẵng', 202, NULL, NULL, '2023-09-27 14:01:33', '2023-11-25 13:06:51'),
(63, 'Hồ Thăng Bản', 'linhchi162@gmail.com', NULL, '$2y$10$Dc8ldOWztbDhyk9ID8QnteSlL78nWyATlRErCSl9Bl/edrM4eEac2', 5, '048066007160', '1966-01-01', 'Male', '', 'Tổ 33, Hòa Quý, Ngũ Hành Sơn, Đà Nẵng', 55, '', NULL, '2024-02-28 04:27:18', '2024-02-28 04:27:18');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `voucher`
--

CREATE TABLE `voucher` (
  `id` int(11) NOT NULL,
  `name_voucher` varchar(20) NOT NULL,
  `code_voucher` varchar(30) NOT NULL,
  `point` int(11) NOT NULL,
  `image` varchar(100) DEFAULT NULL,
  `IDClient` int(11) DEFAULT 0,
  `id_branch_voucher` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `voucher`
--

INSERT INTO `voucher` (`id`, `name_voucher`, `code_voucher`, `point`, `image`, `IDClient`, `id_branch_voucher`, `created_at`, `updated_at`) VALUES
(13, '50k', 'asd-oko-sss-aaa', 50, '170911217620240228', 0, 11, '2024-02-28 09:22:56', '2024-02-28 09:25:29');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `voucher_branchs`
--

CREATE TABLE `voucher_branchs` (
  `id` int(11) NOT NULL,
  `name_branch_voucher` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `voucher_branchs`
--

INSERT INTO `voucher_branchs` (`id`, `name_branch_voucher`, `created_at`, `updated_at`) VALUES
(11, 'Tiki', '2024-02-28 09:22:37', '2024-02-28 09:22:37');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `batterys`
--
ALTER TABLE `batterys`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blogs_users` (`idUser`);

--
-- Chỉ mục cho bảng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_user` (`iduser`);

--
-- Chỉ mục cho bảng `detail`
--
ALTER TABLE `detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_cart` (`idcart`),
  ADD KEY `detail_battery` (`idbatterys`);

--
-- Chỉ mục cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Chỉ mục cho bảng `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Chỉ mục cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `cccd` (`cccd`);

--
-- Chỉ mục cho bảng `voucher`
--
ALTER TABLE `voucher`
  ADD PRIMARY KEY (`id`),
  ADD KEY `voucher-voucher_branchs` (`id_branch_voucher`);

--
-- Chỉ mục cho bảng `voucher_branchs`
--
ALTER TABLE `voucher_branchs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `batterys`
--
ALTER TABLE `batterys`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT cho bảng `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT cho bảng `detail`
--
ALTER TABLE `detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=177;

--
-- AUTO_INCREMENT cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT cho bảng `voucher`
--
ALTER TABLE `voucher`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `voucher_branchs`
--
ALTER TABLE `voucher_branchs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_users` FOREIGN KEY (`idUser`) REFERENCES `users` (`id`);

--
-- Các ràng buộc cho bảng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_user` FOREIGN KEY (`iduser`) REFERENCES `users` (`id`);

--
-- Các ràng buộc cho bảng `detail`
--
ALTER TABLE `detail`
  ADD CONSTRAINT `detail_battery` FOREIGN KEY (`idbatterys`) REFERENCES `batterys` (`id`),
  ADD CONSTRAINT `detail_cart` FOREIGN KEY (`idcart`) REFERENCES `cart` (`id`);

--
-- Các ràng buộc cho bảng `voucher`
--
ALTER TABLE `voucher`
  ADD CONSTRAINT `voucher-voucher_branchs` FOREIGN KEY (`id_branch_voucher`) REFERENCES `voucher_branchs` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
