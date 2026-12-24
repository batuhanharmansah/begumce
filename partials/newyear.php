<?php
/**
 * Yılbaşı konsepti — "Altın Gala": sitenin renk ve yapısına dokunmaz, sadece ince bir
 * altın dokunuş ekler. Klasik yılbaşı öğeleri de var: Noel şapkası, çam ağaçları, hediyeler, sarkan süsler, Noel Baba.
 *
 * Katmanlar: üstte ince altın ışık şeridi, yavaş süzülen altın tozu (az sayıda, hazır sprite),
 * logoda küçük parıldayan yıldız, başlık üstü ✦ süsü, dokununca altın pırıltı,
 * mürdüm/altın geri sayım şeridi, 31 Aralık–1 Ocak'ta altın havai fişek.
 * Test için: ?ny=fw ile havai fişek her gün görülebilir.
 */
// (Aktiflik kontrolü partials/concepts.php içindeki render_active_concept() tarafından yapılır.)
?>
<style>
  /* ================= Yılbaşı — Altın Gala ================= */
  .ny-layer{position:fixed; left:0; width:100%; pointer-events:none;}
  #nyDust{inset:0; height:100%; z-index:8900;}
  #nyFw{inset:0; height:100%; z-index:8850;}

  /* üstte ince altın ışık şeridi */
  #nyRail{
    top:0; height:3px; z-index:9000;
    background:linear-gradient(90deg, transparent 0, #B8901F 12%, #F1D48C 30%, #B8901F 48%, #F1D48C 66%, #B8901F 88%, transparent 100%);
    opacity:.9;
  }
  #nyRail::after{
    content:""; position:absolute; inset:0;
    background:linear-gradient(90deg, transparent 0, rgba(255,255,255,.85) 50%, transparent 100%);
    background-size:22% 100%; background-repeat:no-repeat; background-position:-30% 0;
    animation:nyGlint 6.5s ease-in-out infinite;
  }
  @keyframes nyGlint{0%{background-position:-30% 0;} 60%,100%{background-position:130% 0;}}

  /* logodaki leoparın başına Noel şapkası (sol üst) */
  body.newyear .logo{position:relative;}
  body.newyear .logo::after{
    content:""; position:absolute; left:-9px; top:-9px; width:34px; height:31px; transform:scaleX(-1) rotate(16deg);
    background:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 60 54'><defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'><stop offset='0' stop-color='%23E8374E'/><stop offset='1' stop-color='%23A8142A'/></linearGradient></defs><path d='M6 40 C10 14 28 4 46 6 C40 16 42 28 56 40 Z' fill='url(%23g)'/><path d='M12 34 C16 20 28 12 42 10' fill='none' stroke='%23ffffff' stroke-opacity='.3' stroke-width='2.5' stroke-linecap='round'/><rect x='2' y='37' width='58' height='14' rx='7' fill='%23FFFDF6'/><circle cx='49' cy='8' r='7.5' fill='%23FFFDF6'/><circle cx='47' cy='6' r='2' fill='%23ffffff'/></svg>") center/contain no-repeat;
    pointer-events:none; z-index:2;
  }
  body.newyear .kicker::before{content:"✦ "; color:#C9A227; font-size:11px;}
  body.newyear ::selection{background:#F1D48C;}

  /* dokunma pırıltısı */
  .ny-spark{position:fixed; z-index:9100; pointer-events:none; color:#E9C35A; font-size:14px; text-shadow:0 0 8px rgba(233,195,90,.9); animation:nySpark .8s ease-out forwards;}
  @keyframes nySpark{from{opacity:1; transform:translate(-50%,-50%) scale(1);} to{opacity:0; transform:translate(calc(-50% + var(--dx)), calc(-50% + var(--dy))) scale(.3) rotate(120deg);}}

  /* geri sayım / selam şeridi (mürdüm + altın) */
  .ny-greet{
    position:fixed; left:50%; bottom:96px; transform:translateX(-50%); z-index:8800; cursor:pointer;
    display:flex; align-items:center; gap:10px; padding:9px 18px 9px 12px; border-radius:999px; white-space:nowrap;
    background:linear-gradient(135deg,#3A0F2E,#5E1A43); color:#FBEFD0; border:1px solid rgba(241,212,140,.8);
    box-shadow:0 10px 26px rgba(58,15,46,.38), inset 0 0 0 1px rgba(255,255,255,.08);
    opacity:0; animation:nyIn .8s 1.2s ease both; font:inherit;
  }
  @keyframes nyIn{from{opacity:0; transform:translate(-50%,14px);} to{opacity:1; transform:translate(-50%,0);}}
  .ny-greet em{font-style:normal; font-variant-numeric:tabular-nums; color:#F1D48C; font-weight:800;}


  /* klasik süsler: footer üstünde çam ağaçları, hediyeler, Noel Baba; sarkan toplar */
  .ny-deco{position:absolute; bottom:100%; pointer-events:none; z-index:5; line-height:0;}
  .ny-peek{position:absolute; bottom:100%; left:50%; margin-left:-34px; width:68px; height:40px; overflow:hidden; pointer-events:none; z-index:5; line-height:0;}
  #nyOrn{top:0; height:90px; z-index:8998;}
  #nyOrn svg{position:absolute; top:12px; overflow:visible; transform-origin:50% 0; animation:nySwing 4.6s ease-in-out infinite;}
  @keyframes nySwing{0%,100%{transform:rotate(-5deg);} 50%{transform:rotate(5deg);}}

  /* kendini çizen ışık kordonu (ince tel + parlayan ampuller) */
  #nyLights{top:2px; height:30px; z-index:8999;}
  #nyLights svg{display:block; width:100%; height:30px; overflow:visible;}
  #nyLights .wire{fill:none; stroke:#B8901F; stroke-width:1.3; stroke-linecap:round;}
  #nyLights .bulb{opacity:0; animation:nyBulbIn .5s ease forwards, nyBulb 2.6s ease-in-out infinite;}
  @keyframes nyBulbIn{to{opacity:1;}}
  @keyframes nyBulb{0%,100%{transform:scale(1);} 50%{transform:scale(.8);}}
  #nyLights .bulb{transform-box:fill-box; transform-origin:50% 0;}

  /* kar küresi: hero leoparı cam bir kürenin içinde, içinde altın kar savruluyor */
  .ny-globe{position:absolute; width:120%; height:120%; border-radius:50%; overflow:hidden; pointer-events:none; z-index:3;
    background:radial-gradient(ellipse 60% 40% at 32% 18%, rgba(255,255,255,.55), rgba(255,255,255,0) 70%),
               radial-gradient(circle at 50% 50%, transparent 62%, rgba(201,162,39,.18) 100%);
    box-shadow:inset 0 0 0 2px rgba(241,212,140,.55), inset 0 -18px 30px rgba(122,36,87,.10);}
  .ny-globe i{position:absolute; inset:-100% 0 0 0; background-repeat:repeat; animation:nyFall linear infinite;}
  .ny-globe i:nth-child(1){background-image:radial-gradient(circle, #E9C35A 0 2px, transparent 2.5px), radial-gradient(circle, #F1D48C 0 1.5px, transparent 2px); background-size:70px 90px, 53px 71px; background-position:0 0, 20px 30px; animation-duration:9s;}
  .ny-globe i:nth-child(2){background-image:radial-gradient(circle, #C45A7A 0 1.6px, transparent 2px), radial-gradient(circle, #D4A62A 0 2.4px, transparent 3px); background-size:97px 113px, 61px 83px; background-position:10px 10px, 35px 5px; animation-duration:14s;}
  @keyframes nyFall{to{transform:translate3d(18px,50%,0);}}
  .ny-year{position:absolute; right:-4%; bottom:4%; z-index:4; padding:6px 14px; border-radius:999px; font-weight:800; letter-spacing:.12em; font-size:13px;
    color:#3A0F2E; background:linear-gradient(135deg,#F6DE8F,#C9A227 55%,#F1D48C); box-shadow:0 6px 16px rgba(58,15,46,.28); animation:nyIn .8s .6s ease both;}

  /* Yılbaşı Gecesi butonuna altın parıltı süpürmesi */
  body.newyear [class*="nyn-btn"], body.newyear button[class*="nyn-open"]{position:relative; overflow:hidden;}
  .ny-greet b{display:grid; place-items:center; width:26px; height:26px; border-radius:50%; background:linear-gradient(135deg,#F6DE8F,#C9A227); color:#3A0F2E; font-size:13px;}
  .ny-greet span{font-size:13px; font-weight:700; letter-spacing:.02em;}
  .ny-greet small{display:block; font-size:10.5px; font-weight:500; opacity:.8; letter-spacing:.06em; text-transform:uppercase;}
  @keyframes nyGreet{0%{opacity:0; transform:translate(-50%,12px) scale(.96);} 8%,84%{opacity:1; transform:translate(-50%,0) scale(1);} 100%{opacity:0; transform:translate(-50%,-8px);}}
  @media (prefers-reduced-motion: reduce){
    #nyRail::after,body.newyear .logo::after,#nyLights .bulb,.ny-globe i,#nyOrn svg{animation:none;} #nyLights .bulb{opacity:1;} .ny-greet{animation:none; opacity:1; transform:translateX(-50%);}
  }
</style>
<div class="ny-layer" id="nyRail" aria-hidden="true"></div>
<canvas class="ny-layer" id="nyFw" aria-hidden="true"></canvas>
<canvas class="ny-layer" id="nyDust" aria-hidden="true"></canvas>
<div class="ny-layer" id="nyLights" aria-hidden="true"></div>
<div class="ny-layer" id="nyOrn" aria-hidden="true"></div>
<div class="ny-greet" id="nyGreet" role="button" tabindex="0"><b>✦</b><div><span id="nyGreetTxt"></span><small id="nyGreetSub">Begümce'den sevgiyle</small></div></div>
<script>
(function(){
  document.body.classList.add('newyear');
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  function rnd(a,b){ return a + Math.random()*(b-a); }

  // ---------- Geri sayım / selam ----------
  (function(){
    var el = document.getElementById('nyGreetTxt'), chip = document.getElementById('nyGreet');
    function p2(n){ return (n < 10 ? '0' : '') + n; }
    function upd(){
      var now = new Date(), y = now.getFullYear();
      if (now.getMonth() === 0 && now.getDate() <= 7) { el.textContent = 'Mutlu yıllar ' + y + '!'; return false; }
      var d = new Date(y + 1, 0, 1) - now; if (d < 0) d = 0;
      var days = Math.floor(d/864e5), h = Math.floor(d/36e5)%24, m = Math.floor(d/6e4)%60, s = Math.floor(d/1e3)%60;
      el.innerHTML = (y+1) + '\'ye <em>' + days + 'g ' + p2(h) + ':' + p2(m) + ':' + p2(s) + '</em>';
      return true;
    }
    if (upd()) setInterval(upd, 1000);
    // tıklayınca Yılbaşı Gecesi: menüdeyse modalı aç, değilse menüye git
    function go(){
      var b = [].slice.call(document.querySelectorAll('button')).filter(function(x){ return /Yılbaşı Gecesi/.test(x.textContent) && !x.closest('.ny-greet'); })[0];
      if (b) b.click(); else location.href = 'menu.php';
    }
    document.getElementById('nyGreetSub').textContent = 'Yılbaşı Gecesi · Rezervasyon';
    chip.addEventListener('click', go);
    chip.addEventListener('keydown', function(e){ if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); go(); } });
  })();

  // ---------- Kendini çizen ışık kordonu ----------
  (function(){
    var box = document.getElementById('nyLights'), w = window.innerWidth, ns = 'http://www.w3.org/2000/svg';
    var segs = Math.max(4, Math.round(w / 130)), seg = w / segs, sag = 6, d = 'M0,4';
    for (var i = 0; i < segs; i++) d += ' Q' + ((i+.5)*seg).toFixed(1) + ',' + (4+sag*1.9) + ' ' + ((i+1)*seg).toFixed(1) + ',4';
    var svg = document.createElementNS(ns, 'svg'); svg.setAttribute('viewBox', '0 0 ' + w + ' 30'); svg.setAttribute('preserveAspectRatio', 'none');
    var path = document.createElementNS(ns, 'path'); path.setAttribute('d', d); path.setAttribute('class', 'wire'); svg.appendChild(path); box.appendChild(svg);
    var L = path.getTotalLength(), cols = ['#FFD98A','#FF5A6E','#7BE0A4','#E9C35A','#FF8FA3'], n = Math.round(w / 38), dur = reduce ? 0 : 2.4;
    if (!reduce) { path.style.strokeDasharray = L; path.style.strokeDashoffset = L; path.style.transition = 'stroke-dashoffset ' + dur + 's ease-out'; requestAnimationFrame(function(){ requestAnimationFrame(function(){ path.style.strokeDashoffset = 0; }); }); }
    for (var k = 1; k < n; k++) {
      var t = k / n, pt = path.getPointAtLength(L * t), c = cols[k % cols.length];
      var g = document.createElementNS(ns, 'g'); g.setAttribute('class', 'bulb');
      g.style.animationDelay = (t * dur + .1).toFixed(2) + 's, ' + (-(k % 6) * .45).toFixed(2) + 's';
      g.innerHTML = '<circle cx="' + pt.x.toFixed(1) + '" cy="' + (pt.y+5).toFixed(1) + '" r="7" fill="' + c + '" opacity=".28"/>' +
        '<rect x="' + (pt.x-1.6).toFixed(1) + '" y="' + pt.y.toFixed(1) + '" width="3.2" height="3.4" rx="1" fill="#B8901F"/>' +
        '<ellipse cx="' + pt.x.toFixed(1) + '" cy="' + (pt.y+5).toFixed(1) + '" rx="2.4" ry="3.4" fill="' + c + '"/>';
      svg.appendChild(g);
    }
  })();

  // ---------- Sarkan toplar ----------
  (function(){
    var box = document.getElementById('nyOrn'), w = window.innerWidth, narrow = w < 700;
    var list = narrow ? [[.42,16,15,'#D7263D'],[.52,26,17,'#E9C35A'],[.62,14,14,'#2F7A52']] : [[.50,20,17,'#D7263D'],[.58,30,19,'#E9C35A'],[.66,16,15,'#2F7A52'],[.74,26,18,'#D7263D'],[.82,14,14,'#E9C35A']];
    var h = '';
    list.forEach(function(o, i){
      var r = o[2]/2, c = o[3], len = o[1], H = len + o[2] + 8, id = 'og' + i;
      h += '<svg width="' + (o[2]+4) + '" height="' + H + '" viewBox="0 0 ' + (o[2]+4) + ' ' + H + '" style="left:' + (o[0]*w).toFixed(0) + 'px;animation-delay:-' + (i*.8).toFixed(1) + 's">' +
        '<defs><radialGradient id="' + id + '" cx=".35" cy=".3" r=".8"><stop offset="0" stop-color="#fff" stop-opacity=".9"/><stop offset=".25" stop-color="' + c + '"/><stop offset="1" stop-color="' + c + '"/></radialGradient></defs>' +
        '<line x1="' + (r+2) + '" y1="0" x2="' + (r+2) + '" y2="' + len + '" stroke="#B8901F" stroke-width="1"/>' +
        '<rect x="' + (r-1) + '" y="' + len + '" width="6" height="5" rx="1" fill="#C9A227"/>' +
        '<circle cx="' + (r+2) + '" cy="' + (len+5+r) + '" r="' + r + '" fill="url(#' + id + ')"/>' +
        '<path d="M' + (r*.5+2) + ',' + (len+5+r) + ' Q' + (r+2) + ',' + (len+5+r+r*.5) + ' ' + (r*1.5+2) + ',' + (len+5+r) + '" fill="none" stroke="#fff" stroke-opacity=".4" stroke-width="1.4"/></svg>';
    });
    box.innerHTML = h;
  })();

  // ---------- Footer üstünde: çam ağaçları, hediyeler, Noel Baba ----------
  (function(){
    var ft = document.querySelector('footer'); if (!ft) return;
    if (getComputedStyle(ft).position === 'static') ft.style.position = 'relative';
    var tree = function(){ return '<svg width="58" height="80" viewBox="0 0 60 82"><defs><linearGradient id="tg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2F8A5B"/><stop offset="1" stop-color="#1B5A3B"/></linearGradient></defs>' +
      '<rect x="25" y="70" width="10" height="12" rx="1.5" fill="#6B3F1F"/>' +
      '<path d="M30 14 L48 40 H38 L54 62 H6 L22 40 H12 Z" fill="url(#tg)"/><path d="M30 8 L52 66 H8 Z" fill="none"/>' +
      '<path d="M16 36 Q30 44 44 34 M11 54 Q30 64 49 52" fill="none" stroke="#F1D48C" stroke-width="1.6" stroke-linecap="round" stroke-dasharray="1 4.5"/>' +
      '<circle cx="22" cy="46" r="3" fill="#D7263D"/><circle cx="38" cy="43" r="3" fill="#E9C35A"/><circle cx="30" cy="58" r="3.2" fill="#D7263D"/><circle cx="18" cy="60" r="2.6" fill="#E9C35A"/><circle cx="43" cy="59" r="2.6" fill="#F4A6B8"/><circle cx="30" cy="32" r="2.6" fill="#E9C35A"/>' +
      '<path d="M30 0 L32.4 6.4 L39 6.8 L33.8 10.8 L35.6 17 L30 13.4 L24.4 17 L26.2 10.8 L21 6.8 L27.6 6.4 Z" fill="#F6DE8F" stroke="#C9A227" stroke-width=".8"/></svg>'; };
    var gifts = '<svg width="46" height="34" viewBox="0 0 46 34"><rect x="2" y="14" width="24" height="20" rx="2" fill="#D7263D"/><rect x="12" y="14" width="4" height="20" fill="#F1D48C"/><rect x="0" y="9" width="28" height="7" rx="2" fill="#E8374E"/><rect x="12" y="9" width="4" height="7" fill="#F1D48C"/><path d="M14 9 C8 0 2 4 8 9 M14 9 C20 0 26 4 20 9" fill="none" stroke="#F1D48C" stroke-width="2"/>' +
      '<rect x="28" y="20" width="16" height="14" rx="2" fill="#2F7A52"/><rect x="34" y="20" width="4" height="14" fill="#F4A6B8"/><rect x="27" y="17" width="18" height="5" rx="1.5" fill="#3E9468"/><rect x="34" y="17" width="4" height="5" fill="#F4A6B8"/></svg>';
    var santa = '<svg width="68" height="60" viewBox="0 0 68 60"><path d="M12 24 C14 2 40 -4 56 8 C50 10 50 18 56 24 Z" fill="#D7263D"/><circle cx="57" cy="8" r="6" fill="#fff"/><rect x="8" y="22" width="52" height="10" rx="5" fill="#FFFDF6"/>' +
      '<circle cx="34" cy="38" r="15" fill="#F6C9A8"/><circle cx="29" cy="36" r="1.8" fill="#3A0F2E"/><circle cx="39" cy="36" r="1.8" fill="#3A0F2E"/><circle cx="26" cy="41" r="3" fill="#F29C9C" opacity=".6"/><circle cx="42" cy="41" r="3" fill="#F29C9C" opacity=".6"/>' +
      '<circle cx="34" cy="40" r="2.6" fill="#E88B8B"/><path d="M18 40 C18 58 50 58 50 40 C46 46 40 47 34 47 C28 47 22 46 18 40 Z" fill="#FFFDF6"/></svg>';
    var d = function(css, html){ var e = document.createElement('div'); e.className = 'ny-deco'; e.style.cssText = css; e.innerHTML = html; e.setAttribute('aria-hidden','true'); ft.appendChild(e); };
    d('left:5%', tree()); d('left:calc(5% + 52px)', gifts);
    d('right:5%', tree().replace(/id="tg"/g,'id="tg2"').replace('url(#tg)','url(#tg2)')); d('right:calc(5% + 52px)', gifts);
    var p = document.createElement('div'); p.className = 'ny-peek'; p.innerHTML = santa; p.setAttribute('aria-hidden','true'); ft.appendChild(p);
  })();

  // ---------- Kar küresi (ana sayfa hero) ----------
  (function(){
    var f = document.querySelector('.leopard-frame'); if (!f) return;
    var g = document.createElement('div'); g.className = 'ny-globe'; g.setAttribute('aria-hidden','true'); g.innerHTML = '<i></i><i></i>'; f.appendChild(g);
    var y = document.createElement('div'); y.className = 'ny-year'; y.textContent = (new Date().getFullYear() + (new Date().getMonth() === 0 ? 0 : 1)); f.appendChild(y);
  })();

  // ---------- Dokunma pırıltısı ----------
  var px = -999, py = -999;
  if (!reduce) {
    document.addEventListener('pointermove', function(e){ px = e.clientX; py = e.clientY; }, {passive:true});
    document.addEventListener('pointerdown', function(e){
      for (var i = 0; i < 16; i++) {
        var a = -Math.PI/2 + (Math.random()-.5)*2.4, sp = 3 + Math.random()*5;
        parts.push(make(false, { x: e.clientX, y: e.clientY, vx: Math.cos(a)*sp, vy: Math.sin(a)*sp }));
      }
    }, {passive:true});
  }

  if (reduce) return;

  // ---------- Konfeti (altın / mürdüm / pembe-altın) — hazır renk, gölge yok ----------
  var cv = document.getElementById('nyDust'), ctx = cv.getContext('2d');
  var W, H, parts = [], raf = null, t0 = 0;
  var cols = ['#D4A62A','#F1D48C','#B8901F','#7A2457','#C45A7A','#E9C35A'];
  function make(rand, burst){
    var z = 0.5 + Math.random()*0.5, shape = Math.random();
    var o = { x: Math.random()*W, y: rand ? Math.random()*H : -14, z: z, c: cols[(Math.random()*cols.length)|0],
      w: 5 + Math.random()*5, h: 3 + Math.random()*4, round: shape < .22, tw: shape > .88,
      vy: 0.5 + z*0.9, vx: 0, ph: Math.random()*6.28, rot: Math.random()*6.28, vr: (Math.random()-.5)*0.08, flip: Math.random()*6.28 };
    if (!burst && Math.random() < .4) { o.snow = true; o.r = 2 + Math.random()*2.6; o.vy = 0.4 + z*0.8; }
    if (burst) { o.x = burst.x; o.y = burst.y; o.vx = burst.vx; o.vy = burst.vy; o.burst = 1; }
    return o;
  }
  function size(){
    W = window.innerWidth; H = window.innerHeight; cv.width = W; cv.height = H;
    var n = W < 700 ? 22 : 44, base = parts.filter(function(p){ return !p.burst; });
    while (base.length < n) base.push(make(true));
    base.length = n; parts = base.concat(parts.filter(function(p){ return p.burst; }));
  }
  function pop(){   // girişte iki köşeden konfeti patlaması
    for (var i = 0; i < (W < 700 ? 26 : 44); i++) {
      var left = i % 2, a = (left ? -1 : 1) * (0.5 + Math.random()*0.9);
      parts.push(make(false, { x: left ? -6 : W + 6, y: H*0.55 + Math.random()*H*0.15, vx: (left ? 1 : -1) * (4 + Math.random()*7), vy: -(7 + Math.random()*8) }));
    }
  }
  function tick(ts){
    if (!t0) t0 = ts; var t = (ts - t0)/1000, wind = Math.sin(t*0.4)*0.25;
    ctx.clearRect(0,0,W,H);
    for (var i = parts.length-1; i >= 0; i--) {
      var f = parts[i];
      f.ph += 0.02; f.rot += f.vr; f.flip += 0.07;
      if (f.burst) { f.vy += 0.18; f.vx *= .985; if (f.vy > 1.2) f.vy = 1.2; f.vx *= .98; }
      var dx = f.x - px, dy = f.y - py, dd = dx*dx + dy*dy;
      if (dd < 8100 && dd > 1) { var k = (1 - Math.sqrt(dd)/90) * 3.2; f.x += dx/Math.sqrt(dd)*k; f.y += dy/Math.sqrt(dd)*k*.6; }
      f.y += f.vy; f.x += f.vx + wind*f.z + Math.sin(f.ph)*.5*f.z;
      if (f.y > H + 14 || f.x < -40 || f.x > W + 40) { if (f.burst) { parts.splice(i,1); continue; } parts[i] = make(false); continue; }
      ctx.globalAlpha = 0.92; ctx.fillStyle = f.c;
      ctx.save(); ctx.translate(f.x, f.y); ctx.rotate(f.rot); ctx.scale(1, f.snow ? 1 : Math.cos(f.flip));
      if (f.snow) { ctx.beginPath(); ctx.arc(0, 0, f.r, 0, 6.283); ctx.fillStyle = '#fff'; ctx.fill(); ctx.strokeStyle = 'rgba(140,165,205,.8)'; ctx.lineWidth = 1; ctx.stroke(); }
      else if (f.round) { ctx.beginPath(); ctx.arc(0, 0, f.h*0.75, 0, 6.283); ctx.fill(); } else ctx.fillRect(-f.w/2, -f.h/2, f.w, f.h);
      ctx.restore();
    }
    ctx.globalAlpha = 1;
    raf = requestAnimationFrame(tick);
  }
  size(); window.addEventListener('resize', size);
  document.addEventListener('visibilitychange', function(){
    if (document.hidden) { cancelAnimationFrame(raf); raf = null; } else if (!raf) { raf = requestAnimationFrame(tick); }
  });
  raf = requestAnimationFrame(tick);
  setTimeout(pop, 500);

  // ---------- Altın havai fişek (31 Aralık – 1 Ocak, ya da ?ny=fw) ----------
  var nd = new Date(), fwDay = (nd.getMonth() === 11 && nd.getDate() === 31) || (nd.getMonth() === 0 && nd.getDate() === 1);
  if (fwDay || /[?&]ny=fw/.test(location.search)) {
    var fc = document.getElementById('nyFw'), fx = fc.getContext('2d'), parts = [], fraf = null, last = 0;
    function fsize(){ fc.width = window.innerWidth; fc.height = window.innerHeight; }
    fsize(); window.addEventListener('resize', fsize);
    var fcols = ['#D4A62A','#F1D48C','#C45A7A','#7A2457','#E9C35A'];
    function burst(){
      var cx = rnd(.15,.85)*window.innerWidth, cy = rnd(.12,.42)*window.innerHeight, col = fcols[(Math.random()*fcols.length)|0], n = 40;
      for (var i = 0; i < n; i++) { var a = i/n*6.283 + rnd(-.05,.05), sp = rnd(1.3,3.2); parts.push({x:cx,y:cy,vx:Math.cos(a)*sp,vy:Math.sin(a)*sp,life:1,c:col}); }
    }
    function ftick(ts){
      if (ts - last > 2200) { burst(); last = ts; }
      fx.clearRect(0,0,window.innerWidth,window.innerHeight);
      for (var i = parts.length-1; i >= 0; i--) {
        var p = parts[i]; p.x += p.vx; p.y += p.vy; p.vy += 0.035; p.vx *= .985; p.life -= 0.013;
        if (p.life <= 0) { parts.splice(i,1); continue; }
        fx.fillStyle = p.c;
        fx.globalAlpha = Math.max(p.life,0) * .25; fx.beginPath(); fx.arc(p.x,p.y,3.6,0,6.283); fx.fill();
        fx.globalAlpha = Math.max(p.life,0); fx.beginPath(); fx.arc(p.x,p.y,1.6,0,6.283); fx.fill();
      }
      fx.globalAlpha = 1;
      fraf = requestAnimationFrame(ftick);
    }
    document.addEventListener('visibilitychange', function(){ if (document.hidden) { cancelAnimationFrame(fraf); fraf = null; } else if (!fraf) fraf = requestAnimationFrame(ftick); });
    fraf = requestAnimationFrame(ftick);
  }
})();
</script>
