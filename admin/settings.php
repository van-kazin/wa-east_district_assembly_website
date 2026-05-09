<?php
$adminPageTitle='Site Settings';
require_once __DIR__ . '/includes/admin_header.php';
$BP=BASE_PATH;
$settings=[];
foreach(DB::all('SELECT setting_key,setting_value FROM site_settings') as $r) $settings[$r['setting_key']]=$r['setting_value'];
?>
<div class="panel">
  <div class="panel-header"><h2>🏛️ General Information</h2></div>
  <div class="form-grid">
    <div class="form-group"><label>Site / Assembly Name</label><input id="s-site_name" value="<?= h($settings['site_name']??'Wa East District Assembly') ?>"></div>
    <div class="form-group"><label>Tagline / Slogan</label><input id="s-tagline" value="<?= h($settings['tagline']??'') ?>"></div>
    <div class="form-group full"><label>About (short description — used on homepage and footer)</label><textarea id="s-about_short" style="height:90px;"><?= h($settings['about_short']??'') ?></textarea></div>
    <div class="form-group"><label>Phone Number</label><input id="s-phone" value="<?= h($settings['phone']??'') ?>"></div>
    <div class="form-group"><label>Email Address</label><input id="s-email" type="email" value="<?= h($settings['email']??'') ?>"></div>
    <div class="form-group full"><label>Physical Address</label><input id="s-address" value="<?= h($settings['address']??'') ?>"></div>
    <div class="form-group"><label>WhatsApp Number (with country code)</label><input id="s-whatsapp" placeholder="+233243274218" value="<?= h($settings['whatsapp']??'') ?>"></div>
    <div class="form-group"><label>Facebook Page URL</label><input id="s-facebook_url" placeholder="https://facebook.com/..." value="<?= h($settings['facebook_url']??'') ?>"></div>
    <div class="form-group"><label>Communities Count</label><input id="s-communities" value="<?= h($settings['communities']??'148+') ?>"></div>
    <div class="form-group"><label>Electoral Areas Count</label><input id="s-electoral_areas" value="<?= h($settings['electoral_areas']??'25') ?>"></div>
  </div>
  <button class="t-btn primary" onclick="saveSectionSettings(['site_name','tagline','about_short','phone','email','address','whatsapp','facebook_url','communities','electoral_areas'])" style="padding:11px 28px;">Save General Settings</button>
</div>

<!-- LOGO -->
<div class="panel">
  <div class="panel-header"><h2>🎨 Site Logo</h2></div>
  <div style="display:flex;align-items:center;gap:24px;flex-wrap:wrap;margin-bottom:20px;">
    <div style="width:100px;height:100px;border-radius:16px;border:2px solid var(--border);overflow:hidden;background:var(--card);display:flex;align-items:center;justify-content:center;">
      <?php if(!empty($settings['logo_path'])): ?>
      <img src="<?= $BP ?>/<?= h($settings['logo_path'] ?? '') ?>" id="logo-preview" style="width:100%;height:100%;object-fit:contain;" onerror="this.parentElement.innerHTML='<span style=\'font-size:2rem\'>🏛️</span>'">
      <?php else: ?><span style="font-size:2.5rem;" id="logo-preview-icon">🏛️</span><img id="logo-preview" style="display:none;width:100%;height:100%;object-fit:contain;"><?php endif; ?>
    </div>
    <div style="flex:1;min-width:200px;">
      <div class="upload-zone" onclick="document.getElementById('logo-file').click()">
        <div class="uz-icon">🖼️</div>
        <p>Upload your logo — <strong>PNG, SVG or JPG recommended</strong><br><small>Transparent background (PNG) works best</small></p>
      </div>
      <input type="file" id="logo-file" accept="image/*" style="display:none;" onchange="uploadLogo(this)">
    </div>
  </div>
  <div id="logo-alert" style="display:none;" class="alert"></div>
  <p style="font-size:.8rem;color:var(--muted);">Current path: <code id="logo-path-display"><?= h($settings['logo_path']??'Not set — default icon used') ?></code></p>
</div>

<!-- CHANGE PASSWORD -->
<div class="panel">
  <div class="panel-header"><h2>🔑 Change Your Password</h2></div>
  <div class="form-grid">
    <div class="form-group"><label>Current Password</label><input type="password" id="cp-cur" placeholder="Enter current password"></div>
    <div class="form-group"><label>New Password <span style="color:var(--muted);font-weight:400;">(min 8 characters)</span></label><input type="password" id="cp-new" placeholder="Enter new password"></div>
  </div>
  <div id="cp-alert" style="display:none;" class="alert"></div>
  <button class="t-btn primary" onclick="changePassword()" style="padding:11px 28px;">Change Password</button>
</div>

<script>
function val(id){return document.getElementById(id)?.value||'';}

async function saveSectionSettings(keys){
  const data={};
  keys.forEach(k=>{const el=document.getElementById('s-'+k);if(el)data[k]=el.value;});
  const res=await api('POST',BP+'/api/index.php?resource=settings',data);
  if(res.success)toast('Settings saved ✓');else toast(res.error,'err');
}

async function uploadLogo(input){
  const alertEl=document.getElementById('logo-alert');
  if(!input.files[0])return;
  const fd=new FormData();
  fd.append('file',input.files[0]);
  fd.append('caption','Site Logo');
  fd.append('category','Other');
  try{
    const r=await api('POST',BP+'/api/index.php?resource=media',fd,true);
    if(!r.success)throw new Error(r.error);
    const path=r.data.path;
    // Save to settings
    const sr=await api('POST',BP+'/api/index.php?resource=settings',{logo_path:path});
    if(!sr.success)throw new Error(sr.error);
    // Show preview
    const prev=document.getElementById('logo-preview');
    const icon=document.getElementById('logo-preview-icon');
    prev.src=BP+'/'+path;prev.style.display='block';prev.style.display='block';
    if(icon)icon.style.display='none';
    document.getElementById('logo-path-display').textContent=path;
    alertEl.className='alert alert-ok';alertEl.style.display='block';alertEl.textContent='✓ Logo uploaded and saved successfully.';
    toast('Logo updated ✓');
  }catch(e){
    alertEl.className='alert alert-err';alertEl.style.display='block';alertEl.textContent=e.message;
  }
}

async function changePassword(){
  const alertEl=document.getElementById('cp-alert');
  const cur=document.getElementById('cp-cur').value;
  const nw=document.getElementById('cp-new').value;
  if(!cur||!nw){alertEl.className='alert alert-err';alertEl.style.display='block';alertEl.textContent='Please fill in both fields.';return;}
  if(nw.length<8){alertEl.className='alert alert-err';alertEl.style.display='block';alertEl.textContent='New password must be at least 8 characters.';return;}
  const res=await api('POST',BP+'/api/index.php?resource=auth&action=change-password',{current:cur,new:nw});
  if(res.success){alertEl.className='alert alert-ok';alertEl.style.display='block';alertEl.textContent='✓ Password changed successfully.';document.getElementById('cp-cur').value='';document.getElementById('cp-new').value='';toast('Password changed ✓');}
  else{alertEl.className='alert alert-err';alertEl.style.display='block';alertEl.textContent=res.error||'Failed to change password.';}
}
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
