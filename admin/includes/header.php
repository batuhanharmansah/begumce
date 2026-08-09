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
  .swatches{display:flex; flex-wrap:wrap; gap:8px; margin-top:4px;}
  .swatch-opt{width:34px; height:34px; border-radius:50%; cursor:pointer; border:3px solid transparent; flex:0 0 auto;}
  .swatch-opt input{display:none;}
  .swatch-opt.checked{border-color:var(--ink);}
  .muted{color:#8a7f72; font-size:12.5px;}
  .actions{display:flex; gap:8px;}
  .empty{padding:30px; text-align:center; color:#8a7f72;}
  .icon-picker-wrap{position:relative; display:inline-block;}
  .icon-picker-wrap.full{display:block;}
  .icon-picker{
    display:none; grid-template-columns:repeat(auto-fill,minmax(42px,1fr)); gap:6px;
    max-height:220px; overflow:auto; padding:10px; margin-top:6px;
    background:#fff; border:1px solid var(--line); border-radius:12px;
  }
  .icon-picker.is-open{display:grid;}
  .icon-picker-wrap.compact .icon-picker{
    position:absolute; left:0; top:calc(100% + 6px); z-index:80; width:300px;
    max-height:260px; box-shadow:0 12px 28px rgba(33,16,22,.18);
  }
  .icon-picker-wrap.full .icon-picker{width:100%;}
  .icon-opt{
    width:42px; height:42px; border:2px solid transparent; border-radius:10px;
    background:#f4ebe0; font-size:22px; line-height:1; cursor:pointer; padding:0;
  }
  .icon-opt:hover{background:#ffe7d6;}
  .icon-opt.selected{border-color:var(--coral); background:#fff;}
  .icon-picker-toggle{
    display:inline-flex; align-items:center; gap:6px; min-width:64px;
    padding:8px 10px; border:1px solid var(--line); border-radius:10px;
    background:#fff; cursor:pointer; font-size:20px;
  }
  .icon-picker-caret{font-size:10px; color:#8a7f72;}
</style>
</head>
<body>
<div class="topbar">
  <div class="brand">Begümce · Admin</div>
  <nav>
    <a href="index.php" class="<?= $activeNav==='dashboard'?'active':'' ?>">Panel</a>
    <a href="categories.php" class="<?= $activeNav==='categories'?'active':'' ?>">Kategoriler</a>
    <a href="products.php" class="<?= $activeNav==='products'?'active':'' ?>">Ürünler</a>
    <a href="settings.php" class="<?= $activeNav==='settings'?'active':'' ?>">Ayarlar</a>
    <a href="change-password.php" class="<?= $activeNav==='password'?'active':'' ?>">Şifre</a>
    <a href="logout.php">Çıkış</a>
  </nav>
</div>
<main>
  <?php if ($flash): ?>
    <div class="flash <?= $flash['type']==='ok'?'ok':'err' ?>"><?= htmlspecialchars($flash['msg']) ?></div>
  <?php endif; ?>
