<?php
require_once dirname(__DIR__, 2) . '/functions.php';
require_login();
$user = current_user();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$BP = BASE_PATH;
$newMsgs = DB::count("SELECT COUNT(*) FROM contact_messages WHERE status='new'");
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=5">
<title><?= h($adminPageTitle ?? 'Admin') ?> — Wa East CMS</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{
  --green:#1a5c2e;--green-mid:#2d8b4a;--green-light:#4ead6b;
  --gold:#c89a2f;--gold-light:#e8b84b;
  --dark:#0d1f11;--mid:#1e3a22;
  --white:#fff;--card:#f4f9f5;
  --text:#1a2e1d;--muted:#5a7260;--border:#d4e4d7;
  --red:#c0392b;--blue:#2980b9;--purple:#8e44ad;
  --sw:250px;--top:60px;
  --r:12px;--r-sm:8px;
  --shadow:0 4px 16px rgba(0,0,0,.07);
  --shadow-lg:0 12px 40px rgba(0,0,0,.12);
  --tr:all .2s ease;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'DM Sans',sans-serif;background:#eef2ee;color:var(--text);min-height:100vh;display:flex;overflow-x:hidden}
img{max-width:100%;height:auto}
button{font-family:inherit;cursor:pointer}

/* SIDEBAR */
.sidebar{width:var(--sw);flex-shrink:0;background:var(--dark);position:fixed;top:0;left:0;bottom:0;z-index:200;display:flex;flex-direction:column;transition:transform .3s ease;overflow-y:auto}
.sb-logo{padding:18px 18px 14px;border-bottom:1px solid rgba(255,255,255,.07)}
.sb-logo .badge{width:38px;height:38px;background:linear-gradient(135deg,var(--gold),var(--gold-light));border-radius:9px;display:inline-flex;align-items:center;justify-content:center;font-size:1.1rem;margin-bottom:8px}
.sb-logo strong{display:block;color:#fff;font-family:'Playfair Display',serif;font-size:.9rem;line-height:1.3}
.sb-logo span{color:rgba(255,255,255,.35);font-size:.68rem}
.sb-section{padding:12px 14px 4px;color:rgba(255,255,255,.28);font-size:.62rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase}
.nav-item{display:flex;align-items:center;gap:9px;padding:10px 16px;margin:1px 8px;border-radius:var(--r-sm);color:rgba(255,255,255,.58);font-size:.84rem;font-weight:500;cursor:pointer;text-decoration:none;border:none;background:none;width:calc(100%-16px);font-family:inherit;transition:var(--tr)}
.nav-item:hover{color:#fff;background:rgba(255,255,255,.07)}
.nav-item.active{color:#fff;background:rgba(200,154,47,.18);border-right:3px solid var(--gold)}
.nav-item .icon{width:20px;text-align:center;font-size:.95rem;flex-shrink:0}
.nav-item .badge-count{margin-left:auto;background:var(--red);color:#fff;font-size:.65rem;font-weight:700;padding:2px 6px;border-radius:50px;min-width:18px;text-align:center}
.sb-footer{margin-top:auto;padding:14px;border-top:1px solid rgba(255,255,255,.07)}
.user-chip{display:flex;align-items:center;gap:9px;padding:9px 11px;background:rgba(255,255,255,.06);border-radius:var(--r-sm)}
.user-chip .av{width:32px;height:32px;border-radius:50%;background:var(--green-mid);display:flex;align-items:center;justify-content:center;font-size:.85rem;color:#fff;flex-shrink:0;overflow:hidden}
.user-chip .av img{width:100%;height:100%;object-fit:cover}
.user-chip strong{display:block;color:#fff;font-size:.8rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.user-chip span{color:rgba(255,255,255,.38);font-size:.68rem}
.sb-actions{display:flex;gap:7px;margin-top:9px}
.sb-btn{flex:1;text-align:center;padding:7px;background:rgba(255,255,255,.07);border-radius:7px;color:rgba(255,255,255,.45);font-size:.72rem;text-decoration:none;transition:var(--tr)}
.sb-btn:hover{background:rgba(255,255,255,.12);color:#fff}
.sb-btn.danger{background:rgba(192,57,43,.15);color:rgba(255,100,80,.75)}
.sb-btn.danger:hover{background:var(--red);color:#fff}
.sb-close-btn{display:none;position:absolute;top:14px;right:12px;background:rgba(255,255,255,.1);border:none;color:#fff;width:34px;height:34px;border-radius:50%;font-size:1rem;cursor:pointer;align-items:center;justify-content:center}

/* MAIN */
.main-wrap{margin-left:var(--sw);flex:1;display:flex;flex-direction:column;min-height:100vh}
.topbar{background:var(--white);border-bottom:1px solid var(--border);height:var(--top);padding:0 24px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;gap:12px}
.topbar h1{font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--dark);white-space:nowrap}
.topbar-left{display:flex;align-items:center;gap:12px}
.topbar-right{display:flex;align-items:center;gap:9px}
.ham-btn{display:none;border:none;background:none;cursor:pointer;padding:4px;flex-shrink:0}
.ham-btn span{display:block;width:20px;height:2px;background:var(--text);margin:4px 0;border-radius:2px}
.overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:199;backdrop-filter:blur(2px)}
.overlay.show{display:block}
.content{padding:24px;flex:1}
@media(min-width:1200px){.content{padding:28px 32px}}

/* TOPBAR BUTTONS */
.t-btn{padding:7px 16px;border-radius:var(--r-sm);border:1.5px solid var(--border);background:transparent;font-size:.8rem;font-weight:600;cursor:pointer;font-family:inherit;color:var(--text);transition:var(--tr);text-decoration:none;display:inline-flex;align-items:center;gap:6px;white-space:nowrap}
.t-btn:hover{border-color:var(--green);color:var(--green)}
.t-btn.primary{background:var(--green);color:#fff;border-color:var(--green)}
.t-btn.primary:hover{background:var(--green-mid)}
.t-btn.gold{background:var(--gold);color:var(--dark);border-color:var(--gold)}
.t-btn.gold:hover{background:var(--gold-light)}

/* STAT CARDS */
.stat-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:14px;margin-bottom:22px}
@media(min-width:640px){.stat-grid{grid-template-columns:repeat(4,1fr)}}
.stat-card{background:var(--white);border-radius:var(--r);padding:18px 20px;border-left:4px solid var(--green);box-shadow:var(--shadow)}
.stat-card:nth-child(2){border-color:var(--gold)}
.stat-card:nth-child(3){border-color:var(--blue)}
.stat-card:nth-child(4){border-color:var(--purple)}
.stat-card .val{font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:var(--dark);line-height:1}
.stat-card .key{color:var(--muted);font-size:.76rem;margin-top:5px}

/* PANEL */
.panel{background:var(--white);border-radius:var(--r);padding:22px;margin-bottom:20px;box-shadow:var(--shadow)}
.panel-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;padding-bottom:14px;border-bottom:1px solid var(--border);gap:12px;flex-wrap:wrap}
.panel-header h2{font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--dark)}

/* TABLE */
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;border-collapse:collapse;font-size:.83rem;min-width:500px}
thead th{background:var(--card);padding:10px 14px;text-align:left;font-weight:700;color:var(--muted);font-size:.71rem;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap}
tbody td{padding:12px 14px;border-bottom:1px solid var(--border);color:var(--text);vertical-align:middle}
tbody tr:last-child td{border-bottom:none}
tbody tr:hover td{background:#f8fdf8}

/* BADGES */
.badge{display:inline-block;padding:3px 9px;border-radius:50px;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.03em}
.badge-green{background:rgba(26,92,46,.1);color:var(--green)}
.badge-gold{background:rgba(200,154,47,.12);color:#8a6010}
.badge-gray{background:rgba(100,100,100,.1);color:#555}
.badge-red{background:rgba(192,57,43,.1);color:var(--red)}
.badge-blue{background:rgba(41,128,185,.1);color:#1a5f8a}

/* ACTION BUTTONS */
.act{padding:5px 11px;border-radius:6px;font-size:.74rem;font-weight:600;border:none;cursor:pointer;transition:var(--tr);font-family:inherit;white-space:nowrap}
.act-edit{background:rgba(26,92,46,.1);color:var(--green)}
.act-edit:hover{background:var(--green);color:#fff}
.act-del{background:rgba(192,57,43,.1);color:var(--red)}
.act-del:hover{background:var(--red);color:#fff}
.act-view{background:rgba(41,128,185,.1);color:var(--blue)}
.act-view:hover{background:var(--blue);color:#fff}
.act-gold{background:rgba(200,154,47,.12);color:#8a6010}
.act-gold:hover{background:var(--gold);color:var(--dark)}
.acts{display:flex;gap:5px;flex-wrap:wrap}

/* FORMS */
.form-grid{display:grid;grid-template-columns:1fr;gap:0}
@media(min-width:640px){.form-grid{grid-template-columns:1fr 1fr;gap:16px}}
.form-group{margin-bottom:16px}
.form-group.full{grid-column:1/-1}
.form-group label{display:block;font-size:.8rem;font-weight:600;color:var(--dark);margin-bottom:6px}
.form-group input,.form-group textarea,.form-group select{width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:var(--r-sm);font-family:'DM Sans',sans-serif;font-size:.9rem;color:var(--text);background:var(--white);transition:border-color .2s;-webkit-appearance:none}
.form-group input:focus,.form-group textarea:focus,.form-group select:focus{outline:none;border-color:var(--green-mid)}
.form-group textarea{height:120px;resize:vertical}
.form-group textarea.tall{height:300px}

/* UPLOAD ZONE */
.upload-zone{border:2px dashed var(--border);border-radius:var(--r);padding:32px 20px;text-align:center;cursor:pointer;transition:var(--tr);background:var(--card)}
.upload-zone:hover,.upload-zone.drag{border-color:var(--green);background:rgba(26,92,46,.04)}
.upload-zone .uz-icon{font-size:2rem;margin-bottom:10px}
.upload-zone p{color:var(--muted);font-size:.84rem}
.upload-zone strong{color:var(--green)}
.file-prev{background:var(--card);border-radius:var(--r-sm);padding:12px 16px;margin-top:12px;display:flex;align-items:center;gap:10px}
.file-prev .fp-icon{font-size:1.3rem}
.file-prev .fp-name{font-weight:600;font-size:.86rem;color:var(--dark)}
.file-prev .fp-size{font-size:.75rem;color:var(--muted)}

/* ALERTS */
.alert{padding:11px 16px;border-radius:var(--r-sm);font-size:.86rem;margin-bottom:14px}
.alert-ok{background:rgba(26,92,46,.1);color:var(--green);border:1px solid rgba(26,92,46,.2)}
.alert-err{background:rgba(192,57,43,.07);color:var(--red);border:1px solid rgba(192,57,43,.2)}

/* TOAST */
#toast{position:fixed;bottom:20px;right:20px;z-index:9999;background:var(--dark);color:#fff;padding:12px 18px;border-radius:var(--r-sm);font-size:.84rem;font-weight:500;box-shadow:0 8px 28px rgba(0,0,0,.25);transform:translateY(120px);opacity:0;transition:all .4s cubic-bezier(.34,1.56,.64,1);max-width:300px}
#toast.show{transform:translateY(0);opacity:1}
#toast.ok{border-left:4px solid var(--green-light)}
#toast.err{border-left:4px solid var(--red)}

/* RESPONSIVE */
@media(max-width:900px){
  .sidebar{transform:translateX(-100%)}
  .sidebar.open{transform:translateX(0)}
  .sb-close-btn{display:flex}
  .main-wrap{margin-left:0}
  .ham-btn{display:block}
  .topbar{padding:0 16px}
  .content{padding:16px}
  .stat-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:480px){
  .stat-grid{grid-template-columns:1fr 1fr}
  .stat-card .val{font-size:1.5rem}
  .panel{padding:16px}
}
</style>
</head>
<body>
<div class="overlay" id="overlay" onclick="closeSB()"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <button class="sb-close-btn" onclick="closeSB()">✕</button>
  <div class="sb-logo">
    <?php $adminLogo = get_setting('logo_path',''); ?>
    <?php if($adminLogo): ?>
    <img src="<?= $BP ?>/<?= h($adminLogo) ?>" alt="Logo"
         style="height:42px;width:auto;max-width:180px;border-radius:8px;margin-bottom:10px;display:block;"
         onerror="this.style.display='none';document.getElementById('sb-fallback-badge').style.display='flex'">
    <div id="sb-fallback-badge" class="badge" style="display:none;">🏛️</div>
    <?php else: ?>
    <div class="badge">🏛️</div>
    <?php endif; ?>
    <strong>Wa East District CMS</strong>
    <span>Content Management System</span>
  </div>

  <div class="sb-section">Dashboard</div>
  <a href="<?= $BP ?>/admin/index.php" class="nav-item <?= $currentPage==='index'?'active':'' ?>"><span class="icon">📊</span> Dashboard</a>

  <div class="sb-section">Content</div>
  <a href="<?= $BP ?>/admin/news.php" class="nav-item <?= $currentPage==='news'?'active':'' ?>"><span class="icon">📰</span> News & Articles</a>
  <a href="<?= $BP ?>/admin/documents.php" class="nav-item <?= $currentPage==='documents'?'active':'' ?>"><span class="icon">📄</span> Documents</a>
  <a href="<?= $BP ?>/admin/media.php" class="nav-item <?= $currentPage==='media'?'active':'' ?>"><span class="icon">🖼️</span> Media Gallery</a>
  <a href="<?= $BP ?>/admin/carousel.php" class="nav-item <?= $currentPage==='carousel'?'active':'' ?>"><span class="icon">🎠</span> Homepage Carousel</a>
  <a href="<?= $BP ?>/admin/projects.php" class="nav-item <?= $currentPage==='projects'?'active':'' ?>"><span class="icon">🏗️</span> Projects</a>

  <div class="sb-section">People</div>
  <a href="<?= $BP ?>/admin/members.php" class="nav-item <?= $currentPage==='members'?'active':'' ?>"><span class="icon">👥</span> Assembly Members</a>
  <a href="<?= $BP ?>/admin/departments.php" class="nav-item <?= $currentPage==='departments'?'active':'' ?>"><span class="icon">🏢</span> Departments</a>

  <div class="sb-section">Edit Content</div>
  <a href="<?= $BP ?>/admin/page_content.php" class="nav-item <?= $currentPage==='page_content'?'active':'' ?>"><span class="icon">✏️</span> Edit Page Text</a>

  <div class="sb-section">Inbox</div>
  <a href="<?= $BP ?>/admin/messages.php" class="nav-item <?= $currentPage==='messages'?'active':'' ?>">
    <span class="icon">💬</span> Messages
    <?php if($newMsgs): ?><span class="badge-count"><?= $newMsgs ?></span><?php endif; ?>
  </a>

  <?php if(($user['role']??'')!=='viewer'): ?>
  <div class="sb-section">System</div>
  <a href="<?= $BP ?>/admin/users.php" class="nav-item <?= $currentPage==='users'?'active':'' ?>"><span class="icon">🔑</span> Admin Users</a>
  <a href="<?= $BP ?>/admin/settings.php" class="nav-item <?= $currentPage==='settings'?'active':'' ?>"><span class="icon">⚙️</span> Site Settings</a>
  <?php endif; ?>

  <div class="sb-footer">
    <div class="user-chip">
      <div class="av">
        <?php if(!empty($user['avatar'])): ?><img src="<?= $BP ?>/<?= h($user['avatar']) ?>" alt=""><?php else: ?><?= mb_strtoupper(mb_substr($user['name']??'A',0,1)) ?><?php endif; ?>
      </div>
      <div style="min-width:0;flex:1;">
        <strong><?= h($user['name']??'Admin') ?></strong>
        <span><?= h(ucfirst($user['role']??'')) ?></span>
      </div>
    </div>
    <div class="sb-actions">
      <a href="<?= $BP ?>/" target="_blank" class="sb-btn">↗ View Site</a>
      <a href="<?= $BP ?>/admin/logout.php" class="sb-btn danger">Sign Out</a>
    </div>
  </div>
</aside>

<!-- MAIN -->
<div class="main-wrap">
  <header class="topbar">
    <div class="topbar-left">
      <button class="ham-btn" onclick="openSB()"><span></span><span></span><span></span></button>
      <h1><?= h($adminPageTitle ?? 'Dashboard') ?></h1>
    </div>
    <div class="topbar-right">
      <a href="<?= $BP ?>/" target="_blank" class="t-btn">↗ View Site</a>
      <?php if(!empty($topbarAction)) echo $topbarAction; ?>
    </div>
  </header>
  <div class="content">
<div id="toast"></div>
<script>
const BP='<?= BASE_PATH ?>';
const basePath=BP;
function openSB(){document.getElementById('sidebar').classList.add('open');document.getElementById('overlay').classList.add('show');document.body.style.overflow='hidden'}
function closeSB(){document.getElementById('sidebar').classList.remove('open');document.getElementById('overlay').classList.remove('show');document.body.style.overflow=''}
function toast(msg,type='ok'){
  const t=document.getElementById('toast');
  t.textContent=msg;t.className='show '+type;
  setTimeout(()=>t.className='',4000);
}
async function api(method,url,body=null,isForm=false){
  const opts={method,headers:{}};
  if(body){
    if(isForm){opts.body=body;}
    else{opts.headers['Content-Type']='application/json';opts.body=JSON.stringify(body);}
  }
  try{
    const r=await fetch(url,opts);
    const ct=r.headers.get('content-type')||'';
    if(!ct.includes('application/json')){
      const txt=await r.text();
      return{success:false,error:'Server error: '+txt.substring(0,200)};
    }
    const data=await r.json();
    return data;
  }catch(e){return{success:false,error:'Network error: '+e.message};}
}
async function confirm2(msg){return confirm(msg);}
</script>
