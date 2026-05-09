<?php
require_once __DIR__ . '/functions.php';
$pageTitle = 'Home';
$pageDesc  = get_setting('tagline','Official Website of Wa East District Assembly');
require_once __DIR__ . '/header.php';
$news   = DB::all("SELECT id,title,slug,category,excerpt,featured_img,published_at FROM news WHERE status='published' ORDER BY published_at DESC LIMIT 3");
$slides = DB::all("SELECT * FROM carousel_slides WHERE is_active=1 ORDER BY sort_order ASC LIMIT 8");
$s      = [];
foreach(DB::all('SELECT setting_key,setting_value FROM site_settings') as $r) $s[$r['setting_key']]=$r['setting_value'];
$BP = BASE_PATH;
?>

<!-- HERO -->
<section style="min-height:65vh;background:linear-gradient(150deg,var(--dark) 0%,var(--mid) 50%,var(--green) 100%);display:flex;align-items:center;position:relative;overflow:hidden;padding-top:var(--nav-h);">
  <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 80% 20%,rgba(200,154,47,.14) 0%,transparent 55%),radial-gradient(ellipse at 10% 80%,rgba(45,139,74,.18) 0%,transparent 50%);pointer-events:none;"></div>
  <div class="container" style="position:relative;padding-top:5px;padding-bottom:5px;">
    <div class="hero-grid">
      <div>
        <div style="display:inline-flex;align-items:center;gap:7px;background:rgba(200,154,47,.15);border:1px solid rgba(200,154,47,.4);color:var(--gold-light);padding:6px 16px;border-radius:50px;font-size:.72rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;margin-bottom:22px;">🌿 Official Government Portal</div>
        <h1 style="font-family:'Playfair Display',serif;font-size:clamp(1.9rem,5vw,3.8rem);color:#fff;line-height:1.15;margin-bottom:18px;"><?= h($s['hero_text_1'] ?? 'Serving the People of') ?><br><em style="color:var(--gold-light);font-style:normal;"><?= h($s['site_name']??'Wa East District') ?></em></h1>
        <p style="color:rgba(255,255,255,.72);font-size:clamp(.9rem,2vw,1.1rem);line-height:1.72;margin-bottom:32px;max-width:520px;"><?= h($s['about_short']??'') ?></p>
        <div class="flex-wrap">
          <a href="<?= $BP ?>/services.php" class="btn btn-primary btn-lg">Explore Services</a>
          <a href="<?= $BP ?>/documents.php" class="btn btn-lg" style="border:1.5px solid rgba(255,255,255,.35);color:#fff;background:transparent;">Download Documents</a>
        </div>
      </div>
      <!-- CAROUSEL -->
      <div class="hero-carousel" id="heroCarousel">
        <?php if(!empty($slides)): ?>
          <?php foreach($slides as $i=>$slide): ?>
          <div class="carousel-slide <?= $i===0?'active':'' ?>" data-index="<?= $i ?>">
            <img src="<?= $BP ?>/<?= h($slide['image_path']) ?>" alt="<?= h($slide['caption']??'') ?>" style="width:100%;height:100%;object-fit:cover;border-radius:var(--radius);" onerror="this.parentElement.style.display='none'">
            <?php if($slide['caption']): ?>
            <div class="carousel-caption"><?= h($slide['caption']) ?></div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
          <?php if(count($slides)>1): ?>
          <button class="carousel-btn prev" onclick="carouselMove(-1)">‹</button>
          <button class="carousel-btn next" onclick="carouselMove(1)">›</button>
          <div class="carousel-dots" id="carouselDots">
            <?php foreach($slides as $i=>$slide): ?>
            <button class="dot <?= $i===0?'active':'' ?>" onclick="carouselGo(<?= $i ?>)"></button>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        <?php else: ?>
        <div style="background:rgba(255,255,255,.07);border-radius:var(--radius);height:380px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;color:rgba(255,255,255,.4);font-size:.9rem;padding:32px;text-align:center;">
          <span style="font-size:3rem;">🖼️</span>
          <div>No carousel images yet.<br>Add images in the Admin panel → Settings → Carousel.</div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- QUICK LINKS -->
<div style="background:var(--white);padding:36px 0;border-bottom:1px solid var(--border);">
  <div class="container">
    <div class="ql-grid">
      <?php foreach([['📄','Download Forms','documents.php'],['🏗️','Projects','projects.php'],['📰','News & Notices','news.php'],['🏥','Health Services','services.php'],['📚','Education','services.php'],['🌾','Agriculture','services.php'],['💬','Give Feedback','contact.php'],['👥','Leadership','assembly.php']] as [$icon,$label,$href]): ?>
      <a href="<?= $BP ?>/<?= $href ?>" class="ql-item">
        <span class="ql-icon"><?= $icon ?></span>
        <div class="ql-label"><?= $label ?></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- STATS BANNER (editable) -->
<div class="stats-banner">
  <div class="container">
    <div class="stats-row">
      <?php
      $statPairs = [
        [$s['stat_1_num']??'148+',$s['stat_1_lbl']??'Communities'],
        [$s['stat_2_num']??'25',$s['stat_2_lbl']??'Electoral Areas'],
        [$s['stat_3_num']??'2',$s['stat_3_lbl']??'Area Councils'],
        [$s['stat_4_num']??'7+',$s['stat_4_lbl']??'Core Departments'],
        [$s['stat_5_num']??'2004',$s['stat_5_lbl']??'Established'],
      ];
      foreach($statPairs as [$n,$l]):
      ?>
      <div><div class="stat-num"><?= h($n) ?></div><div class="stat-lbl"><?= h($l) ?></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- LATEST NEWS -->
