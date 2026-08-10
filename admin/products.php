<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$colors = ['c1' => 'Mercan', 'c2' => 'Limon', 'c3' => 'Tarçın', 'c4' => 'Üzüm', 'c5' => 'Mürekkep'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'delete') {
            $id = (int) $_POST['id'];
            $stmt = db()->prepare('SELECT photo FROM products WHERE id = ?');
            $stmt->execute([$id]);
            if ($row = $stmt->fetch()) {
                if (!empty($row['photo'])) {
                    @unlink(__DIR__ . '/../uploads/products/' . $row['photo']);
                }
                db()->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
                set_flash('ok', 'Ürün silindi.');
            }
        } elseif ($action === 'save') {
            $id          = (int) ($_POST['id'] ?? 0);
            $categoryId  = (int) ($_POST['category_id'] ?? 0);
            $name        = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $priceRaw    = trim($_POST['price'] ?? '');
            $price       = $priceRaw === '' ? null : (float) str_replace(',', '.', $priceRaw);
            $glyph       = trim($_POST['glyph'] ?? '☕') ?: '☕';
            $cardColor   = in_array($_POST['card_color'] ?? '', array_keys($colors), true) ? $_POST['card_color'] : 'c1';
            $sortOrder   = (int) ($_POST['sort_order'] ?? 0);
            $isActive    = isset($_POST['is_active']) ? 1 : 0;

            if ($name === '' || $categoryId <= 0) {
                throw new RuntimeException('Ürün adı ve kategori zorunlu.');
            }

            $newPhoto = handle_photo_upload($_FILES['photo'] ?? []);
            $removePhoto = !empty($_POST['remove_photo']);

            if ($id > 0) {
                // mevcut fotoğrafı gerektiğinde koru / değiştir / kaldır
                $stmt = db()->prepare('SELECT photo FROM products WHERE id = ?');
                $stmt->execute([$id]);
                $existing = $stmt->fetch();
                $photo = $existing['photo'] ?? null;

                if ($newPhoto) {
                    if ($photo) @unlink(__DIR__ . '/../uploads/products/' . $photo);
                    $photo = $newPhoto;
                } elseif ($removePhoto) {
                    if ($photo) @unlink(__DIR__ . '/../uploads/products/' . $photo);
                    $photo = null;
                }

                $stmt = db()->prepare('UPDATE products SET category_id=?, name=?, description=?, price=?, photo=?, glyph=?, card_color=?, sort_order=?, is_active=? WHERE id=?');
                $stmt->execute([$categoryId, $name, $description, $price, $photo, $glyph, $cardColor, $sortOrder, $isActive, $id]);
                set_flash('ok', 'Ürün güncellendi.');
            } else {
                $stmt = db()->prepare('INSERT INTO products (category_id, name, description, price, photo, glyph, card_color, sort_order, is_active) VALUES (?,?,?,?,?,?,?,?,?)');
                $stmt->execute([$categoryId, $name, $description, $price, $newPhoto, $glyph, $cardColor, $sortOrder, $isActive]);
                set_flash('ok', 'Ürün eklendi.');
            }
        }
    } catch (Throwable $e) {
        set_flash('err', 'İşlem başarısız: ' . $e->getMessage());
    }
    header('Location: products.php');
    exit;
}

$dbError = null;
$categories = [];
$products = [];
$editing = null;
$catFilter = isset($_GET['cat']) ? (int) $_GET['cat'] : 0; // 0 = Tümü

