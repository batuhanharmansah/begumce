<?php
/**
 * Begümce — kafe sitesi (saf PHP, framework yok)
 *
 * Site ayarları (adres/telefon/instagram/saatler) veritabanından geliyor —
 * /admin panelinden yönetiliyor. Menü artık ayrı bir sayfada: menu.php
 * (verisi de aynı şekilde admin panelden yönetiliyor).
 */
require_once __DIR__ . '/config.php';

$settings = [];

try {
    $pdo = db();
    $rows = $pdo->query('SELECT `key`, `value` FROM settings')->fetchAll();
    foreach ($rows as $r) { $settings[$r['key']] = $r['value']; }
} catch (Throwable $e) {
    // DB henüz bağlanmadıysa boş ayarlarla devam et (placeholder metinler görünür)
}

$addr     = $settings['address']   ?? '';
$phone    = $settings['phone']     ?? '';
$insta    = $settings['instagram'] ?? '';
$hours    = $settings['hours']     ?: 'Her gün 08:00 – 23:00';
$mapsUrl  = $settings['maps_url']  ?: 'https://maps.google.com';

// WhatsApp/Instagram gibi yerlerde link paylaşılınca düzgün bir önizleme
// kartı (başlık/görsel) çıksın diye — gerçek domain'e göre otomatik hesaplanır.
$ogScheme  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$ogHost    = $_SERVER['HTTP_HOST'] ?? 'localhost';
$ogBaseUrl = $ogScheme . '://' . $ogHost;
$ogImage   = $ogBaseUrl . '/assets/disaridan/hero.jpg';
?>
<!DOCTYPE html>
<!--
  Begümce — kafe sitesi (mobil öncelikli, saf PHP)
  Adres/telefon/harita/saatler admin panelden (Ayarlar) yönetiliyor.
  ÖNEMLİ — yayına almadan önce değiştirilecekler:
  1) Instagram kullanıcı adı hâlâ boş — admin panelden (Ayarlar) girilebilir
  2) Menü verisi veritabanından geliyor (kategoriler/ürünler) — admin panelden yönetiliyor
-->
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Begümce — Niğde'de Zanaatkâr Kahve &amp; Patisserie</title>
<meta name="description" content="Begümce; özenle kavrulan kahveler, elde hazırlanan tatlılar ve dünya standartlarında bir sofra deneyimini Niğde'ye taşıyor.">
<meta name="theme-color" content="#3A0F2E">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Begümce">
<meta property="og:title" content="Begümce — Niğde'de Zanaatkâr Kahve &amp; Patisserie">
<meta property="og:description" content="Özenle kavrulan kahveler, elde hazırlanan tatlılar ve dünya standartlarında bir sofra deneyimi.">
<meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
<meta property="og:url" content="<?= htmlspecialchars($ogBaseUrl) ?>/">
<meta property="og:locale" content="tr_TR">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Begümce — Niğde'de Zanaatkâr Kahve &amp; Patisserie">
<meta name="twitter:description" content="Özenle kavrulan kahveler, elde hazırlanan tatlılar ve dünya standartlarında bir sofra deneyimi.">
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
<body class="locked">

<!-- ============ INTRO VIDEO SPLASH (üzerinde yazı yok) ============ -->
<div id="intro">
  <div class="progress" id="introProgress"></div>
  <video id="introVideo" src="assets/giris-video.mp4" muted playsinline preload="metadata"></video>
  <button class="skip" id="skipBtn" aria-label="Videoyu atla">✕</button>
</div>

<div class="noise"></div>

<!-- ============ HEADER ============ -->
<header id="siteHeader">
  <div class="header-left">
    <a href="#anasayfa" class="logo">Begümce<img src="assets/logo-mark.png" alt="Begümce leopar amblemi" width="260" height="273"></a>
    <nav class="desktop-nav">
      <a href="#konsept">Konsept</a>
      <a href="#galeri">Galeri</a>
      <a href="#disaridan">Dışarıdan</a>
      <a href="#konum">Konum</a>
    </nav>
  </div>
  <a href="/menu" class="menu-btn">Menü</a>
</header>

