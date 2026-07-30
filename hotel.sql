CREATE DATABASE IF NOT EXISTS `hotel` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `hotel`;

-- --------------------------------------------------------

--
-- Table structure for table `detail_room`
--

CREATE TABLE IF NOT EXISTS `detail_room` (
  `room_id` INT(11) NOT NULL AUTO_INCREMENT,
  `room_type` VARCHAR(50) NOT NULL,
  `room_price` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`room_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Sample data for table `detail_room`
--

INSERT INTO `detail_room` (`room_id`, `room_type`, `room_price`) VALUES
(1, 'Standard', 800.00),
(2, 'Deluxe', 1500.00);

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE IF NOT EXISTS `booking` (
  `id_booking` INT(11) NOT NULL AUTO_INCREMENT,
  `Fname` VARCHAR(100) NOT NULL,
  `Lname` VARCHAR(100) NOT NULL,
  `Tel` VARCHAR(20) NOT NULL,
  `room_id` INT(11) NOT NULL,
  `checkin` DATE NOT NULL,
  `checkout` DATE NOT NULL,
  `status` ENUM('confirmed', 'checked_in', 'checked_out', 'cancelled') NOT NULL DEFAULT 'confirmed',
  PRIMARY KEY (`id_booking`),
  KEY `room_id` (`room_id`),
  CONSTRAINT `fk_booking_room` FOREIGN KEY (`room_id`) REFERENCES `detail_room` (`room_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Sample data for table `users` (admin / 123456)
--

INSERT INTO `users` (`id`, `username`, `password`, `name`) VALUES
(1, 'admin', '$2y$10$w8.vF6U2dZJc3Jv8R2R0/O5c7G0D.pPqPqPqPqPqPqPqPqPqPqPq', 'ผู้ดูแลระบบ');
