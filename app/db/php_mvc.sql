-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 06, 2025 at 12:11 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `php_mvc`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcement`
--

CREATE TABLE `announcement` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `create_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcement`
--

INSERT INTO `announcement` (`id`, `title`, `message`, `file_path`, `create_at`, `updated_at`, `created_by`) VALUES
(1, 'Tunjangan Hari Raya', 'Mengacu Pada hari raya yang sebentar lagi, Pengumuman ini di buat untuk memberitahukan bahwa tunjangan gaji akan diberikan pada hari Senin 12-maret-2026 atau 25 Ramadan 1445H', '/img/uploads/announcements/1759745042_libur hari raya.pdf', '2025-10-05 17:42:11', '2025-10-06 12:03:52', 13),
(10, 'Kenaikan Gaji Karyawan', 'Kenaikan Gaji akan di umumkan pada minggu depan hari/tanggal Senin, 28 Oktober 2025.', '/img/uploads/announcements/1759745008_kenaikan gaji karyawan.pdf', '2025-10-06 18:03:28', NULL, 13),
(11, 'Libur Kemerdekaan', 'Hari kemerdekaan RI yang ke 80 untuk meliburkan semua karyawan.', '/img/uploads/announcements/1759745162_Hari kemerdekaan indonesia.pdf', '2025-10-06 18:06:02', '2025-10-06 12:06:15', 13);

-- --------------------------------------------------------

--
-- Table structure for table `costumers`
--

CREATE TABLE `costumers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `note` text NOT NULL,
  `joindate` varchar(15) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `costumers`
--