<!-- ============ HERO ============ -->
<section class="hero" id="anasayfa">
  <div class="blob b1"></div>
  <div class="blob b2"></div>
  <div class="hero-inner">
    <div class="hero-text">
      <span class="eyebrow"><span class="dot"></span> Begümce · Zanaatkâr Kahve &amp; Patisserie</span>
      <h1>Sıradana <em>meydan</em><br>okuyoruz.</h1>
      <p class="sub">Begümce, kahvede ve tatlıda dünya standartlarını Niğde'ye taşıyan bir adres. Özenle kavrulmuş çekirdekler, elde hazırlanan tatlılar, titizlikle seçilmiş her detay — burada hiçbir şey tesadüfe bırakılmıyor.</p>
      <div class="cta-row">
        <a href="/menu" class="btn primary">Menüyü Gör</a>
        <a href="#konum" class="btn ghost">Konum &amp; Saatler</a>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-visual-glow"></div>
      <div class="leopard-frame">
        <img src="assets/logo-mark-hero.png" alt="Begümce leopar amblemi" id="heroLeopard" width="800" height="841">
      </div>
    </div>
  </div>
  <div class="scroll-cue"><span class="line"></span>Kaydır</div>
</section>

<!-- ============ CONCEPT ============ -->
<section class="concept" id="konsept">
  <span class="kicker">Begümce</span>
  <p class="concept-tagline reveal">Pasta · Kahve · Çikolata</p>
  <h2 class="section-title reveal">Leopar<em>;</em></h2>
  <p class="section-lede reveal">güç, zarafet, özgüven, şık, cesur ve dikkat çekiciliği temsil eden çok güçlü bir semboldür.</p>
  <div class="concept-culture reveal">
    <h3>Tarihte ve kültürde leopar</h3>
    <div class="chip-row">
      <div class="chip"><span class="sw" style="background:var(--gold)"></span>Liderlik</div>
      <div class="chip"><span class="sw" style="background:var(--coral)"></span>Çeviklik</div>
      <div class="chip"><span class="sw" style="background:var(--gold-light)"></span>Bağımsızlık</div>
      <div class="chip"><span class="sw" style="background:var(--grape)"></span>Güçlü kadın enerjisi</div>
      <div class="chip"><span class="sw" style="background:var(--gold-deep)"></span>Sezgisel güç</div>
    </div>
    <p class="concept-culture-foot">— ile ilişkilendirilmiştir.</p>
  </div>
  <?php require __DIR__ . '/partials/ornament.php'; ?>
</section>

<!-- ============ GALLERY ============ -->
<section id="galeri">
  <span class="kicker">Vitrinden</span>
  <h2 class="section-title reveal">Tabakta <em>ustalık</em>.</h2>
  <p class="section-lede reveal">Her sunum, bir imza niteliğinde hazırlanıyor.</p>
  <div class="swatch-grid reveal">
    <div class="swatch" style="background-image:url('assets/gallery/icecekler.jpg')"><span>Renkli İçecekler</span></div>
    <div class="swatch" style="background-image:url('assets/gallery/tatli.jpg')"><span>Meyveli Tatlılar</span></div>
    <div class="swatch" style="background-image:url('assets/gallery/atistirmalik.jpg')"><span>Sliderlar &amp; Patates</span></div>
    <div class="swatch" style="background-image:url('assets/gallery/sunum.jpg')"><span>İmza Sunumlar</span></div>
  </div>
  <?php require __DIR__ . '/partials/ornament.php'; ?>
</section>

