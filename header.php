<?php
require_once __DIR__ . '/functions.php';
$BP   = BASE_PATH;
$page = basename($_SERVER['PHP_SELF'],'.php');
$siteName = get_setting('site_name','Wa East District Assembly');
$fullTitle = ($pageTitle??'Home').' — '.$siteName;
$desc = $pageDesc ?? get_setting('about_short','');
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5">
<meta name="description" content="<?= h($desc) ?>">
<title><?= h($fullTitle) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
/* ═══════════════════════════════════════════════════
   MASTER STYLESHEET — Wa East District Assembly
   Responsive: 320px → 1440px+
   Breakpoints: xs:480  sm:640  md:768  lg:1024  xl:1280
═══════════════════════════════════════════════════ */
:root {
  --green:#1a5c2e; --green-mid:#2d8b4a; --green-light:#4ead6b;
  --gold:#c89a2f;  --gold-light:#e8b84b;
  --cream:#faf7f0; --white:#fff;
  --dark:#0d1f11;  --mid:#1e3a22;
  --text:#1a2e1d;  --muted:#5a7260;
  --border:#d4e4d7; --card:#f4f9f5; --red:#c0392b;
  --nav-h:64px;
  --r:14px; --r-sm:9px;
  --shadow:0 4px 20px rgba(0,0,0,.07);
  --shadow-lg:0 16px 48px rgba(0,0,0,.13);
  --tr:all .22s ease;
}

/* ── RESET ─────────────────────────────────── */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--text);
     line-height:1.6;overflow-x:hidden;min-width:320px}
img{max-width:100%;height:auto;display:block}
a{color:inherit;text-decoration:none}
button{font-family:inherit;cursor:pointer}

/* ── LAYOUT ────────────────────────────────── */
.container{width:100%;max-width:1400px;margin:0 auto;padding:0 16px}
@media(min-width:640px){.container{padding:0 24px}}
@media(min-width:1024px){.container{padding:0 40px}}

.section{padding:48px 0}
@media(min-width:768px){.section{padding:64px 0}}
@media(min-width:1024px){.section{padding:80px 0}}

/* ── TYPOGRAPHY ────────────────────────────── */
.section-title{font-family:'Playfair Display',serif;font-size:clamp(1.5rem,4vw,2.4rem);
                color:var(--dark);margin-bottom:10px;line-height:1.2}
.section-sub{color:var(--muted);font-size:clamp(.9rem,2vw,1rem);margin-bottom:32px}
@media(min-width:768px){.section-sub{margin-bottom:44px}}

/* ── STICKY FOOTER ─────────────────────────── */
.site-footer{margin-top:auto}
main,.page-content{flex:1}

/* ── NAVBAR ────────────────────────────────── */
.navbar{position:fixed;top:0;left:0;right:0;z-index:990;height:var(--nav-h);
        background:rgba(13,31,17,.97);backdrop-filter:blur(14px);
        border-bottom:1px solid rgba(200,154,47,.25)}
.nav-wrap{height:100%;max-width:1400px;margin:0 auto;padding:0 16px;
          display:flex;align-items:center;justify-content:space-between;gap:12px}
@media(min-width:640px){.nav-wrap{padding:0 24px}}
@media(min-width:1024px){.nav-wrap{padding:0 40px}}

.nav-logo{display:flex;align-items:center;gap:10px;flex-shrink:0}
.nav-logo-badge{width:38px;height:38px;border-radius:9px;flex-shrink:0;
                background:linear-gradient(135deg,var(--gold),var(--gold-light));
                display:flex;align-items:center;justify-content:center;font-size:1.2rem}
.nav-logo-text strong{display:block;color:#fff;font-family:'Playfair Display',serif;
                      font-size:.85rem;line-height:1.2;white-space:nowrap}
.nav-logo-text span{color:var(--gold-light);font-size:.65rem;opacity:.85;display:none}
@media(min-width:480px){.nav-logo-text span{display:block}}

