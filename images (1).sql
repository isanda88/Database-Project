-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: mysql_db
-- Generation Time: Mar 08, 2025 at 03:13 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `images`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`%` PROCEDURE `deleteImages` (IN `strTitle` VARCHAR(255))   BEGIN
    DELETE FROM images 
    WHERE title = strTitle; 
END$$

CREATE DEFINER=`root`@`%` PROCEDURE `insertImages` (IN `strTitle` VARCHAR(255), IN `strImage` VARCHAR(255))   BEGIN 
    INSERT INTO images
    (title,image)
    VALUES (strTitle,strImage);
    END$$

CREATE DEFINER=`root`@`%` PROCEDURE `UpdateImages` (IN `strTitle` VARCHAR(255), IN `strImage` VARCHAR(255))   BEGIN
    UPDATE images 
    SET image = strImage 
    WHERE title = strTitle;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `title`, `image`) VALUES
(60, 'akita', '/images/akita.jpg'),
(61, 'barsoi.jpg', '/images/barsoi.jpg'),
(62, 'bichon', 'images/pisica.jpg'),
(63, 'CANECORSO', '/images/canecorso.jpg'),
(64, 'akita', 'images/akita.jpg');

--
-- Triggers `images`
--
DELIMITER $$
CREATE TRIGGER `MysqlTrigger1` BEFORE UPDATE ON `images` FOR EACH ROW BEGIN
    SET NEW.title = UPPER(NEW.title);
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `MysqlTrigger3` BEFORE INSERT ON `images` FOR EACH ROW BEGIN
    INSERT INTO images_update(title, status, edtime) 
    VALUES (NEW.title, 'UPDATED', NOW());
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_delete` AFTER DELETE ON `images` FOR EACH ROW BEGIN
    INSERT INTO images_update(title, status, edtime) 
    VALUES (OLD.title, 'DELETED', NOW());
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `images_update`
--

CREATE TABLE `images_update` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `edtime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `images_update`
--

INSERT INTO `images_update` (`id`, `title`, `status`, `edtime`) VALUES
(1, 'akita', 'UPDATED', '2025-03-08 15:05:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `images_update`
--
ALTER TABLE `images_update`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `images_update`
--
ALTER TABLE `images_update`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
