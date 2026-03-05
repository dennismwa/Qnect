-- Qnect - Question Game Web App
-- MySQL 5.7+ / MariaDB 10.2+
-- Run this in phpMyAdmin or MySQL CLI after creating the database

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Settings (site name, logo, favicon, SEO, features)
CREATE TABLE IF NOT EXISTS `settings` (
  `key` varchar(64) NOT NULL,
  `value` text,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admins
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Users (optional; for dashboard, custom questions)
CREATE TABLE IF NOT EXISTS `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` text,
  `icon` varchar(50) DEFAULT NULL,
  `sort_order` int unsigned DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `is_active_sort` (`is_active`,`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Questions
CREATE TABLE IF NOT EXISTS `questions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int unsigned NOT NULL,
  `question_text` text NOT NULL,
  `question_type` enum('multiple_choice','yes_no','scale','text','emoji','multiple') NOT NULL DEFAULT 'text',
  `options` json DEFAULT NULL COMMENT 'JSON array for multiple_choice/multiple/scale',
  `difficulty` enum('easy','medium','hard') DEFAULT NULL,
  `is_public` tinyint(1) DEFAULT 1,
  `created_by` int unsigned DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  KEY `is_public_approved` (`is_public`,`is_approved`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `questions_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `questions_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Games (each game has a unique link)
CREATE TABLE IF NOT EXISTS `games` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `token` varchar(32) NOT NULL,
  `creator_id` int unsigned DEFAULT NULL,
  `creator_name` varchar(100) DEFAULT NULL,
  `allow_anonymous` tinyint(1) DEFAULT 1,
  `require_name` tinyint(1) DEFAULT 0,
  `confession_mode` tinyint(1) DEFAULT 0,
  `creator_answers` json DEFAULT NULL COMMENT 'JSON: question_id => answer',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `creator_id` (`creator_id`),
  CONSTRAINT `games_creator` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Game-Question pivot
CREATE TABLE IF NOT EXISTS `game_questions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `game_id` int unsigned NOT NULL,
  `question_id` int unsigned NOT NULL,
  `sort_order` int unsigned DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `game_question` (`game_id`,`question_id`),
  KEY `question_id` (`question_id`),
  CONSTRAINT `gq_game` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  CONSTRAINT `gq_question` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Answers from receiver (and creator if filled first)
CREATE TABLE IF NOT EXISTS `answers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `game_id` int unsigned NOT NULL,
  `question_id` int unsigned NOT NULL,
  `responder_name` varchar(100) DEFAULT NULL,
  `answer_value` text,
  `is_creator` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `game_id` (`game_id`),
  KEY `question_id` (`question_id`),
  KEY `game_question_creator` (`game_id`,`question_id`,`is_creator`),
  CONSTRAINT `answers_game` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  CONSTRAINT `answers_question` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Confession links (like NGL)
CREATE TABLE IF NOT EXISTS `confession_links` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(32) NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `confession_links_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Confession messages
CREATE TABLE IF NOT EXISTS `confessions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `link_id` int unsigned NOT NULL,
  `message` text NOT NULL,
  `emoji` varchar(20) DEFAULT NULL,
  `media_path` varchar(255) DEFAULT NULL,
  `ip_hash` varchar(64) DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `link_id` (`link_id`),
  KEY `is_approved` (`is_approved`),
  CONSTRAINT `confessions_link` FOREIGN KEY (`link_id`) REFERENCES `confession_links` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Analytics (daily aggregates for dashboard)
CREATE TABLE IF NOT EXISTS `analytics` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `games_created` int unsigned DEFAULT 0,
  `responses_submitted` int unsigned DEFAULT 0,
  `confessions_sent` int unsigned DEFAULT 0,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- Default settings
INSERT INTO `settings` (`key`, `value`) VALUES
('site_name', 'Qnect'),
('site_description', 'The question game that brings you closer. Play with your partner, friends, or crush.'),
('logo_path', ''),
('favicon_path', ''),
('meta_title', 'Qnect - Relationship Question Game & Match Score'),
('meta_description', 'Play the best couples and friends question game. Get a match score, share anonymously, and break the ice.'),
('og_image', ''),
('pwa_enabled', '1'),
('confession_enabled', '1'),
('max_questions_per_game', '20'),
('min_questions_per_game', '5')
ON DUPLICATE KEY UPDATE `key` = `key`;

-- Default admin (password: admin123 - CHANGE IN PRODUCTION)
INSERT INTO `admin` (`email`, `password`, `name`) VALUES
('admin@qnect.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin')
ON DUPLICATE KEY UPDATE `email` = `email`;
