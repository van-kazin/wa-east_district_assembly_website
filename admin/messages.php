<?php
$adminPageTitle = 'Contact Messages';
require_once __DIR__ . '/includes/admin_header.php';
$BP=BASE_PATH;

$filter = $_GET['status'] ?? '';
$where  = $filter ? 'WHERE status=?' : '';
$params = $filter ? [$filter] : [];
$msgs   = DB::all("SELECT * FROM contact_messages $where ORDER BY created_at DESC", $params);
$counts = [
  'all'     => DB::count('SELECT COUNT(*) FROM contact_messages'),
  'new'     => DB::count("SELECT COUNT(*) FROM contact_messages WHERE status='new'"),
  'read'    => DB::count("SELECT COUNT(*) FROM contact_messages WHERE status='read'"),
  'replied' => DB::count("SELECT COUNT(*) FROM contact_messages WHERE status='replied'"),
];
?>

<div class="panel">
  <div class="panel-header">
    <h2>Messages Inbox (<?= $counts['all'] ?>)</h2>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <?php foreach([''=>'All ('.$counts['all'].')','new'=>'New ('.$counts['new'].')','read'=>'Read ('.$counts['read'].')','replied'=>'Replied ('.$counts['replied'].')'] as $s=>$lbl): ?>
      <a href="?status=<?= $s ?>" class="t-btn <?= $filter===$s?'primary':'' ?>" style="font-size:.76rem;padding:6px 12px;"><?= $lbl ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if(empty($msgs)): ?>
  <div style="text-align:center;padding:60px;color:var(--muted);">No messages <?= $filter ? "with status '$filter'" : '' ?> yet.</div>
  <?php else: ?>
  <div style="display:flex;flex-direction:column;gap:12px;">
    <?php foreach($msgs as $m): ?>
    <div style="background:<?= $m['status']==='new'?'rgba(26,92,46,.04)':'var(--white)' ?>;border:1px solid <?= $m['status']==='new'?'rgba(26,92,46,.25)':'var(--border)' ?>;border-radius:var(--radius-sm);padding:20px 24px;" id="msg-<?= $m['id'] ?>">
      <div style="display:flex;justify-content:space-between;align-items:start;gap:16px;flex-wrap:wrap;">
        <div style="flex:1;min-width:0;">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;flex-wrap:wrap;">
            <strong style="color:var(--dark);font-size:.97rem;"><?= h($m['name']) ?></strong>
            <span class="badge <?= $m['status']==='new'?'badge-green':($m['status']==='replied'?'badge-blue':'badge-gray') ?>"><?= h($m['status']) ?></span>
            <span style="color:var(--muted);font-size:.78rem;"><?= fmt_date($m['created_at'],'d M Y, H:i') ?></span>
          </div>
          <div style="font-size:.84rem;color:var(--muted);margin-bottom:6px;">
            <?= $m['email']?'✉ '.h($m['email']).' &nbsp;':'' ?><?= $m['phone']?'📞 '.h($m['phone']).' &nbsp;':'' ?>
          </div>
          <div style="font-weight:600;color:var(--dark);font-size:.9rem;margin-bottom:8px;">Re: <?= h($m['subject']) ?></div>
          <div style="color:var(--text);font-size:.92rem;line-height:1.65;white-space:pre-wrap;"><?= h($m['message']) ?></div>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;flex-shrink:0;">
          <?php if($m['email']): ?>
          <a href="mailto:<?= h($m['email']) ?>?subject=Re: <?= urlencode($m['subject']) ?>" class="act act-view" style="text-align:center;">Reply via Email</a>
          <?php endif; ?>
          <?php if($m['phone']): ?>
          <a href="tel:<?= h($m['phone']) ?>" class="act act-edit" style="text-align:center;">Call</a>
          <?php endif; ?>
          <select onchange="updateStatus(<?= $m['id'] ?>,this.value)" style="padding:6px 10px;border:1.5px solid var(--border);border-radius:7px;font-size:.78rem;font-family:'DM Sans',sans-serif;">
            <?php foreach(['new','read','replied','archived'] as $s): ?>
            <option value="<?= $s ?>" <?= $m['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
          </select>
          <button class="act act-del" onclick="deleteMsg(<?= $m['id'] ?>)">Delete</button>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<script>
async function updateStatus(id, status) {
  const res = await api('PUT',BP+'/api/index.php?resource=messages&id='+id,{status});
  if(res.success) toast('Status updated ✓');
  else toast(res.error,'err');
}
async function deleteMsg(id) {
  if(!await confirm2('Delete this message permanently?')) return;
  const res = await api('DELETE',BP+'/api/index.php?resource=messages&id='+id);
  if(res.success){ document.getElementById('msg-'+id).remove(); toast('Message deleted'); }
  else toast(res.error,'err');
}
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
