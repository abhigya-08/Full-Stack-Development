-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 01:02 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250140`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `course_id` varchar(10) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` varchar(200) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `alt_text` varchar(150) DEFAULT NULL,
  `level` varchar(30) DEFAULT NULL,
  `length` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`course_id`, `title`, `description`, `image`, `alt_text`, `level`, `length`) VALUES
('c1', 'Web Development', 'Build websites using modern web technologies.', 'web-dev.jpg', 'Web Development', 'Beginner', '8 weeks'),
('c2', 'Object Oriented Programming', 'Learn classes, objects, inheritance, and reusable code.', 'oop.jpg', 'Object Oriented Programming', 'Intermediate', '12 weeks'),
('c3', 'Mathematics', 'Explore algebra, calculus, statistics and geometry.', 'math.jpg', 'Mathematics', 'Beginner', '9 weeks'),
('c4', 'Machine Learning', 'Explore algorithms, data analysis, and intelligent systems that learn from data.', 'ml.jpg', 'Machine Learning', 'Expert', '14 weeks'),
('c5', 'Game Development', 'Learn game design, development, mechanics, and interactive experiences.', 'game-dev.jpg', 'Game Development', 'Intermediate', '10 weeks'),
('c6', 'Database Systems', 'Learn data storage, SQL, database design, and management.', 'database.jpg', 'Database Systems', 'Beginner', '8 weeks');

-- --------------------------------------------------------

--
-- Table structure for table `Course_Instructor`
--

CREATE TABLE `Course_Instructor` (
  `CI_id` int(11) NOT NULL,
  `course_id` varchar(10) NOT NULL,
  `instructor_id` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course_Instructor`
--

INSERT INTO `Course_Instructor` (`CI_id`, `course_id`, `instructor_id`) VALUES
(1, 'c1', 'i1'),
(2, 'c1', 'i2'),
(3, 'c2', 'i2'),
(4, 'c2', 'i3'),
(5, 'c3', 'i1'),
(6, 'c4', 'i3'),
(7, 'c5', 'i1'),
(8, 'c5', 'i2'),
(9, 'c6', 'i3');

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_instructors`
-- (See below for the actual view)
--
CREATE TABLE `course_instructors` (
`title` varchar(150)
,`name` varchar(100)
);

-- --------------------------------------------------------

--
-- Table structure for table `Customer`
--

CREATE TABLE `Customer` (
  `CustomerID` varchar(10) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `CustomerCity` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customer`
--

INSERT INTO `Customer` (`CustomerID`, `FirstName`, `LastName`, `CustomerCity`) VALUES
('C1', 'Sunita', 'Rai', 'Kathmandu'),
('C2', 'Rajan', 'Thapa', 'Pokhara');

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhone`
--

CREATE TABLE `CustomerPhone` (
  `Phone` varchar(15) NOT NULL,
  `CustomerID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhone`
--

INSERT INTO `CustomerPhone` (`Phone`, `CustomerID`) VALUES
('9841000001', 'C1'),
('9841000009', 'C1'),
('9841000002', 'C2');

-- --------------------------------------------------------

--
-- Table structure for table `Instructor`
--

CREATE TABLE `Instructor` (
  `instructor_id` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `contact` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Instructor`
--

INSERT INTO `Instructor` (`instructor_id`, `name`, `age`, `contact`) VALUES
('i1', 'John Smith', 30, 'john@email.com'),
('i2', 'Sarah Lee', 27, 'sarah@email.com'),
('i3', 'David Brown', 35, 'david@email.com');

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` varchar(10) NOT NULL,
  `ProductID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`OrderID`, `CustomerID`, `ProductID`) VALUES
(101, 'C1', 'P1'),
(102, 'C1', 'P2'),
(103, 'C2', 'P1');

-- --------------------------------------------------------

--
-- Table structure for table `Product`
--

CREATE TABLE `Product` (
  `ProductID` varchar(10) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Product`
--

INSERT INTO `Product` (`ProductID`, `ProductName`, `Price`) VALUES
('P1', 'Wireless Mouse', 850.00),
('P2', 'USB - C Cable', 350.00);

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ProductImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`, `ProductImage`) VALUES
(1, 'Wireless Mouse', 850.00, NULL),
(2, 'USB-C Cable', 350.00, NULL),
(3, 'Notebook', 120.00, NULL),
(4, 'Water Bottle', 450.00, NULL),
(5, 'Desk Lamp', 1200.00, NULL),
(6, 'Mechanical Keyboard', 4500.00, NULL),
(7, 'Laptop Stand', 1800.00, NULL),
(8, 'Ballpoint Pens (Pack of 10)', 150.00, NULL),
(9, 'Sticky Notes', 90.00, NULL),
(10, 'A4 Printer Paper', 650.00, NULL),
(11, 'Backpack', 2500.00, NULL),
(12, 'Coffee Mug', 300.00, NULL),
(13, 'Wireless Earbuds', 3200.00, NULL),
(14, 'Highlighter Set', 220.00, NULL),
(15, 'Phone Stand', 400.00, NULL),
(16, 'Mobile', 4000.00, NULL),
(17, 'Mobile', 4000.00, NULL),
(18, 'Mobile', 4000.00, NULL),
(19, 'Mobile', 4000.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `resource_id` varchar(10) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`resource_id`, `title`, `description`) VALUES
('r1', 'Practice Materials', 'Worksheets, exercises, assignments, sample questions, and past examination papers.'),
('r2', 'Tests & Quizzes', 'Interactive quizzes, memory cards, vocabulary practice, and topic-based challenges.'),
('r3', 'Practical Resources', 'Coding exercises, templates, project files, case studies, and downloadable datasets.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `Course_Instructor`
--
ALTER TABLE `Course_Instructor`
  ADD PRIMARY KEY (`CI_id`),
  ADD UNIQUE KEY `course_id` (`course_id`,`instructor_id`),
  ADD KEY `instructor_id` (`instructor_id`);

--
-- Indexes for table `Customer`
--
ALTER TABLE `Customer`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `CustomerPhone`
--
ALTER TABLE `CustomerPhone`
  ADD PRIMARY KEY (`Phone`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `Instructor`
--
ALTER TABLE `Instructor`
  ADD PRIMARY KEY (`instructor_id`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `Product`
--
ALTER TABLE `Product`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`resource_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Course_Instructor`
--
ALTER TABLE `Course_Instructor`
  MODIFY `CI_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

-- --------------------------------------------------------

--
-- Structure for view `course_instructors`
--
DROP TABLE IF EXISTS `course_instructors`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250140`@`localhost` SQL SECURITY DEFINER VIEW `course_instructors`  AS SELECT `Course`.`title` AS `title`, `Instructor`.`name` AS `name` FROM ((`Course` join `Course_Instructor` on(`Course`.`course_id` = `Course_Instructor`.`course_id`)) join `Instructor` on(`Course_Instructor`.`instructor_id` = `Instructor`.`instructor_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course_Instructor`
--
ALTER TABLE `Course_Instructor`
  ADD CONSTRAINT `Course_Instructor_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `Course` (`course_id`),
  ADD CONSTRAINT `Course_Instructor_ibfk_2` FOREIGN KEY (`instructor_id`) REFERENCES `Instructor` (`instructor_id`);

--
-- Constraints for table `CustomerPhone`
--
ALTER TABLE `CustomerPhone`
  ADD CONSTRAINT `CustomerPhone_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customer` (`CustomerID`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customer` (`CustomerID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `Product` (`ProductID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
