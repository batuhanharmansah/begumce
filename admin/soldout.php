<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        $id = (int) ($_POST['id'] ?? 0);
        $val = !empty($_POST['sold_out']) ? 1 : 0;
        if ($id > 0) {
            db()->prepare('UPDATE products SET is_sold_out = ? WHERE id = ?')->execute([$val, $id]);
            set_flash('ok', $val ? 'Ürün "tükendi" olarak işaretlendi.' : 'Ürün tekrar satışta.');
        }
    } catch (Throwable $e) {
        set_flash('err', 'İşlem başarısız. (migration_tukendi.sql çalıştırıldı mı?)');
    }
    $q = trim($_POST['q'] ?? '');
    header('Location: soldout.php' . ($q !== '' ? '?q=' . urlencode($q) : ''));
    exit;
}

$dbError = null;
$products = [];
try {
    $products = db()->query('
        SELECT p.id, p.name, p.is_sold_out, c.name AS category_name
        FROM products p JOIN categories c ON c.id = p.category_id
        WHERE p.is_active = 1
        ORDER BY p.is_sold_out DESC, c.sort_order, p.sort_order, p.id
    ')->fetchAll();
} catch (Throwable $e) {
    $dbError = 'Veritabanı hatası. migration_tukendi.sql dosyasını phpMyAdmin\'de çalıştırdın mı?';
}

$pageTitle = 'Tükendi';
$activeNav = 'soldout';
require __DIR__ . '/includes/header.php';
?>
<h1>Tükendi</h1>
<p class="muted" style="margin:8px 0 14px;">Ürünü ara, “Tükendi yap”a bas — menüde “üzgünüz, tükendi” yazısı görünür. Tekrar gelince “Satışa al”.</p>

<?php if ($dbError): ?>
  <div class="card"><?= htmlspecialchars($dbError) ?></div>
<?php else: ?>
  <input type="search" id="soSearch" placeholder="Ürün ara…" autocomplete="off" autofocus
         value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" style="max-width:420px; margin-bottom:14px;">
  <div class="card">
    <table>
      <thead><tr><th>Ürün</th><th>Kategori</th><th>Durum</th><th></th></tr></thead>
      <tbody id="soBody">
      <?php if (!$products): ?>
        <tr><td colspan="4" class="empty">Ürün yok.</td></tr>
      <?php endif; ?>
      <?php foreach ($products as $p): ?>
        <tr data-name="<?= htmlspecialchars(mb_strtolower($p['name'] . ' ' . $p['category_name'], 'UTF-8')) ?>">
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td class="muted"><?= htmlspecialchars($p['category_name']) ?></td>
          <td><?= $p['is_sold_out'] ? '🥺 Tükendi' : '✅ Satışta' ?></td>
          <td class="actions">
            <form method="post" style="margin:0;">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
              <input type="hidden" name="q" class="soQ" value="">
              <?php if ($p['is_sold_out']): ?>
                <button class="btn small ghost" type="submit">Satışa al</button>
              <?php else: ?>
                <input type="hidden" name="sold_out" value="1">
                <button class="btn small danger" type="submit">Tükendi yap</button>
              <?php endif; ?>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <script>
  (function(){
    var input = document.getElementById('soSearch');
    var rows = document.querySelectorAll('#soBody tr[data-name]');
    function trLower(s){ return s.toLocaleLowerCase('tr-TR'); }
    function filter(){
      var q = trLower(input.value.trim());
      rows.forEach(function(r){
        r.style.display = (!q || r.getAttribute('data-name').indexOf(q) !== -1) ? '' : 'none';
      });
      document.querySelectorAll('.soQ').forEach(function(i){ i.value = input.value.trim(); });
    }
    input.addEventListener('input', filter);
    filter();
  })();
  </script>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
