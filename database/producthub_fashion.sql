-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 15, 2026 lúc 04:14 PM
-- Phiên bản máy phục vụ: 10.11.19-MariaDB
-- Phiên bản PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `producthub_fashion`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `category_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`category_id`, `user_id`, `category_name`, `description`, `created_at`) VALUES
(1, 1, 'Áo', 'Những thiết kế dễ phối, từ blouse thanh lịch đến áo kiểu thường ngày.', '2026-12-15 16:59:31'),
(2, 1, 'Quần', 'Phom dáng hiện đại, thoải mái theo từng chuyển động.', '2026-12-15 16:59:31'),
(3, 1, 'Đầm', 'Từ khoảnh khắc thường ngày đến những dịp thật đặc biệt.', '2026-12-15 16:59:31'),
(4, 1, 'Chân váy', 'Đường nét nữ tính và những cách phối đầy cảm hứng.', '2026-12-15 16:59:31'),
(5, 1, 'Áo khoác', 'Lớp hoàn thiện tinh tế cho tủ đồ của nàng.', '2026-12-15 16:59:31'),
(6, 1, 'Đồ bộ', 'Những bản phối đồng điệu, sẵn sàng cho nhịp sống mới.', '2026-12-15 16:59:31');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `product_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `product_code` varchar(40) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `brand_name` varchar(100) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `low_stock_threshold` int(10) UNSIGNED NOT NULL DEFAULT 5,
  `unit` varchar(30) NOT NULL DEFAULT 'cái',
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`product_id`, `category_id`, `product_code`, `product_name`, `brand_name`, `price`, `quantity`, `low_stock_threshold`, `unit`, `description`, `image_path`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'WF-TOP-001', 'Áo blouse cổ xẻ trắng', 'ProductHub Studio', 390000.00, 24, 5, 'chiếc', 'Áo blouse cổ xẻ trắng. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-top-01.jpg', 'active', '2026-12-15 16:59:31', '2026-12-15 16:59:31'),
(2, 1, 'WF-TOP-002', 'Áo blouse đen viền ren', 'ProductHub Studio', 450000.00, 3, 5, 'chiếc', 'Áo blouse đen viền ren. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-top-02.jpg', 'active', '2026-12-15 15:59:31', '2026-12-15 16:59:31'),
(3, 1, 'WF-TOP-003', 'Áo tay lỡ đan dây màu mù tạt', 'ProductHub Studio', 520000.00, 16, 5, 'chiếc', 'Áo tay lỡ đan dây màu mù tạt. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-top-03.jpg', 'active', '2026-12-15 14:59:31', '2026-12-15 16:59:31'),
(4, 2, 'WF-TROUSER-001', 'Quần ống rộng xanh olive', 'ProductHub Studio', 590000.00, 20, 5, 'chiếc', 'Quần ống rộng xanh olive. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-trouser-01.jpg', 'active', '2026-12-15 13:59:31', '2026-12-15 16:59:31'),
(5, 2, 'WF-TROUSER-002', 'Quần suông xẻ gấu màu camel', 'ProductHub Studio', 650000.00, 0, 5, 'chiếc', 'Quần suông xẻ gấu màu camel. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-trouser-02.jpg', 'active', '2026-12-15 12:59:31', '2026-12-15 16:59:31'),
(6, 2, 'WF-TROUSER-003', 'Quần ống rộng xếp ly màu kem', 'ProductHub Studio', 620000.00, 12, 5, 'chiếc', 'Quần ống rộng xếp ly màu kem. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-trouser-03.jpg', 'active', '2026-12-15 11:59:31', '2026-12-15 16:59:31'),
(7, 3, 'WF-DRESS-001', 'Đầm trắng lệch vai xếp nếp', 'ProductHub Studio', 890000.00, 18, 5, 'chiếc', 'Đầm trắng lệch vai xếp nếp. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-dress-01.jpg', 'active', '2026-12-15 10:59:31', '2026-12-15 16:59:31'),
(8, 3, 'WF-DRESS-002', 'Đầm maxi đen sát nách', 'ProductHub Studio', 1090000.00, 9, 5, 'chiếc', 'Đầm maxi đen sát nách. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-dress-02.jpg', 'active', '2026-12-15 09:59:31', '2026-12-15 16:59:31'),
(9, 3, 'WF-DRESS-003', 'Đầm trắng cổ V nhún eo', 'ProductHub Studio', 790000.00, 5, 5, 'chiếc', 'Đầm trắng cổ V nhún eo. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-dress-03.jpg', 'active', '2026-12-15 08:59:31', '2026-12-15 16:59:31'),
(10, 4, 'WF-SKIRT-001', 'Chân váy midi đen dáng xòe', 'ProductHub Studio', 490000.00, 14, 5, 'chiếc', 'Chân váy midi đen dáng xòe. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-skirt-01.jpg', 'active', '2026-12-15 07:59:31', '2026-12-15 16:59:31'),
(11, 4, 'WF-SKIRT-002', 'Chân váy ngắn xếp ly nâu', 'ProductHub Studio', 550000.00, 0, 5, 'chiếc', 'Chân váy ngắn xếp ly nâu. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-skirt-02.jpg', 'active', '2026-12-15 06:59:31', '2026-12-15 16:59:31'),
(12, 4, 'WF-SKIRT-003', 'Chân váy trắng xếp ly dài', 'ProductHub Studio', 590000.00, 20, 5, 'chiếc', 'Chân váy trắng xếp ly dài. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-skirt-03.jpg', 'active', '2026-12-15 05:59:31', '2026-12-15 16:59:31'),
(13, 5, 'WF-JACKET-001', 'Áo khoác camel viền đen thắt eo', 'ProductHub Studio', 1290000.00, 11, 5, 'chiếc', 'Áo khoác camel viền đen thắt eo. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-jacket-01.jpg', 'active', '2026-12-15 04:59:31', '2026-12-15 16:59:31'),
(14, 5, 'WF-JACKET-002', 'Áo blazer đen dáng dài', 'ProductHub Studio', 890000.00, 2, 5, 'chiếc', 'Áo blazer đen dáng dài. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-jacket-02.jpg', 'active', '2026-12-15 03:59:31', '2026-12-15 16:59:31'),
(15, 5, 'WF-JACKET-003', 'Áo khoác phao kem khóa kéo', 'ProductHub Studio', 990000.00, 8, 5, 'chiếc', 'Áo khoác phao kem khóa kéo. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-jacket-03.jpg', 'active', '2026-12-15 02:59:31', '2026-12-15 16:59:31'),
(16, 6, 'WF-SET-001', 'Bộ crop top và quần suông xanh', 'ProductHub Studio', 1190000.00, 15, 5, 'chiếc', 'Bộ crop top và quần suông xanh. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-set-01.jpg', 'active', '2026-12-15 01:59:31', '2026-12-15 16:59:31'),
(17, 6, 'WF-SET-002', 'Bộ quần áo họa tiết nét vẽ', 'ProductHub Studio', 990000.00, 1, 5, 'chiếc', 'Bộ quần áo họa tiết nét vẽ. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-set-02.jpg', 'active', '2026-12-15 00:59:31', '2026-12-15 16:59:31'),
(18, 6, 'WF-SET-003', 'Bộ hai dây và quần short Lounge', 'ProductHub Studio', 1090000.00, 0, 5, 'chiếc', 'Bộ hai dây và quần short Lounge. Một lựa chọn cho tủ đồ nữ hiện đại, dễ kết hợp với các thiết kế cùng bộ sưu tập. Khám phá phom dáng và các thông tin tham khảo bên dưới.', 'assets/images/fashion-set-03.jpg', 'inactive', '2026-12-14 23:59:31', '2026-12-15 16:59:31'),
(19, 1, 'WF-TOP-004', 'Áo kiểu - Lace Trim Wrap Top', '', 420000.00, 10, 5, 'chiếc', 'HuMi WORKSHOP - ÁO KIỂU - LACE TRIM WRAP TOP\r\nÁo sát nách dáng ôm nhẹ, thiết kế cổ chữ V, viền cổ phối ren, thân áo ôm nhẹ phần eo và xòe nhẹ về phía lai.\r\nChất liệu: Vải cotton caro.\r\nMàu sắc: Xanh dương phối trắng', 'uploads/208dd1720ddc7898864890a4c13636dc.jpg', 'active', '2026-12-15 21:53:22', '2026-12-15 21:53:52');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_attributes`
--

CREATE TABLE `product_attributes` (
  `attribute_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `attribute_name` varchar(50) NOT NULL,
  `attribute_value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_attributes`
