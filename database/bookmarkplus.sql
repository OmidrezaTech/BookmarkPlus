-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 15, 2026 at 06:11 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookmarkplus`
--

-- --------------------------------------------------------

--
-- Table structure for table `folders`
--

CREATE TABLE `folders` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_persian_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

--
-- Dumping data for table `folders`
--

INSERT INTO `folders` (`id`, `name`, `created_at`) VALUES
(6, 'موتور جستجوگر', '2026-01-15 06:05:49'),
(7, 'دانلود برنامه و اپلیکیشن موبایل', '2026-01-15 11:37:25'),
(8, 'هوش مصنوعی', '2026-01-15 11:40:15'),
(9, 'فیلم و سریال و انیمیشن و پخش زنده', '2026-01-15 11:44:03'),
(10, 'سامانه های دولتی', '2026-01-15 12:20:06'),
(11, 'حمل‌و‌نقل و تاکسی اینترنتی', '2026-01-15 12:24:42'),
(12, 'پیام رسان ها', '2026-01-15 12:27:37'),
(13, 'دانشگاه ها', '2026-01-15 12:34:22'),
(14, 'نقشه و مسیریابی', '2026-01-15 12:40:33'),
(15, 'پیک و بسته', '2026-01-15 14:37:36'),
(16, 'استخدامی', '2026-01-15 14:38:32'),
(17, 'بانک ها', '2026-01-15 14:39:44'),
(18, 'گردشگری و بلیط', '2026-01-15 14:41:41'),
(19, 'پرداخت، قبض و پولی', '2026-01-15 14:43:15'),
(20, 'ایمیل یا پست الکترونیکی', '2026-01-15 14:44:08'),
(21, 'سفارش غذا', '2026-01-15 14:45:09'),
(22, 'فروشگاه اینترنتی و بازارچه', '2026-01-15 14:47:02'),
(24, 'کتابخانه', '2026-01-15 14:48:09'),
(25, 'پزشکی و سلامت', '2026-01-15 14:49:18'),
(26, 'صرافی ارز دیجیتالی', '2026-01-15 14:50:25'),
(27, 'خرید طلای دیجیتالی', '2026-01-15 14:51:07'),
(28, 'تامین اجتماعی', '2026-01-15 14:52:20');

-- --------------------------------------------------------

--
-- Table structure for table `links`
--

CREATE TABLE `links` (
  `id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_persian_ci NOT NULL,
  `url` varchar(2083) COLLATE utf8mb4_persian_ci NOT NULL,
  `folder_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

--
-- Dumping data for table `links`
--

INSERT INTO `links` (`id`, `title`, `url`, `folder_id`, `created_at`) VALUES
(9, 'ذره بین', 'https://zarebin.ir', 6, '2026-01-15 06:06:08'),
(10, 'گردو', 'https://gerdoo.me', 6, '2026-01-15 11:34:53'),
(11, 'ریسمون', 'https://www.rismoon.com', 6, '2026-01-15 11:35:17'),
(12, 'گوگل', 'https://google.com', 6, '2026-01-15 11:35:36'),
(13, 'سافت 98', 'https://soft98.ir', 7, '2026-01-15 11:37:50'),
(14, 'یاس دانلود', 'https://yasdl.com', 7, '2026-01-15 11:38:21'),
(15, 'کافه بازار', 'https://cafebazaar.ir', 7, '2026-01-15 11:38:49'),
(16, 'مایکت', 'https://myket.ir', 7, '2026-01-15 11:39:12'),
(17, 'هوشنگ (دستیار)', 'https://hooshang.ai', 8, '2026-01-15 11:40:49'),
(18, 'زیگپ', 'https://app.zigap.ir/app', 8, '2026-01-15 11:41:21'),
(19, 'هوش مصنوعی بوف', 'https://hub.boofai.com', 8, '2026-01-15 11:41:58'),
(20, 'گپ جی پی تی', 'https://gapgpt.app', 8, '2026-01-15 11:42:28'),
(21, 'آپارات', 'https://www.aparat.com', 9, '2026-01-15 12:07:44'),
(22, 'فیلیمو', 'https://www.filimo.com', 9, '2026-01-15 12:08:52'),
(23, 'فیلم نت', 'https://filmnet.ir', 9, '2026-01-15 12:09:07'),
(24, 'نماشا', 'https://www.namasha.com', 9, '2026-01-15 12:09:26'),
(25, 'نماوا', 'https://www.namava.ir', 9, '2026-01-15 12:09:55'),
(26, 'تماشا', 'https://tamasha.com', 9, '2026-01-15 12:10:12'),
(27, 'دیجی تون', 'https://www.digitoon.tv', 9, '2026-01-15 12:10:31'),
(28, 'پنجره ملی خدمات دولت هوشمند', 'https://my.gov.ir', 10, '2026-01-15 12:20:31'),
(29, 'ثبت احوال', 'https://www.sabteahval.ir', 10, '2026-01-15 12:22:55'),
(30, 'مای مدیو', 'https://my.medu.ir', 10, '2026-01-15 12:23:22'),
(31, 'سایت تامین اجتماعی', 'https://tamin.ir', 10, '2026-01-15 12:24:27'),
(32, 'اسنپ', 'https://snapp.ir', 11, '2026-01-15 12:25:06'),
(33, 'ماکسیم', 'https://taximaxim.ir', 11, '2026-01-15 12:25:25'),
(34, 'تاپسی', 'https://tapsi.ir', 11, '2026-01-15 12:26:28'),
(35, 'سروش پلاس وب', 'https://web.splus.ir', 12, '2026-01-15 12:28:21'),
(36, 'بله وب', 'https://web.bale.ai', 12, '2026-01-15 12:31:48'),
(37, 'ایتا وب', 'https://web.eitaa.com', 12, '2026-01-15 12:32:20'),
(38, 'وب روبیکا', 'https://web.rubika.ir', 12, '2026-01-15 12:32:42'),
(39, 'شاد وب', 'https://web.shad.ir', 12, '2026-01-15 12:33:06'),
(40, 'دانشگاه آزاد', 'https://iau.ir', 13, '2026-01-15 12:34:42'),
(41, 'دانشگاه پیام نور', 'http://www.pnu.ac.ir/Portal/Home', 13, '2026-01-15 12:36:01'),
(42, 'دانشگاه شریف', 'http://www.sharif.ir/home', 13, '2026-01-15 12:37:37'),
(43, 'دانشگاه تهران', 'https://www.ut.ac.ir/fa', 13, '2026-01-15 12:39:01'),
(44, 'نقشه نشان', 'https://neshan.org', 14, '2026-01-15 12:40:56'),
(45, 'بلد', 'https://balad.ir', 14, '2026-01-15 14:37:23'),
(46, 'تیپاکس', 'https://tipaxco.com', 15, '2026-01-15 14:37:57'),
(47, 'الوپیک', 'https://alopeyk.com', 15, '2026-01-15 14:38:14'),
(48, 'ای استخدام', 'https://www.e-estekhdam.com', 16, '2026-01-15 14:38:56'),
(49, 'جاب ویژن', 'https://jobversion.ir', 16, '2026-01-15 14:39:31'),
(50, 'بانک ملی', 'http://bmi.ir', 17, '2026-01-15 14:40:05'),
(51, 'بانک سامان', 'https://www.sb24.ir', 17, '2026-01-15 14:40:38'),
(52, 'بانک صادرات', 'https://www.bsi.ir', 17, '2026-01-15 14:41:08'),
(53, 'بلوبانک', 'https://app.blubank.com', 17, '2026-01-15 14:41:26'),
(54, 'علی بابا', 'https://www.alibaba.ir', 18, '2026-01-15 14:41:56'),
(55, 'مستربلیط', 'https://mrbilit.com', 18, '2026-01-15 14:42:10'),
(56, 'سفر 724', 'https://safar724.com', 18, '2026-01-15 14:42:26'),
(57, 'قاصدک 24', 'https://ghasedak24.com', 18, '2026-01-15 14:42:48'),
(58, 'آپ', 'https://app.733.ir', 19, '2026-01-15 14:43:29'),
(59, 'هف هشتاد', 'https://780.ir', 19, '2026-01-15 14:43:41'),
(60, 'همراه بانک', 'https://hamrahcard.ir', 19, '2026-01-15 14:43:54'),
(61, 'ایران میل', 'https://accounts.iran.ir', 20, '2026-01-15 14:44:24'),
(62, 'چاپار', 'https://accounts.chmail.ir', 20, '2026-01-15 14:45:00'),
(63, 'اسنپ فود', 'http://snappfood.ir', 21, '2026-01-15 14:45:26'),
(64, 'دیجی کالا', 'https://www.digikala.com', 22, '2026-01-15 14:47:20'),
(65, 'دیوار', 'https://divar.ir', 22, '2026-01-15 14:47:44'),
(66, 'طاقچه', 'https://taaghche.com', 24, '2026-01-15 14:48:29'),
(67, 'کتابراه', 'https://ketabrah.com', 24, '2026-01-15 14:48:48'),
(68, 'فیدیبو', 'https://fidibo.com', 24, '2026-01-15 14:49:04'),
(69, 'دکترتو', 'https://doctoreto.com', 25, '2026-01-15 14:49:35'),
(70, 'پذیرش 24', 'https://www.paziresh24.com', 25, '2026-01-15 14:49:53'),
(71, 'نوبت', 'https://nobat.ir', 25, '2026-01-15 14:50:16'),
(72, 'والکس', 'https://wallex.ir', 26, '2026-01-15 14:50:40'),
(73, 'تبدیل', 'https://tabdeal.org', 26, '2026-01-15 14:50:55'),
(74, 'میلی', 'https://milli.gold', 27, '2026-01-15 14:51:29'),
(75, 'طلاسی', 'https://talasea.ir', 27, '2026-01-15 14:51:47'),
(76, 'سرویس تامین اجتماعی', 'https://es.tamin.ir', 28, '2026-01-15 14:55:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `folders`
--
ALTER TABLE `folders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `links`
--
ALTER TABLE `links`
  ADD PRIMARY KEY (`id`),
  ADD KEY `folder_id` (`folder_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `folders`
--
ALTER TABLE `folders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `links`
--
ALTER TABLE `links`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `links`
--
ALTER TABLE `links`
  ADD CONSTRAINT `links_ibfk_1` FOREIGN KEY (`folder_id`) REFERENCES `folders` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
