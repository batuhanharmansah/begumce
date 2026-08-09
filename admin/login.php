<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    try {
        $stmt = db()->prepare('SELECT id, username, password_hash FROM admin_users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            header('Location: index.php');
            exit;
        }
        $error = 'Kullanıcı adı veya şifre hatalı.';
    } catch (Throwable $e) {
        $error = 'Veritabanına bağlanılamadı. config.php içindeki bilgileri kontrol et.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Giriş · Begümce Admin</title>
<link rel="icon" href="../assets/favicon/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="../assets/favicon/favicon-32.png">
<link rel="apple-touch-icon" href="../assets/favicon/apple-touch-icon.png">
<style>
  :root{--cream:#FBF1E2; --paper:#FFF9F0; --ink:#211016; --plum:#3A0F2E; --coral:#FF4D75; --line:#e7ddcd;}
  *{box-sizing:border-box;}
  body{
    margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center;
    background:var(--plum); font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;
    padding:20px;
  }
  .box{background:var(--paper); width:100%; max-width:360px; border-radius:18px; padding:32px 28px; box-shadow:0 30px 60px -20px rgba(0,0,0,.5);}
  .box h1{font-size:20px; margin:0 0 4px; color:var(--ink);}
  .box p.sub{margin:0 0 22px; font-size:13px; color:#8a7f72;}
  label{display:block; font-size:13px; font-weight:700; margin:14px 0 6px; color:var(--ink);}
  input{width:100%; padding:11px 13px; border:1px solid var(--line); border-radius:8px; font-size:14px;}
  button{
    width:100%; margin-top:22px; padding:12px; border:none; border-radius:99px;
    background:var(--ink); color:var(--cream); font-weight:700; font-size:14px; cursor:pointer;
  }
  .error{background:#ffe1e1; color:#7a1620; padding:10px 14px; border-radius:8px; font-size:13px; font-weight:600; margin-top:16px;}
</style>
</head>
<body>
  <form class="box" method="post" autocomplete="off">
    <h1>Begümce Admin</h1>
    <p class="sub">Menü, kategori ve site ayarlarını buradan yönet.</p>
    <?= csrf_field() ?>
    <label for="username">Kullanıcı adı</label>
    <input type="text" id="username" name="username" required autofocus>
    <label for="password">Şifre</label>
    <input type="password" id="password" name="password" required>
    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <button type="submit">Giriş yap</button>
  </form>
</body>
</html>
