<?php
$adminPageTitle = 'Projects';
require_once dirname(__DIR__) . '/config.php';
$topbarAction   = '<a href="'.BASE_PATH.'/admin/projects.php?action=new" class="t-btn primary">+ Add Project</a>';
require_once __DIR__ . '/includes/admin_header.php';
$BP=BASE_PATH;

$action   = $_GET['action'] ?? '';
$editId   = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editItem = $editId ? DB::one('SELECT * FROM projects WHERE id=?',[$editId]) : null;
if($editItem) $action='edit';
$projects = DB::all('SELECT p.*,u.name as creator FROM projects p LEFT JOIN admin_users u ON u.id=p.created_by ORDER BY p.year DESC,p.created_at DESC');
$sectors  = ['Health','Education','Agriculture','Works','Water','Social','Finance','Environment','Other'];
?>

<div class="panel" id="form-panel" style="<?= in_array($action,['new','edit'])?'':'display:none' ?>">
  <div class="panel-header">
    <h2><?= $action==='edit'?'✏️ Edit Project':'+ New Project' ?></h2>
    <button class="t-btn" onclick="document.getElementById('form-panel').style.display='none'">✕ Close</button>
  </div>
  <form onsubmit="saveProject(event)">
    <input type="hidden" id="pf-id" value="<?= $editItem['id']??'' ?>">
    <div class="form-grid">
      <div class="form-group full"><label>Title <span style="color:var(--red)">*</span></label><input id="pf-title" placeholder="Project title" value="<?= h($editItem['title']??'') ?>" required></div>
      <div class="form-group"><label>Sector</label>
        <select id="pf-sector"><?php foreach($sectors as $s): ?><option <?= ($editItem['sector']??'')===$s?'selected':'' ?>><?= h($s) ?></option><?php endforeach; ?></select>
      </div>
      <div class="form-group"><label>Status</label>
        <select id="pf-status">
          <?php foreach(['planned','ongoing','completed','suspended'] as $s): ?><option value="<?= $s ?>" <?= ($editItem['status']??'')===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group full"><label>Description</label><textarea id="pf-desc"><?= h($editItem['description']??'') ?></textarea></div>
      <div class="form-group"><label>Location</label><input id="pf-location" placeholder="e.g. Funsi" value="<?= h($editItem['location']??'') ?>"></div>
      <div class="form-group"><label>Contractor</label><input id="pf-contractor" placeholder="Contractor name" value="<?= h($editItem['contractor']??'') ?>"></div>
      <div class="form-group"><label>Budget (GHS)</label><input id="pf-budget" type="number" step="0.01" value="<?= h($editItem['budget']??'') ?>"></div>
      <div class="form-group"><label>Year</label><input id="pf-year" type="number" value="<?= h($editItem['year']??date('Y')) ?>"></div>
      <div class="form-group"><label>Start Date</label><input id="pf-start" type="date" value="<?= h($editItem['start_date']??'') ?>"></div>
      <div class="form-group"><label>End Date</label><input id="pf-end" type="date" value="<?= h($editItem['end_date']??'') ?>"></div>
    </div>
    <div id="form-alert" style="display:none;" class="alert"></div>
    <div style="display:flex;gap:12px;"><button type="submit" class="t-btn primary" id="proj-btn">Save Project</button><button type="button" class="t-btn" onclick="document.getElementById('form-panel').style.display='none'">Cancel</button></div>
  </form>
</div>

<div class="panel">
  <div class="panel-header"><h2>All Projects (<?= count($projects) ?>)</h2></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Title</th><th>Sector</th><th>Location</th><th>Year</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if(empty($projects)): ?>
        <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:40px;">No projects yet. <a href="?action=new" style="color:var(--green);">Add one →</a></td></tr>
        <?php else: foreach($projects as $p): ?>
        <tr>
          <td><strong style="display:block;max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= h($p['title']) ?></strong></td>
          <td><?= h($p['sector']) ?></td>
          <td style="font-size:.82rem;color:var(--muted);"><?= h($p['location']??'—') ?></td>
          <td style="font-family:'DM Mono',monospace;font-size:.82rem;"><?= h($p['year']) ?></td>
          <td><span class="badge <?= $p['status']==='completed'?'badge-green':($p['status']==='ongoing'?'badge-blue':($p['status']==='planned'?'badge-gold':'badge-red')) ?>"><?= h($p['status']) ?></span></td>
          <td><div class="acts">
            <button class="act act-edit" onclick="editProject(<?= $p['id'] ?>)">Edit</button>
            <button class="act act-del" onclick="deleteProject(<?= $p['id'] ?>)">Delete</button>
          </div></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
const pdata = <?= json_encode(array_column($projects,null,'id')) ?>;
function showForm(){document.getElementById('form-panel').style.display='block';document.getElementById('form-panel').scrollIntoView({behavior:'smooth'});}
function editProject(id){
  const p=pdata[id]; if(!p) return;
  document.getElementById('pf-id').value       = p.id;
  document.getElementById('pf-title').value    = p.title;
  document.getElementById('pf-sector').value   = p.sector;
  document.getElementById('pf-status').value   = p.status;
  document.getElementById('pf-desc').value     = p.description||'';
  document.getElementById('pf-location').value = p.location||'';
  document.getElementById('pf-contractor').value=p.contractor||'';
  document.getElementById('pf-budget').value   = p.budget||'';
  document.getElementById('pf-year').value     = p.year;
  document.getElementById('pf-start').value    = p.start_date||'';
  document.getElementById('pf-end').value      = p.end_date||'';
  showForm();
}
async function saveProject(e){
  e.preventDefault();
  const btn=document.getElementById('proj-btn');
  const id=document.getElementById('pf-id').value;
  btn.disabled=true;btn.textContent='Saving…';
  try{
    const payload={
      title:document.getElementById('pf-title').value,
      sector:document.getElementById('pf-sector').value,
      status:document.getElementById('pf-status').value,
      description:document.getElementById('pf-desc').value,
      location:document.getElementById('pf-location').value,
      contractor:document.getElementById('pf-contractor').value,
      budget:document.getElementById('pf-budget').value||null,
      year:parseInt(document.getElementById('pf-year').value),
      start_date:document.getElementById('pf-start').value||null,
      end_date:document.getElementById('pf-end').value||null,
    };
    const res=await api(id?'PUT':'POST',id?BP+'/api/index.php?resource=projects&id='+id:BP+'/api/index.php?resource=projects',payload);
    if(!res.success)throw new Error(res.error);
    toast(id?'Project updated ✓':'Project added ✓');
    setTimeout(()=>location.reload(),800);
  }catch(err){
    const a=document.getElementById('form-alert');a.className='alert alert-err';a.style.display='block';a.textContent=err.message;
    btn.disabled=false;btn.textContent='Save Project';
  }
}
async function deleteProject(id){
  if(!await confirm2('Delete this project?'))return;
  const res=await api('DELETE',BP+'/api/index.php?resource=projects&id='+id);
  if(res.success){toast('Project deleted');setTimeout(()=>location.reload(),700);}else toast(res.error,'err');
}
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
