-- ============================================================
-- Begümce — veritabanı şeması
-- phpMyAdmin'de: "İçe Aktar" (Import) sekmesinden bu dosyayı seç.
-- Not: Aşağıdaki "CREATE DATABASE" satırı çoğu paylaşımlı hosting'de
-- (veritabanı zaten oluşturulmuş olacağından) gerekmeyebilir — eğer
-- phpMyAdmin sende hazır bir veritabanının İÇİNDE çalışıyorsa o iki
-- satırı (CREATE DATABASE / USE) atlayıp devamından çalıştırabilirsin.
-- ============================================================

CREATE DATABASE IF NOT EXISTS `begumce_kafe`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `begumce_kafe`;

-- ---------- Admin kullanıcıları ----------
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Menü kategorileri ----------
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `icon` VARCHAR(10) NOT NULL DEFAULT '☕',
  `photo` VARCHAR(255) NULL DEFAULT NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Ürünler ----------
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `description` VARCHAR(255) NOT NULL DEFAULT '',
  `price` DECIMAL(10,2) NULL DEFAULT NULL,
  `photo` VARCHAR(255) NULL DEFAULT NULL,
  `glyph` VARCHAR(10) NULL DEFAULT NULL, -- boşsa (NULL) menüde kategori ikonu kullanılır
  `card_color` VARCHAR(10) NOT NULL DEFAULT 'c1',
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `is_sold_out` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_products_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Kampanyalar (popup) ----------
CREATE TABLE IF NOT EXISTS `campaigns` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `body` VARCHAR(600) NOT NULL DEFAULT '',
  `photo` VARCHAR(255) NULL DEFAULT NULL,
  `bundle_price` DECIMAL(10,2) NULL DEFAULT NULL, -- toplu/paket fiyat (boşsa yok)
  `starts_on` DATE NULL DEFAULT NULL,
  `ends_on` DATE NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Kampanyadaki ürünler + kampanya fiyatı ----------
CREATE TABLE IF NOT EXISTS `campaign_products` (
  `campaign_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `campaign_price` DECIMAL(10,2) NULL,
  PRIMARY KEY (`campaign_id`, `product_id`),
  CONSTRAINT `fk_cp_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cp_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Site ayarları (adres, telefon, instagram, saatler...) ----------
CREATE TABLE IF NOT EXISTS `settings` (
  `key` VARCHAR(50) PRIMARY KEY,
  `value` VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Başlangıç verisi
-- ============================================================

-- Admin girişi — kullanıcı adı: admin  şifre: Begumce2971!
-- ÖNEMLİ: giriş yaptıktan hemen sonra "Şifre Değiştir" ekranından bu şifreyi değiştir.
INSERT INTO `admin_users` (`username`, `password_hash`) VALUES
  ('admin', '$2b$10$n.aVlhTRvve.EiobgmiYW.DcZeChKuPV0/TlEBxv0cei2.TdGv026');

INSERT INTO `categories` (`id`, `name`, `icon`, `sort_order`) VALUES
  (1, 'Kahve', '☕', 1),
  (2, 'Tatlı', '🍰', 2),
  (3, 'Atıştırmalık', '🥐', 3);

INSERT INTO `products`
  (`category_id`, `name`, `description`, `price`, `glyph`, `card_color`, `sort_order`) VALUES
  (1, 'Karamelli Krema', 'Tuzlu karamel, çift shot espresso', NULL, '🍮', 'c1', 1),
  (1, 'Fındıklı Flat White', 'Ev yapımı fındık sütü', NULL, '🌰', 'c5', 2),
  (1, 'Portakallı Espresso Tonic', 'Soğuk, ferah, turunçlu', NULL, '🧊', 'c3', 3),
  (2, 'Limonlu Bazlama Kek', 'Ekşimsi, hafif', NULL, '🍋', 'c2', 1),
  (2, 'Deniz Tuzlu Brownie', '%70 bitter çikolata', NULL, '🍫', 'c4', 2),
  (2, 'Şeftalili Cheesecake', 'Mevsimlik', NULL, '🍑', 'c1', 3),
  (3, 'Avokadolu Tost', 'Ekşi mayalı ekmek', NULL, '🥑', 'c3', 1),
  (3, 'Peynir Tabağı', '3 çeşit, reçel eşliğinde', NULL, '🧀', 'c5', 2),
  (3, 'Renkli Kinoa Salata', 'Mevsim sebzeleri', NULL, '🥗', 'c2', 3);

INSERT INTO `settings` (`key`, `value`) VALUES
  ('address', 'Aşağı Kayabaşı, Atatürk Blv. Metropol Konutları A Blok No 42/43, 51000 Niğde Merkez/Niğde'),
  ('phone', '0533 248 26 34'),
  ('instagram', ''),
  ('hours', 'Her gün 08:00 – 23:00'),
  ('maps_url', 'https://www.google.com/maps/place//data=!4m2!3m1!1s0x1529ddbea397739d:0x9f806dee412bf190');
