-- Portfolio Portal v3 schema
CREATE DATABASE IF NOT EXISTS `portfolio_portal_v3` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `portfolio_portal_v3`;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `designation` varchar(150) DEFAULT NULL,
  `education` varchar(200) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `projects` text DEFAULT NULL,
  `template` varchar(40) NOT NULL DEFAULT 'template1',
  `resume` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
