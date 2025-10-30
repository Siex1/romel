-- Unified database for the romel project: merges ffos_db and coffeeshop into a single ffos_db_unnified
-- Server: localhost (MariaDB 10.4+)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- Ensure target database exists
CREATE DATABASE IF NOT EXISTS `ffos_db_unnified` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ffos_db_unnified`;

-- =========================
-- Schema from ffos_db(1).sql
-- =========================

-- Table: category_list
CREATE TABLE IF NOT EXISTS `category_list` (
  `id` int(30) NOT NULL,
  `name` text NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `category_list` (`id`, `name`, `description`, `status`, `delete_flag`, `date_created`, `date_updated`) VALUES
(1, 'Sandwiches', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In vehicula ipsum nec nibh condimentum congue. Nulla finibus libero vel magna consectetur, sit amet laoreet est aliquam. Nam viverra urna tincidunt lorem tincidunt, eu pellentesque risus blandit.', 1, 1, '2022-05-30 08:41:47', '2025-10-21 22:25:36'),
(2, 'Drinks', 'In id vestibulum ipsum. Cras ut lacus a quam iaculis euismod sit amet eu orci.', 1, 1, '2022-05-30 08:42:12', '2025-10-21 22:25:14'),
(3, 'Meals', 'Cras lobortis porta commodo. Donec at nibh congue, posuere mauris eget, tincidunt massa.', 1, 1, '2022-05-30 08:43:05', '2025-10-21 22:25:31'),
(4, 'Desert', 'Suspendisse nec aliquet metus. Duis et feugiat ipsum. Quisque dignissim at nibh in vehicula. Integer semper ligula porta accumsan dictum.', 1, 1, '2022-05-30 08:43:21', '2025-10-21 22:25:06'),
(5, 'Floats', 'Maecenas venenatis dolor ipsum, sit amet porta augue ultricies in. In augue elit, blandit vel quam sit amet, tincidunt condimentum arcu.', 1, 1, '2022-05-30 08:43:34', '2025-10-21 22:25:20'),
(6, 'Add-ons', 'Phasellus vitae rutrum quam, ac vestibulum dui. Ut at nisl mi. Interdum et malesuada fames ac ante ipsum primis in faucibus.', 1, 1, '2022-05-30 08:43:53', '2025-10-21 22:25:00'),
(7, 'test', 'etst - updated', 0, 1, '2022-05-30 08:44:01', '2022-05-30 08:44:16'),
(8, 'Combo Meals', 'Donec nec pharetra elit. Donec id mattis mauris. Proin molestie neque eget augue vulputate, in feugiat turpis commodo. Sed aliquam nibh ac metus pretium, a lacinia ligula consequat. Ut ac arcu sit amet ex gravida efficitur a nec ante.', 1, 1, '2022-05-30 08:44:37', '2025-10-21 22:25:03'),
(9, 'Group Meals', 'Donec ac sapien gravida, varius diam non, gravida tellus. Quisque ornare augue turpis, malesuada porta erat vulputate eget.', 1, 1, '2022-05-30 08:44:56', '2025-10-21 22:25:24'),
(10, 'COFFEE ', 'KAPE', 1, 0, '2025-10-21 22:28:02', '2025-10-21 22:28:02'),
(11, 'NON-COFFEE', 'non-kape', 1, 0, '2025-10-21 22:28:23', '2025-10-21 22:28:23'),
(12, 'SNACKS', 'mga burgir ganun', 1, 0, '2025-10-21 22:28:51', '2025-10-21 22:28:51'),
(13, 'LIGHT BITES', 'idk', 1, 0, '2025-10-21 22:29:18', '2025-10-21 22:29:18')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `description`=VALUES(`description`), `status`=VALUES(`status`), `delete_flag`=VALUES(`delete_flag`), `date_created`=VALUES(`date_created`), `date_updated`=VALUES(`date_updated`);

-- Table: menu_list
CREATE TABLE IF NOT EXISTS `menu_list` (
  `id` int(30) NOT NULL,
  `category_id` int(30) NOT NULL,
  `code` varchar(100) NOT NULL,
  `name` text NOT NULL,
  `description` text NOT NULL,
  `price` float(12,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `menu_list` (`id`, `category_id`, `code`, `name`, `description`, `price`, `status`, `delete_flag`, `date_created`, `date_updated`) VALUES
(1, 1, 'B1', 'Regular Burger', 'Cras egestas velit eget libero cursus consectetur. Curabitur ligula ligula, ultricies sed elit a, laoreet viverra ante.', 85.00, 1, 1, '2022-05-30 09:06:02', '2025-10-21 22:24:02'),
(2, 3, 'M1', 'Fried Chicken with Rice', 'Proin quis orci nisl. Suspendisse a luctus felis, at blandit magna. Integer sit amet sem urna. Morbi ut neque turpis.', 115.00, 1, 1, '2022-05-30 09:07:42', '2025-10-21 22:24:34'),
(3, 3, 'M2', 'Fried Chicken with 2 Rice', 'Nulla in elementum enim, non pulvinar tortor. Proin aliquet, lacus eu condimentum feugiat, quam odio egestas augue, cursus laoreet ipsum massa vitae purus', 145.00, 1, 1, '2022-05-30 09:08:34', '2025-10-21 22:24:39'),
(4, 9, 'GM1', '6pcs Chicken, Spag, 5 drinks', 'Integer laoreet pharetra augue, sed luctus nulla iaculis eget. Sed vel augue imperdiet est vehicula tristique non vel ante. In malesuada auctor mattis. ', 455.00, 1, 1, '2022-05-30 09:09:53', '2025-10-21 22:24:28'),
(5, 2, 'D1', 'Coke 12oz', 'Cras at risus nec neque semper consectetur. Quisque eget neque imperdiet odio molestie eleifend. Suspendisse sit amet sodales nibh.', 25.00, 1, 1, '2022-05-30 09:11:13', '2025-10-21 22:24:05'),
(6, 2, 'D2', 'Royal 12oz.', 'Cras at risus nec neque semper consectetur. Quisque eget neque imperdiet odio molestie eleifend. Suspendisse sit amet sodales nibh.', 25.00, 1, 1, '2022-05-30 09:11:38', '2025-10-21 22:24:10'),
(7, 5, 'F1', 'Coke Float', 'Cras a metus sed enim gravida placerat a id eros. Aliquam nisi erat, mattis at lacus a, malesuada volutpat urna. Nulla lobortis nibh eget mi scelerisque interdum.', 75.00, 1, 1, '2022-05-30 09:12:07', '2025-10-21 22:24:19'),
(8, 5, 'F2', 'Coffee Float', 'Vestibulum ornare elit et felis malesuada suscipit non consectetur est. Suspendisse vel dui interdum, viverra massa non, hendrerit nisl', 80.00, 1, 1, '2022-05-30 09:12:33', '2025-10-21 22:24:23'),
(9, 6, 'aw3', 'rickssie', 'sisi', 123.00, 1, 1, '2025-10-21 12:53:07', '2025-10-22 08:45:09'),
(10, 10, 'C-A1', 'Americano', 'americano nga ', 99.00, 1, 0, '2025-10-21 22:30:28', '2025-10-21 22:30:28'),
(11, 10, 'C-A2', 'Espresso', 'espresso baby', 99.00, 1, 0, '2025-10-21 22:31:12', '2025-10-21 22:31:12'),
(12, 10, 'C-A3', 'Cappuccino', 'cuppuccino yummy', 99.00, 1, 0, '2025-10-21 22:31:53', '2025-10-21 22:31:53'),
(13, 10, 'C-A4', 'Latte', 'latte dumdum', 99.00, 1, 1, '2025-10-21 22:32:35', '2025-10-21 22:34:38'),
(14, 11, 'NC-B1', 'Chocolate', 'chocolatte bengbeng', 99.00, 1, 0, '2025-10-21 22:33:40', '2025-10-21 22:33:40'),
(15, 11, 'NC-B2', 'Macha', 'green nature', 99.00, 1, 0, '2025-10-21 22:35:09', '2025-10-21 22:35:09'),
(16, 11, 'NC-B3', 'Milktea', 'milktea T_T', 99.00, 1, 0, '2025-10-21 22:35:39', '2025-10-21 22:35:39'),
(17, 12, 'S-K1', 'Burger', 'burgir', 120.00, 1, 0, '2025-10-21 22:41:54', '2025-10-21 22:41:54'),
(18, 13, 'L-H1', 'HOTDOG', 'hotdog ka sakin', 50.00, 1, 0, '2025-10-21 22:42:53', '2025-10-21 22:42:53')
ON DUPLICATE KEY UPDATE `category_id`=VALUES(`category_id`), `code`=VALUES(`code`), `name`=VALUES(`name`), `description`=VALUES(`description`), `price`=VALUES(`price`), `status`=VALUES(`status`), `delete_flag`=VALUES(`delete_flag`), `date_created`=VALUES(`date_created`), `date_updated`=VALUES(`date_updated`);

-- Table: order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `order_id` int(30) NOT NULL,
  `menu_id` int(30) NOT NULL,
  `price` float(12,2) NOT NULL DEFAULT 0.00,
  `quantity` int(30) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `order_items` (`order_id`, `menu_id`, `price`, `quantity`) VALUES
(1, 7, 75.00, 2),
(1, 4, 455.00, 2),
(2, 3, 145.00, 2),
(2, 2, 115.00, 1),
(2, 5, 25.00, 2),
(2, 6, 25.00, 1),
(3, 3, 145.00, 2),
(3, 2, 115.00, 1),
(3, 5, 25.00, 2),
(3, 6, 25.00, 1),
(4, 2, 115.00, 1),
(5, 5, 25.00, 2),
(5, 4, 455.00, 1),
(6, 1, 85.00, 5),
(7, 2, 115.00, 2),
(8, 4, 455.00, 1),
(9, 5, 25.00, 2),
(9, 4, 455.00, 1),
(9, 1, 85.00, 2),
(10, 5, 25.00, 2),
(10, 1, 85.00, 2),
(11, 4, 455.00, 1),
(12, 9, 123.00, 5),
(13, 9, 123.00, 11),
(14, 9, 123.00, 1),
(15, 9, 123.00, 2),
(16, 9, 123.00, 7),
(17, 9, 123.00, 3),
(18, 9, 123.00, 2),
(19, 9, 123.00, 1),
(20, 9, 123.00, 2),
(21, 9, 123.00, 1),
(22, 9, 123.00, 2),
(23, 10, 99.00, 2),
(24, 17, 120.00, 1),
(24, 14, 99.00, 1),
(24, 18, 50.00, 1),
(24, 10, 99.00, 1),
(25, 10, 99.00, 1),
(25, 12, 99.00, 1),
(26, 10, 99.00, 1),
(26, 12, 99.00, 1),
(27, 10, 99.00, 1),
(27, 12, 99.00, 2),
(27, 11, 99.00, 4),
(28, 10, 99.00, 1),
(28, 12, 99.00, 1),
(28, 11, 99.00, 1),
(28, 18, 50.00, 1),
(28, 14, 99.00, 1),
(28, 15, 99.00, 1),
(28, 16, 99.00, 1),
(28, 17, 120.00, 1),
(29, 10, 99.00, 1),
(30, 18, 50.00, 1),
(31, 10, 99.00, 1),
(31, 12, 99.00, 1),
(31, 11, 99.00, 1),
(31, 18, 50.00, 1),
(32, 10, 99.00, 1),
(32, 12, 99.00, 1),
(32, 11, 99.00, 1),
(33, 10, 99.00, 1),
(33, 12, 99.00, 1),
(33, 11, 99.00, 1),
(34, 10, 99.00, 1),
(34, 12, 99.00, 1),
(35, 10, 99.00, 3),
(35, 12, 99.00, 5),
(35, 11, 99.00, 3),
(35, 18, 50.00, 1),
(35, 14, 99.00, 1),
(35, 17, 120.00, 1),
(36, 10, 99.00, 1),
(36, 12, 99.00, 1),
(36, 11, 99.00, 1)
ON DUPLICATE KEY UPDATE `price`=VALUES(`price`), `quantity`=VALUES(`quantity`);

-- Table: order_list
CREATE TABLE IF NOT EXISTS `order_list` (
  `id` int(30) NOT NULL,
  `user_id` int(30) NOT NULL,
  `code` varchar(100) NOT NULL,
  `queue` varchar(50) NOT NULL,
  `total_amount` float(12,2) NOT NULL DEFAULT 0.00,
  `tendered_amount` float(12,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 = Queued,\r\n1 = Served',
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `order_list` (`id`, `user_id`, `code`, `queue`, `total_amount`, `tendered_amount`, `status`, `date_created`, `date_updated`) VALUES
(1, 1, '2022053000001', '00001', 1060.00, 1100.00, 1, '2022-05-30 13:18:45', '2022-05-30 15:43:14'),
(3, 1, '2022053000003', '00003', 480.00, 500.00, 1, '2022-05-30 14:13:12', '2025-10-21 12:54:25'),
(4, 1, '2022053000004', '00004', 115.00, 120.00, 1, '2022-05-30 14:14:10', '2025-10-21 12:54:30'),
(5, 1, '2022053000005', '00005', 505.00, 505.00, 1, '2022-05-30 14:14:38', '2022-05-30 15:29:23'),
(6, 1, '2022053000006', '00006', 425.00, 500.00, 1, '2022-05-30 14:17:37', '2022-05-30 15:28:42'),
(7, 1, '2022053000002', '00002', 230.00, 500.00, 1, '2022-05-30 15:37:52', '2022-05-30 15:43:20'),
(8, 1, '2022053000007', '00007', 455.00, 500.00, 1, '2022-05-30 15:38:24', '2022-05-30 15:38:34'),
(9, 1, '2022053000008', '00008', 675.00, 1000.00, 1, '2022-05-30 15:43:41', '2025-10-21 13:01:22'),
(10, 1, '2022053000009', '00009', 220.00, 250.00, 1, '2022-05-30 15:43:54', '2025-10-21 13:01:24'),
(12, 1, '2025102100001', '00001', 615.00, 700.00, 1, '2025-10-21 13:01:07', '2025-10-21 13:01:27'),
(13, 1, '2025102100002', '00002', 1353.00, 1400.00, 1, '2025-10-21 16:46:36', '2025-10-21 16:46:47'),
(14, 1, '2025102100003', '00003', 123.00, 150.00, 1, '2025-10-21 17:31:21', '2025-10-21 17:31:40'),
(15, 5, '2025102100004', '00004', 246.00, 250.00, 1, '2025-10-21 17:33:29', '2025-10-21 17:34:30'),
(16, 1, '2025102100005', '00005', 861.00, 1000.00, 1, '2025-10-21 18:01:31', '2025-10-21 18:01:41'),
(17, 1, '2025102100006', '00006', 369.00, 400.00, 1, '2025-10-21 18:07:23', '2025-10-21 18:07:34'),
(18, 1, '2025102100007', '00007', 246.00, 300.00, 1, '2025-10-21 18:13:45', '2025-10-21 18:13:55'),
(19, 1, '2025102100008', '00008', 123.00, 130.00, 1, '2025-10-21 18:22:20', '2025-10-21 18:22:29'),
(20, 1, '2025102100009', '00009', 246.00, 300.00, 1, '2025-10-21 20:07:45', '2025-10-21 20:10:29'),
(21, 1, '2025102100010', '00010', 123.00, 150.00, 1, '2025-10-21 21:12:43', '2025-10-21 21:13:08'),
(22, 1, '2025102100011', '00011', 246.00, 300.00, 1, '2025-10-21 21:17:23', '2025-10-21 21:17:40'),
(23, 1, '2025102100012', '00012', 198.00, 200.00, 1, '2025-10-21 22:40:35', '2025-10-21 22:43:24'),
(24, 1, '2025102100013', '00013', 368.00, 400.00, 1, '2025-10-21 22:43:11', '2025-10-21 22:43:28'),
(25, 1, '2025102100014', '00014', 198.00, 200.00, 1, '2025-10-21 23:28:47', '2025-10-21 23:28:54'),
(26, 1, '2025102200001', '00001', 198.00, 200.00, 1, '2025-10-22 07:18:35', '2025-10-22 07:18:43'),
(27, 1, '2025102200002', '00002', 693.00, 700.00, 1, '2025-10-22 08:00:31', '2025-10-22 08:00:39'),
(28, 5, '2025102200003', '00003', 764.00, 800.00, 1, '2025-10-22 08:01:11', '2025-10-22 08:01:30'),
(29, 1, '2025102200004', '00004', 99.00, 100.00, 1, '2025-10-22 08:48:35', '2025-10-28 17:29:33'),
(30, 1, '2025102200005', '00005', 50.00, 50.00, 0, '2025-10-22 08:53:04', '2025-10-22 08:53:04'),
(31, 1, '2025102200006', '00006', 347.00, 400.00, 1, '2025-10-22 09:43:06', '2025-10-22 09:43:32'),
(32, 5, '2025102200007', '00007', 297.00, 300.00, 1, '2025-10-22 09:45:19', '2025-10-22 09:45:50'),
(33, 1, '2025102800001', '00001', 297.00, 300.00, 1, '2025-10-28 17:31:18', '2025-10-28 17:31:36'),
(34, 1, '2025102800002', '00002', 198.00, 200.00, 1, '2025-10-28 17:31:26', '2025-10-28 17:31:35'),
(35, 1, '2025102800003', '00003', 1358.00, 1400.00, 1, '2025-10-28 18:46:49', '2025-10-28 18:47:20'),
(36, 1, '2025102900001', '00001', 297.00, 300.00, 1, '2025-10-29 09:28:32', '2025-10-29 09:28:38')
ON DUPLICATE KEY UPDATE `user_id`=VALUES(`user_id`), `code`=VALUES(`code`), `queue`=VALUES(`queue`), `total_amount`=VALUES(`total_amount`), `tendered_amount`=VALUES(`tendered_amount`), `status`=VALUES(`status`), `date_created`=VALUES(`date_created`), `date_updated`=VALUES(`date_updated`);

-- Table: system_info
CREATE TABLE IF NOT EXISTS `system_info` (
  `id` int(30) NOT NULL,
  `meta_field` text NOT NULL,
  `meta_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `system_info` (`id`, `meta_field`, `meta_value`) VALUES