<!-- ============ DIŞARIDAN BEGÜMCE ============ -->
<section class="exterior" id="disaridan">
  <span class="kicker">Cadde'den</span>
  <h2 class="section-title reveal">Dışarıdan da <em>Begümce</em></h2>
  <p class="section-lede reveal">Pembe cephe, altın yaldızlı leopar — Niğde'de bir bakışta tanınan imza.</p>

  <div class="ext-carousel reveal">
    <div class="ext-track" id="extTrack">
      <div class="ext-slide"><img src="assets/disaridan/hero.jpg" alt="Begümce dış cephe" loading="lazy" width="1200" height="1500"></div>
      <div class="ext-slide"><img src="assets/disaridan/logo.jpg" alt="Begümce tabelası" loading="lazy" width="900" height="900"></div>
      <div class="ext-slide"><img src="assets/disaridan/gokyuzu.jpg" alt="Begümce, akşam gökyüzü" loading="lazy" width="900" height="900"></div>
      <div class="ext-slide"><img src="assets/disaridan/altinsaat.jpg" alt="Begümce, gün batımı" loading="lazy" width="900" height="900"></div>
      <div class="ext-slide"><img src="assets/disaridan/gunduz.jpg" alt="Begümce, gündüz cephe" loading="lazy" width="900" height="900"></div>
      <div class="ext-slide"><img src="assets/disaridan/daglar.jpg" alt="Begümce, dağ manzaralı cephe" loading="lazy" width="900" height="900"></div>
    </div>
    <button class="ext-nav prev" id="extPrev" type="button" aria-label="Önceki fotoğraf">‹</button>
    <button class="ext-nav next" id="extNext" type="button" aria-label="Sonraki fotoğraf">›</button>
    <div class="ext-dots" id="extDots">
      <button class="dot active" type="button" aria-label="1. fotoğraf"></button>
      <button class="dot" type="button" aria-label="2. fotoğraf"></button>
      <button class="dot" type="button" aria-label="3. fotoğraf"></button>
      <button class="dot" type="button" aria-label="4. fotoğraf"></button>
      <button class="dot" type="button" aria-label="5. fotoğraf"></button>
      <button class="dot" type="button" aria-label="6. fotoğraf"></button>
    </div>
  </div>
  <?php require __DIR__ . '/partials/ornament.php'; ?>
</section>

<!-- ============ LOCATION ============ -->
<section id="konum">
  <span class="kicker">Bize Ulaşın</span>
  <h2 class="section-title reveal">Konum &amp; <em>saatler</em></h2>
  <div class="loc-grid reveal">
    <div class="loc-card">
      <div class="ic">📍</div>
      <div><h4>Adres</h4><p><?= $addr !== '' ? htmlspecialchars($addr) : '[Mahalle, Sokak No, İlçe/Şehir]' ?></p></div>
    </div>
    <div class="loc-card">
      <div class="ic">🕐</div>
      <div><h4>Saatler</h4><p><?= htmlspecialchars($hours) ?></p></div>
    </div>
    <div class="loc-card">
      <div class="ic">📞</div>
      <div><h4>İletişim</h4><p><?= $phone !== '' ? htmlspecialchars($phone) : '[Telefon]' ?> · @<?= $insta !== '' ? htmlspecialchars($insta) : '[instagram]' ?></p></div>
    </div>
  </div>
  <a class="btn primary map-btn" href="<?= htmlspecialchars($mapsUrl) ?>" target="_blank" rel="noopener">Haritada Aç</a>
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
  <a href="#anasayfa" class="active" data-sec="anasayfa"><span class="ic">🏠</span>Ana Sayfa</a>
  <a href="/menu"><span class="ic">☕</span>Menü</a>
  <a href="#konum" data-sec="konum"><span class="ic">📍</span>Konum</a>
</nav>

<!-- ============ SAĞ ALT: KONUM / TELEFON / WHATSAPP (her zaman sabit) ============ -->
<?php require __DIR__ . '/partials/fab.php'; ?>
<?php require __DIR__ . '/partials/campaign-popup.php'; ?>
<?php require_once __DIR__ . '/partials/concepts.php'; render_active_concept($settings); ?>

