-- phpMyAdmin SQL Dump
-- version 4.7.9
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 20, 2021 at 11:52 AM
-- Server version: 5.7.21
-- PHP Version: 7.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jetro`
--

-- --------------------------------------------------------

--
-- Table structure for table `aauth_groups`
--

DROP TABLE IF EXISTS `aauth_groups`;
CREATE TABLE IF NOT EXISTS `aauth_groups` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `definition` text,
  `status` int(1) DEFAULT '0',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `aauth_groups`
--

INSERT INTO `aauth_groups` (`id`, `name`, `definition`, `status`) VALUES
(1, 'Admin', 'Super Admin Group', 1),
(2, 'Public', 'Public Access Group', 1),
(3, 'Defaults', 'Default Access Group', 1),
(4, 'testtes', 'test', 1),
(5, 'test', 'tes', 1),
(6, 'user', 'user', 1);

-- --------------------------------------------------------

--
-- Table structure for table `aauth_group_to_group`
--

DROP TABLE IF EXISTS `aauth_group_to_group`;
CREATE TABLE IF NOT EXISTS `aauth_group_to_group` (
  `group_id` int(11) UNSIGNED NOT NULL,
  `subgroup_id` int(11) UNSIGNED NOT NULL,
  PRIMARY KEY (`group_id`,`subgroup_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `aauth_login_attempts`
--

DROP TABLE IF EXISTS `aauth_login_attempts`;
CREATE TABLE IF NOT EXISTS `aauth_login_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(39) DEFAULT '0',
  `timestamp` datetime DEFAULT NULL,
  `login_attempts` tinyint(2) DEFAULT '0',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `aauth_perms`
--

DROP TABLE IF EXISTS `aauth_perms`;
CREATE TABLE IF NOT EXISTS `aauth_perms` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `definition` text,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `aauth_perm_to_group`
--

DROP TABLE IF EXISTS `aauth_perm_to_group`;
CREATE TABLE IF NOT EXISTS `aauth_perm_to_group` (
  `perm_id` int(11) UNSIGNED NOT NULL,
  `group_id` int(11) UNSIGNED NOT NULL,
  PRIMARY KEY (`perm_id`,`group_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `aauth_perm_to_user`
--

