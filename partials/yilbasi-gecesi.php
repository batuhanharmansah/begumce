<?php
/**
 * "Yılbaşı Gecesi" butonu + menü penceresi (menu.php kategori listesinde, başlığın altında).
 *
 * - Buton ve pencere, $ny_end tarihinde (00:00, İstanbul saati) otomatik kalkar.
 *   Gelecek yıl için sadece aşağıdaki $ny_end (ve istenirse içerik/fiyat) güncellenir.
 * - İçerik aşağıdaki dizilerde — düzenlemek için sadece metni değiştir.
 */
$ny_end   = '2027-01-01';              // bu tarihten itibaren buton görünmez
$ny_phone = '05513935151';             // arama
$ny_wa    = '905513935151';            // WhatsApp (uluslararası biçim)
$ny_phone_pretty = '0 551 393 51 51';

try {
    $ny_now = new DateTime('now', new DateTimeZone('Europe/Istanbul'));
    if ($ny_now->format('Y-m-d') >= $ny_end) return;
} catch (Throwable $e) {
    if (date('Y-m-d') >= $ny_end) return;
}

$ny_boxes = [
    ['Başlangıç',               ['Lebeniye Çorba']],
    ['Lezzet Tabağı',           ['Kuru Dolma', 'Yaprak Sarma', 'Çiğ Köfte', 'Haydari', 'Humus']],
    ['Ana Yemek · Et Menüsü',   ['Bonfile (Mantar Soslu)', 'Patates Püresi', 'Sebze Sote', 'Salata · Tatlı (Browni)']],
    ['Ana Yemek · Tavuk Menüsü',['Piliç Topkapı', 'Sebze Sote', 'Salata · Tatlı (Browni)']],
    ['Çocuk Menüsü 1',          ['Izgara Köfte', 'Domatesli Spagetti', 'Patates Püresi', 'Salata · Tatlı (Browni)']],
    ['Çocuk Menüsü 2',          ['Çıtır Tavuk', 'Patates Kızartması', 'Salata · Tatlı (Browni)']],
    ['Masaya Özel İkramlar',    ['Meyve Tabağı', 'Külah Mısır', 'Patlamış Mısır']],
    ['İçecekler',               ['Gazlı İçecek – Ayran – Limonata (Seçenekler)', '1 Adet Çay', '1 Adet Su']],
];
$ny_gifts = ['İki kişilik yemek', 'İki kişilik kahvaltı', 'Begümce\'ye özel yaş pasta', '5 kişiye %10 indirim hediye çeki'];
$ny_band  = [
    ['Bağlama & Solist', 'Kadir Kahraman'],
    ['E. Gitar & Solist', 'Mustafa Kahraman'],
    ['Bateri', 'Berhan Demirbilek'],
    ['Akustik Gitar', 'Talha Gökler'],
];
$ny_wa_text = rawurlencode('Merhaba, Yılbaşı Gecesi için rezervasyon yaptırmak istiyorum.');
?>
<button type="button" class="nyn-btn" id="nynOpen" aria-haspopup="dialog">
  <span class="nyn-snow" aria-hidden="true"><img src="assets/logo-mark.png" alt="" width="260" height="273"></span>
  <span class="nyn-label">Yılbaşı Gecesi<small>Özel menü &amp; canlı müzik · Rezervasyon</small></span>
  <span class="nyn-arrow" aria-hidden="true">→</span>
</button>

