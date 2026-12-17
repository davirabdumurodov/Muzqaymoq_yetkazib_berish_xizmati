-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: MySQL-8.4:3306
-- Generation Time: Dec 17, 2026 at 01:06 PM
-- Server version: 8.4.6
-- PHP Version: 8.4.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `davir.baza`
--

-- --------------------------------------------------------

--
-- Table structure for table `1_jadval`
--

CREATE TABLE `1_jadval` (
  `id` int NOT NULL,
  `login` varchar(20) NOT NULL,
  `parol` varchar(20) NOT NULL,
  `ism` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `rasm` varchar(50) NOT NULL,
  `rol` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `1_jadval`
--

INSERT INTO `1_jadval` (`id`, `login`, `parol`, `ism`, `rasm`, `rol`) VALUES
(1, 'are', '12345', 'Davir Abdumurodov', 'rasm/1.jpg', 0),
(2, 'pyton', '12345', 'xusan ivadullayev', 'rasm/2.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `fikrlar`
--

CREATE TABLE `fikrlar` (
  `id` int NOT NULL,
  `ism` varchar(50) NOT NULL,
  `soha` varchar(50) NOT NULL,
  `fikr` varchar(1000) NOT NULL,
  `tasdiq` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `fikrlar`
--

INSERT INTO `fikrlar` (`id`, `ism`, `soha`, `fikr`, `tasdiq`) VALUES
(1, 'Davir', 'talaba', 'juda zo\'r', 1),
(2, 'Saddam', 'shifokor', 'yaxshi barchaga tavsiya qilaman', 1),
(3, 'Xusan', 'quruvchi', 'a\'lo', 1),
(6, 'sherali', 'shifokor', 'tavsiya qilaman', 1);

-- --------------------------------------------------------

--
-- Table structure for table `kuryerlar`
--

CREATE TABLE `kuryerlar` (
  `id` int NOT NULL,
  `ism` varchar(100) NOT NULL,
  `login` varchar(100) NOT NULL,
  `tel` varchar(50) NOT NULL,
  `parol` varchar(100) DEFAULT '1234'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kuryerlar`
--

INSERT INTO `kuryerlar` (`id`, `ism`, `login`, `tel`, `parol`) VALUES
(2, 'asal', 'asal', '+998976665544', '123123'),
(3, 'Dilmurod', 'dilmurod', '+998976665511', '123456'),
(4, 'Komil', 'komil', '+998976665511', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int NOT NULL,
  `ism` varchar(50) NOT NULL,
  `lavozim` varchar(50) NOT NULL,
  `rasm` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `ism`, `lavozim`, `rasm`) VALUES
(1, 'Davir Abdumurodov', 'admin', '1795860375_photo_2026-10-12_12-25-31.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `mijozlar`
--

CREATE TABLE `mijozlar` (
  `id` int NOT NULL,
  `ism` varchar(100) NOT NULL,
  `login` varchar(50) NOT NULL,
  `tel` varchar(30) NOT NULL,
  `manzil` varchar(255) NOT NULL,
  `parol` varchar(255) NOT NULL,
  `sana` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mijozlar`
--

INSERT INTO `mijozlar` (`id`, `ism`, `login`, `tel`, `manzil`, `parol`, `sana`) VALUES
(1, 'Mirvazir', 'mir2005', '+998873334999', 'Samarqand shahri rudakiy kochasi 33 - uy', '$2y$12$KvzI21NVhABNCeHzJNpeM.fzi6mS0UKgREhrpfsgKcrUScD8Ug4vK', '2026-12-05 12:49:19');

-- --------------------------------------------------------

--
-- Table structure for table `muzqaymoq`
--

CREATE TABLE `muzqaymoq` (
  `id` int NOT NULL,
  `id_admin` int NOT NULL,
  `mijoz_id` int DEFAULT NULL,
  `mijoz` varchar(150) NOT NULL,
  `mahsulotlar` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `sana` date NOT NULL,
  `manzil` varchar(255) NOT NULL,
  `jami_summa` int NOT NULL,
  `tel` varchar(30) NOT NULL,
  `holat` varchar(50) DEFAULT 'Qabul qilingan',
  `oqilgan` tinyint(1) DEFAULT '0',
  `kuryer` varchar(150) DEFAULT '',
  `kuryer_baho` tinyint DEFAULT '0',
  `kuryer_izoh` varchar(255) DEFAULT NULL,
  `yetkazish_vaqti` varchar(50) DEFAULT NULL,
  `mijoz_xabar_holati` varchar(255) DEFAULT NULL,
  `maxfiy_kod` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `muzqaymoq`
--

INSERT INTO `muzqaymoq` (`id`, `id_admin`, `mijoz_id`, `mijoz`, `mahsulotlar`, `sana`, `manzil`, `jami_summa`, `tel`, `holat`, `oqilgan`, `kuryer`, `kuryer_baho`, `kuryer_izoh`, `yetkazish_vaqti`, `mijoz_xabar_holati`, `maxfiy_kod`) VALUES
(2, 2, NULL, 'Ali', 'doda (Rogik) - 50 dona<br>super (Eskimo) - 100 dona<br>polvoncha (Stakancha) - 60 dona<br>vafli (Rogik) - 70 dona', '2026-11-27', 'samarqand', 1120000, '+998936074306', 'Topshirilgan', 1, 'asal (+998976665544)', 0, NULL, NULL, NULL, '2630'),
(3, 1, NULL, 'Firdavs', 'doda (Rogik) - 111 dona<br>super (Eskimo) - 222 dona<br>polvoncha (Stakancha) - 332 dona<br>vafli (Rogik) - 112 dona', '2026-11-11', 'samarqand', 2524200, '+998936074306', 'Topshirilgan', 1, 'asal (+998976665544)', 5, '5', '10:52 - 11:02 (30 daqiqa)', 'Buyurtmangiz muvaffaqiyatli yetkazib berildi! Kuryer xizmatini baholang.', '4724'),
(4, 2, NULL, 'Karim Asatullayev', 'vafli (Rogik) x 12 ta, polvoncha (Stakancha) x 22 ta, super (Eskimo) x 55 ta, doda (Rogik) x 8 ta', '2026-11-28', 'urgut tumani hojiaka mfy', 374200, '+998873334422', 'Topshirilgan', 1, 'asal (+998976665544)', 5, '4', NULL, NULL, '5730'),
(5, 2, NULL, 'Karim Asatullayev', 'vafli (Rogik) x 103 ta, polvoncha (Stakancha) x 23 ta, doda (Rogik) x 10 ta', '2026-12-01', 'urgut tumani hojiaka mfy', 686500, '+998873334422', 'Topshirilgan', 1, '', 0, NULL, NULL, 'Buyurtma mijoz tomonidan qabul qilindi.', '4482'),
(6, 1, NULL, 'asadbek', 'polvoncha (Stakancha) x 55 ta, super (Eskimo) x 44 ta, doda (Rogik) x 44 ta', '2026-12-02', 'sdfgh', 425700, 'sdfg', 'Topshirilgan', 1, 'Dilmurod (+998976665511)', 0, NULL, '11:36 - 11:46 (45 daqiqa)', 'Buyurtmangiz muvaffaqiyatli yetkazib berildi! Kuryer xizmatini baholang.', '4219'),
(7, 2, NULL, 'Qqq', 'super (Eskimo) x 44 ta', '2026-12-02', 'qqq', 193600, '+998936074300', 'Qabul qilingan', 1, '', 0, NULL, NULL, NULL, '6651'),
(8, 2, NULL, 'Erkinjon', 'super (Eskimo) x 9 ta', '2026-12-02', 'urgut tumani hojiaka mfy', 39600, '+998873334422', 'Topshirilgan', 1, 'asal (+998976665544)', 0, NULL, NULL, NULL, '1599'),
(9, 1, NULL, 'daler', 'polvoncha (Stakancha) x 12 ta, super (Eskimo) x 12 ta, doda (Rogik) x 1 ta', '2026-12-05', 'urgut tumani nayman mfy', 74200, '+998873335500', 'Topshirilgan', 1, 'asal (+998976665544)', 0, NULL, '10:54 - 11:04 (30 daqiqa)', 'Buyurtmangiz kuryerga topshirildi va yo\'lga chiqdi!', '5039'),
(10, 1, NULL, 'davlat', 'doda (Rogik) x 20 ta, doda (Rogik) x 22 ta, polvoncha (Stakancha) x 22 ta, super (Eskimo) x 12 ta', '2026-12-05', 'Samarqand shahri ho\'ja ahror vali mfy', 228600, '+998873334409', 'Jarayonda', 1, 'Dilmurod (+998976665511)', 0, NULL, '11:28 - 11:38 (30 daqiqa)', 'Buyurtmangiz kuryerga topshirildi va yo\'lga chiqdi!', '1403'),
(11, 1, NULL, 'javlon', 'polvoncha (Stakancha) x 5 ta, super (Eskimo) x 97 ta', '2026-12-05', 'Samarqand shahri ho\'ja ahror vali mfy', 434300, '+998873334445', 'Qabul qilingan', 0, '', 0, NULL, NULL, NULL, '8448'),
(12, 1, NULL, 'Karim', 'polvoncha (Stakancha) x 88 ta', '2026-12-05', 'urgut tumani nayman mfy', 132000, '+998873334445', 'Qabul qilingan', 0, '', 0, NULL, NULL, NULL, '9991'),
(13, 1, 1, 'Mirvazir', 'doda (Rogik) x 44 ta, polvoncha (Stakancha) x 44 ta', '2026-12-05', 'Samarqand shahri rudakiy kochasi 33 - uy', 215600, '+998873334999', 'Jarayonda', 1, 'Dilmurod (+998976665511)', 0, NULL, '13:19 - 13:29 (30 daqiqa)', 'Buyurtmangiz kuryerga topshirildi va yo\'lga chiqdi!', '1951'),
(14, 1, NULL, 'Mirvazir', 'polvoncha (Stakancha) x 77 ta', '2026-12-10', 'Samarqand shahri rudakiy kochasi 33 - uy', 115500, '+998873334429', 'Qabul qilingan', 0, '', 0, NULL, NULL, NULL, '1692');

-- --------------------------------------------------------

--
-- Table structure for table `ombor`
--

CREATE TABLE `ombor` (
  `id` int NOT NULL,
  `nomi` varchar(150) NOT NULL,
  `turi` varchar(100) NOT NULL,
  `narxi` varchar(150) NOT NULL,
  `zaxira` varchar(150) NOT NULL,
  `rasm` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ombor`
--

INSERT INTO `ombor` (`id`, `nomi`, `turi`, `narxi`, `zaxira`, `rasm`) VALUES
(2, 'doda', 'Rogik', '3400', '147', 'ice_20261127235258_207.jpg'),
(3, 'super', 'Eskimo', '4400', '4405', 'ice_20261127235336_801.jpg'),
(4, 'polvoncha', 'Stakancha', '1500', '9260', 'ice_20261127235412_363.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `fam` varchar(50) NOT NULL,
  `ism` varchar(50) NOT NULL,
  `jins` varchar(5) NOT NULL,
  `t_sana` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `sayt` varchar(100) NOT NULL,
  `tel` varchar(20) NOT NULL,
  `rasm` varchar(80) NOT NULL,
  `id_admin` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fam`, `ism`, `jins`, `t_sana`, `email`, `sayt`, `tel`, `rasm`, `id_admin`) VALUES
(2, 'Abdumurodov', 'Firdavs', 'erkak', '2002-10-18', 'firdavsabdumurodov18@gmail.com', 'https://www.w3schools.com/php/', '+998931985747', '20021018_20261124151001.jpg', 2),
(3, 'Abdumurodov', 'Davlatbek', 'erkak', '2010-03-19', 'davlatbekabdumurodov19@gmail.com', 'https://www.w3schools.com/php/', '+998949232858', '20100319_20261120213805.jpg', 1),
(4, 'Bekmirzayev', 'Sanjar', 'erkak', '2009-03-19', 'davlatbekabdumurodov19@gmail.com', 'https://www.w3schools.com/php/', '+998949232833', '20090319_20261124150750.jpg', 2),
(6, 'Xoliyarov', 'Ulug&#039;bek', 'erkak', '2004-11-07', 'ul28@gmail.com', 'https://www.w3schools.com/php/', '+998936000300', '20041107_20261121125638.jpg', 2),
(7, 'O&#039;tkirov', 'O&#039;tmas', 'erkak', '1999-11-07', 'ut28@gmail.com', 'https://www.w3schools.com/php/', '+998939997776', '19991107_20261124112831.jpg', 2);

-- --------------------------------------------------------

--
-- Table structure for table `yutuqlar`
--

CREATE TABLE `yutuqlar` (
  `id` int NOT NULL,
  `mazmuni` varchar(900) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `yutuqlar`
--

INSERT INTO `yutuqlar` (`id`, `mazmuni`) VALUES
(1, 'Samarqand shahri bo‘yicha 2025-yilning «Eng mazali tabiiy muzqaymoq ishlab chiqaruvchisi» mukofoti sohibi.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `1_jadval`
--
ALTER TABLE `1_jadval`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fikrlar`
--
ALTER TABLE `fikrlar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kuryerlar`
--
ALTER TABLE `kuryerlar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mijozlar`
--
ALTER TABLE `mijozlar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`);

--
-- Indexes for table `muzqaymoq`
--
ALTER TABLE `muzqaymoq`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ombor`
--
ALTER TABLE `ombor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `yutuqlar`
--
ALTER TABLE `yutuqlar`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fikrlar`
--
ALTER TABLE `fikrlar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kuryerlar`
--
ALTER TABLE `kuryerlar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mijozlar`
--
ALTER TABLE `mijozlar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `muzqaymoq`
--
ALTER TABLE `muzqaymoq`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `ombor`
--
ALTER TABLE `ombor`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `yutuqlar`
--
ALTER TABLE `yutuqlar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
