<?php
require_once __DIR__ . '/functions.php';
$pageTitle = 'Media Gallery';
$pageDesc  = 'Photos and videos from Wa East District Assembly activities and community events';
require_once __DIR__ . '/header.php';

$cat    = $_GET['category'] ?? '';
$cats   = DB::all("SELECT DISTINCT category FROM media ORDER BY category");
$where  = $cat ? 'WHERE category=?' : '';
$params = $cat ? [$cat] : [];
$media  = DB::all("SELECT * FROM media $where ORDER BY created_at DESC", $params);
?>

<div class="page-banner">
  <h1>Media Gallery</h1>
  <p>Photos and videos from Assembly activities, projects and community events</p>
  <div class="gold-bar"></div>
</div>

<section class="section">
  <div class="container">
    <!-- Category filter -->
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:36px;">
      <a href="<?= BASE_PATH ?>/media.php" class="btn btn-sm <?= !$cat?'btn-green':'btn-outline' ?>">All</a>
      <?php foreach($cats as $c): ?>
      <a href="<?= BASE_PATH ?>/media.php?category=<?= urlencode($c['category']) ?>" class="btn btn-sm <?= $cat===$c['category']?'btn-green':'btn-outline' ?>"><?= h($c['category']) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if(empty($media)): ?>
    <div class="loading-state">No media items yet.</div>
    <?php else: ?>
    <div style="margin-bottom:14px;color:var(--muted);font-size:.85rem;"><?= count($media) ?> item<?= count($media)!==1?'s':'' ?></div>
    <div class="gallery-grid">
      <?php foreach($media as $m): ?>
      <div class="gallery-item" onclick="openLightbox('<?= h($m['file_path']) ?>','<?= h(addslashes($m['caption'])) ?>')">
        <?php if($m['file_type']==='video'): ?>
        <video src="<?= $BP ?>/<?= h($m['file_path']) ?>" style="width:100%;height:100%;object-fit:cover;" muted preload="metadata"></video>
        <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:44px;height:44px;background:rgba(13,31,17,.7);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.2rem;">▶</div>
        <?php else: ?>
        <img src="<?= $BP ?>/<?= h($m['file_path']) ?>" alt="<?= h($m['alt_text'] ?: $m['caption']) ?>" loading="lazy" onerror="this.parentElement.style.background='var(--green)'">
        <?php endif; ?>
        <div class="gallery-caption"><?= h($m['caption']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- LIGHTBOX -->
<div id="lightbox" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.92);z-index:9999;align-items:center;justify-content:center;flex-direction:column;padding:24px;">
  <button onclick="closeLightbox()" style="position:fixed;top:20px;right:24px;background:none;border:none;color:#fff;font-size:2rem;cursor:pointer;z-index:10000;">✕</button>
  <img id="lb-img" src="" alt="" style="max-width:90vw;max-height:80vh;border-radius:10px;object-fit:contain;display:none;">
  <video id="lb-vid" src="" controls style="max-width:90vw;max-height:80vh;border-radius:10px;display:none;"></video>
  <div id="lb-cap" style="color:rgba(255,255,255,.75);font-size:.95rem;margin-top:16px;text-align:center;max-width:600px;"></div>
</div>

<script>
function openLightbox(path, caption) {
  const lb = document.getElementById('lightbox');
  const img = document.getElementById('lb-img');
  const vid = document.getElementById('lb-vid');
  const cap = document.getElementById('lb-cap');
  lb.style.display='flex';
  document.body.style.overflow='hidden';
  cap.textContent = caption;
  if(path.match(/\.mp4$/i)) {
    img.style.display='none'; vid.style.display='block'; vid.src=BP+'/'+path; vid.play();
  } else {
    vid.style.display='none'; img.style.display='block'; img.src=BP+'/'+path;
  }
}
function closeLightbox() {
  document.getElementById('lightbox').style.display='none';
  document.getElementById('lb-vid').pause();
  document.body.style.overflow='';
}
document.getElementById('lightbox').addEventListener('click', function(e){ if(e.target===this) closeLightbox(); });
document.addEventListener('keydown', e=>{ if(e.key==='Escape') closeLightbox(); });
</script>
<?php require_once __DIR__ . '/footer.php'; ?>
