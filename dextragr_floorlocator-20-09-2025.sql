-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 20, 2025 at 11:42 AM
-- Server version: 10.11.13-MariaDB-cll-lve
-- PHP Version: 8.3.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dextragr_floorlocator`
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
(1, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/chennai1.jpg', 'https://floorlocator.com/properties/adarsh-dream/35', '{\"small_title\":\"₹ 2,000 / month\",\"main_content\":\"Condo In Tharamani\",\"bottom_content\":\"2 BD | 2.5 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2026-09-01 13:55:00', '2', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:41:29'),
(2, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/chennai2.jpg', 'https://floorlocator.com/properties/adarsh-dream/35', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Villa on Tambaram\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2026-09-01 13:55:00', '2', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:41:07'),
(3, 1, 'Luxury High-Rise Apartment', 'luxury-high-rise-apartment', 'site_assets/images/banners/chennai3.jpg', 'https://floorlocator.com/properties/adarsh-dream/36', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Commercial in OMR\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2026-09-01 13:55:00', '2', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:40:56'),
(4, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/madurai1.jpg', 'https://floorlocator.com/properties/adarsh-dream/35', '{\"small_title\":\"₹ 2,000 / month\",\"main_content\":\"Condo In Madurai\",\"bottom_content\":\"2 BD | 2.5 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2026-09-01 13:55:00', '3', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:40:48'),
(5, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/madurai2.jpg', 'https://floorlocator.com/properties/adarsh-dream/36', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Apartment on Madurai\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2026-09-01 13:55:00', '3', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:40:36'),
(6, 1, 'Luxury High-Rise Apartment', 'luxury-high-rise-apartment', 'site_assets/images/banners/madurai3.jpg', 'https://floorlocator.com/properties/adarsh-dream/36', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Commercial in Madurai\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2026-09-01 13:55:00', '3', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:40:26'),
(7, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/trichy1.jpg', 'https://floorlocator.com/properties/adarsh-dream/35', '{\"small_title\":\"₹ 2,000 / month\",\"main_content\":\"Condo In Trichy\",\"bottom_content\":\"2 BD | 2.5 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2026-09-01 13:55:00', '4', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:40:15'),
(8, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/trichy2.jpg', 'https://floorlocator.com/properties/adarsh-dream/36', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Villa on Trichy\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2026-09-01 13:55:00', '4', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:40:04'),
(9, 1, 'Luxury High-Rise Apartment', 'luxury-high-rise-apartment', 'site_assets/images/banners/trichy3.jpg', 'https://floorlocator.com/properties/adarsh-dream/36', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Commercial in Trichy\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2026-09-01 13:55:00', '4', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:39:47'),
(10, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/coimbatore1.jpg', 'https://floorlocator.com/properties/adarsh-dream/35', '{\"small_title\":\"₹ 2,000 / month\",\"main_content\":\"Condo In Coimbatore\",\"bottom_content\":\"2 BD | 2.5 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2026-09-01 13:55:00', '5', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:39:39'),
(11, 1, 'Lakeview Villa Plots', 'lakeview-villa-plots', 'site_assets/images/banners/coimbatore2.jpg', 'https://floorlocator.com/properties/adarsh-dream/36', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Villa on Coimbatore\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2026-09-01 13:55:00', '5', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:39:28'),
(12, 1, 'Luxury High-Rise Apartment', 'luxury-high-rise-apartment', 'site_assets/images/banners/coimbatore3.jpg', 'https://floorlocator.com/properties/adarsh-dream/36', '{\"small_title\":\"₹ 5,500,000\",\"main_content\":\"Commercial in Coimbatore\",\"bottom_content\":\"5 BD | 3 BA | 250.00 SQFT\"}', 12500000.00, 1, '2025-08-22 13:55:00', '2026-09-01 13:55:00', '5', 13.0826802, 80.2707184, '2025-08-23 08:25:55', '2025-09-16 05:39:15');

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
(3, 'Madurai', 1),
(4, 'Trichy', 1),
(5, 'Coimbatore', 1);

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
(1, 'About Us', 'about-us', '<h2>Welcome to Dextra Real Estate</h2>\r\n<p>Welcome to Dextra Real Estate, where we turn houses into homes and dreams into reality. This Dextra Real Estate Portal is designed to make property management and browsing a breeze, offering a robust set of features tailored to the needs of today&rsquo;s real estate market.</p>\r\n<p>At Dextra Real Estate, our unwavering commitment lies in crafting unparalleled real estate journeys. Our seasoned professionals, armed with extensive market knowledge, walk alongside you through every phase of your property endeavor. We prioritize understanding your unique aspirations, tailoring our expertise to match your vision.</p>\r\n<p>Discover your dream home effortlessly. Explore diverse properties and expert guidance for a seamless buying experience.</p>', 'upload/Swarna_Bhoomi_1.jpeg', '<h2>Discover What Sets Our Real Estate Expertise Apart</h2>\r\n<p>Welcome to Dextra Real Estate, where we turn houses into homes and dreams into reality. This Dextra Real Estate Portal is designed to make property management and browsing a breeze, offering a robust set of features tailored to the needs of today&rsquo;s real estate market.</p>\r\n<p>At Dextra Real Estate, our unwavering commitment lies in crafting unparalleled real estate journeys. Our seasoned professionals, armed with extensive market knowledge, walk alongside you through every phase of your property endeavor. We prioritize understanding your unique aspirations, tailoring our expertise to match your vision.</p>\r\n<p>Discover your dream home effortlessly. Explore diverse properties and expert guidance for a seamless buying experience.</p>', 'upload/Semi-detached house live image.jpg', 1, 'Top', NULL, NULL, NULL, NULL, 1),
(2, 'Contact Us', 'contact-us', '', NULL, NULL, NULL, 2, 'Top', '12, Area name, Lanmark, Location - pincode', '+91 999999999', 'info@example.com', '<iframe src=\\\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3692.061458662123!2d70.78399097404937!3d22.275661643790418!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959ca4119fc5f3d%3A0x79efddff6062f51f!2sVIAVIWEB!5e0!3m2!1sen!2sin!4v1721715932201!5m2!1sen!2sin\\\" width=\\\"600\\\" height=\\\"450\\\" style=\\\"border:0;\\\" allowfullscreen=\\\"\\\" loading=\\\"lazy\\\" referrerpolicy=\\\"no-referrer-when-downgrade\\\"></iframe>', 1),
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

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
(3, 'Office for Rent', 'Siva Jothi B', 'siva.frontdev@gmail.com', '9344853263', 'chennai', 'rent', 'commercial', 'office', '1757926153', 'new', '2025-09-15 08:49:13', '2025-09-15 14:19:13');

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
(8, 8, 'Property', 1, 0, 1755714600),
(9, 34, 'Property', 1, 0, 1755714600),
(10, 35, 'Property', 2, 0, 1755714600),
(11, 37, 'Property', 1, 0, 1755714600),
(12, 33, 'Property', 1, 0, 1755714600),
(13, 14, 'Property', 1, 0, 1755714600),
(14, 18, 'Property', 1, 0, 1755714600),
(15, 7, 'Property', 1, 0, 1755714600),
(16, 2, 'Property', 1, 0, 1755714600),
(17, 19, 'Property', 2, 0, 1755714600),
(18, 6, 'Property', 1, 0, 1755714600),
(19, 11, 'Property', 1, 0, 1755714600),
(20, 16, 'Property', 1, 0, 1755714600),
(21, 15, 'Property', 1, 0, 1755714600),
(22, 13, 'Property', 1, 0, 1755714600),
(23, 17, 'Property', 1, 0, 1755714600),
(24, 12, 'Property', 1, 0, 1755714600),
(25, 9, 'Property', 1, 0, 1755714600),
(26, 50, 'Property', 2, 0, 1755714600),
(27, 49, 'Property', 1, 0, 1755714600),
(28, 6, 'Property', 1, 0, 1755801000),
(29, 49, 'Property', 4, 0, 1755801000),
(30, 16, 'Property', 1, 0, 1755801000),
(31, 41, 'Property', 2, 0, 1755801000),
(32, 40, 'Property', 2, 0, 1755801000),
(33, 7, 'Property', 1, 0, 1755801000),
(34, 37, 'Property', 2, 0, 1755801000),
(35, 42, 'Property', 2, 0, 1755801000),
(36, 36, 'Property', 2, 0, 1755801000),
(37, 8, 'Property', 1, 0, 1755801000),
(38, 38, 'Property', 2, 0, 1755801000),
(39, 14, 'Property', 2, 0, 1755801000),
(40, 33, 'Property', 1, 0, 1755801000),
(41, 17, 'Property', 1, 0, 1755801000),
(42, 15, 'Property', 1, 0, 1755801000),
(43, 18, 'Property', 2, 0, 1755801000),
(44, 35, 'Property', 2, 0, 1755801000),
(45, 9, 'Property', 2, 0, 1755801000),
(46, 11, 'Property', 1, 0, 1755801000),
(47, 34, 'Property', 1, 0, 1755801000),
(48, 12, 'Property', 2, 0, 1755801000),
(49, 2, 'Property', 1, 0, 1755801000),
(50, 50, 'Property', 2, 0, 1755801000),
(51, 39, 'Property', 1, 0, 1755801000),
(52, 41, 'Property', 3, 0, 1755887400),
(53, 6, 'Property', 3, 0, 1755887400),
(54, 50, 'Property', 2, 0, 1755887400),
(55, 33, 'Property', 3, 0, 1755887400),
(56, 49, 'Property', 2, 0, 1755887400),
(57, 19, 'Property', 3, 0, 1755887400),
(58, 42, 'Property', 2, 0, 1755887400),
(59, 34, 'Property', 3, 0, 1755887400),
(60, 8, 'Property', 3, 0, 1755887400),
(61, 17, 'Property', 3, 0, 1755887400),
(62, 36, 'Property', 2, 0, 1755887400),
(63, 38, 'Property', 2, 0, 1755887400),
(64, 18, 'Property', 2, 0, 1755887400),
(65, 40, 'Property', 2, 0, 1755887400),
(66, 2, 'Property', 3, 0, 1755887400),
(67, 9, 'Property', 2, 0, 1755887400),
(68, 11, 'Property', 3, 0, 1755887400),
(69, 39, 'Property', 2, 0, 1755887400),
(70, 35, 'Property', 11, 0, 1755887400),
(71, 7, 'Property', 3, 0, 1755887400),
(72, 13, 'Property', 3, 0, 1755887400),
(73, 15, 'Property', 3, 0, 1755887400),
(74, 16, 'Property', 3, 0, 1755887400),
(75, 37, 'Property', 2, 0, 1755887400),
(76, 14, 'Property', 2, 0, 1755887400),
(77, 12, 'Property', 2, 0, 1755887400),
(78, 49, 'Property', 1, 0, 1755973800),
(79, 6, 'Property', 1, 0, 1755973800),
(80, 40, 'Property', 1, 0, 1755973800),
(81, 16, 'Property', 1, 0, 1755973800),
(82, 41, 'Property', 1, 0, 1755973800),
(83, 8, 'Property', 1, 0, 1755973800),
(84, 38, 'Property', 1, 0, 1755973800),
(85, 7, 'Property', 1, 0, 1755973800),
(86, 37, 'Property', 1, 0, 1755973800),
(87, 14, 'Property', 1, 0, 1755973800),
(88, 33, 'Property', 1, 0, 1755973800),
(89, 13, 'Property', 1, 0, 1755973800),
(90, 15, 'Property', 1, 0, 1755973800),
(91, 17, 'Property', 1, 0, 1755973800),
(92, 34, 'Property', 1, 0, 1755973800),
(93, 39, 'Property', 1, 0, 1755973800),
(94, 11, 'Property', 1, 0, 1755973800),
(95, 35, 'Property', 1, 0, 1755973800),
(96, 12, 'Property', 1, 0, 1755973800),
(97, 18, 'Property', 1, 0, 1755973800),
(98, 36, 'Property', 1, 0, 1755973800),
(99, 9, 'Property', 1, 0, 1755973800),
(100, 2, 'Property', 1, 0, 1755973800),
(101, 19, 'Property', 1, 0, 1755973800),
(102, 50, 'Property', 1, 0, 1755973800),
(103, 35, 'Property', 17, 0, 1756146600),
(104, 40, 'Property', 2, 0, 1756146600),
(105, 37, 'Property', 1, 0, 1756146600),
(106, 42, 'Property', 2, 0, 1756146600),
(107, 36, 'Property', 1, 0, 1756146600),
(108, 37, 'Property', 2, 0, 1756233000),
(109, 17, 'Property', 2, 0, 1756233000),
(110, 18, 'Property', 2, 0, 1756233000),
(111, 16, 'Property', 2, 0, 1756233000),
(112, 36, 'Property', 2, 0, 1756233000),
(113, 11, 'Property', 2, 0, 1756233000),
(114, 19, 'Property', 2, 0, 1756233000),
(115, 35, 'Property', 1, 0, 1756233000),
(116, 6, 'Property', 2, 0, 1756233000),
(117, 33, 'Property', 2, 0, 1756233000),
(118, 8, 'Property', 1, 0, 1756233000),
(119, 15, 'Property', 1, 0, 1756233000),
(120, 34, 'Property', 1, 0, 1756233000),
(121, 11, 'Property', 3, 0, 1756319400),
(122, 35, 'Property', 4, 0, 1756319400),
(123, 36, 'Property', 1, 0, 1756319400),
(124, 41, 'Property', 1, 0, 1756405800),
(125, 8, 'Property', 1, 0, 1756405800),
(126, 35, 'Property', 3, 0, 1756405800),
(127, 38, 'Property', 1, 0, 1756405800),
(128, 15, 'Property', 1, 0, 1756405800),
(129, 13, 'Property', 1, 0, 1756405800),
(130, 34, 'Property', 2, 0, 1756405800),
(131, 40, 'Property', 1, 0, 1756405800),
(132, 39, 'Property', 1, 0, 1756405800),
(133, 9, 'Property', 1, 0, 1756405800),
(134, 14, 'Property', 1, 0, 1756405800),
(135, 2, 'Property', 1, 0, 1756405800),
(136, 7, 'Property', 1, 0, 1756405800),
(137, 12, 'Property', 1, 0, 1756405800),
(138, 36, 'Property', 1, 0, 1756405800),
(139, 50, 'Property', 1, 0, 1756405800),
(140, 42, 'Property', 2, 0, 1756405800),
(141, 49, 'Property', 1, 0, 1756405800),
(142, 57, 'Property', 2, 0, 1756405800),
(143, 56, 'Property', 1, 0, 1756405800),
(144, 53, 'Property', 1, 0, 1756405800),
(145, 54, 'Property', 1, 0, 1756405800),
(146, 55, 'Property', 1, 0, 1756405800),
(147, 33, 'Property', 1, 0, 1756405800),
(148, 6, 'Property', 1, 0, 1756492200),
(149, 19, 'Property', 1, 0, 1756492200),
(150, 35, 'Property', 7, 0, 1756492200),
(151, 36, 'Property', 1, 0, 1756492200),
(152, 11, 'Property', 1, 0, 1756492200),
(153, 37, 'Property', 1, 0, 1756492200),
(154, 15, 'Property', 1, 0, 1756492200),
(155, 17, 'Property', 1, 0, 1756492200),
(156, 34, 'Property', 1, 0, 1756492200),
(157, 18, 'Property', 1, 0, 1756492200),
(158, 16, 'Property', 1, 0, 1756492200),
(159, 35, 'Property', 1, 0, 1756578600),
(160, 37, 'Property', 2, 0, 1756578600),
(161, 40, 'Property', 2, 0, 1756578600),
(162, 42, 'Property', 1, 0, 1756578600),
(163, 50, 'Property', 2, 0, 1756665000),
(164, 33, 'Property', 1, 0, 1756665000),
(165, 38, 'Property', 1, 0, 1756665000),
(166, 41, 'Property', 1, 0, 1756665000),
(167, 42, 'Property', 2, 0, 1756665000),
(168, 14, 'Property', 1, 0, 1756665000),
(169, 34, 'Property', 1, 0, 1756665000),
(170, 36, 'Property', 4, 0, 1756665000),
(171, 39, 'Property', 1, 0, 1756665000),
(172, 35, 'Property', 1, 0, 1756665000),
(173, 40, 'Property', 2, 0, 1756665000),
(174, 8, 'Property', 1, 0, 1756665000),
(175, 12, 'Property', 1, 0, 1756665000),
(176, 13, 'Property', 1, 0, 1756665000),
(177, 36, 'Property', 1, 0, 1756751400),
(178, 40, 'Property', 5, 0, 1756751400),
(179, 42, 'Property', 4, 0, 1756751400),
(180, 34, 'Property', 1, 0, 1756751400),
(181, 38, 'Property', 1, 0, 1756751400),
(182, 12, 'Property', 1, 0, 1756751400),
(183, 2, 'Property', 1, 0, 1756751400),
(184, 42, 'Property', 1, 0, 1756837800),
(185, 8, 'Property', 1, 0, 1756837800),
(186, 7, 'Property', 1, 0, 1756837800),
(187, 35, 'Property', 2, 0, 1756837800),
(188, 33, 'Property', 1, 0, 1756837800),
(189, 12, 'Property', 1, 0, 1756837800),
(190, 37, 'Property', 2, 0, 1756837800),
(191, 36, 'Property', 2, 0, 1756837800),
(192, 18, 'Property', 1, 0, 1756837800),
(193, 9, 'Property', 1, 0, 1756837800),
(194, 11, 'Property', 1, 0, 1756837800),
(195, 40, 'Property', 1, 0, 1756837800),
(196, 41, 'Property', 1, 0, 1756837800),
(197, 39, 'Property', 1, 0, 1756837800),
(198, 38, 'Property', 1, 0, 1756837800),
(199, 11, 'Property', 1, 0, 1756924200),
(200, 12, 'Property', 1, 0, 1756924200),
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
(213, 7, 'Property', 1, 0, 1756924200),
(214, 2, 'Property', 1, 0, 1756924200),
(215, 14, 'Property', 1, 0, 1756924200),
(216, 9, 'Property', 1, 0, 1756924200),
(217, 16, 'Property', 1, 0, 1756924200),
(218, 17, 'Property', 1, 0, 1756924200),
(219, 13, 'Property', 1, 0, 1756924200),
(220, 15, 'Property', 1, 0, 1756924200),
(221, 8, 'Property', 1, 0, 1756924200),
(222, 6, 'Property', 1, 0, 1756924200),
(223, 19, 'Property', 1, 0, 1757010600),
(224, 9, 'Property', 1, 0, 1757010600),
(225, 2, 'Property', 1, 0, 1757010600),
(226, 15, 'Property', 3, 0, 1757010600),
(227, 13, 'Property', 2, 0, 1757010600),
(228, 41, 'Property', 5, 0, 1757010600),
(229, 38, 'Property', 3, 0, 1757010600),
(230, 35, 'Property', 5, 0, 1757010600),
(231, 17, 'Property', 1, 0, 1757010600),
(232, 16, 'Property', 3, 0, 1757010600),
(233, 8, 'Property', 1, 0, 1757010600),
(234, 39, 'Property', 2, 0, 1757010600),
(235, 33, 'Property', 2, 0, 1757010600),
(236, 36, 'Property', 7, 0, 1757010600),
(237, 37, 'Property', 4, 0, 1757010600),
(238, 42, 'Property', 6, 0, 1757010600),
(239, 11, 'Property', 2, 0, 1757010600),
(240, 34, 'Property', 4, 0, 1757010600),
(241, 40, 'Property', 4, 0, 1757010600),
(242, 12, 'Property', 1, 0, 1757010600),
(243, 51, 'Property', 6, 0, 1757010600),
(244, 7, 'Property', 1, 0, 1757010600),
(245, 6, 'Property', 1, 0, 1757010600),
(246, 14, 'Property', 1, 0, 1757010600),
(247, 35, 'Property', 2, 0, 1757097000),
(248, 51, 'Property', 4, 0, 1757097000),
(249, 36, 'Property', 7, 0, 1757097000),
(250, 17, 'Property', 2, 0, 1757097000),
(251, 38, 'Property', 7, 0, 1757097000),
(252, 42, 'Property', 9, 0, 1757097000),
(253, 7, 'Property', 1, 0, 1757097000),
(254, 2, 'Property', 1, 0, 1757097000),
(255, 37, 'Property', 1, 0, 1757097000),
(256, 9, 'Property', 1, 0, 1757097000),
(257, 38, 'Property', 1, 0, 1757183400),
(258, 51, 'Property', 1, 0, 1757183400),
(259, 34, 'Property', 1, 0, 1757183400),
(260, 38, 'Property', 1, 0, 1757269800),
(261, 36, 'Property', 1, 0, 1757269800),
(262, 40, 'Property', 1, 0, 1757269800),
(263, 38, 'Property', 2, 0, 1757356200),
(264, 8, 'Property', 1, 0, 1757356200),
(265, 35, 'Property', 2, 0, 1757356200),
(266, 17, 'Property', 1, 0, 1757356200),
(267, 51, 'Property', 2, 0, 1757356200),
(268, 41, 'Property', 2, 0, 1757442600),
(269, 38, 'Property', 2, 0, 1757442600),
(270, 8, 'Property', 1, 0, 1757442600),
(271, 39, 'Property', 1, 0, 1757442600),
(272, 36, 'Property', 4, 0, 1757442600),
(273, 40, 'Property', 1, 0, 1757442600),
(274, 33, 'Property', 2, 0, 1757442600),
(275, 34, 'Property', 1, 0, 1757442600),
(276, 51, 'Property', 1, 0, 1757442600),
(277, 42, 'Property', 2, 0, 1757442600),
(278, 15, 'Property', 2, 0, 1757442600),
(279, 35, 'Property', 1, 0, 1757442600),
(280, 19, 'Property', 2, 0, 1757529000),
(281, 8, 'Property', 4, 0, 1757529000),
(282, 13, 'Property', 2, 0, 1757529000),
(283, 18, 'Property', 2, 0, 1757529000),
(284, 14, 'Property', 2, 0, 1757529000),
(285, 17, 'Property', 2, 0, 1757529000),
(286, 35, 'Property', 1, 0, 1757529000),
(287, 51, 'Property', 1, 0, 1757529000),
(288, 36, 'Property', 2, 0, 1757529000),
(289, 41, 'Property', 3, 0, 1757529000),
(290, 35, 'Property', 2, 0, 1757615400),
(291, 6, 'Property', 4, 0, 1757615400),
(292, 8, 'Property', 1, 0, 1757615400),
(293, 37, 'Property', 1, 0, 1757615400),
(294, 38, 'Property', 1, 0, 1757615400),
(295, 34, 'Property', 1, 0, 1757615400),
(296, 36, 'Property', 1, 0, 1757701800),
(297, 40, 'Property', 2, 0, 1757701800),
(298, 9, 'Property', 1, 0, 1757701800),
(299, 34, 'Property', 1, 0, 1757788200),
(300, 36, 'Property', 1, 0, 1757788200),
(301, 39, 'Property', 2, 0, 1757874600),
(302, 34, 'Property', 5, 0, 1757874600),
(303, 51, 'Property', 2, 0, 1757874600),
(304, 42, 'Property', 1, 0, 1757874600),
(305, 38, 'Property', 1, 0, 1757874600),
(306, 36, 'Property', 5, 0, 1757874600),
(307, 35, 'Property', 6, 0, 1757874600),
(308, 41, 'Property', 1, 0, 1757874600),
(309, 33, 'Property', 1, 0, 1757874600),
(310, 36, 'Property', 18, 0, 1757961000),
(311, 35, 'Property', 22, 0, 1757961000),
(312, 34, 'Property', 7, 0, 1757961000),
(313, 8, 'Property', 2, 0, 1757961000),
(314, 42, 'Property', 8, 0, 1757961000),
(315, 37, 'Property', 6, 0, 1757961000),
(316, 38, 'Property', 7, 0, 1757961000),
(317, 51, 'Property', 8, 0, 1757961000),
(318, 41, 'Property', 7, 0, 1757961000),
(319, 40, 'Property', 10, 0, 1757961000),
(320, 39, 'Property', 7, 0, 1757961000),
(321, 6, 'Property', 2, 0, 1757961000),
(322, 14, 'Property', 1, 0, 1757961000),
(323, 33, 'Property', 1, 0, 1757961000),
(324, 19, 'Property', 1, 0, 1757961000),
(325, 18, 'Property', 1, 0, 1757961000),
(326, 9, 'Property', 1, 0, 1757961000),
(327, 2, 'Property', 1, 0, 1757961000),
(328, 15, 'Property', 1, 0, 1757961000),
(329, 7, 'Property', 1, 0, 1757961000),
(330, 16, 'Property', 1, 0, 1757961000),
(331, 11, 'Property', 1, 0, 1757961000),
(332, 12, 'Property', 1, 0, 1757961000),
(333, 17, 'Property', 1, 0, 1757961000),
(334, 13, 'Property', 1, 0, 1757961000),
(335, 39, 'Property', 4, 0, 1758047400),
(336, 34, 'Property', 3, 0, 1758047400),
(337, 40, 'Property', 4, 0, 1758047400),
(338, 19, 'Property', 2, 0, 1758047400),
(339, 37, 'Property', 3, 0, 1758047400),
(340, 51, 'Property', 7, 0, 1758047400),
(341, 15, 'Property', 2, 0, 1758047400),
(342, 42, 'Property', 5, 0, 1758047400),
(343, 35, 'Property', 3, 0, 1758047400),
(344, 41, 'Property', 5, 0, 1758047400),
(345, 11, 'Property', 2, 0, 1758047400),
(346, 6, 'Property', 2, 0, 1758047400),
(347, 18, 'Property', 3, 0, 1758047400),
(348, 9, 'Property', 2, 0, 1758047400),
(349, 8, 'Property', 2, 0, 1758047400),
(350, 17, 'Property', 2, 0, 1758047400),
(351, 12, 'Property', 2, 0, 1758047400),
(352, 16, 'Property', 2, 0, 1758047400),
(353, 14, 'Property', 3, 0, 1758047400),
(354, 13, 'Property', 2, 0, 1758047400),
(355, 2, 'Property', 3, 0, 1758047400),
(356, 33, 'Property', 3, 0, 1758047400),
(357, 38, 'Property', 2, 0, 1758047400),
(358, 7, 'Property', 2, 0, 1758047400),
(359, 36, 'Property', 3, 0, 1758047400),
(360, 40, 'Property', 1, 0, 1758133800),
(361, 41, 'Property', 1, 0, 1758133800),
(362, 51, 'Property', 1, 0, 1758133800),
(363, 12, 'Property', 2, 0, 1758133800),
(364, 9, 'Property', 2, 0, 1758133800),
(365, 37, 'Property', 1, 0, 1758133800),
(366, 42, 'Property', 4, 0, 1758133800),
(367, 36, 'Property', 1, 0, 1758133800),
(368, 35, 'Property', 3, 0, 1758133800),
(369, 39, 'Property', 1, 0, 1758133800),
(370, 6, 'Property', 2, 0, 1758133800),
(371, 17, 'Property', 3, 0, 1758133800),
(372, 11, 'Property', 2, 0, 1758133800),
(373, 19, 'Property', 2, 0, 1758133800),
(374, 13, 'Property', 2, 0, 1758133800),
(375, 18, 'Property', 1, 0, 1758133800),
(376, 33, 'Property', 1, 0, 1758133800),
(377, 2, 'Property', 2, 0, 1758133800),
(378, 38, 'Property', 1, 0, 1758133800),
(379, 14, 'Property', 1, 0, 1758133800),
(380, 8, 'Property', 1, 0, 1758133800),
(381, 15, 'Property', 1, 0, 1758133800),
(382, 16, 'Property', 1, 0, 1758133800),
(383, 7, 'Property', 2, 0, 1758133800),
(384, 34, 'Property', 1, 0, 1758133800),
(385, 41, 'Property', 3, 0, 1758220200),
(386, 38, 'Property', 2, 0, 1758220200),
(387, 2, 'Property', 3, 0, 1758220200),
(388, 51, 'Property', 3, 0, 1758220200),
(389, 6, 'Property', 1, 0, 1758220200),
(390, 8, 'Property', 3, 0, 1758220200),
(391, 15, 'Property', 3, 0, 1758220200),
(392, 13, 'Property', 1, 0, 1758220200),
(393, 33, 'Property', 2, 0, 1758220200),
(394, 17, 'Property', 1, 0, 1758220200),
(395, 16, 'Property', 2, 0, 1758220200),
(396, 34, 'Property', 2, 0, 1758220200),
(397, 42, 'Property', 2, 0, 1758220200),
(398, 40, 'Property', 3, 0, 1758220200),
(399, 35, 'Property', 2, 0, 1758220200),
(400, 7, 'Property', 2, 0, 1758220200),
(401, 18, 'Property', 2, 0, 1758220200),
(402, 37, 'Property', 1, 0, 1758220200),
(403, 39, 'Property', 1, 0, 1758220200),
(404, 9, 'Property', 1, 0, 1758220200),
(405, 12, 'Property', 1, 0, 1758220200),
(406, 11, 'Property', 2, 0, 1758220200),
(407, 19, 'Property', 2, 0, 1758220200),
(408, 13, 'Property', 1, 0, 1758306600),
(409, 17, 'Property', 1, 0, 1758306600),
(410, 16, 'Property', 1, 0, 1758306600),
(411, 12, 'Property', 1, 0, 1758306600),
(412, 14, 'Property', 2, 0, 1758306600),
(413, 42, 'Property', 1, 0, 1758306600),
(414, 38, 'Property', 1, 0, 1758306600),
(415, 36, 'Property', 2, 0, 1758306600),
(416, 37, 'Property', 1, 0, 1758306600),
(417, 39, 'Property', 1, 0, 1758306600),
(418, 34, 'Property', 1, 0, 1758306600),
(419, 41, 'Property', 1, 0, 1758306600),
(420, 40, 'Property', 1, 0, 1758306600),
(421, 51, 'Property', 1, 0, 1758306600),
(422, 35, 'Property', 1, 0, 1758306600);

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
  `furnishing` varchar(255) DEFAULT NULL,
  `amenities` varchar(255) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `verified` varchar(255) NOT NULL,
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

INSERT INTO `property` (`id`, `property_expired_on`, `user_id`, `type_id`, `location_id`, `title`, `slug`, `description`, `phone`, `address`, `latitude`, `longitude`, `purpose`, `bedrooms`, `bathrooms`, `area`, `furnishing`, `amenities`, `price`, `verified`, `image`, `floor_plan_image`, `brochure`, `featured`, `status`, `approval_status`, `rejection_reason`, `approved_at`, `created_at`, `updated_at`) VALUES
(2, NULL, 1, 3, 2, 'Retro House', 'retro-house', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Lorem ipsum dolor sit amet, consectetur adipiscing elit.Lorem ipsum dolor sit amet, consectetur adipiscing elit.&nbsp;</p>', '9236541233', 'Zeleni put 21, Croatia', '22.261270', '70.806760', 'Rent', '2', '1', '60 m2', 'Semi-Furnished', 'Parking,Balcony,Computer,Internet', 300000, 'YES', 'upload/retro.jpeg', 'upload/retro.jpeg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:04', '2025-08-30 11:02:04', '2025-08-30 11:02:04'),
(6, NULL, 1, 1, 2, '201 Folsom St Apt 18B', '201-folsom-st-apt-18b', '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>', '98789456361', '201 Folsom St Apt 18B, San Francisco, CA 94105', '37.788700', '-122.392260', 'Rent', '2', '2', '620 m2', 'Furnished', 'Air conditioning,Computer,Internet,Gardan', 700000, 'YES', 'upload/images (9).jpg', 'upload/images (9).jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:06', '2025-08-30 11:02:06', '2025-08-30 11:02:06'),
(7, NULL, 1, 3, 3, 'Semi-detached house', 'semi-detached-house', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Lorem ipsum dolor sit amet, consectetur adipiscing elit.Lorem ipsum dolor sit amet, consectetur adipiscing elit.&nbsp;</p>', '9236541233', 'KKV Hall, Rajkot', '22.285897', '70.772054', 'Sale', '1', '1', '60 m2', 'Furnished', 'Parking,Balcony,Computer,Internet', 200000, 'YES', 'upload/80752443.jpg', 'upload/80752443.jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:09', '2025-08-30 11:02:09', '2025-08-30 11:02:09'),
(8, NULL, 1, 5, 5, '9 Square', '9-square', '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\\\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>', '98789456361', 'Mayani Chock, Rajkot', '22.274074', '70.787436', 'Rent', '2', '2', '620 m2', 'Furnished', 'Air conditioning,Computer,Internet,Gardan', 500000, 'NO', 'upload/G_Square_Kshetra_1.jpg', 'upload/G_Square_Kshetra_1.jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:15', '2025-08-30 11:02:15', '2025-08-30 11:02:15'),
(9, NULL, 1, 1, 3, 'Panchtatva 3', 'panchtatva-3', '<p>Swastik Panchtatva 3, is a sprawling luxury enclave of magnificent Apartments in Rajkot, elevating the contemporary lifestyle. These Residential Apartments in Rajkot offers you the kind of life that rejuvenates you, the one that inspires you to live life to the fullest</p>', '9898989898', 'Nana Mava Road, Rajkot', '22.278070', '70.765960', 'Rent', '3', '3', '1200 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance lobby, CCTV Camera, Kids play area', 7800000, 'YES', 'upload/images (8).jpg', 'upload/images (8).jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:18', '2025-08-30 11:02:18', '2025-08-30 11:02:18'),
(11, NULL, 1, 1, 2, 'Utsav Villa', 'utsav-villa', '<p>Quick overview of Utsav VillaUtsav villa is a bunglow project in one of the most developing area of rajkot.</p>', '9898989898', 'Ghanteshwer, Rajkot', '22.278070', '70.765960', 'Sale', '2', '3', '1200 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance lobby, CCTV Camera, Kids play area', 500000, 'NO', 'upload/download (2).jpg', 'upload/download (2).jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:21', '2025-08-30 11:02:21', '2025-08-30 11:02:21'),
(12, NULL, 1, 1, 2, 'The Hills', 'the-hills', '<p>The HillsThe Hills is a spacious 4-BHK with 1-Lifestyle Room apartment project</p>', '9898989898', 'Kalawad Road, Rajkot', '22.278070', '70.765960', 'Sale', '3', '4', '1200 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance lobby, CCTV Camera, Kids play area', 400000, 'YES', 'upload/80851939.jpg', 'upload/80851939.jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:25', '2025-08-30 11:02:25', '2025-08-30 11:02:25'),
(13, NULL, 1, 1, 2, 'Alpha Mangalam', 'alpha-mangalam', '<p>Alpha MangalamALFA MANGALAM&nbsp; is an residential project in rajkot that offers ideal family homes.</p>', '9898989898', 'Nana Mava Road, Rajkot', '22.278070', '70.765960', 'Rent', '2', '4', '1200 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance lobby, CCTV Camera, Kids play area', 600000, 'NO', 'upload/80752443.jpg', 'upload/80752443.jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:29', '2025-08-30 11:02:29', '2025-08-30 11:02:29'),
(14, NULL, 1, 4, 3, 'Ratnam Glorious', 'ratnam-glorious', '<p>Ratnam GloriousRATNAM GLORIOUS is a appartment project which is been developed near morbi road.</p>', '9898989898', 'Madhapar, Rajkot', '22.278070', '70.765960', 'Sale', '3', '5', '1200 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance lobby, CCTV Camera, Kids play area', 8000000, 'NO', 'upload/80252413.jpg', 'upload/80252413.jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:33', '2025-08-30 11:02:33', '2025-08-30 11:02:33'),
(15, NULL, 1, 1, 4, 'Akshar Heights', 'akshar-heights', '<p>Akshar HeightsAKSHAR HEIGHTS is an residential project in rajkot&nbsp;</p>', '9898989898', 'Nana Mava, Rajkot', '22.278070', '70.765960', 'Rent', '4', '6', '1200 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance lobby, CCTV Camera, Kids play area', 10000000, 'NO', 'upload/80114201.jpg', 'upload/80114201.jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:35', '2025-08-30 11:02:35', '2025-08-30 11:02:35'),
(16, NULL, 1, 1, 3, 'Nilkanth Apartment', 'nilkanth-apartment', '<p>Nilkanth ApartmentNILKANTH APARTMENT is an residential project in rajkot that offers ideal family homes</p>', '9898989898', '150 Feet Ring Road, Rajkot', '22.278070', '70.765960', 'Rent', '2', '3', '1200 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance lobby, CCTV Camera, Kids play area', 4000000, 'NO', 'upload/download (2).jpg', 'upload/images (5).jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:38', '2025-08-30 11:02:38', '2025-08-30 11:02:38'),
(17, NULL, 1, 1, 3, 'Nageshwar City', 'nageshwar-city', '<p>Nageshwar CityThe Biggest Project Of Jamnagar Road \\\"\\\"NAGESHWAR CITY\\\"\\\" Welcomes You. We Build \\\"\\\"Dream Home\\\"\\\" in Your Budget.</p>', '9898989898', 'Jamnagar Road, Rajkot', '22.278070', '70.765960', 'Sale', '2', '3', '1200 Sq-ft', 'Furnished', 'Lift, Security, Gymnasium, Grand Entrance lobby, CCTV Camera, Kids play area', 5000000, 'YES', 'upload/Baashyaam_Le_Chalet_1.jpg', 'upload/Baashyaam_Le_Chalet_1.jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:44', '2025-08-30 11:02:44', '2025-08-30 11:02:44'),
(18, NULL, 1, 2, 3, 'Naveen Towers', 'naveen-towers', '<p>Naveen TowersNavin Towers is an unmatched Residential property located in,Rajkot.&nbsp;</p>', '9898989898', 'Bhagwatipara, Rajkot', '22.278070', '70.765960', 'Sale', '3', '4', '1200 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance lobby, CCTV Camera, Kids play area', 800000, 'YES', 'upload/80851939.jpg', 'upload/80851939.jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:47', '2025-08-30 11:02:47', '2025-08-30 11:02:47'),
(19, NULL, 1, 1, 4, 'Vertillas', 'vertillas', '<p>One of the most preferred destination for people working in IT/ITeSsector.Metro Connectivity to boost real estate demand.</p>', '9898989898', 'Kharadi, Pune', '22.278070', '70.765960', 'Rent', '3', '5', '1200 Sqft', 'Furnished', 'Lift, Security, Gymnasium, Grand Entrance lobby, CCTV Camera, Kids play area, Mediation area, Lawn', 11000000, 'YES', 'upload/80752443.jpg', 'upload/80752443.jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:50', '2025-08-30 11:02:50', '2025-08-30 11:02:50'),
(33, NULL, 1, 2, 2, 'Flat/Apartment', 'flatapartment', '<p>Ghanteshwer is a mid segment locality situated in Rajkot. The pincode of this locality is 360006. This locality is near Dharam Nagar, 150 Feet Ring Road and Madhapar.&nbsp;</p>', '9898989898', 'Raiya Road, Rajkot', '22.278070', '70.765960', 'Rent', '3', '4', '1200 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance, lobby, CCTV Camera, Kids play area', 500000, 'NO', 'upload/images (7).jpg', 'upload/images (11).jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:02:54', '2025-08-30 11:02:54', '2025-08-30 11:02:54'),
(34, NULL, 1, 2, 2, 'Madhav Flat', 'madhav-flat', '<p>Madhav Flat, Near Alap Green City, Raiya Road, Rajkot, Gujarat</p>', '9898989898', 'Near Alap Green City, Raiya Road, Rajkot', '22.278070', '70.765960', 'Sale', '2', '2', '950 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance, lobby, CCTV Camera, Kids play area', 550000, 'NO', 'upload/80420131.jpg', 'upload/80420131.jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:03:02', '2025-08-30 11:03:02', '2025-08-30 11:03:02'),
(35, NULL, 1, 2, 5, 'Adarsh Dream', 'adarsh-dream', '<p>Adarsh Dream 1 Jivraj Park Ambika Township Mavdi Rajkot, Mavdi, Rajkot, Gujarat</p>', '9898989898', 'Mavdi, Rajkot', '22.278070', '70.765960', 'Rent', '2', '3', '950 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance, lobby, CCTV Camera, Kids play area', 400000, 'NO', 'upload/images (9).jpg', 'upload/images (9).jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:03:05', '2025-08-30 11:03:05', '2025-08-30 11:03:05'),
(36, NULL, 1, 4, 2, 'Plot For Sale', 'plot-for-sale', '<p>It is close to mavdi main road fly over bridge on mavdi main road.</p>', '9898989898', 'Nana Mava Road, Rajkot', '22.278070', '70.765960', 'Rent', '1', '1', '1500 Sq-ft', 'Unfurnished', 'Security, Grand Entrance, lobby, CCTV Camera', 880000, 'NO', 'upload/download.jpg', 'upload/images (6).jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:03:09', '2025-08-30 11:03:09', '2025-08-30 11:03:09'),
(37, NULL, 1, 4, 3, 'Industries Plot', 'industries-plot', '<p>Plot no. 27, Street No. 6, Kalawad Road, Nandanvan societyRajkot, Gujarat, Kalawad Road, Rajkot, Gujarat</p>', '9898989898', 'Kalawad Road, Rajkot', '22.278070', '70.765960', 'Sale', '1', '1', '1200 Sqft', 'Unfurnished', '', 500000, 'NO', 'upload/images (6).jpg', 'upload/images (7).jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:03:12', '2025-08-30 11:03:12', '2025-08-30 11:03:12'),
(38, NULL, 1, 5, 3, 'Agricultural Land', 'agricultural-land', '<p>Jamnagar Road, Rajkot, Gujarat</p>', '9898989898', 'Jamnagar Road, Rajkot,', '22.278070', '70.765960', 'Sale', '2', '1', '1500 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance, lobby, CCTV Camera, Kids play area', 780000, 'NO', 'upload/Swarna_Bhoomi_1.jpeg', 'upload/Swarna_Bhoomi_1.jpeg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:03:18', '2025-08-30 11:03:18', '2025-08-30 11:03:18'),
(39, NULL, 1, 6, 5, 'Office Space', 'office-space', '<p>Ashish Complex, Sardarnagar Main Road, Sardar Nagar, Rajkot, Gujarat</p>', '9898989898', 'Raiya Road, Rajkot', '22.278070', '70.765960', 'Rent', '2', '1', '950 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance, lobby, CCTV Camera, Kids play area', 4000000, 'NO', 'upload/images (7).jpg', 'upload/images (6).jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:03:23', '2025-08-30 11:03:23', '2025-08-30 11:03:23'),
(40, NULL, 1, 6, 4, 'Office  in Mill Pura', 'office-in-mill-pura', '<p>150 Ring Road The SPire Building, Mill Pura, Rajkot, Gujarat</p>', '9898989898', 'Mill Pura, Rajkot', '22.278070', '70.765960', 'Sale', '1', '1', '950 Sq-ft', 'Unfurnished', 'Lift, Security, Gymnasium, Grand Entrance, lobby, CCTV Camera', 300000, 'NO', 'upload/download (2).jpg', 'upload/download.jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:03:27', '2025-08-30 11:03:27', '2025-08-30 11:03:27'),
(41, NULL, 1, 7, 2, '3 BHK Villa', '3-bhk-villa', '<div class=\\\"mb-ldp__more-dtl__list--value\\\">Madhav ashrey railnagar -2., Rail Nagar, Rajkot, Gujarat</div>\r\n<div class=\\\"mb-ldp__more-dtl__list--value\\\">Close to newly constructed AIIMS - Rajkot</div>', '9898989898', 'Rail Nagar, Rajkot', '22.278070', '70.765960', 'Sale', '3', '3', '1200 Sq-ft', 'Unfurnished', 'Security, Gymnasium, Grand Entrance, CCTV Camera', 500000, 'NO', 'upload/80114201.jpg', 'upload/80114201.jpg', NULL, 0, 1, 'approved', NULL, '2025-08-30 11:03:31', '2025-08-30 11:03:31', '2025-08-30 11:03:31'),
(42, NULL, 1, 7, 3, '4 BHK Bungalow', '4-bhk-bungalow', '<ul>\r\n<li class=\\\"mb-ldp__more-dtl__list--value\\\" style=\\\"list-style-type: none;\\\">\r\n<ul data-start=\\\"304\\\" data-end=\\\"666\\\">\r\n<li data-start=\\\"449\\\" data-end=\\\"490\\\">\r\n<p data-start=\\\"451\\\" data-end=\\\"490\\\">📏 Built-up Area: [e.g., 1,500 sq.ft]</p>\r\n</li>\r\n<li data-start=\\\"491\\\" data-end=\\\"543\\\">\r\n<p data-start=\\\"493\\\" data-end=\\\"543\\\">🌿 Land Area: [if applicable, e.g., 2,400 sq.ft]</p>\r\n</li>\r\n<li data-start=\\\"544\\\" data-end=\\\"574\\\">\r\n<p data-start=\\\"546\\\" data-end=\\\"574\\\">🛏 Bedrooms: [e.g., 3 BHK]</p>\r\n</li>\r\n<li data-start=\\\"575\\\" data-end=\\\"622\\\">\r\n<p data-start=\\\"577\\\" data-end=\\\"622\\\">🚿 Bathrooms: [e.g., 3 attached + 1 common]</p>\r\n</li>\r\n<li data-start=\\\"623\\\" data-end=\\\"666\\\">\r\n<p data-start=\\\"625\\\" data-end=\\\"666\\\">🚗 Parking: [e.g., Covered car parking]</p>\r\n</li>\r\n</ul>\r\n<p data-start=\\\"1128\\\" data-end=\\\"1225\\\">&nbsp;</p>\r\n</li>\r\n</ul>', '9898989898', 'Chennai', '22.278070', '70.765960', 'Rent', '2', '4', '1200 Sq-ft', 'Unfurnished', 'Security, Gymnasium, Grand Entrance, lobby, CCTV Camera, Kids play area', 9000000, 'NO', 'upload/download (2).jpg', 'upload/download (2).jpg', NULL, 0, 1, 'approved', NULL, '2025-09-06 08:51:59', '2025-09-06 08:51:59', '2025-09-06 08:51:59'),
(49, NULL, 5, 1, 2, 'dextra test', 'dextra-test', '<p>thehbjd</p>', '1234567899', 'NO 1 BALAJI NAGAR ,AKSTALAKSHMI NAGAR ,VELACHERRY\r\nNO 1 BALAJI NAGAR ,AKSTALAKSHMI NAGAR ,VELACHERRY', '12233', '3456666', 'Sale', '2', '2', 'Velachery', 'Semi-Furnished', '', 120000, 'YES', 'upload/featured-22658-9a9ab4f1a45075b5735d75c119d634a7-b.jpg', NULL, NULL, 0, 0, 'rejected', 'xxxxxxxx', NULL, '2025-09-20 05:41:44', '2025-09-20 05:41:44'),
(50, '2025-08-30 18:30:00', 3, 2, 5, 'test 2', 'test-2', '<p>asdfghjkl</p>', '09003129784', 'NO 1 BALAJI NAGAR ,AKSTALAKSHMI NAGAR ,VELACHERRYNO 1 BALAJI NAGAR ,AKSTALAKSHMI NAGAR ,VELACHERRY', '1234', '4456', 'Sale', NULL, NULL, NULL, 'Unfurnished', '', NULL, 'NO', 'upload/featured-18018-87be640bcf602ccee89990357bbccee9-b.jpg', NULL, NULL, 0, 0, 'approved', NULL, '2025-09-01 11:32:22', '2025-09-01 11:32:22', '2025-09-01 11:32:22'),
(51, '2025-09-13 18:30:00', 4, 4, 5, 'Excepteur qui volupt', 'excepteur-qui-volupt', '', '+1 (404) 405-3658', 'Sint voluptatem Bl', '12.997310', '80.211927', 'Sale', 'Sint ea velit qui ea', 'Nesciunt occaecat e', 'Cupidatat culpa ut', 'Semi-Furnished', 'Autem quasi doloribu', 92, 'YES', 'upload/Baashyaam_Le_Chalet_1.jpg', 'upload/download (1).jpg', NULL, 0, 1, 'approved', NULL, '2025-09-16 10:45:09', '2025-09-16 10:45:09', '2025-09-16 10:45:09'),
(52, NULL, 8, 1, 2, 'test', 'test', '<p>klasdlkfj</p>', '09344853263', 'Kugalur , 22/7 Vaikal Puthur Street', '22.278070', '70.765960', 'Rent', '12', '32', '12', 'Semi-Furnished', '', NULL, 'NO', 'upload/featured-6686-35f5cf7175f3f7f7fb9d59d87380aa48-b.jpg', NULL, NULL, 0, 0, 'pending', NULL, NULL, '2025-09-20 05:41:44', '2025-09-20 05:41:44'),
(53, NULL, 8, 1, 2, 'xxxx', 'xxxx', '<p>ksjhlkfad</p>', NULL, NULL, NULL, NULL, 'Rent', NULL, NULL, NULL, 'Unfurnished', '', NULL, 'NO', 'upload/featured-82303-cad246609bbb650e0df065c51d1d603d-b.jpg', NULL, NULL, 0, 0, 'pending', NULL, NULL, '2025-09-20 05:41:44', '2025-09-20 05:41:44');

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
(3, 6, 'upload/placeholder_img.jpg'),
(4, 6, 'upload/placeholder_img.jpg'),
(5, 8, 'upload/placeholder_img.jpg'),
(6, 8, 'upload/placeholder_img.jpg'),
(7, 2, 'upload/placeholder_img.jpg'),
(9, 9, 'upload/placeholder_img.jpg'),
(10, 9, 'upload/placeholder_img.jpg'),
(11, 9, 'upload/placeholder_img.jpg'),
(12, 9, 'upload/placeholder_img.jpg'),
(16, 11, 'upload/placeholder_img.jpg'),
(17, 11, 'upload/placeholder_img.jpg'),
(18, 12, 'upload/placeholder_img.jpg'),
(19, 12, 'upload/placeholder_img.jpg'),
(20, 12, 'upload/placeholder_img.jpg'),
(21, 13, 'upload/placeholder_img.jpg'),
(22, 13, 'upload/placeholder_img.jpg'),
(23, 13, 'upload/placeholder_img.jpg'),
(25, 14, 'upload/placeholder_img.jpg'),
(26, 14, 'upload/placeholder_img.jpg'),
(27, 15, 'upload/placeholder_img.jpg'),
(28, 15, 'upload/placeholder_img.jpg'),
(29, 15, 'upload/placeholder_img.jpg'),
(30, 15, 'upload/placeholder_img.jpg'),
(31, 16, 'upload/placeholder_img.jpg'),
(32, 16, 'upload/placeholder_img.jpg'),
(33, 16, 'upload/placeholder_img.jpg'),
(34, 16, 'upload/placeholder_img.jpg'),
(35, 17, 'upload/placeholder_img.jpg'),
(36, 17, 'upload/placeholder_img.jpg'),
(37, 17, 'upload/placeholder_img.jpg'),
(38, 17, 'upload/placeholder_img.jpg'),
(39, 17, 'upload/placeholder_img.jpg'),
(40, 18, 'upload/placeholder_img.jpg'),
(41, 18, 'upload/placeholder_img.jpg'),
(42, 18, 'upload/placeholder_img.jpg'),
(43, 19, 'upload/placeholder_img.jpg'),
(44, 19, 'upload/placeholder_img.jpg'),
(45, 19, 'upload/placeholder_img.jpg'),
(46, 19, 'upload/placeholder_img.jpg'),
(47, 19, 'upload/placeholder_img.jpg'),
(48, 7, 'upload/placeholder_img.jpg'),
(49, 7, 'upload/placeholder_img.jpg'),
(50, 7, 'upload/placeholder_img.jpg'),
(51, 7, 'upload/placeholder_img.jpg'),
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
(136, 16, 'upload/images (7).jpg'),
(139, 11, 'upload/download (2).jpg'),
(143, 6, 'upload/images (9).jpg'),
(144, 41, 'upload/80114201.jpg'),
(146, 34, 'upload/80420131.jpg'),
(147, 19, 'upload/80752443.jpg'),
(148, 18, 'upload/80851939.jpg'),
(149, 15, 'upload/80114201.jpg'),
(150, 14, 'upload/80252413.jpg'),
(151, 13, 'upload/80752443.jpg'),
(152, 12, 'upload/80851939.jpg'),
(153, 9, 'upload/images (8).jpg'),
(156, 42, 'upload/download (2).jpg'),
(157, 38, 'upload/Swarna_Bhoomi_1.jpeg'),
(158, 17, 'upload/Baashyaam_Le_Chalet_1.jpg'),
(159, 8, 'upload/G_Square_Kshetra_1.jpg'),
(160, 7, 'upload/80752443.jpg'),
(161, 2, 'upload/retro.jpeg');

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
('1lVQ1uUBMC3PEap8IttIomXpJRSZ8yJ19Jw9EgJA', NULL, '183.134.59.134', 'Mozilla/5.0 (Linux; U; Android 8.1.0; zh-cn; EML-AL00 Build/HUAWEIEML-AL00) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/57.0.2987.132 MQQBrowser/8.7 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicDF1aFhRdWJpODFnZzJmNFBkODJXSUhMZkFuZmxqazc2Q2ZmM0RkVCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly9mbG9vcmxvY2F0b3IuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758345490),
('2DNv4WN8q3H2lmEOOf1u8l8Dimmcy8lIcNrm8uyn', NULL, '91.134.91.17', 'Mozilla/5.0 (Ubuntu; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibFpMMjI4N21vY0FsUXUwMWF5NmVlelhoc3ZiYjZzMG90VmtlbDFNRiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjQ6Imh0dHBzOi8vZmxvb3Jsb2NhdG9yLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758346991),
('2MIDxgAvTxvHLOjxFA3iV0LcCSCPPbH42SUi5HKK', NULL, '183.134.59.134', 'Dalvik/2.1.0 (Linux; U; Android 9.0; ZTE BA520 Build/MRA58K)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWko4MDNsRktDdUJ0RFh5YzM3OGZpdkZia0ZBeGpMR3BTQlJvQUxXZCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjQ6Imh0dHBzOi8vZmxvb3Jsb2NhdG9yLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758345669),
('BGYiXdkSKVQANJ9L3hj0JUAE7WGGTaogKTbuxEY0', NULL, '91.134.91.17', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:125.0) Gecko/20100101 Firefox/125.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZTVScnhRVEdhb0dyVUU1aEJGSzhldXFqWHYyTDZKTHNkUEVUaTFXcSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDE6Imh0dHBzOi8vZmxvb3Jsb2NhdG9yLmNvbS5kZXh0cmFncm91cHMuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758346991),
('LGePvsPAr9LjFEVR1Bm11Feqgg1tkIHAwLlWiC8C', NULL, '183.134.59.134', 'Mozilla/5.0 (Linux; Android 6.0.1; OPPO R9s Build/MMB29M; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/57.0.2987.132 MQQBrowser/6.2 TBS/044204 Mobile Safari/537.36 MicroMessenger/6.6.7.1321(0x26060739) NetType/4G Language/zh_CN', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaktGT3JLWW9POFM1NHFpV2RPbTVURW1sckhIMVN3TGFTTEpiME1INyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly9mbG9vcmxvY2F0b3IuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758345408),
('NGan4DDWrImcH8Y86F5Uda9PnOZdUbsgNHxfodyV', NULL, '183.134.59.134', 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US) AppleWebKit/530.5 (KHTML, like Gecko) Chrome/2.0.173.0 Safari/530.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSnhrcFQ0NEtCRnZlNXNpRkJCR0xLdmwzZ1BQdE54YldyRFVZWXV2QSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjQ6Imh0dHBzOi8vZmxvb3Jsb2NhdG9yLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758345478),
('NxigOm296cg8HGsms3wCYK8Sub6b0MGgAzg1vfH7', NULL, '183.134.59.134', 'Dalvik/2.1.0 (Linux; U; Android 9.0; ZTE BA520 Build/MRA58K)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidWM2SEJLZHZJdklmM1BmYUtTY0k2cGZUUzlBZEtPMk9TVGdtMUNVZyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly9mbG9vcmxvY2F0b3IuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758345350),
('pMfz44juF1UHqFihJtrb4oFfblR7G1PTnREBiaUK', NULL, '183.134.59.134', 'Mozilla/4.0 (compatible; MSIE 8.0; Windows NT 5.1; pl) Opera 11.00', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYzJtVGxUSTJqOUdWMkdFZTNjSlBBYmcwV3NsNERaSFNMUk5WOXdWVSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjQ6Imh0dHBzOi8vZmxvb3Jsb2NhdG9yLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758345527),
('ToK8TVucG0OCZ3cDz5CUloWI17sbuecdfOtSm4vd', NULL, '183.134.59.134', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11) AppleWebKit/601.1.27 (KHTML, like Gecko) Chrome/47.0.2526.106 Safari/601.1.27', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSDNnemsxYWttOWduQzJEcVJVSzc5aUJxM09tYWpzWks2WmIwZGhmUSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjQ6Imh0dHBzOi8vZmxvb3Jsb2NhdG9yLmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1758345381),
('v1GGyhn0SR0582MpiASag3eik3p3C7161iqYQbSU', NULL, '183.134.59.134', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11) AppleWebKit/601.1.27 (KHTML, like Gecko) Chrome/47.0.2526.106 Safari/601.1.27', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWVVUZFh4SEJMZWFwRzRjV1hqUG1lMU1mNGh1elBjcmh6YTZTMXpadSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly9mbG9vcmxvY2F0b3IuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758345744),
('VZCyELEbqV8q7srwlF8KzkdTFN3t3liAlTwzEMxc', NULL, '183.134.59.134', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11) AppleWebKit/601.1.27 (KHTML, like Gecko) Chrome/47.0.2526.106 Safari/601.1.27', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaUxjWk9yZGJsTm81WnJQM0k5VHE2SElvaGh0OEZSZ2ZSOVJjQ3gzMCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly9mbG9vcmxvY2F0b3IuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1758345564),
('VzwBuftQWioD2OfhmJv5f1YfQuFp36U9zoXXwHvy', 3, '115.99.72.179', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiR0pYZlR2bldlTmFXOGY5cXFXOXE4Y1JobzViWGtJVEkwclVJa3dvSSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vZmxvb3Jsb2NhdG9yLmNvbS9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO30=', 1758348201);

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
(1, 'Floor Locator', 'Dextra Real estate made simple is lightning fast and light weight PHP script. Viavi Real estate agents work with property buyers or sellers and help them to navigate a complex nature of a property market.', 'apartment for rent, bootstrap, commercial, estate listings, google maps, house, land, property agent, property script, real estate php script, rental listings, sale, Viavi real estate app', 'upload/logo__1_-removebg-preview.png', 'upload/Favicon.png', 'info@dextratechnologies.com', '', '', 'Copyright ©2025 Dextra Technologies. All rights reserved.', 'stylesheet_one', 'Asia/Kolkata', 'en', 'INR', 'upload/dextra-realtor-final-logo.webp', 'Real Estate', 'info@dextra.com', 'upload/app_icon2.png', 'Dextra Technologies', 'www.dextratechnologies.com', '+91 9997777522', '1.0.0', 'smtpout.secureserver.net', '465', 'info@dextratechnologies.com', 'Trickz2know@DXT', 'SSL', '0', NULL, NULL, 'https://realestate.dextragroups.com/auth/google/callback', 'info@dextratechnologies.com', '044 4864 8848', '1st Floor, Aqua Mall, Door #1A, Plot #1, Cart Track Rd, Velachery, Chennai, Tamil Nadu 600032', 'https://facebook.com', 'https://twitter.com', 'https://instagram.com', 'https://youtube.com', NULL, NULL, 'false', '1', 'Please update new app', 'https://google.com', 'true', 10, 10, NULL, NULL, 'com.app.realestateapp', NULL, NULL, 0, 0, 0, 0, 1, 'This Website Is Using Cookies', 'We use them to give you the best experience. If you continue using our website, we\\\'ll assume that you are happy to receive all cookies on this website.', '#');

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
(1, 'Free Plan', 10, '10', '1', 0.00, 2, NULL, 1, 0),
(2, 'Basic Plan', 7, '7', '1', 10.00, 5, NULL, 1, 0),
(3, 'Premium Plan', 30, '1', '30', 50.00, 10, NULL, 1, 0),
(4, 'Platinum Plan', 365, '1', '365', 99.00, 50, NULL, 1, 0),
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
(16, 8, 'prashanth@gmail.com', 10, 'Online', '10000.00', '-', 'subscription', NULL, 'USD', NULL, 'completed', NULL, NULL, '2025-09-16 10:37:39', NULL, NULL, '2025-09-16 10:37:39', '2025-09-16 10:37:39', 1758019059);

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
(3, 'House', 'house', 'upload/types/house.jpg', 'fa fa-home', 1),
(4, 'Industrial', 'industrial', 'upload/types/industrial.jpg', 'fa fa-industry', 1),
(5, 'Land', 'land', 'upload/types/land.jpg', 'fa fa-tree', 1),
(6, 'Office', 'office', 'upload/types/office.jpg', 'fa fa-building-o', 1),
(7, 'Residential', 'residential', 'upload/types/residential.jpg', 'fa fa-home', 1);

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
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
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
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `usertype`, `business_type`, `social_login_type`, `google_id`, `facebook_id`, `name`, `email`, `password`, `phone`, `user_image`, `plan_id`, `start_date`, `exp_date`, `plan_amount`, `status`, `confirmation_code`, `remember_token`, `session_id`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 1, NULL, NULL, NULL, 'Dextra Technologies', 'admin@admin.com', '$2y$12$2sNGts3XlhqNNMEvSOf4b.JGb6F8BZDcG12e.KjZI1SZ6IKWJ1D2C', '9227777522', NULL, NULL, NULL, NULL, NULL, 1, NULL, 'guGeBrzDfXhAKfImcEKYHx7rAZQJ2hfJzFoo6uprF6n0tEcM5kY8QEofTELG', 'iXL5Efee1FhfiXQzxPTe2PzEfFqU3seM3b6TzvU7', '2020-03-09 21:16:45', '2025-09-16 07:32:41'),
(2, 'Admin', 2, NULL, NULL, NULL, 'Admin', 'admin@example.com', '$2y$12$KhFXvk1m9oUnyMFUl/Yxyep06epcKNq1C761dxcVpwPG6PoS/XsMi', NULL, 'admin-aca58c4b003e78b2be5b993849655993-b.jpg', NULL, NULL, NULL, NULL, 1, NULL, 'PjlqELByRp7XiR12VRvkdYbFyX46i1UiAS34MVAhZSqs5CIGNXZpaJlvxOjb', NULL, '2025-08-20 02:51:31', '2025-09-16 08:26:16'),
(3, 'User', 3, NULL, NULL, NULL, 'siva', 'siva.frontdev@gmail.com', '$2y$12$wUGwQsLlo9S422ZV72IoWe/N.QKG1i9O2Kf0ZrxAA4ksoJAzmg3zC', '09344853263', NULL, 1, 1757961000, 1758825000, 0.00, 1, NULL, NULL, NULL, '2025-08-20 03:10:06', '2025-09-16 10:26:36'),
(4, 'User', 1, NULL, NULL, NULL, 'Yogesh', 'yogeshdextra@gmail.com', '$2y$12$2mjc3XpLfaovKleLoK23YuL7TS9AWIUwgg7XnVv.rBHNG9a8ASQO6', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '6L4ggY6udkloqvseLA2CsdejrhbhV0Xu6HQoTyErt4xKBdZxz9oxvmGxmt4T', NULL, '2025-08-21 08:06:20', '2025-09-16 07:32:53'),
(5, 'User', 2, NULL, NULL, NULL, 'prasanth', 'prasanthdextra@gmail.com', '$2y$12$D1KPG/8Yy5FFu9xjpblkJ.qU9yq94wZ0puM4xVLa/1BSyRFdKJmxK', NULL, NULL, 1, 1755714600, 1756578600, 0.00, 1, NULL, 'lGQNOETm628tHAa2iaplqPGtD9BUsi5TXS15i6f3wNSHJaABva6O8IbgxvSj', NULL, '2025-08-21 08:06:47', '2025-09-16 07:32:57'),
(6, 'User', 3, NULL, NULL, NULL, 'sabarinathan', 'sabarikenathan@gmail.com', '$2y$12$qNJkwFvee5ksLCXv7S0UjuW8Cyq4K36AWsxv/yaYC6h2znJV8GQ3e', NULL, NULL, 1, 1755801000, 1756665000, 0.00, 1, NULL, NULL, NULL, '2025-08-22 10:47:13', '2025-09-16 07:33:01'),
(7, 'User', 1, NULL, NULL, NULL, 'Dhanabal', 'dhanalotus80@gmail.com', '$2y$12$UFp7.Q90iJcB/GziBamidOjW6PjQpF3eCjAi0yu/2Ij7ccrOb98XO', NULL, NULL, 1, NULL, 1757961000, NULL, 1, NULL, 'nueczPPH2Rp5nqZ9enCHfoTkvzLUZybaxzBBGGyfAwr1wmWHd7Ui3rKqkkm9', NULL, '2025-08-29 23:30:12', '2025-09-16 07:33:05'),
(8, 'User', NULL, NULL, NULL, NULL, 'prashanth', 'prashanth@gmail.com', '$2y$12$YbeX/f8xqS3/j9W.pmQcEuQwLhuL7SSaI1YSN8u5m1T4P7OdHnx9W', NULL, NULL, 10, 1757961000, 1844361000, 10000.00, 1, NULL, NULL, NULL, '2025-09-16 10:27:49', '2025-09-16 10:37:39');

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
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `web_advertisements`
--

INSERT INTO `web_advertisements` (`id`, `page`, `position`, `name`, `user_id`, `image_path`, `redirect_url`, `description`, `cost`, `status`, `starts_at`, `ends_at`, `location_id`, `lat`, `lng`, `created_at`, `updated_at`) VALUES
(2, 'home', 'top', 'Home Top Ad', 1, 'site_assets/images/advertisement/slide2.jpg', 'https://floorlocator.com/properties/adarsh-dream/35', NULL, 12500000.00, 1, '2025-09-11 10:08:00', '2025-09-25 13:38:00', '2', 13.0826800, 0.0000000, '2025-09-11 08:11:47', '2025-09-18 10:04:11'),
(3, 'home', 'top', 'Home Top Ad', 1, 'site_assets/images/advertisement/slide3.jpg', 'https://floorlocator.com/properties/adarsh-dream/35', NULL, 12500000.00, 1, '2025-09-11 10:08:00', '2025-09-30 13:38:00', '2', 13.0826800, 0.0000000, '2025-09-11 08:11:47', '2025-09-18 10:03:58'),
(5, 'home', 'left', 'Dream House', 2, 'site_assets/images/advertisement/banner_1758189728_68cbd8a067fce.jpg', 'https://floorlocator.com/properties/4-bhk-bungalow/42', 'Dream House  For You', 10000.00, 1, '2025-09-17 17:13:00', '2025-10-17 17:13:00', '2', 13.0846850, 80.2113460, '2025-09-17 11:44:04', '2025-09-18 10:02:09');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `business_types`
--
ALTER TABLE `business_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `post_views`
--
ALTER TABLE `post_views`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=423;

--
-- AUTO_INCREMENT for table `property`
--
ALTER TABLE `property`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `property_gallery`
--
ALTER TABLE `property_gallery`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=162;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `type`
--
ALTER TABLE `type`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `web_advertisements`
--
ALTER TABLE `web_advertisements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
