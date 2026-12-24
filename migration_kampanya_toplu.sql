-- ============================================================
-- Begümce — Kampanyada toplu (paket) fiyat
-- (önce migration_kampanya.sql ve migration_kampanya_urun.sql çalışmış olmalı)
-- phpMyAdmin: veritabanını seç -> "SQL" sekmesi -> yapıştır -> Git.
-- "Duplicate column name" hatası alırsan ikinci satır zaten çalışmış demektir.
-- ============================================================
ALTER TABLE `campaign_products` MODIFY COLUMN `campaign_price` DECIMAL(10,2) NULL;
ALTER TABLE `campaigns` ADD COLUMN `bundle_price` DECIMAL(10,2) NULL DEFAULT NULL AFTER `photo`;