DROP TABLE IF EXISTS `aauth_perm_to_user`;
CREATE TABLE IF NOT EXISTS `aauth_perm_to_user` (
  `perm_id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  PRIMARY KEY (`perm_id`,`user_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `aauth_pms`
--

DROP TABLE IF EXISTS `aauth_pms`;
CREATE TABLE IF NOT EXISTS `aauth_pms` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `sender_id` int(11) UNSIGNED NOT NULL,
  `receiver_id` int(11) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text,
  `date_sent` datetime DEFAULT NULL,
  `date_read` datetime DEFAULT NULL,
  `pm_deleted_sender` int(1) DEFAULT NULL,
  `pm_deleted_receiver` int(1) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `full_index` (`id`,`sender_id`,`receiver_id`,`date_read`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `aauth_users`
--

DROP TABLE IF EXISTS `aauth_users`;
CREATE TABLE IF NOT EXISTS `aauth_users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `emp_no` varchar(25) NOT NULL DEFAULT '0',
  `email` varchar(100) DEFAULT NULL,
  `pass` varchar(64) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `banned` tinyint(1) DEFAULT '0',
  `full_name` varchar(50) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `last_activity` datetime DEFAULT NULL,
  `date_created` datetime DEFAULT NULL,
  `forgot_exp` text,
  `remember_time` datetime DEFAULT NULL,
  `remember_exp` text,
  `verification_code` text,
  `totp_secret` varchar(16) DEFAULT NULL,
  `ip_address` text,
  `group_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `aauth_users`
--

INSERT INTO `aauth_users` (`id`, `emp_no`, `email`, `pass`, `username`, `banned`, `full_name`, `phone`, `last_login`, `last_activity`, `date_created`, `forgot_exp`, `remember_time`, `remember_exp`, `verification_code`, `totp_secret`, `ip_address`, `group_id`, `created_at`, `updated_at`, `created_by`, `updated_by`, `status`) VALUES
(1, '0002', 'admin@gmail.com', 'eda4f04906a9473e17272b4bf56c50902dc00ac72f435717d2ea2e257e368822', 'admin', 0, 'thul', '092', '2021-01-20 18:48:27', '2021-01-20 18:48:27', NULL, NULL, NULL, NULL, NULL, NULL, '::1', 1, NULL, '2020-03-28 14:46:08', NULL, 1, 1),
(2, '0', 'user@gmail.com', '1cf4fc4f9eca1ea155dc1a312152fb5af48b4771549af1067bc4467ffd627d3a', 'user', 0, 'user', '092', '2020-03-28 22:34:09', '2020-03-28 22:34:09', '2020-03-28 22:33:55', NULL, NULL, NULL, NULL, NULL, '::1', 6, '2020-03-28 15:33:55', NULL, 1, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `aauth_user_to_group`
--

DROP TABLE IF EXISTS `aauth_user_to_group`;
CREATE TABLE IF NOT EXISTS `aauth_user_to_group` (
  `user_id` int(11) UNSIGNED NOT NULL,
  `group_id` int(11) UNSIGNED NOT NULL,
  PRIMARY KEY (`user_id`,`group_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `aauth_user_to_group`
--

INSERT INTO `aauth_user_to_group` (`user_id`, `group_id`) VALUES
(1, 1),
(1, 3);

-- --------------------------------------------------------

--
-- Table structure for table `aauth_user_variables`
--

DROP TABLE IF EXISTS `aauth_user_variables`;
CREATE TABLE IF NOT EXISTS `aauth_user_variables` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) UNSIGNED NOT NULL,
  `data_key` varchar(100) NOT NULL,
  `value` text,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `user_id_index` (`user_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pref` varchar(150) NOT NULL,
  `khmer` varchar(200) DEFAULT NULL,
  `latin` varchar(200) NOT NULL,
  `parent` varchar(5) DEFAULT '0',
  `description` varchar(200) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `status` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `ci_sessions`
--

DROP TABLE IF EXISTS `ci_sessions`;
CREATE TABLE IF NOT EXISTS `ci_sessions` (
  `id` varchar(40) COLLATE utf8_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8_unicode_ci NOT NULL,
  `timestamp` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `data` blob NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `ci_sessions_timestamp` (`timestamp`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `ci_sessions`
--

INSERT INTO `ci_sessions` (`id`, `ip_address`, `timestamp`, `data`) VALUES
('b9j7gvofj9kttmqmqjt2orsdd2un6f8i', '::1', 1611143520, 0x5f5f63695f6c6173745f726567656e65726174657c693a313631313134333330333b69647c733a313a2231223b757365726e616d657c733a353a2261646d696e223b656d61696c7c733a31353a2261646d696e40676d61696c2e636f6d223b70686f6e657c733a333a22303932223b66756c6c5f6e616d657c733a343a227468756c223b67726f75705f69647c733a313a2231223b6c6f67676564696e7c623a313b),
('p405k81l2ep3nvd99lmsm65pfcnlvc2u', '::1', 1587785251, 0x5f5f63695f6c6173745f726567656e65726174657c693a313538373738353034393b69647c733a313a2231223b757365726e616d657c733a353a2261646d696e223b656d61696c7c733a31353a2261646d696e40676d61696c2e636f6d223b70686f6e657c733a333a22303932223b66756c6c5f6e616d657c733a343a227468756c223b67726f75705f69647c733a313a2231223b6c6f67676564696e7c623a313b),
('uegnte3ad9kbj422air9tu5pdrj1aasl', '::1', 1587785049, 0x5f5f63695f6c6173745f726567656e65726174657c693a313538373738353034393b69647c733a313a2231223b757365726e616d657c733a353a2261646d696e223b656d61696c7c733a31353a2261646d696e40676d61696c2e636f6d223b70686f6e657c733a333a22303932223b66756c6c5f6e616d657c733a343a227468756c223b67726f75705f69647c733a313a2231223b6c6f67676564696e7c623a313b);

-- --------------------------------------------------------

--
-- Table structure for table `currency`
--

DROP TABLE IF EXISTS `currency`;
CREATE TABLE IF NOT EXISTS `currency` (
  `currency_id` int(11) NOT NULL AUTO_INCREMENT,
  `currency_code` longtext COLLATE utf8_unicode_ci NOT NULL,
  `currency_symbol` longtext COLLATE utf8_unicode_ci NOT NULL,
  `currency_name` longtext COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`currency_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `currency`
--

INSERT INTO `currency` (`currency_id`, `currency_code`, `currency_symbol`, `currency_name`) VALUES
(1, 'Riels', 'រ', 'Cambodia'),
(2, 'USD', '$', 'US dollar');

-- --------------------------------------------------------

--
-- Table structure for table `groups`
--

DROP TABLE IF EXISTS `groups`;
CREATE TABLE IF NOT EXISTS `groups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT '0',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `groups`
--

INSERT INTO `groups` (`id`, `name`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `status`) VALUES
(1, 'Group-1', 'Group-1', '2019-12-09 18:05:01', NULL, NULL, 1, NULL, NULL, 1),
(2, 'Group-2', 'Group-2', '2019-12-19 02:21:46', NULL, NULL, 1, NULL, NULL, 1),
(3, 'Group-3', 'Group-3', '2019-12-19 02:22:15', NULL, NULL, 1, NULL, NULL, 1),
(4, 'Group-4', 'Group-4', '2019-12-19 02:22:29', NULL, NULL, 1, NULL, NULL, 1),
(5, 'Group-5', 'Group-5', '2019-12-19 02:22:41', NULL, NULL, 1, NULL, NULL, 1),
(6, 'Group-6', 'Group-6', '2019-12-19 02:22:51', NULL, NULL, 1, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

DROP TABLE IF EXISTS `items`;
CREATE TABLE IF NOT EXISTS `items` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `khmer` varchar(150) DEFAULT NULL,
  `latin` varchar(150) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `item_type` varchar(50) DEFAULT NULL,
  `description` varchar(150) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(10) DEFAULT NULL,
  `updated_by` int(10) DEFAULT NULL,
  `status` int(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `khmer`, `latin`, `category_id`, `qty`, `item_type`, `description`, `created_at`, `updated_at`, `created_by`, `updated_by`, `status`) VALUES
(11, 'angkor can', 'angkor can', 6, NULL, '1', '1 pack 24 pcs', '2020-03-06 11:37:31', NULL, 1, NULL, 1),
(12, 'air-conditioner repair', 'air-conditioner repair', 0, NULL, '2', 'hello', '2020-03-06 11:38:32', NULL, 1, NULL, 1),
(13, '', '', 0, NULL, '', '', '2020-03-21 20:41:58', NULL, 1, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` int(11) NOT NULL,
  `building-index` tinyint(1) DEFAULT '0',
  `building-add` tinyint(1) DEFAULT '0',
  `building-edit` tinyint(1) DEFAULT '0',
  `building-delete` tinyint(1) DEFAULT '0',
  `floor-index` tinyint(1) DEFAULT '0',
  `floor-add` tinyint(1) DEFAULT '0',
  `floor-edit` tinyint(1) DEFAULT '0',
  `floor-delete` tinyint(1) DEFAULT '0',
  `room-index` tinyint(1) DEFAULT '0',
  `room-add` tinyint(1) DEFAULT '0',
  `room-edit` tinyint(1) DEFAULT '0',
  `room-delete` tinyint(1) DEFAULT '0',
  `staying-index` tinyint(1) DEFAULT '0',
  `staying-add` tinyint(1) DEFAULT '0',
  `staying-edit` tinyint(1) DEFAULT '0',
  `staying-delete` tinyint(1) DEFAULT '0',
  `usage-index` tinyint(1) DEFAULT '0',
  `usage-add` tinyint(1) DEFAULT '0',
  `usage-edit` tinyint(1) DEFAULT '0',
  `usage-delete` tinyint(1) DEFAULT '0',
  `type-index` tinyint(1) DEFAULT '0',
  `type-add` tinyint(1) DEFAULT '0',
  `type-edit` tinyint(1) DEFAULT '0',
  `type-delete` tinyint(1) DEFAULT '0',
  `price-index` tinyint(1) DEFAULT '0',
  `price-add` tinyint(1) DEFAULT '0',
  `price-edit` tinyint(1) DEFAULT '0',
  `price-delete` tinyint(1) DEFAULT '0',
  `user-index` tinyint(1) DEFAULT '0',
  `user-add` tinyint(1) DEFAULT '0',
  `user-edit` tinyint(1) DEFAULT '0',
  `user-delete` tinyint(1) DEFAULT '0',
  `permission-index` tinyint(1) DEFAULT '0',
  `permission-add` tinyint(1) DEFAULT '0',
  `permission-edit` tinyint(1) DEFAULT '0',
  `permission-delete` tinyint(1) DEFAULT '0',
  `room_payment-index` tinyint(1) DEFAULT '0',
  `room_payment-add` tinyint(1) DEFAULT '0',
  `room_payment-edit` tinyint(1) DEFAULT '0',
  `room_payment-print` tinyint(1) DEFAULT '0',
  `reservation-index` tinyint(1) DEFAULT '0',
  `reservation-add` tinyint(1) DEFAULT '0',
  `reservation-edit` tinyint(1) DEFAULT '0',
  `reservation-delete` tinyint(1) DEFAULT '0',
  `medical_item-index` tinyint(1) DEFAULT '0',
  `medical_item-add` tinyint(1) DEFAULT '0',
  `medical_item-edit` tinyint(1) DEFAULT '0',
  `medical_item-delete` tinyint(1) DEFAULT '0',
  `category-index` tinyint(1) DEFAULT '0',
  `category-add` tinyint(1) DEFAULT '0',
  `category-edit` tinyint(1) DEFAULT '0',
  `category-delete` tinyint(1) DEFAULT '0',
  `department-index` tinyint(1) DEFAULT '0',
  `department-add` tinyint(1) DEFAULT '0',
  `department-edit` tinyint(1) DEFAULT '0',
  `department-delete` tinyint(1) DEFAULT '0',
  `vendor-index` tinyint(1) DEFAULT '0',
  `vendor-add` tinyint(1) DEFAULT '0',
  `vendor-edit` tinyint(1) DEFAULT '0',
  `vendor-delete` tinyint(1) DEFAULT '0',
  `supplier-index` tinyint(1) DEFAULT '0',
  `supplier-add` tinyint(1) DEFAULT '0',
  `supplier-edit` tinyint(1) DEFAULT '0',
  `supplier-delete` tinyint(1) NOT NULL DEFAULT '0',
  `payment_transaction-edit` tinyint(1) DEFAULT '0',
  `rate-index` tinyint(1) DEFAULT '0',
  `rate-add` tinyint(1) DEFAULT '0',
  `rate-edit` tinyint(1) DEFAULT '0',
  `rate-delete` tinyint(1) DEFAULT '0',
  `checkup-index` tinyint(1) DEFAULT '0',
  `contacting-index` tinyint(1) DEFAULT '0',
  `payment_transaction-index` tinyint(1) DEFAULT '0',
  `payment_transaction-pay` tinyint(1) DEFAULT '0',
  `payment_transaction-print` tinyint(1) DEFAULT '0',
  `purchase-index` tinyint(1) DEFAULT '0',
  `receive-index` tinyint(1) DEFAULT '0',
  `item-index` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `group_id`, `building-index`, `building-add`, `building-edit`, `building-delete`, `floor-index`, `floor-add`, `floor-edit`, `floor-delete`, `room-index`, `room-add`, `room-edit`, `room-delete`, `staying-index`, `staying-add`, `staying-edit`, `staying-delete`, `usage-index`, `usage-add`, `usage-edit`, `usage-delete`, `type-index`, `type-add`, `type-edit`, `type-delete`, `price-index`, `price-add`, `price-edit`, `price-delete`, `user-index`, `user-add`, `user-edit`, `user-delete`, `permission-index`, `permission-add`, `permission-edit`, `permission-delete`, `room_payment-index`, `room_payment-add`, `room_payment-edit`, `room_payment-print`, `reservation-index`, `reservation-add`, `reservation-edit`, `reservation-delete`, `medical_item-index`, `medical_item-add`, `medical_item-edit`, `medical_item-delete`, `category-index`, `category-add`, `category-edit`, `category-delete`, `department-index`, `department-add`, `department-edit`, `department-delete`, `vendor-index`, `vendor-add`, `vendor-edit`, `vendor-delete`, `supplier-index`, `supplier-add`, `supplier-edit`, `supplier-delete`, `payment_transaction-edit`, `rate-index`, `rate-add`, `rate-edit`, `rate-delete`, `checkup-index`, `contacting-index`, `payment_transaction-index`, `payment_transaction-pay`, `payment_transaction-print`, `purchase-index`, `receive-index`, `item-index`) VALUES
(1, 3, 1, 1, 1, NULL, 1, NULL, NULL, NULL, 1, NULL, NULL, NULL, 1, NULL, NULL, NULL, 1, 1, 1, NULL, 1, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 1, NULL, NULL, NULL, 0, 0, 1, NULL, 0, 0, 0, 0),
(2, 2, 1, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(3, 4, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(4, 5, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(5, 6, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `prices`
--

DROP TABLE IF EXISTS `prices`;
CREATE TABLE IF NOT EXISTS `prices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `price` decimal(7,2) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT '0',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `prices`
--

INSERT INTO `prices` (`id`, `price`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `status`) VALUES
(1, '50.00', 'room', '2019-12-10 08:24:59', NULL, NULL, 1, NULL, NULL, 1),
(2, '60.00', 'room', '2019-12-10 08:25:12', '2020-03-16 10:25:09', NULL, 1, 1, NULL, 1),
(3, '70.00', 'room\r\n\r\n', '2019-12-10 09:19:45', '2020-03-16 10:25:16', NULL, 1, 1, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
CREATE TABLE IF NOT EXISTS `purchases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `file` varchar(100) DEFAULT NULL,
  `comment` varchar(250) DEFAULT NULL,
  `post_date` date DEFAULT NULL,
  `valid_until` date DEFAULT NULL,
  `document_date` date DEFAULT NULL,
  `required_date` date DEFAULT NULL,
  `non_budget` int(11) DEFAULT '1',
  `subtotal` decimal(10,0) DEFAULT NULL,
  `vat` decimal(10,0) DEFAULT NULL,
  `grand` decimal(10,0) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT '1',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=165 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
CREATE TABLE IF NOT EXISTS `rooms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL DEFAULT '0',
  `building_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '10' COMMENT '9=to wait, 10=Done, 11= Extend Day, 12= Maintenain',
  `floor_id` int(11) NOT NULL DEFAULT '0',
  `price` int(11) DEFAULT NULL,
  `begin_water` int(11) DEFAULT NULL,
  `begin_elect` int(11) DEFAULT NULL,
  `new_water_usage` int(11) DEFAULT NULL,
  `new_elect_usage` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT '0',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `building_id`, `type_id`, `floor_id`, `price`, `begin_water`, `begin_elect`, `new_water_usage`, `new_elect_usage`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `status`) VALUES
(1, 'Room1', 3, 11, 2, 50, 10, 21, 23, 28, '2019-12-10 08:26:06', '2020-03-23 15:02:58', NULL, 1, 1, NULL, 1),
(2, 'Room2', 4, 10, 2, 50, 102, 12, 76, 177, '2019-12-10 09:13:24', '2020-03-22 04:47:44', NULL, 1, 1, NULL, 1),
(3, 'Room3', 3, 10, 3, 60, 12, 30, 1, 1, '2019-12-13 06:54:15', '2020-03-23 15:02:58', NULL, 1, 1, NULL, 1),
(4, 'Room4', 5, 10, 4, 50, 10, 20, 36, 48, '2019-12-13 07:59:16', '2020-03-12 02:08:23', NULL, 1, 1, NULL, 1),
(5, 'Room7', 7, 10, 3, 60, 10, 10, 40, 60, '2019-12-24 02:55:25', '2020-03-12 02:08:37', NULL, 1, 1, NULL, 1),
(6, 'Room6', 6, 10, 2, 70, 20, 10, 116, 137, '2019-12-25 07:14:38', '2020-03-22 04:48:05', NULL, 1, 1, NULL, 1),
(7, 'Room8', 7, 10, 2, 50, 12, 10, NULL, NULL, '2020-01-28 09:22:59', '2020-03-12 02:08:45', NULL, 1, 1, NULL, 1),
(8, 'RoomA', 4, 10, 3, 50, 10, 21, 15, 12, '2020-02-11 08:29:26', '2020-03-12 02:07:48', NULL, 1, 1, NULL, 1),
(9, 'Room09', 4, 10, 3, 50, 10, 12, NULL, NULL, '2020-02-20 07:14:23', '2020-03-12 02:07:55', NULL, 1, 1, NULL, 1),
(43, '001', 4, 10, 2, 70, 9, 14, NULL, NULL, '2020-03-04 08:14:46', '2020-03-12 02:09:00', NULL, 1, 1, NULL, 0),
(44, '002', 4, 10, 2, 70, 10, 15, NULL, NULL, '2020-03-04 08:20:57', '2020-03-12 02:09:04', NULL, 1, 1, NULL, 0),
(45, '003', 4, 10, 3, 50, 7, 14, NULL, NULL, '2020-03-04 08:37:34', '2020-03-12 02:09:09', NULL, 1, 1, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `settings_id` int(11) NOT NULL AUTO_INCREMENT,
  `type` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `system_name` longtext NOT NULL,
  `system_title` longtext NOT NULL,
  `address` longtext NOT NULL,
  `water_price` decimal(10,0) NOT NULL,
  `elect_price` decimal(10,0) NOT NULL,
  `created_by` int(10) NOT NULL DEFAULT '0',
  `updated_by` int(10) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`settings_id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`settings_id`, `type`, `description`, `system_name`, `system_title`, `address`, `water_price`, `elect_price`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'system_name', 'Rent Room', '', '', '', '2500', '1000', 0, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `stayings`
--

DROP TABLE IF EXISTS `stayings`;
CREATE TABLE IF NOT EXISTS `stayings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `room_id` int(11) DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  `usage_id` int(11) DEFAULT NULL,
  `staying_name` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `gender_id` int(11) DEFAULT NULL,
  `date_in` date DEFAULT NULL,
  `tobe_leave` date DEFAULT NULL,
  `leave_date` date DEFAULT NULL,
  `id_card` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `job` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `number_person` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `comment` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL,
  `checkup` int(1) DEFAULT '0',
  `car` int(11) DEFAULT NULL,
  `moto` int(11) DEFAULT NULL,
  `bicycle` int(11) DEFAULT NULL,
  `unpaid_amount` float NOT NULL DEFAULT '0',
  `booking` float DEFAULT NULL,
  `paid_date` date DEFAULT NULL,
  `next_paid_date` date DEFAULT NULL,
  `created_by` int(10) NOT NULL DEFAULT '0',
  `updated_by` int(10) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `status` int(1) NOT NULL DEFAULT '1',
  `is_paid` int(1) NOT NULL DEFAULT '0' COMMENT '1=paid, 0=unpaid',
  `last_invoice_id` int(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=46 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `stayings`
--

INSERT INTO `stayings` (`id`, `room_id`, `type_id`, `usage_id`, `staying_name`, `gender_id`, `date_in`, `tobe_leave`, `leave_date`, `id_card`, `phone`, `job`, `number_person`, `comment`, `checkup`, `car`, `moto`, `bicycle`, `unpaid_amount`, `booking`, `paid_date`, `next_paid_date`, `created_by`, `updated_by`, `created_at`, `updated_at`, `status`, `is_paid`, `last_invoice_id`) VALUES
(43, 1, 2, 0, 'Bun thul', 1, '2020-01-09', NULL, NULL, '0987656', '0672345678', 'programmer', '3', 'hello', 1, 1, 1, 1, 0, 20, '2020-03-24', '2020-10-09', 1, 1, '2020-02-25 09:38:00', '2020-03-21 18:13:02', 1, 0, 257),
(44, 6, 6, 214, 'Ra', 1, '2020-01-08', NULL, NULL, '123456', '034876543', 'business man', '2', '', 0, 1, 1, 0, 578500, 20, '2020-07-16', '2020-08-08', 1, 1, '2020-02-25 09:39:10', '2020-02-25 09:40:30', 1, 0, 0),
(42, 2, 2, 213, 'Sovanrom', 1, '2020-01-15', NULL, NULL, '65432', '16800067', 'programmer', '3', '', 0, 1, 2, 0, 203500, 20, '1970-01-01', '2020-10-15', 1, 1, '2020-02-25 09:36:11', '2020-02-25 09:40:04', 1, 0, 0),
(45, 3, 3, 0, '', 0, '1970-01-01', NULL, NULL, '', '', '', '', '', 0, 0, 0, 0, 0, 0, NULL, '1970-02-01', 1, 1, '2020-03-21 18:55:36', '2020-03-21 20:26:28', 1, 0, 256);

-- --------------------------------------------------------

--
-- Table structure for table `types`
--

DROP TABLE IF EXISTS `types`;
CREATE TABLE IF NOT EXISTS `types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` int(11) DEFAULT '1',
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT '5' COMMENT '2:Staying;3: tobeleave;4:Leaved;5:Tobe Come',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `types`
--

INSERT INTO `types` (`id`, `type`, `name`, `description`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `status`) VALUES
(1, NULL, 'test', 'test', '2019-12-09 18:05:01', NULL, NULL, 1, NULL, NULL, 1),
(2, 1, 'Staying', 'room', '2019-12-19 02:21:46', NULL, NULL, 1, NULL, NULL, 1),
(3, 1, 'Tobe Leave', 'room', '2019-12-19 02:22:15', NULL, NULL, 1, NULL, NULL, 1),
(4, 1, 'Leaved', 'room', '2019-12-19 02:22:29', NULL, NULL, 1, NULL, NULL, 1),
(5, NULL, 'Confirm', 'room', '2019-12-19 02:22:41', NULL, NULL, 1, NULL, NULL, 1),
(6, 1, 'Tobe Come', 'room', '2019-12-19 02:22:51', NULL, NULL, 1, NULL, NULL, 1),
(7, NULL, 'Water', 'water', '2020-01-06 02:00:16', NULL, NULL, 1, NULL, NULL, 1),
(8, NULL, 'Electricity', 'electricity', '2020-01-06 02:00:32', NULL, NULL, 1, NULL, NULL, 1),
(9, NULL, 'Wait', 'checkup', '2020-02-17 07:16:25', NULL, NULL, 1, NULL, NULL, 1),
(10, NULL, 'Done', 'checkup', '2020-02-17 07:16:45', NULL, NULL, 1, NULL, NULL, 1),
(11, NULL, 'Extend day', 'checkup', '2020-02-17 07:17:09', NULL, NULL, 1, NULL, NULL, 1),
(12, NULL, 'Maintenance', 'checkup', '2020-02-17 07:18:13', NULL, NULL, 1, NULL, NULL, 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
