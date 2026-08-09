<?php
/**
 * Begümce — Menü sayfası (saf PHP, framework yok)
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
                'icon'     => $cat['icon'],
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
            'icon' => '☕', 'category' => 'Kahve',
            'items' => [
                ['name' => 'Karamelli Krema', 'description' => 'Tuzlu karamel, çift shot espresso', 'price' => null, 'photo' => null, 'glyph' => '🍮', 'card_color' => 'c1'],
                ['name' => 'Fındıklı Flat White', 'description' => 'Ev yapımı fındık sütü', 'price' => null, 'photo' => null, 'glyph' => '🌰', 'card_color' => 'c5'],
                ['name' => 'Portakallı Espresso Tonic', 'description' => 'Soğuk, ferah, turunçlu', 'price' => null, 'photo' => null, 'glyph' => '🧊', 'card_color' => 'c3'],
            ],
        ],
        [
            'icon' => '🍰', 'category' => 'Tatlı',
            'items' => [
                ['name' => 'Limonlu Bazlama Kek', 'description' => 'Ekşimsi, hafif', 'price' => null, 'photo' => null, 'glyph' => '🍋', 'card_color' => 'c2'],
                ['name' => 'Deniz Tuzlu Brownie', 'description' => '%70 bitter çikolata', 'price' => null, 'photo' => null, 'glyph' => '🍫', 'card_color' => 'c4'],
                ['name' => 'Şeftalili Cheesecake', 'description' => 'Mevsimlik', 'price' => null, 'photo' => null, 'glyph' => '🍑', 'card_color' => 'c1'],
            ],
        ],
        [
            'icon' => '🥐', 'category' => 'Atıştırmalık',
            'items' => [
                ['name' => 'Avokadolu Tost', 'description' => 'Ekşi mayalı ekmek', 'price' => null, 'photo' => null, 'glyph' => '🥑', 'card_color' => 'c3'],
                ['name' => 'Peynir Tabağı', 'description' => '3 çeşit, reçel eşliğinde', 'price' => null, 'photo' => null, 'glyph' => '🧀', 'card_color' => 'c5'],
                ['name' => 'Renkli Kinoa Salata', 'description' => 'Mevsim sebzeleri', 'price' => null, 'photo' => null, 'glyph' => '🥗', 'card_color' => 'c2'],
            ],
        ],
    ];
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
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Menü — Begümce | Zanaatkâr Kahve &amp; Tatlı</title>
<meta name="description" content="Begümce menüsü: özenle kavrulmuş kahveler, elde hazırlanan tatlılar ve atıştırmalıklar.">
<meta name="theme-color" content="#3A0F2E">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Begümce">
<meta property="og:title" content="Menü — Begümce | Zanaatkâr Kahve &amp; Tatlı">
<meta property="og:description" content="Özenle kavrulmuş kahveler, elde hazırlanan tatlılar ve atıştırmalıklar.">
<meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
<meta property="og:url" content="<?= htmlspecialchars($ogBaseUrl) ?>/menu">
<meta property="og:locale" content="tr_TR">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Menü — Begümce | Zanaatkâr Kahve &amp; Tatlı">
<meta name="twitter:description" content="Özenle kavrulmuş kahveler, elde hazırlanan tatlılar ve atıştırmalıklar.">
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
    <a href="/" class="logo">Begümce<img src="assets/logo-mark.png" alt="Begümce leopar amblemi" width="260" height="273"></a>
    <nav class="desktop-nav">
      <a href="/#konsept">Konsept</a>
      <a href="/#galeri">Galeri</a>
      <a href="/#disaridan">Dışarıdan</a>
      <a href="/#konum">Konum</a>
    </nav>
  </div>
  <a href="/" class="menu-btn">Ana Sayfa</a>
</header>

<!-- ============ MİNİ HERO ============ -->
<section class="page-intro">
  <div class="blob b1"></div>
  <div class="blob b2"></div>
  <span class="kicker">Menü</span>
  <h2 class="section-title reveal">İmza <em>lezzetler</em>.</h2>
  <p class="section-lede reveal">Zanaatkâr elinden çıkan, özenle seçilmiş bir seçki aşağıda.</p>
  <?php require __DIR__ . '/partials/ornament.php'; ?>
</section>

<!-- ============ MENÜ (verisi $menu dizisinden geliyor) ============ -->
<section id="menu">
  <?php foreach ($menu as $cat): ?>
  <div class="menu-cat reveal">
    <h3><?= $cat['icon'] ?> <?= htmlspecialchars($cat['category']) ?></h3>
    <div class="menu-scroll">
      <?php foreach ($cat['items'] as $i => $item): ?>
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
  <?php endforeach; ?>
</section>

<!-- ============ FOOTER ============ -->
<footer id="iletisim">
  <div class="word">Begümce</div>
  <p>© 2026 Begümce · Niğde'de zanaatkâr kahve ve tatlının adresi</p>
  <div class="socials">
    <a href="<?= $insta !== '' ? 'https://instagram.com/' . rawurlencode($insta) : '#' ?>" aria-label="Instagram" title="Instagram">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
    </a>
    <a href="<?= htmlspecialchars($mapsUrl) ?>" aria-label="Konum">📍</a>
    <a href="<?= $phone !== '' ? 'tel:' . preg_replace('/\s+/', '', $phone) : '#' ?>" aria-label="Telefon">☎</a>
  </div>
  <p class="credit"><a href="https://harmansahyazilim.com" target="_blank" rel="noopener noreferrer">Harmanşah Yazılım</a> tarafından yapılmıştır</p>
</footer>

<!-- ============ BOTTOM TABBAR (mobile) ============ -->
<nav class="tabbar" id="tabbar">
  <a href="/#anasayfa"><span class="ic">🏠</span>Ana Sayfa</a>
  <a href="/menu" class="active"><span class="ic">☕</span>Menü</a>
  <a href="/#konum"><span class="ic">📍</span>Konum</a>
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
})();
</script>
</body>
</html>
