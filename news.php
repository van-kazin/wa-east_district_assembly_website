<?php
require_once __DIR__ . '/functions.php';
$BP=BASE_PATH;

// Single article
if(!empty($_GET['slug'])){
  $slug=preg_replace('/[^a-z0-9-]/','',strtolower($_GET['slug']));
  $art=DB::one("SELECT n.*,u.name as author_name FROM news n LEFT JOIN admin_users u ON u.id=n.author_id WHERE n.slug=? AND n.status='published'",[$slug]);
  if(!$art){http_response_code(404);die('<p style="font-family:sans-serif;padding:40px;">Article not found. <a href="'.BASE_PATH.'/news.php">← Back to News</a></p>');}
  DB::run('UPDATE news SET views=views+1 WHERE id=?',[$art['id']]);
  $pageTitle=$art['title']; require_once __DIR__ . '/header.php'; ?>
  <div class="page-banner">
    <div style="display:inline-block;background:rgba(200,154,47,.15);border:1px solid rgba(200,154,47,.4);color:var(--gold-light);padding:4px 14px;border-radius:50px;font-size:.72rem;font-weight:700;text-transform:uppercase;margin-bottom:14px;position:relative;"><?= h($art['category']) ?></div>
    <h1 style="max-width:800px;margin:0 auto;"><?= h($art['title']) ?></h1>
    <p><?= h($art['author_name']??'Wa East District Assembly') ?> &nbsp;·&nbsp; <?= fmt_date($art['published_at']) ?></p>
    <div class="gold-bar"></div>
  </div>
  <section class="section"><div class="container" style="max-width:840px;">
    <?php if($art['featured_img']): ?>
    <img src="<?= $BP ?>/<?= h($art['featured_img']) ?>" alt="<?= h($art['title']) ?>" style="width:100%;border-radius:var(--r);margin-bottom:36px;max-height:480px;object-fit:cover;" onerror="this.style.display='none'">
    <?php endif; ?>
    <?php if($art['excerpt']): ?><p style="font-size:1.08rem;color:var(--muted);font-style:italic;border-left:4px solid var(--green);padding-left:18px;margin-bottom:28px;line-height:1.7;"><?= h($art['excerpt']) ?></p><?php endif; ?>
    <div style="font-size:1.01rem;line-height:1.88;color:var(--text);"><?= nl2br(h($art['content'])) ?></div>
    <div style="margin-top:40px;padding-top:24px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
      <a href="<?= $BP ?>/news.php" class="btn btn-outline">← Back to News</a>
      <span style="color:var(--muted);font-size:.8rem;"><?= number_format($art['views']) ?> views</span>
    </div>
  </div></section>
  <?php require_once __DIR__ . '/footer.php'; exit;
}

// Listing
$cat=$_GET['category']??''; $q=$_GET['q']??'';
$pg=max(1,(int)($_GET['page']??1)); $lim=9; $off=($pg-1)*$lim;
$where=["status='published'"]; $params=[];
if($cat){$where[]='category=?';$params[]=$cat;}
if($q){$where[]='(title LIKE ? OR excerpt LIKE ?)';$params[]="%$q%";$params[]="%$q%";}
$wSql=implode(' AND ',$where);
$total=DB::count("SELECT COUNT(*) FROM news WHERE $wSql",$params);
$news=DB::all("SELECT id,title,slug,category,excerpt,featured_img,published_at,views FROM news WHERE $wSql ORDER BY published_at DESC LIMIT $lim OFFSET $off",array_merge($params));
$pages=(int)ceil($total/$lim);
$cats=DB::all("SELECT DISTINCT category FROM news WHERE status='published' ORDER BY category");
$pageTitle='News & Announcements'; require_once __DIR__ . '/header.php';
?>
<div class="page-banner"><h1>News & Announcements</h1><p>Updates, notices and events from Wa East District Assembly</p><div class="gold-bar"></div></div>
<section class="section"><div class="container">
  <!-- Search + Filter -->
  <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:28px;align-items:center;justify-content:space-between;">
    <form method="GET" style="display:flex;gap:8px;flex:1;max-width:480px;">
      <input name="q" value="<?= h($q) ?>" placeholder="Search news…" style="flex:1;padding:10px 16px;border:1.5px solid var(--border);border-radius:var(--r-sm);font-family:'DM Sans',sans-serif;font-size:.9rem;">
      <?php if($cat): ?><input type="hidden" name="category" value="<?= h($cat) ?>"><?php endif; ?>
      <button type="submit" class="btn btn-green" style="padding:10px 18px;">Search</button>
      <?php if($q||$cat): ?><a href="<?= $BP ?>/news.php" class="btn btn-outline" style="padding:10px 14px;">✕</a><?php endif; ?>
    </form>
    <div style="display:flex;gap:7px;flex-wrap:wrap;">
      <a href="<?= $BP ?>/news.php" class="btn btn-sm <?= !$cat?'btn-green':'btn-outline' ?>">All</a>
      <?php foreach($cats as $c): ?><a href="<?= $BP ?>/news.php?category=<?= urlencode($c['category']) ?><?= $q?'&q='.urlencode($q):'' ?>" class="btn btn-sm <?= $cat===$c['category']?'btn-green':'btn-outline' ?>"><?= h($c['category']) ?></a><?php endforeach; ?>
    </div>
  </div>

  <?php if(empty($news)): ?>
  <div class="loading-state">No news articles found.</div>
  <?php else: ?>
  <div style="color:var(--muted);font-size:.82rem;margin-bottom:20px;"><?= $total ?> article<?= $total!==1?'s':'' ?></div>
  <div class="news-grid">
    <?php foreach($news as $n): ?>
    <a href="<?= $BP ?>/news.php?slug=<?= h($n['slug']) ?>" class="news-card">
      <div class="news-img">
        <?php if($n['featured_img']): ?><img src="<?= $BP ?>/<?= h($n['featured_img']) ?>" alt="<?= h($n['title']) ?>" loading="lazy" onerror="this.parentElement.style.background='var(--green)'">
        <?php else: ?><span style="font-size:2.5rem;color:rgba(255,255,255,.3)">📰</span><?php endif; ?>
      </div>
      <div class="news-body">
        <div class="news-tag"><?= h($n['category']) ?></div>
        <div class="news-title"><?= h($n['title']) ?></div>
        <div class="news-date"><?= fmt_date($n['published_at']) ?> · <?= number_format($n['views']) ?> views</div>
        <?php if($n['excerpt']): ?><div class="news-excerpt"><?= h(mb_strimwidth($n['excerpt'],0,110,'…')) ?></div><?php endif; ?>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
  <?php if($pages>1): ?>
  <div style="display:flex;justify-content:center;gap:8px;margin-top:40px;flex-wrap:wrap;">
    <?php for($p=1;$p<=$pages;$p++): ?>
    <a href="?page=<?= $p ?><?= $cat?'&category='.urlencode($cat):'' ?><?= $q?'&q='.urlencode($q):'' ?>" style="padding:8px 16px;border-radius:8px;font-size:.84rem;font-weight:600;background:<?= $p===$pg?'var(--green)':'var(--white)' ?>;color:<?= $p===$pg?'#fff':'var(--text)' ?>;border:1px solid var(--border);text-decoration:none;"><?= $p ?></a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div></section>
<?php require_once __DIR__ . '/footer.php'; ?>