.nav-links{list-style:none;display:none;align-items:center;gap:2px}
@media(min-width:1100px){.nav-links{display:flex}}
.nav-links a{color:rgba(255,255,255,.75);font-size:.78rem;font-weight:500;
             padding:7px 10px;border-radius:7px;transition:var(--tr);white-space:nowrap;display:block}
.nav-links a:hover,.nav-links a.active{color:#fff;background:rgba(200,154,47,.17)}
.nav-links .btn-admin{background:var(--gold);color:var(--dark)!important;
                      font-weight:700;padding:7px 14px;border-radius:7px}
.nav-links .btn-admin:hover{background:var(--gold-light)}

.hamburger{display:flex;flex-direction:column;gap:5px;background:none;border:none;
           padding:8px;cursor:pointer;flex-shrink:0}
@media(min-width:1100px){.hamburger{display:none}}
.hamburger span{width:22px;height:2px;background:#fff;border-radius:2px;
                transition:var(--tr);display:block}

/* ── MOBILE DRAWER ─────────────────────────── */
.mobile-drawer{
  position:fixed;top:0;right:-100%;width:min(300px,85vw);height:100vh;
  background:var(--dark);z-index:995;transition:right .3s ease;
  overflow-y:auto;padding:70px 0 32px;display:flex;flex-direction:column;
  box-shadow:-8px 0 32px rgba(0,0,0,.4)
}
.mobile-drawer.open{right:0}
.drawer-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);
                z-index:994;backdrop-filter:blur(2px)}
.drawer-overlay.show{display:block}
.drawer-close{position:absolute;top:14px;right:14px;background:rgba(255,255,255,.1);
              border:none;color:#fff;width:36px;height:36px;border-radius:50%;
              font-size:1.1rem;cursor:pointer;display:flex;align-items:center;justify-content:center}
.mobile-drawer a{color:rgba(255,255,255,.8);font-size:.95rem;font-weight:500;
                 padding:14px 24px;border-bottom:1px solid rgba(255,255,255,.06);
                 display:flex;align-items:center;gap:10px;transition:var(--tr)}
.mobile-drawer a:hover,.mobile-drawer a.active{color:var(--gold-light);background:rgba(200,154,47,.08)}
.mobile-drawer .m-admin{color:var(--gold-light)!important;font-weight:700;margin-top:8px}

/* ── PAGE BANNER ───────────────────────────── */
.page-banner{
  background:linear-gradient(140deg,var(--dark) 0%,var(--mid) 55%,var(--green) 100%);
  padding:clamp(90px,15vw,130px) 16px clamp(40px,6vw,64px);
  text-align:center;position:relative;overflow:hidden
}
.page-banner::before{content:'';position:absolute;inset:0;
  background:radial-gradient(ellipse at 70% 40%,rgba(200,154,47,.13) 0%,transparent 60%)}
.page-banner h1{font-family:'Playfair Display',serif;
                font-size:clamp(1.7rem,5vw,3rem);color:#fff;position:relative;line-height:1.2}
.page-banner p{color:rgba(255,255,255,.65);font-size:clamp(.85rem,2vw,1.05rem);
               margin-top:10px;position:relative}
.gold-bar{width:52px;height:4px;background:var(--gold);border-radius:2px;margin:14px auto 0}

/* ── BUTTONS ───────────────────────────────── */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;
     padding:11px 24px;border-radius:var(--r-sm);font-weight:600;font-size:.88rem;
     border:none;transition:var(--tr);font-family:inherit;white-space:nowrap;cursor:pointer}
.btn-primary{background:var(--gold);color:var(--dark)}
.btn-primary:hover{background:var(--gold-light);transform:translateY(-2px);
                   box-shadow:0 8px 24px rgba(200,154,47,.35)}
