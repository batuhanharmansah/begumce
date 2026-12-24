-- ============================================================
-- Begümce — "Tükendi" özelliği
-- phpMyAdmin: veritabanını seç -> "SQL" sekmesi -> yapıştır -> Git.
-- "Duplicate column name" hatası alırsan zaten çalıştırılmış demektir.
-- ============================================================
ALTER TABLE `products`
  ADD COLUMN `is_sold_out` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_active`;
