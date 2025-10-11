-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 08, 2025 at 09:47 AM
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
-- Database: `floor_locator`
--

-- --------------------------------------------------------

--
-- Table structure for table `analytics`
--

CREATE TABLE `analytics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_ip` varchar(255) DEFAULT NULL,
  `country_code` varchar(3) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `operating_system` varchar(255) DEFAULT NULL,
  `browser` varchar(255) DEFAULT NULL,
  `date` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `app_ads`
--

CREATE TABLE `app_ads` (
  `id` int(10) UNSIGNED NOT NULL,
  `ads_name` varchar(255) DEFAULT NULL,
  `ads_info` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `app_ads`
--

INSERT INTO `app_ads` (`id`, `ads_name`, `ads_info`, `status`) VALUES
(1, 'Admob', '{\"publisher_id\":\"\",\"banner_on_off\":\"0\",\"banner_id\":\"\",\"interstitial_on_off\":\"0\",\"interstitial_id\":\"\",\"interstitial_clicks\":\"5\",\"native_on_off\":\"0\",\"native_id\":\"\",\"native_position\":\"7\"}', 0),
(2, 'StartApp', '{\"publisher_id\":\"208651629\",\"banner_on_off\":\"0\",\"banner_id\":\"\",\"interstitial_on_off\":\"0\",\"interstitial_id\":\"\",\"interstitial_clicks\":\"5\",\"native_on_off\":\"0\",\"native_id\":\"\",\"native_position\":\"7\"}', 0),
(3, 'Facebook', '{\"publisher_id\":\"\",\"banner_on_off\":\"0\",\"banner_id\":\"\",\"interstitial_on_off\":\"0\",\"interstitial_id\":\"\",\"interstitial_clicks\":\"5\",\"native_on_off\":\"0\",\"native_id\":\"\",\"native_position\":\"7\"}', 0),
(4, 'AppLovins MAX', '{\"publisher_id\":\"\",\"banner_on_off\":\"0\",\"banner_id\":\"\",\"interstitial_on_off\":\"0\",\"interstitial_id\":\"\",\"interstitial_clicks\":\"5\",\"native_on_off\":\"0\",\"native_id\":\"\",\"native_position\":\"7\"}', 0),
(5, 'Wortise', '{\"publisher_id\":\"a4e76baa-c4ce-4672-ba85-f2f7190bd19b\",\"banner_on_off\":\"1\",\"banner_id\":\"a2562302-14ce-476b-94d4-0c6431f1f927\",\"interstitial_on_off\":\"1\",\"interstitial_id\":\"ed6fc25c-9855-485e-9513-fed0d3acc528\",\"interstitial_clicks\":\"5\",\"native_on_off\":\"1\",\"native_id\":\"cf65ed35-4765-4955-96fc-a33cf43d5340\",\"native_position\":\"7\"}', 1),
(6, 'Unity Ads', '{\"publisher_id\":\"\",\"banner_on_off\":\"0\",\"banner_id\":\"\",\"interstitial_on_off\":\"0\",\"interstitial_id\":\"\",\"interstitial_clicks\":\"5\"}', 0);

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `redirect_url` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `location_id` varchar(255) NOT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `user_id`, `name`, `slug`, `image_path`, `redirect_url`, `description`, `cost`, `status`, `starts_at`, `ends_at`, `location_id`, `lat`, `lng`, `created_at`, `updated_at`) VALUES
(1, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/chennai1.jpg', 'https://floorlocator.com/properties', '{\"small_title\":\"\\u20b9 2,000 \\/ month\",\"main_content\":\"Premium Living\",\"bottom_content\":\"2 BD | 2.5 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2025-09-01 13:55:00', '2', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-27 05:19:02'),
(2, 1, 'The Elite Life', 'the-elite-life', 'site_assets/images/banners/chennai2.jpg', 'https://floorlocator.com/properties', '{\"small_title\":\"\\u20b9 5,500,000\",\"main_content\":\"The Elite Life\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2025-09-01 13:55:00', '2', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-27 05:20:37'),
(3, 1, 'Luxury High-Rise Apartment', 'luxury-high-rise-apartment', 'site_assets/images/banners/chennai3.jpg', 'https://floorlocator.com/properties', '{\"small_title\":\"\\u20b9 5,500,000\",\"main_content\":\"Step Into Luxury\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2025-09-01 13:55:00', '2', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-27 05:15:53'),
(4, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/madurai1.jpg', 'https://floorlocator.com/properties/adarsh-dream/35', '{\"small_title\":\"₹ 2,000 / month\",\"main_content\":\"Condo In Madurai\",\"bottom_content\":\"2 BD | 2.5 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2025-09-01 13:55:00', '3', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:40:48'),
(5, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/madurai2.jpg', 'https://floorlocator.com/properties/adarsh-dream/36', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Apartment on Madurai\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2025-09-01 13:55:00', '3', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:40:36'),
(6, 1, 'Luxury High-Rise Apartment', 'luxury-high-rise-apartment', 'site_assets/images/banners/madurai3.jpg', 'https://floorlocator.com/properties/adarsh-dream/36', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Commercial in Madurai\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2025-09-01 13:55:00', '3', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:40:26'),
(7, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/trichy1.jpg', 'https://floorlocator.com/properties/adarsh-dream/35', '{\"small_title\":\"₹ 2,000 / month\",\"main_content\":\"Condo In Trichy\",\"bottom_content\":\"2 BD | 2.5 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2025-09-01 13:55:00', '4', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:40:15'),
(8, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/trichy2.jpg', 'https://floorlocator.com/properties/adarsh-dream/36', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Villa on Trichy\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2025-09-01 13:55:00', '4', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:40:04'),
(9, 1, 'Luxury High-Rise Apartment', 'luxury-high-rise-apartment', 'site_assets/images/banners/trichy3.jpg', 'https://floorlocator.com/properties/adarsh-dream/36', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Commercial in Trichy\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2025-09-01 13:55:00', '4', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:39:47'),
(10, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/coimbatore1.jpg', 'https://floorlocator.com/properties/adarsh-dream/35', '{\"small_title\":\"₹ 2,000 / month\",\"main_content\":\"Condo In Coimbatore\",\"bottom_content\":\"2 BD | 2.5 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2025-09-01 13:55:00', '5', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:39:39'),
(11, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/coimbatore2.jpg', 'https://floorlocator.com/properties/adarsh-dream/36', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Villa on Coimbatore\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2025-09-01 13:55:00', '5', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:39:28'),
(12, 1, 'Luxury High-Rise Apartment', 'luxury-high-rise-apartment', 'site_assets/images/banners/coimbatore3.jpg', 'https://floorlocator.com/properties/adarsh-dream/36', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Commercial in Coimbatore\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2025-09-01 13:55:00', '5', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:39:15'),
(13, 2, 'Site Banner', 'site-banner', 'site_assets/images/banners/1759908498.png', 'https://realestate.dextragroups.com/', '{\"small_title\":null,\"main_content\":null,\"bottom_content\":null}', 0.00, 1, '2025-10-08 11:57:00', '2025-12-31 11:57:00', '2', NULL, NULL, '2025-10-08 06:28:20', '2025-10-08 07:28:18');

-- --------------------------------------------------------

--
-- Table structure for table `business_types`
--

CREATE TABLE `business_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `business_types`
--

INSERT INTO `business_types` (`id`, `name`, `slug`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Individual', 'individual', 1, NULL, '2025-09-16 07:31:31'),
(2, 'Promoter', 'promoter', 1, NULL, '2025-09-16 07:31:31'),
(3, 'Sponsor', 'sponsor', 1, NULL, '2025-09-16 07:31:31');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('map_data_1ff8c9221b1c4b6f0866a26e7b051b92', 'a:0:{}', 1758962816),
('map_data_21e6208603e635fe2d6295786db9e457', 'a:0:{}', 1758962811),
('map_data_24ff764cc97d74eb60ceeaf5f81ddbe9', 'a:0:{}', 1758962813),
('map_data_34aaa5a190862148a5c134f1d2813eba', 'a:0:{}', 1758962807),
('map_data_40cd750bba9870f18aada2478b24840a', 'a:12:{i:0;a:19:{s:2:\"id\";i:66;s:5:\"title\";s:23:\"2BHK -3BHK  APPARTMENTS\";s:4:\"slug\";s:21:\"2bhk-3bhk-appartments\";s:3:\"lat\";d:12.9040829999999999699866748414933681488037109375;s:3:\"lng\";d:80.0998110000000025365807232446968555450439453125;s:5:\"price\";i:8000000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:43:\"https://floorlocator.com/upload/YAMUNAM.jpg\";s:3:\"url\";s:60:\"https://floorlocator.com/properties/2bhk-3bhk-appartments/66\";s:8:\"bedrooms\";s:3:\"2,3\";s:9:\"bathrooms\";s:1:\"2\";s:4:\"area\";s:26:\"791,1074,1042,821 sq feets\";s:10:\"furnishing\";s:9:\"Furnished\";s:8:\"verified\";s:3:\"YES\";s:7:\"address\";s:73:\"PLOT. NO : 2 ,TK  CHINDAMBARANAR STREET , PEERKANKARANAI,CHENNAI - 600063\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:14;s:4:\"name\";s:25:\"GANTHIMATHI CONSTRUCTIONS\";s:5:\"phone\";s:10:\"9344853263\";s:5:\"email\";N;s:5:\"image\";N;}s:8:\"distance\";N;}i:1;a:19:{s:2:\"id\";i:65;s:5:\"title\";s:17:\"SAI KRISHNA ELITE\";s:4:\"slug\";s:17:\"sai-krishna-elite\";s:3:\"lat\";d:12.9225480000000008118377081700600683689117431640625;s:3:\"lng\";d:80.14510300000000597719918005168437957763671875;s:5:\"price\";i:7200000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:74:\"https://floorlocator.com/upload/WhatsApp Image 2025-09-28 at 15.10.38.jpeg\";s:3:\"url\";s:56:\"https://floorlocator.com/properties/sai-krishna-elite/65\";s:8:\"bedrooms\";s:1:\"2\";s:9:\"bathrooms\";s:1:\"2\";s:4:\"area\";N;s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:61:\"PLOT NO 96, CLASSIC RETREAT, SHOLINGANALLUR, CHENNAI - 600119\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:11;s:4:\"name\";s:14:\"SKI PROPERTIES\";s:5:\"phone\";s:10:\"9344853263\";s:5:\"email\";s:21:\"9344853263@phone.auth\";s:5:\"image\";N;}s:8:\"distance\";N;}i:2;a:19:{s:2:\"id\";i:64;s:5:\"title\";s:18:\"3BHK VASIYAM ZIGMA\";s:4:\"slug\";s:18:\"3bhk-vasiyam-zigma\";s:3:\"lat\";d:12.8888090000000001822400008677504956722259521484375;s:3:\"lng\";d:80.188546999999999798092176206409931182861328125;s:5:\"price\";i:7355525;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:64:\"https://floorlocator.com/upload/Screenshot 2025-09-27 184343.png\";s:3:\"url\";s:57:\"https://floorlocator.com/properties/3bhk-vasiyam-zigma/64\";s:8:\"bedrooms\";s:1:\"3\";s:9:\"bathrooms\";s:1:\"2\";s:4:\"area\";s:4:\"1110\";s:10:\"furnishing\";s:9:\"Furnished\";s:8:\"verified\";s:3:\"YES\";s:7:\"address\";s:40:\"Plot no 29, Venus Colony,  Sithalapakkam\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:17;s:4:\"name\";s:14:\"VASIYAM  HOMES\";s:5:\"phone\";s:10:\"7352473876\";s:5:\"email\";s:22:\"sales@vasiyamhomes.com\";s:5:\"image\";N;}s:8:\"distance\";N;}i:3;a:19:{s:2:\"id\";i:63;s:5:\"title\";s:12:\"RAJA ORCHIDS\";s:4:\"slug\";s:12:\"raja-orchids\";s:3:\"lat\";d:12.949203000000000685076884110458195209503173828125;s:3:\"lng\";d:80.1389120000000048094079829752445220947265625;s:5:\"price\";i:800000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:73:\"https://floorlocator.com/upload/b0e69287-0e13-494b-b000-eb76a534cdc0.jfif\";s:3:\"url\";s:51:\"https://floorlocator.com/properties/raja-orchids/63\";s:8:\"bedrooms\";s:1:\"3\";s:9:\"bathrooms\";s:1:\"2\";s:4:\"area\";s:4:\"1350\";s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:3:\"YES\";s:7:\"address\";s:66:\"No. 40, 4th Main Road, Srinivasa Nagar, Chromepet, Chennai- 600044\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:18;s:4:\"name\";s:14:\"Rajaa Builders\";s:5:\"phone\";s:10:\"9841050457\";s:5:\"email\";N;s:5:\"image\";N;}s:8:\"distance\";N;}i:4;a:19:{s:2:\"id\";i:62;s:5:\"title\";s:18:\"2BHK VASIYAM ZIGMA\";s:4:\"slug\";s:18:\"2bhk-vasiyam-zigma\";s:3:\"lat\";d:12.888965999999999922920324024744331836700439453125;s:3:\"lng\";d:80.1879940000000033251126296818256378173828125;s:5:\"price\";i:6442785;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:64:\"https://floorlocator.com/upload/Screenshot 2025-09-27 184343.png\";s:3:\"url\";s:57:\"https://floorlocator.com/properties/2bhk-vasiyam-zigma/62\";s:8:\"bedrooms\";s:1:\"2\";s:9:\"bathrooms\";s:1:\"2\";s:4:\"area\";s:11:\"965 sq feet\";s:10:\"furnishing\";s:9:\"Furnished\";s:8:\"verified\";s:3:\"YES\";s:7:\"address\";s:38:\"Plot no 29, Venus Colony,  Sithalapakk\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:17;s:4:\"name\";s:14:\"VASIYAM  HOMES\";s:5:\"phone\";s:10:\"7352473876\";s:5:\"email\";s:22:\"sales@vasiyamhomes.com\";s:5:\"image\";N;}s:8:\"distance\";N;}i:5;a:19:{s:2:\"id\";i:61;s:5:\"title\";s:13:\"VASIYAM PRIDE\";s:4:\"slug\";s:13:\"vasiyam-pride\";s:3:\"lat\";d:12.9230889999999991601953297504223883152008056640625;s:3:\"lng\";d:80.1879119999999971923898556269705295562744140625;s:5:\"price\";i:13200000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:64:\"https://floorlocator.com/upload/Screenshot 2025-09-27 175146.png\";s:3:\"url\";s:52:\"https://floorlocator.com/properties/vasiyam-pride/61\";s:8:\"bedrooms\";s:1:\"3\";s:9:\"bathrooms\";s:2:\"23\";s:4:\"area\";s:12:\"1325 sq feet\";s:10:\"furnishing\";s:9:\"Furnished\";s:8:\"verified\";s:3:\"YES\";s:7:\"address\";s:55:\"Plot no 12, Krishnaveni Nagar, Medavakkam, Chennai-100.\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:17;s:4:\"name\";s:14:\"VASIYAM  HOMES\";s:5:\"phone\";s:10:\"7352473876\";s:5:\"email\";s:22:\"sales@vasiyamhomes.com\";s:5:\"image\";N;}s:8:\"distance\";N;}i:6;a:19:{s:2:\"id\";i:60;s:5:\"title\";s:16:\"BGR KINGS GARDEN\";s:4:\"slug\";s:16:\"bgr-kings-garden\";s:3:\"lat\";d:13.0895109999999998962039171601645648479461669921875;s:3:\"lng\";d:80.2537530000000032259777071885764598846435546875;s:5:\"price\";i:5000000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:55:\"https://floorlocator.com/upload/IMG-20250927-WA0007.jpg\";s:3:\"url\";s:55:\"https://floorlocator.com/properties/bgr-kings-garden/60\";s:8:\"bedrooms\";N;s:9:\"bathrooms\";N;s:4:\"area\";N;s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:66:\"1st Cross St, V.G.P Dr. Vimala Nagar, Medavakkam, Chennai - 600100\";s:4:\"type\";s:4:\"Land\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:15;s:4:\"name\";s:11:\"BGR GARDENS\";s:5:\"phone\";s:10:\"7695839512\";s:5:\"email\";N;s:5:\"image\";N;}s:8:\"distance\";N;}i:7;a:19:{s:2:\"id\";i:59;s:5:\"title\";s:17:\"SATHYAM APARTMENT\";s:4:\"slug\";s:17:\"sathyam-apartment\";s:3:\"lat\";d:13.0592869999999994234940459136851131916046142578125;s:3:\"lng\";d:80.2072940000000045301931095309555530548095703125;s:5:\"price\";i:8000000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:69:\"https://floorlocator.com/upload/Screenshot 2025-09-27 at 14.20.53.png\";s:3:\"url\";s:56:\"https://floorlocator.com/properties/sathyam-apartment/59\";s:8:\"bedrooms\";s:14:\"3 & 2 BED ROOM\";s:9:\"bathrooms\";s:7:\"UP TO 2\";s:4:\"area\";s:4:\"1023\";s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:63:\"PLOT NO: 8A, VISHNU NAGAR, NEW PERUNGALATHUR, CHENNAI - 600 063\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:14;s:4:\"name\";s:25:\"GANTHIMATHI CONSTRUCTIONS\";s:5:\"phone\";s:10:\"9344853263\";s:5:\"email\";N;s:5:\"image\";N;}s:8:\"distance\";N;}i:8;a:19:{s:2:\"id\";i:58;s:5:\"title\";s:31:\"VAIBHAVAM APARTMENTS –BLOCK 1\";s:4:\"slug\";s:28:\"vaibhavam-apartments-block-1\";s:3:\"lat\";d:13.047371999999999303554432117380201816558837890625;s:3:\"lng\";d:80.2482380000000006248228601180016994476318359375;s:5:\"price\";i:8000000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:44:\"https://floorlocator.com/upload/Capture1.PNG\";s:3:\"url\";s:67:\"https://floorlocator.com/properties/vaibhavam-apartments-block-1/58\";s:8:\"bedrooms\";N;s:9:\"bathrooms\";N;s:4:\"area\";N;s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:67:\"Plot No. 1, Manikandan Street, Peerkankaranai, Chennai – 600 063.\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:14;s:4:\"name\";s:25:\"GANTHIMATHI CONSTRUCTIONS\";s:5:\"phone\";s:10:\"9344853263\";s:5:\"email\";N;s:5:\"image\";N;}s:8:\"distance\";N;}i:9;a:19:{s:2:\"id\";i:57;s:5:\"title\";s:22:\"KARTHIKEYAM APARTMENTS\";s:4:\"slug\";s:22:\"karthikeyam-apartments\";s:3:\"lat\";d:13.061251999999999640067471773363649845123291015625;s:3:\"lng\";d:80.262146999999998797648004256188869476318359375;s:5:\"price\";i:8000000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:44:\"https://floorlocator.com/upload/Capture1.PNG\";s:3:\"url\";s:61:\"https://floorlocator.com/properties/karthikeyam-apartments/57\";s:8:\"bedrooms\";N;s:9:\"bathrooms\";N;s:4:\"area\";N;s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:78:\"Plot No: 6A, Bharathi Avenue Extension, New Perungalathur, Chennai – 600 063\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:14;s:4:\"name\";s:25:\"GANTHIMATHI CONSTRUCTIONS\";s:5:\"phone\";s:10:\"9344853263\";s:5:\"email\";N;s:5:\"image\";N;}s:8:\"distance\";N;}i:10;a:19:{s:2:\"id\";i:55;s:5:\"title\";s:24:\"SAPTHAGIRIYAM APARTMENTS\";s:4:\"slug\";s:24:\"sapthagiriyam-apartments\";s:3:\"lat\";d:12.9260169999999998680095814052037894725799560546875;s:3:\"lng\";d:80.1136089999999967403709888458251953125;s:5:\"price\";i:8000000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:69:\"https://floorlocator.com/upload/Screenshot 2025-09-27 at 13.00.31.png\";s:3:\"url\";s:63:\"https://floorlocator.com/properties/sapthagiriyam-apartments/55\";s:8:\"bedrooms\";s:13:\"2 & 3 BEDROOM\";s:9:\"bathrooms\";s:6:\"UPTO 2\";s:4:\"area\";N;s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:3:\"YES\";s:7:\"address\";s:66:\"PLOT NO: C, MUTHUVELAR STREET, NEW PERUNGALATHUR, CHENNAI - 600063\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:14;s:4:\"name\";s:25:\"GANTHIMATHI CONSTRUCTIONS\";s:5:\"phone\";s:10:\"9344853263\";s:5:\"email\";N;s:5:\"image\";N;}s:8:\"distance\";N;}i:11;a:19:{s:2:\"id\";i:54;s:5:\"title\";s:14:\"SKI PROPERTIES\";s:4:\"slug\";s:14:\"ski-properties\";s:3:\"lat\";d:12.9653580000000001604121280252002179622650146484375;s:3:\"lng\";d:80.1449309999999996989572537131607532501220703125;s:5:\"price\";i:9500000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:56:\"https://floorlocator.com/upload/types/Property Image.png\";s:3:\"url\";s:53:\"https://floorlocator.com/properties/ski-properties/54\";s:8:\"bedrooms\";s:17:\"1 Bed, 2Bed, 3Bed\";s:9:\"bathrooms\";s:7:\"up to 3\";s:4:\"area\";s:36:\"Starting from 546 & up to 1371 sq.ft\";s:10:\"furnishing\";s:14:\"Semi-Furnished\";s:8:\"verified\";s:3:\"YES\";s:7:\"address\";s:78:\"Plot no 8, D.no: 39B, Maariamman koil street, Issa pallavaram, Chennai 600043.\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:11;s:4:\"name\";s:14:\"SKI PROPERTIES\";s:5:\"phone\";s:10:\"9344853263\";s:5:\"email\";s:21:\"9344853263@phone.auth\";s:5:\"image\";N;}s:8:\"distance\";N;}}', 1759732044),
('map_data_86585285b4c6a9b3cc49ec94db3f7f99', 'a:3:{i:0;a:19:{s:2:\"id\";i:55;s:5:\"title\";s:24:\"SAPTHAGIRIYAM APARTMENTS\";s:4:\"slug\";s:24:\"sapthagiriyam-apartments\";s:3:\"lat\";d:12.9225259999999995130792740383185446262359619140625;s:3:\"lng\";d:80.144531000000000631189323030412197113037109375;s:5:\"price\";N;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:69:\"https://floorlocator.com/upload/Screenshot 2025-09-27 at 13.00.31.png\";s:3:\"url\";s:63:\"https://floorlocator.com/properties/sapthagiriyam-apartments/55\";s:8:\"bedrooms\";s:4:\"2, 3\";s:9:\"bathrooms\";s:6:\"UPTO 2\";s:4:\"area\";N;s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:3:\"YES\";s:7:\"address\";s:66:\"PLOT NO: C, MUTHUVELAR STREET, NEW PERUNGALATHUR, CHENNAI - 600063\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:14;s:4:\"name\";s:25:\"GANTHIMATHI CONSTRUCTIONS\";s:5:\"phone\";s:10:\"9344853263\";s:5:\"email\";N;s:5:\"image\";N;}s:8:\"distance\";N;}i:1;a:19:{s:2:\"id\";i:36;s:5:\"title\";s:13:\"Plot For Sale\";s:4:\"slug\";s:13:\"plot-for-sale\";s:3:\"lat\";d:22.2780699999999995952748577110469341278076171875;s:3:\"lng\";d:70.76596000000000685759005136787891387939453125;s:5:\"price\";i:880000;s:7:\"purpose\";s:4:\"Rent\";s:5:\"image\";s:44:\"https://floorlocator.com/upload/download.jpg\";s:3:\"url\";s:52:\"https://floorlocator.com/properties/plot-for-sale/36\";s:8:\"bedrooms\";s:1:\"1\";s:9:\"bathrooms\";s:1:\"1\";s:4:\"area\";s:10:\"1500 Sq-ft\";s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:22:\"Nana Mava Road, Rajkot\";s:4:\"type\";s:10:\"Industrial\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:19:\"Dextra Technologies\";s:5:\"phone\";s:10:\"9227777522\";s:5:\"email\";s:15:\"admin@admin.com\";s:5:\"image\";N;}s:8:\"distance\";N;}i:2;a:19:{s:2:\"id\";i:11;s:5:\"title\";s:11:\"Utsav Villa\";s:4:\"slug\";s:11:\"utsav-villa\";s:3:\"lat\";d:13.260664999999999480451151612214744091033935546875;s:3:\"lng\";d:79.9700590000000062218532548286020755767822265625;s:5:\"price\";i:500000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:48:\"https://floorlocator.com/upload/download (2).jpg\";s:3:\"url\";s:50:\"https://floorlocator.com/properties/utsav-villa/11\";s:8:\"bedrooms\";s:1:\"2\";s:9:\"bathrooms\";s:1:\"3\";s:4:\"area\";s:10:\"1200 Sq-ft\";s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:19:\"Ghanteshwer, Rajkot\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:19:\"Dextra Technologies\";s:5:\"phone\";s:10:\"9227777522\";s:5:\"email\";s:15:\"admin@admin.com\";s:5:\"image\";N;}s:8:\"distance\";N;}}', 1758962833),
('map_data_8697d318ef99859febedbe07ff43c1f8', 'a:0:{}', 1759130098),
('map_data_a64d05a930bb3395ca68687fbf23d152', 'a:11:{i:0;a:19:{s:2:\"id\";i:55;s:5:\"title\";s:24:\"SAPTHAGIRIYAM APARTMENTS\";s:4:\"slug\";s:24:\"sapthagiriyam-apartments\";s:3:\"lat\";d:12.9225259999999995130792740383185446262359619140625;s:3:\"lng\";d:80.144531000000000631189323030412197113037109375;s:5:\"price\";N;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:69:\"https://floorlocator.com/upload/Screenshot 2025-09-27 at 13.00.31.png\";s:3:\"url\";s:63:\"https://floorlocator.com/properties/sapthagiriyam-apartments/55\";s:8:\"bedrooms\";s:4:\"2, 3\";s:9:\"bathrooms\";s:6:\"UPTO 2\";s:4:\"area\";N;s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:3:\"YES\";s:7:\"address\";s:66:\"PLOT NO: C, MUTHUVELAR STREET, NEW PERUNGALATHUR, CHENNAI - 600063\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:14;s:4:\"name\";s:25:\"GANTHIMATHI CONSTRUCTIONS\";s:5:\"phone\";s:10:\"9344853263\";s:5:\"email\";N;s:5:\"image\";N;}s:8:\"distance\";N;}i:1;a:19:{s:2:\"id\";i:54;s:5:\"title\";s:14:\"SKI PROPERTIES\";s:4:\"slug\";s:14:\"ski-properties\";s:3:\"lat\";d:12.9653580000000001604121280252002179622650146484375;s:3:\"lng\";d:80.1449309999999996989572537131607532501220703125;s:5:\"price\";i:9500000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:56:\"https://floorlocator.com/upload/types/Property Image.png\";s:3:\"url\";s:53:\"https://floorlocator.com/properties/ski-properties/54\";s:8:\"bedrooms\";s:17:\"1 Bed, 2Bed, 3Bed\";s:9:\"bathrooms\";s:7:\"up to 3\";s:4:\"area\";s:36:\"Starting from 546 & up to 1371 sq.ft\";s:10:\"furnishing\";s:14:\"Semi-Furnished\";s:8:\"verified\";s:3:\"YES\";s:7:\"address\";s:78:\"Plot no 8, D.no: 39B, Maariamman koil street, Issa pallavaram, Chennai 600043.\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:11;s:4:\"name\";s:14:\"SKI PROPERTIES\";s:5:\"phone\";s:10:\"9344853263\";s:5:\"email\";s:21:\"9344853263@phone.auth\";s:5:\"image\";N;}s:8:\"distance\";N;}i:2;a:19:{s:2:\"id\";i:40;s:5:\"title\";s:20:\"Office  in Mill Pura\";s:4:\"slug\";s:19:\"office-in-mill-pura\";s:3:\"lat\";d:22.2780699999999995952748577110469341278076171875;s:3:\"lng\";d:70.76596000000000685759005136787891387939453125;s:5:\"price\";i:300000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:48:\"https://floorlocator.com/upload/download (2).jpg\";s:3:\"url\";s:58:\"https://floorlocator.com/properties/office-in-mill-pura/40\";s:8:\"bedrooms\";s:1:\"1\";s:9:\"bathrooms\";s:1:\"1\";s:4:\"area\";s:9:\"950 Sq-ft\";s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:17:\"Mill Pura, Rajkot\";s:4:\"type\";s:6:\"Office\";s:8:\"location\";s:6:\"Trichy\";s:5:\"agent\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:19:\"Dextra Technologies\";s:5:\"phone\";s:10:\"9227777522\";s:5:\"email\";s:15:\"admin@admin.com\";s:5:\"image\";N;}s:8:\"distance\";N;}i:3;a:19:{s:2:\"id\";i:39;s:5:\"title\";s:12:\"Office Space\";s:4:\"slug\";s:12:\"office-space\";s:3:\"lat\";d:22.2780699999999995952748577110469341278076171875;s:3:\"lng\";d:70.76596000000000685759005136787891387939453125;s:5:\"price\";i:4000000;s:7:\"purpose\";s:4:\"Rent\";s:5:\"image\";s:46:\"https://floorlocator.com/upload/images (7).jpg\";s:3:\"url\";s:51:\"https://floorlocator.com/properties/office-space/39\";s:8:\"bedrooms\";s:1:\"2\";s:9:\"bathrooms\";s:1:\"1\";s:4:\"area\";s:9:\"950 Sq-ft\";s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:18:\"Raiya Road, Rajkot\";s:4:\"type\";s:6:\"Office\";s:8:\"location\";s:10:\"Coimbatore\";s:5:\"agent\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:19:\"Dextra Technologies\";s:5:\"phone\";s:10:\"9227777522\";s:5:\"email\";s:15:\"admin@admin.com\";s:5:\"image\";N;}s:8:\"distance\";N;}i:4;a:19:{s:2:\"id\";i:37;s:5:\"title\";s:15:\"Industries Plot\";s:4:\"slug\";s:15:\"industries-plot\";s:3:\"lat\";d:22.2780699999999995952748577110469341278076171875;s:3:\"lng\";d:70.76596000000000685759005136787891387939453125;s:5:\"price\";i:500000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:46:\"https://floorlocator.com/upload/images (6).jpg\";s:3:\"url\";s:54:\"https://floorlocator.com/properties/industries-plot/37\";s:8:\"bedrooms\";s:1:\"1\";s:9:\"bathrooms\";s:1:\"1\";s:4:\"area\";s:9:\"1200 Sqft\";s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:20:\"Kalawad Road, Rajkot\";s:4:\"type\";s:10:\"Industrial\";s:8:\"location\";s:7:\"Madurai\";s:5:\"agent\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:19:\"Dextra Technologies\";s:5:\"phone\";s:10:\"9227777522\";s:5:\"email\";s:15:\"admin@admin.com\";s:5:\"image\";N;}s:8:\"distance\";N;}i:5;a:19:{s:2:\"id\";i:36;s:5:\"title\";s:13:\"Plot For Sale\";s:4:\"slug\";s:13:\"plot-for-sale\";s:3:\"lat\";d:22.2780699999999995952748577110469341278076171875;s:3:\"lng\";d:70.76596000000000685759005136787891387939453125;s:5:\"price\";i:880000;s:7:\"purpose\";s:4:\"Rent\";s:5:\"image\";s:44:\"https://floorlocator.com/upload/download.jpg\";s:3:\"url\";s:52:\"https://floorlocator.com/properties/plot-for-sale/36\";s:8:\"bedrooms\";s:1:\"1\";s:9:\"bathrooms\";s:1:\"1\";s:4:\"area\";s:10:\"1500 Sq-ft\";s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:22:\"Nana Mava Road, Rajkot\";s:4:\"type\";s:10:\"Industrial\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:19:\"Dextra Technologies\";s:5:\"phone\";s:10:\"9227777522\";s:5:\"email\";s:15:\"admin@admin.com\";s:5:\"image\";N;}s:8:\"distance\";N;}i:6;a:19:{s:2:\"id\";i:33;s:5:\"title\";s:14:\"Flat/Apartment\";s:4:\"slug\";s:13:\"flatapartment\";s:3:\"lat\";d:22.2780699999999995952748577110469341278076171875;s:3:\"lng\";d:70.76596000000000685759005136787891387939453125;s:5:\"price\";i:500000;s:7:\"purpose\";s:4:\"Rent\";s:5:\"image\";s:46:\"https://floorlocator.com/upload/images (7).jpg\";s:3:\"url\";s:52:\"https://floorlocator.com/properties/flatapartment/33\";s:8:\"bedrooms\";s:1:\"3\";s:9:\"bathrooms\";s:1:\"4\";s:4:\"area\";s:10:\"1200 Sq-ft\";s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:18:\"Raiya Road, Rajkot\";s:4:\"type\";s:10:\"Commercial\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:19:\"Dextra Technologies\";s:5:\"phone\";s:10:\"9227777522\";s:5:\"email\";s:15:\"admin@admin.com\";s:5:\"image\";N;}s:8:\"distance\";N;}i:7;a:19:{s:2:\"id\";i:16;s:5:\"title\";s:18:\"Nilkanth Apartment\";s:4:\"slug\";s:18:\"nilkanth-apartment\";s:3:\"lat\";d:13.31746700000000060981619753874838352203369140625;s:3:\"lng\";d:79.5737199999999944566297926940023899078369140625;s:5:\"price\";i:4000000;s:7:\"purpose\";s:4:\"Rent\";s:5:\"image\";s:48:\"https://floorlocator.com/upload/download (2).jpg\";s:3:\"url\";s:57:\"https://floorlocator.com/properties/nilkanth-apartment/16\";s:8:\"bedrooms\";s:1:\"2\";s:9:\"bathrooms\";s:1:\"3\";s:4:\"area\";s:10:\"1200 Sq-ft\";s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:26:\"150 Feet Ring Road, Rajkot\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Madurai\";s:5:\"agent\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:19:\"Dextra Technologies\";s:5:\"phone\";s:10:\"9227777522\";s:5:\"email\";s:15:\"admin@admin.com\";s:5:\"image\";N;}s:8:\"distance\";N;}i:8;a:19:{s:2:\"id\";i:13;s:5:\"title\";s:14:\"Alpha Mangalam\";s:4:\"slug\";s:14:\"alpha-mangalam\";s:3:\"lat\";d:13.190478999999999842884790268726646900177001953125;s:3:\"lng\";d:80.183323999999998932253220118582248687744140625;s:5:\"price\";i:600000;s:7:\"purpose\";s:4:\"Rent\";s:5:\"image\";s:44:\"https://floorlocator.com/upload/80752443.jpg\";s:3:\"url\";s:53:\"https://floorlocator.com/properties/alpha-mangalam/13\";s:8:\"bedrooms\";s:1:\"2\";s:9:\"bathrooms\";s:1:\"4\";s:4:\"area\";s:10:\"1200 Sq-ft\";s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:2:\"NO\";s:7:\"address\";s:22:\"Nana Mava Road, Rajkot\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:19:\"Dextra Technologies\";s:5:\"phone\";s:10:\"9227777522\";s:5:\"email\";s:15:\"admin@admin.com\";s:5:\"image\";N;}s:8:\"distance\";N;}i:9;a:19:{s:2:\"id\";i:9;s:5:\"title\";s:12:\"Panchtatva 3\";s:4:\"slug\";s:12:\"panchtatva-3\";s:3:\"lat\";d:13.21855599999999952842699713073670864105224609375;s:3:\"lng\";d:79.73655999999999721694621257483959197998046875;s:5:\"price\";i:7800000;s:7:\"purpose\";s:4:\"Rent\";s:5:\"image\";s:46:\"https://floorlocator.com/upload/images (8).jpg\";s:3:\"url\";s:50:\"https://floorlocator.com/properties/panchtatva-3/9\";s:8:\"bedrooms\";s:1:\"3\";s:9:\"bathrooms\";s:1:\"3\";s:4:\"area\";s:10:\"1200 Sq-ft\";s:10:\"furnishing\";s:11:\"Unfurnished\";s:8:\"verified\";s:3:\"YES\";s:7:\"address\";s:22:\"Nana Mava Road, Rajkot\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Madurai\";s:5:\"agent\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:19:\"Dextra Technologies\";s:5:\"phone\";s:10:\"9227777522\";s:5:\"email\";s:15:\"admin@admin.com\";s:5:\"image\";N;}s:8:\"distance\";N;}i:10;a:19:{s:2:\"id\";i:6;s:5:\"title\";s:21:\"201 Folsom St Apt 18B\";s:4:\"slug\";s:21:\"201-folsom-st-apt-18b\";s:3:\"lat\";d:13.1142549999999999954525264911353588104248046875;s:3:\"lng\";d:80.1148309999999952424332150258123874664306640625;s:5:\"price\";i:700000;s:7:\"purpose\";s:4:\"Rent\";s:5:\"image\";s:46:\"https://floorlocator.com/upload/images (9).jpg\";s:3:\"url\";s:59:\"https://floorlocator.com/properties/201-folsom-st-apt-18b/6\";s:8:\"bedrooms\";s:1:\"2\";s:9:\"bathrooms\";s:1:\"2\";s:4:\"area\";s:6:\"620 m2\";s:10:\"furnishing\";s:9:\"Furnished\";s:8:\"verified\";s:3:\"YES\";s:7:\"address\";s:46:\"201 Folsom St Apt 18B, San Francisco, CA 94105\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:19:\"Dextra Technologies\";s:5:\"phone\";s:10:\"9227777522\";s:5:\"email\";s:15:\"admin@admin.com\";s:5:\"image\";N;}s:8:\"distance\";N;}}', 1758962806),
('map_data_bdbd6fdc57a47f305bc5f37cab36b070', 'a:0:{}', 1758962811),
('map_data_d4c4eba5b7c5606403106ef0217e45b9', 'a:0:{}', 1759043597),
('map_data_db4d73ed6249e49bb35d336ffc09e183', 'a:1:{i:0;a:19:{s:2:\"id\";i:54;s:5:\"title\";s:14:\"SKI PROPERTIES\";s:4:\"slug\";s:14:\"ski-properties\";s:3:\"lat\";d:12.9653580000000001604121280252002179622650146484375;s:3:\"lng\";d:80.1449309999999996989572537131607532501220703125;s:5:\"price\";i:9500000;s:7:\"purpose\";s:4:\"Sale\";s:5:\"image\";s:56:\"https://floorlocator.com/upload/types/Property Image.png\";s:3:\"url\";s:53:\"https://floorlocator.com/properties/ski-properties/54\";s:8:\"bedrooms\";s:17:\"1 Bed, 2Bed, 3Bed\";s:9:\"bathrooms\";s:7:\"up to 3\";s:4:\"area\";s:36:\"Starting from 546 & up to 1371 sq.ft\";s:10:\"furnishing\";s:14:\"Semi-Furnished\";s:8:\"verified\";s:3:\"YES\";s:7:\"address\";s:78:\"Plot no 8, D.no: 39B, Maariamman koil street, Issa pallavaram, Chennai 600043.\";s:4:\"type\";s:9:\"Apartment\";s:8:\"location\";s:7:\"Chennai\";s:5:\"agent\";a:5:{s:2:\"id\";i:11;s:4:\"name\";s:14:\"SKI PROPERTIES\";s:5:\"phone\";s:10:\"9344853263\";s:5:\"email\";s:21:\"9344853263@phone.auth\";s:5:\"image\";N;}s:8:\"distance\";N;}}', 1758962807),
('otp_919176528589', 'i:3715;', 1758900608),
('otp_requests_9003129784', 'i:1;', 1758890636),
('otp_requests_9003129784_reset', 'O:25:\"Illuminate\\Support\\Carbon\":3:{s:4:\"date\";s:26:\"2025-09-26 18:13:56.460269\";s:13:\"timezone_type\";i:3;s:8:\"timezone\";s:12:\"Asia/Kolkata\";}', 1758890636),
('otp_requests_9043056024', 'i:1;', 1758890519),
('otp_requests_9043056024_reset', 'O:25:\"Illuminate\\Support\\Carbon\":3:{s:4:\"date\";s:26:\"2025-09-26 18:11:59.157678\";s:13:\"timezone_type\";i:3;s:8:\"timezone\";s:12:\"Asia/Kolkata\";}', 1758890519),
('otp_requests_9344853263', 'i:1;', 1759563265),
('otp_requests_9344853263_reset', 'O:25:\"Illuminate\\Support\\Carbon\":3:{s:4:\"date\";s:26:\"2025-10-04 13:04:25.050169\";s:13:\"timezone_type\";i:3;s:8:\"timezone\";s:12:\"Asia/Kolkata\";}', 1759563265),
('otp_requests_9884612008', 'i:1;', 1758900394),
('otp_requests_9884612008_reset', 'O:25:\"Illuminate\\Support\\Carbon\":3:{s:4:\"date\";s:26:\"2025-09-26 20:56:34.492874\";s:13:\"timezone_type\";i:3;s:8:\"timezone\";s:12:\"Asia/Kolkata\";}', 1758900394),
('otp_requests_9940556025', 'i:1;', 1758890067),
('otp_requests_9940556025_reset', 'O:25:\"Illuminate\\Support\\Carbon\":3:{s:4:\"date\";s:26:\"2025-09-26 18:04:27.445874\";s:13:\"timezone_type\";i:3;s:8:\"timezone\";s:12:\"Asia/Kolkata\";}', 1758890067),
('pending_lead_919176528589', 'a:9:{s:4:\"name\";s:5:\"Muthu\";s:5:\"phone\";s:12:\"919176528589\";s:5:\"email\";N;s:16:\"requested_action\";s:11:\"view_number\";s:11:\"property_id\";s:2:\"54\";s:8:\"owner_id\";N;s:2:\"ip\";s:14:\"60.243.100.137\";s:10:\"user_agent\";s:117:\"Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36\";s:10:\"created_at\";s:19:\"2025-09-26 20:50:08\";}', 1758900608);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `location_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`id`, `location_id`, `name`, `status`) VALUES
(1, 2, 'Velachery', 1),
(2, 2, 'Guindy', 1),
(3, 3, 'Vandhavasi', 1),
(4, 2, 'Pallavaram', 1),
(5, 2, 'Medavakkam', 1),
(6, 2, 'Pallikaranai', 1),
(7, 2, 'Madipakkam', 1),
(8, 2, 'OMR / Old Mahabalipuram Road', 1),
(9, 2, 'Kottivakkam', 1),
(10, 2, 'Palavakkam', 1),
(11, 2, 'Neelankarai', 1),
(12, 2, 'Sholinganallur', 1),
(13, 2, 'Porur', 1),
(14, 2, 'Pallavaram', 1),
(15, 2, 'Siruseri', 1),
(16, 2, 'Kilambakkam', 1),
(17, 2, 'Vandalur', 1),
(18, 2, 'Urapakkam', 1),
(19, 2, 'Perungalathur', 1),
(20, 2, 'Adyar', 1),
(21, 2, 'Besant Nagar', 1),
(22, 2, 'Thiruvanmiyur', 1),
(23, 2, 'Chrompet', 1),
(24, 2, 'Tambaram', 1),
(25, 2, 'Adambakkam', 1),
(26, 2, 'Sithalapakkam', 1),
(27, 2, 'Kolappakkam', 1),
(28, 2, 'Kovilambakkam', 1),
(29, 2, 'Peerkankaranai', 1),
(30, 2, 'Selaiyur', 1),
(31, 2, 'Nanganallur', 1),
(32, 2, 'Pozhichalur', 1),
(33, 2, 'Guduvancheri', 1),
(35, 2, 'Vengaivasal', 1);

-- --------------------------------------------------------

--
-- Table structure for table `custom_plan_requests`
--

CREATE TABLE `custom_plan_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `property_posts_requested` int(11) NOT NULL,
  `ads_posts_requested` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `payment_preference` enum('online','cash') NOT NULL DEFAULT 'online',
  `status` enum('pending','approved','rejected','awaiting_payment','paid','activated') NOT NULL DEFAULT 'pending',
  `approved_property_limit` int(11) DEFAULT NULL,
  `approved_ads_limit` int(11) DEFAULT NULL,
  `approved_price` decimal(10,2) DEFAULT NULL,
  `approved_validity_days` int(11) DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `generated_plan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_link` varchar(255) DEFAULT NULL,
  `payment_gateway` varchar(255) DEFAULT NULL,
  `payment_id` varchar(255) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `activated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `custom_plan_requests`
--

INSERT INTO `custom_plan_requests` (`id`, `user_id`, `property_posts_requested`, `ads_posts_requested`, `notes`, `payment_preference`, `status`, `approved_property_limit`, `approved_ads_limit`, `approved_price`, `approved_validity_days`, `admin_notes`, `approved_by`, `approved_at`, `generated_plan_id`, `payment_link`, `payment_gateway`, `payment_id`, `paid_at`, `activated_at`, `created_at`, `updated_at`) VALUES
(1, 3, 24, 53, 'Ipsum non magnam do', 'cash', 'activated', 12, 12, 10000.00, 10, 'xxxxxx', 2, '2025-09-12 05:06:54', 7, NULL, 'Cash', NULL, '2025-09-12 05:06:54', '2025-09-12 05:06:54', '2025-09-12 05:05:47', '2025-09-12 05:06:54'),
(2, 3, 12, 10, 'ccccccccccccc', 'online', 'activated', 12, 10, 10000.00, 2, 'xxxxxxxxxxxx', 2, '2025-09-16 10:17:53', 8, 'https://floorlocator.com/payment_method/8?cpr=2', 'Online', NULL, NULL, '2025-09-16 10:18:29', '2025-09-16 10:16:03', '2025-09-16 10:18:29'),
(3, 3, 12, 12, 'ccccccc', 'online', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-09-16 10:25:12', '2025-09-16 10:25:12'),
(4, 8, 2, 2, 'sadf', 'online', 'activated', 1, 1, 1000.00, 120, 'safjs;ldkf', 2, '2025-09-16 10:33:38', 9, 'https://floorlocator.com/payment_method/9?cpr=4', 'Online', NULL, NULL, '2025-09-16 10:33:43', '2025-09-16 10:33:04', '2025-09-16 10:33:43'),
(5, 8, 3, 12, 'skdjlfksjdf', 'online', 'activated', 4, NULL, 10000.00, 1000, 'sdjasldjflkasjd', 2, '2025-09-16 10:37:35', 10, 'https://floorlocator.com/payment_method/10?cpr=5', 'Online', NULL, NULL, '2025-09-16 10:37:39', '2025-09-16 10:37:05', '2025-09-16 10:37:39');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `favourite`
--

CREATE TABLE `favourite` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `post_type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favourite`
--

INSERT INTO `favourite` (`id`, `user_id`, `post_id`, `post_type`) VALUES
(1, 5, 41, 'Property'),
(3, 2, 36, 'Property'),
(4, 2, 39, 'Property'),
(5, 2, 19, 'Property'),
(7, 4, 42, 'Property');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `property_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip` varchar(255) DEFAULT NULL,
  `meta` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leads`
--

INSERT INTO `leads` (`id`, `name`, `phone`, `email`, `action`, `property_id`, `user_id`, `ip`, `meta`, `created_at`, `updated_at`) VALUES
(1, 'siva', '919344853263', '', 'download_brochure', 54, 2, '106.219.182.122', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 08:38:55', '2025-09-26 08:38:55'),
(2, 'prasanth', '919344853263', '', 'view_number', 54, 2, '106.219.182.122', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 08:39:29', '2025-09-26 08:39:29'),
(3, 'pn', '919344853263', '', 'download_brochure', 54, 2, '106.219.182.122', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 08:40:22', '2025-09-26 08:40:22'),
(4, 'floorlocator', '919344853263', '', 'view_owner', NULL, 2, '106.219.182.122', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 10:28:32', '2025-09-26 10:28:32'),
(5, 'Prasanth', '919344853263', '', 'view_number', 54, NULL, '106.219.182.122', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 10:33:58', '2025-09-26 10:33:58'),
(6, 'Siva Jothi B', '919344853263', '', 'view_owner', NULL, 2, '60.243.100.138', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 10:51:13', '2025-09-26 10:51:13'),
(7, 'Siva Jothi B', '919344853263', '', 'view_number', NULL, NULL, '60.243.100.138', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 12:31:54', '2025-09-26 12:31:54'),
(8, 'Siva Jothi B', '919344853263', '', 'view_number', 54, NULL, '60.243.100.138', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 12:32:35', '2025-09-26 12:32:35'),
(9, 'siva', '919344853263', '', 'view_number', NULL, NULL, '60.243.100.138', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 13:37:03', '2025-09-26 13:37:03'),
(10, 'siva', '919344853263', '', 'view_number', NULL, NULL, '60.243.100.138', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 14:41:50', '2025-09-26 14:41:50'),
(11, 'siva', '919344853263', '', 'view_number', NULL, NULL, '60.243.100.138', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 14:54:37', '2025-09-26 14:54:37'),
(12, 'Siva Jothi B', '919344853263', '', 'view_number', 54, NULL, '60.243.100.138', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 14:55:13', '2025-09-26 14:55:13'),
(13, 'Yogi', '919514725513', '', 'view_number', NULL, 11, '60.243.100.137', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 15:08:20', '2025-09-26 15:08:20'),
(14, 'Muthu', '919884612009', '', 'view_number', 54, NULL, '60.243.100.137', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-09-26 15:22:54', '2025-09-26 15:22:54'),
(15, 'Siva Jothi B', '919344853263', '', 'view_number', NULL, 11, '60.243.100.137', '\"{\\\"user_agent\\\":\\\"Mozilla\\\\\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\\\\\/537.36 (KHTML, like Gecko) Chrome\\\\\\/140.0.0.0 Safari\\\\\\/537.36\\\"}\"', '2025-10-04 08:01:45', '2025-10-04 08:01:45');

-- --------------------------------------------------------

--
-- Table structure for table `location`
--

CREATE TABLE `location` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `location`
--

INSERT INTO `location` (`id`, `name`, `status`) VALUES
(2, 'Chennai', 1),
(3, 'Madurai', 0),
(4, 'Trichy', 0),
(5, 'Coimbatore', 0);

-- --------------------------------------------------------

--
-- Table structure for table `meetings`
--

CREATE TABLE `meetings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `property_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `agent_id` int(10) UNSIGNED NOT NULL,
  `meeting_date` date NOT NULL,
  `meeting_time` time NOT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2024_04_10_070844_create_personal_access_tokens_table', 1),
(4, '2024_08_20_000000_create_sessions_table', 2),
(5, '2025_09_16_123930_add_slug_to_business_types_table', 3),
(6, '2025_09_16_124414_update_business_type_column_in_users_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(10) UNSIGNED NOT NULL,
  `page_title` varchar(500) NOT NULL,
  `page_slug` varchar(500) NOT NULL,
  `page_content` text NOT NULL,
  `page_about_image` varchar(255) DEFAULT NULL,
  `page_about_text2` text DEFAULT NULL,
  `page_about_image2` varchar(255) DEFAULT NULL,
  `page_order` int(11) DEFAULT NULL,
  `page_position` varchar(255) NOT NULL DEFAULT 'Bottom',
  `page_contact_address` varchar(500) DEFAULT NULL,
  `page_contact_phone` varchar(255) DEFAULT NULL,
  `page_contact_email` varchar(255) DEFAULT NULL,
  `page_contact_map` varchar(500) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `page_title`, `page_slug`, `page_content`, `page_about_image`, `page_about_text2`, `page_about_image2`, `page_order`, `page_position`, `page_contact_address`, `page_contact_phone`, `page_contact_email`, `page_contact_map`, `status`) VALUES
(1, 'About Us', 'about-us', '<div>\r\n<h2>Welcome to Floor Locator</h2>\r\n<div>Welcome to Floor Locator, where we turn houses into homes and dreams into reality. This Floor Locator Portal is designed to make property management and browsing a breeze, offering a robust set of features tailored to the needs of today&rsquo;s real estate market.</div>\r\n<br />\r\n<div>At Floor Locator, our unwavering commitment lies in crafting unparalleled real estate journeys. Our seasoned professionals, armed with extensive market knowledge, walk alongside you through every phase of your property endeavor. We prioritize understanding your unique aspirations, tailoring our expertise to match your vision.</div>\r\n<br />\r\n<div>Discover your dream home effortlessly. Explore diverse properties and expert guidance for a seamless buying experience.</div>\r\n</div>', 'upload/Swarna_Bhoomi_1.jpeg', '<h2>Discover What Sets Our Floor Locator Expertise Apart</h2>\r\n<div>\r\n<div>Welcome to Floor Locator, where we turn houses into homes and dreams into reality. This Floor Locator Portal is designed to make property management and browsing a breeze, offering a robust set of features tailored to the needs of today&rsquo;s real estate market.</div>\r\n<br />\r\n<div>At Floor Locator, our unwavering commitment lies in crafting unparalleled real estate journeys. Our seasoned professionals, armed with extensive market knowledge, walk alongside you through every phase of your property endeavor. We prioritize understanding your unique aspirations, tailoring our expertise to match your vision.</div>\r\n<br />\r\n<div>Discover your dream home effortlessly. Explore diverse properties and expert guidance for a seamless buying experience.</div>\r\n</div>', 'upload/Semi-detached house live image.jpg', 1, 'Bottom', NULL, NULL, NULL, NULL, 1),
(2, 'Contact Us', 'contact-us', '<h2>Welcome to Dextra Real Estate</h2> <p>Welcome to Dextra Real Estate, where we turn houses into homes and dreams into reality. This Dextra Real Estate Portal is designed to make property management and browsing a breeze, offering a robust set of features tailored to the needs of today&rsquo;s real estate market.</p> <p>At Dextra Real Estate, our unwavering commitment lies in crafting unparalleled real estate journeys. Our seasoned professionals, armed with extensive market knowledge, walk alongside you through every phase of your property endeavor. We prioritize understanding your unique aspirations, tailoring our expertise to match your vision.</p> <p>Discover your dream home effortlessly. Explore diverse properties and expert guidance for a seamless buying experience.</p>', 'upload/Swarna_Bhoomi_1.jpeg', '', 'upload/Semi-detached house live image.jpg', 2, 'Bottom', '36/62 13 th crosss street ,new colony chrompet -600044', '9884612009', 'reach@floorlocator.com', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d243.02305400687678!2d80.13671585324944!3d12.948232498949531!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a525ffd3dabfc39%3A0x471a4c2161ba8a78!2sGuha%20Enterprises!5e0!3m2!1sen!2sin!4v1758549115040!5m2!1sen!2sin\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 1),
(3, 'Privacy Policy', 'privacy-policy', '<h4><strong>Privacy Policy of&nbsp;<span class=\\\"highlight preview_company_name\\\">Company Name</span></strong></h4>\n<p><span class=\\\"highlight preview_company_name\\\">Company Name</span>&nbsp;operates the&nbsp;<span class=\\\"highlight preview_website_name\\\">Website Name</span>&nbsp;website, which provides the SERVICE.</p>\n<p>This page is used to inform website visitors regarding our policies with the collection, use, and disclosure of Personal Information if anyone decided to use our Service, the&nbsp;<span class=\\\"highlight preview_website_name\\\">Website Name</span>&nbsp;website.</p>\n<p>If you choose to use our Service, then you agree to the collection and use of information in relation with this policy. The Personal Information that we collect are used for providing and improving the Service. We will not use or share your information with anyone except as described in this Privacy Policy.</p>\n<p>The terms used in this Privacy Policy have the same meanings as in our Terms and Conditions, which is accessible at&nbsp;<span class=\\\"highlight preview_website_url\\\">Website URL</span>, unless otherwise defined in this Privacy Policy.</p>\n<h4><strong>Information Collection and Use</strong></h4>\n<p>For a better experience while using our Service, we may require you to provide us with certain personally identifiable information, including but not limited to your name, phone number, and postal address. The information that we collect will be used to contact or identify you.</p>\n<h4><strong>Log Data</strong></h4>\n<p>We want to inform you that whenever you visit our Service, we collect information that your browser sends to us that is called Log Data. This Log Data may include information such as your computer\\\'s Internet Protocol (&ldquo;IP&rdquo;) address, browser version, pages of our Service that you visit, the time and date of your visit, the time spent on those pages, and other statistics.</p>\n<h4><strong>Cookies</strong></h4>\n<p>Cookies are files with small amount of data that is commonly used an anonymous unique identifier. These are sent to your browser from the website that you visit and are stored on your computer\\\'s hard drive.</p>\n<p>Our website uses these &ldquo;cookies&rdquo; to collection information and to improve our Service. You have the option to either accept or refuse these cookies, and know when a cookie is being sent to your computer. If you choose to refuse our cookies, you may not be able to use some portions of our Service.</p>\n<h4><strong>Service Providers</strong></h4>\n<p>We may employ third-party companies and individuals due to the following reasons:</p>\n<ul>\n<li>To facilitate our Service</li>\n<li>To provide the Service on our behalf</li>\n<li>To perform Service-related services or</li>\n<li>To assist us in analyzing how our Service is used.</li>\n</ul>\n<p>We want to inform our Service users that these third parties have access to your Personal Information. The reason is to perform the tasks assigned to them on our behalf. However, they are obligated not to disclose or use the information for any other purpose.</p>\n<h4><strong>Security</strong></h4>\n<p>We value your trust in providing us your Personal Information, thus we are striving to use commercially acceptable means of protecting it. But remember that no method of transmission over the internet, or method of electronic storage is 100% secure and reliable, and we cannot guarantee its absolute security.</p>\n<h4><strong>Links to Other Sites</strong></h4>\n<p>Our Service may contain links to other sites. If you click on a third-party link, you will be directed to that site. Note that these external sites are not operated by us. Therefore, we strongly advise you to review the Privacy Policy of these websites. We have no control over, and assume no responsibility for the content, privacy policies, or practices of any third-party sites or services.</p>\n<p>Children\\\'s Privacy</p>\n<p>Our Services do not address anyone under the age of 13. We do not knowingly collect personal identifiable information from children under 13. In the case we discover that a child under 13 has provided us with personal information, we immediately delete this from our servers. If you are a parent or guardian and you are aware that your child has provided us with personal information, please contact us so that we will be able to do necessary actions.</p>\n<h4><strong>Changes to This Privacy Policy</strong></h4>\n<p>We may update our Privacy Policy from time to time. Thus, we advise you to review this page periodically for any changes. We will notify you of any changes by posting the new Privacy Policy on this page. These changes are effective immediately, after they are posted on this page.</p>\n<h4><strong>Contact Us</strong></h4>\n<p>If you have any questions or suggestions about our Privacy Policy, do not hesitate to contact us.</p>', NULL, NULL, NULL, 3, 'Bottom', NULL, NULL, NULL, NULL, 1),
(4, 'Terms Of Use', 'terms-of-use', '<p><strong>Use of this site is provided by Demos subject to the following Terms and Conditions:</strong><br />1. Your use constitutes acceptance of these Terms and Conditions as at the date of your first use of the site.<br />2. Demos reserves the rights to change these Terms and Conditions at any time by posting changes online. Your continued use of this site after changes are posted constitutes your acceptance of this agreement as modified.<br />3. You agree to use this site only for lawful purposes, and in a manner which does not infringe the rights, or restrict, or inhibit the use and enjoyment of the site by any third party.<br />4. This site and the information, names, images, pictures, logos regarding or relating to Demos are provided &ldquo;as is&rdquo; without any representation or endorsement made and without warranty of any kind whether express or implied. In no event will Demos be liable for any damages including, without limitation, indirect or consequential damages, or any damages whatsoever arising from the use or in connection with such use or loss of use of the site, whether in contract or in negligence.<br />5. Demos does not warrant that the functions contained in the material contained in this site will be uninterrupted or error free, that defects will be corrected, or that this site or the server that makes it available are free of viruses or bugs or represents the full functionality, accuracy and reliability of the materials.<br />6. Copyright restrictions: please refer to our Creative Commons license terms governing the use of material on this site.<br />7. Demos takes no responsibility for the content of external Internet Sites.<br />8. Any communication or material that you transmit to, or post on, any public area of the site including any data, questions, comments, suggestions, or the like, is, and will be treated as, non-confidential and non-proprietary information.<br />9. If there is any conflict between these Terms and Conditions and rules and/or specific terms of use appearing on this site relating to specific material then the latter shall prevail.<br />10. These terms and conditions shall be governed and construed in accordance with the laws of England and Wales. Any disputes shall be subject to the exclusive jurisdiction of the Courts of England and Wales.<br />11. If these Terms and Conditions are not accepted in full, the use of this site must be terminated immediately.</p>', NULL, NULL, NULL, 2, 'Bottom', NULL, NULL, NULL, NULL, 1),
(5, 'Delete Account Instruction', 'delete-account-instruction', '<p>We&rsquo;re sorry to see you go! Follow the steps below to manually delete your account. Please note that this action is irreversible, and all your data will be permanently removed.</p>\n<h3>Steps to Manually Delete Your Account:</h3>\n<ol>\n<li>\n<p><strong>Prepare Your Request</strong></p>\n<ul>\n<li>Ensure you have access to the email associated with your account.</li>\n<li>Have your username and any relevant account information ready.</li>\n</ul>\n</li>\n<li>\n<p><strong>Compose an Email</strong></p>\n<ul>\n<li>Open your email client.</li>\n<li>Create a new email addressed to our support team at <a rel=\\\"noreferrer\\\">support@example.com</a>.</li>\n</ul>\n</li>\n<li>\n<p><strong>Subject Line</strong></p>\n<ul>\n<li>Use a clear subject line such as \\\"Account Deletion Request\\\".</li>\n</ul>\n</li>\n<li>\n<p><strong>Email Body</strong></p>\n<ul>\n<li>Include the following information in the body of the email:\n<ul>\n<li>Your full name.</li>\n<li>Your username.</li>\n<li>The email address associated with your account.</li>\n<li>A brief statement requesting the deletion of your account.</li>\n<li>(Optional) A reason for deleting your account.</li>\n</ul>\n</li>\n</ul>\n</li>\n<li>\n<p><strong>Send the Email</strong></p>\n<ul>\n<li>Review the information for accuracy.</li>\n<li>Send the email to <a rel=\\\"noreferrer\\\">support@example.com</a>.</li>\n</ul>\n</li>\n<li>\n<p><strong>Wait for Confirmation</strong></p>\n<ul>\n<li>Our support team will process your request.</li>\n<li>You will receive a confirmation email once your account has been successfully deleted.</li>\n</ul>\n</li>\n</ol>\n<h3>Important Notes:</h3>\n<ul>\n<li><strong>Data Loss:</strong> All your data, including personal information, posts, and messages, will be permanently deleted and cannot be recovered.</li>\n<li><strong>Subscription Cancellation:</strong> Any active subscriptions will be automatically canceled. No refunds will be issued for unused portions of subscriptions.</li>\n<li><strong>Backup Your Data:</strong> If you wish to keep any data, make sure to download it before requesting account deletion.</li>\n</ul>\n<p>If you encounter any issues or need further assistance, please contact our support team at <a rel=\\\"noreferrer\\\">support@example.com</a>.</p>\n<p>Thank you for using our service!</p>', NULL, NULL, NULL, 4, 'Bottom', NULL, NULL, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `created_at`) VALUES
(1, 'haswinramachandran@gmail.com', '15PTpwT2LeecalkFZbFAyDCbulbFawQIQNUnALj4D9Eg8C48S6wn9V9xXK8Zuss8', '2025-09-23 16:08:12');

-- --------------------------------------------------------

--
-- Table structure for table `payment_gateway`
--

CREATE TABLE `payment_gateway` (
  `id` int(10) UNSIGNED NOT NULL,
  `gateway_name` varchar(255) NOT NULL,
  `gateway_short_info` varchar(255) DEFAULT NULL,
  `gateway_info` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_gateway`
--

INSERT INTO `payment_gateway` (`id`, `gateway_name`, `gateway_short_info`, `gateway_info`, `status`) VALUES
(1, 'Paypal', 'For international payment', '{\"mode\":\"sandbox\",\"paypal_client_id\":null,\"paypal_secret\":null}', 0),
(2, 'Stripe', 'For International Payment', '{\"stripe_secret_key\":null,\"stripe_publishable_key\":null}', 0),
(3, 'Razorpay', 'Pay with Wallets and UPI', '{\"razorpay_key\":null,\"razorpay_secret\":null}', 0),
(4, 'Paystack', 'Payments for Nigeria', '{\"paystack_secret_key\":null,\"paystack_public_key\":null}', 0),
(6, 'PayUMoney', 'Pay with Wallets and UPI', '{\"mode\":\"sandbox\",\"payu_merchant_id\":null,\"payu_key\":null,\"payu_salt\":null}', 0),
(8, 'Flutterwave', 'Payments for Africa', '{\"flutterwave_public_key\":null,\"flutterwave_secret_key\":null,\"flutterwave_encryption_key\":null}', 0),
(12, 'Bank Transfer', 'Manual Bank Transfer', '{\"banktransfer_info\":\"<p><strong>Account<\\/strong>: 2223330032299999<br \\/><strong>IFSC<\\/strong>: SBIN000123456<br \\/><strong>Bank Name<\\/strong>: SBI<br \\/><strong>Beneficiary Name<\\/strong>: John Deo<\\/p>\\r\\n<p><br \\/>Transfer the exact amount for the payment to be successful. Please make payment only in the account number mentioned above.<\\/p>\\r\\n<p>If you have any questions, you can contact customer support at any time.<\\/p>\"}', 1),
(13, 'Braintree', 'For International Payment', '{\"mode\":\"sandbox\",\"braintree_merchant_id\":null,\"braintree_public_key\":null,\"braintree_private_key\":null,\"braintree_merchant_account_id\":null}', 0),
(14, 'SSLCOMMERZ', 'Payment for Bangladesh', '{\"mode\":\"sandbox\",\"store_id\":\"viavi66f54bdb5c9cc\",\"store_password\":\"viavi66f54bdb5c9cc@ssl\"}', 1),
(15, 'CinetPay', 'CinetPay for West Africa and Central Africa', '{\"mode\":\"sandbox\",\"cinetpay_api_key\":\"903676224645c928b7f5758.24192977\",\"cinetpay_secret_key\":\"193562810164d367aebab324.18559187\",\"cinetpay_site_id\":\"608738\"}', 1);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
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
-- Table structure for table `post_properties`
--

CREATE TABLE `post_properties` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(20) NOT NULL,
  `city` varchar(50) NOT NULL,
  `property_purpose` varchar(255) NOT NULL,
  `property_category` varchar(255) NOT NULL,
  `property_type` varchar(255) DEFAULT NULL,
  `date` varchar(255) NOT NULL,
  `status` enum('new','verified') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post_properties`
--

INSERT INTO `post_properties` (`id`, `title`, `name`, `email`, `mobile`, `city`, `property_purpose`, `property_category`, `property_type`, `date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Shop for Rent', 'sabarinathan', 'sabarinathan@gmail.com', '9898989898', 'Bangalore', 'rent', 'commercial', 'shop', '1757406428', 'new', '2025-09-09 08:27:08', '2025-09-09 13:57:08'),
(2, 'Showroom for Sale', 'saasas', 'sasas@gmail.com', '8809909090', 'trichy', 'sale', 'commercial', 'showroom', '1757925743', 'new', '2025-09-15 08:42:23', '2025-09-15 14:12:23'),
(3, 'Office for Rent', 'Siva Jothi B', 'siva.frontdev@gmail.com', '9344853263', 'chennai', 'rent', 'commercial', 'office', '1757926153', 'new', '2025-09-15 08:49:13', '2025-09-15 14:19:13'),
(4, 'Residential Property for Sale', 'MuthuKumar AN', 'an.muthukumar27@gmail.com', '9884408589', 'chennai', 'sale', 'residential', NULL, '1758641508', 'new', '2025-09-23 15:31:48', '2025-09-23 21:01:48'),
(5, 'Office for Sale', 'anmk', 'an.muthukumar27@gmail.com', '9884408589', 'chennai', 'sale', 'commercial', 'office', '1758644215', 'new', '2025-09-23 16:16:55', '2025-09-23 21:46:55');

-- --------------------------------------------------------

--
-- Table structure for table `post_views`
--

CREATE TABLE `post_views` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` int(11) NOT NULL,
  `post_type` varchar(255) NOT NULL,
  `post_views` int(11) NOT NULL DEFAULT 0,
  `post_download` int(11) NOT NULL DEFAULT 0,
  `date` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post_views`
--

INSERT INTO `post_views` (`id`, `post_id`, `post_type`, `post_views`, `post_download`, `date`) VALUES
(1, 42, 'Property', 1, 0, 1755628200),
(2, 39, 'Property', 2, 0, 1755714600),
(3, 40, 'Property', 2, 0, 1755714600),
(4, 41, 'Property', 1, 0, 1755714600),
(5, 38, 'Property', 1, 0, 1755714600),
(6, 42, 'Property', 11, 0, 1755714600),
(7, 36, 'Property', 2, 0, 1755714600),
(9, 34, 'Property', 1, 0, 1755714600),
(10, 35, 'Property', 2, 0, 1755714600),
(11, 37, 'Property', 1, 0, 1755714600),
(12, 33, 'Property', 1, 0, 1755714600),
(14, 18, 'Property', 1, 0, 1755714600),
(17, 19, 'Property', 2, 0, 1755714600),
(31, 41, 'Property', 2, 0, 1755801000),
(32, 40, 'Property', 2, 0, 1755801000),
(34, 37, 'Property', 2, 0, 1755801000),
(35, 42, 'Property', 2, 0, 1755801000),
(36, 36, 'Property', 2, 0, 1755801000),
(38, 38, 'Property', 2, 0, 1755801000),
(40, 33, 'Property', 1, 0, 1755801000),
(43, 18, 'Property', 2, 0, 1755801000),
(44, 35, 'Property', 2, 0, 1755801000),
(47, 34, 'Property', 1, 0, 1755801000),
(51, 39, 'Property', 1, 0, 1755801000),
(52, 41, 'Property', 3, 0, 1755887400),
(55, 33, 'Property', 3, 0, 1755887400),
(57, 19, 'Property', 3, 0, 1755887400),
(58, 42, 'Property', 2, 0, 1755887400),
(59, 34, 'Property', 3, 0, 1755887400),
(62, 36, 'Property', 2, 0, 1755887400),
(63, 38, 'Property', 2, 0, 1755887400),
(64, 18, 'Property', 2, 0, 1755887400),
(65, 40, 'Property', 2, 0, 1755887400),
(69, 39, 'Property', 2, 0, 1755887400),
(70, 35, 'Property', 11, 0, 1755887400),
(75, 37, 'Property', 2, 0, 1755887400),
(80, 40, 'Property', 1, 0, 1755973800),
(82, 41, 'Property', 1, 0, 1755973800),
(84, 38, 'Property', 1, 0, 1755973800),
(86, 37, 'Property', 1, 0, 1755973800),
(88, 33, 'Property', 1, 0, 1755973800),
(92, 34, 'Property', 1, 0, 1755973800),
(93, 39, 'Property', 1, 0, 1755973800),
(95, 35, 'Property', 1, 0, 1755973800),
(97, 18, 'Property', 1, 0, 1755973800),
(98, 36, 'Property', 1, 0, 1755973800),
(101, 19, 'Property', 1, 0, 1755973800),
(103, 35, 'Property', 17, 0, 1756146600),
(104, 40, 'Property', 2, 0, 1756146600),
(105, 37, 'Property', 1, 0, 1756146600),
(106, 42, 'Property', 2, 0, 1756146600),
(107, 36, 'Property', 1, 0, 1756146600),
(108, 37, 'Property', 2, 0, 1756233000),
(110, 18, 'Property', 2, 0, 1756233000),
(112, 36, 'Property', 2, 0, 1756233000),
(114, 19, 'Property', 2, 0, 1756233000),
(115, 35, 'Property', 1, 0, 1756233000),
(117, 33, 'Property', 2, 0, 1756233000),
(120, 34, 'Property', 1, 0, 1756233000),
(122, 35, 'Property', 4, 0, 1756319400),
(123, 36, 'Property', 1, 0, 1756319400),
(124, 41, 'Property', 1, 0, 1756405800),
(126, 35, 'Property', 3, 0, 1756405800),
(127, 38, 'Property', 1, 0, 1756405800),
(130, 34, 'Property', 2, 0, 1756405800),
(131, 40, 'Property', 1, 0, 1756405800),
(132, 39, 'Property', 1, 0, 1756405800),
(138, 36, 'Property', 1, 0, 1756405800),
(140, 42, 'Property', 2, 0, 1756405800),
(142, 57, 'Property', 2, 0, 1756405800),
(145, 54, 'Property', 1, 0, 1756405800),
(146, 55, 'Property', 1, 0, 1756405800),
(147, 33, 'Property', 1, 0, 1756405800),
(149, 19, 'Property', 1, 0, 1756492200),
(150, 35, 'Property', 7, 0, 1756492200),
(151, 36, 'Property', 1, 0, 1756492200),
(153, 37, 'Property', 1, 0, 1756492200),
(156, 34, 'Property', 1, 0, 1756492200),
(157, 18, 'Property', 1, 0, 1756492200),
(159, 35, 'Property', 1, 0, 1756578600),
(160, 37, 'Property', 2, 0, 1756578600),
(161, 40, 'Property', 2, 0, 1756578600),
(162, 42, 'Property', 1, 0, 1756578600),
(164, 33, 'Property', 1, 0, 1756665000),
(165, 38, 'Property', 1, 0, 1756665000),
(166, 41, 'Property', 1, 0, 1756665000),
(167, 42, 'Property', 2, 0, 1756665000),
(169, 34, 'Property', 1, 0, 1756665000),
(170, 36, 'Property', 4, 0, 1756665000),
(171, 39, 'Property', 1, 0, 1756665000),
(172, 35, 'Property', 1, 0, 1756665000),
(173, 40, 'Property', 2, 0, 1756665000),
(177, 36, 'Property', 1, 0, 1756751400),
(178, 40, 'Property', 5, 0, 1756751400),
(179, 42, 'Property', 4, 0, 1756751400),
(180, 34, 'Property', 1, 0, 1756751400),
(181, 38, 'Property', 1, 0, 1756751400),
(184, 42, 'Property', 1, 0, 1756837800),
(187, 35, 'Property', 2, 0, 1756837800),
(188, 33, 'Property', 1, 0, 1756837800),
(190, 37, 'Property', 2, 0, 1756837800),
(191, 36, 'Property', 2, 0, 1756837800),
(192, 18, 'Property', 1, 0, 1756837800),
(195, 40, 'Property', 1, 0, 1756837800),
(196, 41, 'Property', 1, 0, 1756837800),
(197, 39, 'Property', 1, 0, 1756837800),
(198, 38, 'Property', 1, 0, 1756837800),
(201, 36, 'Property', 2, 0, 1756924200),
(202, 39, 'Property', 7, 0, 1756924200),
(203, 40, 'Property', 1, 0, 1756924200),
(204, 18, 'Property', 1, 0, 1756924200),
(205, 34, 'Property', 1, 0, 1756924200),
(206, 37, 'Property', 2, 0, 1756924200),
(207, 33, 'Property', 1, 0, 1756924200),
(208, 38, 'Property', 2, 0, 1756924200),
(209, 35, 'Property', 1, 0, 1756924200),
(210, 42, 'Property', 1, 0, 1756924200),
(211, 41, 'Property', 1, 0, 1756924200),
(212, 19, 'Property', 4, 0, 1756924200),
(223, 19, 'Property', 1, 0, 1757010600),
(228, 41, 'Property', 5, 0, 1757010600),
(229, 38, 'Property', 3, 0, 1757010600),
(230, 35, 'Property', 5, 0, 1757010600),
(234, 39, 'Property', 2, 0, 1757010600),
(235, 33, 'Property', 2, 0, 1757010600),
(236, 36, 'Property', 7, 0, 1757010600),
(237, 37, 'Property', 4, 0, 1757010600),
(238, 42, 'Property', 6, 0, 1757010600),
(240, 34, 'Property', 4, 0, 1757010600),
(241, 40, 'Property', 4, 0, 1757010600),
(247, 35, 'Property', 2, 0, 1757097000),
(249, 36, 'Property', 7, 0, 1757097000),
(251, 38, 'Property', 7, 0, 1757097000),
(252, 42, 'Property', 9, 0, 1757097000),
(255, 37, 'Property', 1, 0, 1757097000),
(257, 38, 'Property', 1, 0, 1757183400),
(259, 34, 'Property', 1, 0, 1757183400),
(260, 38, 'Property', 1, 0, 1757269800),
(261, 36, 'Property', 1, 0, 1757269800),
(262, 40, 'Property', 1, 0, 1757269800),
(263, 38, 'Property', 2, 0, 1757356200),
(265, 35, 'Property', 2, 0, 1757356200),
(268, 41, 'Property', 2, 0, 1757442600),
(269, 38, 'Property', 2, 0, 1757442600),
(271, 39, 'Property', 1, 0, 1757442600),
(272, 36, 'Property', 4, 0, 1757442600),
(273, 40, 'Property', 1, 0, 1757442600),
(274, 33, 'Property', 2, 0, 1757442600),
(275, 34, 'Property', 1, 0, 1757442600),
(277, 42, 'Property', 2, 0, 1757442600),
(279, 35, 'Property', 1, 0, 1757442600),
(280, 19, 'Property', 2, 0, 1757529000),
(283, 18, 'Property', 2, 0, 1757529000),
(286, 35, 'Property', 1, 0, 1757529000),
(288, 36, 'Property', 2, 0, 1757529000),
(289, 41, 'Property', 3, 0, 1757529000),
(290, 35, 'Property', 2, 0, 1757615400),
(293, 37, 'Property', 1, 0, 1757615400),
(294, 38, 'Property', 1, 0, 1757615400),
(295, 34, 'Property', 1, 0, 1757615400),
(296, 36, 'Property', 1, 0, 1757701800),
(297, 40, 'Property', 2, 0, 1757701800),
(299, 34, 'Property', 1, 0, 1757788200),
(300, 36, 'Property', 1, 0, 1757788200),
(301, 39, 'Property', 2, 0, 1757874600),
(302, 34, 'Property', 5, 0, 1757874600),
(304, 42, 'Property', 1, 0, 1757874600),
(305, 38, 'Property', 1, 0, 1757874600),
(306, 36, 'Property', 5, 0, 1757874600),
(307, 35, 'Property', 6, 0, 1757874600),
(308, 41, 'Property', 1, 0, 1757874600),
(309, 33, 'Property', 1, 0, 1757874600),
(310, 36, 'Property', 18, 0, 1757961000),
(311, 35, 'Property', 22, 0, 1757961000),
(312, 34, 'Property', 7, 0, 1757961000),
(314, 42, 'Property', 8, 0, 1757961000),
(315, 37, 'Property', 6, 0, 1757961000),
(316, 38, 'Property', 7, 0, 1757961000),
(318, 41, 'Property', 7, 0, 1757961000),
(319, 40, 'Property', 10, 0, 1757961000),
(320, 39, 'Property', 7, 0, 1757961000),
(323, 33, 'Property', 1, 0, 1757961000),
(324, 19, 'Property', 1, 0, 1757961000),
(325, 18, 'Property', 1, 0, 1757961000),
(335, 39, 'Property', 4, 0, 1758047400),
(336, 34, 'Property', 3, 0, 1758047400),
(337, 40, 'Property', 4, 0, 1758047400),
(338, 19, 'Property', 2, 0, 1758047400),
(339, 37, 'Property', 3, 0, 1758047400),
(342, 42, 'Property', 5, 0, 1758047400),
(343, 35, 'Property', 3, 0, 1758047400),
(344, 41, 'Property', 5, 0, 1758047400),
(347, 18, 'Property', 3, 0, 1758047400),
(356, 33, 'Property', 3, 0, 1758047400),
(357, 38, 'Property', 2, 0, 1758047400),
(359, 36, 'Property', 3, 0, 1758047400),
(360, 40, 'Property', 1, 0, 1758133800),
(361, 41, 'Property', 1, 0, 1758133800),
(365, 37, 'Property', 1, 0, 1758133800),
(366, 42, 'Property', 4, 0, 1758133800),
(367, 36, 'Property', 1, 0, 1758133800),
(368, 35, 'Property', 3, 0, 1758133800),
(369, 39, 'Property', 1, 0, 1758133800),
(373, 19, 'Property', 2, 0, 1758133800),
(375, 18, 'Property', 1, 0, 1758133800),
(376, 33, 'Property', 1, 0, 1758133800),
(378, 38, 'Property', 1, 0, 1758133800),
(384, 34, 'Property', 1, 0, 1758133800),
(385, 41, 'Property', 3, 0, 1758220200),
(386, 38, 'Property', 2, 0, 1758220200),
(393, 33, 'Property', 2, 0, 1758220200),
(396, 34, 'Property', 2, 0, 1758220200),
(397, 42, 'Property', 2, 0, 1758220200),
(398, 40, 'Property', 3, 0, 1758220200),
(399, 35, 'Property', 2, 0, 1758220200),
(401, 18, 'Property', 2, 0, 1758220200),
(402, 37, 'Property', 1, 0, 1758220200),
(403, 39, 'Property', 1, 0, 1758220200),
(407, 19, 'Property', 2, 0, 1758220200),
(413, 42, 'Property', 1, 0, 1758306600),
(414, 38, 'Property', 1, 0, 1758306600),
(415, 36, 'Property', 2, 0, 1758306600),
(416, 37, 'Property', 1, 0, 1758306600),
(417, 39, 'Property', 1, 0, 1758306600),
(418, 34, 'Property', 1, 0, 1758306600),
(419, 41, 'Property', 1, 0, 1758306600),
(420, 40, 'Property', 1, 0, 1758306600),
(422, 35, 'Property', 6, 0, 1758306600),
(423, 36, 'Property', 6, 0, 1758393000),
(424, 35, 'Property', 4, 0, 1758393000),
(425, 18, 'Property', 3, 0, 1758393000),
(426, 34, 'Property', 3, 0, 1758393000),
(427, 33, 'Property', 3, 0, 1758393000),
(428, 42, 'Property', 4, 0, 1758393000),
(429, 41, 'Property', 4, 0, 1758393000),
(430, 40, 'Property', 3, 0, 1758393000),
(431, 38, 'Property', 4, 0, 1758393000),
(432, 39, 'Property', 3, 0, 1758393000),
(434, 37, 'Property', 3, 0, 1758393000),
(441, 19, 'Property', 3, 0, 1758393000),
(448, 41, 'Property', 2, 0, 1758479400),
(449, 38, 'Property', 1, 0, 1758479400),
(450, 39, 'Property', 1, 0, 1758479400),
(452, 42, 'Property', 4, 0, 1758479400),
(453, 37, 'Property', 1, 0, 1758479400),
(454, 35, 'Property', 8, 0, 1758479400),
(456, 36, 'Property', 3, 0, 1758479400),
(457, 34, 'Property', 3, 0, 1758479400),
(459, 42, 'Property', 3, 0, 1758565800),
(460, 33, 'Property', 2, 0, 1758565800),
(461, 37, 'Property', 1, 0, 1758565800),
(462, 40, 'Property', 1, 0, 1758565800),
(463, 41, 'Property', 1, 0, 1758565800),
(464, 36, 'Property', 4, 0, 1758565800),
(465, 38, 'Property', 1, 0, 1758565800),
(466, 18, 'Property', 1, 0, 1758565800),
(468, 35, 'Property', 8, 0, 1758565800),
(469, 39, 'Property', 2, 0, 1758565800),
(470, 34, 'Property', 4, 0, 1758565800),
(473, 19, 'Property', 1, 0, 1758565800),
(483, 33, 'Property', 1, 0, 1758652200),
(484, 41, 'Property', 6, 0, 1758652200),
(485, 42, 'Property', 6, 0, 1758652200),
(486, 34, 'Property', 2, 0, 1758652200),
(488, 19, 'Property', 1, 0, 1758652200),
(490, 36, 'Property', 4, 0, 1758652200),
(492, 38, 'Property', 3, 0, 1758652200),
(494, 40, 'Property', 5, 0, 1758652200),
(495, 18, 'Property', 1, 0, 1758652200),
(498, 35, 'Property', 2, 0, 1758652200),
(499, 39, 'Property', 3, 0, 1758652200),
(502, 37, 'Property', 2, 0, 1758652200),
(507, 33, 'Property', 6, 0, 1758738600),
(508, 35, 'Property', 12, 0, 1758738600),
(514, 18, 'Property', 2, 0, 1758738600),
(522, 19, 'Property', 2, 0, 1758738600),
(523, 37, 'Property', 1, 0, 1758738600),
(524, 40, 'Property', 1, 0, 1758738600),
(525, 41, 'Property', 4, 0, 1758738600),
(526, 34, 'Property', 2, 0, 1758738600),
(527, 42, 'Property', 5, 0, 1758738600),
(528, 38, 'Property', 2, 0, 1758738600),
(529, 39, 'Property', 1, 0, 1758738600),
(530, 36, 'Property', 5, 0, 1758738600),
(531, 37, 'Property', 2, 0, 1758825000),
(532, 40, 'Property', 4, 0, 1758825000),
(533, 36, 'Property', 4, 0, 1758825000),
(534, 35, 'Property', 6, 0, 1758825000),
(535, 41, 'Property', 4, 0, 1758825000),
(536, 33, 'Property', 1, 0, 1758825000),
(539, 42, 'Property', 7, 0, 1758825000),
(540, 39, 'Property', 3, 0, 1758825000),
(541, 38, 'Property', 2, 0, 1758825000),
(542, 54, 'Property', 47, 0, 1758825000),
(544, 35, 'Property', 3, 0, 1758911400),
(545, 19, 'Property', 2, 0, 1758911400),
(546, 33, 'Property', 3, 0, 1758911400),
(547, 41, 'Property', 8, 0, 1758911400),
(548, 42, 'Property', 2, 0, 1758911400),
(550, 38, 'Property', 1, 0, 1758911400),
(551, 37, 'Property', 2, 0, 1758911400),
(552, 34, 'Property', 2, 0, 1758911400),
(553, 40, 'Property', 2, 0, 1758911400),
(554, 39, 'Property', 1, 0, 1758911400),
(555, 36, 'Property', 1, 0, 1758911400),
(556, 54, 'Property', 14, 0, 1758911400),
(557, 55, 'Property', 7, 0, 1758911400),
(562, 18, 'Property', 1, 0, 1758911400),
(568, 57, 'Property', 2, 0, 1758911400),
(569, 58, 'Property', 5, 0, 1758911400),
(570, 59, 'Property', 2, 0, 1758911400),
(571, 60, 'Property', 6, 0, 1758911400),
(572, 61, 'Property', 2, 0, 1758911400),
(573, 42, 'Property', 2, 0, 1758997800),
(574, 37, 'Property', 1, 0, 1758997800),
(575, 40, 'Property', 2, 0, 1758997800),
(577, 59, 'Property', 1, 0, 1758997800),
(578, 38, 'Property', 1, 0, 1758997800),
(579, 57, 'Property', 1, 0, 1758997800),
(581, 58, 'Property', 2, 0, 1758997800),
(582, 55, 'Property', 4, 0, 1758997800),
(583, 36, 'Property', 1, 0, 1758997800),
(584, 41, 'Property', 4, 0, 1758997800),
(585, 62, 'Property', 7, 0, 1758997800),
(586, 18, 'Property', 1, 0, 1758997800),
(587, 61, 'Property', 1, 0, 1758997800),
(588, 63, 'Property', 4, 0, 1758997800),
(590, 64, 'Property', 4, 0, 1758997800),
(591, 39, 'Property', 2, 0, 1758997800),
(592, 35, 'Property', 1, 0, 1758997800),
(593, 34, 'Property', 1, 0, 1758997800),
(594, 33, 'Property', 1, 0, 1758997800),
(596, 19, 'Property', 1, 0, 1758997800),
(597, 54, 'Property', 4, 0, 1758997800),
(598, 65, 'Property', 6, 0, 1758997800),
(599, 66, 'Property', 2, 0, 1758997800),
(600, 54, 'Property', 1, 0, 1759084200),
(601, 66, 'Property', 4, 0, 1759084200),
(602, 60, 'Property', 3, 0, 1759084200),
(603, 36, 'Property', 4, 0, 1759084200),
(604, 62, 'Property', 5, 0, 1759084200),
(605, 57, 'Property', 4, 0, 1759084200),
(606, 55, 'Property', 6, 0, 1759084200),
(607, 59, 'Property', 5, 0, 1759084200),
(608, 58, 'Property', 4, 0, 1759084200),
(609, 61, 'Property', 6, 0, 1759084200),
(610, 37, 'Property', 2, 0, 1759084200),
(611, 64, 'Property', 6, 0, 1759084200),
(612, 65, 'Property', 4, 0, 1759084200),
(613, 63, 'Property', 3, 0, 1759084200),
(614, 40, 'Property', 2, 0, 1759084200),
(615, 38, 'Property', 2, 0, 1759084200),
(616, 41, 'Property', 4, 0, 1759084200),
(617, 19, 'Property', 1, 0, 1759084200),
(618, 34, 'Property', 3, 0, 1759084200),
(619, 39, 'Property', 2, 0, 1759084200),
(620, 18, 'Property', 3, 0, 1759084200),
(621, 33, 'Property', 1, 0, 1759084200),
(622, 35, 'Property', 3, 0, 1759084200),
(623, 42, 'Property', 1, 0, 1759084200),
(624, 62, 'Property', 1, 0, 1759170600),
(625, 64, 'Property', 3, 0, 1759170600),
(626, 66, 'Property', 5, 0, 1759170600),
(627, 54, 'Property', 1, 0, 1759170600),
(628, 34, 'Property', 1, 0, 1759170600),
(629, 65, 'Property', 3, 0, 1759170600),
(630, 57, 'Property', 1, 0, 1759170600),
(631, 38, 'Property', 1, 0, 1759170600),
(632, 18, 'Property', 1, 0, 1759170600),
(633, 60, 'Property', 2, 0, 1759170600),
(634, 63, 'Property', 3, 0, 1759170600),
(635, 55, 'Property', 2, 0, 1759170600),
(636, 59, 'Property', 2, 0, 1759170600),
(637, 58, 'Property', 2, 0, 1759170600),
(638, 61, 'Property', 3, 0, 1759170600),
(639, 41, 'Property', 2, 0, 1759170600),
(640, 35, 'Property', 1, 0, 1759170600),
(641, 36, 'Property', 1, 0, 1759170600),
(642, 37, 'Property', 1, 0, 1759170600),
(643, 63, 'Property', 2, 0, 1759257000),
(644, 65, 'Property', 3, 0, 1759257000),
(645, 58, 'Property', 2, 0, 1759257000),
(646, 54, 'Property', 1, 0, 1759257000),
(647, 55, 'Property', 5, 0, 1759257000),
(648, 59, 'Property', 2, 0, 1759257000),
(649, 62, 'Property', 3, 0, 1759257000),
(650, 40, 'Property', 1, 0, 1759257000),
(651, 64, 'Property', 1, 0, 1759257000),
(652, 57, 'Property', 2, 0, 1759257000),
(653, 34, 'Property', 1, 0, 1759257000),
(654, 60, 'Property', 1, 0, 1759257000),
(655, 41, 'Property', 1, 0, 1759257000),
(656, 19, 'Property', 1, 0, 1759257000),
(657, 42, 'Property', 1, 0, 1759257000),
(658, 33, 'Property', 1, 0, 1759257000),
(659, 36, 'Property', 1, 0, 1759257000),
(660, 34, 'Property', 1, 0, 1759343400),
(661, 66, 'Property', 1, 0, 1759343400),
(662, 55, 'Property', 1, 0, 1759343400),
(663, 60, 'Property', 2, 0, 1759343400),
(664, 62, 'Property', 2, 0, 1759343400),
(665, 54, 'Property', 1, 0, 1759343400),
(666, 42, 'Property', 1, 0, 1759343400),
(667, 63, 'Property', 3, 0, 1759343400),
(668, 36, 'Property', 1, 0, 1759343400),
(669, 18, 'Property', 1, 0, 1759343400),
(670, 61, 'Property', 1, 0, 1759343400),
(671, 65, 'Property', 1, 0, 1759343400),
(672, 39, 'Property', 1, 0, 1759343400),
(673, 36, 'Property', 9, 0, 1759429800),
(674, 34, 'Property', 4, 0, 1759429800),
(675, 66, 'Property', 3, 0, 1759429800),
(676, 62, 'Property', 1, 0, 1759429800),
(677, 41, 'Property', 4, 0, 1759429800),
(678, 64, 'Property', 3, 0, 1759429800),
(679, 42, 'Property', 6, 0, 1759429800),
(680, 35, 'Property', 5, 0, 1759429800),
(681, 38, 'Property', 5, 0, 1759429800),
(682, 60, 'Property', 4, 0, 1759429800),
(683, 37, 'Property', 6, 0, 1759429800),
(684, 57, 'Property', 3, 0, 1759429800),
(685, 40, 'Property', 5, 0, 1759429800),
(686, 39, 'Property', 3, 0, 1759429800),
(687, 63, 'Property', 2, 0, 1759429800),
(688, 65, 'Property', 1, 0, 1759429800),
(689, 59, 'Property', 3, 0, 1759429800),
(690, 54, 'Property', 5, 0, 1759429800),
(691, 58, 'Property', 3, 0, 1759429800),
(692, 61, 'Property', 2, 0, 1759429800),
(693, 55, 'Property', 4, 0, 1759429800),
(694, 19, 'Property', 1, 0, 1759429800),
(695, 18, 'Property', 1, 0, 1759429800),
(696, 19, 'Property', 1, 0, 1759516200),
(697, 33, 'Property', 1, 0, 1759516200),
(698, 39, 'Property', 2, 0, 1759516200),
(699, 64, 'Property', 3, 0, 1759516200),
(700, 65, 'Property', 3, 0, 1759516200),
(701, 38, 'Property', 1, 0, 1759516200),
(702, 35, 'Property', 2, 0, 1759516200),
(703, 36, 'Property', 1, 0, 1759516200),
(704, 18, 'Property', 1, 0, 1759516200),
(705, 34, 'Property', 3, 0, 1759516200),
(706, 40, 'Property', 1, 0, 1759516200),
(707, 62, 'Property', 1, 0, 1759516200),
(708, 61, 'Property', 3, 0, 1759516200),
(709, 63, 'Property', 4, 0, 1759516200),
(710, 59, 'Property', 1, 0, 1759516200),
(711, 55, 'Property', 3, 0, 1759516200),
(712, 58, 'Property', 1, 0, 1759516200),
(713, 60, 'Property', 3, 0, 1759516200),
(714, 66, 'Property', 4, 0, 1759516200),
(715, 54, 'Property', 1, 0, 1759516200),
(716, 57, 'Property', 2, 0, 1759602600),
(717, 66, 'Property', 2, 0, 1759602600),
(718, 58, 'Property', 3, 0, 1759602600),
(719, 54, 'Property', 2, 0, 1759602600),
(720, 61, 'Property', 1, 0, 1759602600),
(721, 55, 'Property', 2, 0, 1759602600),
(722, 65, 'Property', 2, 0, 1759602600),
(723, 63, 'Property', 2, 0, 1759602600),
(724, 64, 'Property', 2, 0, 1759602600),
(725, 62, 'Property', 2, 0, 1759602600),
(726, 59, 'Property', 3, 0, 1759602600),
(727, 60, 'Property', 1, 0, 1759602600),
(728, 65, 'Property', 10, 0, 1759689000),
(729, 66, 'Property', 3, 0, 1759689000),
(730, 61, 'Property', 1, 0, 1759689000),
(731, 63, 'Property', 2, 0, 1759689000),
(732, 54, 'Property', 6, 0, 1759689000),
(733, 64, 'Property', 2, 0, 1759689000),
(734, 60, 'Property', 1, 0, 1759689000),
(735, 58, 'Property', 1, 0, 1759689000),
(736, 59, 'Property', 1, 0, 1759689000),
(737, 66, 'Property', 15, 0, 1759775400);

-- --------------------------------------------------------

--
-- Table structure for table `property`
--

CREATE TABLE `property` (
  `id` int(10) UNSIGNED NOT NULL,
  `property_expired_on` timestamp NULL DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `location_id` int(11) DEFAULT NULL,
  `city_id` bigint(20) UNSIGNED DEFAULT NULL,
  `youtube_link` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `latitude` varchar(255) DEFAULT NULL,
  `longitude` varchar(255) DEFAULT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `bedrooms` varchar(255) DEFAULT NULL,
  `bathrooms` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `units` int(11) DEFAULT NULL,
  `furnishing` varchar(255) DEFAULT NULL,
  `amenities` varchar(255) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `verified` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `floor_plan_image` varchar(255) DEFAULT NULL,
  `brochure` varchar(255) DEFAULT NULL,
  `featured` int(11) NOT NULL DEFAULT 0,
  `status` int(11) NOT NULL DEFAULT 1,
  `approval_status` varchar(20) NOT NULL DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property`
--

INSERT INTO `property` (`id`, `property_expired_on`, `user_id`, `type_id`, `location_id`, `city_id`, `youtube_link`, `title`, `slug`, `description`, `phone`, `address`, `latitude`, `longitude`, `purpose`, `bedrooms`, `bathrooms`, `area`, `units`, `furnishing`, `amenities`, `price`, `verified`, `image`, `floor_plan_image`, `brochure`, `featured`, `status`, `approval_status`, `rejection_reason`, `approved_at`, `created_at`, `updated_at`) VALUES
(18, NULL, 1, 2, 3, NULL, NULL, 'Naveen Towers', 'naveen-towers', '<p>Naveen TowersNavin Towers is an unmatched Residential property located in,Rajkot.&nbsp;</p>', '9898989898', 'Bhagwatipara, Rajkot', '12.879584', '80.167114', 'Sale', '3', '4', '1200 Sq-ft', NULL, 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance lobby, CCTV Camera, Kids play area', 800000, 'YES', 'upload/80851939.jpg', 'upload/80851939.jpg', NULL, 0, 0, 'approved', NULL, '2025-09-22 08:14:34', '2025-08-30 11:02:47', '2025-08-30 11:02:47'),
(19, NULL, 1, 1, 4, NULL, NULL, 'Vertillas', 'vertillas', '<p>One of the most preferred destination for people working in IT/ITeSsector.Metro Connectivity to boost real estate demand.</p>', '9898989898', 'Kharadi, Pune', '13.114422', '80.224414', 'Rent', '3', '5', '1200 Sqft', NULL, 'Furnished', 'Lift, Security, Gymnasium, Grand Entrance lobby, CCTV Camera, Kids play area, Mediation area, Lawn', 11000000, 'YES', 'upload/80752443.jpg', 'upload/80752443.jpg', NULL, 0, 0, 'approved', NULL, '2025-09-28 10:51:07', '2025-08-30 11:02:50', '2025-08-30 11:02:50'),
(33, NULL, 1, 2, 2, NULL, NULL, 'Flat/Apartment', 'flatapartment', '<p>Ghanteshwer is a mid segment locality situated in Rajkot. The pincode of this locality is 360006. This locality is near Dharam Nagar, 150 Feet Ring Road and Madhapar.&nbsp;</p>', '9898989898', 'Raiya Road, Rajkot', '13.091851', '80.195888', 'Rent', '3', '4', '1200 Sq-ft', NULL, 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance, lobby, CCTV Camera, Kids play area', 500000, 'NO', 'upload/images (7).jpg', 'upload/images (11).jpg', NULL, 0, 0, 'approved', NULL, '2025-09-28 10:52:50', '2025-08-30 11:02:54', '2025-08-30 11:02:54'),
(34, NULL, 1, 2, 2, NULL, NULL, 'Madhav Flat', 'madhav-flat', '<p>Madhav Flat, Near Alap Green City, Raiya Road, Rajkot, Gujarat</p>', '9898989898', 'Near Alap Green City, Raiya Road, Rajkot', '12.779661', '80.213670', 'Sale', '2', '2', '950 Sq-ft', NULL, 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance, lobby, CCTV Camera, Kids play area', 550000, 'NO', 'upload/80420131.jpg', 'upload/80420131.jpg', NULL, 0, 0, 'approved', NULL, '2025-09-28 10:53:21', '2025-08-30 11:03:02', '2025-08-30 11:03:02'),
(35, NULL, 1, 2, 5, NULL, NULL, 'Adarsh Dream', 'adarsh-dream', '<p>Adarsh Dream 1 Jivraj Park Ambika Township Mavdi Rajkot, Mavdi, Rajkot, Gujarat</p>', '9898989898', 'Mavdi, Rajkot', '13.164071', '80.140092', 'Rent', '2', '3', '950 Sq-ft', NULL, 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance, lobby, CCTV Camera, Kids play area', 400000, 'NO', 'upload/images (9).jpg', 'upload/images (9).jpg', NULL, 0, 0, 'approved', NULL, '2025-09-28 10:54:08', '2025-08-30 11:03:05', '2025-08-30 11:03:05'),
(36, NULL, 1, 4, 2, NULL, NULL, 'Plot For Sale', 'plot-for-sale', '<p>It is close to mavdi main road fly over bridge on mavdi main road.</p>', '9898989898', 'Nana Mava Road, Rajkot', '12.941661', '79.939282', 'Rent', '1', '1', '1500 Sq-ft', NULL, 'Unfurnished', 'Security, Grand Entrance, lobby, CCTV Camera', 880000, 'NO', 'upload/download.jpg', 'upload/images (6).jpg', NULL, 0, 0, 'approved', NULL, '2025-09-28 10:55:19', '2025-08-30 11:03:09', '2025-08-30 11:03:09'),
(37, NULL, 1, 4, 3, NULL, NULL, 'Industries Plot', 'industries-plot', '<p>Plot no. 27, Street No. 6, Kalawad Road, Nandanvan societyRajkot, Gujarat, Kalawad Road, Rajkot, Gujarat</p>', '9898989898', 'Kalawad Road, Rajkot', '12.870715', '79.999593', 'Sale', '1', '1', '1200 Sqft', NULL, 'Unfurnished', '', 500000, 'NO', 'upload/images (6).jpg', 'upload/images (7).jpg', NULL, 0, 0, 'approved', NULL, '2025-09-28 10:56:06', '2025-08-30 11:03:12', '2025-08-30 11:03:12'),
(38, NULL, 1, 5, 3, NULL, NULL, 'Agricultural Land', 'agricultural-land', '<p>Jamnagar Road, Rajkot, Gujarat</p>', '9898989898', 'Jamnagar Road, Rajkot,', '13.122949', '80.149416', 'Sale', '2', '1', '1500 Sq-ft', NULL, 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance, lobby, CCTV Camera, Kids play area', 780000, 'NO', 'upload/Swarna_Bhoomi_1.jpeg', 'upload/Swarna_Bhoomi_1.jpeg', NULL, 0, 0, 'approved', NULL, '2025-09-28 10:57:48', '2025-08-30 11:03:18', '2025-08-30 11:03:18'),
(39, NULL, 1, 6, 5, NULL, NULL, 'Office Space', 'office-space', '<p>Ashish Complex, Sardarnagar Main Road, Sardar Nagar, Rajkot, Gujarat</p>', '9898989898', 'Raiya Road, Rajkot', '13.110577', '80.209304', 'Rent', '2', '1', '950 Sq-ft', NULL, 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance, lobby, CCTV Camera, Kids play area', 4000000, 'NO', 'upload/images (7).jpg', 'upload/images (6).jpg', NULL, 0, 0, 'approved', NULL, '2025-09-28 10:58:58', '2025-08-30 11:03:23', '2025-08-30 11:03:23'),
(40, NULL, 1, 6, 4, NULL, NULL, 'Office  in Mill Pura', 'office-in-mill-pura', '<p>150 Ring Road The SPire Building, Mill Pura, Rajkot, Gujarat</p>', '9898989898', 'Mill Pura, Rajkot', '22.278070', '70.765960', 'Sale', '1', '1', '950 Sq-ft', NULL, 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance, lobby, CCTV Camera', 300000, 'NO', 'upload/download (2).jpg', 'upload/download.jpg', NULL, 0, 0, 'approved', NULL, '2025-08-30 11:03:27', '2025-08-30 11:03:27', '2025-08-30 11:03:27'),
(41, NULL, 1, 7, 2, NULL, NULL, '3 BHK Villa', '3-bhk-villa', '<div class=\\\"mb-ldp__more-dtl__list--value\\\">Madhav ashrey railnagar -2., Rail Nagar, Rajkot, Gujarat</div>\r\n<div class=\\\"mb-ldp__more-dtl__list--value\\\">Close to newly constructed AIIMS - Rajkot</div>', '9898989898', 'Rail Nagar, Rajkot', '22.278070', '70.765960', 'Sale', '3', '3', '1200 Sq-ft', NULL, 'Unfurnished', 'Security, Gymnasium, Grand Entrance, CCTV Camera', 500000, 'NO', 'upload/80114201.jpg', 'upload/80114201.jpg', NULL, 0, 0, 'approved', NULL, '2025-08-30 11:03:31', '2025-08-30 11:03:31', '2025-08-30 11:03:31'),
(42, NULL, 1, 7, 3, NULL, NULL, '4 BHK Bungalow', '4-bhk-bungalow', '<ul>\r\n<li class=\\\"mb-ldp__more-dtl__list--value\\\" style=\\\"list-style-type: none;\\\">\r\n<ul data-start=\\\"304\\\" data-end=\\\"666\\\">\r\n<li data-start=\\\"449\\\" data-end=\\\"490\\\">\r\n<p data-start=\\\"451\\\" data-end=\\\"490\\\">📏 Built-up Area: [e.g., 1,500 sq.ft]</p>\r\n</li>\r\n<li data-start=\\\"491\\\" data-end=\\\"543\\\">\r\n<p data-start=\\\"493\\\" data-end=\\\"543\\\">🌿 Land Area: [if applicable, e.g., 2,400 sq.ft]</p>\r\n</li>\r\n<li data-start=\\\"544\\\" data-end=\\\"574\\\">\r\n<p data-start=\\\"546\\\" data-end=\\\"574\\\">🛏 Bedrooms: [e.g., 3 BHK]</p>\r\n</li>\r\n<li data-start=\\\"575\\\" data-end=\\\"622\\\">\r\n<p data-start=\\\"577\\\" data-end=\\\"622\\\">🚿 Bathrooms: [e.g., 3 attached + 1 common]</p>\r\n</li>\r\n<li data-start=\\\"623\\\" data-end=\\\"666\\\">\r\n<p data-start=\\\"625\\\" data-end=\\\"666\\\">🚗 Parking: [e.g., Covered car parking]</p>\r\n</li>\r\n</ul>\r\n<p data-start=\\\"1128\\\" data-end=\\\"1225\\\">&nbsp;</p>\r\n</li>\r\n</ul>', '9898989898', 'Chennai', '13.170088', '80.155038', 'Rent', '2', '4', '1200 Sq-ft', NULL, 'Unfurnished', 'Security, Gymnasium, Grand Entrance, lobby, CCTV Camera, Kids play area', 9000000, 'NO', 'upload/download (2).jpg', 'upload/download (2).jpg', NULL, 0, 0, 'approved', NULL, '2025-09-28 11:21:44', '2025-09-06 08:51:59', '2025-09-06 08:51:59'),
(54, '2025-12-31 18:30:00', 11, 1, 2, 4, NULL, 'SKI PROPERTIES', 'ski-properties', '<p><span data-teams=\\\"true\\\">LUXURY APARTMENTS Brought to life amidst the serene setting of Pallavaram As a fast emerging place, Pallavarm is socially well developed and offers proximity advantages to numerous IT companies &amp; manufacturing Industries, airport, Metro station, Railway station, Bus stops, schools, colleges and hospitals making it the preffered residential destination for everyone.<br /><br />Our dedicated professionals have meticulously designed and carefully developing luxury living infused with the best of facilities, ensuring the highest standard of quality in every aspect of the project. With our commitment and pursuit of excellence, Mother\\\'s Square Apartments offers the most exquisite life style and comfort at an affordable pricing</span></p>', '6547865434', 'Plot no 8, D.no: 39B, Maariamman koil street, Issa pallavaram, Chennai 600043.', '12.965358', '80.144931', 'Sale', '1 Bed, 2Bed, 3Bed', 'up to 3', 'Starting from 546 & up to 1371 sq.ft', 16, 'Semi-Furnished', 'Balcony,Alarm System,Garden,Gym,Playground,Swimming Pool,CCTV,Elevator,Terrace,Fire Safety', 9500000, 'YES', 'upload/types/Property Image.png', 'upload/First & Second Floor Plan.png', 'upload/brochures/1758875460_6hBIv77e.pdf', 0, 1, 'approved', NULL, '2025-09-26 08:31:01', NULL, NULL),
(55, NULL, 14, 1, 2, 19, NULL, 'SAPTHAGIRIYAM APARTMENTS', 'sapthagiriyam-apartments', '<p>This property offers a modern and comfortable living space with quality construction. The living room and bedrooms come with vitrified tile flooring, teakwood doors, and UPVC windows with mosquito nets and safety grills. Walls are neatly finished with smooth paint.</p>\r\n<p>The kitchen is designed with a granite countertop, stainless steel sink, and storage cupboards, along with provisions for essential appliances. Bathrooms feature anti-skid tiles, branded fittings, and space for a geyser and exhaust fan.</p>\r\n<p>Balconies have non-skid flooring, safety railings, and provision for a washing machine. Common areas include a spacious staircase with marble finishing and a branded automatic lift.</p>\r\n<p>The property ensures reliable power with a three-phase connection, modular switches, and generator backup. Overall, it combines elegant finishes with practical features for comfortable everyday living.</p>', '6753459871', 'PLOT NO: C, MUTHUVELAR STREET, NEW PERUNGALATHUR, CHENNAI - 600063', '12.926017', '80.113609', 'Sale', '2 & 3 BEDROOM', 'UPTO 2', NULL, NULL, 'Unfurnished', 'LIVING ROOM,BEDROOM,KITCHEN,BATHROOMS,BALCONY', 8000000, 'YES', 'upload/Screenshot 2025-09-27 at 13.00.31.png', NULL, 'upload/brochures/1758960368_zQnQx7N8.pdf', 0, 1, 'approved', NULL, '2025-10-04 07:31:14', NULL, NULL),
(57, NULL, 14, 1, 2, 21, NULL, 'KARTHIKEYAM APARTMENTS', 'karthikeyam-apartments', '<p>This property offers a modern and comfortable living space with quality construction. The living room and bedrooms come with vitrified tile flooring, teakwood doors, and UPVC windows with mosquito nets and safety grills. Walls are neatly finished with smooth paint.</p>\r\n<p>The kitchen is designed with a granite countertop, stainless steel sink, and storage cupboards, along with provisions for essential appliances. Bathrooms feature anti-skid tiles, branded fittings, and space for a geyser and exhaust fan.</p>\r\n<p>Balconies have non-skid flooring, safety railings, and provision for a washing machine. Common areas include a spacious staircase with marble finishing and a branded automatic lift.</p>\r\n<p>The property ensures reliable power with a three-phase connection, modular switches, and generator backup. Overall, it combines elegant finishes with practical features for comfortable everyday living.</p>', NULL, 'Plot No: 6A, Bharathi Avenue Extension, New Perungalathur, Chennai – 600 063', '13.061252', '80.262147', 'Sale', NULL, NULL, NULL, NULL, 'Unfurnished', 'wardrobes provision,A/C points,stainless steel sink,storage cupboards,green marble', 8000000, 'NO', 'upload/Capture1.PNG', 'upload/Capture2.PNG', NULL, 0, 1, 'approved', NULL, '2025-10-04 07:02:41', NULL, NULL),
(58, NULL, 14, 1, 2, 33, NULL, 'VAIBHAVAM APARTMENTS –BLOCK 1', 'vaibhavam-apartments-block-1', '<p data-start=\\\"2440\\\" data-end=\\\"2607\\\"><strong data-start=\\\"2440\\\" data-end=\\\"2474\\\">Vaibhavam Apartments &ndash; Block 1</strong> by Gandhimathi Constructions is a premium residential project located at <strong data-start=\\\"2548\\\" data-end=\\\"2604\\\">Manikandan Street, Peerkankaranai, Chennai &ndash; 600 063</strong>.</p>\r\n<p data-start=\\\"2609\\\" data-end=\\\"2979\\\">This project offers well-designed 2 &amp; 3 BHK apartments with high-quality finishes including <strong data-start=\\\"2701\\\" data-end=\\\"2840\\\">Teakwood main doors, vitrified tile flooring, UPVC windows with mosquito nets, modular kitchens, and branded bathroom fittings (Jaquar)</strong>. The apartments feature <strong data-start=\\\"2865\\\" data-end=\\\"2976\\\">spacious living areas, modern electrical provisions, balconies with SS railings, and a fully automatic lift</strong>.</p>\r\n<p data-start=\\\"2981\\\" data-end=\\\"3241\\\">Residents benefit from <strong data-start=\\\"3004\\\" data-end=\\\"3089\\\">3-phase EB supply, DG backup, and well-finished corridors with granite staircases</strong>. The project is strategically located with excellent connectivity to key areas of Chennai, ensuring convenience for families and professionals alike.</p>', NULL, 'Plot No. 1, Manikandan Street, Peerkankaranai, Chennai – 600 063.', '13.047372', '80.248238', 'Sale', NULL, NULL, NULL, NULL, 'Unfurnished', 'Lift,Power backup,Car parking,Modular kitchen,Vitrified tile flooring,Teakwood main doors,Granite staircase with SS handrail', 8000000, 'NO', 'upload/Capture1.PNG', 'upload/Capture3.PNG', NULL, 0, 1, 'approved', NULL, '2025-10-04 07:00:51', NULL, NULL),
(59, NULL, 14, 1, 2, 19, NULL, 'SATHYAM APARTMENT', 'sathyam-apartment', '<p>This property offers a modern and comfortable living space with quality construction. The living room and bedrooms come with vitrified tile flooring, teakwood doors, and UPVC windows with mosquito nets and safety grills. Walls are neatly finished with smooth paint.</p>\r\n<p>The kitchen is designed with a granite countertop, stainless steel sink, and storage cupboards, along with provisions for essential appliances. Bathrooms feature anti-skid tiles, branded fittings, and space for a geyser and exhaust fan.</p>\r\n<p>Balconies have non-skid flooring, safety railings, and provision for a washing machine. Common areas include a spacious staircase with marble finishing and a branded automatic lift.</p>\r\n<p>The property ensures reliable power with a three-phase connection, modular switches, and generator backup. Overall, it combines elegant finishes with practical features for comfortable everyday living.</p>', '876478965', 'PLOT NO: 8A, VISHNU NAGAR, NEW PERUNGALATHUR, CHENNAI - 600 063', '13.059287', '80.207294', 'Sale', '3 & 2 BED ROOM', 'UP TO 2', '1023', NULL, 'Unfurnished', 'LIVING ROOM,KITCHEN,BALCONY,BATHROOM', 8000000, 'NO', 'upload/Screenshot 2025-09-27 at 14.20.53.png', 'upload/Screenshot 2025-09-27 at 14.22.42.png', NULL, 0, 1, 'approved', NULL, '2025-10-04 06:59:07', NULL, NULL),
(60, NULL, 15, 5, 2, 5, NULL, 'BGR KINGS GARDEN', 'bgr-kings-garden', '<p>BGR King\\\'s Garden is a prestigious villa plots project developed by BGR Developers.<br />King\\\'s Garden is strategically located on the main road that connects ottiyambakkam and semmancheri (OMR).<br />The projects embodies 24 exclusive villa plots starting from 1178 Sq.ft, an optimum site to build your dream home, that lasts for generations.<br />The project is surrounded by renowned schools, colleges, healthcare and numerous entertainment hubs.</p>', '7654362764', '1st Cross St, V.G.P Dr. Vimala Nagar, Medavakkam, Chennai - 600100', '13.089511', '80.253753', 'Sale', NULL, NULL, NULL, NULL, 'Unfurnished', 'Grand Entrance,On Main Road,Elevated & Flood Proof,Gated community', 5000000, 'NO', 'upload/IMG-20250927-WA0007.jpg', 'upload/Screenshot 2025-09-27 at 16.30.20.png', 'upload/brochures/1758972910_XedWyb4u.pdf', 0, 1, 'approved', NULL, '2025-09-28 10:54:48', NULL, NULL),
(61, NULL, 17, 1, 2, 5, NULL, 'VASIYAM PRIDE', 'vasiyam-pride', '<ul>\r\n<li>100m from Narayana e-techno school.</li>\r\n<li>200m from Born Scholars Matric. school.</li>\r\n<li>1km from Vels Global school.</li>\r\n<li>2kms from Sairam LeoMuthu Public school</li>\r\n<li>0.5 km from Babu Nagar Bus Stop</li>\r\n<li>0.75 km from Velachery Main Road.</li>\r\n<li>1km from upcoming Medavakkam Metro Station.</li>\r\n<li>3km from Sholinganallur ELCOT.</li>\r\n<li>Sweet potable ground water.</li>\r\n</ul>', '8939684848', 'Plot no 12, Krishnaveni Nagar, Medavakkam, Chennai-100.', '12.923089', '80.187912', 'Sale', '3', '23', '1325 sq feet', NULL, 'Furnished', 'Dining Area,CCTV,Car parking,Lift,Air Conditioned,Wall tiles upto ceiling,Modular kitchen,Interior work,keyless entry lock', 13200000, 'YES', 'upload/Screenshot 2025-09-27 175146.png', 'upload/Screenshot 2025-09-27 175321.png', 'upload/brochures/1758976387_IAyXlpew.pdf', 0, 1, 'approved', NULL, '2025-09-28 05:21:54', NULL, NULL),
(62, NULL, 17, 1, 2, 1, NULL, '2BHK VASIYAM ZIGMA', '2bhk-vasiyam-zigma', '<ul>\r\n<li>CMDA approved layout.</li>\r\n<li>30 feet paved road.</li>\r\n<li>Near to Jaya Nagar bus stop.</li>\r\n<li>Near to park, banks and shopping area.</li>\r\n<li>CCTV surveillance.</li>\r\n<li>Common area lighting power back up.</li>\r\n<li>Very well designed as per vastu.</li>\r\n<li>Good ventilation.</li>\r\n<li>Good source of ground water.</li>\r\n<li>ISI branded products.</li>\r\n<li>Housing Loans through SBI, IDBI,</li>\r\n<li>LICHFL and TATA CAPITAL.</li>\r\n</ul>', '8939 68 48 48', 'Plot no 29, Venus Colony,  Sithalapakk', '12.888966', '80.187994', 'Sale', '2', '2', '965 sq feet', NULL, 'Furnished', 'Car parking,Tree planting,Lift,24/7 Security,Security room,Covered car parking,CCTV,power backup', 6442785, 'YES', 'upload/Screenshot 2025-09-27 184343.png', 'upload/Screenshot 2025-09-27 184438.png', 'upload/brochures/1758979506_cDyDc2U0.pdf', 0, 1, 'approved', NULL, '2025-09-28 09:24:15', NULL, NULL),
(63, NULL, 18, 1, 2, 23, NULL, 'RAJA ORCHIDS', 'raja-orchids', '', NULL, 'No. 40, 4th Main Road, Srinivasa Nagar, Chromepet, Chennai- 600044', '12.949624', '80.135528', 'Sale', '3', '2', '1350', NULL, 'Unfurnished', 'Genset,CCTV,Lift,Cool roof tiles,Rain water harvesting,Lobby entrance smart lock', 800000, 'YES', 'upload/b0e69287-0e13-494b-b000-eb76a534cdc0.jfif', 'upload/8e90c52a-10b3-491e-9a49-a3f8b344b776.jfif', 'upload/brochures/1759036909_7nrdFG32.pdf', 0, 1, 'approved', NULL, '2025-10-06 08:46:21', NULL, NULL),
(64, NULL, 17, 1, 2, 26, NULL, '3BHK VASIYAM ZIGMA', '3bhk-vasiyam-zigma', '<ul>\r\n<li>CMDA approved layout.</li>\r\n<li>30 feet paved road.</li>\r\n<li>Near to Jaya Nagar bus stop.</li>\r\n<li>Near to park, banks and shopping area.</li>\r\n<li>CCTV surveillance.</li>\r\n<li>Common area lighting power back up.</li>\r\n<li>Very well designed as per vastu.</li>\r\n<li>Good ventilation.</li>\r\n<li>Good source of ground water.</li>\r\n<li>ISI branded products.</li>\r\n<li>Housing Loans through SBI, IDBI,</li>\r\n<li>LICHFL and TATA CAPITAL.</li>\r\n</ul>', '8939684848', 'Plot no 29, Venus Colony,  Sithalapakkam', '12.888809', '80.188547', 'Sale', '3', '2', '1110', NULL, 'Furnished', 'CCTV,Dining Area,Lift,Power backup,Tree planting,Car parking,Covered car parking', 7355525, 'YES', 'upload/Screenshot 2025-09-27 184343.png', 'upload/Screenshot 2025-09-27 184438.png', 'upload/brochures/1759039527_qLHVC3NG.pdf', 0, 1, 'approved', NULL, '2025-09-28 09:23:20', NULL, NULL),
(65, NULL, 11, 1, 2, 12, NULL, 'SAI KRISHNA ELITE', 'sai-krishna-elite', '<p>LUXURY APARTMENTS Brought to life amidst the serene setting of Sholinganallur.<br />As a fast emerging place, sholinganallur is socially well developed and offers<br />proximity advantages to numerous IT companies &amp; manufacturing Industries,<br />airport, Metro station, Railway station, Bus stops, schools, colleges and hospitals<br />making it the preffered residential destination for everyone.<br />Our dedicated professionals have meticulously designed and carefully developed<br />luxury living infused with the best of facilities, ensuring the highest standard of<br />quality in every aspect of the project.With our commitment and pursuit of excellence,<br />SAI KRISHNA ELITE Apartments offers the most exquisite life style and comfort at an<br />affordable pricing.</p>', NULL, 'PLOT NO 96, CLASSIC RETREAT, SHOLINGANALLUR, CHENNAI - 600119', '12.922548', '80.145103', 'Sale', '2', '2', NULL, 19, 'Unfurnished', 'Smart Switches,Work From Home Office Space,Lift,. RO Water Purifier In Kitchen,Power Back Up,CCTV,. Video Door phone,Smart Lock,Gas Sensor', 7200000, 'NO', 'upload/WhatsApp Image 2025-09-28 at 15.10.38.jpeg', 'upload/Capture 5.PNG', 'upload/brochures/1759054139_LKdA6JBi.pdf', 0, 1, 'approved', NULL, '2025-09-28 10:12:54', NULL, NULL),
(66, NULL, 14, 1, 2, 26, NULL, '2BHK -3BHK  APPARTMENTS', '2bhk-3bhk-appartments', '', NULL, 'PLOT. NO : 2 ,TK  CHINDAMBARANAR STREET , PEERKANKARANAI,CHENNAI - 600063', '12.904083', '80.099811', 'Sale', '2,3', '2', '791,1074,1042,821', 10, 'Furnished', 'CCTV,Lift,24/7 Security,Car parking,Power backup,Clinic Area,Association Room', 8000000, 'YES', 'upload/YAMUNAM.jpg', 'upload/250928-162137.png', 'upload/brochures/1759056784_7sKR01yg.pdf', 0, 1, 'approved', NULL, '2025-10-07 10:18:26', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `property_gallery`
--

CREATE TABLE `property_gallery` (
  `id` int(10) UNSIGNED NOT NULL,
  `post_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_gallery`
--

INSERT INTO `property_gallery` (`id`, `post_id`, `image`) VALUES
(40, 18, 'upload/placeholder_img.jpg'),
(41, 18, 'upload/placeholder_img.jpg'),
(42, 18, 'upload/placeholder_img.jpg'),
(43, 19, 'upload/placeholder_img.jpg'),
(44, 19, 'upload/placeholder_img.jpg'),
(45, 19, 'upload/placeholder_img.jpg'),
(46, 19, 'upload/placeholder_img.jpg'),
(47, 19, 'upload/placeholder_img.jpg'),
(77, 33, 'upload/placeholder_img.jpg'),
(78, 33, 'upload/placeholder_img.jpg'),
(79, 33, 'upload/placeholder_img.jpg'),
(80, 34, 'upload/placeholder_img.jpg'),
(81, 34, 'upload/placeholder_img.jpg'),
(82, 35, 'upload/placeholder_img.jpg'),
(83, 35, 'upload/placeholder_img.jpg'),
(84, 36, 'upload/placeholder_img.jpg'),
(85, 36, 'upload/placeholder_img.jpg'),
(86, 37, 'upload/placeholder_img.jpg'),
(87, 37, 'upload/placeholder_img.jpg'),
(88, 37, 'upload/placeholder_img.jpg'),
(89, 37, 'upload/placeholder_img.jpg'),
(90, 38, 'upload/placeholder_img.jpg'),
(91, 38, 'upload/placeholder_img.jpg'),
(92, 39, 'upload/placeholder_img.jpg'),
(93, 39, 'upload/placeholder_img.jpg'),
(94, 40, 'upload/placeholder_img.jpg'),
(95, 40, 'upload/placeholder_img.jpg'),
(96, 41, 'upload/placeholder_img.jpg'),
(97, 41, 'upload/placeholder_img.jpg'),
(99, 42, 'upload/placeholder_img.jpg'),
(100, 42, 'upload/placeholder_img.jpg'),
(101, 42, 'upload/placeholder_img.jpg'),
(102, 42, 'upload/placeholder_img.jpg'),
(121, 41, 'upload/images (3).jpg'),
(122, 40, 'upload/images (5).jpg'),
(123, 40, 'upload/images (2).jpg'),
(124, 39, 'upload/images (2).jpg'),
(125, 39, 'upload/images (6).jpg'),
(126, 39, 'upload/images (5).jpg'),
(128, 37, 'upload/images (5).jpg'),
(129, 36, 'upload/images (11).jpg'),
(130, 35, 'upload/images (5).jpg'),
(132, 33, 'upload/images.jpg'),
(144, 41, 'upload/80114201.jpg'),
(146, 34, 'upload/80420131.jpg'),
(147, 19, 'upload/80752443.jpg'),
(148, 18, 'upload/80851939.jpg'),
(156, 42, 'upload/download (2).jpg'),
(157, 38, 'upload/Swarna_Bhoomi_1.jpeg'),
(162, 58, 'upload/Capture3.PNG'),
(163, 61, 'upload/Screenshot 2025-09-27 175730.png'),
(164, 61, 'upload/Screenshot 2025-09-27 175653.png'),
(165, 62, 'upload/Screenshot 2025-09-27 184600.png'),
(167, 62, 'upload/250927-184945.png'),
(168, 64, 'upload/250928-113027.png'),
(170, 64, 'upload/250928-113124.png');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `post_type` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL,
  `date` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `user_id`, `post_id`, `post_type`, `message`, `date`) VALUES
(1, 5, 42, 'Property', 'test', 1755773035);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('4AiWVUGO1p43uSJ96BXlSk47JGgE8kvyNo2SNnGy', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNmdveThQNlpIRzlsaG93YmlSVnM4MzlEcVlBaVE3REhTOVRucDBDZSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1759905927),
('AOlJtUuq9f3VHEe3b0ypOP3H1JJbmxsgVfHHswpR', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTVpoVGZnbFhlMFZOalRoZTdoY0dnR1FDd29TUjhmTnRRZE4yem5CNiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1759908506),
('aUsWRYiW0CvHjHNl1BgsECJ00YzK9706vTSGqYi3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZU9tc1YyZXFaTlNqYlBDb2o4MzdVYzNqaHBLNjBHaGpyY2oxVEd1dSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1759905198);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `site_name` varchar(255) NOT NULL,
  `site_description` varchar(255) DEFAULT NULL,
  `site_keywords` varchar(255) DEFAULT NULL,
  `site_logo` varchar(255) NOT NULL,
  `site_favicon` varchar(255) NOT NULL,
  `site_email` varchar(255) NOT NULL,
  `site_header_code` text DEFAULT NULL,
  `site_footer_code` text DEFAULT NULL,
  `site_copyright` varchar(255) DEFAULT NULL,
  `styling` varchar(255) NOT NULL DEFAULT 'stylesheet_one',
  `time_zone` varchar(255) NOT NULL DEFAULT 'UTC',
  `default_language` varchar(255) NOT NULL DEFAULT 'en',
  `currency_code` varchar(255) NOT NULL DEFAULT 'USD',
  `admin_logo` varchar(255) DEFAULT NULL,
  `app_name` varchar(255) NOT NULL,
  `app_email` varchar(255) NOT NULL,
  `app_logo` varchar(255) NOT NULL,
  `app_company` varchar(255) DEFAULT NULL,
  `app_website` varchar(255) DEFAULT NULL,
  `app_contact` varchar(255) DEFAULT NULL,
  `app_version` varchar(255) DEFAULT NULL,
  `smtp_host` varchar(255) DEFAULT NULL,
  `smtp_port` varchar(255) DEFAULT NULL,
  `smtp_email` varchar(255) DEFAULT NULL,
  `smtp_password` varchar(255) DEFAULT NULL,
  `smtp_encryption` varchar(255) DEFAULT NULL,
  `google_login` varchar(255) NOT NULL DEFAULT 'false',
  `google_client_id` varchar(255) DEFAULT NULL,
  `google_client_secret` varchar(255) DEFAULT NULL,
  `google_redirect` text DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(255) DEFAULT NULL,
  `contact_address` varchar(500) DEFAULT NULL,
  `facebook_link` varchar(255) NOT NULL,
  `twitter_link` varchar(255) DEFAULT NULL,
  `instagram_link` varchar(255) DEFAULT NULL,
  `youtube_link` varchar(255) DEFAULT NULL,
  `onesignal_app_id` varchar(255) DEFAULT NULL,
  `onesignal_rest_key` varchar(255) DEFAULT NULL,
  `app_update_hide_show` varchar(255) NOT NULL DEFAULT 'true',
  `app_update_version_code` varchar(255) DEFAULT NULL,
  `app_update_desc` varchar(255) DEFAULT NULL,
  `app_update_link` varchar(255) DEFAULT NULL,
  `app_update_cancel_option` varchar(255) NOT NULL DEFAULT 'true',
  `pagination_limit` int(11) NOT NULL DEFAULT 10,
  `latest_limit` int(11) NOT NULL DEFAULT 10,
  `envato_buyer_name` varchar(255) DEFAULT NULL,
  `envato_purchase_code` varchar(255) DEFAULT NULL,
  `app_package_name` varchar(255) DEFAULT NULL,
  `recaptcha_site_key` varchar(255) DEFAULT NULL,
  `recaptcha_secret_key` varchar(255) DEFAULT NULL,
  `recaptcha_on_login` int(11) NOT NULL DEFAULT 0,
  `recaptcha_on_signup` int(11) NOT NULL DEFAULT 0,
  `recaptcha_on_forgot_pass` int(11) NOT NULL DEFAULT 0,
  `recaptcha_on_contact_us` int(11) NOT NULL DEFAULT 0,
  `gdpr_cookie_on_off` int(11) NOT NULL DEFAULT 1,
  `gdpr_cookie_title` varchar(500) DEFAULT NULL,
  `gdpr_cookie_text` text DEFAULT NULL,
  `gdpr_cookie_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `site_name`, `site_description`, `site_keywords`, `site_logo`, `site_favicon`, `site_email`, `site_header_code`, `site_footer_code`, `site_copyright`, `styling`, `time_zone`, `default_language`, `currency_code`, `admin_logo`, `app_name`, `app_email`, `app_logo`, `app_company`, `app_website`, `app_contact`, `app_version`, `smtp_host`, `smtp_port`, `smtp_email`, `smtp_password`, `smtp_encryption`, `google_login`, `google_client_id`, `google_client_secret`, `google_redirect`, `contact_email`, `contact_phone`, `contact_address`, `facebook_link`, `twitter_link`, `instagram_link`, `youtube_link`, `onesignal_app_id`, `onesignal_rest_key`, `app_update_hide_show`, `app_update_version_code`, `app_update_desc`, `app_update_link`, `app_update_cancel_option`, `pagination_limit`, `latest_limit`, `envato_buyer_name`, `envato_purchase_code`, `app_package_name`, `recaptcha_site_key`, `recaptcha_secret_key`, `recaptcha_on_login`, `recaptcha_on_signup`, `recaptcha_on_forgot_pass`, `recaptcha_on_contact_us`, `gdpr_cookie_on_off`, `gdpr_cookie_title`, `gdpr_cookie_text`, `gdpr_cookie_url`) VALUES
(1, 'Floor Locator', 'Floor Locator Real estate made simple is lightning fast and light weight PHP script. Viavi Real estate agents work with property buyers or sellers and help them to navigate a complex nature of a property market.', 'apartment for rent, bootstrap, commercial, estate listings, google maps, house, land, property agent, property script, real estate php script, rental listings, sale, Viavi real estate app', 'upload/Sitelogo23092025 -withoutbg.png', 'upload/Favicon.png', 'info@dextratechnologies.com', '', '', 'Copyright ©2025 Floor Locator. All rights reserved.', 'stylesheet_one', 'Asia/Kolkata', 'en', 'INR', 'upload/dextra-realtor-final-logo.webp', 'Real Estate', 'info@dextra.com', 'upload/app_icon2.png', 'Dextra Technologies', 'www.dextratechnologies.com', '+91 9997777522', '1.0.0', 'smtpout.secureserver.net', '465', 'info@dextratechnologies.com', 'Trickz2know@DXT', 'SSL', '0', NULL, NULL, 'https://realestate.dextragroups.com/auth/google/callback', 'reach@floorlocator.com', '9884612009', '36/62 ,13 th crosss street ,new colony chrompet -600044', 'https://facebook.com', 'https://twitter.com', 'https://instagram.com', 'https://youtube.com', NULL, NULL, 'false', '1', 'Please update new app', 'https://google.com', 'true', 10, 10, NULL, NULL, 'com.app.realestateapp', NULL, NULL, 0, 0, 0, 0, 1, 'This Website Is Using Cookies', 'We use them to give you the best experience. If you continue using our website, we\\\'ll assume that you are happy to receive all cookies on this website.', '#');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_plan`
--

CREATE TABLE `subscription_plan` (
  `id` int(10) UNSIGNED NOT NULL,
  `plan_name` varchar(255) NOT NULL,
  `plan_days` int(11) NOT NULL,
  `plan_duration` varchar(255) NOT NULL,
  `plan_duration_type` varchar(255) NOT NULL,
  `plan_price` decimal(11,2) NOT NULL,
  `plan_property_limit` int(11) NOT NULL,
  `plan_ads_limit` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `is_custom` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscription_plan`
--

INSERT INTO `subscription_plan` (`id`, `plan_name`, `plan_days`, `plan_duration`, `plan_duration_type`, `plan_price`, `plan_property_limit`, `plan_ads_limit`, `status`, `is_custom`) VALUES
(1, 'Free Plan', 10, '10', '1', 0.00, 1, NULL, 1, 0),
(2, 'Basic Plan', 90, '3', '30', 20000.00, 1, NULL, 1, 0),
(3, 'Premium Plan', 30, '1', '30', 50.00, 10, NULL, 0, 0),
(7, 'Custom Plan - siva #1', 10, '10', '1', 10000.00, 12, 12, 1, 1),
(8, 'Custom Plan - siva #2', 2, '2', '1', 10000.00, 12, 10, 1, 1),
(9, 'Custom Plan - prashanth #4', 120, '120', '1', 1000.00, 1, 1, 1, 1),
(10, 'Custom Plan - prashanth #5', 1000, '1000', '1', 10000.00, 4, NULL, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `transaction`
--

CREATE TABLE `transaction` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `gateway` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `payment_amount` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `payment_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `transaction_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'subscription',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `currency` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'USD',
  `original_amount` decimal(10,2) DEFAULT NULL,
  `payment_status` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'completed',
  `reference_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `payment_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `payment_date` timestamp NULL DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `transaction`
--

INSERT INTO `transaction` (`id`, `user_id`, `email`, `plan_id`, `gateway`, `payment_amount`, `payment_id`, `transaction_type`, `description`, `currency`, `original_amount`, `payment_status`, `reference_id`, `payment_details`, `payment_date`, `ip_address`, `notes`, `created_at`, `updated_at`, `date`) VALUES
(1, 3, 'siva@gmail.com', 1, 'NA', '0.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1755679428),
(2, 5, 'prasanthdextra@gmail.com', 1, 'NA', '0.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1755763672),
(3, 5, 'prasanthdextra@gmail.com', 1, 'NA', '0.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1755771036),
(4, 6, 'sabarikenathan@gmail.com', 1, 'NA', '0.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1755859708),
(5, 6, 'sabarikenathan@gmail.com', 1, 'NA', '0.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1755859748),
(6, 6, 'sabarikenathan@gmail.com', 1, 'NA', '0.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1755859781),
(7, 7, 'dhanalotus80@gmail.com', 2, 'Manual', '7777', 'cccccccc', 'subscription', 'xxxxxxxxxxxxxx', 'USD', 7777.00, 'completed', 'MANUAL_1756559236', NULL, '2025-08-30 13:07:16', '27.5.196.96', 'xxxxxx', '2025-08-30 13:07:16', '2025-08-30 13:07:16', 1756559236),
(8, 7, 'dhanalotus80@gmail.com', 2, 'Stripe', '23', 'Ea laborum pariatur', 'upgrade', 'Accusamus debitis am', 'USD', 23.00, 'pending', 'USR_7_1756559295', NULL, '2025-08-30 13:08:15', '27.5.196.96', 'Sunt beatae harum et', '2025-08-30 13:08:15', '2025-08-30 13:08:15', 1756559295),
(9, 7, 'dhanalotus80@gmail.com', 1, 'Manual', '5000', 'PAY_7_1756735188', 'subscription', 'Payment for Free Plan', 'USD', 5000.00, 'completed', 'USR_7_1756735311', NULL, '2025-09-01 14:01:51', '115.97.236.134', NULL, '2025-09-01 14:01:51', '2025-09-01 14:01:51', 1756735311),
(10, 3, 'siva.frontdev@gmail.com', 1, 'Cash', '1990.00', 'PAY_3_1756802037459', 'subscription', 'xxxxxxx', 'USD', 1990.00, 'completed', 'USR_3_1756802079', NULL, '2025-09-02 08:34:39', '27.4.152.145', 'xxxxxxxxxxx', '2025-09-02 08:34:39', '2025-09-02 08:34:39', 1756802079),
(11, 3, 'siva.frontdev@gmail.com', 7, 'Cash', '10000', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, '2025-09-12 05:06:54', NULL, NULL, '2025-09-12 05:06:54', '2025-09-12 05:06:54', 1757653614),
(12, 3, 'siva.frontdev@gmail.com', 8, 'Online', '10000.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, '2025-09-16 10:18:29', NULL, NULL, '2025-09-16 10:18:29', '2025-09-16 10:18:29', 1758017909),
(13, 3, 'siva.frontdev@gmail.com', 1, 'NA', '0.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, NULL, NULL, NULL, '2025-09-16 10:26:36', '2025-09-16 10:26:36', 1758018396),
(14, 8, 'prashanth@gmail.com', 1, 'NA', '0.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, NULL, NULL, NULL, '2025-09-16 10:28:28', '2025-09-16 10:28:28', 1758018508),
(15, 8, 'prashanth@gmail.com', 9, 'Online', '1000.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, '2025-09-16 10:33:43', NULL, NULL, '2025-09-16 10:33:43', '2025-09-16 10:33:43', 1758018823),
(16, 8, 'prashanth@gmail.com', 10, 'Online', '10000.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, '2025-09-16 10:37:39', NULL, NULL, '2025-09-16 10:37:39', '2025-09-16 10:37:39', 1758019059),
(17, 11, '9344853263@phone.auth', 1, 'NA', '0.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, NULL, NULL, NULL, '2025-09-24 14:47:04', '2025-09-24 14:47:04', 1758725224),
(18, 13, '9884612008@phone.auth', 1, 'NA', '0.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, NULL, NULL, NULL, '2025-09-26 15:35:43', '2025-09-26 15:35:43', 1758900943),
(19, 11, '9344853263@phone.auth', 1, 'NA', '0.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, NULL, NULL, NULL, '2025-09-26 21:45:10', '2025-09-26 21:45:10', 1758923110);

-- --------------------------------------------------------

--
-- Table structure for table `type`
--

CREATE TABLE `type` (
  `id` int(10) UNSIGNED NOT NULL,
  `type_name` varchar(255) NOT NULL,
  `type_slug` varchar(255) NOT NULL,
  `type_image` varchar(255) DEFAULT NULL,
  `icon` varchar(20) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `type`
--

INSERT INTO `type` (`id`, `type_name`, `type_slug`, `type_image`, `icon`, `status`) VALUES
(1, 'Apartment', 'apartment', 'upload/types/apartment.jpg', 'fa fa-building', 1),
(2, 'Commercial', 'commercial', 'upload/types/commercial.jpg', 'fa fa-briefcase', 1),
(3, 'Villa', 'villa', 'upload/types/house.jpg', 'fa fa-home', 0),
(4, 'Industrial', 'industrial', 'upload/types/industrial.jpg', 'fa fa-industry', 0),
(5, 'Land', 'land', 'upload/types/land.jpg', 'fa fa-tree', 1),
(6, 'Office', 'office', 'upload/types/office.jpg', 'fa fa-building-o', 0),
(7, 'Residential', 'residential', 'upload/types/residential.jpg', 'fa fa-home', 0),
(8, 'Villa', 'villa', 'upload/download (2).jpg', 'fa fa-home', 1),
(9, 'PG', 'pg', 'upload/pg.jpg', 'fa fa-bed', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `usertype` varchar(255) DEFAULT 'User',
  `business_type` bigint(20) UNSIGNED DEFAULT NULL,
  `social_login_type` varchar(255) DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `facebook_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `user_image` varchar(255) DEFAULT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `start_date` int(11) DEFAULT NULL,
  `exp_date` int(11) DEFAULT NULL,
  `plan_amount` float(11,2) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `confirmation_code` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `session_id` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `mobile` varchar(255) DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `usertype`, `business_type`, `social_login_type`, `google_id`, `facebook_id`, `name`, `email`, `password`, `phone`, `user_image`, `plan_id`, `start_date`, `exp_date`, `plan_amount`, `status`, `confirmation_code`, `remember_token`, `session_id`, `created_at`, `updated_at`, `mobile`, `phone_verified_at`) VALUES
(1, 'Admin', 1, NULL, NULL, NULL, 'Dextra Technologies', 'admin@admin.com', '$2y$12$2sNGts3XlhqNNMEvSOf4b.JGb6F8BZDcG12e.KjZI1SZ6IKWJ1D2C', '9227777522', NULL, NULL, NULL, NULL, NULL, 1, NULL, 'guGeBrzDfXhAKfImcEKYHx7rAZQJ2hfJzFoo6uprF6n0tEcM5kY8QEofTELG', 'iXL5Efee1FhfiXQzxPTe2PzEfFqU3seM3b6TzvU7', '2020-03-09 21:16:45', '2025-09-16 07:32:41', NULL, NULL),
(2, 'Admin', 2, NULL, NULL, NULL, 'Admin', 'admin@example.com', '$2y$12$KhFXvk1m9oUnyMFUl/Yxyep06epcKNq1C761dxcVpwPG6PoS/XsMi', NULL, 'admin-aca58c4b003e78b2be5b993849655993-b.jpg', NULL, NULL, NULL, NULL, 1, NULL, 'MVaY1XtHkdxGiPNRLXvS4j7mzZxYlJaUjFkrYdx7d4UrOVK6927gy1nBxSUS', NULL, '2025-08-20 02:51:31', '2025-10-04 08:02:09', NULL, NULL),
(3, 'User', 3, NULL, NULL, NULL, 'siva', 'siva.frontdev@gmail.com', '$2y$12$wUGwQsLlo9S422ZV72IoWe/N.QKG1i9O2Kf0ZrxAA4ksoJAzmg3zC', '09344853263', NULL, 1, 1757961000, 1758825000, 0.00, 1, NULL, NULL, NULL, '2025-08-20 03:10:06', '2025-09-16 10:26:36', NULL, NULL),
(4, 'User', 1, NULL, NULL, NULL, 'Yogesh', 'yogeshdextra@gmail.com', '$2y$12$2mjc3XpLfaovKleLoK23YuL7TS9AWIUwgg7XnVv.rBHNG9a8ASQO6', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '6L4ggY6udkloqvseLA2CsdejrhbhV0Xu6HQoTyErt4xKBdZxz9oxvmGxmt4T', NULL, '2025-08-21 08:06:20', '2025-09-16 07:32:53', NULL, NULL),
(5, 'User', 2, NULL, NULL, NULL, 'prasanth', 'prasanthdextra@gmail.com', '$2y$12$D1KPG/8Yy5FFu9xjpblkJ.qU9yq94wZ0puM4xVLa/1BSyRFdKJmxK', NULL, NULL, 1, 1755714600, 1756578600, 0.00, 1, NULL, 'lGQNOETm628tHAa2iaplqPGtD9BUsi5TXS15i6f3wNSHJaABva6O8IbgxvSj', NULL, '2025-08-21 08:06:47', '2025-09-16 07:32:57', NULL, NULL),
(6, 'User', 3, NULL, NULL, NULL, 'sabarinathan', 'sabarikenathan@gmail.com', '$2y$12$qNJkwFvee5ksLCXv7S0UjuW8Cyq4K36AWsxv/yaYC6h2znJV8GQ3e', NULL, NULL, 1, 1755801000, 1756665000, 0.00, 1, NULL, NULL, NULL, '2025-08-22 10:47:13', '2025-09-16 07:33:01', NULL, NULL),
(7, 'User', 1, NULL, NULL, NULL, 'Dhanabal', 'dhanalotus80@gmail.com', '$2y$12$UFp7.Q90iJcB/GziBamidOjW6PjQpF3eCjAi0yu/2Ij7ccrOb98XO', NULL, NULL, 1, NULL, 1757961000, NULL, 1, NULL, 'nueczPPH2Rp5nqZ9enCHfoTkvzLUZybaxzBBGGyfAwr1wmWHd7Ui3rKqkkm9', NULL, '2025-08-29 23:30:12', '2025-09-16 07:33:05', NULL, NULL),
(8, 'User', NULL, NULL, NULL, NULL, 'prashanth', 'prashanth@gmail.com', '$2y$12$YbeX/f8xqS3/j9W.pmQcEuQwLhuL7SSaI1YSN8u5m1T4P7OdHnx9W', NULL, NULL, 10, 1757961000, 1844361000, 10000.00, 1, NULL, NULL, NULL, '2025-09-16 10:27:49', '2025-09-16 10:37:39', NULL, NULL),
(9, 'User', NULL, NULL, NULL, NULL, 'muthukumar an', 'an.muthukumar27@gmail.com', '$2y$12$ac.MyHLl.Q3siv6165sYdujRPhosPxkHtu7NKgLalxaNtsyxF4Mti', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, '2025-09-23 15:38:09', '2025-09-23 15:38:09', NULL, NULL),
(10, 'User', NULL, NULL, NULL, NULL, 'anmk', 'haswinramachandran@gmail.com', '$2y$12$Lk29nj4GDsf.mXMQuw.Ts.upxWy4afsIVJ4mX28wXdHTSDmjx78si', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, '2025-09-23 15:51:15', '2025-09-23 15:51:15', NULL, NULL),
(11, 'User', 2, NULL, NULL, NULL, 'SKI PROPERTIES', '9344853263@phone.auth', '$2y$12$Nxqcc6n2WQ2s7ICAkmAKTeT6Z4/xxvXno/zEMNzP1PxQu4RRwbTWC', '9344853263', NULL, 1, 1758911400, NULL, 0.00, 1, NULL, NULL, NULL, '2025-09-24 14:46:05', '2025-09-26 21:45:10', NULL, '2025-09-24 14:46:05'),
(12, 'User', 2, NULL, NULL, NULL, 'Prasanth V', '9003129784@phone.auth', '$2y$12$S9aDW7pWvZEzHHmYi7WC7.b/0VkDVxGAvxBuPz3zZSqaHHUVf5N2y', '9003129784', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, '2025-09-26 12:43:32', '2025-09-26 12:43:32', NULL, '2025-09-26 12:43:32'),
(13, 'User', 2, NULL, NULL, NULL, 'MuthuKumar', '9884612008@phone.auth', '$2y$12$YIMhwn8TH7fafBuLMa.xZ.y/CVv9cvf4obXD1L3ReIedFlUP5QYBq', '9884612008', NULL, 1, 1758825000, NULL, 0.00, 1, NULL, NULL, NULL, '2025-09-26 15:25:55', '2025-09-26 15:35:43', NULL, '2025-09-26 15:25:55'),
(14, 'User', 2, NULL, NULL, NULL, 'GANTHIMATHI CONSTRUCTIONS', NULL, NULL, '9344853263', NULL, 1, NULL, 1759775400, NULL, 1, NULL, NULL, NULL, '2025-09-27 07:25:35', '2025-09-27 07:25:35', NULL, NULL),
(15, 'User', 2, NULL, NULL, NULL, 'BGR GARDENS', NULL, NULL, '7695839512', NULL, 1, NULL, 1759775400, NULL, 1, NULL, NULL, NULL, '2025-09-27 10:36:34', '2025-09-27 10:36:34', NULL, NULL),
(16, 'User', 1, NULL, NULL, NULL, 'INTECH PROMOTORS', NULL, NULL, '9444070725', NULL, 1, NULL, 1759775400, NULL, 1, NULL, NULL, NULL, '2025-09-27 11:23:11', '2025-09-27 11:23:11', NULL, NULL),
(17, 'User', 2, NULL, NULL, NULL, 'VASIYAM  HOMES', 'sales@vasiyamhomes.com', '$2y$12$EtY6xtrITXPya30nDQpo3eq/X2zO1yQBdHwNoXhus0ZiGc6XnoExu', '7352473876', NULL, 1, NULL, 1759775400, NULL, 1, NULL, NULL, NULL, '2025-09-27 11:54:06', '2025-09-27 11:54:06', NULL, NULL),
(18, 'User', 2, NULL, NULL, NULL, 'Rajaa Builders', NULL, NULL, '9841050457', NULL, 1, NULL, 1759861800, NULL, 1, NULL, NULL, NULL, '2025-09-28 05:04:25', '2025-09-28 05:04:25', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `web_advertisements`
--

CREATE TABLE `web_advertisements` (
  `id` int(11) NOT NULL,
  `page` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `redirect_url` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `cost` decimal(12,2) NOT NULL,
  `status` tinyint(4) NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `location_id` varchar(255) NOT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `views` bigint(20) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `web_advertisements`
--

INSERT INTO `web_advertisements` (`id`, `page`, `position`, `name`, `user_id`, `image_path`, `redirect_url`, `description`, `cost`, `status`, `starts_at`, `ends_at`, `location_id`, `lat`, `lng`, `views`, `created_at`, `updated_at`) VALUES
(3, 'home', 'top', 'Home Top Ad', 1, 'site_assets/images/advertisement/banner_1758901268_68d6b414116b7.png', 'https://floorlocator.com/properties/adarsh-dream/35', NULL, 12500000.00, 1, '2025-09-11 10:08:00', '2025-09-30 13:38:00', '2', 13.0826800, 0.0000000, 0, '2025-09-11 08:11:47', '2025-09-26 15:41:09'),
(5, 'home', 'left', 'Dream House', 2, 'site_assets/images/advertisement/banner_1758189728_68cbd8a067fce.jpg', 'https://floorlocator.com/properties/4-bhk-bungalow/42', 'Dream House  For You', 10000.00, 1, '2025-09-17 17:13:00', '2025-10-17 17:13:00', '2', 13.0846850, 80.2113460, 1046, '2025-09-17 11:44:04', '2025-10-08 07:28:23'),
(6, 'home', 'right', 'Modren Home For Sale', 2, 'site_assets/images/advertisement/banner_1758877677_68d657ede28c4.jpg', 'https://floorlocator.com/properties/3-bhk/55', 'Modren Home For Sale', 10000.00, 1, '2025-09-26 13:28:00', '2025-11-26 13:28:00', '2', 13.0814660, 80.2757230, 1044, '2025-09-26 07:58:35', '2025-10-08 07:28:23'),
(7, 'home', 'bottom', 'Villa On Sale', 2, 'site_assets/images/advertisement/banner_1758877702_68d65806cccf2.jpg', 'https://floorlocator.com/properties/3-bhk/55', 'Test', 20000.00, 1, '2025-09-26 13:32:00', '2025-10-26 13:32:00', '2', 13.0685080, 80.2722840, 1040, '2025-09-26 08:03:21', '2025-10-08 07:28:24');

-- --------------------------------------------------------

--
-- Table structure for table `web_banner_ads`
--

CREATE TABLE `web_banner_ads` (
  `id` int(10) UNSIGNED NOT NULL,
  `home_top` text DEFAULT NULL,
  `home_side_one` varchar(255) DEFAULT NULL,
  `home_side_two` varchar(255) DEFAULT NULL,
  `home_bottom` text DEFAULT NULL,
  `list_top` text DEFAULT NULL,
  `list_bottom` text DEFAULT NULL,
  `details_top` text DEFAULT NULL,
  `details_bottom` text DEFAULT NULL,
  `other_page_top` text DEFAULT NULL,
  `other_page_bottom` text DEFAULT NULL,
  `sidebar` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `web_banner_ads`
--

INSERT INTO `web_banner_ads` (`id`, `home_top`, `home_side_one`, `home_side_two`, `home_bottom`, `list_top`, `list_bottom`, `details_top`, `details_bottom`, `other_page_top`, `other_page_bottom`, `sidebar`) VALUES
(1, '<a href=\\\"https://realestate.dextragroups.com/\\\"><img src=\\\"https://realestate.dextragroups.com/site_assets/images/advertisement/top.jpg\" /></a>', '<a href=\\\"https://realestate.dextragroups.com/\\\"><img src=\\\"https://realestate.dextragroups.com/site_assets/images/advertisement/side-one.jpg\" /></a>', '<a href=\\\"https://realestate.dextragroups.com/\\\"><img src=\\\"https://realestate.dextragroups.com/site_assets/images/advertisement/side-two.jpg\" /></a>', '<a href=\\\"https://realestate.dextragroups.com/\\\"><img src=\\\"https://realestate.dextragroups.com/site_assets/images/advertisement/bottom.jpg\" /></a>', '', '<a href=\\\"https://realestate.dextragroups.com/\\\"><img src=\\\"https://realestate.dextragroups.com/site_assets/images/advertisement/bottom.jpg\" /></a>', '', NULL, '', '', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `analytics`
--
ALTER TABLE `analytics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `app_ads`
--
ALTER TABLE `app_ads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `business_types`
--
ALTER TABLE `business_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`id`),
  ADD KEY `city_location_id_index` (`location_id`);

--
-- Indexes for table `custom_plan_requests`
--
ALTER TABLE `custom_plan_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `custom_plan_requests_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `favourite`
--
ALTER TABLE `favourite`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `location`
--
ALTER TABLE `location`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meetings`
--
ALTER TABLE `meetings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `meetings_property_id_foreign` (`property_id`),
  ADD KEY `meetings_user_id_foreign` (`user_id`),
  ADD KEY `meetings_agent_id_foreign` (`agent_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `password_resets_email_index` (`email`),
  ADD KEY `password_resets_token_index` (`token`);

--
-- Indexes for table `payment_gateway`
--
ALTER TABLE `payment_gateway`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `post_properties`
--
ALTER TABLE `post_properties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post_views`
--
ALTER TABLE `post_views`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `property`
--
ALTER TABLE `property`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_property_user_id_type_id_location_id_status` (`user_id`,`type_id`,`location_id`,`status`);

--
-- Indexes for table `property_gallery`
--
ALTER TABLE `property_gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_gallery_post_id` (`post_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscription_plan`
--
ALTER TABLE `subscription_plan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction`
--
ALTER TABLE `transaction`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_transaction_user_id` (`user_id`);

--
-- Indexes for table `type`
--
ALTER TABLE `type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_business_type_foreign` (`business_type`);

--
-- Indexes for table `web_advertisements`
--
ALTER TABLE `web_advertisements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `web_banner_ads`
--
ALTER TABLE `web_banner_ads`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `analytics`
--
ALTER TABLE `analytics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `app_ads`
--
ALTER TABLE `app_ads`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `business_types`
--
ALTER TABLE `business_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `custom_plan_requests`
--
ALTER TABLE `custom_plan_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `favourite`
--
ALTER TABLE `favourite`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `location`
--
ALTER TABLE `location`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `meetings`
--
ALTER TABLE `meetings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payment_gateway`
--
ALTER TABLE `payment_gateway`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_properties`
--
ALTER TABLE `post_properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `post_views`
--
ALTER TABLE `post_views`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=738;

--
-- AUTO_INCREMENT for table `property`
--
ALTER TABLE `property`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `property_gallery`
--
ALTER TABLE `property_gallery`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=171;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `subscription_plan`
--
ALTER TABLE `subscription_plan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `transaction`
--
ALTER TABLE `transaction`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `type`
--
ALTER TABLE `type`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `web_advertisements`
--
ALTER TABLE `web_advertisements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `web_banner_ads`
--
ALTER TABLE `web_banner_ads`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `custom_plan_requests`
--
ALTER TABLE `custom_plan_requests`
  ADD CONSTRAINT `custom_plan_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meetings`
--
ALTER TABLE `meetings`
  ADD CONSTRAINT `meetings_agent_id_foreign` FOREIGN KEY (`agent_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `meetings_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `property` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `meetings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_business_type_foreign` FOREIGN KEY (`business_type`) REFERENCES `business_types` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
