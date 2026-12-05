-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 11, 2026 at 04:09 PM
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
-- Database: `forum data`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(8) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `category_description` varchar(255) NOT NULL,
  `category_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `category_description`, `category_date`) VALUES
(1, 'PHP', 'PHP is an open-source, server-side programming language that can be used to create websites, applications, customer relationship management systems and more.\r\n\r\n', '2025-01-13 13:52:55'),
(2, 'Python', 'Python is a high-level, interpreted, object-oriented programming language that is used for a variety of purposes, including: Software development, Web development, Data science, Machine learning, System scripting, and Rapid application development.\r\n\r\n', '2025-01-13 13:55:58'),
(3, 'Javascript', 'JavaScript (JS) is a cross-platform, object-oriented programming language used by developers to make web pages interactive.', '2025-01-13 13:56:27'),
(4, 'C++', 'C++ is used in fields such as system software, game development, embedded systems, scientific computing and high-performance applications. The C++ standard library provides a range of coding utilities and functions, making it easy to develop complex softw', '2025-01-19 21:21:54'),
(5, 'Java', 'Java is a popular programming language.\n\nJava is used to develop mobile apps, web apps, desktop apps, games and much more.', '2025-01-24 17:28:21'),
(6, 'Kotlin', 'Kotlin is a modern, trending programming language.\r\n\r\nKotlin is easy to learn, especially if you already know Java (it is 100% compatible with Java).\r\n\r\nKotlin is used to develop Android apps, server side apps, and much more.', '2025-01-24 17:29:33');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(8) NOT NULL,
  `comment_content` text NOT NULL,
  `thread_id` int(8) NOT NULL,
  `comment_by` int(8) NOT NULL,
  `comment_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `comment_content`, `thread_id`, `comment_by`, `comment_time`) VALUES
(1, 'Install from python.org', 1, 1, '2025-02-05 17:22:55'),
(2, 'Download from filehippo', 1, 2, '2025-02-05 17:27:03'),
(12, 'try from configuration menu', 43, 1, '2025-02-11 17:11:36'),
(13, 'Nah nah it is a framework of python.', 44, 3, '2025-02-12 17:01:26'),
(14, 'yes you are right doncky', 44, 4, '2025-02-12 17:03:11'),
(16, 'from apache sever', 2, 5, '2025-02-17 21:22:45'),
(18, 'start from conditinal loop then iterative loop.', 48, 6, '2025-02-17 21:32:26'),
(20, 'google apache 64bit for windows', 2, 4, '2025-02-19 15:14:44'),
(22, 'google apache 64bit for windows', 2, 8, '2025-02-19 15:22:01'),
(25, '&lt;script&gt;alert(hello you are);&lt;/script&gt;', 51, 4, '2025-02-19 16:46:05'),
(44, 'mai bhi hunji', 45, 12, '2025-02-21 17:39:58'),
(57, '123', 66, 11, '2025-04-07 15:31:12'),
(58, 'Gibberish, also known as jibber-jabber or gobbledygook, is speech that is nonsense: ranging across speech sounds that are not actual words, pseudowords, language games and specialized jargon that seems nonsensical to outsiders.', 66, 11, '2025-04-07 15:39:19'),
(59, 'Gibberish, aka also known as jibber-jabber or gobbledygook, is speech that is nonsense: ranging across speech sounds that are not actual words, pseudowords, language games and specialized jargon that seems nonsensical to outsiderssssd\r\n                        \r\n                        ', 2, 4, '2025-04-08 13:54:41'),
(69, 'If we talk about the storage size of INT and BI GINT, the storage size of INT is 4 bytes while the storage size of BIGINT is double of that i.e.: 8 bytes.\r\n\r\n', 71, 11, '2025-04-16 14:05:57'),
(85, 'One thing I immediately noticed is that you can omit having multiple yes options but taking the input as upper or lowercase by using .upper() or .lower() this will get rid of having to specific the case of the input, next you can just use else instead of elif due to their only being two options, be careful with indentation when doing if else statements, 4 spaces or a tab are both acceptable although should never be mixed, hopefully this helps!', 85, 30, '2026-09-16 17:29:25');

