<?php
$adminPageTitle = 'Assembly Members';
$topbarAction   = '<button class="t-btn primary" onclick="document.getElementById(\'form-panel\').style.display=\'block\'">+ Add Member</button>';
require_once __DIR__ . '/includes/admin_header.php';
$BP=BASE_PATH;

$members = DB::all('SELECT * FROM assembly_members ORDER BY is_executive DESC, sort_order ASC, electoral_area ASC');
?>

<div class="panel" id="form-panel" style="display:none;">
  <div class="panel-header">
    <h2>+ Add Assembly Member</h2>
    <button class="t-btn" onclick="this.closest('.panel').style.display='none'">✕ Close</button>
  </div>
  <form id="member-form" onsubmit="saveMember(event)" enctype="multipart/form-data">
    <div class="form-grid">
      <div class="form-group"><label>Full Name *</label><input id="mf-name" name="name" placeholder="e.g. Abdul-Latif Issahaku" required></div>
      <div class="form-group"><label>Title</label>
        <select id="mf-title" name="title"><option>Hon.</option><option>Dr.</option><option>Mr.</option><option>Mrs.</option><option>Ms.</option></select>
      </div>
      <div class="form-group"><label>Role / Position *</label><input id="mf-role" name="role" placeholder="e.g. Elected Representative"></div>
      <div class="form-group"><label>Electoral Area</label><input id="mf-area" name="electoral_area" placeholder="e.g. Funsi"></div>
      <div class="form-group"><label>Phone</label><input id="mf-phone" name="phone" placeholder="+233 XXX XXX XXX"></div>
      <div class="form-group"><label>Email</label><input id="mf-email" name="email" type="email" placeholder="member@example.com"></div>
      <div class="form-group"><label>Is Executive?</label>
        <select id="mf-exec" name="is_executive"><option value="0">No — Regular Member</option><option value="1">Yes — Executive</option></select>
      </div>
      <div class="form-group"><label>Sort Order</label><input id="mf-sort" name="sort_order" type="number" value="99"></div>
      <div class="form-group full">
        <label>Profile Photo</label>
        <div class="upload-zone" onclick="document.getElementById('mf-photo').click()">
          <div class="uz-icon">📷</div><p>Click to upload photo <strong>(JPG/PNG, max 5MB)</strong></p>
          <img id="mf-preview" style="display:none;max-height:100px;border-radius:50%;margin-top:10px;" alt="">
        </div>
        <input type="file" id="mf-photo" name="photo" accept="image/*" style="display:none;" onchange="previewPhoto(this)">
      </div>
    </div>
    <div id="form-alert" style="display:none;" class="alert"></div>
    <div style="display:flex;gap:12px;">
      <button type="submit" class="t-btn primary" id="save-btn">Save Member</button>
      <button type="button" class="t-btn" onclick="this.closest('.panel').style.display='none'">Cancel</button>
    </div>
  </form>
</div>

<div class="panel">
  <div class="panel-header"><h2>All Members (<?= count($members) ?>)</h2></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Photo</th><th>Name</th><th>Role</th><th>Electoral Area</th><th>Type</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if(empty($members)): ?>
        <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:40px;">No members yet.</td></tr>
        <?php else: foreach($members as $m): ?>
        <tr>
          <td>
            <div style="width:38px;height:38px;border-radius:50%;overflow:hidden;background:var(--card);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;">
              <?php if($m['photo']): ?>
              <img src="<?= $BP ?>/<?= h($m['photo']) ?>" style="width:100%;height:100%;object-fit:cover;" onerror="this.parentElement.innerHTML='👤'">
              <?php else: ?>👤<?php endif; ?>
            </div>
          </td>
          <td><strong><?= h($m['title'].' '.$m['name']) ?></strong></td>
          <td style="font-size:.82rem;color:var(--muted);"><?= h($m['role']) ?></td>
          <td style="font-size:.82rem;"><?= h($m['electoral_area']) ?></td>
          <td><span class="badge <?= $m['is_executive']?'badge-gold':'badge-blue' ?>"><?= $m['is_executive']?'Executive':'Member' ?></span></td>
          <td><div class="acts">
            <button class="act act-del" onclick="deleteMember(<?= $m['id'] ?>)">Remove</button>
          </div></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function previewPhoto(input) {
  if(input.files && input.files[0]) {
    const r=new FileReader(); r.onload=e=>{const p=document.getElementById('mf-preview');p.src=e.target.result;p.style.display='block';};
    r.readAsDataURL(input.files[0]);
  }
}
async function saveMember(e) {
  e.preventDefault();
  const btn=document.getElementById('save-btn');
  const alertEl=document.getElementById('form-alert');
  btn.disabled=true; btn.textContent='Saving…';
  try {
    const fd=new FormData(document.getElementById('member-form'));
    const res=await api('POST',BP+'/api/index.php?resource=members',fd,true);
    if(!res.success) throw new Error(res.error);
    toast('Member added ✓'); setTimeout(()=>location.reload(),800);
  } catch(err) {
    alertEl.className='alert alert-err'; alertEl.style.display='block'; alertEl.textContent=err.message;
    btn.disabled=false; btn.textContent='Save Member';
  }
}
async function deleteMember(id) {
  if(!await confirm2('Remove this assembly member?')) return;
  const res=await api('DELETE',BP+'/api/index.php?resource=members&id='+id);
  if(res.success){toast('Member removed');setTimeout(()=>location.reload(),700);}else toast(res.error,'err');
}
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
