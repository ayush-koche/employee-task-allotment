

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";




CREATE TABLE `attendance` (
  `id` int(30) NOT NULL,
  `user_id` int(30) NOT NULL,
  `date` date NOT NULL,
  `time_in` time NOT NULL,
  `time_out` time DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `user_id`, `date`, `time_in`, `time_out`, `date_created`) VALUES
(1, 1, '2026-05-04', '12:18:56', '12:19:38', '2026-05-04 09:48:56'),
(2, 6, '2026-05-04', '12:20:21', '12:22:00', '2026-05-04 09:50:21'),
(3, 10, '2026-05-04', '09:57:54', '09:57:58', '2026-05-04 09:57:54'),
(4, 8, '2026-05-04', '10:12:08', '10:14:05', '2026-05-04 10:12:08');

-- --------------------------------------------------------

--
-- Table structure for table `leave_applications`
--

CREATE TABLE `leave_applications` (
  `id` int(30) NOT NULL,
  `user_id` int(30) NOT NULL,
  `leave_type` varchar(50) NOT NULL,
  `date_start` date NOT NULL,
  `date_end` date NOT NULL,
  `reason` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=Pending, 1=Approved, 2=Rejected',
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_applications`
--

INSERT INTO `leave_applications` (`id`, `user_id`, `leave_type`, `date_start`, `date_end`, `reason`, `status`, `date_created`) VALUES
(1, 6, 'Sick Leave', '2026-05-04', '2026-05-05', 'extrem fewer', 1, '2026-05-04 10:47:01');

-- --------------------------------------------------------

--
-- Table structure for table `project_chat`
--

CREATE TABLE `project_chat` (
  `id` int(30) NOT NULL,
  `project_id` int(30) NOT NULL,
  `user_id` int(30) NOT NULL,
  `message` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_chat`
--

INSERT INTO `project_chat` (`id`, `project_id`, `user_id`, `message`, `date_created`) VALUES
(2, 9, 2, 'hiii', '2026-05-01 16:06:26'),
(3, 9, 6, 'hii i have some problem', '2026-05-01 16:06:58'),
(4, 9, 6, 'how to do that', '2026-05-01 16:18:22'),
(5, 9, 2, 'simple ', '2026-05-01 16:18:52'),
(6, 7, 6, 'hi is it done', '2026-05-01 16:25:38'),
(7, 9, 1, 'hyy', '2026-05-04 10:16:01');

-- --------------------------------------------------------

--
-- Table structure for table `project_list`
--

CREATE TABLE `project_list` (
  `id` int(30) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(2) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `manager_id` int(30) NOT NULL,
  `user_ids` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_list`
--

INSERT INTO `project_list` (`id`, `name`, `description`, `status`, `start_date`, `end_date`, `manager_id`, `user_ids`, `date_created`) VALUES
(3, 'website ', '						create best ui for D-mart					', 5, '2026-04-24', '2026-04-25', 2, '6', '2026-04-24 13:18:07'),
(4, 'server maintainance', '						deep clean virus detection&amp;nbsp;					', 4, '2026-04-25', '2026-04-26', 2, '6', '2026-04-24 14:49:39'),
(5, 'Infrastructure & Maintenance', '						Many companies rely heavily on complex systems to manage customer data, sales pipelines, and internal business logic.																', 5, '2026-04-24', '2026-04-27', 2, '7,6', '2026-04-24 15:38:05'),
(6, 'Website Development', '																		wgsihizuhfkjxvjbxvhufihgkjvbvbvddhuhduhkjxcvj dhiuxdigbdjkfccusniu&amp;nbsp;&amp;nbsp;															', 5, '2026-04-26', '2026-04-30', 10, '6,8', '2026-04-26 23:52:27'),
(7, 'bugs maintainence', '																								uehfuhasdufchdsufhcudshfiudhfiudhfvuf																				', 4, '2026-04-28', '2026-04-29', 10, '6,8', '2026-04-27 00:34:01'),
(8, 'sample', 'hdusfzfbdjbfjdhbfuydfydbyfahfhbjhjbdhb&amp;nbsp; uhwqhrwhryewgruywguewjh huheewiuwgriewgryhrhh ruwrhiuewruge8r8wgregf ehryegr8yew8&amp;nbsp;', 5, '2026-05-01', '2026-05-08', 10, '6,8', '2026-05-01 15:12:01'),
(9, 'development', 'kkkkkkkkkkkkkkkkkkkkkkkkkkkkkkkkkkkkkkkkk', 0, '2026-05-09', '2026-05-12', 2, '7,6', '2026-05-01 15:45:02');

-- --------------------------------------------------------

--
-- Table structure for table `system_notices`
--

CREATE TABLE `system_notices` (
  `id` int(11) NOT NULL,
  `notice_msg` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_notices`
--

INSERT INTO `system_notices` (`id`, `notice_msg`) VALUES
(1, 'Welcome to Employee Task Allotment System! Complete your tasks on time.');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(30) NOT NULL,
  `name` text NOT NULL,
  `email` varchar(200) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `cover_img` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `name`, `email`, `contact`, `address`, `cover_img`) VALUES
(1, 'Task Management System', 'info@sample.comm', '+6948 8542 623', '2102  Caldwell Road, Rochester, New York, 14608', '');

-- --------------------------------------------------------

--
-- Table structure for table `task_list`
--

CREATE TABLE `task_list` (
  `id` int(30) NOT NULL,
  `project_id` int(30) NOT NULL,
  `assigned_to` int(30) NOT NULL DEFAULT 0,
  `task` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(4) NOT NULL,
  `priority` tinyint(1) NOT NULL DEFAULT 2 COMMENT '1=Low, 2=Medium, 3=High',
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task_list`
--

INSERT INTO `task_list` (`id`, `project_id`, `assigned_to`, `task`, `description`, `status`, `priority`, `date_created`) VALUES
(1, 1, 0, 'Sample Task 1', '								&lt;span style=&quot;color: rgb(0, 0, 0); font-family: &amp;quot;Open Sans&amp;quot;, Arial, sans-serif; font-size: 14px; text-align: justify;&quot;&gt;Fusce ullamcorper mattis semper. Nunc vel risus ipsum. Sed maximus dapibus nisl non laoreet. Pellentesque quis mauris odio. Donec fermentum facilisis odio, sit amet aliquet purus scelerisque eget.&amp;nbsp;&lt;/span&gt;													', 3, 2, '2020-12-03 11:08:58'),
(2, 1, 0, 'Sample Task 2', 'Sample Task 2							', 1, 2, '2020-12-03 13:50:15'),
(3, 2, 0, 'Task Test', 'Sample', 1, 2, '2020-12-03 13:52:25'),
(4, 2, 0, 'test 23', 'Sample test 23', 1, 2, '2020-12-03 13:52:40'),
(5, 3, 0, 'website', '				fast as soon as possible			', 3, 2, '2026-04-24 13:19:20'),
(7, 4, 6, 'clean malware ', '                				see all files			            ', 2, 2, '2026-04-24 14:57:37'),
(8, 5, 7, 'Bug Squashing', '                								&amp;nbsp;Rewriting messy or outdated code to make it cleaner, more efficient, and easier for future developers to read.													            ', 3, 1, '2026-04-24 15:42:57'),
(9, 5, 0, 'Refactoring', '								Investigating, replicating, and fixing issues reported by users or QA testing teams.													', 3, 2, '2026-04-24 15:43:54'),
(10, 6, 0, 'clean malware ', '				fjdhjfhkesdhfkufhejf			', 3, 2, '2026-04-26 23:53:21'),
(11, 6, 0, 'make best ui', '								bhzhbchzbckbkcd						', 3, 2, '2026-04-26 23:53:45'),
(12, 6, 6, 'hide complexity', '                                				ghdbfdbvjxbvjb jvvbj			                        ', 3, 2, '2026-04-26 23:54:33'),
(13, 7, 6, 'Bug Squashing', '                                                                                                                                                                jjkjfdnskvdfjfndsjnzsnkjv                                                                                                                        ', 2, 1, '2026-04-27 00:34:39'),
(14, 7, 8, 'clean malware ', '                                bdcjssbcjhdsbcjhdsb                        ', 2, 2, '2026-04-27 00:34:55'),
(16, 8, 6, 'sample 1 ', '                                jegfegfygyaegfiugfigigigfhssdgfiy                        ', 3, 3, '2026-05-01 15:13:33'),
(17, 8, 8, 'samppple 2', '                                bffildhfilulu hefuiehfiuaewhfiuewhfiu                        ', 3, 1, '2026-05-01 15:13:58'),
(18, 8, 6, 'sample 3', '                jjesfeufhiuaefib&amp;nbsp; yewfieiwWHFIUWFHUWI            ', 3, 1, '2026-05-01 15:14:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(30) NOT NULL,
  `firstname` varchar(200) NOT NULL,
  `lastname` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` text NOT NULL,
  `type` tinyint(1) NOT NULL DEFAULT 2 COMMENT '1 = admin, 2 = staff',
  `avatar` text NOT NULL DEFAULT 'no-image-available.png',
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `password`, `type`, `avatar`, `date_created`) VALUES
(1, 'Administrator', '', 'admin@admin.com', '0192023a7bbd73250516f069df18b500', 1, '1777641180_Screenshot 2026-04-24 123454.png', '2020-11-26 10:57:04'),
(2, 'John', 'Smith', 'john@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 2, '1606978560_avatar.jpg', '2020-12-03 09:26:03'),
(6, 'Mokshit', 'Phate', 'mokshitphate25@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 3, '1777641360_Screenshot 2026-04-24 115950.png', '2026-04-24 13:04:47'),
(7, 'dheeraj ', 'Dolekar', 'dheeraj@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'no-image-available.png', '2026-04-24 15:25:52'),
(8, 'Vinayak ', 'Mishra', 'vinayak@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 3, 'no-image-available.png', '2026-04-24 15:26:31'),
(10, 'Ayush ', 'Koche', 'ayush@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 2, 'no-image-available.png', '2026-04-26 23:30:28');

-- --------------------------------------------------------

--
-- Table structure for table `user_productivity`
--

CREATE TABLE `user_productivity` (
  `id` int(30) NOT NULL,
  `project_id` int(30) NOT NULL,
  `task_id` int(30) NOT NULL,
  `comment` text NOT NULL,
  `file_attachment` varchar(255) DEFAULT NULL,
  `subject` varchar(200) NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `user_id` int(30) NOT NULL,
  `time_rendered` float NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_productivity`
--

INSERT INTO `user_productivity` (`id`, `project_id`, `task_id`, `comment`, `file_attachment`, `subject`, `date`, `start_time`, `end_time`, `user_id`, `time_rendered`, `date_created`, `is_read`) VALUES
(1, 1, 1, '							&lt;p&gt;Sample Progress&lt;/p&gt;&lt;ul&gt;&lt;li&gt;Test 1&lt;/li&gt;&lt;li&gt;Test 2&lt;/li&gt;&lt;li&gt;Test 3&lt;/li&gt;&lt;/ul&gt;																			', NULL, 'Sample Progress', '2020-12-03', '08:00:00', '10:00:00', 1, 2, '2020-12-03 12:13:28', 0),
(2, 1, 1, '							Sample Progress						', NULL, 'Sample Progress 2', '2020-12-03', '13:00:00', '14:00:00', 1, 1, '2020-12-03 13:48:28', 0),
(3, 1, 2, '							Sample						', NULL, 'Test', '2020-12-03', '08:00:00', '09:00:00', 5, 1, '2020-12-03 13:57:22', 0),
(4, 1, 2, 'asdasdasd', NULL, 'Sample Progress', '2020-12-02', '08:00:00', '10:00:00', 2, 2, '2020-12-03 14:36:30', 0),
(5, 3, 5, '							done&amp;nbsp;						', NULL, 'create fast', '2026-04-25', '13:21:00', '15:23:00', 6, 2.03333, '2026-04-24 13:21:58', 1),
(6, 3, 5, 'improve', NULL, 'not so good', '2026-04-27', '15:53:00', '17:55:00', 1, 2.03333, '2026-04-24 14:52:49', 1),
(7, 4, 7, '													', NULL, '', '2026-04-25', '15:00:00', '18:01:00', 6, 3.01667, '2026-04-24 14:59:16', 1),
(8, 4, 7, 'please do it fast and full', NULL, 'not so good', '2026-04-25', '16:14:00', '20:19:00', 1, 4.08333, '2026-04-24 15:14:11', 1),
(9, 4, 7, '													', NULL, 'no malware detected', '2026-04-25', '15:27:00', '17:29:00', 1, 2.03333, '2026-04-24 15:27:58', 1),
(10, 5, 8, 'hshdug7fefufhufbb', NULL, 'xhygfsgg', '2026-04-25', '12:11:00', '13:12:00', 6, 1.01667, '2026-04-25 11:10:46', 1),
(11, 5, 9, 'hdgyugyf7gfhbcuhh jjhccuhukbcmnb c', NULL, 'gdygcuishovs', '2026-04-25', '12:12:00', '11:14:00', 6, -0.966667, '2026-04-25 11:11:22', 1),
(12, 5, 8, '													', NULL, '', '0000-00-00', '00:00:00', '00:00:00', 6, 0, '2026-04-26 23:09:45', 1),
(13, 6, 11, '&lt;p&gt;hsbdsfgysgfuysgfydgfydgkf completed&lt;/p&gt;', NULL, 'make best ui', '2026-04-27', '01:00:00', '02:01:00', 6, 1.01667, '2026-04-26 23:58:01', 1),
(14, 6, 12, '&lt;p&gt;shgcyjsgcbcjcbnjscbjksck&lt;/p&gt;', NULL, 'create fast', '2026-04-29', '03:06:00', '05:08:00', 8, 2.03333, '2026-04-27 00:02:50', 1),
(15, 6, 10, '', NULL, 'make bvygyb', '2026-04-30', '02:09:00', '13:10:00', 6, 11.0167, '2026-04-27 00:05:13', 1),
(17, 7, 13, 'as soon as posible', NULL, 'fast complete', '2026-04-28', '00:00:00', '00:00:00', 1, 0, '2026-04-27 10:09:02', 1),
(18, 7, 13, '&lt;p&gt;completed&lt;/p&gt;', NULL, 'for complition', '2026-04-28', '12:13:00', '15:16:00', 6, 3.05, '2026-04-27 10:10:20', 1),
(19, 7, 14, '&lt;p&gt;create as soon as possible for another uses&lt;/p&gt;', NULL, '', '2026-04-29', '00:00:00', '00:00:00', 10, 0, '2026-04-27 10:15:21', 1),
(20, 7, 13, '&lt;p&gt;gsgg2edyuguygr2eydgydgy&lt;/p&gt;', NULL, 'done', '2026-05-02', '15:33:00', '17:36:00', 6, 2.05, '2026-05-01 14:32:33', 1),
(21, 8, 16, '&lt;p&gt;hdiwgeiruefb bebfiefukh&lt;/p&gt;', NULL, 'hhsduhawiuwdwidbbdw', '2026-05-02', '16:18:00', '18:20:00', 6, 2.03333, '2026-05-01 15:17:29', 1),
(22, 8, 18, '<p>hbberiuerfhbb hfrh9f7rh9frf9we8hfbf&nbsp;</p>', '1777629660_certificate-sigma-50-672b17223c33c36b830d9022.pdf', '7tddyygh', '2026-05-01', '12:00:00', '17:00:00', 6, 5, '2026-05-01 15:31:04', 1),
(23, 8, 16, '', '1777630860_1777629660_certificate-sigma-50-672b17223c33c36b830d9022.pdf', '', '2026-05-01', '12:21:00', '12:21:00', 6, 0, '2026-05-01 15:51:37', 1),
(24, 7, 13, '<p>cghchgffjvhbjhgjhgjygjyh</p>', '1777869540_Screenshot 2026-05-04 065414.png', 'ddtfhfgvjh', '2026-05-04', '07:21:00', '10:24:00', 6, 3.05, '2026-05-04 09:51:36', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_applications`
--
ALTER TABLE `leave_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project_chat`
--
ALTER TABLE `project_chat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project_list`
--
ALTER TABLE `project_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_notices`
--
ALTER TABLE `system_notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `task_list`
--
ALTER TABLE `task_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_productivity`
--
ALTER TABLE `user_productivity`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `leave_applications`
--
ALTER TABLE `leave_applications`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `project_chat`
--
ALTER TABLE `project_chat`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `project_list`
--
ALTER TABLE `project_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `system_notices`
--
ALTER TABLE `system_notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `task_list`
--
ALTER TABLE `task_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user_productivity`
--
ALTER TABLE `user_productivity`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
