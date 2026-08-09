<?php
/**
 * Veritabanı bağlantı bilgileri — ÖRNEK dosya.
 *
 * Bu dosyayı "config.php" adıyla kopyala ve gerçek bilgilerini gir.
 * config.php .gitignore'da — yani gerçek şifren asla git deposuna
 * (dolayısıyla GitHub'a) gitmez.
 *
 * Yerelde (MAMP): DB_HOST='127.0.0.1', DB_PORT='8889', DB_USER='root', DB_PASS='root'
 * Canlıda (Natro/cPanel): DB_HOST='localhost', DB_PORT='3306', cPanel'in verdiği
 * "u123456_..." önekli kullanıcı adı/veritabanı adı ve belirlediğin şifre.
 */
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'veritabani_adi');
define('DB_USER', 'kullanici_adi');
define('DB_PASS', 'sifren');

/**
 * Tekil PDO bağlantısı döner. Bağlantı kurulamazsa exception fırlatır,
 * çağıran taraf (index.php / admin sayfaları) bunu yakalayıp uygun
 * şekilde kullanıcıya mesaj gösterir.
 */
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}
