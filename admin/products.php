<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$colors = [
    'c1'  => 'Mercan',
    'c2'  => 'Limon',
    'c3'  => 'Turuncu',
    'c4'  => 'Üzüm',
    'c5'  => 'Mürekkep',
    'c6'  => 'Altın',
    'c7'  => 'Krem',
    'c8'  => 'Nane',
    'c9'  => 'Gök',
    'c10' => 'Gül',
    'c11' => 'Kahve',
    'c12' => 'Fıstık',
    'c13' => 'Şeftali',
    'c14' => 'Lavanta',
    'c15' => 'Zümrüt',
];

$colorHex = [
    'c1'  => '#FF4D75',
    'c2'  => '#D8F23C',
    'c3'  => '#FF7A3D',
    'c4'  => '#7B2D8E',
    'c5'  => '#211016',
    'c6'  => '#C9A227',
    'c7'  => '#F1D48C',
    'c8'  => '#2BB673',
    'c9'  => '#3D8BFF',
    'c10' => '#E85D8A',
    'c11' => '#6B3E2E',
    'c12' => '#A8C256',
    'c13' => '#F4C095',
    'c14' => '#5C4B8A',
    'c15' => '#0F766E',
];

function products_redirect(?int $catFilter = null): void
{
    $cat = $catFilter;
    if ($cat === null && isset($_POST['return_cat'])) {
        $cat = (int) $_POST['return_cat'];
    }
    if ($cat === null && isset($_GET['cat'])) {
        $cat = (int) $_GET['cat'];
    }
    $url = 'products.php';
    if ($cat && $cat > 0) {
        $url .= '?cat=' . $cat;
    }
    header('Location: ' . $url);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $returnCat = isset($_POST['return_cat']) ? (int) $_POST['return_cat'] : 0;

    try {
        if ($action === 'delete') {
            $id = (int) $_POST['id'];
            $stmt = db()->prepare('SELECT photo, category_id FROM products WHERE id = ?');
            $stmt->execute([$id]);
            if ($row = $stmt->fetch()) {
                if (!empty($row['photo'])) {
                    @unlink(__DIR__ . '/../uploads/products/' . $row['photo']);
                }
                if (!$returnCat) {
                    $returnCat = (int) $row['category_id'];
                }
                db()->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
                set_flash('ok', 'Ürün silindi.');
            }
        } elseif ($action === 'reorder') {
            $order = $_POST['order'] ?? [];
            $categoryId = (int) ($_POST['category_id'] ?? 0);
            if (!is_array($order) || !$order || $categoryId <= 0) {
                throw new RuntimeException('Sıralama verisi eksik. Bir kategori seçip tekrar dene.');
            }
            $stmt = db()->prepare('UPDATE products SET sort_order = ? WHERE id = ? AND category_id = ?');
            $pos = 1;
            foreach ($order as $rawId) {
                $id = (int) $rawId;
                if ($id > 0) {
                    $stmt->execute([$pos, $id, $categoryId]);
                    $pos++;
                }
            }
            $returnCat = $categoryId;
            set_flash('ok', 'Ürün sıralaması kaydedildi. Müşteriler menüde bu sırayı görür.');
        } elseif ($action === 'save') {
            $id          = (int) ($_POST['id'] ?? 0);
            $categoryId  = (int) ($_POST['category_id'] ?? 0);
            $name        = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $priceRaw    = trim($_POST['price'] ?? '');
            $price       = $priceRaw === '' ? null : (float) str_replace(',', '.', $priceRaw);
            $glyph       = trim($_POST['glyph'] ?? '☕') ?: '☕';
            $cardColor   = in_array($_POST['card_color'] ?? '', array_keys($colors), true) ? $_POST['card_color'] : 'c1';
            $isActive    = isset($_POST['is_active']) ? 1 : 0;

            if ($name === '' || $categoryId <= 0) {
                throw new RuntimeException('Ürün adı ve kategori zorunlu.');
            }

            $newPhoto = handle_photo_upload($_FILES['photo'] ?? []);
            $removePhoto = !empty($_POST['remove_photo']);

            if ($id > 0) {
                $stmt = db()->prepare('SELECT photo, sort_order FROM products WHERE id = ?');
                $stmt->execute([$id]);
                $existing = $stmt->fetch();
                $photo = $existing['photo'] ?? null;
                $sortOrder = (int) ($existing['sort_order'] ?? 0);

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
                $stmt = db()->prepare('SELECT COALESCE(MAX(sort_order), 0) FROM products WHERE category_id = ?');
                $stmt->execute([$categoryId]);
                $sortOrder = (int) $stmt->fetchColumn() + 1;

                $stmt = db()->prepare('INSERT INTO products (category_id, name, description, price, photo, glyph, card_color, sort_order, is_active) VALUES (?,?,?,?,?,?,?,?,?)');
                $stmt->execute([$categoryId, $name, $description, $price, $newPhoto, $glyph, $cardColor, $sortOrder, $isActive]);
                set_flash('ok', 'Ürün eklendi.');
            }
            $returnCat = $categoryId;
        }
    } catch (Throwable $e) {
        set_flash('err', 'İşlem başarısız: ' . $e->getMessage());
    }
    products_redirect($returnCat > 0 ? $returnCat : null);
}

