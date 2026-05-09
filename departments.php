<?php
require_once __DIR__ . '/functions.php';
$pageTitle='Departments'; $BP=BASE_PATH;
require_once __DIR__ . '/header.php';
$depts = DB::all("SELECT * FROM departments WHERE is_active=1 ORDER BY sort_order");
?>
<div class="page-banner"><h1>Departments</h1><p>Technical units delivering essential services across Wa East District</p><div class="gold-bar"></div></div>
<section class="section"><div class="container">
  <div style="display:grid;gap:14px;" id="dept-grid">
    <?php foreach($depts as $d): ?>
    <div style="background:var(--white);border:1px solid var(--border);border-radius:var(--r);padding:18px 20px;display:flex;align-items:flex-start;gap:16px;transition:var(--tr);" onmouseenter="this.style.transform='translateY(-2px)';this.style.boxShadow='var(--shadow-lg)';this.style.borderColor='var(--green-light)'" onmouseleave="this.style.transform='';this.style.boxShadow='';this.style.borderColor='var(--border)'">
      <div style="width:44px;height:44px;border-radius:11px;background:linear-gradient(135deg,var(--green),var(--green-mid));display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;"><?= h($d['icon']??'🏛️') ?></div>
      <div style="flex:1;min-width:0;">
        <div style="font-weight:700;font-size:.92rem;color:var(--dark);margin-bottom:4px;"><?= h($d['name']) ?></div>
        <div style="font-size:.8rem;color:var(--muted);line-height:1.5;"><?= h(mb_strimwidth($d['description']??'',0,120,'…')) ?></div>
        <?php if($d['head_name']||$d['phone']): ?>
        <div style="margin-top:8px;display:flex;gap:12px;flex-wrap:wrap;">
          <?php if($d['head_name']): ?><span style="font-size:.74rem;color:var(--green);font-weight:600;">👤 <?= h($d['head_name']) ?></span><?php endif; ?>
          <?php if($d['phone']): ?><a href="tel:<?= h($d['phone']) ?>" style="font-size:.74rem;color:var(--muted);">📞 <?= h($d['phone']) ?></a><?php endif; ?>
        </div>
        <?php endif; ?>
      </div>
      <span style="background:rgba(26,92,46,.1);color:var(--green);font-size:.66rem;font-weight:700;padding:3px 9px;border-radius:50px;white-space:nowrap;flex-shrink:0;">Active</span>
    </div>
    <?php endforeach; ?>
  </div>
</div></section>
<style>@media(min-width:768px){#dept-grid{grid-template-columns:repeat(2,1fr)}}@media(min-width:1100px){#dept-grid{grid-template-columns:repeat(2,1fr)}}</style>
<?php require_once __DIR__ . '/footer.php'; ?>
