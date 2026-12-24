<style>
  :root{
    --cream:#FBF1E2;
    --paper:#FFF9F0;
    --ink:#211016;
    --plum:#3A0F2E;
    --coral:#FF4D75;
    --lime:#D8F23C;
    --tangerine:#FF7A3D;
    --grape:#7B2D8E;
    --gold-light:#F1D48C;
    --gold:#C9A227;
    --gold-deep:#8A6511;
    --line: rgba(33,16,22,.12);
    --shadow: 0 20px 50px -20px rgba(58,15,46,.35);
    --radius: 26px;
    --nav-h: 74px;
  }
  *{box-sizing:border-box;}
  html{scroll-behavior:smooth;}
  body{
    margin:0;
    background:var(--cream);
    color:var(--ink);
    font-family:'Space Grotesk', sans-serif;
    -webkit-font-smoothing:antialiased;
    overflow-x:hidden;
  }
  body.locked{overflow:hidden; height:100vh;}
  h1,h2,h3{font-family:'Fraunces', serif; margin:0; line-height:1.02;}
  p{margin:0;}
  a{color:inherit; text-decoration:none;}
  img,video{display:block; max-width:100%;}
  button{font-family:inherit; cursor:pointer;}
  ::selection{background:var(--gold-light); color:var(--ink);}

  /* ---------- altın süsleme (ornament divider) ---------- */
  .ornament{display:flex; justify-content:center; margin-top:40px;}
  .ornament svg{width:min(100%, 200px); height:20px; display:block;}

  /* ---------- noise + blobs (shared texture) ---------- */
  .noise{
    position:fixed; inset:0; z-index:2; pointer-events:none;
    opacity:.05; mix-blend-mode:overlay;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
  }
  .blob{
    position:absolute; border-radius:50%; filter:blur(60px); z-index:0;
    opacity:.55; will-change:transform;
  }

  /* ================= INTRO VIDEO SPLASH (metinsiz, sade) ================= */
  #intro{
    position:fixed; inset:0; z-index:9999; background:#000;
    display:flex; align-items:flex-end; justify-content:center;
    transition:opacity .7s ease, visibility .7s ease;
  }
  #intro.hide{opacity:0; visibility:hidden; pointer-events:none;}
  #intro video{
    position:absolute; inset:0; width:100%; height:100%;
    /* "cover" dar mobil ekranlarda videonun soldan girip ortada oturan
       leoparını kırpıp yarısını ekran dışına atıyordu. "contain" + video
       zaten siyah zeminli olduğu için (#intro'nun arka planıyla aynı)
       kenarlarda görünmez, kırpılmadan tam kare görünüyor. */
    object-fit:contain; object-position:center;
  }
  #intro .progress{
    position:absolute; top:0; left:0; height:3px; width:0%;
    background:linear-gradient(90deg, var(--gold-deep), var(--gold), var(--gold-light));
    z-index:2; transition:width .1s linear;
  }
  #intro .skip{
    position:absolute; top:calc(16px + env(safe-area-inset-top)); right:16px; z-index:3;
    width:40px; height:40px; border-radius:50%;
    background:rgba(255,255,255,.14); backdrop-filter:blur(8px);
    border:1px solid rgba(255,255,255,.35); color:#fff;
    display:flex; align-items:center; justify-content:center;
    font-size:16px; line-height:1; padding:0;
  }

  /* ================= HEADER ================= */
  header{
    position:fixed; top:0; left:0; right:0; z-index:500;
    display:flex; align-items:center; justify-content:space-between;
    padding:calc(14px + env(safe-area-inset-top)) 20px 14px;
    transition:background .3s ease, box-shadow .3s ease;
  }
  header.solid{background:rgba(251,241,226,.85); backdrop-filter:blur(10px); box-shadow:0 1px 0 var(--line);}
  .header-left{display:flex; align-items:center;}
  header .logo{
    font-family:'Fraunces',serif; font-weight:900; font-size:21px; letter-spacing:-.01em;
    display:flex; align-items:center; gap:6px;
  }
  header .logo img{height:26px; width:auto; display:block;}
  /* Masaüstünde tabbar (mobil alt menü) kayboluyor — bu yüzden header'a
     bölümler arası gezinme için ayrı bir menü ekliyoruz. Mobilde gizli. */
  .desktop-nav{display:none;}
  header .menu-btn{
    display:flex; align-items:center; gap:6px;
    background:var(--ink); color:var(--cream); border:none;
    padding:9px 14px; border-radius:99px; font-size:12px; font-weight:600;
  }

  /* ================= HERO ================= */
  .hero{
    position:relative; min-height:100svh; display:flex; flex-direction:column;
    justify-content:center; padding:120px 22px 60px; overflow:hidden;
    isolation:isolate;
  }
  .hero .blob.b1{width:340px; height:340px; background:var(--coral); top:-80px; right:-120px;}
  .hero .blob.b2{width:280px; height:280px; background:var(--gold-light); bottom:0; left:-100px;}
  .hero .eyebrow{
    display:inline-flex; align-items:center; gap:8px; align-self:flex-start;
    background:var(--paper); border:1px solid var(--line); padding:7px 14px;
    border-radius:99px; font-size:11.5px; font-weight:600; letter-spacing:.08em;
    text-transform:uppercase; margin-bottom:22px; position:relative; z-index:1;
  }
  .hero .eyebrow .dot{width:7px; height:7px; border-radius:50%; background:var(--coral);}
  .hero h1{
    font-size:clamp(42px, 12vw, 84px); font-weight:900; letter-spacing:-.03em;
    position:relative; z-index:1;
  }
  .hero h1 em{
    font-style:italic; font-weight:500; color:var(--plum);
    background:linear-gradient(180deg, transparent 62%, var(--gold-light) 62%);
    padding:0 2px;
  }
  .hero .sub{
    margin-top:20px; max-width:46ch; font-size:clamp(15px,4vw,18px);
    color:rgba(33,16,22,.72); position:relative; z-index:1; line-height:1.55;
  }
  .hero .cta-row{display:flex; gap:12px; margin-top:32px; flex-wrap:wrap; position:relative; z-index:1;}
  .btn{
    display:inline-flex; align-items:center; gap:8px;
    padding:15px 24px; border-radius:99px; font-weight:600; font-size:14.5px;
    border:2px solid var(--ink); transition:transform .25s ease, box-shadow .25s ease;
  }
  .btn:active{transform:scale(.96);}
  .btn.primary{background:var(--ink); color:var(--cream);}
  .btn.primary:hover{box-shadow:var(--shadow); transform:translateY(-2px);}
  .btn.ghost{background:transparent; color:var(--ink);}
  .hero .scroll-cue{
    position:absolute; bottom:24px; left:50%; transform:translateX(-50%);
    font-size:10px; letter-spacing:.16em; text-transform:uppercase; color:rgba(33,16,22,.45);
    display:flex; flex-direction:column; align-items:center; gap:8px;
  }
  .hero .scroll-cue .line{width:1px; height:28px; background:linear-gradient(var(--ink), transparent); animation:cue 1.8s ease-in-out infinite;}
  @keyframes cue{0%{transform:scaleY(0); transform-origin:top;}50%{transform:scaleY(1); transform-origin:top;}100%{transform:scaleY(0); transform-origin:bottom;}}

  .hero-inner{
    position:relative; z-index:1; width:100%;
    display:flex; flex-direction:column; align-items:flex-start; gap:8px;
  }
  .hero-text{width:100%;}
  .hero-visual{
    position:relative; width:100%; margin-top:36px;
    display:flex; justify-content:center; align-items:center;
  }
  .hero-visual-glow{
    position:absolute; inset:-18% -6%; z-index:0; border-radius:50%;
    background:radial-gradient(circle, var(--gold-light) 0%, var(--coral) 45%, transparent 72%);
    filter:blur(46px); opacity:.4;
  }
  /* leoparı saran, yavaşça dönen ince altın madalyon halkaları */
  .leopard-frame{position:relative; z-index:1; display:flex; align-items:center; justify-content:center;}
  .leopard-frame::before{
    content:""; position:absolute; width:120%; height:120%; border-radius:50%;
    border:1.5px solid rgba(201,162,39,.55); animation:spin 24s linear infinite;
  }
  .leopard-frame::after{
    content:""; position:absolute; width:136%; height:136%; border-radius:50%;
    border:1px dashed rgba(201,162,39,.35); animation:spin 34s linear infinite reverse;
  }
  @keyframes spin{to{transform:rotate(360deg);}}
  .hero-visual img{
    position:relative; z-index:1; width:min(58vw, 240px); height:auto;
    filter:drop-shadow(0 24px 34px rgba(58,15,46,.35));
    animation:floaty 4.6s ease-in-out infinite;
    opacity:0; transition:opacity 1s ease .1s;
  }
  .hero-visual img.enter{opacity:1;}
  @keyframes floaty{0%,100%{transform:translateY(0) rotate(-1deg);}50%{transform:translateY(-14px) rotate(1deg);}}

  /* ================= PAGE INTRO (menü vb. iç sayfalar için mini hero) ================= */
  /* Mobil öncelikli: kafe müşterisi telefonda açacak. Blob'lar (filter:blur)
     iOS Safari'de metnin üstüne boyanabildiği için içerik ayrı katmanda. */
  .page-intro{
    position:relative; padding:140px 22px 40px; overflow:hidden; isolation:isolate;
  }
  .page-intro .blob{
    z-index:0; pointer-events:none;
  }
  .page-intro .blob.b1{width:180px; height:180px; background:var(--coral); top:-40px; right:-70px; opacity:.35;}
  .page-intro .blob.b2{width:140px; height:140px; background:var(--gold-light); bottom:-40px; left:-50px; opacity:.35;}
  .page-intro-content{
    position:relative; z-index:2;
  }
  /* Menü sayfası: ana sayfadaki leopar, transparan filigran */
  .menu-leopard{
    position:absolute; z-index:1; pointer-events:none; user-select:none;
    right:-8%; top:72px;
    width:min(58vw, 240px); height:auto;
    opacity:.16;
    transform:rotate(8deg);
  }
  /* Eski yapı (wrapper yoksa) için yedek — leopar hariç */
  .page-intro > *:not(.blob):not(.menu-leopard){position:relative; z-index:2;}

  /* ================= SECTION SHELL ================= */
  section{position:relative; padding:88px 22px; z-index:1;}
  .kicker{
    font-size:11.5px; font-weight:700; letter-spacing:.14em; text-transform:uppercase;
    color:var(--gold-deep); margin-bottom:12px; display:block;
  }
  .kicker::before{content:"✦ "; color:var(--gold); font-size:10px;}
  .concept .kicker{color:var(--gold-light);}
  .section-title{font-size:clamp(30px,8vw,52px); font-weight:900; letter-spacing:-.02em; max-width:14ch;}
  .section-title em{font-style:italic; font-weight:500; color:var(--gold-deep);}
  .section-lede{margin-top:16px; max-width:52ch; color:rgba(33,16,22,.68); font-size:15.5px; line-height:1.6;}

  .reveal{opacity:0; transform:translateY(28px); transition:opacity .7s ease, transform .7s ease;}
  .reveal.in{opacity:1; transform:translateY(0);}
  /* page-intro metni her zaman görünür (reveal animasyonu burada kapalı).
     Genel .reveal kuralından SONRA gelmeli ki mobilde de baskın olsun. */
  .page-intro .reveal,
  .page-intro .reveal.in,
  .page-intro-content .reveal,
  .page-intro-content .reveal.in{
    opacity:1;
    transform:none;
  }

  /* ================= CONCEPT ================= */
  .concept{background:var(--plum); color:var(--cream);}
  .concept .section-title em{color:var(--gold-light); font-style:normal; font-weight:900;}
  .concept .section-lede{color:rgba(251,241,226,.78); font-style:italic; max-width:36ch;}
  .concept-tagline{
    margin:0 0 18px; font-size:12.5px; font-weight:700; letter-spacing:.16em;
    text-transform:uppercase; color:var(--gold-light);
  }
  .concept-culture{margin-top:36px; max-width:40ch;}
  .concept-culture h3{
    margin:0 0 16px; font-family:'Space Grotesk',sans-serif;
    font-size:12.5px; font-weight:700; letter-spacing:.1em; text-transform:uppercase;
    color:var(--gold-light);
  }
  .concept-culture-foot{
    margin-top:14px; font-size:13.5px; font-style:italic;
    color:rgba(251,241,226,.6);
  }
  .chip-row{display:flex; flex-wrap:wrap; gap:10px; margin-top:16px;}
  .chip-row.reveal{margin-top:32px;}
  .chip{
    padding:10px 16px; border-radius:99px; font-size:13px; font-weight:600;
    border:1px solid rgba(251,241,226,.25); display:flex; align-items:center; gap:8px;
  }
  .chip .sw{width:12px; height:12px; border-radius:50%; flex:0 0 auto;}

  /* ================= MENU ================= */
  .menu-cat{margin-top:28px;}
  .menu-cat h3{font-size:22px; font-weight:700; font-style:italic; margin-bottom:16px;}

  /* Mobil kaydırma ipucu — müşteri sağa kaydıracağını net anlasın */
  .swipe-cue{
    display:flex; align-items:center; justify-content:center; gap:10px;
    margin:0 0 16px; padding:12px 16px;
    background:var(--ink); color:var(--cream);
    border-radius:99px; font-size:13.5px; font-weight:700; letter-spacing:.01em;
    box-shadow:var(--shadow);
    transition:opacity .35s ease, transform .35s ease;
  }
  .swipe-cue-icon{font-size:18px; line-height:1;}
  .swipe-cue-arrow{
    display:inline-block; font-size:18px; line-height:1;
    animation:swipeCueNudge 1.1s ease-in-out infinite;
  }
  .swipe-cue.hide{opacity:0; transform:translateY(-6px); pointer-events:none;}
  @keyframes swipeCueNudge{
    0%,100%{transform:translateX(0);}
    50%{transform:translateX(7px);}
  }

  .menu-scroll-wrap{
    position:relative; margin:0 -22px;
  }
  .menu-scroll{
    display:flex; gap:14px; overflow-x:auto; padding:4px 22px 18px;
    scroll-snap-type:x mandatory; -webkit-overflow-scrolling:touch;
    /* scroll-padding, konteynerin kendi padding'iyle (22px) eşleşmeli.
       Yoksa tarayıcı scroll-snap ile ilk karta "yapışırken" soldaki
       padding'i de kaydırıp geçiyor — sayfa açılışında scrollLeft 0
       değil ~22px oluyor, bu yüzden "en başta" sol ok hiç kaybolmuyordu. */
    scroll-padding-left:22px; scroll-padding-right:22px;
  }
  .menu-scroll::-webkit-scrollbar{display:none;}
  .menu-scroll-wrap.has-more .menu-scroll-fade{
    position:absolute; top:0; bottom:18px; width:48px; z-index:2;
    pointer-events:none; opacity:0; transition:opacity .25s ease;
  }
  .menu-scroll-fade-right{
    right:0;
    background:linear-gradient(90deg, transparent, var(--cream) 85%);
  }
  .menu-scroll-fade-left{
    left:0;
    background:linear-gradient(270deg, transparent, var(--cream) 85%);
  }
  .menu-scroll-btn{
    position:absolute; top:50%; z-index:3;
    transform:translateY(-60%);
    width:42px; height:42px; border-radius:50%; border:none; padding:0;
    background:var(--coral); color:#fff; font-size:28px; line-height:1;
    box-shadow:0 10px 22px -8px rgba(33,16,22,.45);
    display:flex; align-items:center; justify-content:center;
    opacity:0; pointer-events:none; transition:opacity .25s ease, transform .15s ease;
  }
  .menu-scroll-next{right:10px;}
  .menu-scroll-prev{left:10px;}
  .menu-scroll-btn:active{transform:translateY(-60%) scale(.94);}
  /* Başta: sağ ok | Ortada: iki ok | Sonda: sol ok */
  .menu-scroll-wrap.has-more:not(.at-end) .menu-scroll-fade-right,
  .menu-scroll-wrap.has-more:not(.at-end) .menu-scroll-next{
    opacity:1; pointer-events:auto;
  }
  .menu-scroll-wrap.has-more:not(.at-start) .menu-scroll-fade-left,
  .menu-scroll-wrap.has-more:not(.at-start) .menu-scroll-prev{
    opacity:1; pointer-events:auto;
  }
  .menu-scroll-wrap.has-more:not(.at-end) .menu-scroll-next{
    animation:menuArrowNudgeRight 1.1s ease-in-out infinite;
  }
  .menu-scroll-wrap.has-more:not(.at-start) .menu-scroll-prev{
    animation:menuArrowNudgeLeft 1.1s ease-in-out infinite;
  }
  @keyframes menuArrowNudgeRight{
    0%,100%{transform:translateY(-60%) translateX(0);}
    50%{transform:translateY(-60%) translateX(7px);}
  }
  @keyframes menuArrowNudgeLeft{
    0%,100%{transform:translateY(-60%) translateX(0);}
    50%{transform:translateY(-60%) translateX(-7px);}
  }

  .m-card{
    scroll-snap-align:start; flex:0 0 auto; width:min(190px, 72vw); min-height:220px;
    border-radius:22px; padding:20px; display:flex; flex-direction:column; justify-content:space-between;
    box-shadow:var(--shadow); position:relative; overflow:hidden;
    border:1px solid rgba(201,162,39,.35);
  }
  .m-card .glyph{font-size:34px;}
  .m-card .thumb{width:100%; aspect-ratio:1/1; border-radius:14px; background-size:cover; background-position:center;}
  .m-card h4{font-family:'Fraunces',serif; font-weight:700; font-size:19px; margin-top:14px;}
  .m-card p{font-size:12.5px; opacity:.75; margin-top:6px; line-height:1.4;}
  .m-card .price{margin-top:14px; font-weight:700; font-size:15px;}
  .m-card.sold-out > div:not(.sold-badge):not(.sold-note){opacity:.55; filter:grayscale(.6);}
  .m-card .sold-badge{
    position:absolute; top:12px; right:12px; z-index:2; padding:5px 11px; border-radius:999px;
    background:var(--ink); color:var(--cream); font-size:11.5px; font-weight:700; letter-spacing:.02em;
    box-shadow:0 4px 12px rgba(0,0,0,.25);
  }
  .m-card .bundle-note{margin-top:8px; font-size:12px; font-weight:700; line-height:1.35; padding:6px 9px; border-radius:10px; background:rgba(255,255,255,.22); border:1px dashed rgba(255,255,255,.55);}
  .m-card.c2 .bundle-note,.m-card.c6 .bundle-note,.m-card.c7 .bundle-note,.m-card.c12 .bundle-note,.m-card.c13 .bundle-note{background:rgba(0,0,0,.07); border-color:rgba(0,0,0,.3);}
  .m-card .camp-badge{background:#C9A227; color:var(--ink);}
  .m-card .old-price{opacity:.6; font-weight:500; font-size:13px; margin-right:6px;}
  .m-card .sold-note{margin-top:14px; font-size:12.5px; font-style:italic; font-weight:600; line-height:1.4;}
  /* Admin paneldeki 15 kart rengiyle birebir aynı olmalı */
  .m-card.c1{background:#FF4D75; color:var(--paper);}
  .m-card.c2{background:#D8F23C; color:var(--plum);}
  .m-card.c3{background:#FF7A3D; color:var(--paper);}
  .m-card.c4{background:#7B2D8E; color:var(--cream);}
  .m-card.c5{background:#211016; color:var(--cream);}
  .m-card.c6{background:#C9A227; color:var(--ink);}
  .m-card.c7{background:#F1D48C; color:var(--plum);}
  .m-card.c8{background:#2BB673; color:#fff;}
  .m-card.c9{background:#3D8BFF; color:#fff;}
  .m-card.c10{background:#E85D8A; color:#fff;}
  .m-card.c11{background:#6B3E2E; color:var(--cream);}
  .m-card.c12{background:#A8C256; color:var(--ink);}
  .m-card.c13{background:#F4C095; color:var(--plum);}
  .m-card.c14{background:#5C4B8A; color:var(--cream);}
  .m-card.c15{background:#0F766E; color:#fff;}

  /* ================= MENU: KATEGORİ KARTLARI (menu.php ana görünüm) ================= */
  .cat-back{
    display:inline-flex; align-items:center; gap:6px; font-size:13px; font-weight:600;
    color:var(--gold-deep); margin-bottom:14px; opacity:.85; transition:opacity .2s ease;
  }
  .cat-back:hover{opacity:1;}
  .cat-grid{
    display:grid; grid-template-columns:1fr 1fr; gap:14px;
  }
  .cat-tile{
    display:flex; flex-direction:column; align-items:flex-start; gap:6px;
    padding:26px 20px; border-radius:22px; background:var(--paper);
    box-shadow:var(--shadow); border:1px solid rgba(201,162,39,.35);
    transition:transform .25s ease, box-shadow .25s ease;
  }
  .cat-tile:active{transform:scale(.97);}
  .cat-tile .cat-icon{font-size:32px;}
  .cat-tile h3{font-family:'Fraunces',serif; font-weight:700; font-size:18px; margin-top:4px;}
  .cat-tile .cat-count{font-size:12px; color:rgba(33,16,22,.55); font-weight:600;}
  .cat-tile.has-photo{
    min-height:150px; justify-content:flex-end; color:var(--cream);
    background-size:cover; background-position:center; position:relative;
    border-color:transparent;
  }
  .cat-tile.has-photo::before{
    content:""; position:absolute; inset:0; border-radius:22px;
    background:linear-gradient(180deg, rgba(33,16,22,0) 35%, rgba(33,16,22,.72) 100%);
  }
  .cat-tile.has-photo h3,
  .cat-tile.has-photo .cat-count{position:relative; z-index:1; color:var(--cream);}
  .cat-tile.has-photo .cat-count{opacity:.85;}

  /* ================= GALLERY / MOOD BOARD ================= */
  .gallery-note{
    margin-top:6px; font-size:12.5px; color:rgba(33,16,22,.5); font-style:italic;
  }
  .swatch-grid{
    display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:28px;
  }
  .swatch{
    border-radius:20px; aspect-ratio:1/1.1; position:relative; overflow:hidden;
    display:flex; align-items:flex-end; padding:14px;
    background-size:cover; background-position:center;
    box-shadow:inset 0 0 0 1px rgba(201,162,39,.4);
  }
  .swatch span{
    position:relative; z-index:1; color:var(--paper); font-weight:700; font-size:13px;
    text-shadow:0 2px 10px rgba(0,0,0,.45);
  }
  .swatch::after{content:""; position:absolute; inset:0; background:linear-gradient(180deg, rgba(0,0,0,0) 45%, rgba(0,0,0,.55) 100%);}

  /* ================= DIŞARIDAN (basit foto karuseli) ================= */
  .exterior{background:var(--paper);}
  .ext-carousel{
    position:relative; margin-top:32px; border-radius:28px; overflow:hidden;
    aspect-ratio:4/5; max-height:64vh; background:var(--ink);
    box-shadow:var(--shadow), inset 0 0 0 1px rgba(201,162,39,.4);
  }
  .ext-track{
    display:flex; width:100%; height:100%; overflow-x:auto;
    scroll-snap-type:x mandatory; -webkit-overflow-scrolling:touch; scroll-behavior:smooth;
  }
  .ext-track::-webkit-scrollbar{display:none;}
  .ext-slide{flex:0 0 100%; width:100%; height:100%; scroll-snap-align:start;}
  .ext-slide img{width:100%; height:100%; object-fit:cover; display:block;}
  .ext-nav{
    position:absolute; top:50%; transform:translateY(-50%); z-index:2;
    width:38px; height:38px; border-radius:50%; border:none; padding:0;
    background:rgba(33,16,22,.55); color:var(--cream); font-size:20px; line-height:1;
    display:flex; align-items:center; justify-content:center; backdrop-filter:blur(4px);
  }
  .ext-nav.prev{left:12px;}
  .ext-nav.next{right:12px;}
  .ext-nav:active{transform:translateY(-50%) scale(.9);}
  .ext-dots{
    position:absolute; left:0; right:0; bottom:14px; z-index:2;
    display:flex; justify-content:center; gap:7px;
  }
  .ext-dots .dot{
    width:7px; height:7px; border-radius:99px; border:none; padding:0; flex:0 0 auto;
    background:rgba(251,241,226,.5); transition:background .25s ease, transform .25s ease;
  }
  .ext-dots .dot.active{background:var(--cream); transform:scale(1.35);}

  /* ================= LOCATION ================= */
  .loc-grid{margin-top:32px; display:flex; flex-direction:column; gap:14px;}
  .loc-card{
    background:var(--paper); border:1px solid rgba(201,162,39,.32); border-radius:20px; padding:20px;
    display:flex; gap:14px; align-items:flex-start;
  }
  .loc-card .ic{font-size:20px;}
  .loc-card h4{font-family:'Space Grotesk'; font-weight:700; font-size:14px; text-transform:uppercase; letter-spacing:.04em;}
  .loc-card p{margin-top:6px; font-size:14px; color:rgba(33,16,22,.7); line-height:1.5;}
  .map-btn{margin-top:28px;}

  /* ================= FOOTER ================= */
  footer{
    padding:50px 22px calc(140px + env(safe-area-inset-bottom)); background:var(--plum); color:rgba(251,241,226,.6);
    text-align:center; font-size:12.5px;
  }
  footer .word{font-family:'Fraunces',serif; font-weight:900; font-size:26px; color:var(--cream); margin-bottom:10px;}
  footer .socials{display:flex; gap:16px; justify-content:center; margin-top:18px;}
  footer .socials a{
    width:38px; height:38px; border-radius:50%; border:1px solid rgba(251,241,226,.25);
    display:flex; align-items:center; justify-content:center; font-size:15px;
  }

  /* ================= BOTTOM NAV (mobile app feel) ================= */
  .tabbar{
    position:fixed; left:14px; right:14px; bottom:calc(14px + env(safe-area-inset-bottom)); z-index:600;
    height:var(--nav-h); background:rgba(33,16,22,.92); backdrop-filter:blur(14px);
    border-radius:26px; display:flex; align-items:center; justify-content:space-around;
    box-shadow:0 20px 40px -14px rgba(33,16,22,.5);
  }
  .tabbar a{
    display:flex; flex-direction:column; align-items:center; gap:4px; color:rgba(251,241,226,.55);
    font-size:10px; font-weight:600; letter-spacing:.02em; padding:8px 10px; border-radius:16px;
    transition:color .25s ease, background .25s ease;
  }
  .tabbar a .ic{font-size:18px; line-height:1;}
  .tabbar a.active{color:var(--cream); background:rgba(251,241,226,.1);}
  .tabbar a.active .ic{transform:translateY(-1px);}

  /* ================= FLOATING ACTIONS (konum / telefon / whatsapp) ================= */
  .fab-stack{
    position:fixed; right:16px; z-index:650;
    bottom:calc(var(--nav-h) + 28px + env(safe-area-inset-bottom));
    display:flex; flex-direction:column; gap:10px;
  }
  .fab{
    width:50px; height:50px; border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-size:21px; color:var(--cream); box-shadow:var(--shadow);
    transition:transform .2s ease;
  }
  .fab:active{transform:scale(.9);}
  .fab-maps{background:var(--plum);}
  .fab-phone{background:var(--tangerine);}
  .fab-whatsapp{background:#25D366;}

  /* ================= DESKTOP ENHANCEMENTS ================= */
  @media (min-width:860px){
    section{padding:130px 8vw;}
    .hero{padding:0 8vw;}
    .page-intro{padding:170px 8vw 50px;}
    .page-intro .blob.b1{width:280px; height:280px; top:-60px; right:-100px; opacity:.55;}
    .page-intro .blob.b2{width:220px; height:220px; bottom:-60px; left:-80px; opacity:.55;}
    .swatch-grid{grid-template-columns:repeat(4,1fr);}
    .cat-grid{grid-template-columns:repeat(3,1fr);}
    .menu-scroll-wrap{margin:0;}
    .menu-scroll{overflow-x:visible; flex-wrap:wrap; margin:0; padding:0;}
    .swipe-cue,
    .menu-scroll-fade,
    .menu-scroll-btn{display:none;}
    .m-card{width:220px;}
    .loc-grid{flex-direction:row;}
    .loc-card{flex:1;}
    .tabbar{display:none;}
    .fab-stack{bottom:28px;}
    header{padding:24px 8vw;}
    .header-left{gap:38px;}
    .desktop-nav{display:flex; align-items:center; gap:26px; font-size:13.5px; font-weight:600; letter-spacing:.02em;}
    .desktop-nav a{opacity:.68; transition:opacity .2s ease;}
    .desktop-nav a:hover{opacity:1;}
    .ext-carousel{max-height:78vh; aspect-ratio:16/9;}
    .ext-nav{width:46px; height:46px; font-size:24px;}
    .hero-inner{flex-direction:row; align-items:center; justify-content:space-between; gap:40px;}
    .hero-text{flex:1 1 auto; max-width:640px;}
    .hero-visual{width:auto; margin-top:0; flex:0 0 auto; justify-content:flex-end;}
    .hero-visual img{width:340px;}
  }
  @media (min-width:1180px){
    .hero-visual img{width:400px;}
  }
</style>
