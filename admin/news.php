<?php
$adminPageTitle='News & Articles';
// Load config first so BASE_PATH is defined before use in $topbarAction
require_once dirname(__DIR__) . '/config.php';
$topbarAction='<a href="'.BASE_PATH.'/admin/news.php?action=new" class="t-btn primary">+ New Article</a>';
require_once __DIR__ . '/includes/admin_header.php';
$BP=BASE_PATH;

$action=$_GET['action']??'';
$editId=isset($_GET['edit'])?(int)$_GET['edit']:0;
$editItem=$editId?DB::one('SELECT * FROM news WHERE id=?',[$editId]):null;
if($editItem) $action='edit';
$cats=['News','Announcement','Notice','Event','Press Release'];
$pg=max(1,(int)($_GET['page']??1));$lim=15;$off=($pg-1)*$lim;
$filterStatus=$_GET['status']??'';
$statusWhere=$filterStatus?'WHERE n.status=?':'';
$statusParams=$filterStatus?[$filterStatus]:[];
$total=DB::count('SELECT COUNT(*) FROM news n '.($filterStatus?'WHERE n.status=?':''),$statusParams);
$pages=(int)ceil($total/$lim);
$allNews=DB::all("SELECT n.*,u.name as author FROM news n LEFT JOIN admin_users u ON u.id=n.author_id $statusWhere ORDER BY n.created_at DESC LIMIT $lim OFFSET $off",$statusParams);
?>

<!-- ARTICLE FORM -->
<div class="panel" id="form-panel" style="<?= in_array($action,['new','edit'])?'':'display:none' ?>">
  <div class="panel-header">
    <h2><?= $action==='edit'?'✏️ Edit Article':'+ New Article' ?></h2>
    <button class="t-btn" onclick="document.getElementById('form-panel').style.display='none'">✕ Close</button>
  </div>
  <form id="news-form" onsubmit="saveNews(event)">
    <input type="hidden" id="nf-id" value="<?= h($editItem['id']??'') ?>">
    <div class="form-group full">
      <label>Article Title *</label>
      <input id="nf-title" type="text" placeholder="Enter a clear, descriptive title" value="<?= h($editItem['title']??'') ?>" required>
    </div>
    <div class="form-grid">
      <div class="form-group">
        <label>Category</label>
        <select id="nf-cat">
          <?php foreach($cats as $c): ?><option value="<?= h($c) ?>" <?= ($editItem['category']??'')===$c?'selected':'' ?>><?= h($c) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select id="nf-status">
          <option value="draft" <?= ($editItem['status']??'draft')==='draft'?'selected':'' ?>>Draft (hidden)</option>
          <option value="published" <?= ($editItem['status']??'')==='published'?'selected':'' ?>>Published (public)</option>
          <option value="archived" <?= ($editItem['status']??'')==='archived'?'selected':'' ?>>Archived</option>
        </select>
      </div>
    </div>
    <div class="form-group full">
      <label>Summary / Excerpt <span style="color:var(--muted);font-weight:400;">(shown on news listing)</span></label>
      <input id="nf-excerpt" type="text" placeholder="One or two sentences summarising this article" value="<?= h($editItem['excerpt']??'') ?>">
    </div>
    <div class="form-group full">
      <label>Full Article Content *</label>
      <textarea id="nf-content" class="tall" placeholder="Write the full article here. You can use line breaks to separate paragraphs." required><?= h($editItem['content']??'') ?></textarea>
    </div>
    <!-- Featured image -->
    <div class="form-group full">
      <label>Featured Image <span style="color:var(--muted);font-weight:400;">(appears at top of article and on listing)</span></label>
      <div class="upload-zone" onclick="document.getElementById('nf-img-file').click()" id="img-zone">
        <div class="uz-icon">🖼️</div>
        <p>Click to upload photo — <strong>JPG, PNG or WEBP, max 5MB</strong></p>
        <?php if(!empty($editItem['featured_img'])): ?>
        <img src="<?= $BP ?>/<?= h($editItem['featured_img']) ?>" id="img-preview" style="max-height:140px;border-radius:8px;margin-top:12px;object-fit:cover;" onerror="this.style.display='none'">
        <?php else: ?><img id="img-preview" style="display:none;max-height:140px;border-radius:8px;margin-top:12px;"><?php endif; ?>
      </div>
      <input type="file" id="nf-img-file" accept="image/*" style="display:none;" onchange="previewImg(this)">
      <input type="hidden" id="nf-img-path" value="<?= h($editItem['featured_img']??'') ?>">
    </div>
    <div id="form-alert" style="display:none;" class="alert"></div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <button type="submit" class="t-btn primary" id="save-btn" style="padding:11px 28px;">Save Article</button>
      <button type="button" class="t-btn" onclick="document.getElementById('form-panel').style.display='none'">Cancel</button>
    </div>
  </form>
</div>