try {
    $categories = db()->query('SELECT id, name FROM categories ORDER BY sort_order, id')->fetchAll();

    if (isset($_GET['edit'])) {
        $stmt = db()->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([(int) $_GET['edit']]);
        $editing = $stmt->fetch() ?: null;
    } elseif (isset($_GET['new'])) {
        $editing = [
            'id' => 0, 'category_id' => $categories[0]['id'] ?? 0, 'name' => '', 'description' => '',
            'price' => '', 'photo' => null, 'glyph' => '☕', 'card_color' => 'c1', 'sort_order' => 0, 'is_active' => 1,
        ];
    }

    if ($editing === null) {
        if ($catFilter > 0) {
            $stmt = db()->prepare('
                SELECT p.*, c.name AS category_name
                FROM products p JOIN categories c ON c.id = p.category_id
                WHERE p.category_id = ?
                ORDER BY c.sort_order, p.sort_order, p.id
            ');
            $stmt->execute([$catFilter]);
            $products = $stmt->fetchAll();
        } else {
            $products = db()->query('
                SELECT p.*, c.name AS category_name
                FROM products p JOIN categories c ON c.id = p.category_id
                ORDER BY c.sort_order, p.sort_order, p.id
            ')->fetchAll();
        }
    }
} catch (Throwable $e) {
    $dbError = 'Veritabanına bağlanılamadı. config.php içindeki bilgileri kontrol et.';
}

$pageTitle = 'Ürünler';
$activeNav = 'products';
require __DIR__ . '/includes/header.php';
?>
<h1>Ürünler</h1>

<?php if ($dbError): ?>
  <div class="card"><?= htmlspecialchars($dbError) ?></div>

<?php elseif ($editing !== null): ?>

  <?php if (empty($categories)): ?>
    <div class="card">Önce en az bir <a href="categories.php" style="color:var(--coral); font-weight:700;">kategori</a> oluşturman gerekiyor.</div>
  <?php else: ?>
  <div class="card" style="max-width:520px;">
    <strong><?= $editing['id'] ? 'Ürünü düzenle' : 'Yeni ürün' ?></strong>
    <form method="post" enctype="multipart/form-data" style="margin-top:10px;">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int) $editing['id'] ?>">

      <label>Kategori</label>
      <select name="category_id" required>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int) $c['id'] ?>" <?= $c['id'] == $editing['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
      </select>

      <label>Ürün adı</label>
      <input type="text" name="name" required value="<?= htmlspecialchars($editing['name']) ?>">

      <label>Açıklama</label>
      <textarea name="description"><?= htmlspecialchars($editing['description']) ?></textarea>

      <div class="row">
        <div>
          <label>Fiyat (₺, boş bırakılabilir)</label>
          <input type="text" name="price" value="<?= $editing['price'] !== null && $editing['price'] !== '' ? htmlspecialchars((string)$editing['price']) : '' ?>" placeholder="örn. 145">
        </div>
        <div>
          <label>Sıra</label>
          <input type="number" name="sort_order" value="<?= (int) $editing['sort_order'] ?>">
        </div>
      </div>

      <label>Emoji (fotoğraf yoksa kart üzerinde gösterilir)</label>
      <input type="text" name="glyph" maxlength="4" value="<?= htmlspecialchars($editing['glyph']) ?>">

      <label>Kart rengi</label>
      <div class="swatches">
        <?php $swMap = ['c1'=>'#FF4D75','c2'=>'#D8F23C','c3'=>'#FF7A3D','c4'=>'#7B2D8E','c5'=>'#211016']; ?>
        <?php foreach ($colors as $key => $label): ?>
          <label class="swatch-opt <?= $editing['card_color'] === $key ? 'checked' : '' ?>" style="background:<?= $swMap[$key] ?>" title="<?= htmlspecialchars($label) ?>">
            <input type="radio" name="card_color" value="<?= $key ?>" <?= $editing['card_color'] === $key ? 'checked' : '' ?>
              onclick="document.querySelectorAll('.swatch-opt').forEach(function(el){el.classList.remove('checked')}); this.parentElement.classList.add('checked');">
          </label>
        <?php endforeach; ?>
      </div>

      <label>Fotoğraf (JPG/PNG/WEBP, opsiyonel)</label>
      <?php if (!empty($editing['photo'])): ?>
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
          <img src="../uploads/products/<?= htmlspecialchars($editing['photo']) ?>" class="thumb-sm" alt="">
          <label style="display:inline-flex; align-items:center; gap:6px; font-weight:500; font-size:13px;">
            <input type="checkbox" name="remove_photo" value="1" style="width:auto;"> Fotoğrafı kaldır
          </label>
        </div>
      <?php endif; ?>
      <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">

      <label style="display:flex; align-items:center; gap:8px; margin-top:16px;">
        <input type="checkbox" name="is_active" value="1" style="width:auto;" <?= $editing['is_active'] ? 'checked' : '' ?>>
        <span style="font-weight:600;">Sitede görünsün</span>
      </label>

      <div style="display:flex; gap:10px; margin-top:20px;">
        <button class="btn" type="submit">Kaydet</button>
        <a class="btn ghost" href="products.php">Vazgeç</a>
      </div>
    </form>
  </div>
  <?php endif; ?>

<?php else: ?>

  <a class="btn" href="products.php?new=1" style="margin-bottom:18px; display:inline-flex;">+ Yeni ürün</a>

  <?php if ($categories): ?>
  <div class="filter-row">
    <a class="filter-pill <?= $catFilter === 0 ? 'active' : '' ?>" href="products.php">Tümü</a>
    <?php foreach ($categories as $c): ?>
      <a class="filter-pill <?= $catFilter === (int) $c['id'] ? 'active' : '' ?>" href="products.php?cat=<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php foreach ($products as $p): $fid = 'p' . (int)$p['id']; ?>
  <form id="del-<?= $fid ?>" method="post" action="products.php" onsubmit="return confirm('Bu ürünü silmek istediğine emin misin?');">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
  </form>
  <?php endforeach; ?>

  <div class="card">
    <table>
      <thead><tr><th></th><th>Ürün</th><th>Kategori</th><th>Fiyat</th><th>Durum</th><th></th></tr></thead>
      <tbody>
      <?php if (!$products): ?>
        <tr><td colspan="6" class="empty">Henüz ürün yok.</td></tr>
      <?php endif; ?>
      <?php foreach ($products as $p): $fid = 'p' . (int)$p['id']; ?>
        <tr>
          <td>
            <?php if (!empty($p['photo'])): ?>
              <img class="thumb-sm" src="../uploads/products/<?= htmlspecialchars($p['photo']) ?>" alt="">
            <?php else: ?>
              <div class="thumb-sm" style="display:flex; align-items:center; justify-content:center; font-size:20px;"><?= $p['glyph'] ?></div>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($p['name']) ?><br><span class="muted"><?= htmlspecialchars($p['description']) ?></span></td>
          <td><?= htmlspecialchars($p['category_name']) ?></td>
          <td><?= $p['price'] !== null ? number_format((float)$p['price'], 2, ',', '.') . ' ₺' : '—' ?></td>
          <td><?= $p['is_active'] ? '✅ Görünür' : '🚫 Gizli' ?></td>
          <td class="actions">
            <a class="btn small ghost" href="products.php?edit=<?= (int) $p['id'] ?>">Düzenle</a>
            <button form="del-<?= $fid ?>" class="btn small danger" type="submit">Sil</button>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
