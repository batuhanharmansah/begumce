-- ============================================================
-- Begümce — kategori fotoğrafı desteği
-- phpMyAdmin'de: veritabanını seç (u2814004_begumce) -> "SQL" sekmesi ->
-- bu dosyanın içeriğini yapıştır -> "Çalıştır / Git".
--
-- Ne yapıyor: categories tablosuna, icon'un yanına opsiyonel bir
-- "photo" kolonu ekliyor. Kategoriye fotoğraf yüklenmişse menüde o
-- kullanılır; yüklenmemişse (NULL) eskisi gibi emoji ikon gösterilir.
--
-- NOT: Bu sadece BİR KEZ çalıştırılır. "Duplicate column name" hatası
-- alırsan kolon zaten eklenmiştir, tekrar çalıştırmana gerek yok.
-- ============================================================

ALTER TABLE `categories`
  ADD COLUMN `photo` VARCHAR(255) NULL DEFAULT NULL AFTER `icon`;
