-- ============================================================
-- Begümce — Kampanyaya ürün + kampanya fiyatı bağlama
-- (önce migration_kampanya.sql çalışmış olmalı)
-- phpMyAdmin: veritabanını seç -> "SQL" sekmesi -> yapıştır -> Git.
-- ============================================================
CREATE TABLE IF NOT EXISTS `campaign_products` (
  `campaign_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `campaign_price` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`campaign_id`, `product_id`),
  CONSTRAINT `fk_cp_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cp_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