(1, 'name', 'Maestro\'s Food House'),
(6, 'short_name', 'MFH-POS'),
(11, 'logo', 'uploads/logo.png?v=1761022840'),
(13, 'user_avatar', 'uploads/user_avatar.jpg'),
(14, 'cover', 'uploads/cover.png?v=1761060077'),
(17, 'phone', '456-987-1231'),
(18, 'mobile', '09123456987 / 094563212222 '),
(19, 'email', 'info@musicschool.com'),
(20, 'address', 'Here St, Down There City, Anywhere Here, 2306 -updated')
ON DUPLICATE KEY UPDATE `meta_field`=VALUES(`meta_field`), `meta_value`=VALUES(`meta_value`);

-- Table: users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(50) NOT NULL,
  `firstname` varchar(250) NOT NULL,
  `middlename` text DEFAULT NULL,
  `lastname` varchar(250) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `avatar` text DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `type` tinyint(1) NOT NULL DEFAULT 0,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='2';

INSERT INTO `users` (`id`, `firstname`, `middlename`, `lastname`, `username`, `password`, `avatar`, `last_login`, `type`, `date_added`, `date_updated`) VALUES
(1, 'Adminstrator', '', 'Admin', 'admin', '0192023a7bbd73250516f069df18b500', 'uploads/avatars/1.png?v=1761058992', NULL, 1, '2021-01-20 14:02:37', '2025-10-21 23:03:12'),
(2, 'admin', NULL, 'admin', 'admin', 'admin', NULL, NULL, 0, '2025-10-21 12:50:42', '2025-10-21 12:50:42'),
(5, 'rickssie', 'g', 'hubahib', 'staff1', '4d7d719ac0cf3d78ea8a94701913fe47', 'uploads/avatars/5.png?v=1761039190', NULL, 2, '2025-10-21 17:33:10', '2025-10-21 17:33:10'),
(6, 'rickssie', 'g', 'again', 'chikindada', 'd1df5af23482fae62ccfa4103ec16045', 'uploads/avatars/6.png?v=1761039258', NULL, 3, '2025-10-21 17:34:18', '2025-10-21 17:34:18')
ON DUPLICATE KEY UPDATE `firstname`=VALUES(`firstname`), `middlename`=VALUES(`middlename`), `lastname`=VALUES(`lastname`), `username`=VALUES(`username`), `password`=VALUES(`password`), `avatar`=VALUES(`avatar`), `last_login`=VALUES(`last_login`), `type`=VALUES(`type`), `date_added`=VALUES(`date_added`), `date_updated`=VALUES(`date_updated`);