<div class="nyn-backdrop" id="nynModal" hidden role="dialog" aria-modal="true" aria-labelledby="nynTitle">
  <div class="nyn-box">
    <button type="button" class="nyn-close" id="nynClose" aria-label="Kapat">×</button>
    <div class="nyn-leo nyn-leo-a" aria-hidden="true"></div>
    <div class="nyn-leo nyn-leo-b" aria-hidden="true"></div>
    <div class="nyn-spots nyn-spots-top" aria-hidden="true"></div>
    <div class="nyn-spots nyn-spots-bot" aria-hidden="true"></div>
    <div class="nyn-head">
      <div class="nyn-medal"><img src="assets/logo-mark.png" alt="Begümce" width="260" height="273"></div>
      <p class="nyn-tag">Bu gece dansın, müziğin ve mutluluğun gecesi!</p>
      <h2 id="nynTitle"><span>❄</span> Yılbaşı Menüsü <span>❄</span></h2>
    </div>

    <div class="nyn-grid">
      <?php foreach ($ny_boxes as $b): ?>
        <div class="nyn-card">
          <h3><?= htmlspecialchars($b[0]) ?></h3>
          <ul><?php foreach ($b[1] as $li): ?><li><?= htmlspecialchars($li) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="nyn-grid nyn-grid-2">
      <div class="nyn-card">
        <h3>Yılbaşına Özel Hediye Çekilişi</h3>
        <ul class="nyn-two"><?php foreach ($ny_gifts as $g): ?><li><?= htmlspecialchars($g) ?></li><?php endforeach; ?></ul>
      </div>
      <div class="nyn-card">
        <h3>Yeni Yılın İlk Sıcak Çikolatası</h3>
        <p>Saat 00.10'da ateş çukuru eşliğinde sıcak çikolata / sahlep (seçenekler)</p>
      </div>
    </div>

    <div class="nyn-music">
      <h3>♫ Canlı Müzik ♫</h3>
      <div class="nyn-band"><?php foreach ($ny_band as $m): ?><span><b><?= htmlspecialchars($m[0]) ?>:</b> <?= htmlspecialchars($m[1]) ?></span><?php endforeach; ?></div>
    </div>

    <div class="nyn-prices">
      <div><small>Menü</small><b>2900 ₺</b></div>
      <div><small>Çocuk Menüsü</small><b>1700 ₺</b></div>
    </div>
    <p class="nyn-note">❄ Kontenjanımız sınırlıdır ❄</p>

    <div class="nyn-rez">
      <div class="nyn-rez-title">Rezervasyon · <?= htmlspecialchars($ny_phone_pretty) ?></div>
      <div class="nyn-rez-btns">
        <a class="nyn-act nyn-call" href="tel:<?= $ny_phone ?>">📞 Hemen Ara</a>
        <a class="nyn-act nyn-wa" href="https://wa.me/<?= $ny_wa ?>?text=<?= $ny_wa_text ?>" target="_blank" rel="noopener noreferrer">💬 WhatsApp ile Yaz</a>
      </div>
    </div>
  </div>
</div>

