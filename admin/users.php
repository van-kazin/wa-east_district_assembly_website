<?php
$adminPageTitle = 'Admin Users';
$topbarAction   = '<button class="t-btn primary" onclick="document.getElementById(\'form-panel\').style.display=\'block\'">+ Add User</button>';
require_once __DIR__ . '/includes/admin_header.php';
$BP=BASE_PATH;
require_role('superadmin');
$users = DB::all('SELECT id,name,email,role,department,last_login,is_active,created_at FROM admin_users ORDER BY id');
?>

<div class="panel" id="form-panel" style="display:none;">
  <div class="panel-header">
    <h2>+ Add Admin User</h2>
    <button class="t-btn" onclick="this.closest('.panel').style.display='none'">✕ Close</button>
  </div>
  <div class="form-grid">
    <div class="form-group"><label>Full Name *</label><input id="uf-name" placeholder="Full name"></div>
    <div class="form-group"><label>Email Address *</label><input id="uf-email" type="email" placeholder="user@waeastda.gov.gh"></div>
    <div class="form-group"><label>Password *</label><input id="uf-pass" type="password" placeholder="Minimum 8 characters"></div>
    <div class="form-group"><label>Role</label>
      <select id="uf-role">
        <option value="viewer">Viewer (read-only)</option>
        <option value="editor" selected>Editor (add/edit)</option>
        <option value="superadmin">Super Admin (full access)</option>
      </select>
    </div>
    <div class="form-group full"><label>Department</label><input id="uf-dept" placeholder="e.g. Planning Unit"></div>
  </div>
  <div id="form-alert" style="display:none;" class="alert"></div>
  <button class="t-btn primary" onclick="addUser()">Create User</button>
</div>

<div class="panel">
  <div class="panel-header"><h2>All Admin Users (<?= count($users) ?>)</h2></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Department</th><th>Last Login</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($users as $u): ?>
        <tr>
          <td><strong><?= h($u['name']) ?></strong></td>
          <td style="font-size:.83rem;color:var(--muted);"><?= h($u['email']) ?></td>
          <td><span class="badge <?= $u['role']==='superadmin'?'badge-red':($u['role']==='editor'?'badge-blue':'badge-gray') ?>"><?= h($u['role']) ?></span></td>
          <td style="font-size:.82rem;color:var(--muted);"><?= h($u['department']??'—') ?></td>
          <td style="font-size:.8rem;color:var(--muted);white-space:nowrap;"><?= $u['last_login'] ? fmt_date($u['last_login'],'d M Y H:i') : 'Never' ?></td>
          <td><span class="badge <?= $u['is_active']?'badge-green':'badge-gray' ?>"><?= $u['is_active']?'Active':'Inactive' ?></span></td>
          <td><div class="acts">
            <?php if($u['id'] !== (int)($_SESSION['admin_id']??0)): ?>
            <button class="act act-edit" onclick="toggleActive(<?= $u['id'] ?>,<?= $u['is_active']?0:1 ?>)"><?= $u['is_active']?'Deactivate':'Activate' ?></button>
            <button class="act act-del" onclick="deleteUser(<?= $u['id'] ?>)">Delete</button>
            <?php else: ?>
            <span style="font-size:.78rem;color:var(--muted);">Current user</span>
            <?php endif; ?>
          </div></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
async function addUser() {
  const alertEl = document.getElementById('form-alert');
  const payload = {
    name: document.getElementById('uf-name').value.trim(),
    email: document.getElementById('uf-email').value.trim(),
    password: document.getElementById('uf-pass').value,
    role: document.getElementById('uf-role').value,
    department: document.getElementById('uf-dept').value.trim(),
  };
  if(!payload.name||!payload.email||!payload.password){alertEl.className='alert alert-err';alertEl.style.display='block';alertEl.textContent='Name, email and password are required.';return;}
  const res=await api('POST',BP+'/api/index.php?resource=users',payload);
  if(res.success){toast('User created ✓');setTimeout(()=>location.reload(),800);}
  else{alertEl.className='alert alert-err';alertEl.style.display='block';alertEl.textContent=res.error;}
}
async function toggleActive(id,val){
  const res=await api('PUT',BP+'/api/index.php?resource=users&id='+id,{is_active:val});
  if(res.success){toast('User updated ✓');setTimeout(()=>location.reload(),700);}else toast(res.error,'err');
}
async function deleteUser(id){
  if(!await confirm2('Permanently delete this user?'))return;
  const res=await api('DELETE',BP+'/api/index.php?resource=users&id='+id);
  if(res.success){toast('User deleted');setTimeout(()=>location.reload(),700);}else toast(res.error,'err');
}
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
