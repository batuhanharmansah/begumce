<?php
/**
 * Aktif kampanyayı popup olarak gösterir (index.php ve menu.php'de </body> öncesi).
 * Tablo yoksa / kampanya yoksa hiçbir şey basmaz, siteyi bozmaz.
 * Aynı kampanya aynı oturumda (sekme açık kaldığı sürece) bir kez gösterilir.
 */
$campaign = null;
try {
    $stmt = db()->query("
        SELECT * FROM campaigns
        WHERE is_active = 1
          AND (starts_on IS NULL OR starts_on <= CURDATE())
          AND (ends_on IS NULL OR ends_on >= CURDATE())
        ORDER BY id DESC LIMIT 1
    ");
    $campaign = $stmt->fetch() ?: null;
} catch (Throwable $e) {
    $campaign = null;
}
$cpItems = [];
if ($campaign) {
    try {
        $s = db()->prepare('SELECT p.name, p.price, cp.campaign_price FROM campaign_products cp JOIN products p ON p.id = cp.product_id WHERE cp.campaign_id = ? AND p.is_active = 1 ORDER BY p.sort_order, p.id');
        $s->execute([(int) $campaign['id']]);
        $cpItems = $s->fetchAll();
    } catch (Throwable $e) { $cpItems = []; }
}
function cp_fmt($v): string { return number_format((float) $v, 0, ',', '.') . ' ₺'; }
if ($campaign):
    $cpKey = 'cp_' . (int) $campaign['id'] . '_' . substr(md5($campaign['title'] . $campaign['body'] . ($campaign['photo'] ?? '')), 0, 8);
?>
<style>
  .cp-backdrop{position:fixed; inset:0; z-index:9999; background:rgba(33,16,22,.6); display:flex; align-items:center; justify-content:center; padding:20px; opacity:0; transition:opacity .25s;}
  .cp-backdrop.open{opacity:1;}
  .cp-backdrop[hidden]{display:none;}
  .cp-box{position:relative; width:min(380px,100%); max-height:90vh; overflow:auto; background:var(--cream,#FBF1E2); color:var(--ink,#211016); border-radius:24px; border:1px solid rgba(201,162,39,.5); box-shadow:0 30px 70px rgba(0,0,0,.4); text-align:center; transform:translateY(14px) scale(.97); transition:transform .25s;}
  .cp-backdrop.open .cp-box{transform:none;}
  .cp-box{background:radial-gradient(120% 80% at 50% 0%, #FFF9F0 0%, var(--cream,#FBF1E2) 60%, #F3E0C0 100%);}
  /* ince altın çift çerçeve */
  .cp-box::before{content:""; position:absolute; inset:8px; border:1px solid rgba(201,162,39,.55); border-radius:18px; pointer-events:none; z-index:3;}
  .cp-box::after{content:""; position:absolute; inset:12px; border:1px solid rgba(201,162,39,.22); border-radius:15px; pointer-events:none; z-index:3;}
  .cp-leopard{position:absolute; right:-46px; bottom:-34px; width:250px; height:auto; opacity:.15; transform:rotate(-8deg); pointer-events:none; user-select:none; z-index:1;}
  .cp-leopard-tl{position:absolute; left:-70px; top:-30px; width:170px; height:auto; opacity:.08; transform:rotate(190deg) scaleX(-1); pointer-events:none; user-select:none; z-index:1;}
  .cp-img{position:relative; z-index:2; width:100%; aspect-ratio:16/10; background-size:cover; background-position:center;}
  .cp-inner{position:relative; z-index:2; padding:26px 28px 30px;}
  .cp-medal{width:68px; height:68px; margin:0 auto 12px; border-radius:50%; display:flex; align-items:center; justify-content:center; background:radial-gradient(circle at 35% 30%, #FFFDF6, #F6E7C8); border:1.5px solid #C9A227; box-shadow:0 0 0 4px rgba(251,241,226,.9), 0 8px 20px rgba(33,16,22,.22);}
  .cp-medal img{width:44px; height:auto; display:block;}
  .cp-has-photo .cp-medal{margin-top:-52px; position:relative;}
  .cp-orn{display:flex; align-items:center; justify-content:center; gap:10px; margin:12px auto 0; color:#C9A227; font-size:11px;}
  .cp-orn::before,.cp-orn::after{content:""; height:1px; width:56px; background:linear-gradient(90deg, transparent, #C9A227);}
  .cp-orn::after{background:linear-gradient(90deg, #C9A227, transparent);}

  /* ---------- Animasyonlar ---------- */
  @keyframes cpLeopardIn{from{opacity:0; transform:translate(40px,30px) rotate(-8deg) scale(.88);} to{opacity:.15; transform:rotate(-8deg);}}
  @keyframes cpLeopardFloat{0%,100%{translate:0 0;} 50%{translate:-5px -9px;}}
  @keyframes cpLeopardTlIn{from{opacity:0;} to{opacity:.08;}}
  @keyframes cpMedalPop{0%{opacity:0; transform:scale(.4) rotate(-14deg);} 60%{opacity:1; transform:scale(1.1) rotate(3deg);} 100%{opacity:1; transform:none;}}
  @keyframes cpMedalGlow{0%,100%{box-shadow:0 0 0 4px rgba(251,241,226,.9), 0 8px 20px rgba(33,16,22,.22), 0 0 0 0 rgba(201,162,39,.45);} 50%{box-shadow:0 0 0 4px rgba(251,241,226,.9), 0 8px 20px rgba(33,16,22,.22), 0 0 0 11px rgba(201,162,39,0);}}
  @keyframes cpRise{from{opacity:0; transform:translateY(12px);} to{opacity:1; transform:none;}}
  @keyframes cpLine{from{transform:scaleX(0);} to{transform:scaleX(1);}}
  @keyframes cpFrame{from{opacity:0; inset:20px;} to{opacity:1; inset:8px;}}
  .cp-backdrop.open .cp-leopard{animation:cpLeopardIn .9s .25s cubic-bezier(.2,.8,.2,1) both, cpLeopardFloat 6s 1.2s ease-in-out infinite;}
  .cp-backdrop.open .cp-leopard-tl{animation:cpLeopardTlIn 1.2s .4s ease both;}
  .cp-backdrop.open .cp-medal{animation:cpMedalPop .7s .2s cubic-bezier(.2,.9,.3,1.2) both, cpMedalGlow 2.6s 1s ease-out infinite;}
  .cp-backdrop.open .cp-box::before{animation:cpFrame .7s .1s ease both;}
  .cp-backdrop.open .cp-kicker{animation:cpRise .5s .45s ease both;}
  .cp-backdrop.open .cp-orn{animation:cpRise .5s .55s ease both;}
  .cp-backdrop.open .cp-orn::before,.cp-backdrop.open .cp-orn::after{animation:cpLine .6s .6s ease both; transform-origin:right;}
  .cp-backdrop.open .cp-orn::after{transform-origin:left;}
  .cp-backdrop.open .cp-title{animation:cpRise .55s .65s ease both;}
  .cp-backdrop.open .cp-body{animation:cpRise .55s .78s ease both;}
  .cp-backdrop.open .cp-items li{animation:cpRise .5s ease both;}
  .cp-backdrop.open .cp-items li:nth-child(1){animation-delay:.9s;}
  .cp-backdrop.open .cp-items li:nth-child(2){animation-delay:1s;}
  .cp-backdrop.open .cp-items li:nth-child(3){animation-delay:1.1s;}
  .cp-backdrop.open .cp-items li:nth-child(n+4){animation-delay:1.2s;}
  .cp-backdrop.open .cp-actions{animation:cpRise .5s 1.1s ease both;}
  @media (prefers-reduced-motion: reduce){
    .cp-backdrop.open *, .cp-backdrop.open .cp-box::before{animation:none !important;}
    .cp-leopard{opacity:.15;} .cp-leopard-tl{opacity:.08;}
  }
  .cp-kicker{font-size:11.5px; letter-spacing:.14em; text-transform:uppercase; font-weight:700; color:#C9A227;}
  .cp-title{font-family:'Fraunces',Georgia,serif; font-weight:700; font-size:25px; line-height:1.2; margin-top:8px;}
  .cp-body{margin-top:10px; font-size:14.5px; line-height:1.5; opacity:.8; white-space:pre-line;}
  .cp-items{list-style:none; margin:14px 0 0; padding:0; text-align:left; font-size:14px;}
  .cp-items li{display:flex; justify-content:space-between; gap:12px; padding:8px 0; border-top:1px dashed rgba(33,16,22,.15);}
  .cp-items s{opacity:.5; font-weight:400; margin-right:4px;}
  .cp-bundle{margin-top:14px; padding:12px 14px; border-radius:16px; text-align:center; background:linear-gradient(135deg,#7A1424,#B52E42); color:#FFF3DA; border:1px solid rgba(241,212,140,.8);}
  .cp-bundle small{display:block; font-size:10.5px; letter-spacing:.14em; text-transform:uppercase; opacity:.85;}
  .cp-bundle div{font-family:'Fraunces',Georgia,serif; font-size:28px; font-weight:700; line-height:1.15; margin-top:2px;}
  .cp-bundle s{font-size:16px; opacity:.6; font-weight:400; margin-right:4px;}
  .cp-bundle em{display:inline-block; margin-top:4px; font-size:12px; font-style:normal; font-weight:700; color:#F1D48C;}
  .cp-actions{margin-top:20px; display:flex; gap:10px; justify-content:center; flex-wrap:wrap;}
  .cp-btn{display:inline-block; padding:12px 22px; border-radius:999px; background:var(--ink,#211016); color:var(--cream,#FBF1E2); font-weight:700; font-size:14px; text-decoration:none; border:0; cursor:pointer; font-family:inherit;}
  .cp-btn.ghost{background:transparent; color:inherit; border:1px solid rgba(33,16,22,.25);}
  .cp-close{position:absolute; top:10px; right:10px; width:34px; height:34px; border-radius:50%; border:0; background:rgba(33,16,22,.55); color:#fff; font-size:20px; line-height:1; cursor:pointer; z-index:2;}
</style>
<div class="cp-backdrop" id="cpModal" hidden role="dialog" aria-modal="true" aria-labelledby="cpTitle">
  <div class="cp-box">
    <button type="button" class="cp-close" id="cpClose" aria-label="Kapat">×</button>
    <img class="cp-leopard" src="assets/logo-mark-hero.png" alt="" aria-hidden="true" width="800" height="841">
    <img class="cp-leopard-tl" src="assets/logo-mark-hero.png" alt="" aria-hidden="true" width="800" height="841">
    <?php if (!empty($campaign['photo'])): ?>
      <div class="cp-img" style="background-image:url('<?= htmlspecialchars('uploads/campaigns/' . $campaign['photo'], ENT_QUOTES) ?>')"></div>
    <?php endif; ?>
    <div class="cp-inner<?= !empty($campaign['photo']) ? ' cp-has-photo' : '' ?>">
      <div class="cp-medal"><img src="assets/logo-mark.png" alt="Begümce" width="260" height="273"></div>
      <div class="cp-kicker">Kampanya</div>
      <div class="cp-orn">✦</div>
      <div class="cp-title" id="cpTitle"><?= htmlspecialchars($campaign['title']) ?></div>
      <?php if ($campaign['body'] !== ''): ?><div class="cp-body"><?= htmlspecialchars($campaign['body']) ?></div><?php endif; ?>
      <?php if ($cpItems): ?>
      <ul class="cp-items">
        <?php foreach ($cpItems as $ci): ?>
          <li><span><?= htmlspecialchars($ci['name']) ?></span>
            <b><?php if ($ci['campaign_price'] === null): ?><em style="font-weight:500; opacity:.6;">pakete dahil</em><?php else: ?><?php if ($ci['price'] !== null && $ci['price'] !== ''): ?><s><?= cp_fmt($ci['price']) ?></s> <?php endif; ?><?= cp_fmt($ci['campaign_price']) ?><?php endif; ?></b></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <?php if ($campaign['bundle_price'] !== null && $campaign['bundle_price'] !== ''):
        $sumNormal = 0; $allPriced = $cpItems ? true : false;
        foreach ($cpItems as $ci) { if ($ci['price'] === null || $ci['price'] === '') { $allPriced = false; break; } $sumNormal += (float) $ci['price']; }
      ?>
      <div class="cp-bundle">
        <small>Paket fiyatı</small>
        <div><?php if ($allPriced && $sumNormal > (float) $campaign['bundle_price']): ?><s><?= cp_fmt($sumNormal) ?></s> <?php endif; ?><b><?= cp_fmt($campaign['bundle_price']) ?></b></div>
        <?php if ($allPriced && $sumNormal > (float) $campaign['bundle_price']): ?><em><?= cp_fmt($sumNormal - (float) $campaign['bundle_price']) ?> avantaj</em><?php endif; ?>
      </div>
      <?php endif; ?>
      <div class="cp-actions">
        <?php if (basename($_SERVER['SCRIPT_NAME']) !== 'menu.php'): ?>
          <a class="cp-btn" href="menu.php">Menüye göz at</a>
          <button type="button" class="cp-btn ghost" id="cpOk">Tamam</button>
        <?php else: ?>
          <button type="button" class="cp-btn" id="cpOk">Tamam</button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<script>
(function(){
  var key = <?= json_encode($cpKey) ?>;
  try { if (sessionStorage.getItem(key)) return; } catch (e) {}
  var m = document.getElementById('cpModal');
  if (!m) return;
  function close(){
    m.classList.remove('open');
    setTimeout(function(){ m.hidden = true; }, 250);
    try { sessionStorage.setItem(key, '1'); } catch (e) {}
  }
  setTimeout(function(){ m.hidden = false; requestAnimationFrame(function(){ m.classList.add('open'); }); }, 700);
  document.getElementById('cpClose').addEventListener('click', close);
  var ok = document.getElementById('cpOk');
  if (ok) ok.addEventListener('click', close);
  m.addEventListener('click', function(e){ if (e.target === m) close(); });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && !m.hidden) close(); });
})();
</script>
<?php endif; ?>
