<?php
$adminPageTitle='Dashboard';
require_once __DIR__ . '/includes/admin_header.php';
$stats=[
  'docs'  =>DB::count("SELECT COUNT(*) FROM documents WHERE status='published'"),
  'news'  =>DB::count("SELECT COUNT(*) FROM news WHERE status='published'"),
  'media' =>DB::count("SELECT COUNT(*) FROM media"),
  'msgs'  =>DB::count("SELECT COUNT(*) FROM contact_messages WHERE status='new'"),
  'dl'    =>DB::count("SELECT COUNT(*) FROM download_log"),
  'proj'  =>DB::count("SELECT COUNT(*) FROM projects"),
];
$recentNews=DB::all("SELECT id,title,category,status,published_at FROM news ORDER BY created_at DESC LIMIT 5");
$recentMsgs=DB::all("SELECT id,name,subject,status,created_at FROM contact_messages ORDER BY created_at DESC LIMIT 5");
$activity  =DB::all("SELECT a.*,u.name as uname FROM activity_log a LEFT JOIN admin_users u ON u.id=a.user_id ORDER BY a.created_at DESC LIMIT 8");
?>
<div class="stat-grid">
  <div class="stat-card"><div class="val"><?= $stats['docs'] ?></div><div class="key">📄 Documents</div></div>
  <div class="stat-card"><div class="val"><?= $stats['news'] ?></div><div class="key">📰 News Articles</div></div>
  <div class="stat-card"><div class="val"><?= $stats['media'] ?></div><div class="key">🖼️ Media Items</div></div>
  <div class="stat-card"><div class="val"><?= $stats['msgs'] ?></div><div class="key">💬 New Messages</div></div>
</div>

<div style="display:grid;gap:18px;grid-template-columns:1fr;" id="dash-grid">
  <!-- Quick actions -->
  <div class="panel">
    <div class="panel-header"><h2>⚡ Quick Actions</h2></div>
    <div style="display:grid;gap:10px;grid-template-columns:repeat(2,1fr);" id="qa-grid">
      <a href="<?= $BP ?>/admin/news.php?action=new" class="t-btn primary" style="justify-content:center;padding:12px;">+ Add News Article</a>
      <a href="<?= $BP ?>/admin/documents.php?action=new" class="t-btn" style="justify-content:center;padding:12px;background:var(--blue);color:#fff;border-color:var(--blue);">+ Upload Document</a>
      <a href="<?= $BP ?>/admin/media.php?action=new" class="t-btn" style="justify-content:center;padding:12px;background:var(--purple);color:#fff;border-color:var(--purple);">+ Add Media</a>
      <a href="<?= $BP ?>/admin/carousel.php" class="t-btn gold" style="justify-content:center;padding:12px;">🎠 Edit Carousel</a>
      <a href="<?= $BP ?>/admin/page_content.php" class="t-btn" style="justify-content:center;padding:12px;background:#2c6e49;color:#fff;border-color:#2c6e49;">✏️ Edit Page Text</a>
      <a href="<?= $BP ?>/admin/settings.php" class="t-btn" style="justify-content:center;padding:12px;background:#555;color:#fff;border-color:#555;">⚙️ Site Settings</a>
    </div>
    <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border);display:flex;gap:14px;font-size:.8rem;color:var(--muted);flex-wrap:wrap;">
      <span>📥 Total Downloads: <strong style="color:var(--dark);"><?= number_format($stats['dl']) ?></strong></span>
      <span>🏗️ Projects: <strong style="color:var(--dark);"><?= $stats['proj'] ?></strong></span>
    </div>
  </div>

  <!-- Recent messages -->
  <div class="panel">
    <div class="panel-header"><h2>💬 Recent Messages</h2><a href="<?= $BP ?>/admin/messages.php" class="t-btn" style="font-size:.76rem;">View All</a></div>
    <?php if(empty($recentMsgs)): ?><p style="color:var(--muted);font-size:.86rem;text-align:center;padding:20px;">No messages yet.</p>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:8px;">
      <?php foreach($recentMsgs as $m): ?>
      <a href="<?= $BP ?>/admin/messages.php" style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;background:var(--card);border-radius:8px;gap:12px;text-decoration:none;">
        <div style="flex:1;min-width:0;">
          <div style="font-weight:600;font-size:.84rem;color:var(--dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= h($m['name']) ?></div>
          <div style="font-size:.74rem;color:var(--muted);"><?= h($m['subject']) ?></div>
        </div>
        <span class="badge <?= $m['status']==='new'?'badge-red':'badge-gray' ?>"><?= h($m['status']) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Recent news -->
<div class="panel">
  <div class="panel-header"><h2>📰 Recent News</h2><a href="<?= $BP ?>/admin/news.php" class="t-btn" style="font-size:.76rem;">Manage All</a></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php if(empty($recentNews)): ?>
        <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:28px;">No articles yet. <a href="<?= $BP ?>/admin/news.php?action=new" style="color:var(--green);">Add one →</a></td></tr>
        <?php else: foreach($recentNews as $n): ?>
        <tr>
          <td><a href="<?= $BP ?>/admin/news.php?edit=<?= $n['id'] ?>" style="color:var(--green);font-weight:600;"><?= h(mb_strimwidth($n['title'],0,55,'…')) ?></a></td>
          <td><span class="badge badge-blue"><?= h($n['category']) ?></span></td>
          <td><span class="badge <?= $n['status']==='published'?'badge-green':($n['status']==='draft'?'badge-gold':'badge-gray') ?>"><?= h($n['status']) ?></span></td>
          <td style="font-size:.78rem;color:var(--muted);white-space:nowrap;"><?= $n['published_at']?fmt_date($n['published_at'],'d M Y'):'—' ?></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Activity -->
<div class="panel">
  <div class="panel-header"><h2>📋 Recent Activity</h2><a href="<?= $BP ?>/admin/activity.php" class="t-btn" style="font-size:.76rem;">Full Log</a></div>
  <div style="display:flex;flex-direction:column;gap:7px;">
    <?php foreach($activity as $a): ?>
    <div style="display:flex;align-items:center;gap:12px;padding:9px 12px;background:var(--card);border-radius:8px;flex-wrap:wrap;">
      <div style="width:30px;height:30px;background:rgba(26,92,46,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.8rem;flex-shrink:0;">👤</div>
      <div style="flex:1;min-width:0;"><div style="font-size:.82rem;color:var(--dark);"><?= h($a['action']) ?></div><div style="font-size:.72rem;color:var(--muted);">by <?= h($a['uname']??'System') ?></div></div>
      <div style="font-size:.72rem;color:var(--muted);white-space:nowrap;"><?= fmt_date($a['created_at'],'d M H:i') ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<style>
@media(min-width:768px){#dash-grid{grid-template-columns:1fr 1fr}#qa-grid{grid-template-columns:repeat(3,1fr)}}
</style>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
