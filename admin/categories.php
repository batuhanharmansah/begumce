<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'create') {
            $name  = trim($_POST['name'] ?? '');
            $icon  = trim($_POST['icon'] ?? '☕') ?: '☕';
            $sort  = (int) ($_POST['sort_order'] ?? 0);
            $photo = handle_photo_upload($_FILES['photo'] ?? [], 'categories');

            $stmt = db()->prepare('INSERT INTO categories (name, icon, photo, sort_order) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $icon, $photo, $sort]);
            set_flash('ok', 'Kategori eklendi.');
        } elseif ($action === 'update') {
            $id = (int) $_POST['id'];
            $name = trim($_POST['name'] ?? '');
            $icon = trim($_POST['icon'] ?? '☕') ?: '☕';
            $sort = (int) ($_POST['sort_order'] ?? 0);

            $stmt = db()->prepare('SELECT photo FROM categories WHERE id = ?');
            $stmt->execute([$id]);
            $existing = $stmt->fetch();
            $photo = $existing['photo'] ?? null;

            $newPhoto = handle_photo_upload($_FILES['photo'] ?? [], 'categories');
            $removePhoto = !empty($_POST['remove_photo']);

            if ($newPhoto) {
                if ($photo) @unlink(__DIR__ . '/../uploads/categories/' . $photo);
                $photo = $newPhoto;
            } elseif ($removePhoto) {
                if ($photo) @unlink(__DIR__ . '/../uploads/categories/' . $photo);
                $photo = null;
            }

            $stmt = db()->prepare('UPDATE categories SET name = ?, icon = ?, photo = ?, sort_order = ? WHERE id = ?');
            $stmt->execute([$name, $icon, $photo, $sort, $id]);
            set_flash('ok', 'Kategori güncellendi.');
        } elseif ($action === 'delete') {
            $id = (int) $_POST['id'];
            $stmt = db()->prepare('SELECT photo FROM categories WHERE id = ?');
            $stmt->execute([$id]);
            if ($row = $stmt->fetch()) {
                if (!empty($row['photo'])) {
                    @unlink(__DIR__ . '/../uploads/categories/' . $row['photo']);
                }
            }
            db()->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
            set_flash('ok', 'Kategori ve içindeki tüm ürünler silindi.');
        }
    } catch (Throwable $e) {
        set_flash('err', 'İşlem başarısız: ' . $e->getMessage());
    }
    header('Location: categories.php');
    exit;
}

$dbError = null;
$categories = [];
try {
    $categories = db()->query('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count FROM categories c ORDER BY sort_order, id')->fetchAll();
} catch (Throwable $e) {
    $dbError = 'Veritabanına bağlanılamadı. config.php içindeki bilgileri kontrol et.';
}

$emojiSet = icon_picker_emojis();

$pageTitle = 'Kategoriler';
$activeNav = 'categories';
require __DIR__ . '/includes/header.php';
?>
<h1>Kategoriler</h1>
<p class="muted" style="margin:-10px 0 18px;">Bir kategoriye fotoğraf eklersen menüde o kullanılır; fotoğraf yoksa ikon gösterilir.</p>

<?php if ($dbError): ?>
  <div class="card"><?= htmlspecialchars($dbError) ?></div>
<?php else: ?>

<?php foreach ($categories as $cat): $fid = 'cat' . (int)$cat['id']; ?>
  <form id="upd-<?= $fid ?>" method="post" action="categories.php" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
  </form>
  <form id="del-<?= $fid ?>" method="post" action="categories.php" onsubmit="return confirm('Bu kategori ve içindeki tüm ürünler silinecek. Emin misin?');">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
  </form>
<?php endforeach; ?>

