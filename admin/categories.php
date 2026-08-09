<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'create') {
            $stmt = db()->prepare('INSERT INTO categories (name, icon, sort_order) VALUES (?, ?, ?)');
            $stmt->execute([
                trim($_POST['name'] ?? ''),
                trim($_POST['icon'] ?? '☕') ?: '☕',
                (int) ($_POST['sort_order'] ?? 0),
            ]);
            set_flash('ok', 'Kategori eklendi.');
        } elseif ($action === 'update') {
            $stmt = db()->prepare('UPDATE categories SET name = ?, icon = ?, sort_order = ? WHERE id = ?');
            $stmt->execute([
                trim($_POST['name'] ?? ''),
                trim($_POST['icon'] ?? '☕') ?: '☕',
                (int) ($_POST['sort_order'] ?? 0),
                (int) $_POST['id'],
            ]);
            set_flash('ok', 'Kategori güncellendi.');
        } elseif ($action === 'delete') {
            $stmt = db()->prepare('DELETE FROM categories WHERE id = ?');
            $stmt->execute([(int) $_POST['id']]);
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

$pageTitle = 'Kategoriler';
$activeNav = 'categories';
require __DIR__ . '/includes/header.php';
?>
<h1>Kategoriler</h1>

<?php if ($dbError): ?>
  <div class="card"><?= htmlspecialchars($dbError) ?></div>
<?php else: ?>

<?php foreach ($categories as $cat): $fid = 'cat' . (int)$cat['id']; ?>
  <form id="upd-<?= $fid ?>" method="post" action="categories.php">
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
    <thead><tr><th>İkon</th><th>Ad</th><th>Sıra</th><th>Ürün sayısı</th><th></th></tr></thead>
    <tbody>
    <?php if (!$categories): ?>
      <tr><td colspan="5" class="empty">Henüz kategori yok.</td></tr>
    <?php endif; ?>
    <?php foreach ($categories as $cat): $fid = 'cat' . (int)$cat['id']; ?>
      <tr>
        <td style="width:70px;"><input form="upd-<?= $fid ?>" type="text" name="icon" value="<?= htmlspecialchars($cat['icon']) ?>" style="width:56px; text-align:center;"></td>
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
  <form method="post" style="margin-top:10px;">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="create">
    <label>İkon (emoji)</label>
    <input type="text" name="icon" value="☕" maxlength="4">
    <label>Ad</label>
    <input type="text" name="name" required placeholder="Örn. Soğuk İçecekler">
    <label>Sıra</label>
    <input type="number" name="sort_order" value="0">
    <button class="btn" type="submit" style="margin-top:16px;">Ekle</button>
  </form>
</div>

<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
