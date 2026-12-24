<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'save') {
            $id     = (int) ($_POST['id'] ?? 0);
            $title  = trim($_POST['title'] ?? '');
            $body   = trim($_POST['body'] ?? '');
            $bundleRaw = trim($_POST['bundle_price'] ?? '');
            $bundle = $bundleRaw === '' ? null : max(0, (float) str_replace(',', '.', $bundleRaw));
            $starts = trim($_POST['starts_on'] ?? '') ?: null;
            $ends   = trim($_POST['ends_on'] ?? '') ?: null;
            $active = isset($_POST['is_active']) ? 1 : 0;
            if ($title === '') {
                throw new RuntimeException('Kampanya başlığı zorunlu.');
            }
            if ($starts && $ends && $ends < $starts) {
                throw new RuntimeException('Bitiş tarihi başlangıçtan önce olamaz.');
            }
            $newPhoto = handle_photo_upload($_FILES['photo'] ?? [], 'campaigns');
            $removePhoto = !empty($_POST['remove_photo']);

            if ($id > 0) {
                $stmt = db()->prepare('SELECT photo FROM campaigns WHERE id = ?');
                $stmt->execute([$id]);
                $photo = ($stmt->fetch()['photo'] ?? null);
                if ($newPhoto) {
                    if ($photo) @unlink(__DIR__ . '/../uploads/campaigns/' . $photo);
                    $photo = $newPhoto;
                } elseif ($removePhoto) {
                    if ($photo) @unlink(__DIR__ . '/../uploads/campaigns/' . $photo);
                    $photo = null;
                }
                db()->prepare('UPDATE campaigns SET title=?, body=?, photo=?, bundle_price=?, starts_on=?, ends_on=?, is_active=? WHERE id=?')
                    ->execute([$title, $body, $photo, $bundle, $starts, $ends, $active, $id]);
                set_flash('ok', 'Kampanya güncellendi.');
            } else {
                db()->prepare('INSERT INTO campaigns (title, body, photo, bundle_price, starts_on, ends_on, is_active) VALUES (?,?,?,?,?,?,?)')
                    ->execute([$title, $body, $newPhoto, $bundle, $starts, $ends, $active]);
                $id = (int) db()->lastInsertId();
                set_flash('ok', 'Kampanya oluşturuldu.');
            }

            // Kampanyadaki ürünler: işaretli + geçerli kampanya fiyatı girilmiş olanlar
            db()->prepare('DELETE FROM campaign_products WHERE campaign_id = ?')->execute([$id]);
            $ins = db()->prepare('INSERT INTO campaign_products (campaign_id, product_id, campaign_price) VALUES (?,?,?)');
            foreach ((array) ($_POST['cp_on'] ?? []) as $pid => $on) {
                $raw = trim((string) ($_POST['cp_price'][$pid] ?? ''));
                if ($raw === '') {
                    // toplu fiyat varsa ürün tek başına fiyatsız (pakete dahil) olarak eklenir
                    if ($bundle !== null) $ins->execute([$id, (int) $pid, null]);
                    continue;
                }
                $price = (float) str_replace(',', '.', $raw);
                if ($price < 0) continue;
                $ins->execute([$id, (int) $pid, $price]);
            }
        } elseif ($action === 'toggle') {
            db()->prepare('UPDATE campaigns SET is_active = 1 - is_active WHERE id = ?')->execute([(int) $_POST['id']]);
            set_flash('ok', 'Kampanya durumu değişti.');
        } elseif ($action === 'delete') {
            $id = (int) $_POST['id'];
            $stmt = db()->prepare('SELECT photo FROM campaigns WHERE id = ?');
            $stmt->execute([$id]);
            if (($row = $stmt->fetch()) && !empty($row['photo'])) {
                @unlink(__DIR__ . '/../uploads/campaigns/' . $row['photo']);
            }
            db()->prepare('DELETE FROM campaigns WHERE id = ?')->execute([$id]);
            set_flash('ok', 'Kampanya silindi.');
        }
    } catch (Throwable $e) {
        set_flash('err', 'İşlem başarısız: ' . $e->getMessage());
    }
    header('Location: campaigns.php');
    exit;
}

