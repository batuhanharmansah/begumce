<?php
/**
 * Begümce — Menü sayfası (saf PHP, framework yok)
 *
 * İki görünümü var:
 *  1) menu.php               -> sadece kategori kartları (varsayılan)
 *  2) menu.php?kategori=ID   -> o kategorideki ürünler, aynı sayfa/tasarım
 *
 * Menü verisi (kategoriler/ürünler/fiyatlar/fotoğraflar) veritabanından
 * geliyor — /admin panelinden yönetiliyor. DB henüz kurulmadıysa aşağıdaki
 * örnek menüyle (fallback) sayfa yine de boş görünmez.
 */
require_once __DIR__ . '/config.php';

function fiyat($p): ?string {
    if ($p === null || $p === '') return null; // fiyat girilmemişse kartta hiç gösterilmez
    return number_format((float) $p, 0, ',', '.') . ' ₺';
}

$menu = [];
$settings = [];

try {
    $pdo = db();

    $rows = $pdo->query('SELECT `key`, `value` FROM settings')->fetchAll();
    foreach ($rows as $r) { $settings[$r['key']] = $r['value']; }

    $cats = $pdo->query('SELECT * FROM categories ORDER BY sort_order, id')->fetchAll();
    foreach ($cats as $cat) {
        $stmt = $pdo->prepare('SELECT * FROM products WHERE category_id = ? AND is_active = 1 ORDER BY sort_order, id');
        $stmt->execute([$cat['id']]);
        $items = $stmt->fetchAll();
        if ($items) {
            $menu[] = [
                'id'       => (int) $cat['id'],
                'icon'     => $cat['icon'],
                'photo'    => $cat['photo'] ?? null,
                'category' => $cat['name'],
                'items'    => $items,
            ];
        }
    }
} catch (Throwable $e) {
    // DB henüz bağlanmadıysa boş kalır, aşağıdaki fallback devreye girer
}

if (!$menu) {
    $menu = [
        [
            'id' => 1, 'icon' => '☕', 'photo' => null, 'category' => 'Kahve',
            'items' => [
                ['name' => 'Karamelli Krema', 'description' => 'Tuzlu karamel, çift shot espresso', 'price' => null, 'photo' => null, 'glyph' => '🍮', 'card_color' => 'c1'],
                ['name' => 'Fındıklı Flat White', 'description' => 'Ev yapımı fındık sütü', 'price' => null, 'photo' => null, 'glyph' => '🌰', 'card_color' => 'c5'],
                ['name' => 'Portakallı Espresso Tonic', 'description' => 'Soğuk, ferah, turunçlu', 'price' => null, 'photo' => null, 'glyph' => '🧊', 'card_color' => 'c3'],
            ],
        ],
        [
            'id' => 2, 'icon' => '🍰', 'photo' => null, 'category' => 'Tatlı',
            'items' => [
                ['name' => 'Limonlu Bazlama Kek', 'description' => 'Ekşimsi, hafif', 'price' => null, 'photo' => null, 'glyph' => '🍋', 'card_color' => 'c2'],
                ['name' => 'Deniz Tuzlu Brownie', 'description' => '%70 bitter çikolata', 'price' => null, 'photo' => null, 'glyph' => '🍫', 'card_color' => 'c4'],
                ['name' => 'Şeftalili Cheesecake', 'description' => 'Mevsimlik', 'price' => null, 'photo' => null, 'glyph' => '🍑', 'card_color' => 'c1'],
            ],
        ],
        [
            'id' => 3, 'icon' => '🥐', 'photo' => null, 'category' => 'Atıştırmalık',
            'items' => [
                ['name' => 'Avokadolu Tost', 'description' => 'Ekşi mayalı ekmek', 'price' => null, 'photo' => null, 'glyph' => '🥑', 'card_color' => 'c3'],
                ['name' => 'Peynir Tabağı', 'description' => '3 çeşit, reçel eşliğinde', 'price' => null, 'photo' => null, 'glyph' => '🧀', 'card_color' => 'c5'],
                ['name' => 'Renkli Kinoa Salata', 'description' => 'Mevsim sebzeleri', 'price' => null, 'photo' => null, 'glyph' => '🥗', 'card_color' => 'c2'],
            ],
        ],
    ];
}

// Seçili kategori var mı? (?kategori=ID) — yoksa/eşleşmezse kategori listesine düşer.
$selectedId  = isset($_GET['kategori']) ? (int) $_GET['kategori'] : null;
$selectedCat = null;
if ($selectedId !== null) {
    foreach ($menu as $cat) {
        if ($cat['id'] === $selectedId) { $selectedCat = $cat; break; }
    }
}

