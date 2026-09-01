-- ============================================================
-- Begümce — ürün emojisinde kategori ikonuna geri düşüş (fallback)
-- phpMyAdmin'de: veritabanını seç (u2814004_begumce) -> "SQL" sekmesi ->
-- bu dosyanın içeriğini yapıştır -> "Çalıştır / Git".
--
-- Sorun: her ürüne fotoğraf yoksa gösterilecek bir "emoji" alanı var,
-- ama yeni ürün eklerken bu alan hep "☕" ile geliyordu ve admin panelde
-- tek tek değiştirilmediyse öyle kalıyordu. Sonuç: hangi kategoride olursa
-- olsun, fotoğrafsız tüm ürünler kahve fincanı emojisi gösteriyordu —
-- kategoriye ayrıca emoji verilmiş olmasına rağmen.
--
-- Çözüm: artık ürünün emoji alanı BOŞ bırakılabiliyor; boşsa menüde
-- otomatik olarak o ürünün KATEGORİSİNİN emojisi kullanılıyor. Bu SQL,
-- "hiç dokunulmamış" (hâlâ varsayılan ☕ olan) ürünleri boşa çekip bu
-- otomatik davranışı devreye sokuyor.
--
-- NOT: Eğer bilerek "☕" seçtiğin bir ürün varsa (örn. gerçekten kahve
-- fincanı emojili bir ürün), bu satır onu da boşaltıp kategori ikonuna
-- çevirecek — istersen admin panelden o ürüne emojiyi elle tekrar girip
-- "☕" yazabilirsin, otomatik geri gelmeyecek şekilde sabitlenir.
-- ============================================================

ALTER TABLE `products`
  MODIFY COLUMN `glyph` VARCHAR(10) NULL DEFAULT NULL;

UPDATE `products` SET `glyph` = NULL WHERE `glyph` = '☕';