$dbError = null;
$categories = [];
$products = [];
$editing = null;
$catFilter = isset($_GET['cat']) ? (int) $_GET['cat'] : 0; // 0 = Tümü
$canReorder = $catFilter > 0;

try {
    $categories = db()->query('SELECT id, name FROM categories ORDER BY sort_order, id')->fetchAll();

    if (isset($_GET['edit'])) {
        $stmt = db()->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([(int) $_GET['edit']]);
        $editing = $stmt->fetch() ?: null;
    } elseif (isset($_GET['new'])) {
        $defaultCat = $catFilter > 0 ? $catFilter : ((int) ($categories[0]['id'] ?? 0));
        $editing = [
            'id' => 0, 'category_id' => $defaultCat, 'name' => '', 'description' => '',
            'price' => '', 'photo' => null, 'glyph' => '☕', 'card_color' => 'c1', 'sort_order' => 0, 'is_active' => 1,
        ];
    }

    if ($editing === null) {
        if ($catFilter > 0) {
            $stmt = db()->prepare('
                SELECT p.*, c.name AS category_name
                FROM products p JOIN categories c ON c.id = p.category_id
                WHERE p.category_id = ?
                ORDER BY p.sort_order, p.id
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

$filterName = '';
if ($catFilter > 0) {
    foreach ($categories as $c) {
        if ((int) $c['id'] === $catFilter) {
            $filterName = $c['name'];
            break;
        }
    }
}

$pageTitle = 'Ürünler';
$activeNav = 'products';
require __DIR__ . '/includes/header.php';
?>

<?php if ($dbError): ?>
  <h1>Ürünler</h1>
  <div class="card"><?= htmlspecialchars($dbError) ?></div>

<?php elseif ($editing !== null): ?>

  <h1>Ürünler</h1>
  <?php if (empty($categories)): ?>
    <div class="card">Önce en az bir <a href="categories.php" style="color:var(--coral); font-weight:700;">kategori</a> oluşturman gerekiyor.</div>
  <?php else: ?>
  <div class="card" style="max-width:520px;">
    <strong><?= $editing['id'] ? 'Ürünü düzenle' : 'Yeni ürün' ?></strong>
    <form method="post" enctype="multipart/form-data" style="margin-top:10px;">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int) $editing['id'] ?>">
      <input type="hidden" name="return_cat" value="<?= (int) ($catFilter ?: $editing['category_id']) ?>">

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

      <label>Fiyat (₺, boş bırakılabilir)</label>
      <input type="text" name="price" value="<?= $editing['price'] !== null && $editing['price'] !== '' ? htmlspecialchars((string)$editing['price']) : '' ?>" placeholder="örn. 145">

      <label>Emoji (fotoğraf yoksa kart üzerinde gösterilir)</label>
      <input type="text" name="glyph" maxlength="8" value="<?= htmlspecialchars($editing['glyph']) ?>">

      <label>Fotoğraf (JPG/PNG/WEBP, opsiyonel)</label>
      <?php if (!empty($editing['photo'])): ?>
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
          <img src="../uploads/products/<?= htmlspecialchars($editing['photo']) ?>" class="thumb-sm" alt="" id="existingPhotoThumb">
          <label style="display:inline-flex; align-items:center; gap:6px; font-weight:500; font-size:13px;">
            <input type="checkbox" name="remove_photo" value="1" style="width:auto;" id="removePhotoChk"> Fotoğrafı kaldır
          </label>
        </div>
      <?php endif; ?>
      <input type="file" name="photo" id="photoInput" accept="image/jpeg,image/png,image/webp">

      <label>Kart rengi &amp; önizleme</label>
      <div class="swatches" id="cardColorSwatches">
        <?php foreach ($colors as $key => $label): ?>
          <label class="swatch-opt <?= $editing['card_color'] === $key ? 'checked' : '' ?>" style="background:<?= htmlspecialchars($colorHex[$key]) ?>" title="<?= htmlspecialchars($label) ?>">
            <input type="radio" name="card_color" value="<?= $key ?>" <?= $editing['card_color'] === $key ? 'checked' : '' ?>>
          </label>
        <?php endforeach; ?>
      </div>
      <?php
        $hasExistingPhoto = !empty($editing['photo']);
        $previewPhotoUrl = $hasExistingPhoto ? '../uploads/products/' . $editing['photo'] : '';
      ?>
      <div class="card-preview m-card <?= htmlspecialchars($editing['card_color'] ?: 'c1') ?>" id="cardPreview" aria-hidden="true">
        <div>
          <div class="thumb" id="cardPreviewThumb"<?= $hasExistingPhoto ? ' style="background-image:url(\'' . htmlspecialchars($previewPhotoUrl, ENT_QUOTES, 'UTF-8') . '\')"' : ' hidden' ?>></div>
          <div class="glyph" id="cardPreviewGlyph"<?= $hasExistingPhoto ? ' hidden' : '' ?>><?= htmlspecialchars($editing['glyph'] ?: '☕') ?></div>
          <h4 id="cardPreviewName"><?= htmlspecialchars($editing['name'] !== '' ? $editing['name'] : 'Örnek ürün') ?></h4>
          <p id="cardPreviewNote"><?= $hasExistingPhoto ? 'Fotoğraflı kart önizlemesi' : 'Seçtiğin renk menüde böyle görünür' ?></p>
        </div>
      </div>
      <style>
        .card-preview{
          margin-top:14px; width:190px; min-height:160px; border-radius:18px; padding:16px;
          box-shadow:0 12px 28px rgba(33,16,22,.18); border:1px solid rgba(201,162,39,.35);
          display:flex; flex-direction:column; justify-content:space-between;
        }
        .card-preview .thumb{
          width:100%; aspect-ratio:1/1; border-radius:12px;
          background-size:cover; background-position:center; background-color:rgba(0,0,0,.08);
        }
        .card-preview .glyph{font-size:28px;}
        .card-preview h4{font-family:Georgia,serif; font-size:17px; margin:10px 0 0; font-weight:700;}
        .card-preview p{font-size:12px; opacity:.8; margin-top:6px;}
        .card-preview.c1{background:#FF4D75; color:#FFF9F0;}
        .card-preview.c2{background:#D8F23C; color:#3A0F2E;}
        .card-preview.c3{background:#FF7A3D; color:#FFF9F0;}
        .card-preview.c4{background:#7B2D8E; color:#FBF1E2;}
        .card-preview.c5{background:#211016; color:#FBF1E2;}
        .card-preview.c6{background:#C9A227; color:#211016;}
        .card-preview.c7{background:#F1D48C; color:#3A0F2E;}
        .card-preview.c8{background:#2BB673; color:#fff;}
        .card-preview.c9{background:#3D8BFF; color:#fff;}
        .card-preview.c10{background:#E85D8A; color:#fff;}
        .card-preview.c11{background:#6B3E2E; color:#FBF1E2;}
        .card-preview.c12{background:#A8C256; color:#211016;}
        .card-preview.c13{background:#F4C095; color:#3A0F2E;}
        .card-preview.c14{background:#5C4B8A; color:#FBF1E2;}
        .card-preview.c15{background:#0F766E; color:#fff;}
      </style>
      <script>
      (function(){
        var box = document.getElementById('cardColorSwatches');
        var preview = document.getElementById('cardPreview');
        var nameInput = document.querySelector('input[name="name"]');
        var glyphInput = document.querySelector('input[name="glyph"]');
        var photoInput = document.getElementById('photoInput');
        var removeChk = document.getElementById('removePhotoChk');
        var previewName = document.getElementById('cardPreviewName');
        var previewGlyph = document.getElementById('cardPreviewGlyph');
        var previewThumb = document.getElementById('cardPreviewThumb');
        var previewNote = document.getElementById('cardPreviewNote');
        var existingUrl = <?= json_encode($previewPhotoUrl, JSON_UNESCAPED_SLASHES) ?>;
        var objectUrl = null;
        if (!box || !preview) return;

        function showPhoto(url){
          if (!previewThumb || !previewGlyph) return;
          if (url) {
            previewThumb.style.backgroundImage = 'url(' + JSON.stringify(url) + ')';
            previewThumb.hidden = false;
            previewGlyph.hidden = true;
            if (previewNote) previewNote.textContent = 'Fotoğraflı kart önizlemesi';
          } else {
            previewThumb.style.backgroundImage = '';
            previewThumb.hidden = true;
            previewGlyph.hidden = false;
            if (previewNote) previewNote.textContent = 'Seçtiğin renk menüde böyle görünür';
          }
        }

        function setColor(key){
          box.querySelectorAll('.swatch-opt').forEach(function(el){ el.classList.remove('checked'); });
          var opt = box.querySelector('input[value="' + key + '"]');
          if (opt) {
            opt.checked = true;
            var wrap = opt.closest('.swatch-opt');
            if (wrap) wrap.classList.add('checked');
          }
          preview.className = 'card-preview m-card ' + key;
        }

        box.addEventListener('change', function(e){
          if (e.target && e.target.name === 'card_color') setColor(e.target.value);
        });
        box.addEventListener('click', function(e){
          var label = e.target.closest('.swatch-opt');
          if (!label) return;
          var input = label.querySelector('input[name="card_color"]');
          if (input) setColor(input.value);
        });

        if (nameInput && previewName) {
          nameInput.addEventListener('input', function(){
            previewName.textContent = nameInput.value.trim() || 'Örnek ürün';
          });
        }
        if (glyphInput && previewGlyph) {
          glyphInput.addEventListener('input', function(){
            previewGlyph.textContent = glyphInput.value.trim() || '☕';
          });
        }

        if (photoInput) {
          photoInput.addEventListener('change', function(){
            if (objectUrl) {
              URL.revokeObjectURL(objectUrl);
              objectUrl = null;
            }
            var file = photoInput.files && photoInput.files[0];
            if (file) {
              if (removeChk) removeChk.checked = false;
              objectUrl = URL.createObjectURL(file);
              showPhoto(objectUrl);
            } else if (removeChk && removeChk.checked) {
              showPhoto('');
            } else {
              showPhoto(existingUrl || '');
            }
          });
        }

        if (removeChk) {
          removeChk.addEventListener('change', function(){
            if (removeChk.checked) {
              if (photoInput) photoInput.value = '';
              if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
              }
              showPhoto('');
            } else {
              showPhoto(existingUrl || '');
            }
          });
        }
      })();
      </script>

      <label style="display:flex; align-items:center; gap:8px; margin-top:16px;">
        <input type="checkbox" name="is_active" value="1" style="width:auto;" <?= $editing['is_active'] ? 'checked' : '' ?>>
        <span style="font-weight:600;">Sitede görünsün</span>
      </label>

      <div style="display:flex; gap:10px; margin-top:20px;">
        <button class="btn" type="submit">Kaydet</button>
        <a class="btn ghost" href="products.php<?= $catFilter ? '?cat=' . $catFilter : '' ?>">Vazgeç</a>
      </div>
    </form>
  </div>
  <?php endif; ?>

<?php else: ?>

  <div class="page-head">
    <div>
      <h1>Ürünler<?= $filterName !== '' ? ' · ' . htmlspecialchars($filterName) : '' ?></h1>
      <p class="muted" style="margin:8px 0 0;">
        <?php if ($canReorder): ?>
          Bu kategorideki ürünleri sürükleyerek sırala; müşteri menüde aynı sırayı görür.
        <?php else: ?>
          Sıralamak için önce bir kategori seç (ör. Kahve).
        <?php endif; ?>
      </p>
    </div>
    <div class="page-head-actions">
      <?php if ($canReorder && $products): ?>
      <form method="post" id="reorderForm" style="margin:0;">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="reorder">
        <input type="hidden" name="category_id" value="<?= (int) $catFilter ?>">
        <input type="hidden" name="return_cat" value="<?= (int) $catFilter ?>">
        <div id="reorderInputs"></div>
        <button type="submit" class="btn" id="saveOrderBtn" disabled>Sıralamayı kaydet</button>
      </form>
      <?php endif; ?>
      <a class="btn" href="products.php?new=1<?= $catFilter ? '&cat=' . $catFilter : '' ?>">+ Yeni ürün</a>
    </div>
  </div>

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
    <input type="hidden" name="return_cat" value="<?= (int) $catFilter ?>">
  </form>
  <?php endforeach; ?>

  <div class="card">
    <table>
      <thead>
        <tr>
          <?php if ($canReorder): ?><th style="width:36px;"></th><?php endif; ?>
          <th></th>
          <th>Ürün</th>
          <?php if (!$canReorder): ?><th>Kategori</th><?php endif; ?>
          <th>Fiyat</th>
          <th>Durum</th>
          <th></th>
        </tr>
      </thead>
      <tbody id="<?= $canReorder ? 'productSortBody' : '' ?>">
      <?php if (!$products): ?>
        <tr><td colspan="<?= $canReorder ? '6' : '6' ?>" class="empty">Bu görünümde ürün yok.</td></tr>
      <?php endif; ?>
      <?php foreach ($products as $p): $fid = 'p' . (int)$p['id']; ?>
        <tr class="<?= $canReorder ? 'sort-row' : '' ?>" data-id="<?= (int) $p['id'] ?>">
          <?php if ($canReorder): ?>
          <td class="drag-cell">
            <span class="drag-handle" draggable="true" title="Sürükle" aria-label="Sürükle">⠿</span>
          </td>
          <?php endif; ?>
          <td>
            <?php if (!empty($p['photo'])): ?>
              <img class="thumb-sm" src="../uploads/products/<?= htmlspecialchars($p['photo']) ?>" alt="">
            <?php else: ?>
              <div class="thumb-sm" style="display:flex; align-items:center; justify-content:center; font-size:20px;"><?= $p['glyph'] ?></div>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($p['name']) ?><br><span class="muted"><?= htmlspecialchars($p['description']) ?></span></td>
          <?php if (!$canReorder): ?>
          <td><?= htmlspecialchars($p['category_name']) ?></td>
          <?php endif; ?>
          <td><?= $p['price'] !== null ? number_format((float)$p['price'], 2, ',', '.') . ' ₺' : '—' ?></td>
          <td><?= $p['is_active'] ? '✅ Görünür' : '🚫 Gizli' ?></td>
          <td class="actions">
            <a class="btn small ghost" href="products.php?edit=<?= (int) $p['id'] ?><?= $catFilter ? '&cat=' . $catFilter : '' ?>">Düzenle</a>
            <button form="del-<?= $fid ?>" class="btn small danger" type="submit">Sil</button>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if ($canReorder && $products): ?>
  <script>
  (function(){
    var tbody = document.getElementById('productSortBody');
    var saveBtn = document.getElementById('saveOrderBtn');
    var reorderInputs = document.getElementById('reorderInputs');
    var dragRow = null;

    function markDirty(){
      if (saveBtn) {
        saveBtn.disabled = false;
        saveBtn.textContent = 'Sıralamayı kaydet';
      }
    }

    function syncReorderInputs(){
      if (!tbody || !reorderInputs) return;
      reorderInputs.innerHTML = '';
      tbody.querySelectorAll('.sort-row').forEach(function(row){
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'order[]';
        input.value = row.getAttribute('data-id') || '';
        reorderInputs.appendChild(input);
      });
    }

    if (!tbody) return;

    tbody.querySelectorAll('.sort-row').forEach(function(row){
      var handle = row.querySelector('.drag-handle');
      if (!handle) return;

      handle.addEventListener('dragstart', function(e){
        dragRow = row;
        row.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
        try { e.dataTransfer.setData('text/plain', row.getAttribute('data-id') || ''); } catch (err) {}
      });
      handle.addEventListener('dragend', function(){
        row.classList.remove('dragging');
        tbody.querySelectorAll('.sort-row').forEach(function(r){ r.classList.remove('drag-over'); });
        dragRow = null;
      });

      row.addEventListener('dragover', function(e){
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        if (!dragRow || dragRow === row) return;
        var rect = row.getBoundingClientRect();
        var before = (e.clientY - rect.top) < rect.height / 2;
        tbody.querySelectorAll('.sort-row').forEach(function(r){ r.classList.remove('drag-over'); });
        row.classList.add('drag-over');
        if (before) tbody.insertBefore(dragRow, row);
        else tbody.insertBefore(dragRow, row.nextSibling);
        markDirty();
        syncReorderInputs();
      });
      row.addEventListener('drop', function(e){
        e.preventDefault();
        row.classList.remove('drag-over');
        markDirty();
        syncReorderInputs();
      });
    });

    syncReorderInputs();
    if (saveBtn) {
      saveBtn.addEventListener('click', function(){ syncReorderInputs(); });
    }
  })();
  </script>
  <?php endif; ?>

<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