-- --------------------------------------------------------

--
-- Table structure for table `contactus`
--

CREATE TABLE `contactus` (
  `sno` int(50) NOT NULL,
  `username` varchar(30) NOT NULL,
  `first_name` text NOT NULL,
  `last_name` text NOT NULL,
  `reg_email` varchar(50) NOT NULL,
  `query` text NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contactus`
--

INSERT INTO `contactus` (`sno`, `username`, `first_name`, `last_name`, `reg_email`, `query`, `timestamp`) VALUES
(1, '', 'Anurag', 'kumar', 'anurag@mail', 'hello my name is anurag', '2025-03-01 16:50:06'),
(26, 'anurag0', 'vaibhav', 'kumar', 'anurag@mail', 'Jigra', '2025-03-01 18:20:55'),
(28, 'Guest', 'murshid', 'khan', 'murshidk@123', 'Im facing issue while login', '2025-03-01 20:31:43'),
(29, 'bittu', 'bittu', 'tiwari', 'bittu@123', 'Im bittu', '2025-03-01 20:34:07'),
(33, 'Guest', 'mantu', 'belgam', 'mantubelgam@mail', 'hello', '2025-03-01 20:49:13'),
(34, 'anurag0', 'anurag', 'kumar', 'anurag@mail', 'Hello', '2025-03-01 21:04:18');

-- --------------------------------------------------------

--
-- Table structure for table `replies`
--

CREATE TABLE `replies` (
  `reply_id` int(11) NOT NULL,
  `reply_content` text NOT NULL,
  `comment_id` int(11) NOT NULL,
  `thread_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reply_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `replies`
--

INSERT INTO `replies` (`reply_id`, `reply_content`, `comment_id`, `thread_id`, `user_id`, `reply_time`) VALUES
(12, '@anurag yyou re good.\r\n', 16, 2, 4, '2025-04-08 14:00:41'),
(14, 'koi to bako😂', 56, 58, 4, '2025-04-08 15:11:16'),
(22, 'okay. Thank you.\r\n', 65, 68, 4, '2025-04-16 13:53:39'),
(23, 'good', 59, 2, 11, '2025-04-16 16:43:19'),
(35, 'Or u could just use : If \'yes\' in str(lower.response()) : .... else : ....', 85, 85, 31, '2026-09-16 17:43:27');

-- --------------------------------------------------------

--
-- Table structure for table `threads`
--

CREATE TABLE `threads` (
  `thread_id` int(7) NOT NULL,
  `thread_title` varchar(255) NOT NULL,
  `thread_desc` text NOT NULL,
  `thread_cat_id` int(7) NOT NULL,
  `thread_user_id` int(7) NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `threads`
--

INSERT INTO `threads` (`thread_id`, `thread_title`, `thread_desc`, `thread_cat_id`, `thread_user_id`, `timestamp`) VALUES
(1, 'Unable to install python idle in windows.', 'Facing glitch in installing python idle from official page. Help please.', 2, 1, '2025-01-25 21:17:41'),
(2, 'How to install XAMPP', 'facing error while installing', 1, 2, '2025-02-05 17:30:17'),
(43, 'Unable to fix font', 'where to get EOL', 2, 2, '2025-02-11 16:56:30'),
(44, 'what is python anaconda?', 'Is it a simulator?', 2, 3, '2025-02-12 17:00:33'),
(46, 'What is C++', 'tell me where to get resourse materials.', 4, 5, '2025-02-16 20:23:47'),
(47, 'hello', 'hanji', 1, 6, '2025-02-17 21:13:17'),
(48, 'I dont know P of python?', 'someone guide me.', 2, 6, '2025-02-17 21:31:41'),
(49, 'what is js', 'dont know anything', 3, 8, '2025-02-19 15:28:31'),
(53, 'Facing glitch with eye-slash', 'here is the code', 3, 12, '2025-02-21 17:35:54'),
(66, '1232', '12322', 6, 11, '2025-04-07 15:30:59'),
(71, 'what is the difference b/w int abd big Int?', 'In term of size.\r\n', 2, 4, '2025-04-16 14:03:35'),
(82, 'Calling two methods on an object using the . operator returns different result when applied separately, why?', 'local_polar_bbox = pixel_bbox.get_local_polar_bbox(cam_intrinsics).normalize()\r\nGives the value of local_polar_bbox as None, whereas\r\nlocal_polar_bbox = pixel_bbox.get_local_polar_bbox(cam_intrinsics)\r\nlocal_polar_bbox.normalize()', 2, 30, '2026-09-16 16:36:18'),
(83, 'C extension modules for actual threading?', 'We need to write and then integrate a C-extension module in order to use true multithreading in Python. In particular, our use-case is that we need a truly independent thread-of-execution to pay close attention to a high-speed UDP socket. (use case is SoC-to-rack server data acquisition).\r\n+ Is this possible, or recommended?\r\n+ Has someone already done this and posted code on github?', 2, 29, '2026-09-16 16:42:18'),
(84, 'How to detect a Bluetooth headphone connection with Python?', 'Use case:\r\nSometimes when I connect my headphone, it goes to max volume. Unaware of the volume, when I play sound, I get startled.\r\nSo... I want Python to detect a headphone connection and show a message box: \"check/lower volume first before playing sound', 2, 31, '2026-09-16 16:50:45'),
(85, 'if elif statements are not working', 'This is something I\'m doing just for fun. Whenever I type in No or no I always get the same output: Awesome! What am I doing wrong here??\r\n\r\nprint(\'\\n\\t\\tHello! Welcome to my app!\' )\r\n\r\nYes = \'Awesome!\'\r\nyes = \'Awesome!\'\r\nNo = \'Bummer!\'\r\nno = \'Bummer!\'\r\nname = input(\"\\n\\tHello, What\'s your name? \" )\r\n\r\nprint(\"\\n\\tHello \" + name + \", it\'s nice to meet you\" + \"!\" )\r\n\r\nactivity = input(\'\\n\\tWhat are your plans for today? \')\r\n\r\nprint(\'\\n\\tNice! \' + activity +\', That sounds like fun! \')\r\n\r\nresponse = input(\'\\n\\t Can I join? Enter Yes or No \' )\r\n\r\nif response == \"Yes\" or \"yes\":\r\nprint(\'Awesome!\')\r\nelif response == \'No\' or \'no\':\r\nprint(\'Bummer!\')\r\n', 2, 32, '2026-09-16 17:11:51'),
(88, 'Validation library for Python and JavaScript?', 'I\'ve to validate a JSON file in Python and in JavaScript.\r\n\r\nIdeally I\'d like to define the validation rules in one file and then run it against the JSON file with one library in Python and JavaScript.\r\nI\'d like to avoid managing the validation rules in 2 separated files to keep only one source of truth.\r\nDoes something like that exist?', 3, 30, '2026-09-16 20:47:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `sno` int(8) NOT NULL,
  `user_email` varchar(30) NOT NULL,
  `username` varchar(30) NOT NULL,
  `user_pass` varchar(255) NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT current_timestamp(),
  `profile_pic` varchar(255) DEFAULT 'images/default_profile.svg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`sno`, `user_email`, `username`, `user_pass`, `timestamp`, `profile_pic`) VALUES
(1, 'etet@gmail.com', 'etet1', '$2y$10$xzaBMTIsHJ5ca/0D3g8Q/.7nJ4TdapPH/.2lbz3WZNS31O7OkhAsW', '2025-02-13 19:26:43', 'images/male_svg.svg'),
(2, 'etet@yahoo.com', 'etet2', '$2y$10$9J1to0pKKwiTkkF8E19SCu66USP3Houze/.tEgvUGJ9bFBZJXGwEy', '2025-02-13 19:30:41', 'images/male_svg.svg'),
(3, 'kl@gmail.com', 'kl1', '$2y$10$w0OoOaV4Pqy2uboi7Fue4unn4QudAirXD3ad/u9wiyyVxzMDWB.x6', '2025-02-15 15:45:59', 'images/male_svg.svg'),
(4, 'anurag@gmail.com', 'anurag0', '$2y$10$7f5Nkhoco/OywAKHg7fdRu3hlFZZ9rUfIfjPbbPxkD6INNjtQIqSG', '2025-02-15 16:49:24', 'images/male_svg.svg'),
(5, 'harsh@gmail.com', 'harsh07', '$2y$10$HMPUxzFZjBW.W9Y8MhldKOEZn4qbnaNTSArcEOIMv6emmVMUAsE8u', '2025-02-17 21:28:41', 'images/male_svg.svg'),
(6, 'anurag1@gmail.com', 'anurag1', '$2y$10$p86kfG4DYFYoYXTkhu3Gu.lbtaCpyFAxYgHe9OXYzQrXQ2GoaqUBm', '2025-02-18 16:21:07', 'images/profile_svg.svg'),
(8, 'harsh2@gmail.com', 'harsh02', '$2y$10$8T3ovQRlwLmlfs.P3Lhftum6oI2FnCjCedOV8JD.lOEmTmy22o.kK', '2025-02-19 15:21:08', 'images/male_svg.svg'),
(9, 'anurag3@gmail.com', 'anurag03', '$2y$10$xkPvMyB1R3NU/78pjArawezC9Gw9QWOJNTwyBN3MskTGCOOV7V5va', '2025-02-20 21:29:26', 'images/male_svg.svg'),
(10, 'xxv@gmail.com', 'xxv34', '$2y$10$V4cirM6fFqNc4CY5k9y.HukrOwJEMeoSmuOtrQG7./mIOssEwZwlS', '2025-02-21 15:07:48', 'images/male_svg.svg'),
(11, 'anurag4@gmail.com', 'anurag4', '$2y$10$YVhPhFTkLZE9jXC44gAuD.zDDrc0RxE0X1u9CPYkyuStkGLoiyjNy', '2025-02-21 16:10:29', 'images/male_svg.svg'),
(12, 'anurag5@gmail.com', 'anurag5', '$2y$10$tOgv2u9AfMUYwn.1P96CUe6E1Ckt0Q1f.awxBzh85DQ.6R7NqKl5W', '2025-02-21 17:29:29', 'images/male_svg.svg'),
(13, 'anurag6@gmail.com', 'anurag6', '$2y$10$e27kkVFqWxrt/krRIxplruDAUmrljes2NMtG6WrZxW2WJQkJn4l.q', '2025-02-24 15:59:34', 'images/male_svg.svg'),
(15, 'hello@gmail.com', 'Hello12', '$2y$10$0U8M5h2B9ejN3HMrE0cY3uoCP0Ph8xhjj6dlTOxe1EBEZzVgyFPD.', '2026-05-12 23:05:10', 'images/male_svg.svg'),
(16, 'mk@gmail.com', 'mk123', '$2y$10$gEciegv6CrYSIcNCnn6yxOQZRbU4wsFvc2yuKdYzRZt/a6TbaCdUq', '2026-05-12 23:14:30', 'images/male_svg.svg'),
(17, 'hell@gmail.com', 'hell123', '$2y$10$EKtDLPhGqGAnFgb7kIuBYeC6OUhw22obafMGE4sxBqeEbyLNyTWQ2', '2026-05-12 23:53:09', 'images/male_svg.svg'),
(18, 'kt@gmail.com', 'kt908', '$2y$10$SUtwwhkO4MecV5pGztVVQOQYPs/NZ6xzKfDYDy1cRIO9Xjaqk/cby', '2026-05-13 00:00:40', 'images/female_svg.svg'),
(19, 'ktm@gmail.com', 'ktm123', '$2y$10$NEqZnU2Qz.pTpkQwX1PxeO8TUqrm9GLaZ7A6O.vqeHKXMQiGUdj.y', '2026-05-13 13:40:55', 'images/male_svg.svg'),
(20, 'ml@gmail.com', 'ml123', '$2y$10$f7.fZgVCeouyd3MN8naHGO75UTS8WaQfmdF2yF9c/l32pWnkWCgWa', '2026-05-14 16:46:19', 'images/male_svg.svg'),
(21, 'hk@gmail.com', 'hk12', '$2y$10$l9vBQNwSS49ZSRf7nfGlP./5vgxkmj4zKBJr18afRdJ.5.t92eT3W', '2026-05-17 14:30:36', 'images/male_svg.svg'),
(22, 'kite@gmail.com', 'Ajay54', '$2y$10$wxhHpe6OXLHVjUTYoZ55Heq4rGSMqvBqXdsFM3MpFHSGf8bab8FvG', '2026-05-17 14:39:59', 'images/male_svg.svg'),
(23, 'abc@gmail.com', 'abc123', '$2y$10$cXp4QQDSn7JyqjiSM.xKweqn2VPoCoA9bVGap1nNnca78DomXuqk2', '2026-07-13 15:28:27', 'images/male_svg.svg'),
(24, 'hello@joho.com', 'joho123', '$2y$10$T0.yjUHlS2MPWJtFQF5hQuk7zXjVA2.YoqnXDkaolNo4yB2EELPQa', '2026-07-19 13:45:43', 'images/male_svg.svg'),
(25, 'hello123@gmail.com', 'hello123', '$2y$10$/NnZ85WYXUS.nNut.OXHw.A/.dq9DuMzbl.f8hlHm6qB3PbNKTh7S', '2026-07-19 21:41:43', 'images/profile_uploads/pp_6a5dcba19f1326.49450047.jpg'),
(26, 'hello1234@gmail.com', 'hello1234', '$2y$10$1WTCBmdCHLV90EwKNaK/ROBId6iLELe07fB3SxFPNwFLoxfeOjGzu', '2026-07-20 15:10:43', 'images/profile_uploads/pp_6a5ded2e3d54c5.58232806.png'),
(27, 'subham@gmail.com', 'subham1', '$2y$10$7cxT1MNgyj3hReTvCgznION8wInEcYRYg0wIlziXZ9ZI4K9xJFom2', '2026-08-15 21:54:56', 'images/profile_svg.svg'),
(29, 'xyz@gmail.com', 'xyz123', '$2y$10$ABt0OT.hanBq2XXWQIqqf.CUlzCvec8RIjnV4.Aa.bh/YuhK9ZCvW', '2026-09-16 15:45:39', 'images/profile_uploads/pp_6aaa794572d1e9.59563431.png'),
(30, 'iamsudhanshu@gmail.com', 'Sudhanshu07', '$2y$10$pjyj/HZfPbMdGDPfjSBBj.nVVzEdQ5XLXhbJFLtZbjC7DaPsi/ZdG', '2026-09-16 16:03:52', 'images/profile_uploads/pp_6aaa7641d92859.72215692.png'),
(31, 'harsh65@yahoo.com', 'Kingmaker78', '$2y$10$cX09KhUO4.RhFGhu0TBNsuuWeHFL1UD46bQrlCVRK7WY3UhOPKi62', '2026-09-16 16:49:52', 'images/profile_svg.svg'),
(32, 'kim@gmail.com', 'KimJongNK1', '$2y$10$tjqH/rB2639w7p7lX3V5C.3w8UJfCJbMsl1xdogvpbdnBiynsZMGG', '2026-09-16 17:06:11', 'images/profile_svg.svg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- Indexes for table `contactus`
--
ALTER TABLE `contactus`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `replies`
--
ALTER TABLE `replies`
  ADD PRIMARY KEY (`reply_id`);

--
-- Indexes for table `threads`
--
ALTER TABLE `threads`
  ADD PRIMARY KEY (`thread_id`);
ALTER TABLE `threads` ADD FULLTEXT KEY `thread_title` (`thread_title`,`thread_desc`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`sno`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `sno` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `replies`
--
ALTER TABLE `replies`
  MODIFY `reply_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `threads`
--
ALTER TABLE `threads`
  MODIFY `thread_id` int(7) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `sno` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
