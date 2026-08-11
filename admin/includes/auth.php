<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config.php';

function is_logged_in(): bool {
    return !empty($_SESSION['admin_id']);
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(csrf_token()) . '">';
}

function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        die('Geçersiz istek (oturum süresi dolmuş olabilir). Sayfayı yenileyip tekrar deneyin.');
    }
}

function set_flash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function get_flash(): ?array {
    if (empty($_SESSION['flash'])) return null;
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}

/**
 * Yüklenen fotoğrafı doğrular, benzersiz bir isimle
 * uploads/{$subdir}/ altına kaydeder ve dosya adını döner.
 * Hata varsa RuntimeException fırlatır. Foto seçilmediyse null döner.
 * $subdir örn. 'products' veya 'categories'.
 */
function handle_photo_upload(array $file, string $subdir = 'products'): ?string {
    if (empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Fotoğraf yüklenemedi (hata kodu: ' . $file['error'] . ').');
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Fotoğraf 5MB\'dan büyük olamaz.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Sadece JPG, PNG veya WEBP yükleyebilirsin.');
    }

    $subdir = trim($subdir, '/');
    $dir = __DIR__ . '/../../uploads/' . $subdir . '/';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $filename = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . $filename)) {
        throw new RuntimeException('Fotoğraf kaydedilemedi (klasör yazılabilir mi kontrol et).');
    }
    return $filename;
}

/**
 * Kategori/ürün ikon seçici için önerilen emoji listesi — kafe/pastane
 * temalı, sık kullanılan bir set. picker JS'i bu diziyi PHP'den
 * (json_encode ile) alıp popover'ı oluşturur.
 */
function icon_picker_emojis(): array {
    return [
        '☕','🍵','🧋','🥤','🧃','🥛','🍶','🍺','🍷','🥂','🍸','🍹','🧉','🍾',
        '🍰','🎂','🧁','🍮','🍭','🍬','🍫','🍩','🍪','🥧','🍦','🍨','🍧',
        '🥐','🥯','🍞','🥖','🧀','🥑','🍳','🥞','🧇','🥗','🥙','🌮','🌯',
        '🥪','🍔','🍟','🌭','🍕','🥨','🍿','🧆','🍜','🍲','🍱','🍣','🍤',
        '🥟','🍚','🍙','🍡','🍇','🍉','🍓','🍒','🍑','🍊','🍋','🍌','🍍',
        '🥝','🍏','🍎','🌰','🍯','🧊','✨','💐','🌸',
    ];
}
