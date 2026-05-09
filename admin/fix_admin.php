<?php
// ONE-TIME SETUP SCRIPT - DELETE AFTER USE
// Run this once at: http://localhost/waeast-v2/admin/fix_admin.php
require_once dirname(__DIR__) . '/functions.php';

$password = 'Admin@2026';
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

DB::run("UPDATE admin_users SET password=? WHERE email='admin@waeastda.gov.gh'", [$hash]);

$verify = DB::one("SELECT password FROM admin_users WHERE email='admin@waeastda.gov.gh'");
$ok = $verify && password_verify($password, $verify['password']);
?>
<!DOCTYPE html>
<html>
<head><title>Admin Fix</title><style>body{font-family:sans-serif;padding:40px;background:#f0f7f0;}
.box{background:#fff;border-radius:12px;padding:32px;max-width:500px;border:2px solid <?= $ok?'#1a5c2e':'#c00' ?>;}
</style></head>
<body>
<div class="box">
<h2><?= $ok?'✅ Password Fixed!':'❌ Something went wrong' ?></h2>
<?php if($ok): ?>
<p>Admin account updated successfully.</p>
<p><strong>Email:</strong> admin@waeastda.gov.gh<br>
<strong>Password:</strong> Admin@2026</p>
<p style="color:#c00;font-weight:bold;">⚠️ DELETE this file immediately after logging in!<br>
File: <code>admin/fix_admin.php</code></p>
<p><a href="../admin/login.php" style="display:inline-block;background:#1a5c2e;color:#fff;padding:12px 24px;border-radius:8px;text-decoration:none;">Go to Login →</a></p>
<?php else: ?>
<p>Error updating password. Check database connection.</p>
<?php endif; ?>
</div>
</body>
</html>
