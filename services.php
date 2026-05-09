<?php
require_once __DIR__ . '/functions.php';
$BP=BASE_PATH;
$pageTitle='Services';
require_once __DIR__ . '/header.php';
$svcs=[
  ['📋','Building Permits','Physical Planning Dept','Apply for development permits','documents.php','Get Form'],
  ['💼','Business Registration','Revenue Unit','Register businesses & market stalls','documents.php','Get Form'],
  ['🌾','Agricultural Support','Dept of Agriculture','Extension services, input subsidies','contact.php','Contact Us'],
  ['🏥','Health Records','Ghana Health Service','Health facilities & referrals','contact.php','Contact Us'],
  ['🤝','PWD Support','Social Welfare','Disability support & assistive devices','contact.php','Contact Us'],
  ['💧','Water & Sanitation','Works Dept','Report boreholes, request water points','contact.php','Report Issue'],
  ['📚','Education Services','Ghana Education Service','School infrastructure & grants','contact.php','Contact Us'],
  ['🌿','Environmental Health','Env. Health Unit','Sanitation standards & permits','contact.php','Contact Us'],
  ['🏘️','Land Use Planning','Physical Planning','Land permits & zoning enquiries','documents.php','Get Form'],
  ['📊','Budget Information','Finance Dept','Financial reports & budgets','documents.php','View Docs'],
  ['📈','Development Plans','Planning Unit','District MTDP & sector plans','documents.php','View Plans'],
  ['🔒','Internal Audit','Internal Audit Unit','Accountability & procurement queries','contact.php','Contact Us'],
];
?>
<div class="page-banner"><h1>Services</h1><p>Forms, permits and services for residents and businesses of Wa East</p><div class="gold-bar"></div></div>
<section class="section"><div class="container">
  <div class="info-box">💡 Many services have downloadable forms. <a href="<?= $BP ?>/documents.php" style="color:var(--green);font-weight:600;margin-left:4px;">Visit Documents page →</a></div>
  <div style="display:grid;gap:12px;" id="svc-grid">
    <?php foreach($svcs as [$ic,$title,$dept,$desc,$href,$btn]): ?>
    <div style="background:var(--white);border:1px solid var(--border);border-radius:var(--r);padding:16px 18px;display:flex;align-items:center;gap:14px;transition:var(--tr);" onmouseenter="this.style.borderColor='var(--green-light)';this.style.transform='translateY(-2px)';this.style.boxShadow='var(--shadow)'" onmouseleave="this.style.borderColor='var(--border)';this.style.transform='';this.style.boxShadow=''">
      <div style="width:44px;height:44px;border-radius:11px;background:linear-gradient(135deg,var(--green),var(--green-mid));display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;"><?= $ic ?></div>
      <div style="flex:1;min-width:0;">
        <div style="font-weight:700;font-size:.9rem;color:var(--dark);"><?= h($title) ?></div>
        <div style="font-size:.76rem;color:var(--muted);margin-top:1px;"><?= h($dept) ?> — <?= h($desc) ?></div>
      </div>
      <a href="<?= $BP ?>/<?= $href ?>" class="btn btn-green btn-sm" style="white-space:nowrap;flex-shrink:0;"><?= $btn ?></a>
    </div>
    <?php endforeach; ?>
  </div>

  <div style="background:var(--dark);border-radius:var(--r);padding:36px;margin-top:48px;text-align:center;">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.7rem;color:#fff;margin-bottom:12px;">Can't find what you need?</h2>
    <p style="color:rgba(255,255,255,.65);margin-bottom:24px;">Our team is available Monday–Friday, 8AM–4PM</p>
    <div class="flex-wrap" style="justify-content:center;">
      <a href="<?= $BP ?>/contact.php" class="btn btn-primary btn-lg">Send Us a Message</a>
      <a href="tel:<?= h(get_setting('phone','+233 207 721 831')) ?>" class="btn btn-lg" style="border:1.5px solid rgba(255,255,255,.35);color:#fff;background:transparent;">📞 Call Us</a>
    </div>
  </div>
</div></section>
<style>@media(min-width:640px){#svc-grid{grid-template-columns:repeat(2,1fr)}}@media(min-width:1024px){#svc-grid{grid-template-columns:repeat(2,1fr)}}</style>
<?php require_once __DIR__ . '/footer.php'; ?>
