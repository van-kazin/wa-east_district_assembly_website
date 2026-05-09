<?php
require_once __DIR__ . '/functions.php';
$pageTitle='Projects'; $BP=BASE_PATH;
require_once __DIR__ . '/header.php';
$sector=$_GET['sector']??''; $status=$_GET['status']??'';
$where=['1=1'];$params=[];
if($sector){$where[]='sector=?';$params[]=$sector;}
if($status){$where[]='status=?';$params[]=$status;}
$projects=DB::all('SELECT * FROM projects WHERE '.implode(' AND ',$where).' ORDER BY year DESC,created_at DESC',$params);
$sectors=DB::all("SELECT DISTINCT sector FROM projects ORDER BY sector");
$scols=['completed'=>'badge-green','ongoing'=>'badge-blue','planned'=>'badge-gold','suspended'=>'badge-red'];
$sicons=['Health'=>'🏥','Education'=>'📚','Agriculture'=>'🌾','Works'=>'🏗️','Water'=>'💧','Social'=>'🤝','Finance'=>'💼','Environment'=>'🌿','Other'=>'📋'];
?>
<div class="page-banner"><h1>Projects & Development</h1><p>Ongoing and completed projects across Wa East District</p><div class="gold-bar"></div></div>
<section class="section"><div class="container">
  <!-- Filters -->
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:28px;">
    <a href="<?= $BP ?>/projects.php" class="btn btn-sm <?= !$sector&&!$status?'btn-green':'btn-outline' ?>">All</a>
    <?php foreach($sectors as $sc): ?><a href="<?= $BP ?>/projects.php?sector=<?= urlencode($sc['sector']) ?>" class="btn btn-sm <?= $sector===$sc['sector']?'btn-green':'btn-outline' ?>"><?= h($sc['sector']) ?></a><?php endforeach; ?>
    <a href="<?= $BP ?>/projects.php?status=ongoing" class="btn btn-sm <?= $status==='ongoing'?'btn-green':'btn-outline' ?>">Ongoing</a>
    <a href="<?= $BP ?>/projects.php?status=completed" class="btn btn-sm <?= $status==='completed'?'btn-green':'btn-outline' ?>">Completed</a>
  </div>
  <?php if(empty($projects)): ?>
  <div class="loading-state">No projects found.</div>
  <?php else: ?>
  <div style="display:grid;gap:12px;" id="proj-grid">
    <?php foreach($projects as $p): ?>
    <div style="background:var(--white);border:1px solid var(--border);border-radius:var(--r);padding:16px 18px;display:flex;align-items:center;gap:14px;transition:var(--tr);" onmouseenter="this.style.borderColor='var(--green-light)';this.style.transform='translateY(-2px)';this.style.boxShadow='var(--shadow)'" onmouseleave="this.style.borderColor='var(--border)';this.style.transform='';this.style.boxShadow=''">
      <div style="width:42px;height:42px;border-radius:10px;background:var(--card);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;border:1px solid var(--border);"><?= $sicons[$p['sector']]??'📋' ?></div>
      <div style="flex:1;min-width:0;">
        <div style="font-weight:700;font-size:.9rem;color:var(--dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= h($p['title']) ?></div>
        <div style="font-size:.76rem;color:var(--muted);margin-top:2px;"><?= h($p['sector']) ?><?= $p['location']?' · '.h($p['location']):'' ?><?= $p['year']?' · '.h($p['year']):'' ?></div>
      </div>
      <?php if($p['budget']): ?><div style="font-size:.75rem;color:var(--muted);white-space:nowrap;display:none;" class="show-sm">GHS <?= number_format((float)$p['budget']) ?></div><?php endif; ?>
      <span class="badge <?= $scols[$p['status']]??'badge-gray' ?>"><?= h($p['status']) ?></span>
    </div>
    <?php endforeach; ?>
  </div>
  <div style="color:var(--muted);font-size:.82rem;margin-top:16px;"><?= count($projects) ?> project<?= count($projects)!==1?'s':'' ?></div>
  <?php endif; ?>
</div></section>
<style>@media(min-width:640px){#proj-grid{grid-template-columns:repeat(2,1fr)}.show-sm{display:block!important}}@media(min-width:1024px){#proj-grid{grid-template-columns:repeat(2,1fr)}}</style>
<?php require_once __DIR__ . '/footer.php'; ?>