--

INSERT INTO `product_attributes` (`attribute_id`, `product_id`, `attribute_name`, `attribute_value`) VALUES
(5, 2, 'Chất liệu', 'Cotton pha'),
(6, 2, 'Kích thước', 'S / M / L'),
(7, 2, 'Màu sắc', 'Đen'),
(8, 3, 'Chất liệu', 'Cotton pha'),
(9, 3, 'Kích thước', 'S / M / L'),
(10, 3, 'Màu sắc', 'Vàng mù tạt'),
(11, 4, 'Chất liệu', 'Vải dệt pha'),
(12, 4, 'Kích thước', 'S / M / L'),
(13, 4, 'Màu sắc', 'Xanh olive'),
(14, 4, 'catalog_hot', '1'),
(15, 5, 'Chất liệu', 'Vải dệt pha'),
(16, 5, 'Kích thước', 'S / M / L'),
(17, 5, 'Màu sắc', 'Camel'),
(18, 6, 'Chất liệu', 'Vải dệt pha'),
(19, 6, 'Kích thước', 'S / M / L'),
(20, 6, 'Màu sắc', 'Kem'),
(21, 7, 'Chất liệu', 'Vải dệt mềm'),
(22, 7, 'Kích thước', 'S / M / L'),
(23, 7, 'Màu sắc', 'Trắng'),
(24, 7, 'catalog_hot', '1'),
(25, 8, 'Chất liệu', 'Vải dệt mềm'),
(26, 8, 'Kích thước', 'S / M / L'),
(27, 8, 'Màu sắc', 'Đen'),
(28, 9, 'Chất liệu', 'Vải dệt mềm'),
(29, 9, 'Kích thước', 'S / M / L'),
(30, 9, 'Màu sắc', 'Trắng'),
(31, 10, 'Chất liệu', 'Vải dệt'),
(32, 10, 'Kích thước', 'S / M / L'),
(33, 10, 'Màu sắc', 'Đen'),
(34, 10, 'catalog_hot', '1'),
(35, 11, 'Chất liệu', 'Vải dệt'),
(36, 11, 'Kích thước', 'S / M / L'),
(37, 11, 'Màu sắc', 'Nâu'),
(38, 12, 'Chất liệu', 'Vải dệt'),
(39, 12, 'Kích thước', 'S / M / L'),
(40, 12, 'Màu sắc', 'Trắng'),
(41, 13, 'Chất liệu', 'Vải dệt có lớp lót'),
(42, 13, 'Kích thước', 'S / M / L'),
(43, 13, 'Màu sắc', 'Camel / Đen'),
(44, 13, 'catalog_hot', '1'),
(45, 14, 'Chất liệu', 'Vải dệt có lớp lót'),
(46, 14, 'Kích thước', 'S / M / L'),
(47, 14, 'Màu sắc', 'Đen'),
(48, 15, 'Chất liệu', 'Vải dệt có lớp lót'),
(49, 15, 'Kích thước', 'S / M / L'),
(50, 15, 'Màu sắc', 'Kem'),
(51, 16, 'Chất liệu', 'Vải dệt pha'),
(52, 16, 'Kích thước', 'S / M / L'),
(53, 16, 'Màu sắc', 'Xanh cobalt'),
(54, 16, 'catalog_hot', '1'),
(55, 17, 'Chất liệu', 'Vải dệt pha'),
(56, 17, 'Kích thước', 'S / M / L'),
(57, 17, 'Màu sắc', 'Trắng / Đen'),
(58, 18, 'Chất liệu', 'Vải dệt pha'),
(59, 18, 'Kích thước', 'S / M / L'),
(60, 18, 'Màu sắc', 'Đen / Trắng'),
(61, 1, 'Chất liệu', 'Cotton pha'),
(62, 1, 'Kích thước', 'S / M / L'),
(63, 1, 'Màu sắc', 'Trắng'),
(68, 19, 'Màu sắc', 'Xanh dương phối trắng'),
(69, 19, 'Chất liệu', 'Vải cotton caro'),
(70, 19, 'Kích thước', 'S / M / L');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `product_domain` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `username`, `password_hash`, `role`, `product_domain`, `is_active`, `created_at`) VALUES
(1, 'Quản trị viên', 'admin', '$2y$10$JVfBnBL3BA2wMqslsCJG9eLn6t4yCLSQlj0y9V.nO8gedeJxzOEjm', 'admin', NULL, 1, '2026-12-15 16:59:31'),
(2, 'Khách tham quan', 'khach', '$2y$10$FCo5MtD4/KBgHwBaD.PCvOTWyOgi3L4OXn/qLu7TelJzdXUSQ9coC', 'customer', NULL, 1, '2026-12-15 16:59:31');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `uq_categories_user_name` (`user_id`,`category_name`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `product_code` (`product_code`),
  ADD KEY `idx_products_category` (`category_id`),
  ADD KEY `idx_products_status` (`status`);

--
-- Chỉ mục cho bảng `product_attributes`
--
ALTER TABLE `product_attributes`
  ADD PRIMARY KEY (`attribute_id`),
  ADD UNIQUE KEY `uq_product_attribute_name` (`product_id`,`attribute_name`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `product_attributes`
--
ALTER TABLE `product_attributes`
  MODIFY `attribute_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_categories_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `product_attributes`
--
ALTER TABLE `product_attributes`
  ADD CONSTRAINT `fk_attributes_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
