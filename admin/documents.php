<?php
$adminPageTitle='Documents Library';
$topbarAction='<button class="t-btn primary" onclick="document.getElementById(\'form-panel\').style.display=\'block\';document.getElementById(\'form-panel\').scrollIntoView({behavior:\'smooth\'})">+ Upload Document</button>';
require_once __DIR__ . '/includes/admin_header.php';
$BP=BASE_PATH;
$total=DB::count('SELECT COUNT(*) FROM documents');
$pg=max(1,(int)($_GET['page']??1));$lim=15;$off=($pg-1)*$lim;
$pages=(int)ceil($total/$lim);
$docs=DB::all("SELECT d.*,u.name as uploader FROM documents d LEFT JOIN admin_users u ON u.id=d.uploaded_by ORDER BY d.created_at DESC LIMIT $lim OFFSET $off");
?>

<!-- UPLOAD FORM -->
<div class="panel" id="form-panel" style="display:none;">
  <div class="panel-header"><h2>📁 Upload New Document</h2><button class="t-btn" onclick="this.closest('.panel').style.display='none'">✕ Close</button></div>
  <form id="doc-form" onsubmit="uploadDoc(event)" enctype="multipart/form-data">
    <div class="upload-zone" id="drop-zone"
         onclick="document.getElementById('doc-file').click()"
         ondragover="event.preventDefault();this.classList.add('drag')"
         ondragleave="this.classList.remove('drag')"
         ondrop="handleDrop(event)">
      <div class="uz-icon">📁</div>
      <p>Drag & drop a file here or <strong>click to browse</strong></p>
      <p style="margin-top:6px;font-size:.78rem;">PDF, DOC, DOCX, XLS, XLSX — Max 20MB</p>
    </div>
    <input type="file" id="doc-file" name="file" style="display:none;" accept=".pdf,.doc,.docx,.xls,.xlsx" onchange="handleFile(this.files[0])">
    <div id="file-prev" style="display:none;" class="file-prev">
      <span class="fp-icon" id="fp-icon">📄</span>
      <div><div class="fp-name" id="fp-name"></div><div class="fp-size" id="fp-size"></div></div>
      <button type="button" onclick="clearFile()" style="margin-left:auto;background:none;border:none;cursor:pointer;color:var(--muted);font-size:1.1rem;">✕</button>
    </div>
    <div class="form-grid" style="margin-top:18px;">
      <div class="form-group full"><label>Document Title *</label><input id="df-title" name="title" placeholder="e.g. Annual Budget 2025" required></div>
      <div class="form-group"><label>Year</label><input id="df-year" name="year" type="number" value="<?= date('Y') ?>" min="1990" max="2099"></div>
      <div class="form-group"><label>Status</label>
        <select id="df-status" name="status">
          <option value="published">Published (public can download)</option>
          <option value="draft">Draft (hidden from public)</option>
        </select>
      </div>
      <div class="form-group full"><label>Description <span style="color:var(--muted);font-weight:400;">(optional)</span></label><input id="df-desc" name="description" placeholder="Brief description of this document"></div>
    </div>
    <div id="doc-alert" style="display:none;" class="alert"></div>
    <div style="display:flex;gap:10px;">
      <button type="submit" class="t-btn primary" id="upload-btn" style="padding:11px 28px;">Upload & Publish</button>
      <button type="button" class="t-btn" onclick="this.closest('.panel').style.display='none'">Cancel</button>
    </div>
  </form>
</div>

