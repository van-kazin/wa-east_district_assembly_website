<?php // _doc_row.php — document row partial; expects $d array
$ext = strtolower(pathinfo($d['file_name']??'', PATHINFO_EXTENSION));
$icons = ['pdf'=>'📄','doc'=>'📝','docx'=>'📝','xls'=>'📊','xlsx'=>'📊'];
$colors = ['pdf'=>'linear-gradient(135deg,#c0392b,#e74c3c)','xls'=>'linear-gradient(135deg,#1a7a45,#27ae60)','xlsx'=>'linear-gradient(135deg,#1a7a45,#27ae60)','doc'=>'linear-gradient(135deg,#1a3c7a,#2a5298)','docx'=>'linear-gradient(135deg,#1a3c7a,#2a5298)'];
?>
<div class="doc-row">
  <div class="doc-icon-box" style="background:<?= $colors[$ext]??'linear-gradient(135deg,#c0392b,#e74c3c)' ?>;"><?= $icons[$ext]??'📄' ?></div>
  <div class="doc-meta">
    <h4><?= h($d['title']) ?></h4>
    <p><?= h($d['description']) ?><?= $d['year'] ? ' · '.$d['year'] : '' ?></p>
  </div>
  <?php if($d['file_size']): ?><div class="doc-size"><?= human_size((int)$d['file_size']) ?></div><?php endif; ?>
  <a class="btn-download" href="<?= BASE_PATH ?>/api/index.php?resource=documents&id=<?= $d['id'] ?>&action=download">⬇ Download</a>
</div>
