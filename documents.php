<?php
require_once __DIR__ . '/functions.php';
$pageTitle='Documents & Resources'; $BP=BASE_PATH;
require_once __DIR__ . '/header.php';
$q=$_GET['q']??'';
$where=["status='published'"]; $params=[];
if($q){$where[]='(title LIKE ? OR description LIKE ?)';$params[]="%$q%";$params[]="%$q%";}
$docs=DB::all('SELECT * FROM documents WHERE '.implode(' AND ',$where).' ORDER BY year DESC,created_at DESC',$params);
?>
<div class="page-banner">
  <h1>Documents & Resources</h1>
  <p>Official publications, budgets, reports and downloadable forms</p>
  <div class="gold-bar"></div>
</div>
<section class="section"><div class="container">
  <!-- Search only -->
  <form method="GET" style="display:flex;gap:10px;max-width:520px;margin-bottom:36px;">
    <input name="q" value="<?= h($q) ?>" placeholder="Search documents by title…"
           style="flex:1;padding:12px 18px;border:1.5px solid var(--border);border-radius:var(--r-sm);font-family:'DM Sans',sans-serif;font-size:.93rem;">
    <button type="submit" class="btn btn-green" style="padding:12px 22px;">Search</button>
    <?php if($q): ?><a href="<?= $BP ?>/documents.php" class="btn btn-outline" style="padding:12px 16px;">✕ Clear</a><?php endif; ?>
  </form>

  <?php if(empty($docs)): ?>
  <div class="loading-state">No documents found<?= $q?' for "'.h($q).'"':'' ?>.</div>
  <?php else: ?>
  <div style="color:var(--muted);font-size:.82rem;margin-bottom:16px;"><?= count($docs) ?> document<?= count($docs)!==1?'s':'' ?></div>
  <div class="doc-list">
    <?php foreach($docs as $d):
      $ext=strtolower(pathinfo($d['file_name']??'',PATHINFO_EXTENSION));
      $icons=['pdf'=>'📄','doc'=>'📝','docx'=>'📝','xls'=>'📊','xlsx'=>'📊'];
      $colors=['pdf'=>'linear-gradient(135deg,#c0392b,#e74c3c)','xls'=>'linear-gradient(135deg,#1a7a45,#27ae60)','xlsx'=>'linear-gradient(135deg,#1a7a45,#27ae60)','doc'=>'linear-gradient(135deg,#1a3c7a,#2a5298)','docx'=>'linear-gradient(135deg,#1a3c7a,#2a5298)'];
    ?>
    <div class="doc-row">
      <div class="doc-icon-box" style="background:<?= $colors[$ext]??'linear-gradient(135deg,#c0392b,#e74c3c)' ?>;"><?= $icons[$ext]??'📄' ?></div>
      <div class="doc-meta">
        <h4><?= h($d['title']) ?></h4>
        <p><?= h($d['description']) ?><?= $d['year']?' · '.$d['year']:'' ?></p>
      </div>
      <?php if($d['file_size']): ?><div class="doc-size"><?= human_size((int)$d['file_size']) ?></div><?php endif; ?>
      <a class="btn-download" href="<?= $BP ?>/api/index.php?resource=documents&id=<?= $d['id'] ?>&action=download">⬇ Download</a>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="info-box" style="margin-top:32px;">
    📧 Need a document not listed?
    <a href="<?= $BP ?>/contact.php" style="color:var(--green);font-weight:600;margin-left:4px;">Contact us →</a>
    &nbsp;or call <strong><?= h(get_setting('phone','+233 207 721 831')) ?></strong>
  </div>
</div></section>
<?php require_once __DIR__ . '/footer.php'; ?>