<!-- ARTICLES TABLE -->
<div class="panel">
  <div class="panel-header">
    <h2>All Articles (<?= $total ?>)</h2>
    <div style="display:flex;gap:7px;flex-wrap:wrap;">
      <?php foreach([''=>'All','published'=>'Published','draft'=>'Drafts','archived'=>'Archived'] as $sv=>$sl): ?>
      <a href="?status=<?= $sv ?>" class="t-btn <?= ($_GET['status']??'')===$sv?'primary':'' ?>" style="font-size:.74rem;padding:6px 11px;"><?= $sl ?></a>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Views</th><th>Published</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if(empty($allNews)): ?>
        <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:36px;">No articles yet. <a href="?action=new" style="color:var(--green);">Add one →</a></td></tr>
        <?php else: foreach($allNews as $n): ?>
        <tr>
          <td style="max-width:260px;"><strong style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= h($n['title']) ?></strong><span style="font-size:.74rem;color:var(--muted);">by <?= h($n['author']??'—') ?></span></td>
          <td><span class="badge badge-blue"><?= h($n['category']) ?></span></td>
          <td><span class="badge <?= $n['status']==='published'?'badge-green':($n['status']==='draft'?'badge-gold':'badge-gray') ?>"><?= h($n['status']) ?></span></td>
          <td style="font-family:'DM Mono',monospace;font-size:.78rem;"><?= number_format($n['views']) ?></td>
          <td style="font-size:.77rem;color:var(--muted);white-space:nowrap;"><?= $n['published_at']?fmt_date($n['published_at'],'d M Y'):'—' ?></td>
          <td><div class="acts">
            <button class="act act-edit" onclick="editNews(<?= $n['id'] ?>)">Edit</button>
            <a href="<?= $BP ?>/news.php?slug=<?= h($n['slug']) ?>" target="_blank" class="act act-view">View</a>
            <button class="act act-del" onclick="deleteNews(<?= $n['id'] ?>)">Delete</button>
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
const newsData=<?= json_encode(array_column($allNews,null,'id')) ?>;
function showForm(){document.getElementById('form-panel').style.display='block';document.getElementById('form-panel').scrollIntoView({behavior:'smooth'});}
function editNews(id){
  const n=newsData[id];if(!n)return;
  document.getElementById('nf-id').value=n.id;
  document.getElementById('nf-title').value=n.title;
  document.getElementById('nf-cat').value=n.category;
  document.getElementById('nf-status').value=n.status;
  document.getElementById('nf-excerpt').value=n.excerpt||'';
  document.getElementById('nf-content').value=n.content||'';
  document.getElementById('nf-img-path').value=n.featured_img||'';
  const prev=document.getElementById('img-preview');
  if(n.featured_img){prev.src=BP+'/'+n.featured_img;prev.style.display='block';}else{prev.style.display='none';}
  showForm();
}
function previewImg(input){
  if(input.files&&input.files[0]){
    const r=new FileReader();r.onload=e=>{const p=document.getElementById('img-preview');p.src=e.target.result;p.style.display='block';};r.readAsDataURL(input.files[0]);
  }
}
async function saveNews(e){
  e.preventDefault();
  const btn=document.getElementById('save-btn');
  const alertEl=document.getElementById('form-alert');
  const id=document.getElementById('nf-id').value;
  btn.disabled=true;btn.textContent='Saving…';
  try{
    let imgPath=document.getElementById('nf-img-path').value;
    const imgFile=document.getElementById('nf-img-file').files[0];
    if(imgFile){
      const fd=new FormData();fd.append('file',imgFile);fd.append('caption','News image');fd.append('category','Other');
      const r=await api('POST',BP+'/api/index.php?resource=media',fd,true);
      if(r.success)imgPath=r.data.path;else throw new Error(r.error||'Image upload failed');
    }
    const payload={title:document.getElementById('nf-title').value.trim(),category:document.getElementById('nf-cat').value,status:document.getElementById('nf-status').value,excerpt:document.getElementById('nf-excerpt').value.trim(),content:document.getElementById('nf-content').value.trim(),featured_img:imgPath};
    const method=id?'PUT':'POST';
    const url=id?BP+'/api/index.php?resource=news&id='+id:BP+'/api/index.php?resource=news';
    const res=await api(method,url,payload);
    if(!res.success)throw new Error(res.error||'Failed to save');
    toast(id?'Article updated ✓':'Article published ✓');
    setTimeout(()=>location.reload(),900);
  }catch(err){
    alertEl.className='alert alert-err';alertEl.style.display='block';alertEl.textContent=err.message;
    btn.disabled=false;btn.textContent='Save Article';
  }
}
async function deleteNews(id){
  if(!await confirm2('Delete this article? This cannot be undone.'))return;
  const res=await api('DELETE',BP+'/api/index.php?resource=news&id='+id);
  if(res.success){toast('Article deleted');setTimeout(()=>location.reload(),700);}else toast(res.error,'err');
}
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
