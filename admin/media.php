<?php
$adminPageTitle = 'Media Gallery';
// Load config first so BASE_PATH is defined before use in $topbarAction
require_once dirname(__DIR__) . '/config.php';
$topbarAction   = '<a href="'.BASE_PATH.'/admin/media.php?action=new" class="t-btn primary">+ Add Media</a>';
require_once __DIR__ . '/includes/admin_header.php';
$BP=BASE_PATH;


$action = $_GET['action'] ?? '';
$cats   = ['Engagement','Projects','Events','Community','Other'];
$filter = $_GET['category'] ?? '';
$where  = $filter ? 'WHERE category=?' : '';
$params = $filter ? [$filter] : [];
$total  = DB::count("SELECT COUNT(*) FROM media $where", $params);
$media  = DB::all("SELECT * FROM media $where ORDER BY created_at DESC", $params);
?>

<!-- UPLOAD FORM -->
<div class="panel" id="form-panel" style="<?= $action==='new'?'':'display:none' ?>">
  <div class="panel-header">
    <h2>🖼️ Add Media Item</h2>
    <button class="t-btn" onclick="document.getElementById('form-panel').style.display='none'">✕ Close</button>
  </div>
  <form id="media-form" onsubmit="uploadMedia(event)">
    <div class="upload-zone" id="media-drop" onclick="document.getElementById('media-file').click()"
         ondragover="e=>{e.preventDefault();this.classList.add('drag')}"
         ondragleave="this.classList.remove('drag')"
         ondrop="handleMediaDrop(event)">
      <div class="uz-icon" id="mf-icon">🖼️</div>
      <p>Upload photo or video — <strong>click to browse</strong></p>
      <p style="font-size:.76rem;margin-top:6px;">JPG, PNG, WEBP, GIF, MP4 — Max 50MB</p>
      <img id="mf-preview" style="display:none;max-height:160px;border-radius:8px;margin-top:12px;" alt="">
    </div>
    <input type="file" id="media-file" accept="image/*,video/mp4" style="display:none;" onchange="previewMedia(this.files[0])">
    <div class="form-grid" style="margin-top:20px;">
      <div class="form-group">
        <label>Caption <span style="color:var(--red)">*</span></label>
        <input id="mf-caption" type="text" placeholder="e.g. DCE at Borehole Commissioning" required>
      </div>
      <div class="form-group">
        <label>Category</label>
        <select id="mf-cat">
          <?php foreach($cats as $c): ?><option><?= h($c) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group full">
        <label>Alt Text (accessibility)</label>
        <input id="mf-alt" type="text" placeholder="Descriptive text for screen readers">
      </div>
    </div>
    <div id="form-alert" style="display:none;" class="alert"></div>
    <div style="display:flex;gap:12px;">
      <button type="submit" class="t-btn primary" id="media-btn">Add to Gallery</button>
      <button type="button" class="t-btn" onclick="document.getElementById('form-panel').style.display='none'">Cancel</button>
    </div>
  </form>
</div>