INSERT INTO `costumers` (`id`, `user_id`, `name`, `email`, `phone`, `address`, `note`, `joindate`, `status`, `photo`) VALUES
(88, 14, 'Mess Hilger', 'messhilgers@mail.com', '087765543321', 'jln. Rotterndam, Netherland', 'Mees Victor Joseph Hilgers (born 13 May 2001) is a professional footballer who plays as a centre-back for Eredivisie club Twente. Born in the Netherlands, he represents the Indonesia national team.', '2025-10-01', 1, '/img/uploads/customer/ihwanadli_68dcedf2e00a8.png'),
(89, 14, 'Ole Romeny', 'olerr@mail.com', '087716363623', 'jln. Jendral Sudirman, Kota Mataram', 'Ole Lennard ter Haar Romenij (born 20 June 2000), commonly known as Ole Romeny, is a professional footballer who plays as a forward for EFL Championship club Oxford United. Born in the Netherlands, he plays for the Indonesia national team.', '2025-10-01', 1, '/img/uploads/customer/ihwanadli_68dcf04a2e30c.jpg'),
(90, 14, 'Shanne Patynama', 'patynama@mail.com', '085432112221', 'jln. Buriram United, no. 22, Bangkok Thailand', 'Shayne Elian Jay Pattynama (born 11 August 1998) is a professional footballer who plays as a left-back or left wing-back for Thai League 1 club Buriram United. Born in the Netherlands, he plays for the Indonesia national team.', '2025-07-10', 1, '/img/uploads/customer/ihwanadli_68dcf167840fa.jpg'),
(91, 15, 'Claudia Scheunemann', 'claudiasc@female.com', '087728341234', 'jln. Noterndam Rottern, Utrech NL', 'Claudia Alexandra Scheunemann (born 24 April 2009) is an Indonesian footballer who plays as forward for Eredivisie club Utrecht Vrouwen and the Indonesia women\'s national team.', '2025-10-01', 1, '/img/uploads/customer/ihwanadli_68dcf71c9a19f.jpg'),
(92, 15, 'Iris de Rouw', 'irisderouw@female.com', '085352623523', 'jln. Bertais no 4, Desa Gontoran Kota Mataram', 'Iris de Rouw is a goalkeeper for the Indonesian women\'s national football team and has recently moved to St. John\'s University in the United States to further her career. She has expressed pride in representing Indonesia, even after a recent loss to Pakistan in the Asian Cup qualifiers.', '2025-09-10', 1, '/img/uploads/customer/ihwanadli_68dcf820d17fa.jpg'),
(93, 15, 'Shafira Ika Putri', 'shafiraikaputri12@gmail.com', '085225122525', 'jln. Ahmad Yani, No. 20, Gebang Kota Mataram', 'Shafira Ika Putri Kartini (lahir 21 April 2003) adalah seorang pemain sepak bola wanita profesional Indonesia yang bermain sebagai bek untuk Tim PON DKI Jakarta dan Tim nasional wanita Indonesia. Kapten timnas putri Indonesia 2025 adalah Shafira Ika Putri Kartini.', '2025-10-01', 1, '/img/uploads/customer/ihwanadli_68dd46512511b.jpg'),
(94, 14, 'Tom Haye', 'tomhaye@mail.com', '087272723747', 'jln. Gontoran no.4, Bertais, Sandubaya Kota Mataram', 'Thom Jan Marinus Haye (lahir 9 Februari 1995) adalah seorang pemain sepak bola profesional yang bermain sebagai gelandang untuk klub Liga Super, Persib Bandung. Lahir di Belanda, ia mewakili tim nasional Indonesia.', '2025-04-30', 1, '/img/uploads/customer/ihwanadli_68dd47ddd49da.jpg'),
(95, 14, 'Rizki Ridho Ramdani', 'rr05@mail.com', '087666626537', 'jln. Jakarta Raya, Menteng, Jakarta Pusat, Kota Jakarta', 'Pemain saat ini bermain untuk Persija Jakarta, dengan Market value terbesar di super liga Indonesia.', '2025-01-01', 1, '/img/uploads/customer/ihwanadli_68dd4881005d8.jpg'),
(96, 14, 'Kevin Diks', 'kevdiks02@mail.com', '087766567654', 'jln. Martapura no. x-xi, Kota Maluku Utara', 'Kevin Diks Bakarbessy (lahir 6 Oktober 1996) adalah pemain sepak bola profesional yang bermain sebagai bek untuk klub Bundesliga, Borussia Mönchengladbach. Lahir di Belanda, ia mewakili tim nasional Indonesia.', '2025-02-14', 1, '/img/uploads/customer/ihwanadli_68dd48dbd60e0.jpg'),
(97, 14, 'Ragnar Oratmangoen', 'ragnaroratmangoen@mail.com', '085223454456', 'jln. Kediri Kota Santri, Kab. Kediri, Jawa Timur Indonesia', 'Ragnar Anthonius Maria Oratmangoen (born 21 January 1998) is a professional footballer who plays as a winger or an attacking midfielder for Belgian Pro League club Dender. Born in the Netherlands, he represents the Indonesia national team.', '2025-01-28', 1, '/img/uploads/customer/ihwanadli_68dd4992331c5.jpg'),
(98, 14, 'Jay Noah Idzes', 'jayidzes@mail.com', '08786575646', 'jln. Lingkar selatan, Jempong, Kota Mataram', 'Jay Noah Idzes (lahir 2 Juni 2000) adalah pemain sepak bola profesional yang bermain sebagai bek tengah untuk klub Serie A, Sassuolo. Lahir di Belanda, ia mewakili tim nasional Indonesia.', '2025-05-07', 1, '/img/uploads/customer/ihwanadli_68dd49e83ac7e.jpg'),
(99, 14, 'Egi Maulana Fikri', 'egymaulana10@mail.com', '087066592981', 'jln. Jakarta raya no. 20, Kali Bata kota Jakarta', 'Egy Maulana Vikri (lahir 7 July 2000) adalah pemain sepak bola profesional Indonesia yang bermain sebagai pemain sayap atau gelandang serang untuk klub Liga 1 Dewa United dan tim nasional Indonesia. Pada tahun 2017, ia dinobatkan sebagai salah satu dari 60 pemain paling berbakat dan menjanjikan kelahiran tahun 2000 oleh The Guardian.', '2025-10-01', 1, '/img/uploads/customer/ihwanadli_68dd4ccab312a.jpg'),
(100, 15, 'Felicia de Zeeuw', 'feliciadezeeuw@mail.com', '087625252162', 'jln. Bung Karno, Senayan, Jakarta Pusat', 'Felicia de Zeeuw (Pijnacker, 19 januari 2006) is een Nederlands-Indonesisch voetbalspeelster. Ze speelt als middenvelder voor ADO Den Haag in de Vrouwen Eredivisie en het Indonesisch voetbalelftal.', '2025-10-01', 1, '/img/uploads/customer/ihwanadli_68dd4eca33e59.jpg'),
(101, 14, 'Sandy Walsh', 'sandywalsh@mail.com', '085123445432', 'jln. Pemuda no 11, Kota Mataram', 'Sandy Henny Walsh (born 14 March 1995) is a professional footballer who plays as a defender for Thai League 1 club Buriram United. Born in Belgium and a former Netherlands youth international, he represents the Indonesia national team.', '2025-10-02', 1, '/img/uploads/customer/ihwanadli_68de187bc88a3.jpg'),
(102, 15, 'Sheva Imut Furyzcha', 'shevaimut10@gmail.com', '087223445778', 'jln. Kediri Kota Santri, Kab. Kediri, Jawa Timur Indonesia', 'Sheva Imut Furyzcha is an Indonesian footballer known for her role as an attacking midfielder for the Indonesia women\'s national team and her club, Makati F.C.', '2025-10-02', 1, '/img/uploads/customer/ihwanadli_68de6cc298c1c.jpg'),
(103, 15, 'Zahra Muzdalifah', 'zahramuzdalifah@mail.com', '087127342723', 'jln. Jakarta raya no. 20, Menteng kota Jakarta', 'Zahra Muzdalifah (lahir 4 April 2001) adalah seorang pemain sepak bola wanita asal Indonesia, yang saat ini bermain di Klub Jepang Cereza Osaka dan tim nasional sepak bola putri Indonesia. Klub sebelumnya adalah Persija Jakarta.', '2025-10-03', 1, '/img/uploads/customer/ihwanadli_68df83628a4ac.jpeg'),
(104, 13, 'Miliano Jonathans', 'miliano11@gmail.com', '087665433345', 'jln. Puyung- Masbagik, Lombok Tengah', 'Miliano Jonathans (born 5 April 2004) is a professional footballer who plays as a right winger or attacking midfielder for Eredivisie club Utrecht. Born in the Netherlands, he represents the Indonesia national team.', '2025-10-03', 1, '/img/uploads/customer/ihwanadli_68dfbef13a483.jpg'),
(105, 14, 'Ivar Jenner', 'ivjenner@mail.com', '087765542431', 'jln. Banjar baru, Montong Dendek, Lombok Barat', 'Ivar Jenner (born 10 January 2004) is a professional footballer who plays as a midfielder for Eredivisie club Utrecht. Born in the Netherlands, he represents the Indonesia national team.', '2025-10-03', 1, '/img/uploads/customer/ihwanadli_68dfbf32202ba.jpg'),
(106, 14, 'Elliano Reijnders', 'ellianoreijnders22@mail.com', '087112341332', 'jln. Ketapang Sari, Kediri, Lombok Barat', 'Eliano Johannes Reijnders (born 23 October 2000) is a professional footballer who plays as a Winger, Attacking Midfielder or a Left back for Super League club Persib Bandung. Born in Finland and raised in the Netherlands, he represents the Indonesia national team.', '2025-10-03', 1, '/img/uploads/customer/ihwanadli_68dfc19bafef5.jpg'),
(107, 14, 'Rizky Ridho Ramdani', 'rrramdani5@mail.com', '087626364633', 'jln. Panca Usaha, Kota Mataram', 'Rizky Ridho Ramadhani (born 21 November 2001) is an Indonesian professional footballer who plays primarily as a centre-back for Indonesian Super League club Persija Jakarta and the Indonesia national team.', '2025-07-10', 1, '/img/uploads/customer/ihwanadli_68dfc2f524d40.jpg'),
(108, 14, 'Calvin Verdonk', 'calvinver@mail.com', '087172723728', 'jln. Batu Nusantara, Ibu Kota Nusantara', 'Calvin Ronald Verdonk (born 26 April 1997) is a professional footballer who plays as a left-back or centre-back for Ligue 1 club Lille. Born in the Netherlands, he plays for the Indonesia national team.', '2025-10-03', 1, '/img/uploads/customer/ihwanadli_68dfc35672e3c.jpg'),
(109, 14, 'Nathan Tjoe-a-on', 'nathan@mail.com', '089992334556', 'jln. Sekotong, Kab. Lombok Barat', 'Nathan Noël Romejo Tjoe-A-On (Indonesian pronunciation: [ˌt͡ʃuˈaon] choo-ah-on;[4] born 22 December 2001) is a professional footballer who plays as a left-back or defensive midfielder for Eerste Divisie club Willem II. Born in the Netherlands, he represents the Indonesia national team.', '2025-10-03', 1, '/img/uploads/customer/ihwanadli_68dfc39aafd87.jpg'),
(110, 14, 'Emil Audero Mulyadi', 'emilaudero@mail.com', '087718273223', 'jln. Pasar Kebon Roek, Ampenan Kota Mataram', 'Emilio Audero Mulyadi (born 18 January 1997) is an Indonesian professional footballer who plays as a goalkeeper for Serie A club Cremonese, on loan from Como, and the Indonesia national team.', '2025-10-03', 1, '/img/uploads/customer/ihwanadli_68dfc42512c69.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `status` enum('aktif','tidak aktif') NOT NULL DEFAULT 'aktif',
  `last_online` datetime DEFAULT NULL,
  `reset_token` varchar(128) DEFAULT NULL,
  `token_expire` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fullname`, `username`, `password`, `photo`, `role`, `status`, `last_online`, `reset_token`, `token_expire`) VALUES
(13, 'Admin', 'admin', '$2y$10$5BjEacL4nHgmXykmXieCsu2hQ/V8G0Nizue9eCFEFNsAvc5r2SFmC', NULL, 'admin', 'aktif', '2025-10-06 11:48:56', NULL, NULL),
(14, 'Ihwan Adli', 'ihwan069', '$2y$10$UzqzaM9Xnck1Kj4QPyIKHuuXSlaXhGQeRi5seEvfavzk5ZJE9f/Xq', '/img/uploads/users/profile_68dd436399018.jpg', 'user', 'aktif', '2025-10-06 12:10:47', NULL, NULL),
(15, 'Minatun Isnaini', 'mina12', '$2y$10$lw35eyGW6iN5qeS6Ab.XYucLSU91Iej6IsCELFSM2UpPisF/Y4aIS', '/img/uploads/users/profile_68dd451792c03.jpg', 'user', 'aktif', '2025-10-05 14:26:56', NULL, NULL),
(17, 'tes', 'tes', '$2y$10$vOS9AkB9QsyzDqfzbhKA3.37cNOG6LqqiH3rNTQghR0nKVffySef6', NULL, 'user', 'tidak aktif', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcement`
--
ALTER TABLE `announcement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `costumers`
--
ALTER TABLE `costumers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcement`
--
ALTER TABLE `announcement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `costumers`
--
ALTER TABLE `costumers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcement`
--
ALTER TABLE `announcement`
  ADD CONSTRAINT `fk_announcement_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `costumers`
--
ALTER TABLE `costumers`
  ADD CONSTRAINT `fk_costumer_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
