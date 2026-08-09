<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $current = (string) ($_POST['current_password'] ?? '');
    $new1 = (string) ($_POST['new_password'] ?? '');
    $new2 = (string) ($_POST['new_password2'] ?? '');

    try {
        $stmt = db()->prepare('SELECT password_hash FROM admin_users WHERE id = ?');
        $stmt->execute([$_SESSION['admin_id']]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($current, $row['password_hash'])) {
            set_flash('err', 'Mevcut şifre yanlış.');
        } elseif (strlen($new1) < 8) {
            set_flash('err', 'Yeni şifre en az 8 karakter olmalı.');
        } elseif ($new1 !== $new2) {
            set_flash('err', 'Yeni şifreler birbiriyle uyuşmuyor.');
        } else {
            $hash = password_hash($new1, PASSWORD_DEFAULT);
            $upd = db()->prepare('UPDATE admin_users SET password_hash = ? WHERE id = ?');
            $upd->execute([$hash, $_SESSION['admin_id']]);
            set_flash('ok', 'Şifren güncellendi.');
        }
    } catch (Throwable $e) {
        set_flash('err', 'Veritabanı hatası: işlem tamamlanamadı.');
    }
    header('Location: change-password.php');
    exit;
}

$pageTitle = 'Şifre Değiştir';
$activeNav = 'password';
require __DIR__ . '/includes/header.php';
?>
<h1>Şifre Değiştir</h1>
<div class="card" style="max-width:420px;">
  <form method="post">
    <?= csrf_field() ?>
    <label>Mevcut şifre</label>
    <input type="password" name="current_password" required>
    <label>Yeni şifre</label>
    <input type="password" name="new_password" required minlength="8">
    <label>Yeni şifre (tekrar)</label>
    <input type="password" name="new_password2" required minlength="8">
    <button class="btn" type="submit" style="margin-top:18px;">Güncelle</button>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
