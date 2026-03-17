-- phpMyAdmin SQL Dump
-- Nepomuceno UMS — users.sql
-- Database: `usercore`
-- ============================================================
-- ALL PASSWORDS = "password"  (for both admin and user accounts)
-- Hash used: the universally-known PHP bcrypt hash of "password"
--   $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
-- Verified: password_verify('password', above_hash) === true
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `usercore`
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE `usercore`;

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id`             int(11)      NOT NULL,
  `username`       varchar(50)  NOT NULL,
  `email`          varchar(120) NOT NULL,
  `password_hash`  varchar(255) NOT NULL,
  `role`           enum('admin','user') NOT NULL DEFAULT 'user',
  `firstname`      varchar(60)  NOT NULL,
  `lastname`       varchar(60)  NOT NULL,
  `gender`         enum('male','female','other') DEFAULT 'other',
  `nationality`    varchar(80)  DEFAULT NULL,
  `contact_number` varchar(30)  DEFAULT NULL,
  `created_at`     timestamp    NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- All accounts use password: "password"
-- ============================================================
INSERT INTO `users`
  (`id`,`username`,`email`,`password_hash`,`role`,`firstname`,`lastname`,`gender`,`nationality`,`contact_number`,`created_at`)
VALUES
(1, 'mcruz_admin',  'maria.cruz@systemmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'admin','Maria','Cruz','female','Filipino','09171234501','2026-02-16 08:11:58'),
(2, 'jreyes_admin', 'juan.reyes@systemmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'admin','Juan','Reyes','male','Filipino','09181234502','2026-02-16 08:11:58'),
(3, 'lgarcia_admin','leo.garcia@systemmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'admin','Leo','Garcia','male','Filipino','09191234503','2026-02-16 08:11:58'),
(4, 'aramos',       'anna.ramos@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'user','Anna','Ramos','female','Filipino','09170010001','2026-02-16 08:11:58'),
(5, 'pjimenez',     'paolo.jimenez@yahoo.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'user','Paolo','Jimenez','male','Filipino','09170010002','2026-02-16 08:11:58'),
(6, 'ksantos',      'karen.santos@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'user','Karen','Santos','female','Filipino','09170010003','2026-02-16 08:11:58'),
(7, 'mdizon',       'miguel.dizon@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'user','Miguel','Dizon','male','Filipino','09170010004','2026-02-16 08:11:58'),
(8, 'lfernandez',   'lara.fernandez@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'user','Lara','Fernandez','female','Filipino','09170010005','2026-02-16 08:11:58'),
(9, 'jtorres',      'john.torres@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'user','John','Torres','male','Filipino','09170010006','2026-02-16 08:11:58'),
(10,'asantiago',    'alyssa.santiago@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'user','Alyssa','Santiago','female','Filipino','09170010007','2026-02-16 08:11:58'),
(11,'rlopez',       'ryan.lopez@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'user','Ryan','Lopez','male','Filipino','09170010008','2026-02-16 08:11:58'),
(12,'bvelasco',     'bianca.velasco@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'user','Bianca','Velasco','female','Filipino','09170010009','2026-02-16 08:11:58'),
(13,'jnavarro',     'james.navarro@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'user','James','Navarro','male','Filipino','09170010010','2026-02-16 08:11:58'),
(14,'ajacinto',     'angelo.jacinto@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'user','Angelo','Jacinto','male','Filipino','09170010050','2026-02-16 08:11:58');

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