$dbError = null;
$campaigns = [];
$editing = null;
try {
    if (isset($_GET['edit'])) {
        $stmt = db()->prepare('SELECT * FROM campaigns WHERE id = ?');
        $stmt->execute([(int) $_GET['edit']]);
        $editing = $stmt->fetch() ?: null;
    } elseif (isset($_GET['new'])) {
        $editing = ['id' => 0, 'title' => '', 'body' => '', 'photo' => null, 'bundle_price' => null, 'starts_on' => '', 'ends_on' => '', 'is_active' => 1];
    }
    if ($editing !== null) {
        $allProducts = db()->query('
            SELECT p.id, p.name, p.price, c.name AS category_name
            FROM products p JOIN categories c ON c.id = p.category_id
            WHERE p.is_active = 1 ORDER BY c.sort_order, p.sort_order, p.id
        ')->fetchAll();
        $selected = [];
        if ($editing['id']) {
            $stmt = db()->prepare('SELECT product_id, campaign_price FROM campaign_products WHERE campaign_id = ?');
            $stmt->execute([(int) $editing['id']]);
            foreach ($stmt->fetchAll() as $r) { $selected[(int) $r['product_id']] = $r['campaign_price']; }
        }
    }
    if ($editing === null) {
        $campaigns =db()->query('SELECT * FROM campaigns ORDER BY is_active DESC, id DESC')->fetchAll();
    }
} catch (Throwable $e) {
    $dbError = 'Veritabanı hatası. migration_kampanya.sql dosyasını phpMyAdmin\'de çalıştırdın mı?';
}

$pageTitle = 'Kampanyalar';
$activeNav = 'campaigns';
require __DIR__ . '/includes/header.php';
$today = date('Y-m-d');
?>
<?php if ($dbError): ?>
  <h1>Kampanyalar</h1>
  <div class="card"><?= htmlspecialchars($dbError) ?></div>

<?php elseif ($editing !== null): ?>
  <h1>Kampanyalar</h1>
  <div class="card" style="max-width:620px;">
    <strong><?= $editing['id'] ? 'Kampanyayı düzenle' : 'Yeni kampanya' ?></strong>
    <form method="post" enctype="multipart/form-data" style="margin-top:10px;">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int) $editing['id'] ?>">

      <label>Başlık</label>
      <input type="text" name="title" required maxlength="150" value="<?= htmlspecialchars($editing['title']) ?>" placeholder="Örn. Hafta sonu tatlı + kahve 199 ₺">

      <label>Açıklama (opsiyonel)</label>
      <textarea name="body" maxlength="600" placeholder="Kampanya detayı…"><?= htmlspecialchars($editing['body']) ?></textarea>

      <label>Fotoğraf (JPG/PNG/WEBP, opsiyonel)</label>
      <?php if (!empty($editing['photo'])): ?>
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
          <img src="../uploads/campaigns/<?= htmlspecialchars($editing['photo']) ?>" class="thumb-sm" alt="">
          <label style="display:inline-flex; align-items:center; gap:6px; font-weight:500; font-size:13px;">
            <input type="checkbox" name="remove_photo" value="1" style="width:auto;"> Fotoğrafı kaldır
          </label>
        </div>
      <?php endif; ?>
      <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">

      <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <div style="flex:1; min-width:150px;">
          <label>Başlangıç (boş = hemen)</label>
          <input type="date" name="starts_on" value="<?= htmlspecialchars((string) $editing['starts_on']) ?>">
        </div>
        <div style="flex:1; min-width:150px;">
          <label>Bitiş (boş = süresiz)</label>
          <input type="date" name="ends_on" value="<?= htmlspecialchars((string) $editing['ends_on']) ?>">
        </div>
      </div>

      <label>Toplu (paket) fiyat — opsiyonel</label>
      <input type="text" inputmode="decimal" name="bundle_price" placeholder="örn. 199 — seçili ürünlerin hepsi birlikte bu fiyata"
             value="<?= $editing['bundle_price'] !== null && $editing['bundle_price'] !== '' ? htmlspecialchars(rtrim(rtrim((string) $editing['bundle_price'], '0'), '.')) : '' ?>">
      <p class="muted" style="font-size:12px; margin:4px 0 0;">Doluysa: aşağıda işaretlediğin ürünler paket olarak bu tek fiyata satılır (ürünlerin yanına tek tek fiyat yazman gerekmez). İstersen hem paket hem tek tek kampanya fiyatı verebilirsin.</p>

      <label>Kampanyalı ürünler &amp; kampanya fiyatı</label>
      <input type="search" id="cpFilter" placeholder="Ürün ara…" autocomplete="off" style="margin-bottom:8px;">
      <div style="max-height:320px; overflow:auto; border:1px solid var(--line,#e5e0d8); border-radius:12px; padding:6px 10px;">
        <?php foreach ($allProducts as $p): $pid = (int) $p['id']; $on = array_key_exists($pid, $selected); ?>
          <div class="cp-row" data-name="<?= htmlspecialchars(mb_strtolower($p['name'] . ' ' . $p['category_name'], 'UTF-8')) ?>" style="display:flex; align-items:center; gap:10px; padding:6px 0; border-bottom:1px solid rgba(0,0,0,.05);">
            <input type="checkbox" name="cp_on[<?= $pid ?>]" value="1" style="width:auto;" <?= $on ? 'checked' : '' ?>>
            <div style="flex:1; min-width:0; font-size:13.5px;">
              <?= htmlspecialchars($p['name']) ?>
              <span class="muted">· <?= htmlspecialchars($p['category_name']) ?> · <?= $p['price'] !== null ? number_format((float) $p['price'], 0, ',', '.') . ' ₺' : 'fiyatsız' ?></span>
            </div>
            <input type="text" inputmode="decimal" name="cp_price[<?= $pid ?>]" placeholder="Kamp. ₺" style="width:90px; margin:0;" value="<?= ($on && $selected[$pid] !== null) ? htmlspecialchars(rtrim(rtrim((string) $selected[$pid], '0'), '.')) : '' ?>">
          </div>
        <?php endforeach; ?>
      </div>
      <p class="muted" style="font-size:12px; margin-top:6px;">İşaretli ve kampanya fiyatı yazılı ürünler kampanya süresince menüde eski fiyatı üstü çizili, yeni fiyatla görünür.</p>
      <script>
      (function(){
        var f = document.getElementById('cpFilter');
        var rows = document.querySelectorAll('.cp-row');
        f.addEventListener('input', function(){
          var q = f.value.trim().toLocaleLowerCase('tr-TR');
          rows.forEach(function(r){ r.style.display = (!q || r.getAttribute('data-name').indexOf(q) !== -1) ? 'flex' : 'none'; });
        });
        // fiyat yazılınca otomatik işaretle
        document.querySelectorAll('.cp-row input[type=text]').forEach(function(t){
          t.addEventListener('input', function(){
            var cb = t.closest('.cp-row').querySelector('input[type=checkbox]');
            if (cb && t.value.trim() !== '') cb.checked = true;
          });
        });
      })();
      </script>

      <label style="display:flex; align-items:center; gap:8px; margin-top:16px;">
        <input type="checkbox" name="is_active" value="1" style="width:auto;" <?= $editing['is_active'] ? 'checked' : '' ?>>
        <span style="font-weight:600;">Yayında (sitede popup olarak göster)</span>
      </label>

      <div style="display:flex; gap:10px; margin-top:20px;">
        <button class="btn" type="submit">Kaydet</button>
        <a class="btn ghost" href="campaigns.php">Vazgeç</a>
      </div>
    </form>
  </div>