-- Indexes and constraints for ffos tables
ALTER TABLE `category_list` ADD PRIMARY KEY (`id`);
ALTER TABLE `menu_list` ADD PRIMARY KEY (`id`), ADD KEY `category_id` (`category_id`);
ALTER TABLE `order_items` ADD KEY `order_id` (`order_id`), ADD KEY `menu_id` (`menu_id`);
ALTER TABLE `order_list` ADD PRIMARY KEY (`id`), ADD KEY `user_id` (`user_id`);
ALTER TABLE `system_info` ADD PRIMARY KEY (`id`);
ALTER TABLE `users` ADD PRIMARY KEY (`id`);

ALTER TABLE `category_list` MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
ALTER TABLE `menu_list` MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
ALTER TABLE `order_list` MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;
ALTER TABLE `system_info` MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
ALTER TABLE `users` MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

ALTER TABLE `menu_list` ADD CONSTRAINT `category_id_fk_ml` FOREIGN KEY (`category_id`) REFERENCES `category_list` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;
ALTER TABLE `order_list` ADD CONSTRAINT `user_id_fk_ol` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

-- =========================
-- Schema from coffeeshop.sql (brought into ffos_db_unnified)
-- =========================

-- Table: reservation
CREATE TABLE IF NOT EXISTS `reservation` (
  `id` int(20) NOT NULL,
  `user_id` int(20) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `seats` int(20) NOT NULL,
  `r_date` varchar(20) NOT NULL,
  `r_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `reservation` (`id`, `user_id`, `name`, `email`, `seats`, `r_date`, `r_time`) VALUES
(1, 4, 'name', 'adee@gmail.com', 2, '2023-01-09', '12:00:00'),
(3, 4, 'adeel new', 'adee@gmail.com', 7, '2023-01-10', '12:00:00'),
(5, 8, 'rickssie', 'exampleone@gmail.com', 5, '2025-10-29', '12:00:00'),
(6, 9, 'rickssie', 'ngggodi1@gmail.com', 5, '2025-10-30', '12:00:00')
ON DUPLICATE KEY UPDATE `user_id`=VALUES(`user_id`), `name`=VALUES(`name`), `email`=VALUES(`email`), `seats`=VALUES(`seats`), `r_date`=VALUES(`r_date`);

-- Table: user (public site users)
CREATE TABLE IF NOT EXISTS `user` (
  `id` int(20) NOT NULL,
  `name` varchar(200) NOT NULL,
  `lastname` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `user` (`id`, `name`, `lastname`, `email`, `password`) VALUES
(4, 'adeel', 'adeel sw', 'adee@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b'),
(7, 'chikin', 'dada', 'chikindada@gmail.com', 'd1df5af23482fae62ccfa4103ec16045'),
(8, 'example', 'one', 'exampleone@gmail.com', '8439df65df9cf7c2a124c196911e83f3'),
(6, 'jami', 'janu', 'jami@mail.com', '827ccb0eea8a706c4c34a16891f84e7b'),
(9, 'rickssie', 'hub', 'ngggodi1@gmail.com', '8439df65df9cf7c2a124c196911e83f3'),
(3, 'Adeel', 'Adeel', 'sub@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `lastname`=VALUES(`lastname`), `email`=VALUES(`email`), `password`=VALUES(`password`);

-- Indexes for coffeeshop tables
ALTER TABLE `reservation` ADD PRIMARY KEY (`id`);
ALTER TABLE `user` ADD PRIMARY KEY (`email`), ADD UNIQUE KEY `id` (`id`);

-- AUTO_INCREMENT for coffeeshop tables
ALTER TABLE `reservation` MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
ALTER TABLE `user` MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

COMMIT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