$phone   = $settings['phone']     ?? '';
$insta   = $settings['instagram'] ?? '';
$mapsUrl = $settings['maps_url']  ?: 'https://maps.google.com';

// WhatsApp/Instagram gibi yerlerde link paylaşılınca düzgün bir önizleme
// kartı (başlık/görsel) çıksın diye — gerçek domain'e göre otomatik hesaplanır.
$ogScheme  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$ogHost    = $_SERVER['HTTP_HOST'] ?? 'localhost';
$ogBaseUrl = $ogScheme . '://' . $ogHost;
$ogImage   = $ogBaseUrl . '/assets/gallery/sunum.jpg';

$pageTitle = $selectedCat
    ? htmlspecialchars($selectedCat['category']) . ' — Begümce Menü'
    : "Menü — Begümce | Zanaatkâr Kahve &amp; Tatlı";
$pageDesc = $selectedCat
    ? 'Begümce menüsünde ' . htmlspecialchars($selectedCat['category']) . ' kategorisindeki lezzetler.'
    : 'Begümce menüsü: özenle kavrulmuş kahveler, elde hazırlanan tatlılar ve atıştırmalıklar.';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= $pageTitle ?></title>
<meta name="description" content="<?= $pageDesc ?>">
<meta name="theme-color" content="#3A0F2E">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Begümce">
<meta property="og:title" content="<?= $pageTitle ?>">
<meta property="og:description" content="<?= $pageDesc ?>">
<meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
<meta property="og:url" content="<?= htmlspecialchars($ogBaseUrl) ?>/menu.php<?= $selectedCat ? '?kategori=' . $selectedCat['id'] : '' ?>">
<meta property="og:locale" content="tr_TR">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $pageTitle ?>">
<meta name="twitter:description" content="<?= $pageDesc ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($ogImage) ?>">
<link rel="icon" href="assets/favicon/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32.png">
<link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16.png">
<link rel="apple-touch-icon" href="assets/favicon/apple-touch-icon.png">
<link rel="manifest" href="assets/favicon/site.webmanifest">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<!-- Fontlar render'ı bloklamasın diye asenkron yükleniyor (preload + swap) -->
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;0,9..144,900;1,9..144,500;1,9..144,700&family=Space+Grotesk:wght@400;500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;0,9..144,900;1,9..144,500;1,9..144,700&family=Space+Grotesk:wght@400;500;600;700&display=swap"></noscript>
<?php require __DIR__ . '/partials/style.php'; ?>
<?php require __DIR__ . '/partials/schema.php'; ?>
</head>
<body>

<div class="noise"></div>

<!-- ============ HEADER ============ -->
<header id="siteHeader" class="solid">
  <div class="header-left">
    <a href="index.php" class="logo">Begümce<img src="assets/logo-mark.png" alt="Begümce leopar amblemi" width="260" height="273"></a>
    <nav class="desktop-nav">
      <a href="index.php#konsept">Konsept</a>
      <a href="index.php#galeri">Galeri</a>
      <a href="index.php#disaridan">Dışarıdan</a>
      <a href="index.php#konum">Konum</a>
    </nav>
  </div>
  <a href="index.php" class="menu-btn">Ana Sayfa</a>
</header>

