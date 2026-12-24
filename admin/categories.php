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
            $photo = handle_photo_upload($_FILES['photo'] ?? [], 'categories');
            $maxSort = (int) db()->query('SELECT COALESCE(MAX(sort_order), 0) FROM categories')->fetchColumn();

            $stmt = db()->prepare('INSERT INTO categories (name, icon, photo, sort_order) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $icon, $photo, $maxSort + 1]);
            set_flash('ok', 'Kategori eklendi.');
        } elseif ($action === 'update') {
            $id = (int) $_POST['id'];
            $name = trim($_POST['name'] ?? '');
            $icon = trim($_POST['icon'] ?? '☕') ?: '☕';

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

            $stmt = db()->prepare('UPDATE categories SET name = ?, icon = ?, photo = ? WHERE id = ?');
            $stmt->execute([$name, $icon, $photo, $id]);
            set_flash('ok', 'Kategori güncellendi.');
        } elseif ($action === 'reorder') {
            $order = $_POST['order'] ?? [];
            if (!is_array($order) || !$order) {
                throw new RuntimeException('Sıralama verisi eksik.');
            }
            $stmt = db()->prepare('UPDATE categories SET sort_order = ? WHERE id = ?');
            $pos = 1;
            foreach ($order as $rawId) {
                $id = (int) $rawId;
                if ($id > 0) {
                    $stmt->execute([$pos, $id]);
                    $pos++;
                }
            }
            set_flash('ok', 'Sıralama kaydedildi.');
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
<div class="page-head">
  <div>
    <h1>Kategoriler</h1>
    <p class="muted" style="margin:8px 0 0;">Satırları sürükleyerek sırala, sonra “Sıralamayı kaydet”e bas. Fotoğraf yoksa ikon kullanılır.</p>
  </div>
  <?php if (!$dbError): ?>
  <div class="page-head-actions">
    <?php if ($categories): ?>
    <form method="post" id="reorderForm" style="margin:0;">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="reorder">
      <div id="reorderInputs"></div>
      <button type="submit" class="btn" id="saveOrderBtn" disabled>Sıralamayı kaydet</button>
    </form>
    <?php endif; ?>
    <button type="button" class="btn" id="openCreateCat">+ Yeni kategori</button>
  </div>
  <?php endif; ?>
</div>

<?php if ($dbError): ?>
  <div class="card"><?= htmlspecialchars($dbError) ?></div>
<?php else: ?>

<?php foreach ($categories as $cat): $fid = 'cat' . (int)$cat['id']; ?>
  <form id="del-<?= $fid ?>" method="post" action="categories.php" onsubmit="return confirm('Bu kategori ve içindeki tüm ürünler silinecek. Emin misin?');">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
  </form>
<?php endforeach; ?>

<div class="card">
  <table>
    <thead>
      <tr>
        <th style="width:36px;"></th>
        <th></th>
        <th>Ad</th>
        <th>Ürün sayısı</th>
        <th></th>
      </tr>
    </thead>
    <tbody id="catSortBody">
    <?php if (!$categories): ?>
      <tr><td colspan="6" class="empty">Henüz kategori yok. Sağ üstteki “+ Yeni kategori” ile ekleyebilirsin.</td></tr>
    <?php endif; ?>
    <?php foreach ($categories as $cat): $fid = 'cat' . (int)$cat['id']; ?>
      <tr class="sort-row" data-id="<?= (int)$cat['id'] ?>">
        <td class="drag-cell">
          <span class="drag-handle" draggable="true" title="Sürükle" aria-label="Sürükle">⠿</span>
        </td>
        <td style="width:70px;">
          <?php if (!empty($cat['photo'])): ?>
            <img class="thumb-sm" src="../uploads/categories/<?= htmlspecialchars($cat['photo']) ?>" alt="">
          <?php else: ?>
            <div class="thumb-sm" style="display:flex; align-items:center; justify-content:center; font-size:22px;"><?= htmlspecialchars($cat['icon']) ?></div>
          <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($cat['name']) ?></td>
        <td class="muted"><?= (int)$cat['product_count'] ?> ürün</td>
        <td class="actions">
          <button type="button" class="btn small js-edit-cat"
                  data-id="<?= (int)$cat['id'] ?>"
                  data-name="<?= htmlspecialchars($cat['name'], ENT_QUOTES) ?>"
                  data-icon="<?= htmlspecialchars($cat['icon'], ENT_QUOTES) ?>"
                  data-photo="<?= htmlspecialchars($cat['photo'] ?? '', ENT_QUOTES) ?>">Düzenle</button>
          <button form="del-<?= $fid ?>" class="btn small danger" type="submit">Sil</button>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="modal-backdrop" id="createCatModal" aria-hidden="true">
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="createCatTitle">
    <div class="modal-head">
      <strong id="createCatTitle">Yeni kategori</strong>
      <button type="button" class="modal-close" id="closeCreateCat" aria-label="Kapat">×</button>
    </div>
    <form method="post" enctype="multipart/form-data">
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
      <div class="photo-pick">
        <div class="photo-prev"><span>📷</span></div>
        <label class="btn small ghost photo-btn">Fotoğraf seç<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" hidden></label>
      </div>

      <label>Ad</label>
      <input type="text" name="name" required placeholder="Örn. Soğuk İçecekler" id="createCatName">
      <div style="display:flex; gap:10px; margin-top:18px;">
        <button class="btn" type="submit">Ekle</button>
        <button class="btn ghost" type="button" id="cancelCreateCat">Vazgeç</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-backdrop" id="editCatModal" aria-hidden="true">
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="editCatTitle">
    <div class="modal-head">
      <strong id="editCatTitle">Kategoriyi düzenle</strong>
      <button type="button" class="modal-close" id="closeEditCat" aria-label="Kapat">×</button>
    </div>
    <form method="post" enctype="multipart/form-data" id="editCatForm">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="id" id="editCatId" value="">

      <label>Ad</label>
      <input type="text" name="name" id="editCatName" required>

      <label>İkon</label>
      <div class="icon-picker">
        <button type="button" class="icon-picker-btn" id="editCatIconBtn">☕</button>
        <input type="hidden" name="icon" id="editCatIcon" value="☕">
        <div class="icon-picker-panel" hidden>
          <?php foreach ($emojiSet as $e): ?><button type="button" class="icon-opt"><?= $e ?></button><?php endforeach; ?>
        </div>
      </div>

      <label>Fotoğraf</label>
      <div class="photo-pick">
        <div class="photo-prev" id="editCatPrev"><span>📷</span></div>
        <div style="display:flex; flex-direction:column; gap:8px; align-items:flex-start;">
          <label class="btn small photo-btn">Fotoğrafı değiştir<input type="file" name="photo" id="editCatFile" accept="image/jpeg,image/png,image/webp" hidden></label>
          <label id="editCatRemoveWrap" style="display:none; align-items:center; gap:6px; font-weight:500; font-size:13px; margin:0;">
            <input type="checkbox" name="remove_photo" value="1" id="editCatRemove" style="width:auto;"> Fotoğrafı kaldır (ikon kullanılsın)
          </label>
          <span class="muted" id="editCatFileName" style="font-size:12px;"></span>
        </div>
      </div>

      <div style="display:flex; gap:10px; margin-top:18px;">
        <button class="btn" type="submit">Kaydet</button>
        <button class="btn ghost" type="button" id="cancelEditCat">Vazgeç</button>
      </div>
    </form>
  </div>
</div>
<style>
  .photo-pick{display:flex; align-items:center; gap:14px; margin-top:4px;}
  .photo-prev{width:96px; height:96px; flex:0 0 auto; border-radius:16px; background:#f3ece0 center/cover no-repeat; border:1px dashed rgba(0,0,0,.2); display:flex; align-items:center; justify-content:center; font-size:30px;}
  .photo-prev.has{border-style:solid; border-color:rgba(201,162,39,.6);}
  .photo-prev.has span{display:none;}
  .photo-btn{cursor:pointer; display:inline-block;}
</style>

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

  var modal = document.getElementById('createCatModal');
  var openBtn = document.getElementById('openCreateCat');
  var closeBtn = document.getElementById('closeCreateCat');
  var cancelBtn = document.getElementById('cancelCreateCat');
  var nameInput = document.getElementById('createCatName');

  function openModal(){
    if (!modal) return;
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-open');
    setTimeout(function(){ if (nameInput) nameInput.focus(); }, 50);
  }
  function closeModal(){
    if (!modal) return;
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('modal-open');
    closeAllPanels();
  }

  if (openBtn) openBtn.addEventListener('click', openModal);
  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
  if (modal) {
    modal.addEventListener('click', function(e){
      if (e.target === modal) closeModal();
    });
  }

  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape') {
      if (modal && modal.classList.contains('open')) closeModal();
      else closeAllPanels();
    }
  });

  // ---------- Düzenle penceresi + fotoğraf önizleme ----------
  var MAX_BYTES = 5 * 1024 * 1024;
  var editModal = document.getElementById('editCatModal');
  var editPrev = document.getElementById('editCatPrev');
  var editFile = document.getElementById('editCatFile');
  var editRemove = document.getElementById('editCatRemove');
  var editRemoveWrap = document.getElementById('editCatRemoveWrap');
  var editFileName = document.getElementById('editCatFileName');
  var editExisting = '';

  function setPrev(el, url){
    if (!el) return;
    if (url) { el.style.backgroundImage = 'url("' + url + '")'; el.classList.add('has'); }
    else { el.style.backgroundImage = ''; el.classList.remove('has'); }
  }
  function openEdit(btn){
    document.getElementById('editCatId').value = btn.dataset.id;
    document.getElementById('editCatName').value = btn.dataset.name;
    document.getElementById('editCatIcon').value = btn.dataset.icon;
    document.getElementById('editCatIconBtn').textContent = btn.dataset.icon;
    editExisting = btn.dataset.photo ? '../uploads/categories/' + btn.dataset.photo : '';
    editFile.value = '';
    editRemove.checked = false;
    editFileName.textContent = '';
    editRemoveWrap.style.display = editExisting ? 'flex' : 'none';
    setPrev(editPrev, editExisting);
    editModal.classList.add('open');
    editModal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-open');
  }
  function closeEdit(){
    if (!editModal) return;
    editModal.classList.remove('open');
    editModal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('modal-open');
    closeAllPanels();
  }
  document.querySelectorAll('.js-edit-cat').forEach(function(b){
    b.addEventListener('click', function(){ openEdit(b); });
  });
  ['closeEditCat','cancelEditCat'].forEach(function(id){
    var el = document.getElementById(id);
    if (el) el.addEventListener('click', closeEdit);
  });
  if (editModal) editModal.addEventListener('click', function(e){ if (e.target === editModal) closeEdit(); });
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape' && editModal && editModal.classList.contains('open')) closeEdit();
  });

  // Dosya seçilince önizleme + 5MB kontrolü (hem düzenle hem yeni kategori)
  function wirePhotoInput(input, prevEl, nameEl, onPick){
    if (!input) return;
    input.addEventListener('change', function(){
      var f = input.files && input.files[0];
      if (!f) { if (onPick) onPick(false); return; }
      if (f.size > MAX_BYTES) {
        alert('Fotoğraf 5 MB\'dan büyük (' + (f.size/1048576).toFixed(1) + ' MB). Lütfen daha küçük bir fotoğraf seç.');
        input.value = '';
        return;
      }
      setPrev(prevEl, URL.createObjectURL(f));
      if (nameEl) nameEl.textContent = f.name;
      if (onPick) onPick(true);
    });
  }
  wirePhotoInput(editFile, editPrev, editFileName, function(picked){ if (picked) editRemove.checked = false; });
  if (editRemove) editRemove.addEventListener('change', function(){
    if (editRemove.checked) { editFile.value = ''; editFileName.textContent = ''; setPrev(editPrev, ''); }
    else setPrev(editPrev, editExisting);
  });
  var createFile = document.querySelector('#createCatModal input[type=file]');
  wirePhotoInput(createFile, document.querySelector('#createCatModal .photo-prev'), null, null);

  // ---------- Sürükle-bırak sıralama ----------
  var tbody = document.getElementById('catSortBody');
  var saveBtn = document.getElementById('saveOrderBtn');
  var reorderInputs = document.getElementById('reorderInputs');
  var dragRow = null;
  var orderDirty = false;

  function markDirty(){
    orderDirty = true;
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

  if (tbody) {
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
  }

  if (saveBtn) {
    saveBtn.addEventListener('click', function(){
      syncReorderInputs();
    });
  }
})();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
