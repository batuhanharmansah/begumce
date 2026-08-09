<?php
/**
 * Begümce — canlı sunucu izin + eksik dosya onarıcısı
 *
 * Kullanım:
 *   https://begumce.com.tr/fix-izinler.php?key=BEGUMCE_FIX_2026
 *
 * İş bitince BU DOSYAYI SİLİN.
 */

declare(strict_types=1);

const FIX_KEY = 'BEGUMCE_FIX_2026';

header('Content-Type: text/html; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$key = (string)($_GET['key'] ?? '');
if (!hash_equals(FIX_KEY, $key)) {
    http_response_code(403);
    echo '<!doctype html><meta charset="utf-8"><title>Yetkisiz</title>';
    echo '<p>Yetkisiz. Doğru anahtar ile açın:</p>';
    echo '<code>fix-izinler.php?key=' . htmlspecialchars(FIX_KEY, ENT_QUOTES, 'UTF-8') . '</code>';
    exit;
}

$root = __DIR__;
$doFix = isset($_GET['run']) && $_GET['run'] === '1';
$selfDelete = isset($_GET['delete']) && $_GET['delete'] === '1';

$requiredAssets = [
    'assets/logo-mark.png',
    'assets/logo-mark-hero.png',
    'assets/giris-video.mp4',
    'assets/favicon/site.webmanifest',
    'assets/favicon/favicon.ico',
    'assets/favicon/favicon-16.png',
    'assets/favicon/favicon-32.png',
    'assets/favicon/apple-touch-icon.png',
    'assets/gallery/icecekler.jpg',
    'assets/gallery/tatli.jpg',
    'assets/gallery/atistirmalik.jpg',
    'assets/gallery/sunum.jpg',
    'assets/disaridan/hero.jpg',
    'assets/disaridan/logo.jpg',
    'uploads/products/.htaccess',
];

$writableDirs = [
    'uploads',
    'uploads/products',
];

$scanDirs = [
    '.',
    'admin',
    'admin/includes',
    'assets',
    'assets/favicon',
    'assets/gallery',
    'assets/disaridan',
    'partials',
    'uploads',
    'uploads/products',
];

$logs = [];
$ok = 0;
$fail = 0;

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function modeOf(string $path): string
{
    if (!file_exists($path)) {
        return '—';
    }
    return substr(sprintf('%o', fileperms($path)), -4);
}

function setPerm(string $path, int $mode, array &$logs, int &$ok, int &$fail): void
{
    $before = modeOf($path);
    $target = sprintf('%04o', $mode);
    if ($before === $target) {
        $logs[] = ['skip', $path, "zaten $target"];
        $ok++;
        return;
    }
    if (@chmod($path, $mode)) {
        clearstatcache(true, $path);
        $after = modeOf($path);
        $logs[] = ['ok', $path, "$before → $after"];
        $ok++;
    } else {
        $logs[] = ['fail', $path, "chmod $target başarısız (şu an: $before)"];
        $fail++;
    }
}

if ($selfDelete) {
    $deleted = @unlink(__FILE__);
    echo '<!doctype html><meta charset="utf-8"><title>Silindi</title>';
    echo $deleted
        ? '<p style="font:16px/1.4 system-ui">fix-izinler.php silindi. Tamam.</p>'
        : '<p style="font:16px/1.4 system-ui;color:#b00020">Silinemedi — FTP/cPanel’den elle silin.</p>';
    exit;
}

if ($doFix) {
    foreach ($writableDirs as $rel) {
        $abs = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
        if (!is_dir($abs)) {
            if (@mkdir($abs, 0755, true)) {
                $logs[] = ['ok', $rel, 'klasör oluşturuldu'];
                $ok++;
            } else {
                $logs[] = ['fail', $rel, 'klasör oluşturulamadı'];
                $fail++;
                continue;
            }
        }
        setPerm($abs, 0755, $logs, $ok, $fail);
    }

    foreach ($scanDirs as $rel) {
        $abs = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
        if (!is_dir($abs)) {
            continue;
        }
        setPerm($abs, 0755, $logs, $ok, $fail);

        $items = @scandir($abs);
        if ($items === false) {
            $logs[] = ['fail', $rel, 'scandir başarısız'];
            $fail++;
            continue;
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $abs . DIRECTORY_SEPARATOR . $item;
            $relPath = ($rel === '.' ? $item : $rel . '/' . $item);

            // Bu scripti 600 bırakma — sonra silebilmek için okunabilir kalsın.
            if ($item === basename(__FILE__)) {
                setPerm($path, 0644, $logs, $ok, $fail);
                continue;
            }

            if (is_dir($path)) {
                setPerm($path, 0755, $logs, $ok, $fail);
                continue;
            }

            if (!is_file($path)) {
                continue;
            }

            // Hassas dosyalar: web dünyasından okunmasın.
            if ($item === 'config.php') {
                setPerm($path, 0600, $logs, $ok, $fail);
                continue;
            }

            setPerm($path, 0644, $logs, $ok, $fail);
        }
    }
}

// Rapor: eksik assetler + mevcut izinler
$assetRows = [];
foreach ($requiredAssets as $rel) {
    $abs = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
    $exists = file_exists($abs);
    $readable = $exists && is_readable($abs);
    $assetRows[] = [
        'path' => $rel,
        'exists' => $exists,
        'readable' => $readable,
        'mode' => modeOf($abs),
        'size' => $exists ? (string)filesize($abs) : '—',
    ];
}

$phpUser = function_exists('posix_getpwuid') && function_exists('posix_geteuid')
    ? (posix_getpwuid(posix_geteuid())['name'] ?? (string)posix_geteuid())
    : get_current_user();

$baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
    . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
$script = h(basename(__FILE__));
$runUrl = h($script . '?key=' . FIX_KEY . '&run=1');
$delUrl = h($script . '?key=' . FIX_KEY . '&delete=1');

?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title>Begümce — İzin Onarıcı</title>
  <style>
    :root { --ink:#1a1510; --ok:#1b7a3c; --fail:#b00020; --warn:#9a6b00; --bg:#f7f3ec; --line:#ddd4c4; }
    * { box-sizing: border-box; }
    body { margin:0; font:15px/1.45 "Segoe UI", system-ui, sans-serif; color:var(--ink); background:linear-gradient(180deg,#efe6d6,#f7f3ec 40%,#f7f3ec); }
    main { max-width:920px; margin:0 auto; padding:28px 18px 60px; }
    h1 { font-size:1.45rem; margin:0 0 6px; }
    .sub { color:#5c5348; margin:0 0 22px; }
    .card { background:#fffdf8; border:1px solid var(--line); border-radius:12px; padding:16px 18px; margin:0 0 16px; }
    .meta { display:grid; gap:6px; grid-template-columns:160px 1fr; font-size:13px; }
    .meta b { font-weight:600; }
    .actions { display:flex; flex-wrap:wrap; gap:10px; margin:18px 0; }
    a.btn, button.btn {
      display:inline-block; text-decoration:none; border:0; cursor:pointer;
      background:#1a1510; color:#fff; padding:10px 14px; border-radius:8px; font-weight:600;
    }
    a.btn.secondary { background:#6b6256; }
    a.btn.danger { background:#b00020; }
    table { width:100%; border-collapse:collapse; font-size:13px; }
    th, td { text-align:left; padding:8px 6px; border-bottom:1px solid var(--line); vertical-align:top; }
    th { font-size:12px; text-transform:uppercase; letter-spacing:.04em; color:#6b6256; }
    .badge { display:inline-block; padding:2px 8px; border-radius:999px; font-size:12px; font-weight:700; }
    .badge.ok { background:#e5f6ea; color:var(--ok); }
    .badge.fail { background:#fde8eb; color:var(--fail); }
    .badge.warn { background:#fff3d6; color:var(--warn); }
    .badge.skip { background:#eee; color:#555; }
    code { background:#f0ebe3; padding:1px 5px; border-radius:4px; font-size:12px; }
    ul.logs { margin:0; padding:0; list-style:none; max-height:320px; overflow:auto; font-family:ui-monospace,Menlo,monospace; font-size:12px; }
    ul.logs li { padding:4px 0; border-bottom:1px dashed #eee; }
    .note { font-size:13px; color:#5c5348; }
  </style>
</head>
<body>
<main>
  <h1>Begümce — İzin &amp; dosya onarıcısı</h1>
  <p class="sub">Klasörleri <code>755</code>, dosyaları <code>644</code>, <code>config.php</code> için <code>600</code> yapar. Eksik asset’leri raporlar.</p>

  <div class="card">
    <div class="meta">
      <b>PHP kullanıcısı</b><span><?= h((string)$phpUser) ?></span>
      <b>Kök dizin</b><span><code><?= h($root) ?></code></span>
      <b>Site</b><span><code><?= h($baseUrl) ?></code></span>
    </div>
    <div class="actions">
      <?php if (!$doFix): ?>
        <a class="btn" href="<?= $runUrl ?>">İzinleri şimdi düzelt</a>
      <?php else: ?>
        <a class="btn secondary" href="<?= h($script . '?key=' . FIX_KEY) ?>">Raporu yenile</a>
      <?php endif; ?>
      <a class="btn danger" href="<?= $delUrl ?>" onclick="return confirm('Bu PHP dosyası silinsin mi?');">Bu dosyayı sil</a>
    </div>
    <p class="note">İş bitince güvenlik için bu dosyayı silin. Logo 404 devam ederse dosyalar sunucuda yok demektir — GitHub’dan tekrar yükleyin.</p>
  </div>

  <?php if ($doFix): ?>
  <div class="card">
    <h2 style="margin:0 0 10px;font-size:1.05rem;">Chmod sonucu</h2>
    <p><span class="badge ok"><?= (int)$ok ?> tamam</span>
       <span class="badge fail"><?= (int)$fail ?> hata</span></p>
    <ul class="logs">
      <?php foreach ($logs as [$type, $path, $msg]): ?>
        <li><span class="badge <?= h($type) ?>"><?= h($type) ?></span> <code><?= h($path) ?></code> — <?= h($msg) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php endif; ?>

  <div class="card">
    <h2 style="margin:0 0 10px;font-size:1.05rem;">Kritik asset kontrolü</h2>
    <table>
      <thead>
        <tr>
          <th>Dosya</th>
          <th>Durum</th>
          <th>İzin</th>
          <th>Boyut</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($assetRows as $row): ?>
          <?php
            if (!$row['exists']) {
                $badge = '<span class="badge fail">eksik</span>';
            } elseif (!$row['readable']) {
                $badge = '<span class="badge warn">okunamıyor</span>';
            } else {
                $badge = '<span class="badge ok">tamam</span>';
            }
          ?>
          <tr>
            <td><code><?= h($row['path']) ?></code></td>
            <td><?= $badge ?></td>
            <td><code><?= h($row['mode']) ?></code></td>
            <td><?= h($row['size']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>