<script>
(function(){
  // ---------- INTRO VIDEO ----------
  var intro = document.getElementById('intro');
  var video = document.getElementById('introVideo');
  var skipBtn = document.getElementById('skipBtn');
  var progress = document.getElementById('introProgress');
  var body = document.body;
  var closed = false;
  var INTRO_KEY = 'begumceIntroSeen';

  function markIntroSeen(){
    try { localStorage.setItem(INTRO_KEY, '1'); } catch(e) {}
  }

  function playHeroLeopardEntrance(){
    var heroLeopard = document.getElementById('heroLeopard');
    if (heroLeopard) { heroLeopard.classList.add('enter'); }
  }

  function closeIntro(){
    if(closed) return;
    closed = true;
    markIntroSeen();
    intro.classList.add('hide');
    body.classList.remove('locked');
    setTimeout(function(){ intro.style.display='none'; }, 750);

    // Hero'daki leopar amblemi: video kapanana kadar zaten görünmüyordu,
    // o yüzden giriş animasyonunu tam bu anda (görünür olduğu an) başlat.
    playHeroLeopardEntrance();
  }

  var alreadySeen = false;
  try { alreadySeen = localStorage.getItem(INTRO_KEY) === '1'; } catch(e) {}

  if (alreadySeen) {
    // Bu tarayıcıda video daha önce izlendi — her seferinde zorlamayalım,
    // sayfayı doğrudan aç (video hiç oynatılmaz, veri de harcanmaz).
    closed = true;
    intro.style.display = 'none';
    body.classList.remove('locked');
    playHeroLeopardEntrance();
  } else {
    skipBtn.addEventListener('click', closeIntro);

    video.addEventListener('timeupdate', function(){
      if(video.duration){
        progress.style.width = (video.currentTime / video.duration * 100) + '%';
      }
    });

    video.addEventListener('ended', closeIntro);

    // Safety: if autoplay is blocked or video fails, don't trap the user
    var playPromise = video.play();
    if(playPromise !== undefined){
      playPromise.catch(function(){ setTimeout(closeIntro, 400); });
    }
    video.addEventListener('error', closeIntro);
    // hard fallback in case 'ended' never fires on some mobile browsers
    setTimeout(closeIntro, 9000);
  }

  // ---------- HEADER SOLID ON SCROLL ----------
  var header = document.getElementById('siteHeader');
  function onScroll(){
    if(window.scrollY > 40) header.classList.add('solid');
    else header.classList.remove('solid');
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

  // ---------- SCROLL SPY FOR TABBAR ----------
  var tabLinks = document.querySelectorAll('.tabbar a');
  var sections = Array.prototype.map.call(tabLinks, function(a){
    return document.getElementById(a.getAttribute('data-sec'));
  }).filter(Boolean);

  var spy = new IntersectionObserver(function(entries){
    entries.forEach(function(en){
      if(en.isIntersecting){
        var id = en.target.id;
        tabLinks.forEach(function(a){
          a.classList.toggle('active', a.getAttribute('data-sec') === id);
        });
      }
    });
  }, {rootMargin:'-40% 0px -50% 0px', threshold:0});
  sections.forEach(function(s){ spy.observe(s); });

  // ---------- PARALLAX BLOBS (lightweight, desktop-ish) ----------
  var blobs = document.querySelectorAll('.blob');
  document.addEventListener('scroll', function(){
    var y = window.scrollY;
    blobs.forEach(function(b, i){
      b.style.transform = 'translateY(' + (y * (0.05 + i*0.02)) + 'px)';
    });
  }, {passive:true});
})();
</script>

<script>
(function(){
  // ---------- "DIŞARIDAN BEGÜMCE" — basit fotoğraf karuseli ----------
  // Animasyon/efekt yok: normal fotoğraflar, ok butonları / noktalar / parmakla
  // kaydırma ile diğerlerine geçiliyor. Harici kütüphane yok, saf JS.
  var track = document.getElementById('extTrack');
  if (!track) return;

  var slides = track.children;
  var count = slides.length;
  var prevBtn = document.getElementById('extPrev');
  var nextBtn = document.getElementById('extNext');
  var dots = document.querySelectorAll('#extDots .dot');

  function currentIndex(){
    return Math.round(track.scrollLeft / track.clientWidth) || 0;
  }

  function setActiveDot(i){
    dots.forEach(function(d, idx){ d.classList.toggle('active', idx === i); });
  }

  function goTo(i){
    i = Math.max(0, Math.min(count - 1, i));
    track.scrollTo({ left: track.clientWidth * i, behavior: 'smooth' });
    setActiveDot(i);
  }

  if (prevBtn) prevBtn.addEventListener('click', function(){ goTo(currentIndex() - 1); });
  if (nextBtn) nextBtn.addEventListener('click', function(){ goTo(currentIndex() + 1); });
  dots.forEach(function(dot, i){ dot.addEventListener('click', function(){ goTo(i); }); });

  // Parmakla/trackpad ile kaydırınca noktalar da güncellensin
  var scrollTimer;
  track.addEventListener('scroll', function(){
    clearTimeout(scrollTimer);
    scrollTimer = setTimeout(function(){ setActiveDot(currentIndex()); }, 100);
  }, {passive:true});

  // Ekran döndürülünce/pencere yeniden boyutlanınca aktif fotoğrafta kal
  window.addEventListener('resize', function(){ goTo(currentIndex()); });
})();
</script>
</body>
</html>
