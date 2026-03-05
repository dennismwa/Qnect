-- Run this to add media support to confessions (photo/video attachments)
ALTER TABLE `confessions` ADD COLUMN `media_path` varchar(255) DEFAULT NULL AFTER `emoji`;
