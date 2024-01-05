-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2022 at 03:26 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rigourusers`
--

-- --------------------------------------------------------

--
-- Table structure for table `banks`
--

DROP TABLE IF EXISTS `banks`;

CREATE TABLE `banks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bank_name` char(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abbreviation` char(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `paystack_code` char(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banks`
--

INSERT INTO `banks` (`id`, `bank_name`, `abbreviation`, `paystack_code`, `created_at`, `updated_at`) VALUES
(1, 'Access Bank', 'Access', '044', NULL, NULL),
(2, 'Citibank Nigeria', 'CITI', '023', NULL, NULL),
(3, 'Access (Diamond) Bank', 'Access (Diamond)', '063', NULL, NULL),
(4, 'Ecobank Nigeria', 'ECO', '050', NULL, NULL),
(5, 'Fidelity Bank', 'Fidelity', '070', NULL, NULL),
(6, 'First Bank of Nigeria', 'FBN', '011', NULL, NULL),
(7, 'First City Monument Bank', 'FCMB', '214', NULL, NULL),
(8, 'Guaranty Trust Bank', 'GTB', '058', NULL, NULL),
(9, 'Heritage Bank', 'Heritage', '030', NULL, NULL),
(10, 'Keystone Bank', 'Keystone', '082', NULL, NULL),
(11, 'Polaris Bank', 'Polaris', '076', NULL, NULL),
(12, 'Stanbic IBTC Bank', 'Stanbic', '221', NULL, NULL),
(13, 'Standard Chartered Bank', 'Standard CB', '068', NULL, NULL),
(14, 'Sterling Bank', 'Sterling', '232', NULL, NULL),
(15, 'Suntrust Bank', 'Suntrust', '000', NULL, NULL),
(16, 'Union Bank of Nigeria', 'Union', '032', NULL, NULL),
(17, 'United Bank For Africa', 'UBA', '033', NULL, NULL),
(18, 'Unity Bank', 'Unity', '215', NULL, NULL),
(19, 'Wema Bank', 'Wema', '035', NULL, NULL),
(20, 'Zenith Bank', 'Zenith', '057', NULL, NULL),
(21, 'Enterprise Bank', 'Enterprise', '084', NULL, NULL),
(22, 'MainStreet Bank', 'MainStreet', '014', NULL, NULL),
(23, 'ALAT by WEMA', 'ALAT', '035A', NULL, NULL),
(24, 'ASO Savings and Loans', 'ASO Savings', '401', NULL, NULL),
(25, 'CEMCS Microfinance Bank', 'CEMCS', '50823', NULL, NULL),
(26, 'Ekondo Microfinance Bank', 'Ekondo', '562', NULL, NULL),
(27, 'Globus Bank', 'Globus', '00103', NULL, NULL),
(28, 'Hasal Microfinance Bank', 'Hasal', '50383', NULL, NULL),
(29, 'Jaiz Bank', 'Jaiz', '301', NULL, NULL),
(30, 'Kuda Bank', 'Kuda', '50211', NULL, NULL),
(31, 'Parallex Bank', 'Parallex', '526', NULL, NULL),
(32, 'Providus Bank', 'Providus', '101', NULL, NULL),
(33, 'Rubies MFB', 'Rubies', '125', NULL, NULL),
(34, 'Sparkle Microfinance Bank', 'Sparkle', '51310', NULL, NULL),
(35, 'TAJ Bank', 'TAJ', '302', NULL, NULL),
(36, 'TCF MFB', 'TCF', '51211', NULL, NULL),
(37, 'Titan Bank', 'Titan', '102', NULL, NULL),
(38, 'VFD', 'VFD Microfinance Bank', '566', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banks`
--
ALTER TABLE `banks`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banks`
--
ALTER TABLE `banks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
