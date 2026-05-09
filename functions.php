<?php
// functions.php — Shared helpers (XAMPP-compatible)
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

function start_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_set_cookie_params(['lifetime'=>SESSION_LIFETIME,'path'=>'/','httponly'=>true,'samesite'=>'Lax']);
        session_start();
    }
}
function is_logged_in(): bool {
    start_session(); return !empty($_SESSION['admin_id']);
}
function require_login(): void {
    if (!is_logged_in()) {
        if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/api/') !== false) {
            json_error('Unauthorized - please log in', 401);
        }
        header('Location: ' . BASE_PATH . '/admin/login.php'); exit;
    }
}
function require_role(string $role): void {
    require_login();
    $map = ['viewer'=>0,'editor'=>1,'superadmin'=>2];
    if (($map[$_SESSION['admin_role']??'viewer']??0) < ($map[$role]??99)) json_error('Insufficient permissions', 403);
}
function current_user(): ?array {
    if (!is_logged_in()) return null;
    return DB::one('SELECT id,name,email,role,department,avatar FROM admin_users WHERE id=?', [$_SESSION['admin_id']]);
}
function json_ok(mixed $data, int $code=200): never {
    http_response_code($code); header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success'=>true,'data'=>$data]); exit;
}
function json_error(string $msg, int $code=400): never {
    http_response_code($code); header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success'=>false,'error'=>$msg]); exit;
}
function h(mixed $v): string {
    return htmlspecialchars((string)($v??''), ENT_QUOTES|ENT_HTML5, 'UTF-8');
}
function make_slug(string $t): string {
    $t = strtolower(trim($t));
    $t = preg_replace('/[^a-z0-9\s-]/', '', $t);
    return trim(preg_replace('/[\s-]+/', '-', $t), '-');
}
function unique_slug(string $table, string $base): string {
    $slug = $orig = make_slug($base); $i = 1;
    while (DB::count("SELECT COUNT(*) FROM `$table` WHERE slug=?", [$slug])) $slug = $orig.'-'.$i++;
    return $slug;
}

// ── XAMPP-SAFE FILE UPLOAD ────────────────────────────────────────
function upload_file(array $file, string $dir, array $allowed_mimes, int $max): array {
    // Error code check
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errs = [1=>'File too large (server limit)',2=>'File too large (form limit)',
                 3=>'Partial upload',4=>'No file sent',6=>'No temp folder',7=>'Cannot write to disk'];
        return ['ok'=>false,'msg'=>$errs[$file['error']] ?? 'Upload error '.$file['error']];
    }

    // Size check
    if ($file['size'] > $max) {
        return ['ok'=>false,'msg'=>'File too large. Max allowed: '.round($max/1024/1024).'MB'];
    }

    // Extension → MIME (XAMPP-safe, no mime_content_type needed)
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $extMap = [
        'pdf' =>'application/pdf',
        'doc' =>'application/msword',
        'docx'=>'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls' =>'application/vnd.ms-excel',
        'xlsx'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'jpg' =>'image/jpeg','jpeg'=>'image/jpeg',
        'png' =>'image/png','webp'=>'image/webp',
        'gif' =>'image/gif','svg'=>'image/svg+xml','mp4'=>'video/mp4',
    ];
    $mime = $extMap[$ext] ?? '';

    // Check allowed
    if ($mime && !in_array($mime, $allowed_mimes, true)) {
        $ok_exts = array_keys(array_filter($extMap, fn($m)=>in_array($m,$allowed_mimes)));
        return ['ok'=>false,'msg'=>'File type .'.$ext.' not allowed. Accepted: '.strtoupper(implode(', ',$ok_exts))];
    }
    if (!$mime && !empty($allowed_mimes)) {
        return ['ok'=>false,'msg'=>'Unrecognised file extension: .'.$ext];
    }

    // Ensure upload directory exists and is writable
    $dir = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $dir), DIRECTORY_SEPARATOR);
    if (!is_dir($dir)) {
        if (!mkdir($dir, 0777, true)) {
            return ['ok'=>false,'msg'=>'Cannot create folder: '.$dir.'. Right-click the uploads folder in Windows Explorer → Properties → Security → give XAMPP full control.'];
        }
        // Protect the directory
        file_put_contents($dir.DIRECTORY_SEPARATOR.'index.php', '<?php // silence');
    }
    if (!is_writable($dir)) {
        return ['ok'=>false,'msg'=>'Folder not writable: '.$dir.
            '. On Windows: right-click uploads folder → Properties → Security → edit → give Users "Full control". On Mac: run chmod -R 777 uploads/'];
    }

    // Move file
    $safeName = uniqid('f_', true).'.'.$ext;
    $dest     = $dir.DIRECTORY_SEPARATOR.$safeName;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['ok'=>false,'msg'=>'Move failed. PHP tmp dir may be full or permissions blocked.'];
    }

    return ['ok'=>true,'name'=>$safeName,'mime'=>$mime ?: $file['type'],'size'=>$file['size']];
}

function human_size(int $b): string {
    if ($b>=1048576) return round($b/1048576,1).' MB';
    if ($b>=1024)    return round($b/1024,1).' KB';
    return $b.' B';
}
function fmt_date(string $d, string $f='j F Y'): string {
    return $d ? date($f, strtotime($d)) : '';
}
function get_setting(string $key, string $default=''): string {
    $r = DB::one('SELECT setting_value FROM site_settings WHERE setting_key=?', [$key]);
    return $r ? (string)$r['setting_value'] : $default;
}
function set_setting(string $key, string $val): void {
    DB::run('INSERT INTO site_settings (setting_key,setting_value) VALUES (?,?)
             ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)', [$key, $val]);
}
function log_activity(string $action, string $type='', int $eid=0, string $details=''): void {
    start_session();
    DB::run('INSERT INTO activity_log (user_id,action,entity_type,entity_id,details,ip_address) VALUES (?,?,?,?,?,?)',
        [$_SESSION['admin_id']??null,$action,$type,$eid,$details,$_SERVER['REMOTE_ADDR']??'']);
}
function csrf_token(): string {
    start_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
