<?php
require_once __DIR__ . '/functions.php';
$pageTitle='The Assembly'; $BP=BASE_PATH;
require_once __DIR__ . '/header.php';
$execs  = DB::all("SELECT * FROM assembly_members WHERE is_executive=1 ORDER BY sort_order");
$members= DB::all("SELECT * FROM assembly_members WHERE is_executive=0 ORDER BY sort_order,electoral_area");
$defaults=[['Alidu.jpg','Hon. Alidu Seidu','District Chief Executive (DCE)','gold'],['latif.jpg','Hon. Abdul-Latif','Presiding Member','green'],['philp.jpg','Hon. Philip Mahama','Deputy Presiding Member','blue']];
?>
<div class="page-banner"><h1>The Assembly</h1><p>Executive leadership and elected representatives</p><div class="gold-bar"></div></div>
<section class="section"><div class="container">
  <!-- Executive Leadership -->
  <div class="section-title">Executive Leadership</div>
  <div class="section-sub">Key officials leading Wa East District Assembly</div>
  <div style="display:grid;gap:20px;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));margin-bottom:60px;">
    <?php if(!empty($execs)): foreach($execs as $e):
      $clr=['gold'=>'var(--gold)','green'=>'var(--green)','blue'=>'#2980b9'][$e['role_color']??'green']??'var(--green)';
    ?>
    <div style="background:var(--white);border:1px solid var(--border);border-top:4px solid <?= $clr ?>;border-radius:var(--r);padding:28px;text-align:center;">
      <div style="width:90px;height:90px;border-radius:50%;overflow:hidden;margin:0 auto 16px;background:var(--card);display:flex;align-items:center;justify-content:center;font-size:2rem;border:3px solid var(--border);">
        <?php if($e['photo']): ?><img src="<?= $BP ?>/<?= h($e['photo']) ?>" style="width:100%;height:100%;object-fit:cover;" onerror="this.parentElement.innerHTML='👤'"><?php else: ?>👤<?php endif; ?>
      </div>
      <div style="font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:700;color:var(--dark);"><?= h($e['title'].' '.$e['name']) ?></div>
      <div style="color:var(--green);font-size:.82rem;font-weight:600;margin-top:5px;"><?= h($e['role']) ?></div>
      <?php if($e['phone']): ?><div style="color:var(--muted);font-size:.78rem;margin-top:6px;">📞 <?= h($e['phone']) ?></div><?php endif; ?>
    </div>
    <?php endforeach;
    else: foreach($defaults as [$img,$name,$role,$c]):
      $clr=['gold'=>'var(--gold)','green'=>'var(--green)','blue'=>'#2980b9'][$c];
    ?>
    <div style="background:var(--white);border:1px solid var(--border);border-top:4px solid <?= $clr ?>;border-radius:var(--r);padding:28px;text-align:center;">
      <div style="width:90px;height:90px;border-radius:50%;overflow:hidden;margin:0 auto 16px;background:var(--card);display:flex;align-items:center;justify-content:center;font-size:2rem;border:3px solid var(--border);">
        <img src="<?= $BP ?>/uploads/avatars/<?= h($img) ?>" style="width:100%;height:100%;object-fit:cover;" onerror="this.parentElement.innerHTML='👤'">
      </div>
      <div style="font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:700;color:var(--dark);"><?= h($name) ?></div>
      <div style="color:var(--green);font-size:.82rem;font-weight:600;margin-top:5px;"><?= h($role) ?></div>
    </div>
    <?php endforeach; endif; ?>
  </div>

  <!-- Assembly Members -->
  <div class="section-title">Assembly Members</div>
  <div class="section-sub">Elected and government-appointed representatives from all 25 Electoral Areas</div>
  <?php
  $areas=['Funsi','Nyanyaan','Janga','Bulenga','Bintenge','Loggu','Katua','Naaha','Manwe','Boarehole','Tinga','Kundugu','Efunsi North','Efunsi South','Sanfugu','Danyoukura','Daffiama','Jentilpe','Kperisi','Loggu South','Naaha North','Tawia','Wechiau','Bofori','Bulpela'];
  $photos=['honbintenge.jpg','honbulenga.jpg','honefunsinorth.jpg','honkatua.jpg','honloggu.jpg','honmanwe.jpg','honnaaha.jpg','hon jeyiri.jpg','hon obidic.jpg'];
  $showList = !empty($members) ? $members : null;
  ?>
  <div class="profile-grid">
    <?php if($showList): foreach($members as $m): ?>
    <div class="profile-card">
      <div class="profile-avatar">
        <?php if($m['photo']): ?><img src="<?= $BP ?>/<?= h($m['photo']) ?>" onerror="this.parentElement.innerHTML='👤'"><?php else: ?>👤<?php endif; ?>
      </div>
      <div class="profile-name"><?= h($m['title'].' '.$m['name']) ?></div>
      <div class="profile-role"><?= h($m['role'] ?: 'Elected Representative') ?></div>
      <div class="profile-area"><?= h($m['electoral_area']) ?> Electoral Area</div>
    </div>
    <?php endforeach; else: foreach($areas as $i=>$area): ?>
    <div class="profile-card">
      <div class="profile-avatar"><img src="<?= $BP ?>/uploads/avatars/<?= h($photos[$i%count($photos)]) ?>" onerror="this.parentElement.innerHTML='👤'"></div>
      <div class="profile-name">Hon. Assembly Member</div>
      <div class="profile-role">Elected Representative</div>
      <div class="profile-area"><?= h($area) ?> Electoral Area</div>
    </div>
    <?php endforeach; endif; ?>
  </div>
</div></section>
<?php require_once __DIR__ . '/footer.php'; ?>
