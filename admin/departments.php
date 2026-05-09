<?php
$adminPageTitle='Departments';
$topbarAction='<button class="t-btn primary" onclick="document.getElementById(\'form-panel\').style.display=\'block\';document.getElementById(\'form-panel\').scrollIntoView({behavior:\'smooth\'})">+ Add Department</button>';
require_once __DIR__ . '/includes/admin_header.php';
$BP=BASE_PATH;
$depts=DB::all('SELECT * FROM departments ORDER BY sort_order,id');
?>

<!-- FORM -->
<div class="panel" id="form-panel" style="display:none;">
  <div class="panel-header"><h2>+ Add / Edit Department</h2><button class="t-btn" onclick="this.closest('.panel').style.display='none'">✕ Close</button></div>
  <form onsubmit="saveDept(event)">
    <input type="hidden" id="df-id">
    <div class="form-grid">
      <div class="form-group full"><label>Department Name *</label><input id="df-name" placeholder="e.g. Ghana Health Service (GHS)" required></div>
      <div class="form-group full"><label>Description</label><textarea id="df-desc" style="height:90px;" placeholder="What this department does…"></textarea></div>
      <div class="form-group"><label>Department Head / Director</label><input id="df-head" placeholder="e.g. District Director of Health"></div>
      <div class="form-group"><label>Phone</label><input id="df-phone" placeholder="+233 XXX XXX XXX"></div>
      <div class="form-group"><label>Email</label><input id="df-email" type="email" placeholder="dept@waeastda.gov.gh"></div>
      <div class="form-group"><label>Icon (emoji)</label><input id="df-icon" placeholder="🏥" maxlength="4" style="font-size:1.4rem;width:80px;text-align:center;"></div>
      <div class="form-group"><label>Sort Order</label><input id="df-sort" type="number" value="99" min="1"></div>
      <div class="form-group"><label>Status</label>
        <select id="df-active"><option value="1">Active</option><option value="0">Inactive (hidden)</option></select>
      </div>
    </div>
    <div id="df-alert" style="display:none;" class="alert"></div>
    <div style="display:flex;gap:10px;">
      <button type="submit" class="t-btn primary" id="df-btn" style="padding:11px 28px;">Save Department</button>
      <button type="button" class="t-btn" onclick="this.closest('.panel').style.display='none'">Cancel</button>
    </div>
  </form>
</div>

<!-- TABLE -->
<div class="panel">
  <div class="panel-header"><h2>All Departments (<?= count($depts) ?>)</h2></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Icon</th><th>Name</th><th>Head</th><th>Contact</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if(empty($depts)): ?>
        <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:36px;">No departments yet. <a href="#" onclick="document.getElementById('form-panel').style.display='block'" style="color:var(--green);">Add one →</a></td></tr>
        <?php else: foreach($depts as $d): ?>
        <tr>
          <td style="font-size:1.4rem;text-align:center;"><?= h($d['icon']??'🏛️') ?></td>
          <td><strong style="font-size:.88rem;"><?= h($d['name']) ?></strong><br><span style="font-size:.74rem;color:var(--muted);"><?= h(mb_strimwidth($d['description']??'',0,60,'…')) ?></span></td>
          <td style="font-size:.82rem;color:var(--muted);"><?= h($d['head_name']??'—') ?></td>
          <td style="font-size:.78rem;color:var(--muted);"><?= h($d['phone']??'') ?><?= $d['email']?'<br>'.h($d['email']):'' ?></td>
          <td style="font-family:'DM Mono',monospace;font-size:.82rem;text-align:center;"><?= $d['sort_order'] ?></td>
          <td><span class="badge <?= $d['is_active']?'badge-green':'badge-gray' ?>"><?= $d['is_active']?'Active':'Hidden' ?></span></td>
          <td><div class="acts">
            <button class="act act-edit" onclick="editDept(<?= $d['id'] ?>)">Edit</button>
            <button class="act act-del" onclick="deleteDept(<?= $d['id'] ?>)">Delete</button>
          </div></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
const deptData=<?= json_encode(array_column($depts,null,'id')) ?>;
function editDept(id){
  const d=deptData[id];if(!d)return;
  document.getElementById('df-id').value=d.id;
  document.getElementById('df-name').value=d.name||'';
  document.getElementById('df-desc').value=d.description||'';
  document.getElementById('df-head').value=d.head_name||'';
  document.getElementById('df-phone').value=d.phone||'';
  document.getElementById('df-email').value=d.email||'';
  document.getElementById('df-icon').value=d.icon||'🏛️';
  document.getElementById('df-sort').value=d.sort_order||99;
  document.getElementById('df-active').value=d.is_active?'1':'0';
  document.getElementById('form-panel').style.display='block';
  document.getElementById('form-panel').scrollIntoView({behavior:'smooth'});
}
async function saveDept(e){
  e.preventDefault();
  const btn=document.getElementById('df-btn');
  const alertEl=document.getElementById('df-alert');
  const id=document.getElementById('df-id').value;
  btn.disabled=true;btn.textContent='Saving…';
  try{
    const payload={
      name:document.getElementById('df-name').value.trim(),
      description:document.getElementById('df-desc').value.trim(),
      head_name:document.getElementById('df-head').value.trim(),
      phone:document.getElementById('df-phone').value.trim(),
      email:document.getElementById('df-email').value.trim(),
      icon:document.getElementById('df-icon').value.trim()||'🏛️',
      sort_order:parseInt(document.getElementById('df-sort').value)||99,
      is_active:parseInt(document.getElementById('df-active').value),
    };
    const method=id?'PUT':'POST';
    const url=id?BP+'/api/index.php?resource=departments&id='+id:BP+'/api/index.php?resource=departments';
    const res=await api(method,url,payload);
    if(!res.success)throw new Error(res.error||'Save failed');
    toast(id?'Department updated ✓':'Department added ✓');
    setTimeout(()=>location.reload(),800);
  }catch(err){
    alertEl.className='alert alert-err';alertEl.style.display='block';alertEl.textContent=err.message;
    btn.disabled=false;btn.textContent='Save Department';
  }
}
async function deleteDept(id){
  if(!await confirm2('Delete this department?'))return;
  const res=await api('DELETE',BP+'/api/index.php?resource=departments&id='+id);
  if(res.success){toast('Deleted');setTimeout(()=>location.reload(),700);}else toast(res.error,'err');
}
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
