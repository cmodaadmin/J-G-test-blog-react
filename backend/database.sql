CREATE DATABASE IF NOT EXISTS `fullstack_app`;

USE `fullstack_app`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS `articles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO `articles` (`title`, `content`) VALUES
('First Article', 'This is the content of the first article.'),
('Second Article', 'This is the content of the second article.'),
('Third Article', 'This is the content of the third article.');