<section class="section">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:14px;margin-bottom:10px;">
      <div><div class="section-title">Latest News</div><div class="section-sub" style="margin-bottom:0;">Updates from Wa East District</div></div>
      <a href="<?= $BP ?>/news.php" class="btn btn-outline btn-sm">View All →</a>
    </div>
    <hr style="border:none;border-top:1px solid var(--border);margin-bottom:28px;">
    <?php if(empty($news)): ?>
    <div class="loading-state">No news published yet.</div>
    <?php else: ?>
    <div class="news-grid">
      <?php foreach($news as $n): ?>
      <a href="<?= $BP ?>/news.php?slug=<?= h($n['slug']) ?>" class="news-card">
        <div class="news-img">
          <?php if($n['featured_img']): ?><img src="<?= $BP ?>/<?= h($n['featured_img']) ?>" alt="<?= h($n['title']) ?>" loading="lazy" onerror="this.parentElement.innerHTML='<span style=\'font-size:2.5rem;color:rgba(255,255,255,.3)\'>📰</span>'">
          <?php else: ?><span style="font-size:2.5rem;color:rgba(255,255,255,.3)">📰</span><?php endif; ?>
        </div>
        <div class="news-body">
          <div class="news-tag"><?= h($n['category']) ?></div>
          <div class="news-title"><?= h($n['title']) ?></div>
          <div class="news-date"><?= fmt_date($n['published_at']) ?></div>
          <?php if($n['excerpt']): ?><div class="news-excerpt"><?= h(mb_strimwidth($n['excerpt'],0,100,'…')) ?></div><?php endif; ?>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- SERVICES PREVIEW -->
<section class="section" style="background:var(--card);">
  <div class="container">
    <div class="section-title">Core Services</div>
    <div class="section-sub">Delivering essential services to all residents of Wa East District</div>
    <div class="auto-grid">
      <?php foreach([['🌾','Agriculture','Sustainable farming, food security and farmer livelihoods across all 25 electoral areas.'],['📚','Education','School infrastructure, capitation grants, teacher training and materials distribution.'],['🏥','Health','CHPS compounds, maternal health, immunization and community health outreach.'],['🏗️','Works','Road construction, market development, public facilities and drainage systems.'],['🌿','Environmental Health','Sanitation standards, hygiene promotion and waste management initiatives.'],['🤝','Social Services','PWD support, youth development, women empowerment and social welfare.']] as [$i,$t,$d]): ?>
      <div class="card"><div class="card-icon"><?= $i ?></div><h3><?= $t ?></h3><p><?= $d ?></p></div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-40">
      <a href="<?= $BP ?>/services.php" class="btn btn-green btn-lg">All Services & Forms →</a>
    </div>
  </div>
</section>

<style>
/* Carousel */
.hero-carousel{position:relative;min-height:340px;border-radius:var(--radius);overflow:hidden;background:rgba(255,255,255,.06);}
.carousel-slide{position:absolute;inset:0;opacity:0;transition:opacity .5s ease;}
.carousel-slide.active{opacity:1;position:relative;}
.carousel-caption{position:absolute;bottom:0;left:0;right:0;background:linear-gradient(transparent,rgba(0,0,0,.65));color:#fff;padding:14px 18px;font-size:.82rem;font-weight:600;}
.carousel-btn{position:absolute;top:50%;transform:translateY(-50%);background:rgba(0,0,0,.45);color:#fff;border:none;border-radius:50%;width:38px;height:38px;font-size:1.4rem;cursor:pointer;z-index:5;display:flex;align-items:center;justify-content:center;transition:background .2s;}
.carousel-btn:hover{background:rgba(0,0,0,.7);}
.carousel-btn.prev{left:10px;}
.carousel-btn.next{right:10px;}
.carousel-dots{position:absolute;bottom:10px;left:50%;transform:translateX(-50%);display:flex;gap:6px;z-index:5;}
.dot{width:8px;height:8px;border-radius:50%;background:rgba(255,255,255,.45);border:none;cursor:pointer;padding:0;transition:background .2s;}
.dot.active{background:#fff;}
@media(min-width:900px){.hide-desktop{display:none!important}}
</style>
<script>
let _cIdx=0,_cTotal=<?= count($slides) ?>;
function carouselGo(i){
  const slides=document.querySelectorAll('.carousel-slide');
  const dots=document.querySelectorAll('.dot');
  if(!slides.length)return;
  slides[_cIdx]?.classList.remove('active');
  dots[_cIdx]?.classList.remove('active');
  _cIdx=(i+_cTotal)%_cTotal;
  slides[_cIdx]?.classList.add('active');
  dots[_cIdx]?.classList.add('active');
}
function carouselMove(d){carouselGo(_cIdx+d);}
<?php if(count($slides)>1): ?>setInterval(()=>carouselMove(1),5000);<?php endif; ?>
</script>
<?php require_once __DIR__ . '/footer.php'; ?>
