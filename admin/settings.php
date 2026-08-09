<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$fields = [
    'address'   => 'Adres',
    'phone'     => 'Telefon',
    'instagram' => 'Instagram kullanıcı adı (@ olmadan)',
    'hours'     => 'Çalışma saatleri',
    'maps_url'  => 'Google Maps linki',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        $stmt = db()->prepare('INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)');
        foreach (array_keys($fields) as $key) {
            $stmt->execute([$key, trim($_POST[$key] ?? '')]);
        }
        set_flash('ok', 'Ayarlar kaydedildi.');
    } catch (Throwable $e) {
        set_flash('err', 'Kaydedilemedi: ' . $e->getMessage());
    }
    header('Location: settings.php');
    exit;
}

$dbError = null;
$values = [];
try {
    $rows = db()->query('SELECT `key`, `value` FROM settings')->fetchAll();
    foreach ($rows as $r) { $values[$r['key']] = $r['value']; }
} catch (Throwable $e) {
    $dbError = 'Veritabanına bağlanılamadı. config.php içindeki bilgileri kontrol et.';
}

$pageTitle = 'Ayarlar';
$activeNav = 'settings';
require __DIR__ . '/includes/header.php';
?>
<h1>Site Ayarları</h1>

<?php if ($dbError): ?>
  <div class="card"><?= htmlspecialchars($dbError) ?></div>
<?php else: ?>
  <div class="card" style="max-width:480px;">
    <form method="post">
      <?= csrf_field() ?>
      <?php foreach ($fields as $key => $label): ?>
        <label><?= htmlspecialchars($label) ?></label>
        <input type="text" name="<?= $key ?>" value="<?= htmlspecialchars($values[$key] ?? '') ?>">
      <?php endforeach; ?>
      <button class="btn" type="submit" style="margin-top:18px;">Kaydet</button>
    </form>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
