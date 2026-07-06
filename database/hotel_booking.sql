-- phpMyAdmin SQL Dump
-- Host: 127.0.0.1
-- Database: hotel_booking

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel_booking`
--
CREATE DATABASE IF NOT EXISTS `hotel_booking` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `hotel_booking`;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Administrator', 'admin@example.com', '$2y$10$1PVlu13Vh0wxQRwrE7t3R.wG8LRNizi77g1Pek3pbclKvxCDJIeeO', 'admin', '2023-10-01 10:00:00'),
(2, 'Test User', 'user@example.com', '$2y$10$jPyBfSb16qQjLE/YnLmPxe5QtB4/7ZL.df83lrn0g4b5RgCnX6qmy', 'user', '2023-10-01 10:05:00');

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `province` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `address` text NOT NULL,
  `rating` decimal(3,1) NOT NULL DEFAULT 0.0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hotels`
--

INSERT INTO `hotels` (`id`, `name`, `province`, `description`, `address`, `rating`, `image`, `created_at`) VALUES
(1, 'The Grand Bangkok', 'กรุงเทพมหานคร', 'โรงแรมหรูใจกลางเมือง พร้อมสิ่งอำนวยความสะดวกครบครัน ใกล้รถไฟฟ้า BTS', '123 ถ.สุขุมวิท กรุงเทพมหานคร', 4.8, 'https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', '2023-10-01 10:00:00'),
(2, 'Chiang Mai Mountain Resort', 'เชียงใหม่', 'สัมผัสธรรมชาติอันเงียบสงบที่รีสอร์ทบนดอยเชียงใหม่ เหมาะสำหรับการพักผ่อนอย่างแท้จริง', '456 ถ.นิมมานเหมินทร์ เชียงใหม่', 4.5, 'https://images.unsplash.com/photo-1542314831-c6a4d14d8c53?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', '2023-10-01 10:00:00'),
(3, 'Phuket Beachfront Hotel', 'ภูเก็ต', 'โรงแรมติดหาดป่าตอง ชมวิวพระอาทิตย์ตกสวยที่สุดในภูเก็ต', '789 ถ.ป่าตอง ภูเก็ต', 4.7, 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', '2023-10-01 10:00:00'),
(4, 'Pattaya Seaview', 'ชลบุรี', 'เพลิดเพลินกับบรรยากาศริมทะเลพัทยา ใกล้แหล่งช้อปปิ้งและร้านอาหาร', '101 ถ.เลียบชายหาด พัทยา ชลบุรี', 4.2, 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', '2023-10-01 10:00:00'),
(5, 'Hua Hin Boutique', 'ประจวบคีรีขันธ์', 'บูทีคโฮเทลสไตล์โคโลเนียล บรรยากาศอบอุ่นและเป็นกันเอง', '202 ถ.เพชรเกษม หัวหิน ประจวบคีรีขันธ์', 4.6, 'https://images.unsplash.com/photo-1551882547-ff40c0d129df?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', '2023-10-01 10:00:00'),
(6, 'Krabi Eco Lodge', 'กระบี่', 'ที่พักรักษ์โลกท่ามกลางป่าชายเลนและเขาหินปูนอันเป็นเอกลักษณ์ของกระบี่', '303 ถ.อ่าวนาง กระบี่', 4.4, 'https://images.unsplash.com/photo-1498503182468-3b51cbb6cb24?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', '2023-10-01 10:00:00'),
(7, 'Ayutthaya Heritage', 'พระนครศรีอยุธยา', 'พักผ่อนใกล้ชิดประวัติศาสตร์กับโรงแรมสไตล์ไทยประยุกต์', '404 ถ.โรจนะ พระนครศรีอยุธยา', 4.3, 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', '2023-10-01 10:00:00'),
(8, 'Khao Yai Oasis', 'นครราชสีมา', 'โอเอซิสกลางเขาใหญ่ อากาศบริสุทธิ์ตลอดปี พร้อมสระว่ายน้ำส่วนตัว', '505 ถ.ธนะรัชต์ เขาใหญ่ นครราชสีมา', 4.9, 'https://images.unsplash.com/photo-1582719508461-905c673771fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', '2023-10-01 10:00:00'),
(9, 'Samui Paradise', 'สุราษฎร์ธานี', 'สวรรค์บนเกาะสมุย ห้องพักวิวทะเลทุกห้อง', '606 ถ.บ่อผุด เกาะสมุย สุราษฎร์ธานี', 4.5, 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', '2023-10-01 10:00:00'),
(10, 'Kanchanaburi Raft', 'กาญจนบุรี', 'นอนแพริมน้ำแคว สัมผัสบรรยากาศธรรมชาติอย่างใกล้ชิด', '707 ถ.แม่น้ำแคว กาญจนบุรี', 4.1, 'https://images.unsplash.com/photo-1540541338287-41700207dee6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', '2023-10-01 10:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `room_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `capacity` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `hotel_id`, `room_name`, `price`, `capacity`, `image`) VALUES
(1, 1, 'Standard Room', 1500.00, 2, 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
(2, 1, 'Deluxe Room', 2500.00, 2, 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
(3, 1, 'Family Suite', 4500.00, 4, 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
(4, 2, 'Mountain View', 2000.00, 2, 'https://images.unsplash.com/photo-1618773928120-2c14f7756f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'),
(5, 3, 'Ocean Front', 3500.00, 2, 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `checkin_date` date NOT NULL,
  `checkout_date` date NOT NULL,
  `guests` int(11) NOT NULL,
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `room_id`, `checkin_date`, `checkout_date`, `guests`, `status`, `created_at`) VALUES
(1, 2, 1, '2023-11-01', '2023-11-03', 2, 'confirmed', '2023-10-15 08:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `hotel_id`, `rating`, `comment`, `created_at`) VALUES
(1, 2, 1, 5, 'ที่พักสะอาด สะดวกสบายมากครับ พนักงานบริการดีเยี่ยม', '2023-10-20 14:00:00');

--
-- Indexes for dumped tables
--

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `hotels`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hotel_id` (`hotel_id`);

ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `room_id` (`room_id`);

ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `hotels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE;

ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;

ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