<!-- DOCUMENTS TABLE -->
<div class="panel">
  <div class="panel-header"><h2>All Documents (<?= $total ?>)</h2></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Title</th><th>Year</th><th>Size</th><th>Downloads</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if(empty($docs)): ?>
        <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:36px;">No documents yet. Click <strong>+ Upload Document</strong> above to add one.</td></tr>
        <?php else: foreach($docs as $d): ?>
        <tr>
          <td style="max-width:280px;">
            <strong style="display:block;font-size:.88rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= h($d['title']) ?></strong>
            <span style="font-size:.74rem;color:var(--muted);"><?= h($d['file_name']) ?></span>
          </td>
          <td style="font-family:'DM Mono',monospace;font-size:.82rem;"><?= h($d['year']) ?></td>
          <td style="font-family:'DM Mono',monospace;font-size:.8rem;"><?= human_size((int)$d['file_size']) ?></td>
          <td style="font-family:'DM Mono',monospace;font-size:.82rem;"><?= number_format((int)$d['downloads']) ?></td>
          <td><span class="badge <?= $d['status']==='published'?'badge-green':'badge-gold' ?>"><?= h($d['status']) ?></span></td>
          <td><div class="acts">
            <button class="act act-gold" onclick="toggleStatus(<?= $d['id'] ?>,'<?= $d['status']==='published'?'draft':'published' ?>')"><?= $d['status']==='published'?'Unpublish':'Publish' ?></button>
            <a class="act act-view" href="<?= $BP ?>/api/index.php?resource=documents&id=<?= $d['id'] ?>&action=download" target="_blank">Download</a>
            <button class="act act-del" onclick="deleteDoc(<?= $d['id'] ?>)">Delete</button>
          </div></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
  <?php if($pages>1): ?>
  <div style="display:flex;justify-content:center;gap:7px;margin-top:18px;flex-wrap:wrap;">
    <?php for($p=1;$p<=$pages;$p++): ?>
    <a href="?page=<?= $p ?>" style="padding:6px 13px;border-radius:7px;font-size:.8rem;font-weight:600;background:<?= $p===$pg?'var(--green)':'var(--card)' ?>;color:<?= $p===$pg?'#fff':'var(--text)' ?>;text-decoration:none;border:1px solid var(--border);"><?= $p ?></a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>

<script>
const extIcons={pdf:'📄',doc:'📝',docx:'📝',xls:'📊',xlsx:'📊'};

function handleFile(file){
  if(!file)return;
  const ext=file.name.split('.').pop().toLowerCase();
  document.getElementById('fp-icon').textContent=extIcons[ext]||'📄';
  document.getElementById('fp-name').textContent=file.name;
  document.getElementById('fp-size').textContent=(file.size/1024/1024).toFixed(2)+' MB';
  document.getElementById('file-prev').style.display='flex';
  if(!document.getElementById('df-title').value)
    document.getElementById('df-title').value=file.name.replace(/\.[^.]+$/,'');
}

function handleDrop(e){
  e.preventDefault();
  document.getElementById('drop-zone').classList.remove('drag');
  const file=e.dataTransfer.files[0];
  if(file){document.getElementById('doc-file').files=e.dataTransfer.files;handleFile(file);}
}

function clearFile(){
  document.getElementById('doc-file').value='';
  document.getElementById('file-prev').style.display='none';
}

async function uploadDoc(e){
  e.preventDefault();
  const btn=document.getElementById('upload-btn');
  const alertEl=document.getElementById('doc-alert');
  if(!document.getElementById('doc-file').files[0]){
    alertEl.className='alert alert-err';alertEl.style.display='block';alertEl.textContent='Please select a file to upload.';return;
  }
  btn.disabled=true;btn.textContent='Uploading…';
  try{
    const fd=new FormData(document.getElementById('doc-form'));
    const res=await api('POST',BP+'/api/index.php?resource=documents',fd,true);
    if(!res.success)throw new Error(res.error||'Upload failed');
    toast('Document uploaded ✓');
    setTimeout(()=>location.reload(),900);
  }catch(err){
    alertEl.className='alert alert-err';alertEl.style.display='block';alertEl.textContent=err.message;
    btn.disabled=false;btn.textContent='Upload & Publish';
  }
}

async function toggleStatus(id,newStatus){
  const res=await api('PUT',BP+'/api/index.php?resource=documents&id='+id,{status:newStatus});
  if(res.success){toast('Status updated ✓');setTimeout(()=>location.reload(),700);}else toast(res.error,'err');
}

async function deleteDoc(id){
  if(!await confirm2('Permanently delete this document and its file?'))return;
  const res=await api('DELETE',BP+'/api/index.php?resource=documents&id='+id);
  if(res.success){toast('Document deleted');setTimeout(()=>location.reload(),700);}else toast(res.error,'err');
}
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
