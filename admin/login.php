<?php
require_once dirname(__DIR__) . '/functions.php';
start_session();
if (is_logged_in()) { header('Location: ' . BASE_PATH . '/admin/'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = DB::one('SELECT * FROM admin_users WHERE email=? AND is_active=1', [$_POST['email'] ?? '']);
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id']   = $user['id'];
        $_SESSION['admin_name'] = $user['name'];
        $_SESSION['admin_role'] = $user['role'];
        DB::run('UPDATE admin_users SET last_login=NOW() WHERE id=?', [$user['id']]);
        log_activity('Logged in');
        header('Location: ' . BASE_PATH . '/admin/'); exit;
    }
    $error = 'Invalid email or password.';
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login — Wa East District Assembly</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--green:#1a5c2e;--gold:#c89a2f;--gold-light:#e8b84b;--dark:#0d1f11;--mid:#1e3a22;--border:#d4e4d7;--cream:#faf7f0;}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'DM Sans',sans-serif;background:linear-gradient(150deg,var(--dark),var(--mid));min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;}
.login-box{background:#fff;border-radius:20px;padding:48px;width:100%;max-width:440px;box-shadow:0 24px 64px rgba(0,0,0,.3);}
.login-logo{text-align:center;margin-bottom:36px;}
.login-logo .badge{width:60px;height:60px;background:linear-gradient(135deg,var(--gold),var(--gold-light));border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 14px;}
.login-logo h1{font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--dark);}
.login-logo p{color:#888;font-size:.84rem;margin-top:4px;}
.form-group{margin-bottom:18px;}
.form-group label{display:block;font-size:.84rem;font-weight:600;color:var(--dark);margin-bottom:7px;}
.form-group input{width:100%;padding:12px 16px;border:1.5px solid var(--border);border-radius:10px;font-family:'DM Sans',sans-serif;font-size:.95rem;transition:border-color .2s;}
.form-group input:focus{outline:none;border-color:var(--green);}
.btn-login{width:100%;padding:14px;background:var(--green);color:#fff;border:none;border-radius:10px;font-size:1rem;font-weight:700;font-family:'DM Sans',sans-serif;cursor:pointer;transition:background .2s;margin-top:4px;}
.btn-login:hover{background:#2d8b4a;}
.error{background:rgba(192,57,43,.08);border:1px solid rgba(192,57,43,.2);color:#c0392b;padding:12px 16px;border-radius:10px;font-size:.88rem;margin-bottom:18px;}
.back{text-align:center;margin-top:20px;}
.back a{color:var(--green);font-size:.84rem;text-decoration:none;}
.back a:hover{text-decoration:underline;}
@media(max-width:480px){.login-box{padding:32px 24px;}}
</style>
</head>
<body>
<div class="login-box">
  <div class="login-logo">
    <div class="badge">🏛️</div>
    <h1>Admin Login</h1>
    <p>Wa East District Assembly CMS</p>
  </div>
  <?php if($error): ?><div class="error"><?= h($error) ?></div><?php endif; ?>
  <form method="POST">
    <div class="form-group">
      <label>Email Address</label>
      <input type="email" name="email" value="<?= h($_POST['email'] ?? '') ?>" placeholder="admin@waeastda.gov.gh" required autofocus>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn-login">Sign In →</button>
  </form>
  <div class="back"><a href="/">← Back to Website</a></div>
</div>
</body>
</html>
