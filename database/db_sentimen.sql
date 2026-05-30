-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 29, 2026 at 06:06 PM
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
-- Database: `db_sentimen`
--

--
-- Dumping data for table `lecturers`
--

INSERT INTO `lecturers` (`id`, `name`) VALUES
(1, 'Celine Aloyshima Haris, M.Kom'),
(2, 'Dewi Rosita, M.Kom'),
(3, 'Dr. Eko Subastian, S.Pd., M.Kom'),
(4, 'Fahmi Romisa, M.Kom'),
(5, 'Galih Yudha Saputa, S.Kom., M.Kom'),
(6, 'I Wayan Sugianta Nirawana, S.Pd., M.Kom'),
(7, 'M. Ari Prayogo, S.Pd., M.Kom'),
(8, 'Ramaulvi Muhammad Akhyar, M.Kom');

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`, `lecturer_id`) VALUES
(1, 'Talitha Athaya Salsabila', 'talithasalsabila844@gmail.com', '$2y$10$YeM.zcSn4RT3sjIWU6X.uOGCbs55wE/CVpkZE2SjHLiFS4V4J9I46', 'mahasiswa', '2026-05-29 03:58:35', NULL),
(2, 'Celine Aloyshima Haris', 'celine@unmul.ac.id', '$2y$10$IoBAHYTvO1GCwFtM7HJMsu6BBZWS/Fs00dx0DKQ3qabNfzc0y.mzu', 'dosen', '2026-05-29 15:22:41', 1),
(3, 'Dewi Rosita', 'dewi@unmul.ac.id', '$2y$10$IoBAHYTvO1GCwFtM7HJMsu6BBZWS/Fs00dx0DKQ3qabNfzc0y.mzu', 'dosen', '2026-05-29 15:22:41', 2),
(4, 'Eko Subastian', 'eko@unmul.ac.id', '$2y$10$IoBAHYTvO1GCwFtM7HJMsu6BBZWS/Fs00dx0DKQ3qabNfzc0y.mzu', 'dosen', '2026-05-29 15:22:41', 3),
(5, 'Fahmi Romisa', 'fahmi@unmul.ac.id', '$2y$10$IoBAHYTvO1GCwFtM7HJMsu6BBZWS/Fs00dx0DKQ3qabNfzc0y.mzu', 'dosen', '2026-05-29 15:22:41', 4),
(6, 'Galih Yudha Saputra', 'galih@unmul.ac.id', '$2y$10$IoBAHYTvO1GCwFtM7HJMsu6BBZWS/Fs00dx0DKQ3qabNfzc0y.mzu', 'dosen', '2026-05-29 15:22:41', 5),
(7, 'I Wayan Sugianta Nirawana', 'wayan@unmul.ac.id', '$2y$10$IoBAHYTvO1GCwFtM7HJMsu6BBZWS/Fs00dx0DKQ3qabNfzc0y.mzu', 'dosen', '2026-05-29 15:22:41', 6),
(8, 'M. Ari Prayogo', 'ari@unmul.ac.id', '$2y$10$IoBAHYTvO1GCwFtM7HJMsu6BBZWS/Fs00dx0DKQ3qabNfzc0y.mzu', 'dosen', '2026-05-29 15:22:41', 7),
(9, 'Ramaulvi Muhammad Akhyar', 'ramaulvi@unmul.ac.id', '$2y$10$IoBAHYTvO1GCwFtM7HJMsu6BBZWS/Fs00dx0DKQ3qabNfzc0y.mzu', 'dosen', '2026-05-29 15:22:41', 8);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
