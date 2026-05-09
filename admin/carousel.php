<?php
$adminPageTitle = 'Homepage Carousel';
$topbarAction   = '<button class="t-btn primary" onclick="showSlideForm()">+ Add Slide</button>';
require_once __DIR__ . '/includes/admin_header.php';
$BP     = BASE_PATH;
$slides = DB::all('SELECT * FROM carousel_slides ORDER BY sort_order,id');
?>

<!-- INFO BANNER -->
<div class="panel" style="background:rgba(200,154,47,.07);border:1px solid rgba(200,154,47,.3);padding:16px 20px;">
  <p style="font-size:.88rem;color:var(--text);">
    🎠 <strong>Homepage Carousel</strong> — slides rotate every 5 seconds. Landscape photos work best (1400 × 700 px or wider).
    Drag the order number to reorder. Click <strong>Hide</strong> to temporarily remove a slide without deleting it.
  </p>
</div>

<!-- ADD SLIDE FORM -->
<div class="panel" id="form-panel" style="display:none;">
  <div class="panel-header">
    <h2>+ Add New Slide</h2>
    <button class="t-btn" onclick="document.getElementById('form-panel').style.display='none'">✕ Close</button>
  </div>

  <div class="upload-zone" id="sl-zone" onclick="document.getElementById('sl-file').click()"
       ondragover="event.preventDefault();this.classList.add('drag')"
       ondragleave="this.classList.remove('drag')"
       ondrop="handleSlDrop(event)"
       style="min-height:220px;display:flex;flex-direction:column;align-items:center;justify-content:center;">
    <div id="sl-upload-ui" style="text-align:center;">
      <div style="font-size:3rem;margin-bottom:14px;">🖼️</div>
      <p style="font-size:.95rem;color:var(--muted);">Drag & drop a photo here, or <strong style="color:var(--green);cursor:pointer;">click to browse</strong></p>
      <p style="font-size:.8rem;color:var(--muted);margin-top:8px;">JPG, PNG, WEBP — recommended 1400×700px or wider — max 10MB</p>
    </div>
    <img id="sl-preview" style="display:none;max-height:260px;width:100%;object-fit:cover;border-radius:10px;" alt="">
  </div>
  <input type="file" id="sl-file" accept="image/*" style="display:none;" onchange="previewSlide(this.files[0])">
  <input type="hidden" id="sl-img-path">

  <div class="form-grid" style="margin-top:20px;">
    <div class="form-group">
      <label>Caption / Headline</label>
      <input id="sl-caption" placeholder="e.g. Welcome to Wa East District Assembly">
    </div>
    <div class="form-group">
      <label>Sub-description <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
      <input id="sl-desc" placeholder="Brief line shown below the headline">
    </div>
    <div class="form-group">
      <label>Sort Order <span style="color:var(--muted);font-weight:400;">(1 = first slide)</span></label>
      <input id="sl-order" type="number" value="<?= count($slides)+1 ?>" min="1">
    </div>
    <div class="form-group">
      <label>Visibility</label>
      <select id="sl-active">
        <option value="1">Active — visible on homepage</option>
        <option value="0">Hidden — saved but not shown</option>
      </select>
    </div>
  </div>

  <div id="sl-alert" style="display:none;" class="alert"></div>
  <div style="display:flex;gap:10px;margin-top:4px;">
    <button class="t-btn primary" id="sl-btn" onclick="saveSlide()" style="padding:12px 32px;font-size:.95rem;">
      Upload & Add Slide
    </button>
    <button class="t-btn" onclick="document.getElementById('form-panel').style.display='none'">Cancel</button>
  </div>
</div>

