<?php
$adminPageTitle = 'Activity Log';
require_once __DIR__ . '/includes/admin_header.php';
$log = DB::all('SELECT a.*,u.name as user_name FROM activity_log a LEFT JOIN admin_users u ON u.id=a.user_id ORDER BY a.created_at DESC LIMIT 200');
?>
<div class="panel">
  <div class="panel-header"><h2>📋 Activity Log (last 200 entries)</h2></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Date & Time</th><th>User</th><th>Action</th><th>Type</th><th>IP Address</th></tr></thead>
      <tbody>
        <?php if(empty($log)): ?>
        <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:40px;">No activity recorded yet.</td></tr>
        <?php else: foreach($log as $a): ?>
        <tr>
          <td style="font-family:'DM Mono',monospace;font-size:.78rem;white-space:nowrap;"><?= fmt_date($a['created_at'],'d M Y H:i') ?></td>
          <td><strong><?= h($a['user_name'] ?? 'System') ?></strong></td>
          <td><?= h($a['action']) ?></td>
          <td style="font-size:.8rem;color:var(--muted);"><?= h($a['entity_type'] ?: '—') ?></td>
          <td style="font-family:'DM Mono',monospace;font-size:.76rem;color:var(--muted);"><?= h($a['ip_address'] ?: '—') ?></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