<style>
  .nyn-btn{
    margin-top:22px; display:inline-flex; align-items:center; gap:14px; text-align:left; cursor:pointer; border:0;
    padding:12px 22px 12px 14px; border-radius:999px; font-family:inherit;
    background:linear-gradient(135deg,#2A0A22 0%,#5A1740 100%); color:#F6DFA0;
    border:1.5px solid #D9B24A; box-shadow:0 10px 26px rgba(42,10,34,.4), inset 0 0 0 1px rgba(255,255,255,.08);
    animation:nynGlow 2.8s ease-in-out infinite; transition:transform .15s;
  }
  .nyn-btn:hover{transform:translateY(-2px);}
  .nyn-snow{display:grid; place-items:center; width:42px; height:42px; border-radius:50%; background:radial-gradient(circle at 35% 30%,#FFFDF6,#F1DDB0); border:1.5px solid #D9B24A;}
  .nyn-label{display:block; font-family:'Fraunces',Georgia,serif; font-weight:700; font-size:18px; line-height:1.1; color:#F6DFA0;}
  .nyn-label small{display:block; margin-top:3px; font-family:inherit; font-weight:500; font-size:11.5px; color:rgba(246,223,160,.75); letter-spacing:.02em;}
  .nyn-arrow{font-size:20px; color:#D9B24A; transition:transform .2s;}
  .nyn-btn:hover .nyn-arrow{transform:translateX(4px);}
  @keyframes nynGlow{0%,100%{box-shadow:0 10px 26px rgba(42,10,34,.4), 0 0 0 0 rgba(217,178,74,.45);} 50%{box-shadow:0 10px 26px rgba(42,10,34,.4), 0 0 0 10px rgba(217,178,74,0);}}
  @keyframes nynSpin{to{transform:rotate(360deg);}}

  .nyn-backdrop{position:fixed; inset:0; z-index:9500; background:rgba(22,5,17,.78); display:flex; align-items:flex-start; justify-content:center; padding:20px 14px; overflow-y:auto; opacity:0; transition:opacity .25s; -webkit-overflow-scrolling:touch;}
  .nyn-backdrop.open{opacity:1;}
  .nyn-backdrop[hidden]{display:none;}
  body.nyn-lock{overflow:hidden;}
  .nyn-box{
    position:relative; width:min(760px,100%); margin:auto; padding:30px 24px 26px; border-radius:26px; color:#F4EBD3; text-align:center;
    background:
      url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='150' height='130' viewBox='0 0 150 130'><g fill='none' stroke='%23D9B24A' stroke-opacity='.17' stroke-width='5' stroke-linecap='round'><path d='M22 30 C20 16 36 8 47 14'/><path d='M50 17 C60 25 58 41 44 46'/><path d='M38 47 C25 49 17 41 17 34'/><path d='M104 80 C102 66 118 58 129 64'/><path d='M132 67 C142 75 140 91 126 96'/><path d='M120 97 C107 99 99 91 99 84'/><path d='M96 20 C100 12 110 11 114 17'/><path d='M30 98 C24 104 28 114 36 114'/></g><g fill='%23D9B24A' fill-opacity='.13'><circle cx='34' cy='31' r='4.5'/><circle cx='116' cy='81' r='4.5'/><ellipse cx='75' cy='62' rx='6' ry='3.6' transform='rotate(-25 75 62)'/><ellipse cx='142' cy='22' rx='5' ry='3' transform='rotate(35 142 22)'/><ellipse cx='8' cy='80' rx='5' ry='3' transform='rotate(15 8 80)'/><circle cx='70' cy='116' r='3'/></g></svg>") 0 0/150px 130px,
      radial-gradient(120% 70% at 50% 0%, #5E1A43 0%, #3A0F2E 52%, #220819 100%);
    border:1.5px solid #D9B24A; box-shadow:0 30px 80px rgba(0,0,0,.55);
    transform:translateY(16px) scale(.98); transition:transform .3s;
  }
  .nyn-backdrop.open .nyn-box{transform:none;}
  .nyn-box::before{content:""; position:absolute; inset:7px; border:1px solid rgba(217,178,74,.35); border-radius:20px; pointer-events:none;}
  .nyn-close{position:absolute; top:12px; right:12px; width:36px; height:36px; border-radius:50%; border:1px solid rgba(217,178,74,.6); background:rgba(0,0,0,.35); color:#F6DFA0; font-size:22px; line-height:1; cursor:pointer; z-index:2;}
  /* ---- Leopar teması ---- */
  .nyn-box{overflow:hidden;}
  .nyn-box > *:not(.nyn-leo):not(.nyn-spots):not(.nyn-close){position:relative; z-index:2;}
  .nyn-close{z-index:5;}
  /* Altın leopar silüeti: logo PNG'sinin şeklini maske olarak kullanır, rengi altın gradyan */
  .nyn-leo{
    position:absolute; z-index:1; pointer-events:none; user-select:none;
    background:linear-gradient(155deg,#FFF0BE 0%,#E3BE5C 45%,#9B7418 100%);
    -webkit-mask:url("assets/logo-mark-hero.png") center/contain no-repeat; mask:url("assets/logo-mark-hero.png") center/contain no-repeat;
  }
  .nyn-leo-a{width:340px; height:357px; right:-60px; top:34%; opacity:.17; transform:rotate(6deg);}
  .nyn-leo-b{width:230px; height:242px; left:-62px; top:9%; opacity:.11; transform:scaleX(-1) rotate(-8deg);}
  @media (max-width:560px){ .nyn-leo-a{width:270px; height:284px; right:-70px; top:40%;} .nyn-leo-b{width:190px; height:200px; left:-60px;} }
  /* leopar benekli (rozet) şeritler */
  .nyn-spots{
    position:absolute; left:0; right:0; height:34px; z-index:1; pointer-events:none; opacity:.9;
    background:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='96' height='34' viewBox='0 0 96 34'><g fill='none' stroke='%23D9B24A' stroke-width='3.2' stroke-linecap='round'><path d='M10 17 C9 9 17 5 23 8'/><path d='M25 10 C30 14 29 22 22 25'/><path d='M19 26 C12 27 8 23 8 20'/><path d='M60 14 C59 7 67 3 73 6'/><path d='M75 8 C80 12 79 20 72 23'/><path d='M69 24 C62 25 58 21 58 18'/></g><g fill='%23F6DFA0'><circle cx='18' cy='17' r='2.4'/><circle cx='67' cy='14' r='2.4'/><ellipse cx='42' cy='26' rx='3.4' ry='2.2' transform='rotate(-25 42 26)'/><ellipse cx='88' cy='9' rx='3.2' ry='2' transform='rotate(30 88 9)'/><circle cx='46' cy='6' r='1.7'/><circle cx='90' cy='27' r='1.7'/></g></svg>") repeat-x 0 0/96px 34px;
  }
  .nyn-spots-top{top:0; -webkit-mask-image:linear-gradient(#000 25%, transparent); mask-image:linear-gradient(#000 25%, transparent); border-radius:26px 26px 0 0;}
  .nyn-spots-bot{bottom:0; -webkit-mask-image:linear-gradient(transparent, #000 75%); mask-image:linear-gradient(transparent, #000 75%); border-radius:0 0 26px 26px;}
  .nyn-medal{width:78px; height:78px; margin:0 auto 6px; border-radius:50%; display:grid; place-items:center; background:radial-gradient(circle at 35% 30%,#FFFDF6,#F1DDB0); border:2px solid #D9B24A; box-shadow:0 0 0 5px rgba(217,178,74,.25), 0 10px 24px rgba(0,0,0,.45);}
  .nyn-medal img{width:52px; height:auto;}
  .nyn-snow img{width:26px; height:auto; display:block;}
  .nyn-card{background:linear-gradient(160deg,rgba(255,236,200,.10),rgba(30,8,24,.55)); backdrop-filter:blur(2px); box-shadow:inset 0 1px 0 rgba(255,236,200,.18);}
  .nyn-tag{font-family:'Fraunces',Georgia,serif; font-style:italic; font-size:19px; color:#F6DFA0; margin:6px 28px 8px;}
  .nyn-head h2{font-family:'Fraunces',Georgia,serif; font-weight:800; font-size:32px; display:flex; align-items:center; justify-content:center; gap:12px;
    background:linear-gradient(180deg,#FFF3C4 0%,#E8C45E 55%,#B8901F 100%); -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent; color:#F1D48C;}
  .nyn-head h2 span{font-size:20px; -webkit-text-fill-color:#F6DFA0; color:#F6DFA0;}
  .nyn-grid{display:grid; grid-template-columns:repeat(2,1fr); gap:12px; margin-top:16px; text-align:center;}
  .nyn-grid-2{grid-template-columns:1fr 1fr;}
  .nyn-card{padding:14px 12px 12px; border-radius:14px; background:rgba(255,255,255,.05); border:1px solid rgba(217,178,74,.45);}
  .nyn-card h3{font-family:'Fraunces',Georgia,serif; font-weight:700; font-size:16px; color:#F1D48C; padding-bottom:7px; margin-bottom:8px; border-bottom:1px solid rgba(217,178,74,.3);}
  .nyn-card ul{list-style:none; padding:0; margin:0; font-size:14px; line-height:1.55;}
  .nyn-card li::before{content:"•"; color:#D9B24A; margin-right:7px;}
  .nyn-card li{text-align:left; padding-left:6px;}
  .nyn-card p{font-size:14px; line-height:1.5; margin:0; opacity:.92;}
  .nyn-two{display:grid; grid-template-columns:1fr 1fr; column-gap:10px;}
  .nyn-music{margin-top:12px; padding:14px 14px 12px; border-radius:16px; border:1.5px solid rgba(217,178,74,.6); background:rgba(255,255,255,.04);}
  .nyn-music h3{font-family:'Fraunces',Georgia,serif; letter-spacing:.14em; font-size:17px; color:#F6DFA0; margin-bottom:8px;}
  .nyn-band{display:flex; flex-wrap:wrap; gap:6px 18px; justify-content:center; font-size:13.5px;}
  .nyn-band b{color:#F1D48C;}
  .nyn-prices{display:flex; gap:12px; justify-content:center; margin-top:14px; flex-wrap:wrap;}
  .nyn-prices div{flex:1 1 150px; padding:10px 16px; border-radius:999px; background:linear-gradient(135deg,#FFF0BE,#E3BE5C 50%,#B8901F); color:#3A0F2E; text-align:center; box-shadow:0 8px 18px rgba(0,0,0,.35);}
  .nyn-prices small{display:block; font-size:11px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; opacity:.8;}
  .nyn-prices b{font-family:'Fraunces',Georgia,serif; font-size:26px; font-weight:800;}
  .nyn-note{margin:12px 0 0; font-weight:700; color:#F1D48C; font-size:14px; letter-spacing:.02em;}
  .nyn-rez{margin-top:14px; padding:16px 14px 14px; border-radius:20px; background:linear-gradient(135deg,rgba(246,222,143,.14),rgba(201,162,39,.08)); border:1px solid rgba(217,178,74,.6);}
  .nyn-rez-title{font-weight:800; font-size:17px; color:#F6DFA0; margin-bottom:12px;}
  .nyn-rez-btns{display:flex; gap:10px; justify-content:center; flex-wrap:wrap;}
  .nyn-act{flex:1 1 200px; padding:14px 18px; border-radius:999px; font-weight:800; font-size:15.5px; text-decoration:none; text-align:center; transition:transform .15s;}
  .nyn-act:hover{transform:translateY(-2px);}
  .nyn-call{background:linear-gradient(135deg,#FFF0BE,#E3BE5C 50%,#B8901F); color:#3A0F2E;}
  .nyn-wa{background:#25D366; color:#073B1C;}
  @media (max-width:560px){
    .nyn-box{padding:26px 14px 20px;}
    .nyn-head h2{font-size:24px;}
    .nyn-tag{font-size:16px; margin:6px 24px 8px;}
    .nyn-grid,.nyn-grid-2{grid-template-columns:1fr;}
    .nyn-two{grid-template-columns:1fr;}
    .nyn-label{font-size:16.5px;}
  }
  @media (prefers-reduced-motion: reduce){ .nyn-btn,.nyn-snow{animation:none;} .nyn-backdrop,.nyn-box{transition:none;} }
</style>
<script>
(function(){
  var m = document.getElementById('nynModal'), o = document.getElementById('nynOpen');
  if (!m || !o) return;
  document.body.appendChild(m);   // üst katman bağlamlarına takılmasın (header/kartların üstünde dursun)
  function open(){ m.hidden = false; document.body.classList.add('nyn-lock'); requestAnimationFrame(function(){ m.classList.add('open'); m.scrollTop = 0; }); }
  function close(){ m.classList.remove('open'); document.body.classList.remove('nyn-lock'); setTimeout(function(){ m.hidden = true; }, 250); }
  o.addEventListener('click', open);
  document.getElementById('nynClose').addEventListener('click', close);
  m.addEventListener('click', function(e){ if (e.target === m) close(); });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && !m.hidden) close(); });
  // Sayfa açık kalırsa 1 Ocak 00:00'da butonu canlı kaldır
  var end = new Date('<?= $ny_end ?>T00:00:00+03:00').getTime(), left = end - Date.now();
  if (left > 0 && left < 2147000000) setTimeout(function(){ o.remove(); m.remove(); }, left);
})();
</script>