<?php if ($selectedCat): ?>

  <!-- ============ MİNİ HERO (seçili kategori) ============ -->
  <section class="page-intro">
    <div class="blob b1"></div>
    <div class="blob b2"></div>
    <a href="menu.php" class="cat-back reveal">← Tüm Kategoriler</a>
    <span class="kicker"><?= $selectedCat['icon'] ?> Menü</span>
    <h2 class="section-title reveal"><?= htmlspecialchars($selectedCat['category']) ?></h2>
    <p class="section-lede reveal">Bu kategorideki seçkimiz aşağıda.</p>
    <?php require __DIR__ . '/partials/ornament.php'; ?>
  </section>

  <!-- ============ KATEGORİ ÜRÜNLERİ ============ -->
  <section id="menu">
    <div class="menu-cat reveal">
      <?php if (count($selectedCat['items']) > 1): ?>
      <p class="scroll-hint" id="scrollHint"><span class="scroll-hint-arrow">→</span> Kaydırarak diğer ürünleri gör</p>
      <?php endif; ?>
      <div class="menu-scroll" id="menuScroll">
        <?php foreach ($selectedCat['items'] as $item): ?>
        <div class="m-card <?= htmlspecialchars($item['card_color'] ?? 'c1') ?>">
          <div>
            <?php if (!empty($item['photo'])): ?>
              <div class="thumb" style="background-image:url('uploads/products/<?= htmlspecialchars($item['photo']) ?>')"></div>
            <?php else: ?>
              <div class="glyph"><?= $item['glyph'] ?></div>
            <?php endif; ?>
            <h4><?= htmlspecialchars($item['name']) ?></h4>
            <p><?= htmlspecialchars($item['description'] ?? '') ?></p>
          </div>
          <?php $priceText = fiyat($item['price']); ?>
          <?php if ($priceText !== null): ?>
          <div class="price"><?= $priceText ?></div>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php else: ?>

  <!-- ============ MİNİ HERO (kategori listesi) ============ -->
  <section class="page-intro">
    <div class="blob b1"></div>
    <div class="blob b2"></div>
    <span class="kicker">Menü</span>
    <h2 class="section-title reveal">İmza <em>lezzetler</em>.</h2>
    <p class="section-lede reveal">Bir kategori seç, o kategorideki seçkiyi gör.</p>
    <?php require __DIR__ . '/partials/ornament.php'; ?>
  </section>

  <!-- ============ KATEGORİLER ============ -->
  <section id="menu">
    <div class="cat-grid reveal">
      <?php foreach ($menu as $cat): ?>
      <a class="cat-tile <?= !empty($cat['photo']) ? 'has-photo' : '' ?>" href="menu.php?kategori=<?= $cat['id'] ?>"
        <?php if (!empty($cat['photo'])): ?>style="background-image:url('uploads/categories/<?= htmlspecialchars($cat['photo']) ?>')"<?php endif; ?>>
        <?php if (empty($cat['photo'])): ?><span class="cat-icon"><?= $cat['icon'] ?></span><?php endif; ?>
        <h3><?= htmlspecialchars($cat['category']) ?></h3>
        <span class="cat-count"><?= count($cat['items']) ?> ürün</span>
      </a>
      <?php endforeach; ?>
    </div>
  </section>

<?php endif; ?>

<!-- ============ FOOTER ============ -->
<footer id="iletisim">
  <div class="word">Begümce</div>
  <p>© 2026 Begümce · Niğde'de zanaatkâr kahve ve tatlının adresi</p>
  <div class="socials">
    <a href="<?= $insta !== '' ? 'https://instagram.com/' . rawurlencode($insta) : '#' ?>" aria-label="Instagram">IG</a>
    <a href="<?= htmlspecialchars($mapsUrl) ?>" aria-label="Konum">📍</a>
    <a href="<?= $phone !== '' ? 'tel:' . preg_replace('/\s+/', '', $phone) : '#' ?>" aria-label="Telefon">☎</a>
  </div>
</footer>

<!-- ============ BOTTOM TABBAR (mobile) ============ -->
<nav class="tabbar" id="tabbar">
  <a href="index.php#anasayfa"><span class="ic">🏠</span>Ana Sayfa</a>
  <a href="menu.php" class="active"><span class="ic">☕</span>Menü</a>
  <a href="index.php#konum"><span class="ic">📍</span>Konum</a>
</nav>

<!-- ============ SAĞ ALT: KONUM / TELEFON / WHATSAPP (her zaman sabit) ============ -->
<?php require __DIR__ . '/partials/fab.php'; ?>

<script>
(function(){
  // ---------- HEADER SOLID ON SCROLL (menü sayfasında başlangıçtan solid) ----------
  var header = document.getElementById('siteHeader');
  function onScroll(){
    if(window.scrollY > 40) header.classList.add('solid');
    else header.classList.add('solid'); // bu sayfada her zaman solid kalsın
  }
  document.addEventListener('scroll', onScroll, {passive:true});

  // ---------- REVEAL ON SCROLL ----------
  var revealEls = document.querySelectorAll('.reveal');
  var io = new IntersectionObserver(function(entries){
    entries.forEach(function(en){
      if(en.isIntersecting){ en.target.classList.add('in'); io.unobserve(en.target); }
    });
  }, {threshold:.15});
  revealEls.forEach(function(el){ io.observe(el); });

  // ---------- KAYDIRMA İPUCU: kullanıcı kaydırınca kaybolsun ----------
  var scrollHint = document.getElementById('scrollHint');
  var menuScroll = document.getElementById('menuScroll');
  if (scrollHint && menuScroll) {
    menuScroll.addEventListener('scroll', function(){
      scrollHint.classList.add('hide');
    }, {passive:true, once:true});
  }
})();
</script>
</body>
</html>