<?php else: ?>
  <div class="page-head">
    <div>
      <h1>Kampanyalar</h1>
      <p class="muted" style="margin:8px 0 0;">Yayındaki ve tarihi uygun kampanya, ziyaretçi siteye/menüye girince popup olarak çıkar (oturum başına bir kez). Birden fazla uygun kampanya varsa en yenisi gösterilir.</p>
    </div>
    <div class="page-head-actions"><a class="btn" href="campaigns.php?new=1">+ Yeni kampanya</a></div>
  </div>

  <div class="card">
    <table>
      <thead><tr><th></th><th>Kampanya</th><th>Tarih</th><th>Durum</th><th></th></tr></thead>
      <tbody>
      <?php if (!$campaigns): ?>
        <tr><td colspan="5" class="empty">Henüz kampanya yok.</td></tr>
      <?php endif; ?>
      <?php foreach ($campaigns as $c):
        $live = $c['is_active']
          && (!$c['starts_on'] || $c['starts_on'] <= $today)
          && (!$c['ends_on'] || $c['ends_on'] >= $today);
        if (!$c['is_active']) $status = '⏸ Kapalı';
        elseif ($live) $status = '🟢 Yayında';
        elseif ($c['starts_on'] && $c['starts_on'] > $today) $status = '🕒 Yakında';
        else $status = '⌛ Süresi doldu';
      ?>
        <tr>
          <td style="width:56px;">
            <?php if (!empty($c['photo'])): ?><img class="thumb-sm" src="../uploads/campaigns/<?= htmlspecialchars($c['photo']) ?>" alt=""><?php endif; ?>
          </td>
          <td><?= htmlspecialchars($c['title']) ?><?php if ($c['bundle_price'] !== null): ?> <strong style="color:#8A6511;">· Paket: <?= number_format((float) $c['bundle_price'], 0, ',', '.') ?> ₺</strong><?php endif; ?><br><span class="muted"><?= htmlspecialchars(mb_substr($c['body'], 0, 80)) ?></span></td>
          <td class="muted"><?= $c['starts_on'] ? htmlspecialchars(date('d.m.Y', strtotime($c['starts_on']))) : 'hemen' ?> → <?= $c['ends_on'] ? htmlspecialchars(date('d.m.Y', strtotime($c['ends_on']))) : 'süresiz' ?></td>
          <td><?= $status ?></td>
          <td class="actions">
            <form method="post" style="display:inline; margin:0;">
              <?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
              <button class="btn small ghost" type="submit"><?= $c['is_active'] ? 'Kapat' : 'Yayınla' ?></button>
            </form>
            <a class="btn small ghost" href="campaigns.php?edit=<?= (int) $c['id'] ?>">Düzenle</a>
            <form method="post" style="display:inline; margin:0;" onsubmit="return confirm('Bu kampanya silinsin mi?');">
              <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
              <button class="btn small danger" type="submit">Sil</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
