<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/../partials/concepts.php';

$registry = concepts_registry();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        $id = (string) ($_POST['concept'] ?? '');
        $on = !empty($_POST['on']);
        if (!isset($registry[$id])) {
            throw new RuntimeException('Bilinmeyen konsept.');
        }
        $newVal = $on ? $id : '';
        db()->prepare('INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)')
            ->execute(['concept_active', $newVal]);
        // eski "newyear" ayarıyla çakışmasın
        db()->prepare('INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)')
            ->execute(['newyear', $newVal === 'newyear' ? '1' : '0']);
        set_flash('ok', $on ? $registry[$id]['icon'] . ' ' . $registry[$id]['label'] . ' konsepti açıldı. (Diğer konseptler kapatıldı.)' : $registry[$id]['label'] . ' konsepti kapatıldı.');
    } catch (Throwable $e) {
        set_flash('err', 'Kaydedilemedi: ' . $e->getMessage());
    }
    header('Location: concepts.php');
    exit;
}

$dbError = null;
$settings = [];
try {
    foreach (db()->query('SELECT `key`, `value` FROM settings')->fetchAll() as $r) { $settings[$r['key']] = $r['value']; }
} catch (Throwable $e) {
    $dbError = 'Veritabanına bağlanılamadı. config.php içindeki bilgileri kontrol et.';
}
$activeId = active_concept($settings);

$pageTitle = 'Konseptler';
$activeNav = 'concepts';
require __DIR__ . '/includes/header.php';
?>
<h1>Konseptler</h1>
<p class="muted" style="margin:8px 0 16px;">Bayram/sezon temalarını buradan aç-kapat. Aynı anda tek konsept aktif olur; birini açınca diğeri otomatik kapanır. Hepsi kapalıyken site normal görünür.</p>

<?php if ($dbError): ?>
  <div class="card"><?= htmlspecialchars($dbError) ?></div>
<?php else: ?>
  <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); gap:16px; max-width:980px;">
  <?php foreach ($registry as $id => $c): $on = ($activeId === $id); ?>
    <form method="post" class="card" style="margin:0; border:2px solid <?= $on ? '#2BB673' : 'transparent' ?>;">
      <?= csrf_field() ?>
      <input type="hidden" name="concept" value="<?= htmlspecialchars($id) ?>">
      <input type="hidden" name="on" value="<?= $on ? '' : '1' ?>">
      <div style="display:flex; align-items:center; justify-content:space-between; gap:14px;">
        <div style="display:flex; align-items:center; gap:12px;">
          <div style="font-size:34px; line-height:1;"><?= $c['icon'] ?></div>
          <div>
            <div style="font-size:17px; font-weight:700;"><?= htmlspecialchars($c['label']) ?></div>
            <div style="font-size:12.5px; font-weight:700; margin-top:2px; color:<?= $on ? '#1f8a55' : '#8a8378' ?>;"><?= $on ? '● AKTİF — sitede görünüyor' : '○ Kapalı' ?></div>
          </div>
        </div>
        <button type="submit" role="switch" aria-checked="<?= $on ? 'true' : 'false' ?>" aria-label="<?= htmlspecialchars($c['label']) ?> konseptini aç/kapat"
                style="position:relative; flex:0 0 auto; width:60px; height:34px; border-radius:999px; border:0; cursor:pointer; padding:0; transition:background .2s; background:<?= $on ? '#2BB673' : '#c9c2b6' ?>;">
          <span style="position:absolute; top:4px; left:<?= $on ? '30px' : '4px' ?>; width:26px; height:26px; border-radius:50%; background:#fff; box-shadow:0 2px 6px rgba(0,0,0,.3); transition:left .2s;"></span>
        </button>
      </div>
      <p class="muted" style="margin:12px 0 0; font-size:13px; line-height:1.5;"><?= htmlspecialchars($c['desc']) ?></p>
    </form>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
