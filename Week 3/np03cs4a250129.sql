-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 01:45 AM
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
-- Database: `np03cs4a250129`
--

-- --------------------------------------------------------

--
-- Table structure for table `Courses`
--

CREATE TABLE `Courses` (
  `CourseID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `ImagePath` varchar(150) DEFAULT NULL,
  `AltText` varchar(255) DEFAULT NULL,
  `DurationWeeks` int(11) NOT NULL,
  `LevelID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Courses`
--

INSERT INTO `Courses` (`CourseID`, `Title`, `Description`, `ImagePath`, `AltText`, `DurationWeeks`, `LevelID`) VALUES
(1, 'Intro to HTML', 'Learn what tags and elements are and build your first web page.', 'images/html-course.png', 'A laptop screen showing HTML code with a red HTML label', 4, 1),
(2, 'CSS Basics', 'Make your pages look good using colours, fonts and layouts.', 'images/css-course.png', 'A laptop with the word CSS on a blue screen', 5, 1),
(3, 'Study Skills', 'Simple habits that help you remember more and stress less.', 'images/study-skills.png', 'A student writing notes in a book next to a laptop in a library', 2, 1),
(4, 'Group Project Skills', 'Work in a team, share the tasks and finish a project together.', 'images/study-group.png', 'A group of students sitting together in a library, studying and talking', 3, 2),
(5, 'Responsive Web Design', 'Use Flexbox, Grid and media queries so a page fits every screen.', 'images/css-course.png', 'A laptop with the word CSS on a blue screen', 6, 2),
(6, 'Forms and Tables in HTML', 'Build forms, tables and well organised pages with HTML.', 'images/html-course.png', 'A laptop screen showing HTML code with a red HTML label', 3, 2);

-- --------------------------------------------------------

--
-- Table structure for table `Levels`
--

CREATE TABLE `Levels` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Levels`
--

INSERT INTO `Levels` (`LevelID`, `LevelName`) VALUES
(1, 'Beginner'),
(2, 'Intermediate'),
(3, 'Beginner'),
(4, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `Resources`
--

CREATE TABLE `Resources` (
  `ResourceID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Url` varchar(255) NOT NULL,
  `CourseID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resources`
--

INSERT INTO `Resources` (`ResourceID`, `Title`, `Url`, `CourseID`) VALUES
(1, 'MDN Web Docs', 'https://developer.mozilla.org/', 1),
(2, 'Visual Studio Code', 'https://code.visualstudio.com/', 1),
(3, 'W3Schools', 'https://www.w3schools.com/', 2),
(4, 'Guide to Flexbox', 'https://css-tricks.com/snippets/css/a-guide-to-flexbox/', 5),
(5, 'Git', 'https://git-scm.com/', 4),
(6, 'GitHub', 'https://github.com/', 4);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_CourseResources`
-- (See below for the actual view)
--
CREATE TABLE `vw_CourseResources` (
`CourseName` varchar(100)
,`LevelName` varchar(30)
,`DurationWeeks` int(11)
,`ResourceTitle` varchar(100)
,`Url` varchar(255)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Courses`
--
ALTER TABLE `Courses`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `Levels`
--
ALTER TABLE `Levels`
  ADD PRIMARY KEY (`LevelID`);

--
-- Indexes for table `Resources`
--
ALTER TABLE `Resources`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Courses`
--
ALTER TABLE `Courses`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Levels`
--
ALTER TABLE `Levels`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Resources`
--
ALTER TABLE `Resources`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

-- --------------------------------------------------------

--
-- Structure for view `vw_CourseResources`
--
DROP TABLE IF EXISTS `vw_CourseResources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250129`@`localhost` SQL SECURITY DEFINER VIEW `vw_CourseResources`  AS SELECT `c`.`Title` AS `CourseName`, `l`.`LevelName` AS `LevelName`, `c`.`DurationWeeks` AS `DurationWeeks`, `r`.`Title` AS `ResourceTitle`, `r`.`Url` AS `Url` FROM ((`Courses` `c` join `Levels` `l` on(`c`.`LevelID` = `l`.`LevelID`)) join `Resources` `r` on(`c`.`CourseID` = `r`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Courses`
--
ALTER TABLE `Courses`
  ADD CONSTRAINT `Courses_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `Levels` (`LevelID`);

--
-- Constraints for table `Resources`
--
ALTER TABLE `Resources`
  ADD CONSTRAINT `Resources_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
