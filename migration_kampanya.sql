-- ============================================================
-- Begümce — Kampanyalar (popup)
-- phpMyAdmin: veritabanını seç -> "SQL" sekmesi -> yapıştır -> Git.
-- ============================================================
CREATE TABLE IF NOT EXISTS `campaigns` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `body` VARCHAR(600) NOT NULL DEFAULT '',
  `photo` VARCHAR(255) NULL DEFAULT NULL,
  `starts_on` DATE NULL DEFAULT NULL,
  `ends_on` DATE NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