<div class="card">
  <table>
    <thead><tr><th>İkon</th><th>Fotoğraf</th><th>Ad</th><th>Sıra</th><th>Ürün sayısı</th><th></th></tr></thead>
    <tbody>
    <?php if (!$categories): ?>
      <tr><td colspan="6" class="empty">Henüz kategori yok.</td></tr>
    <?php endif; ?>
    <?php foreach ($categories as $cat): $fid = 'cat' . (int)$cat['id']; ?>
      <tr>
        <td style="width:56px;">
          <div class="icon-picker">
            <button type="button" class="icon-picker-btn"><?= htmlspecialchars($cat['icon']) ?></button>
            <input type="hidden" form="upd-<?= $fid ?>" name="icon" value="<?= htmlspecialchars($cat['icon']) ?>">
            <div class="icon-picker-panel" hidden>
              <?php foreach ($emojiSet as $e): ?><button type="button" class="icon-opt"><?= $e ?></button><?php endforeach; ?>
            </div>
          </div>
        </td>
        <td style="width:150px;">
          <?php if (!empty($cat['photo'])): ?>
            <div style="display:flex; align-items:center; gap:8px;">
              <img class="thumb-sm" src="../uploads/categories/<?= htmlspecialchars($cat['photo']) ?>" alt="">
              <label style="display:flex; align-items:center; gap:4px; font-weight:500; font-size:11.5px; margin:0;">
                <input type="checkbox" form="upd-<?= $fid ?>" name="remove_photo" value="1" style="width:auto;"> kaldır
              </label>
            </div>
          <?php else: ?>
            <input type="file" form="upd-<?= $fid ?>" name="photo" accept="image/jpeg,image/png,image/webp" style="font-size:11px; padding:4px;">
          <?php endif; ?>
        </td>
        <td><input form="upd-<?= $fid ?>" type="text" name="name" value="<?= htmlspecialchars($cat['name']) ?>" required></td>
        <td style="width:80px;"><input form="upd-<?= $fid ?>" type="number" name="sort_order" value="<?= (int)$cat['sort_order'] ?>" style="width:64px;"></td>
        <td class="muted"><?= (int)$cat['product_count'] ?> ürün</td>
        <td class="actions">
          <button form="upd-<?= $fid ?>" class="btn small" type="submit">Kaydet</button>
          <button form="del-<?= $fid ?>" class="btn small danger" type="submit">Sil</button>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="card" style="max-width:420px;">
  <strong>Yeni kategori</strong>
  <form method="post" enctype="multipart/form-data" style="margin-top:10px;">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="create">

    <label>İkon</label>
    <div class="icon-picker">
      <button type="button" class="icon-picker-btn">☕</button>
      <input type="hidden" name="icon" value="☕">
      <div class="icon-picker-panel" hidden>
        <?php foreach ($emojiSet as $e): ?><button type="button" class="icon-opt"><?= $e ?></button><?php endforeach; ?>
      </div>
    </div>

    <label>Fotoğraf (opsiyonel — yoksa ikon kullanılır)</label>
    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">

    <label>Ad</label>
    <input type="text" name="name" required placeholder="Örn. Soğuk İçecekler">
    <label>Sıra</label>
    <input type="number" name="sort_order" value="0">
    <button class="btn" type="submit" style="margin-top:16px;">Ekle</button>
  </form>
</div>

<?php endif; ?>
<script>
(function(){
  function closeAllPanels(except){
    document.querySelectorAll('.icon-picker-panel').forEach(function(p){
      if (p !== except) p.hidden = true;
    });
  }
  document.addEventListener('click', function(e){
    var btn = e.target.closest('.icon-picker-btn');
    if (btn) {
      var wrap = btn.closest('.icon-picker');
      var panel = wrap.querySelector('.icon-picker-panel');
      var willOpen = panel.hidden;
      closeAllPanels();
      panel.hidden = !willOpen;
      return;
    }
    var opt = e.target.closest('.icon-opt');
    if (opt) {
      var wrap = opt.closest('.icon-picker');
      var emoji = opt.textContent;
      wrap.querySelector('.icon-picker-btn').textContent = emoji;
      wrap.querySelector('input[type=hidden]').value = emoji;
      wrap.querySelector('.icon-picker-panel').hidden = true;
      return;
    }
    if (!e.target.closest('.icon-picker')) closeAllPanels();
  });
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape') closeAllPanels();
  });
})();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
