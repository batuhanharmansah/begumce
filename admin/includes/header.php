<?php
/**
 * Bu dosya sadece require_login() sonrası (yani girişi olan) sayfalarda
 * dahil edilir. $pageTitle ve $activeNav değişkenlerini çağıran sayfa
 * include etmeden önce tanımlamalı.
 */
$pageTitle = $pageTitle ?? 'Panel';
$activeNav = $activeNav ?? '';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle) ?> · Begümce Admin</title>
<link rel="icon" href="../assets/favicon/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="../assets/favicon/favicon-32.png">
<link rel="apple-touch-icon" href="../assets/favicon/apple-touch-icon.png">
<style>
  :root{
    --cream:#FBF1E2; --paper:#FFF9F0; --ink:#211016; --plum:#3A0F2E;
    --coral:#FF4D75; --lime:#D8F23C; --tangerine:#FF7A3D; --grape:#7B2D8E;
    --line:#e7ddcd;
  }
  *{box-sizing:border-box;}
  body{margin:0; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:var(--cream); color:var(--ink);}
  a{color:inherit;}
  .topbar{
    background:var(--plum); color:var(--cream); display:flex; align-items:center;
    justify-content:space-between; padding:14px 20px; flex-wrap:wrap; gap:10px;
  }
  .topbar .brand{font-weight:800; font-size:18px; letter-spacing:-.01em;}
  .topbar nav{display:flex; gap:4px; flex-wrap:wrap;}
  .topbar nav a{
    padding:8px 12px; border-radius:8px; font-size:13.5px; font-weight:600;
    text-decoration:none; color:rgba(251,241,226,.75);
  }
  .topbar nav a:hover{background:rgba(251,241,226,.08); color:var(--cream);}
  .topbar nav a.active{background:var(--coral); color:#fff;}
  main{max-width:1000px; margin:0 auto; padding:26px 18px 60px;}
  h1{font-size:22px; margin:0 0 18px;}
  .card{background:var(--paper); border:1px solid var(--line); border-radius:14px; padding:20px; margin-bottom:20px;}
  .flash{padding:12px 16px; border-radius:10px; margin-bottom:18px; font-size:14px; font-weight:600;}
  .flash.ok{background:#e4f7d0; color:#365b16;}
  .flash.err{background:#ffe1e1; color:#7a1620;}
  table{width:100%; border-collapse:collapse; font-size:14px;}
  th,td{text-align:left; padding:10px 8px; border-bottom:1px solid var(--line); vertical-align:middle;}
  th{font-size:11.5px; text-transform:uppercase; letter-spacing:.05em; color:#7a6f63;}
  .thumb-sm{width:44px; height:44px; border-radius:8px; object-fit:cover; background:#eee2cf;}
  label{display:block; font-size:13px; font-weight:700; margin:14px 0 6px;}
  input[type=text],input[type=number],input[type=password],input[type=file],select,textarea{
    width:100%; padding:10px 12px; border:1px solid var(--line); border-radius:8px;
    font-size:14px; font-family:inherit; background:#fff;
  }
  textarea{resize:vertical; min-height:70px;}
  .btn{
    display:inline-flex; align-items:center; gap:6px; border:none; cursor:pointer;
    padding:10px 18px; border-radius:99px; font-weight:700; font-size:13.5px;
    background:var(--ink); color:var(--cream); text-decoration:none;
  }
  .btn.small{padding:6px 12px; font-size:12px;}
  .btn.danger{background:#c23b3b;}
  .btn.ghost{background:transparent; color:var(--ink); border:2px solid var(--ink);}
  .row{display:flex; gap:14px; flex-wrap:wrap;}
  .row > *{flex:1; min-width:180px;}
  .swatches{display:flex; gap:8px; margin-top:4px;}
  .swatch-opt{width:34px; height:34px; border-radius:50%; cursor:pointer; border:3px solid transparent;}
  .swatch-opt input{display:none;}
  .swatch-opt.checked{border-color:var(--ink);}
  .muted{color:#8a7f72; font-size:12.5px;}
  .actions{display:flex; gap:8px;}
  .empty{padding:30px; text-align:center; color:#8a7f72;}
  .filter-row{display:flex; gap:8px; flex-wrap:wrap; margin-bottom:18px;}
  .filter-pill{
    padding:7px 14px; border-radius:99px; font-size:12.5px; font-weight:700;
    text-decoration:none; color:var(--ink); background:var(--paper);
    border:1px solid var(--line);
  }
  .filter-pill:hover{border-color:var(--ink);}
  .filter-pill.active{background:var(--ink); color:var(--cream); border-color:var(--ink);}
  .search-row{
    display:flex; align-items:center; gap:10px; flex-wrap:wrap;
    margin-bottom:18px;
  }
  .search-row input[type=search]{
    flex:1; min-width:220px; max-width:420px; margin:0;
  }
  .search-row .btn.small{padding:8px 14px; font-size:12px;}
  .icon-picker{position:relative; display:inline-block;}
  .icon-picker-btn{
    width:40px; height:40px; border-radius:10px; border:1px solid var(--line);
    background:#fff; font-size:19px; cursor:pointer; display:flex; align-items:center; justify-content:center;
  }
  .icon-picker-btn:hover{border-color:var(--ink);}
  .icon-picker-panel{
    position:absolute; z-index:20; top:calc(100% + 6px); left:0;
    width:216px; max-height:220px; overflow-y:auto; padding:8px;
    background:#fff; border:1px solid var(--line); border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
    display:grid; grid-template-columns:repeat(6,1fr); gap:2px;
  }
  .icon-picker-panel[hidden]{display:none;}
  .icon-opt{
    border:none; background:transparent; font-size:18px; padding:6px 0;
    border-radius:6px; cursor:pointer; line-height:1;
  }
  .icon-opt:hover{background:var(--cream);}
  .icon-opt.selected{outline:2px solid var(--coral); background:var(--cream);}
  .icon-opt-reset{
    grid-column:1/-1; font-size:12px !important; font-weight:700;
    padding:8px 6px !important; background:#f4ebe0; margin-bottom:4px;
  }
  .glyph-picker-row{display:flex; align-items:center; gap:10px; margin-top:4px;}
  .glyph-picker-label{font-size:13px; font-weight:700; color:#7a6f63; cursor:pointer; user-select:none;}
  .glyph-picker-panel{width:280px; max-height:240px; grid-template-columns:repeat(8,1fr);}
  .page-head{display:flex; align-items:flex-start; justify-content:space-between; gap:14px; flex-wrap:wrap; margin-bottom:8px;}
  .page-head h1{margin:0;}
  .page-head-actions{display:flex; align-items:center; gap:10px; flex-wrap:wrap;}
  .drag-cell{width:36px; text-align:center; vertical-align:middle;}
  .drag-handle{
    display:inline-flex; align-items:center; justify-content:center;
    width:28px; height:28px; border-radius:8px; cursor:grab;
    color:#8a7f72; font-size:16px; user-select:none;
    background:#f4ebe0;
  }
  .drag-handle:active{cursor:grabbing;}
  .sort-row.dragging{opacity:.55; background:#fff3e0;}
  .sort-row.drag-over{outline:2px dashed var(--coral); outline-offset:-2px;}
  #saveOrderBtn:disabled{opacity:.45; cursor:not-allowed;}
  .modal-backdrop{
    position:fixed; inset:0; z-index:1000;
    background:rgba(33,16,22,.55); backdrop-filter:blur(3px);
    display:flex; align-items:center; justify-content:center;
    padding:18px; opacity:0; pointer-events:none; transition:opacity .2s ease;
  }
  .modal-backdrop.open{opacity:1; pointer-events:auto;}
  .modal{
    width:min(100%, 440px); max-height:min(90vh, 720px); overflow:auto;
    background:var(--paper); border:1px solid var(--line); border-radius:16px;
    padding:22px 20px 20px; box-shadow:0 24px 60px rgba(33,16,22,.28);
    transform:translateY(10px); transition:transform .2s ease;
  }
  .modal-backdrop.open .modal{transform:translateY(0);}
  .modal-head{display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:8px;}
  .modal-head strong{font-size:17px;}
  .modal-close{
    width:34px; height:34px; border-radius:50%; border:1px solid var(--line);
    background:#fff; cursor:pointer; font-size:18px; line-height:1;
    display:flex; align-items:center; justify-content:center;
  }
  .modal-close:hover{border-color:var(--ink);}
  body.modal-open{overflow:hidden;}
</style>
</head>
<body>
<div class="topbar">
  <div class="brand">Begümce · Admin</div>
  <nav>
    <a href="index.php" class="<?= $activeNav==='dashboard'?'active':'' ?>">Panel</a>
    <a href="categories.php" class="<?= $activeNav==='categories'?'active':'' ?>">Kategoriler</a>
    <a href="products.php" class="<?= $activeNav==='products'?'active':'' ?>">Ürünler</a>
    <a href="campaigns.php" class="<?= $activeNav==='campaigns'?'active':'' ?>">Kampanyalar</a>
    <a href="soldout.php" class="<?= $activeNav==='soldout'?'active':'' ?>">Tükendi</a>
    <a href="concepts.php" class="<?= $activeNav==='concepts'?'active':'' ?>">Konseptler</a>
    <a href="settings.php" class="<?= $activeNav==='settings'?'active':'' ?>">Ayarlar</a>
    <a href="change-password.php" class="<?= $activeNav==='password'?'active':'' ?>">Şifre</a>
    <a href="logout.php">Çıkış</a>
  </nav>
</div>
<main>
  <?php if ($flash): ?>
    <div class="flash <?= $flash['type']==='ok'?'ok':'err' ?>"><?= htmlspecialchars($flash['msg']) ?></div>
  <?php endif; ?>