.btn-green{background:var(--green);color:#fff}
.btn-green:hover{background:var(--green-mid)}
.btn-outline{background:transparent;border:1.5px solid var(--border);color:var(--text)}
.btn-outline:hover{border-color:var(--green);color:var(--green)}
.btn-sm{padding:7px 14px;font-size:.78rem}
.btn-lg{padding:14px 36px;font-size:1rem}
.btn-download{background:var(--green);color:#fff;padding:9px 18px;
              border-radius:var(--r-sm);font-size:.82rem;font-weight:600;
              display:inline-flex;align-items:center;gap:6px;transition:var(--tr);
              white-space:nowrap;border:none;cursor:pointer}
.btn-download:hover{background:var(--green-mid)}

/* ── CARDS ─────────────────────────────────── */
.card{background:var(--white);border:1px solid var(--border);
      border-radius:var(--r);padding:24px;transition:var(--tr)}
@media(min-width:768px){.card{padding:32px}}
.card:hover{transform:translateY(-4px);box-shadow:var(--shadow-lg);border-color:var(--green-light)}
.card-icon{width:50px;height:50px;border-radius:13px;flex-shrink:0;
           background:linear-gradient(135deg,var(--green),var(--green-mid));
           display:flex;align-items:center;justify-content:center;
           font-size:1.3rem;margin-bottom:16px}
.card h3{font-family:'Playfair Display',serif;font-size:1.1rem;
         margin-bottom:8px;color:var(--dark);line-height:1.3}
.card p{color:var(--muted);font-size:.88rem;line-height:1.7}

/* ── GRID SYSTEM ───────────────────────────── */
.grid-1{display:grid;grid-template-columns:1fr;gap:16px}
.grid-2{display:grid;grid-template-columns:1fr;gap:16px}
.grid-3{display:grid;grid-template-columns:1fr;gap:16px}
.grid-4{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}
@media(min-width:480px){.grid-4{grid-template-columns:repeat(2,1fr)}}
@media(min-width:640px){
  .grid-2{grid-template-columns:repeat(2,1fr);gap:20px}
  .grid-3{grid-template-columns:repeat(2,1fr);gap:20px}
}
@media(min-width:768px){
  .grid-3{grid-template-columns:repeat(3,1fr);gap:24px}
  .grid-4{grid-template-columns:repeat(4,1fr);gap:16px}
}
@media(min-width:1024px){
  .grid-2{gap:28px}
  .grid-3{gap:28px}
}

.auto-grid{display:grid;gap:20px;
           grid-template-columns:repeat(auto-fill,minmax(min(100%,280px),1fr))}
@media(min-width:640px){.auto-grid{gap:24px}}

/* ── NEWS CARDS ────────────────────────────── */
.news-grid{display:grid;gap:20px;grid-template-columns:1fr}
@media(min-width:640px){.news-grid{grid-template-columns:repeat(2,1fr)}}
@media(min-width:1024px){.news-grid{grid-template-columns:repeat(3,1fr);gap:28px}}
.news-card{background:var(--white);border:1px solid var(--border);
           border-radius:var(--r);overflow:hidden;transition:var(--tr);display:block}
.news-card:hover{transform:translateY(-5px);box-shadow:var(--shadow-lg)}
.news-img{height:180px;background:linear-gradient(135deg,var(--green),var(--green-mid));
          overflow:hidden;display:flex;align-items:center;justify-content:center}
@media(min-width:768px){.news-img{height:200px}}
.news-img img{width:100%;height:100%;object-fit:cover}
.news-body{padding:18px}
@media(min-width:768px){.news-body{padding:22px}}
.news-tag{display:inline-block;background:rgba(26,92,46,.09);color:var(--green);
          border-radius:50px;padding:3px 11px;font-size:.7rem;font-weight:700;
          text-transform:uppercase;letter-spacing:.04em;margin-bottom:9px}
.news-title{font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;
            color:var(--dark);margin-bottom:7px;line-height:1.35}
@media(min-width:768px){.news-title{font-size:1.1rem}}
.news-date{color:var(--muted);font-size:.76rem}
.news-excerpt{color:var(--muted);font-size:.86rem;margin-top:7px;line-height:1.6}

/* ── PROFILE CARDS ─────────────────────────── */
.profile-grid{display:grid;gap:14px;
              grid-template-columns:repeat(2,1fr)}
@media(min-width:480px){.profile-grid{grid-template-columns:repeat(2,1fr)}}
@media(min-width:640px){.profile-grid{grid-template-columns:repeat(3,1fr)}}
@media(min-width:768px){.profile-grid{grid-template-columns:repeat(4,1fr)}}
@media(min-width:1024px){.profile-grid{grid-template-columns:repeat(5,1fr);gap:18px}}
.profile-card{background:var(--white);border:1px solid var(--border);
              border-radius:var(--r);padding:20px 14px;text-align:center;transition:var(--tr)}
.profile-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-lg)}
.profile-avatar{width:68px;height:68px;border-radius:50%;margin:0 auto 12px;overflow:hidden;
                background:linear-gradient(135deg,var(--green),var(--green-mid));
                display:flex;align-items:center;justify-content:center;font-size:1.6rem;color:#fff}
@media(min-width:768px){.profile-avatar{width:80px;height:80px}}
.profile-avatar img{width:100%;height:100%;object-fit:cover}
.profile-name{font-weight:700;font-size:.85rem;color:var(--dark);line-height:1.3}
.profile-role{color:var(--green);font-size:.72rem;font-weight:600;margin-top:4px}
.profile-area{color:var(--muted);font-size:.68rem;margin-top:3px}

/* ── DOC ROWS ──────────────────────────────── */
.doc-list{display:flex;flex-direction:column;gap:10px}
.doc-row{background:var(--white);border:1px solid var(--border);border-radius:var(--r-sm);
         padding:14px 16px;display:flex;align-items:center;gap:12px;transition:var(--tr);
         flex-wrap:wrap}
@media(min-width:640px){.doc-row{flex-wrap:nowrap;padding:16px 22px}}
.doc-row:hover{border-color:var(--green-light);box-shadow:var(--shadow)}
.doc-icon-box{width:40px;height:40px;border-radius:9px;flex-shrink:0;
              background:linear-gradient(135deg,#c0392b,#e74c3c);
              display:flex;align-items:center;justify-content:center;font-size:1rem;color:#fff}
.doc-meta{flex:1;min-width:0}
.doc-meta h4{font-size:.88rem;font-weight:600;color:var(--dark);
             white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.doc-meta p{font-size:.76rem;color:var(--muted);margin-top:2px}
.doc-size{font-family:'DM Mono',monospace;font-size:.72rem;color:var(--muted);
          white-space:nowrap;display:none}
@media(min-width:640px){.doc-size{display:block}}

/* ── GALLERY ───────────────────────────────── */
.gallery-grid{display:grid;gap:10px;grid-template-columns:repeat(2,1fr)}
@media(min-width:480px){.gallery-grid{grid-template-columns:repeat(2,1fr)}}
@media(min-width:640px){.gallery-grid{grid-template-columns:repeat(3,1fr);gap:12px}}
@media(min-width:1024px){.gallery-grid{grid-template-columns:repeat(4,1fr);gap:14px}}
.gallery-item{border-radius:var(--r-sm);overflow:hidden;aspect-ratio:4/3;
              position:relative;cursor:pointer;transition:var(--tr);background:var(--green)}
.gallery-item:hover{transform:scale(1.02)}
.gallery-item img,.gallery-item video{width:100%;height:100%;object-fit:cover;display:block}
.gallery-caption{position:absolute;bottom:0;left:0;right:0;
                 background:linear-gradient(transparent,rgba(13,31,17,.85));
                 padding:20px 10px 9px;color:#fff;font-size:.75rem;
                 opacity:0;transition:var(--tr)}
.gallery-item:hover .gallery-caption{opacity:1}

/* ── STATS BANNER ──────────────────────────── */
.stats-banner{background:linear-gradient(135deg,var(--dark),var(--mid));padding:48px 0}
@media(min-width:768px){.stats-banner{padding:64px 0}}
.stats-row{display:grid;gap:28px;grid-template-columns:repeat(2,1fr);text-align:center}
@media(min-width:640px){.stats-row{grid-template-columns:repeat(3,1fr)}}
@media(min-width:1024px){.stats-row{grid-template-columns:repeat(5,1fr);gap:40px}}
.stat-num{font-family:'Playfair Display',serif;font-size:clamp(2rem,5vw,3rem);
          font-weight:700;color:var(--gold-light)}
.stat-lbl{color:rgba(255,255,255,.6);font-size:.82rem;margin-top:5px}

/* ── QUICK LINKS ───────────────────────────── */
.ql-grid{display:grid;gap:10px;grid-template-columns:repeat(3,1fr)}
@media(min-width:480px){.ql-grid{grid-template-columns:repeat(4,1fr)}}
@media(min-width:768px){.ql-grid{grid-template-columns:repeat(8,1fr)}}
.ql-item{background:var(--card);border:1px solid var(--border);border-radius:13px;
         padding:18px 10px;text-align:center;cursor:pointer;transition:var(--tr)}
.ql-item:hover{background:var(--green);border-color:var(--green);
               transform:translateY(-3px);box-shadow:0 10px 28px rgba(26,92,46,.2)}
.ql-item:hover .ql-icon,.ql-item:hover .ql-label{color:#fff}
.ql-icon{font-size:1.5rem;display:block;margin-bottom:7px}
@media(min-width:640px){.ql-icon{font-size:1.8rem}}
.ql-label{font-size:.68rem;font-weight:600;color:var(--text);line-height:1.2}
@media(min-width:640px){.ql-label{font-size:.76rem}}

/* ── FORMS ─────────────────────────────────── */
.form-group{margin-bottom:16px}
.form-group label{display:block;font-size:.83rem;font-weight:600;color:var(--dark);margin-bottom:7px}
.form-group input,.form-group textarea,.form-group select{
  width:100%;padding:11px 14px;border:1.5px solid var(--border);border-radius:var(--r-sm);
  font-family:'DM Sans',sans-serif;font-size:.93rem;color:var(--text);background:var(--white);
  transition:border-color .2s;-webkit-appearance:none}
.form-group input:focus,.form-group textarea:focus,.form-group select:focus{
  outline:none;border-color:var(--green-mid)}
.form-group textarea{height:130px;resize:vertical}
.form-2col{display:grid;grid-template-columns:1fr;gap:0}
@media(min-width:640px){.form-2col{grid-template-columns:1fr 1fr;gap:16px}}

/* ── CONTACT LAYOUT ────────────────────────── */
.contact-layout{display:grid;gap:40px;grid-template-columns:1fr}
@media(min-width:900px){.contact-layout{grid-template-columns:1fr 1fr;gap:60px}}

/* ── INFO BOX ──────────────────────────────── */
.info-box{background:rgba(26,92,46,.07);border:1px solid rgba(26,92,46,.2);
          border-radius:var(--r-sm);padding:14px 18px;font-size:.88rem;
          color:var(--green);display:flex;align-items:flex-start;gap:10px;
          flex-wrap:wrap;margin-bottom:24px}
.alert{padding:12px 16px;border-radius:var(--r-sm);font-size:.88rem;margin-bottom:16px}
.alert-success{background:rgba(26,92,46,.1);color:var(--green);border:1px solid rgba(26,92,46,.2)}
.alert-error{background:rgba(192,57,43,.07);color:var(--red);border:1px solid rgba(192,57,43,.2)}

/* ── BADGE ─────────────────────────────────── */
.badge{display:inline-block;padding:3px 10px;border-radius:50px;font-size:.7rem;
       font-weight:700;text-transform:uppercase;letter-spacing:.03em}
.badge-green{background:rgba(26,92,46,.1);color:var(--green)}
.badge-gold{background:rgba(200,154,47,.12);color:#8a6010}
.badge-blue{background:rgba(41,128,185,.1);color:#1a5f8a}
.badge-red{background:rgba(192,57,43,.1);color:var(--red)}
.badge-gray{background:rgba(100,100,100,.1);color:#555}

/* ── TOAST ─────────────────────────────────── */
#toast{position:fixed;bottom:20px;right:20px;z-index:9999;background:var(--dark);
       color:#fff;padding:12px 20px;border-radius:var(--r-sm);font-size:.86rem;
       font-weight:500;box-shadow:0 8px 32px rgba(0,0,0,.25);
       transform:translateY(120px);opacity:0;transition:all .4s cubic-bezier(.34,1.56,.64,1);
       max-width:calc(100vw - 40px)}
#toast.show{transform:translateY(0);opacity:1}
#toast.ok{border-left:4px solid var(--green-light)}
#toast.err{border-left:4px solid var(--red)}

/* ── LOADING ───────────────────────────────── */
.loading-state{text-align:center;padding:48px 20px;color:var(--muted)}

/* ── FOOTER ────────────────────────────────── */
.site-footer{background:var(--dark);padding:48px 0 0}
@media(min-width:768px){.site-footer{padding:64px 0 0}}
.footer-grid{display:grid;gap:28px;grid-template-columns:1fr;margin-bottom:36px}
@media(min-width:640px){.footer-grid{grid-template-columns:repeat(2,1fr)}}
@media(min-width:1024px){.footer-grid{grid-template-columns:2fr 1fr 1fr 1fr;gap:48px;margin-bottom:48px}}
.footer-brand p{color:rgba(255,255,255,.5);font-size:.87rem;line-height:1.75;margin-top:12px}
.footer-col h4{color:var(--gold-light);font-size:.72rem;font-weight:700;
               letter-spacing:.1em;text-transform:uppercase;margin-bottom:14px}
.footer-col a{display:block;color:rgba(255,255,255,.5);font-size:.86rem;
              margin-bottom:9px;transition:color .2s}
.footer-col a:hover{color:var(--gold-light)}
.footer-bottom{border-top:1px solid rgba(255,255,255,.08);padding:22px 0;
               display:flex;justify-content:space-between;align-items:center;
               color:rgba(255,255,255,.3);font-size:.78rem;flex-wrap:wrap;gap:8px}

/* ── HERO RESPONSIVE ───────────────────────── */
.hero-grid{display:grid;grid-template-columns:1fr;gap:40px;align-items:center}
@media(min-width:900px){.hero-grid{grid-template-columns:1fr 1fr;gap:60px}}
.hero-stats-grid{display:none}
@media(min-width:900px){.hero-stats-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}}
.hero-stat-card{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);
                border-radius:14px;padding:22px 18px;backdrop-filter:blur(10px);transition:var(--tr)}
.hero-stat-card:hover{transform:translateY(-4px)}
.hero-stat-card:nth-child(2),.hero-stat-card:nth-child(4){margin-top:22px}
.hero-stat-card .num{font-family:'Playfair Display',serif;font-size:2.2rem;
                     color:var(--gold-light);font-weight:700;line-height:1}
.hero-stat-card .lbl{color:rgba(255,255,255,.6);font-size:.8rem;margin-top:5px}

/* ── UTILITY ───────────────────────────────── */
.text-center{text-align:center}
.mt-8{margin-top:8px} .mt-16{margin-top:16px}
.mt-24{margin-top:24px} .mt-40{margin-top:40px}
.flex-wrap{display:flex;flex-wrap:wrap;gap:12px}
.hide-mobile{display:none}
@media(min-width:768px){.hide-mobile{display:block}}
</style>
</head>
<body>

<!-- ── NAVBAR ─────────────────────────────── -->
<nav class="navbar">
  <div class="nav-wrap">
    <a href="<?= $BP ?>/" class="nav-logo">
      <?php $lp=get_setting('logo_path',''); ?>
      <?php if($lp): ?>
      <img src="<?= $BP ?>/<?= h($lp) ?>" alt="Logo" style="height:38px;width:auto;border-radius:7px;" onerror="this.style.display='none'">
      <?php else: ?>
      <div class="nav-logo-badge">🏛️</div>
      <?php endif; ?>
      <div class="nav-logo-text">
        <strong><?= h(get_setting('site_name','Wa East District')) ?></strong>
        <span>Assembly — Funsi, UWR</span>
      </div>
    </a>
    <ul class="nav-links">
      <li><a href="<?= $BP ?>/" <?= $page==='index'?'class="active"':'' ?>>Home</a></li>
      <li><a href="<?= $BP ?>/about.php" <?= $page==='about'?'class="active"':'' ?>>About</a></li>
      <li><a href="<?= $BP ?>/assembly.php" <?= $page==='assembly'?'class="active"':'' ?>>Assembly</a></li>
      <li><a href="<?= $BP ?>/departments.php" <?= $page==='departments'?'class="active"':'' ?>>Departments</a></li>
      <li><a href="<?= $BP ?>/projects.php" <?= $page==='projects'?'class="active"':'' ?>>Projects</a></li>
      <li><a href="<?= $BP ?>/news.php" <?= $page==='news'?'class="active"':'' ?>>News</a></li>
      <li><a href="<?= $BP ?>/documents.php" <?= $page==='documents'?'class="active"':'' ?>>Documents</a></li>
      <li><a href="<?= $BP ?>/media.php" <?= $page==='media'?'class="active"':'' ?>>Media</a></li>
      <li><a href="<?= $BP ?>/services.php" <?= $page==='services'?'class="active"':'' ?>>Services</a></li>
      <li><a href="<?= $BP ?>/contact.php" <?= $page==='contact'?'class="active"':'' ?>>Contact</a></li>
      <!-- <li><a href="<?= $BP ?>/admin/login.php" class="btn-admin">⚙ Admin</a></li> -->
    </ul>
    <button class="hamburger" id="ham" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- ── MOBILE DRAWER ──────────────────────── -->
<div class="drawer-overlay" id="overlay" onclick="closeDrawer()"></div>
<nav class="mobile-drawer" id="drawer">
  <button class="drawer-close" onclick="closeDrawer()">✕</button>
  <a href="<?= $BP ?>/" <?= $page==='index'?'class="active"':'' ?>>🏠 Home</a>
  <a href="<?= $BP ?>/about.php" <?= $page==='about'?'class="active"':'' ?>>ℹ️ About Us</a>
  <a href="<?= $BP ?>/assembly.php" <?= $page==='assembly'?'class="active"':'' ?>>👥 The Assembly</a>
  <a href="<?= $BP ?>/departments.php" <?= $page==='departments'?'class="active"':'' ?>>🏢 Departments</a>
  <a href="<?= $BP ?>/projects.php" <?= $page==='projects'?'class="active"':'' ?>>🏗️ Projects</a>
  <a href="<?= $BP ?>/news.php" <?= $page==='news'?'class="active"':'' ?>>📰 News</a>
  <a href="<?= $BP ?>/documents.php" <?= $page==='documents'?'class="active"':'' ?>>📄 Documents</a>
  <a href="<?= $BP ?>/media.php" <?= $page==='media'?'class="active"':'' ?>>🖼️ Media Gallery</a>
  <a href="<?= $BP ?>/services.php" <?= $page==='services'?'class="active"':'' ?>>🛎️ Services</a>
  <a href="<?= $BP ?>/contact.php" <?= $page==='contact'?'class="active"':'' ?>>💬 Contact</a>
  <a href="<?= $BP ?>/admin/login.php" class="m-admin">⚙️ Admin Panel</a>
</nav>

<div id="toast"></div>

<script>
const BP = '<?= BASE_PATH ?>';
const basePath = BP;
// Mobile drawer
const ham=document.getElementById('ham');
const drawer=document.getElementById('drawer');
const overlay=document.getElementById('overlay');
function openDrawer(){drawer.classList.add('open');overlay.classList.add('show');document.body.style.overflow='hidden'}
function closeDrawer(){drawer.classList.remove('open');overlay.classList.remove('show');document.body.style.overflow=''}
ham.addEventListener('click',openDrawer);
// API helper
async function api(method,url,body=null,isForm=false){
  const opts={method,headers:{}};
  if(body){if(isForm){opts.body=body}else{opts.headers['Content-Type']='application/json';opts.body=JSON.stringify(body)}}
  try{const res=await fetch(url,opts);return res.json()}catch(e){return{success:false,error:e.message}}
}
// Toast
function toast(msg,type='ok'){const t=document.getElementById('toast');t.textContent=msg;t.className='show '+type;setTimeout(()=>t.className='',3500)}
</script>