<!-- FILTER + GALLERY -->
<div class="panel">
  <div class="panel-header">
    <h2>Gallery (<?= $total ?> items)</h2>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <a href="<?= BASE_PATH ?>/admin/media.php" class="t-btn <?= !$filter?'primary':'' ?>" style="font-size:.76rem;padding:6px 12px;">All</a>
      <?php foreach($cats as $c): ?>
      <a href="?category=<?= urlencode($c) ?>" class="t-btn <?= $filter===$c?'primary':'' ?>" style="font-size:.74rem;padding:6px 10px;"><?= h($c) ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if(empty($media)): ?>
  <div style="text-align:center;padding:60px;color:var(--muted);">
    No media items yet. <a href="?action=new" style="color:var(--green);">Add one →</a>
  </div>
  <?php else: ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px;">
    <?php foreach($media as $m): ?>
    <div style="border-radius:var(--r-sm);overflow:hidden;position:relative;background:var(--green-mid);aspect-ratio:1;border:1px solid var(--border);">
      <?php if($m['file_type']==='image'): ?>
      <img src="<?= $BP ?>/<?= h($m['file_path']) ?>" alt="<?= h($m['alt_text'] ?: $m['caption']) ?>"
           style="width:100%;height:100%;object-fit:cover;" loading="lazy"
           onerror="this.parentElement.style.background='var(--green)'">
      <?php else: ?>
      <video src="<?= $BP ?>/<?= h($m['file_path']) ?>" style="width:100%;height:100%;object-fit:cover;" muted></video>
      <?php endif; ?>
      <!-- Caption overlay -->
      <div style="position:absolute;bottom:0;left:0;right:0;background:linear-gradient(transparent,rgba(13,31,17,.88));padding:28px 10px 10px;">
        <div style="color:#fff;font-size:.74rem;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= h($m['caption']) ?></div>
        <div style="color:rgba(255,255,255,.6);font-size:.68rem;"><?= h($m['category']) ?></div>
      </div>
      <!-- Delete btn -->
      <button onclick="deleteMedia(<?= $m['id'] ?>)"
              style="position:absolute;top:7px;right:7px;background:rgba(192,57,43,.85);color:#fff;border:none;border-radius:6px;padding:4px 9px;cursor:pointer;font-size:.72rem;font-weight:700;transition:var(--tr);"
              onmouseenter="this.style.background='var(--red)'" onmouseleave="this.style.background='rgba(192,57,43,.85)'">
        ✕
      </button>
      <!-- Type badge -->
      <?php if($m['file_type']==='video'): ?>
      <div style="position:absolute;top:7px;left:7px;background:rgba(0,0,0,.6);color:#fff;font-size:.68rem;padding:3px 8px;border-radius:5px;">▶ Video</div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<script>
function previewMedia(file) {
  if(!file) return;
  const prev = document.getElementById('mf-preview');
  if(file.type.startsWith('image/')) {
    const r = new FileReader();
    r.onload = e => { prev.src=e.target.result; prev.style.display='block'; };
    r.readAsDataURL(file);
    document.getElementById('mf-icon').textContent='🖼️';
  } else {
    document.getElementById('mf-icon').textContent='🎥';
    prev.style.display='none';
  }
  if(!document.getElementById('mf-caption').value)
    document.getElementById('mf-caption').value = file.name.replace(/\.[^.]+$/,'').replace(/[-_]/g,' ');
}

function handleMediaDrop(e) {
  e.preventDefault();
  document.getElementById('media-drop').classList.remove('drag');
  const file = e.dataTransfer.files[0];
  if(file) { document.getElementById('media-file').files = e.dataTransfer.files; previewMedia(file); }
}

async function uploadMedia(e) {
  e.preventDefault();
  const btn = document.getElementById('media-btn');
  const alertEl = document.getElementById('form-alert');
  if(!document.getElementById('media-file').files[0]) {
    alertEl.className='alert alert-err'; alertEl.style.display='block'; alertEl.textContent='Please select a file.'; return;
  }
  btn.disabled=true; btn.textContent='Uploading…';
  try {
    const fd = new FormData();
    fd.append('file', document.getElementById('media-file').files[0]);
    fd.append('caption', document.getElementById('mf-caption').value);
    fd.append('category', document.getElementById('mf-cat').value);
    fd.append('alt_text', document.getElementById('mf-alt').value);
    const res = await api('POST',BP+'/api/index.php?resource=media',fd,true);
    if(!res.success) throw new Error(res.error);
    toast('Media added to gallery ✓');
    setTimeout(()=>location.reload(),900);
  } catch(err) {
    alertEl.className='alert alert-err'; alertEl.style.display='block'; alertEl.textContent=err.message;
    btn.disabled=false; btn.textContent='Add to Gallery';
  }
}

async function deleteMedia(id) {
  if(!await confirm2('Remove this item from the gallery?')) return;
  const res = await api('DELETE',BP+'/api/index.php?resource=media&id='+id);
  if(res.success){ toast('Media removed'); setTimeout(()=>location.reload(),700); }
  else toast(res.error,'err');
}
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
