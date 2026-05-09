<?php
// ================================================================
// api/index.php — REST API Router
// ================================================================
require_once dirname(__DIR__) . '/functions.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$method = $_SERVER['REQUEST_METHOD'];
// Support both mod_rewrite (/api/news/1) and query string (?resource=news&id=1)
if (!empty($_GET['resource'])) {
    $resource = $_GET['resource'];
    $id       = !empty($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : null;
    $action   = $_GET['action'] ?? '';
} else {
    $uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $basePath = trim(BASE_PATH, '/');
    if ($basePath && strpos($uri, $basePath) === 0) {
        $uri = trim(substr($uri, strlen($basePath)), '/');
    }
    $parts    = explode('/', preg_replace('#^api/?#', '', $uri));
    $resource = $parts[0] ?? '';
    $id       = isset($parts[1]) && is_numeric($parts[1]) ? (int)$parts[1] : null;
    $action   = $parts[2] ?? '';
}

// PUBLIC endpoints (no auth required)
// GET requests to these are public; write operations check auth inside each handler
$public = ['news','documents','projects','media','members','departments','settings','contact','stats','carousel','page_content','auth'];

if (!in_array($resource, $public, true)) {
    require_login();
}

// PHP 7/8 compatible router (replaces match expression)
switch ($resource) {
    case 'news':         handle_news($method, $id, $action);         break;
    case 'documents':    handle_documents($method, $id, $action);    break;
    case 'projects':     handle_projects($method, $id, $action);     break;
    case 'media':        handle_media($method, $id, $action);        break;
    case 'members':      handle_members($method, $id);               break;
    case 'departments':  handle_departments($method, $id);           break;
    case 'settings':     handle_settings($method);                   break;
    case 'contact':      handle_contact($method);                    break;
    case 'stats':        handle_stats($method);                      break;
    case 'auth':         handle_auth($method, $action);              break;
    case 'users':        handle_users($method, $id);                 break;
    case 'messages':     handle_messages($method, $id, $action);     break;
    case 'activity':     handle_activity($method);                   break;
    case 'carousel':     handle_carousel($method, $id, $action);     break;
    case 'page_content': handle_page_content($method, $id, $action); break;
    default:             json_error('Unknown resource', 404);
}

// ══════════════════════════════════════════════════
// NEWS
// ══════════════════════════════════════════════════
function handle_news(string $m, ?int $id, string $action): never {
    if ($m === 'GET') {
        if ($id) {
            // Increment views
            DB::run('UPDATE news SET views=views+1 WHERE id=?', [$id]);
            $row = DB::one('SELECT n.*,u.name as author_name FROM news n
                            LEFT JOIN admin_users u ON u.id=n.author_id WHERE n.id=?', [$id]);
            $row ? json_ok($row) : json_error('Not found', 404);
        }
        $status = $_GET['status'] ?? 'published';
        $cat    = $_GET['category'] ?? '';
        $q      = $_GET['q'] ?? '';
        $limit  = min((int)($_GET['limit'] ?? 10), 50);
        $offset = (int)($_GET['offset'] ?? 0);
        $where  = ['1=1'];
        $params = [];
        if ($status !== 'all') { $where[] = 'n.status=?'; $params[] = $status; }
        if ($cat)  { $where[] = 'n.category=?'; $params[] = $cat; }
        if ($q)    { $where[] = 'MATCH(n.title,n.excerpt,n.content) AGAINST(? IN BOOLEAN MODE)'; $params[] = $q . '*'; }
        $sql  = 'SELECT n.id,n.title,n.slug,n.category,n.excerpt,n.featured_img,n.status,n.views,n.published_at,n.created_at,u.name as author_name
                 FROM news n LEFT JOIN admin_users u ON u.id=n.author_id
                 WHERE ' . implode(' AND ', $where) . ' ORDER BY n.published_at DESC LIMIT ? OFFSET ?';
        $params[] = $limit; $params[] = $offset;
        json_ok(DB::all($sql, $params));
    }
    require_login();
    if ($m === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        if (empty($d['title'])) json_error('Title required');
        $slug = unique_slug('news', $d['title']);
        $newId = DB::run('INSERT INTO news (title,slug,category,excerpt,content,featured_img,author_id,status,published_at) VALUES (?,?,?,?,?,?,?,?,?)',
            [$d['title'], $slug, $d['category'] ?? 'News', $d['excerpt'] ?? '',
             $d['content'] ?? '', $d['featured_img'] ?? '',
             $_SESSION['admin_id'], $d['status'] ?? 'draft',
             ($d['status'] ?? '') === 'published' ? date('Y-m-d H:i:s') : null]);
        log_activity('Created news', 'news', $newId, $d['title']);
        json_ok(['id' => $newId, 'slug' => $slug], 201);
    }
    if ($m === 'PUT' && $id) {
        $d = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        DB::run('UPDATE news SET title=?,category=?,excerpt=?,content=?,featured_img=?,status=?,
                 published_at=COALESCE(published_at,IF(?,NOW(),NULL)),updated_at=NOW() WHERE id=?',
            [$d['title'] ?? '', $d['category'] ?? 'News', $d['excerpt'] ?? '',
             $d['content'] ?? '', $d['featured_img'] ?? '',
             $d['status'] ?? 'draft',
             ($d['status'] ?? '') === 'published', $id]);
        log_activity('Updated news', 'news', $id, $d['title'] ?? '');
        json_ok(['updated' => true]);
    }
    if ($m === 'DELETE' && $id) {
        DB::run('DELETE FROM news WHERE id=?', [$id]);
        log_activity('Deleted news', 'news', $id);
        json_ok(['deleted' => true]);
    }
    json_error('Method not allowed', 405);
}

// ══════════════════════════════════════════════════
// DOCUMENTS
// ══════════════════════════════════════════════════
function handle_documents(string $m, ?int $id, string $action): never {
    if ($m === 'GET') {
        if ($id && $action === 'download') {
            $doc = DB::one('SELECT * FROM documents WHERE id=?', [$id]);
            if (!$doc) json_error('Not found', 404);
            DB::run('UPDATE documents SET downloads=downloads+1 WHERE id=?', [$id]);
            DB::run('INSERT INTO download_log (document_id,ip_address,user_agent) VALUES (?,?,?)',
                [$id, $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);
            // Build absolute path from api/index.php location
            $apiDir   = dirname(__DIR__); // waeast-v2 root
            $filePath = $doc['file_path'];
            // Handle legacy full OS paths stored in DB
            if (strpos($filePath, 'uploads/') === 0) {
                $path = $apiDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $filePath);
            } else {
                $path = $filePath; // already absolute
            }
            if (!file_exists($path)) {
                json_error('File not found on server. Path: '.$filePath.'. Make sure the file exists in uploads/documents/', 404);
            }
            // Send file
            $ext   = strtolower(pathinfo($doc['file_name'], PATHINFO_EXTENSION));
            $mimes = ['pdf'=>'application/pdf','doc'=>'application/msword',
                      'docx'=>'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                      'xls'=>'application/vnd.ms-excel','xlsx'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
            $mime  = $mimes[$ext] ?? 'application/octet-stream';
            // Clear the JSON Content-Type set at top of file, then send file headers
            header('Content-Type: ' . $mime);
            header('Content-Disposition: attachment; filename="' . addslashes(basename($doc['file_name'])) . '"');
            header('Content-Length: ' . filesize($path));
            header('Cache-Control: private');
            // Only call ob_clean if output buffering is active
            if (ob_get_level() > 0) { ob_clean(); }
            flush();
            readfile($path); exit;
        }
        if ($id) {
            $row = DB::one('SELECT * FROM documents WHERE id=?', [$id]);
            $row ? json_ok($row) : json_error('Not found', 404);
        }
        $cat    = $_GET['category'] ?? '';
        $q      = $_GET['q'] ?? '';
        $status = is_logged_in() ? ($_GET['status'] ?? 'published') : 'published';
        $where  = ['1=1'];
        $params = [];
        if ($status !== 'all') { $where[] = 'status=?'; $params[] = $status; }
        if ($cat) { $where[] = 'category=?'; $params[] = $cat; }
        if ($q)   { $where[] = 'MATCH(title,description) AGAINST(? IN BOOLEAN MODE)'; $params[] = $q . '*'; }
        json_ok(DB::all('SELECT * FROM documents WHERE ' . implode(' AND ', $where) . ' ORDER BY year DESC, created_at DESC', $params));
    }
    require_login();
    if ($m === 'POST') {
        if (empty($_FILES['file'])) json_error('No file uploaded');
        $up = upload_file($_FILES['file'], DOC_PATH, ALLOWED_DOC_TYPES, MAX_DOC_SIZE);
        if (!$up['ok']) json_error($up['msg']);
        // Store relative URL path (not OS path) so download works on any server
        $relPath = 'uploads/documents/' . $up['name'];
        $title   = trim($_POST['title'] ?? '') ?: preg_replace('/\.[^.]+$/','',$_FILES['file']['name']);
        $newId   = DB::run(
            'INSERT INTO documents (title,description,category,file_path,file_name,file_size,file_type,year,status,uploaded_by) VALUES (?,?,?,?,?,?,?,?,?,?)',
            [$title,
             $_POST['description'] ?? '',
             $_POST['category']    ?? 'Other',
             $relPath,
             $up['name'],
             $up['size'],
             $up['mime'],
             (int)($_POST['year'] ?? date('Y')),
             $_POST['status'] ?? 'published',
             $_SESSION['admin_id']]
        );
        log_activity('Uploaded document','documents',$newId,$title);
        json_ok(['id'=>$newId,'path'=>$relPath],201);
    }
    if ($m === 'PUT' && $id) {
        $d = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        DB::run('UPDATE documents SET title=?,description=?,category=?,year=?,status=?,updated_at=NOW() WHERE id=?',
            [$d['title'] ?? '', $d['description'] ?? '', $d['category'] ?? 'Other',
             (int)($d['year'] ?? date('Y')), $d['status'] ?? 'published', $id]);
        log_activity('Updated document', 'documents', $id);
        json_ok(['updated' => true]);
    }
    if ($m === 'DELETE' && $id) {
        $doc = DB::one('SELECT file_path FROM documents WHERE id=?', [$id]);
        if ($doc) {
            $f = SITE_ROOT . '/' . $doc['file_path'];
            if (file_exists($f)) unlink($f);
        }
        DB::run('DELETE FROM documents WHERE id=?', [$id]);
        log_activity('Deleted document', 'documents', $id);
        json_ok(['deleted' => true]);
    }
    json_error('Method not allowed', 405);
}

// ══════════════════════════════════════════════════
// PROJECTS
// ══════════════════════════════════════════════════
function handle_projects(string $m, ?int $id, string $action): never {
    if ($m === 'GET') {
        if ($id) {
            $row = DB::one('SELECT * FROM projects WHERE id=?', [$id]);
            $row ? json_ok($row) : json_error('Not found', 404);
        }
        $sector = $_GET['sector'] ?? '';
        $status = $_GET['status'] ?? '';
        $where  = ['1=1']; $params = [];
        if ($sector) { $where[] = 'sector=?'; $params[] = $sector; }
        if ($status) { $where[] = 'status=?'; $params[] = $status; }
        json_ok(DB::all('SELECT * FROM projects WHERE ' . implode(' AND ', $where) . ' ORDER BY year DESC, created_at DESC', $params));
    }
    require_login();
    if ($m === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        if (empty($d['title'])) json_error('Title required');
        $newId = DB::run('INSERT INTO projects (title,description,sector,status,location,contractor,budget,start_date,end_date,year,created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?)',
            [$d['title'], $d['description'] ?? '', $d['sector'] ?? 'Other',
             $d['status'] ?? 'planned', $d['location'] ?? '', $d['contractor'] ?? '',
             $d['budget'] ? (float)$d['budget'] : null,
             $d['start_date'] ?: null, $d['end_date'] ?: null,
             (int)($d['year'] ?? date('Y')), $_SESSION['admin_id']]);
        log_activity('Created project', 'projects', $newId, $d['title']);
        json_ok(['id' => $newId], 201);
    }
    if ($m === 'PUT' && $id) {
        $d = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        DB::run('UPDATE projects SET title=?,description=?,sector=?,status=?,location=?,contractor=?,budget=?,start_date=?,end_date=?,year=?,updated_at=NOW() WHERE id=?',
            [$d['title'] ?? '', $d['description'] ?? '', $d['sector'] ?? 'Other',
             $d['status'] ?? 'planned', $d['location'] ?? '', $d['contractor'] ?? '',
             $d['budget'] ? (float)$d['budget'] : null,
             $d['start_date'] ?: null, $d['end_date'] ?: null,
             (int)($d['year'] ?? date('Y')), $id]);
        log_activity('Updated project', 'projects', $id);
        json_ok(['updated' => true]);
    }
    if ($m === 'DELETE' && $id) {
        DB::run('DELETE FROM projects WHERE id=?', [$id]);
        log_activity('Deleted project', 'projects', $id);
        json_ok(['deleted' => true]);
    }
    json_error('Method not allowed', 405);
}

// ══════════════════════════════════════════════════
// MEDIA
// ══════════════════════════════════════════════════
function handle_media(string $m, ?int $id, string $action): never {
    if ($m === 'GET') {
        $cat = $_GET['category'] ?? '';
        $where = ['1=1']; $params = [];
        if ($cat) { $where[] = 'category=?'; $params[] = $cat; }
        json_ok(DB::all('SELECT * FROM media WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC', $params));
    }
    require_login();
    if ($m === 'POST') {
        if (empty($_FILES['file'])) json_error('No file uploaded');
        $up = upload_file($_FILES['file'], MEDIA_PATH, ALLOWED_MEDIA_TYPES, MAX_MEDIA_SIZE);
        if (!$up['ok']) json_error($up['msg']);
        $type    = (strpos($up['mime'], 'video/') === 0) ? 'video' : 'image';
        $relPath = 'uploads/media/' . $up['name'];
        $newId   = DB::run(
            'INSERT INTO media (caption,category,file_path,file_name,file_type,alt_text,uploaded_by) VALUES (?,?,?,?,?,?,?)',
            [$_POST['caption'] ?? '',
             $_POST['category'] ?? 'Other',
             $relPath,
             $up['name'],
             $type,
             $_POST['alt_text'] ?? $_POST['caption'] ?? '',
             $_SESSION['admin_id']]
        );
        log_activity('Uploaded media','media',$newId);
        json_ok(['id'=>$newId,'path'=>$relPath],201);
    }
    if ($m === 'DELETE' && $id) {
        $row = DB::one('SELECT file_path FROM media WHERE id=?', [$id]);
        if ($row) { $f = SITE_ROOT . '/' . $row['file_path']; if (file_exists($f)) unlink($f); }
        DB::run('DELETE FROM media WHERE id=?', [$id]);
        log_activity('Deleted media', 'media', $id);
        json_ok(['deleted' => true]);
    }
    json_error('Method not allowed', 405);
}

// ══════════════════════════════════════════════════
// ASSEMBLY MEMBERS
// ══════════════════════════════════════════════════
function handle_members(string $m, ?int $id): never {
    if ($m === 'GET') {
        $exec = isset($_GET['executive']) ? (int)$_GET['executive'] : null;
        $where = ['1=1']; $p = [];
        if ($exec !== null) { $where[] = 'is_executive=?'; $p[] = $exec; }
        json_ok(DB::all('SELECT * FROM assembly_members WHERE ' . implode(' AND ', $where) . ' ORDER BY is_executive DESC, sort_order ASC', $p));
    }
    require_login();
    if ($m === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $photo = '';
        if (!empty($_FILES['photo'])) {
            $up = upload_file($_FILES['photo'], AVATAR_PATH, ['image/jpeg','image/png','image/webp','image/gif'], 5*1024*1024);
            if ($up['ok']) $photo = 'uploads/avatars/' . $up['name'];
            else error_log('Avatar upload failed: '.$up['msg']);
        }
        $newId = DB::run('INSERT INTO assembly_members (name,title,role,electoral_area,photo,phone,email,is_executive,sort_order) VALUES (?,?,?,?,?,?,?,?,?)',
            [$d['name'] ?? '', $d['title'] ?? 'Hon.', $d['role'] ?? '', $d['electoral_area'] ?? '',
             $photo ?: ($d['photo'] ?? ''), $d['phone'] ?? '', $d['email'] ?? '',
             (int)($d['is_executive'] ?? 0), (int)($d['sort_order'] ?? 99)]);
        json_ok(['id' => $newId], 201);
    }
    if ($m === 'DELETE' && $id) {
        DB::run('DELETE FROM assembly_members WHERE id=?', [$id]);
        json_ok(['deleted' => true]);
    }
    json_error('Method not allowed', 405);
}

// ══════════════════════════════════════════════════
// DEPARTMENTS
// ══════════════════════════════════════════════════
function handle_departments(string $m, ?int $id): never {
    if ($m === 'GET') {
        // Public gets only active; admin gets all
        $where = is_logged_in() ? '1=1' : 'is_active=1';
        json_ok(DB::all("SELECT * FROM departments WHERE $where ORDER BY sort_order ASC"));
    }
    require_login();
    if ($m === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        if (empty($d['name'])) json_error('Name required');
        $newId = DB::run('INSERT INTO departments (name,description,head_name,phone,email,icon,sort_order,is_active) VALUES (?,?,?,?,?,?,?,?)',
            [$d['name'],$d['description']??'',$d['head_name']??'',$d['phone']??'',$d['email']??'',$d['icon']??'🏛️',(int)($d['sort_order']??99),(int)($d['is_active']??1)]);
        log_activity('Added department','departments',$newId,$d['name']);
        json_ok(['id'=>$newId],201);
    }
    if ($m === 'PUT' && $id) {
        $d = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        DB::run('UPDATE departments SET name=?,description=?,head_name=?,phone=?,email=?,icon=?,sort_order=?,is_active=? WHERE id=?',
            [$d['name']??'',$d['description']??'',$d['head_name']??'',$d['phone']??'',$d['email']??'',$d['icon']??'🏛️',(int)($d['sort_order']??99),(int)($d['is_active']??1),$id]);
        log_activity('Updated department','departments',$id);
        json_ok(['updated'=>true]);
    }
    if ($m === 'DELETE' && $id) {
        DB::run('DELETE FROM departments WHERE id=?',[$id]);
        log_activity('Deleted department','departments',$id);
        json_ok(['deleted'=>true]);
    }
    json_error('Method not allowed',405);
}

// ══════════════════════════════════════════════════
// CONTACT FORM (public)
// ══════════════════════════════════════════════════
function handle_contact(string $m): never {
    if ($m === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        if (empty($d['name']) || empty($d['message'])) json_error('Name and message are required');
        // simple rate limit: max 3 per IP per hour
        $count = DB::count('SELECT COUNT(*) FROM contact_messages WHERE ip_address=? AND created_at > DATE_SUB(NOW(),INTERVAL 1 HOUR)',
            [$_SERVER['REMOTE_ADDR'] ?? '']);
        if ($count >= 3) json_error('Too many submissions. Please try again later.', 429);
        DB::run('INSERT INTO contact_messages (name,email,phone,subject,message,ip_address) VALUES (?,?,?,?,?,?)',
            [$d['name'], $d['email'] ?? '', $d['phone'] ?? '', $d['subject'] ?? 'General',
             $d['message'], $_SERVER['REMOTE_ADDR'] ?? '']);
        json_ok(['sent' => true], 201);
    }
    json_error('Method not allowed', 405);
}

// ══════════════════════════════════════════════════
// MESSAGES (admin)
// ══════════════════════════════════════════════════
function handle_messages(string $m, ?int $id, string $action): never {
    require_login();
    if ($m === 'GET') {
        $status = $_GET['status'] ?? '';
        $where  = ['1=1']; $p = [];
        if ($status) { $where[] = 'status=?'; $p[] = $status; }
        json_ok(DB::all('SELECT * FROM contact_messages WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC LIMIT 100', $p));
    }
    if ($m === 'PUT' && $id) {
        $d = json_decode(file_get_contents('php://input'), true) ?? [];
        DB::run('UPDATE contact_messages SET status=? WHERE id=?', [$d['status'] ?? 'read', $id]);
        json_ok(['updated' => true]);
    }
    if ($m === 'DELETE' && $id) {
        DB::run('DELETE FROM contact_messages WHERE id=?', [$id]);
        json_ok(['deleted' => true]);
    }
    json_error('Method not allowed', 405);
}

// ══════════════════════════════════════════════════
// SETTINGS
// ══════════════════════════════════════════════════
function handle_settings(string $m): never {
    if ($m === 'GET') {
        $rows = DB::all('SELECT setting_key, setting_value FROM site_settings');
        $out  = [];
        foreach ($rows as $r) $out[$r['setting_key']] = $r['setting_value'];
        json_ok($out);
    }
    require_login(); // all logged-in admins can update settings
    if ($m === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        if (empty($d)) json_error('No data received');
        foreach ($d as $k => $v) {
            $k = preg_replace('/[^a-z0-9_]/', '', $k);
            if ($k) set_setting($k, (string)$v);
        }
        log_activity('Updated site settings');
        json_ok(['saved' => true]);
    }
    json_error('Method not allowed', 405);
}

// ══════════════════════════════════════════════════
// STATS (dashboard counts)
// ══════════════════════════════════════════════════
function handle_stats(string $m): never {
    require_login();
    json_ok([
        'documents'    => DB::count('SELECT COUNT(*) FROM documents WHERE status="published"'),
        'news'         => DB::count('SELECT COUNT(*) FROM news WHERE status="published"'),
        'media'        => DB::count('SELECT COUNT(*) FROM media'),
        'projects'     => DB::count('SELECT COUNT(*) FROM projects'),
        'messages_new' => DB::count('SELECT COUNT(*) FROM contact_messages WHERE status="new"'),
        'total_downloads' => DB::count('SELECT COUNT(*) FROM download_log'),
        'recent_news'  => DB::all('SELECT id,title,category,published_at FROM news ORDER BY created_at DESC LIMIT 5'),
        'recent_docs'  => DB::all('SELECT id,title,category,created_at FROM documents ORDER BY created_at DESC LIMIT 5'),
        'recent_msgs'  => DB::all('SELECT id,name,subject,created_at FROM contact_messages ORDER BY created_at DESC LIMIT 5'),
    ]);
}

// ══════════════════════════════════════════════════
// AUTH
// ══════════════════════════════════════════════════
function handle_auth(string $m, string $action): never {
    if ($action === 'login' && $m === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $user = DB::one('SELECT * FROM admin_users WHERE email=? AND is_active=1', [$d['email'] ?? '']);
        if (!$user || !password_verify($d['password'] ?? '', $user['password'])) {
            json_error('Invalid email or password', 401);
        }
        start_session(); session_regenerate_id(true);
        $_SESSION['admin_id']   = $user['id'];
        $_SESSION['admin_name'] = $user['name'];
        $_SESSION['admin_role'] = $user['role'];
        DB::run('UPDATE admin_users SET last_login=NOW() WHERE id=?', [$user['id']]);
        log_activity('Logged in');
        json_ok(['name' => $user['name'], 'role' => $user['role']]);
    }
    if ($action === 'logout' && $m === 'POST') {
        start_session(); session_destroy();
        json_ok(['logged_out' => true]);
    }
    if ($action === 'me' && $m === 'GET') {
        require_login();
        json_ok(current_user());
    }
    if ($action === 'change-password' && $m === 'POST') {
        require_login();
        $d    = json_decode(file_get_contents('php://input'), true) ?? [];
        $user = DB::one('SELECT password FROM admin_users WHERE id=?', [$_SESSION['admin_id']]);
        if (!password_verify($d['current'] ?? '', $user['password'])) json_error('Current password incorrect');
        if (strlen($d['new'] ?? '') < 8) json_error('New password must be at least 8 characters');
        $hash = password_hash($d['new'], PASSWORD_BCRYPT, ['cost' => 12]);
        DB::run('UPDATE admin_users SET password=? WHERE id=?', [$hash, $_SESSION['admin_id']]);
        log_activity('Changed password');
        json_ok(['changed' => true]);
    }
    json_error('Unknown auth action', 404);
}

// ══════════════════════════════════════════════════
// USERS (superadmin only)
// ══════════════════════════════════════════════════
function handle_users(string $m, ?int $id): never {
    require_role('superadmin');
    if ($m === 'GET') json_ok(DB::all('SELECT id,name,email,role,department,last_login,is_active,created_at FROM admin_users ORDER BY id'));
    if ($m === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        if (empty($d['email']) || empty($d['password'])) json_error('Email and password required');
        $hash  = password_hash($d['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        $newId = DB::run('INSERT INTO admin_users (name,email,password,role,department) VALUES (?,?,?,?,?)',
            [$d['name'] ?? '', $d['email'], $hash, $d['role'] ?? 'editor', $d['department'] ?? '']);
        log_activity('Created user', 'users', $newId);
        json_ok(['id' => $newId], 201);
    }
    if ($m === 'PUT' && $id) {
        $d = json_decode(file_get_contents('php://input'), true) ?? [];
        DB::run('UPDATE admin_users SET name=?,role=?,department=?,is_active=? WHERE id=?',
            [$d['name'] ?? '', $d['role'] ?? 'editor', $d['department'] ?? '', (int)($d['is_active'] ?? 1), $id]);
        json_ok(['updated' => true]);
    }
    if ($m === 'DELETE' && $id) {
        if ($id === ($_SESSION['admin_id'] ?? 0)) json_error('Cannot delete your own account');
        DB::run('DELETE FROM admin_users WHERE id=?', [$id]);
        json_ok(['deleted' => true]);
    }
    json_error('Method not allowed', 405);
}

// ══════════════════════════════════════════════════
// ACTIVITY LOG
// ══════════════════════════════════════════════════
function handle_activity(string $m): never {
    require_login();
    json_ok(DB::all('SELECT a.*,u.name as user_name FROM activity_log a
                     LEFT JOIN admin_users u ON u.id=a.user_id
                     ORDER BY a.created_at DESC LIMIT 50'));
}

// ══════════════════════════════════════════════════
// CAROUSEL (homepage slides)
// ══════════════════════════════════════════════════
function handle_carousel(string $m, ?int $id, string $action): never {
    if ($m === 'GET') {
        json_ok(DB::all('SELECT * FROM carousel_slides ORDER BY sort_order,id'));
    }
    require_login();
    if ($m === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        if (empty($d['image_path'])) json_error('Image path required');
        $newId = DB::run('INSERT INTO carousel_slides (caption,description,image_path,sort_order,is_active) VALUES (?,?,?,?,?)',
            [$d['caption']??'',$d['description']??'',$d['image_path'],(int)($d['sort_order']??99),(int)($d['is_active']??1)]);
        log_activity('Added carousel slide','carousel',$newId);
        json_ok(['id'=>$newId],201);
    }
    if ($m === 'PUT' && $id) {
        $d = json_decode(file_get_contents('php://input'), true) ?? [];
        DB::run('UPDATE carousel_slides SET caption=?,description=?,sort_order=?,is_active=? WHERE id=?',
            [$d['caption']??'',$d['description']??'',(int)($d['sort_order']??99),(int)($d['is_active']??1),$id]);
        json_ok(['updated'=>true]);
    }
    if ($m === 'DELETE' && $id) {
        DB::run('DELETE FROM carousel_slides WHERE id=?',[$id]);
        log_activity('Deleted carousel slide','carousel',$id);
        json_ok(['deleted'=>true]);
    }
    json_error('Method not allowed',405);
}

// ══════════════════════════════════════════════════
// PAGE CONTENT (editable text blocks)
// ══════════════════════════════════════════════════
function handle_page_content(string $m, ?int $id, string $action): never {
    if ($m === 'GET') {
        $rows = DB::all('SELECT page_key,content FROM page_content');
        $out = [];
        foreach ($rows as $r) $out[$r['page_key']] = $r['content'];
        json_ok($out);
    }
    require_login();
    if ($m === 'POST') {
        $d = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($d)) {
            // Try raw POST
            $d = $_POST;
        }
        if (empty($d)) json_error('No data received - check Content-Type header');
        $saved = 0;
        foreach ($d as $key => $val) {
            $key = preg_replace('/[^a-z0-9_]/', '', (string)$key);
            if (!$key) continue;
            DB::run('INSERT INTO page_content (page_key,content) VALUES (?,?) ON DUPLICATE KEY UPDATE content=VALUES(content)',
                [$key, (string)$val]);
            $saved++;
        }
        log_activity('Updated page content', 'page_content', 0, "$saved keys updated");
        json_ok(['saved'=>true, 'count'=>$saved]);
    }
    json_error('Method not allowed', 405);
}
