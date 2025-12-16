-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 29, 2025 at 04:44 PM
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
-- Database: `blog_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `author`, `content`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'dsjkghdg', 'admin', 'jsdhf h sgdf jksg jg dkjsg hdgs&nbsp;', 4, '2025-05-15 20:47:06', '2025-05-15 20:47:06'),
(2, 'bsdfjkhjs ', 'Admin', 'nfskdljhg gl;d fgk fdklgh d gkdfj gdfkdkfhg', 4, '2025-05-16 05:47:25', '2025-05-16 05:47:25'),
(4, 'Leatest Insights in Tech', 'Admin', 'Technology envolves repidly , shaping industries and everyday life. Here are some key trends:AI-Powered Innovations AI is driving automation,personalization and effeciency.From ChatGPT advancements to AI-driven design tools,industries are embracingintelligent solutions.Quantum Computing Progress Tech gaints like IBM and Google are making breakthroughts in quantum computing,promising faster problem-solving and secure encryption.', 4, '2025-05-16 07:58:19', '2025-05-16 08:16:58'),
(5, 'Insight Tech in AI', 'aman', 'he i &nbsp;hjsd shjhdj sdh jsdahf&nbsp;<ul><li><strong>hdujhf hjdhf</strong></li><li>nnjxf f</li><li>x</li></ul><blockquote><ul><li>f dfodj</li></ul></blockquote>', 4, '2025-05-16 08:18:21', '2025-05-16 14:51:40'),
(6, 'jkkhfsjkdhf', 'jdks', 'kjscd sd dflksdj fkfds<strong>mdfmd kfjd</strong>', 4, '2025-05-16 08:31:37', '2025-05-16 08:31:37'),
(7, 'jkhujkg ', 'Admin', '<ul><li>hello</li><li>word<ul><li>gnfg</li></ul></li></ul><h4><a href=\"www.youtube.com\"><i>www.youtube.com</i></a></h4><figure class=\"table\"><table><tbody><tr><td>2</td><td>5</td><td>7</td></tr><tr><td>1</td><td>3</td><td>5</td></tr><tr><td>2</td><td>4</td><td>6</td></tr></tbody></table></figure><ul><li>fgkdfg</li><li>fgdfg</li><li>gdfh</li><li>dgfdh</li></ul>', 4, '2025-05-16 08:37:21', '2025-05-19 05:05:34'),
(13, 'hjdhfjq', 'hfdiuhf', '<p><strong>&nbsp;fdsufsid &nbsp;fsdfi &nbsp;ds</strong>hfidhf i iifsidoh&nbsp;vbcvb&nbsp;</p><ul><li>dfhgjfdg</li><li>gdfgdj gdfg</li><li>jhghj</li></ul><ol><li>fdggjh s</li><li>]dfdsfg</li></ol>', 4, '2025-05-19 06:05:44', '2025-05-19 06:07:51'),
(14, 'dds', 'test', '<p>bfbg</p>', 6, '2025-05-27 07:05:27', '2025-05-27 07:05:27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Abhijeet', NULL, 'admin@example.com', '$2y$10$XwfXgyp/L/RStxllPSVs4OsgTWIgo/jjBW/95ZAyFtR1u/tYSnyku', '2025-05-15 20:21:52', '2025-05-15 20:21:52'),
(4, 'Abhijeet', NULL, 'admin@google.com', '$2y$10$SIImHXrK3mknNgjzIYNJ2Ok7WUlj2imHWhs23ThPIrD7SEyC2s4ca', '2025-05-15 20:40:43', '2025-05-15 20:40:43'),
(5, 'aman', NULL, 'abc@gmail.com', '$2y$10$y9aVvn7NyZRKqE6CVdDBueILNtzF4p1FFG6lY3PVm4nnmjfcYhIVG', '2025-05-16 15:04:16', '2025-05-16 15:04:16'),
(6, 'abc1', NULL, 'abc1@gmail.com', '$2y$10$tP.U.LRlBqesGPSLOruFK.7wxmGupJFHFDTrzpL8lBXQ4Cumo4JIu', '2025-05-27 06:59:48', '2025-05-27 06:59:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
