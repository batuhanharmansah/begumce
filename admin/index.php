<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$catCount = $prodCount = 0;
$dbError = null;
try {
    $catCount  = (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    $prodCount = (int) db()->query('SELECT COUNT(*) FROM products')->fetchColumn();
} catch (Throwable $e) {
    $dbError = 'Veritabanına bağlanılamadı. config.php içindeki bilgileri kontrol et.';
}

$pageTitle = 'Panel';
$activeNav = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<h1>Merhaba, <?= htmlspecialchars($_SESSION['admin_username'] ?? '') ?> 👋</h1>

<?php if ($dbError): ?>
  <div class="card"><strong>Bağlantı hatası:</strong> <?= htmlspecialchars($dbError) ?></div>
<?php else: ?>
  <div class="row">
    <div class="card">
      <div class="muted">Kategori</div>
      <div style="font-size:32px; font-weight:800;"><?= $catCount ?></div>
      <a class="btn small ghost" href="categories.php" style="margin-top:10px;">Yönet →</a>
    </div>
    <div class="card">
      <div class="muted">Ürün</div>
      <div style="font-size:32px; font-weight:800;"><?= $prodCount ?></div>
      <a class="btn small ghost" href="products.php" style="margin-top:10px;">Yönet →</a>
    </div>
  </div>
  <div class="card">
    <strong>Hızlı erişim</strong>
    <p class="muted" style="margin-top:6px;">Site ayarları (adres, telefon, Instagram, çalışma saatleri) için <a href="settings.php" style="color:var(--coral); font-weight:700;">Ayarlar</a> sayfasına git.</p>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