<!-- SLIDES GRID -->
<div class="panel">
  <div class="panel-header">
    <h2>Current Slides (<?= count($slides) ?>)</h2>
    <span style="font-size:.8rem;color:var(--muted);"><?= count($slides) ?> slide<?= count($slides)!==1?'s':'' ?> total</span>
  </div>

  <?php if(empty($slides)): ?>
  <div style="text-align:center;padding:60px 20px;color:var(--muted);">
    <div style="font-size:3rem;margin-bottom:16px;">🎠</div>
    <p style="font-size:.95rem;">No slides yet.</p>
    <p style="font-size:.84rem;margin-top:8px;">Click <strong>+ Add Slide</strong> above to upload your first carousel photo.</p>
  </div>
  <?php else: ?>
  <div style="display:grid;gap:20px;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));" id="slides-grid">
    <?php foreach($slides as $sl): ?>
    <div style="border:2px solid var(--border);border-radius:var(--r);overflow:hidden;background:var(--white);transition:var(--tr);"
         onmouseenter="this.style.borderColor='var(--green-light)';this.style.boxShadow='var(--shadow-lg)'"
         onmouseleave="this.style.borderColor='var(--border)';this.style.boxShadow=''">
      <!-- Image preview — bigger -->
      <div style="position:relative;width:100%;height:220px;background:var(--dark);overflow:hidden;">
        <img src="<?= $BP ?>/<?= h($sl['image_path']) ?>"
             alt="<?= h($sl['caption']) ?>"
             style="width:100%;height:100%;object-fit:cover;display:block;"
             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
        <div style="display:none;position:absolute;inset:0;align-items:center;justify-content:center;color:rgba(255,255,255,.4);font-size:3rem;">🖼️</div>
        <!-- Status badge -->
        <div style="position:absolute;top:10px;left:10px;">
          <span class="badge <?= $sl['is_active']?'badge-green':'badge-gray' ?>" style="font-size:.72rem;">
            <?= $sl['is_active']?'✓ Active':'Hidden' ?>
          </span>
        </div>
        <!-- Order badge -->
        <div style="position:absolute;top:10px;right:10px;background:rgba(0,0,0,.6);color:#fff;font-size:.75rem;padding:4px 10px;border-radius:6px;font-weight:600;">
          #<?= $sl['sort_order'] ?>
        </div>
      </div>
      <!-- Info + actions -->
      <div style="padding:16px 18px;">
        <div style="font-weight:700;font-size:.95rem;color:var(--dark);margin-bottom:4px;line-height:1.3;">
          <?= h($sl['caption'] ?: 'No caption set') ?>
        </div>
        <?php if($sl['description']): ?>
        <div style="font-size:.8rem;color:var(--muted);margin-bottom:12px;"><?= h($sl['description']) ?></div>
        <?php endif; ?>
        <div style="font-size:.75rem;color:var(--muted);margin-bottom:14px;">
          Added: <?= fmt_date($sl['created_at'],'d M Y') ?>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <button class="act <?= $sl['is_active']?'act-gold':'act-edit' ?>"
                  onclick="toggleSlide(<?= $sl['id'] ?>,<?= $sl['is_active']?0:1 ?>)"
                  style="font-size:.8rem;padding:7px 16px;">
            <?= $sl['is_active']?'Hide Slide':'Show Slide' ?>
          </button>
          <button class="act act-del"
                  onclick="deleteSlide(<?= $sl['id'] ?>)"
                  style="font-size:.8rem;padding:7px 16px;">
            Delete
          </button>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<script>
function showSlideForm(){
  document.getElementById('form-panel').style.display='block';
  document.getElementById('form-panel').scrollIntoView({behavior:'smooth',block:'start'});
}

function previewSlide(file){
  if(!file) return;
  const prev = document.getElementById('sl-preview');
  const ui   = document.getElementById('sl-upload-ui');
  const r    = new FileReader();
  r.onload   = e => { prev.src=e.target.result; prev.style.display='block'; ui.style.display='none'; };
  r.readAsDataURL(file);
  if(!document.getElementById('sl-caption').value)
    document.getElementById('sl-caption').value = file.name.replace(/\.[^.]+$/,'').replace(/[-_]/g,' ');
}

function handleSlDrop(e){
  e.preventDefault();
  document.getElementById('sl-zone').classList.remove('drag');
  const file = e.dataTransfer.files[0];
  if(file){ document.getElementById('sl-file').files=e.dataTransfer.files; previewSlide(file); }
}

async function saveSlide(){
  const btn     = document.getElementById('sl-btn');
  const alertEl = document.getElementById('sl-alert');
  const file    = document.getElementById('sl-file').files[0];

  if(!file){
    alertEl.className='alert alert-err';
    alertEl.style.display='block';
    alertEl.textContent='Please select a photo first.';
    return;
  }

  btn.disabled=true; btn.textContent='Uploading photo…';
  alertEl.style.display='none';

  try{
    // Step 1: upload image to media library
    const fd = new FormData();
    fd.append('file',    file);
    fd.append('caption', document.getElementById('sl-caption').value || 'Carousel slide');
    fd.append('category','Other');

    const mr = await api('POST', BP+'/api/index.php?resource=media', fd, true);
    if(!mr.success) throw new Error('Image upload failed: '+(mr.error||'unknown error'));

    btn.textContent='Saving slide…';

    // Step 2: create carousel slide record
    const payload = {
      image_path:  mr.data.path,
      caption:     document.getElementById('sl-caption').value,
      description: document.getElementById('sl-desc').value,
      sort_order:  parseInt(document.getElementById('sl-order').value)||99,
      is_active:   parseInt(document.getElementById('sl-active').value),
    };

    const cr = await api('POST', BP+'/api/index.php?resource=carousel', payload);
    if(!cr.success) throw new Error('Could not save slide: '+(cr.error||'unknown error'));

    toast('Slide added successfully ✓');
    setTimeout(()=>location.reload(), 900);

  }catch(err){
    alertEl.className='alert alert-err';
    alertEl.style.display='block';
    alertEl.textContent=err.message;
    btn.disabled=false;
    btn.textContent='Upload & Add Slide';
  }
}

async function toggleSlide(id, val){
  const res = await api('PUT', BP+'/api/index.php?resource=carousel&id='+id, {is_active:val});
  if(res.success){ toast(val?'Slide is now visible ✓':'Slide hidden'); setTimeout(()=>location.reload(),700); }
  else toast(res.error,'err');
}

async function deleteSlide(id){
  if(!await confirm2('Remove this slide from the carousel? The image file will remain in Media.')) return;
  const res = await api('DELETE', BP+'/api/index.php?resource=carousel&id='+id);
  if(res.success){ toast('Slide removed'); setTimeout(()=>location.reload(),700); }
  else toast(res.error,'err');
}
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
