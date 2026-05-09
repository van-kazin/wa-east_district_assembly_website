<?php
require_once __DIR__ . '/functions.php';
$pageTitle='About Us'; $BP=BASE_PATH;
require_once __DIR__ . '/header.php';
$pc=fn($k,$d='')=>(DB::one("SELECT content FROM page_content WHERE page_key=?",[$k])??['content'=>$d])['content'];
$s=[]; foreach(DB::all('SELECT setting_key,setting_value FROM site_settings') as $r) $s[$r['setting_key']]=$r['setting_value'];
?>
<div class="page-banner"><h1>About Wa East District</h1><p>History, geography, mandate and values</p><div class="gold-bar"></div></div>
<section class="section"><div class="container">
  <div style="display:grid;gap:40px;" id="about-top">
    <div>
      <div class="section-title">Who We Are</div>
      <p style="color:var(--muted);line-height:1.85;font-size:1rem;"><?= nl2br(h($pc('about_intro','The Wa East District Assembly is one of the eleven (11) MMDAs in the Upper West Region of Ghana, established by Legislative Instrument (L.I.) 1746 in July 2004. Headquartered in Funsi, the Assembly serves as the highest political and administrative authority in the district, responsible for the formulation, approval and implementation of policies and plans aimed at promoting local development.'))) ?></p>
    </div>
    <div style="background:var(--card);border-radius:var(--r);padding:28px;border:1px solid var(--border);">
      <h3 style="font-family:'Playfair Display',serif;font-size:1.15rem;color:var(--dark);margin-bottom:20px;">District at a Glance</h3>
      <?php foreach([['Established','July 2004 (L.I. 1746)'],['District Capital','Funsi'],['Region','Upper West, Ghana'],['Area Councils','2 — Funsi & Janga'],['Electoral Areas',$s['electoral_areas']??'25'],['Communities',$s['communities']??'148+']] as [$l,$v]): ?>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);font-size:.88rem;flex-wrap:wrap;gap:6px;">
        <span style="color:var(--muted);"><?= h($l) ?></span><strong style="color:var(--dark);"><?= h($v) ?></strong>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Mission/Vision/Values: same row on desktop -->
  <div style="margin-top:56px;">
    <div class="section-title text-center">Our Mandate</div>
    <div class="section-sub text-center">The guiding principles of Wa East District Assembly</div>
    <div style="display:grid;gap:18px;" id="mvv-grid">
      <?php foreach([
        ['🎯','Our Mission','var(--green)','#eaf3de','about_mission','To deliver efficient local governance services, promote sustainable development, and improve the quality of life for all residents through participatory decision-making and inclusive service delivery.'],
        ['👁️','Our Vision','var(--gold)','#faeeda','about_vision','To be a model district assembly renowned for effective local governance, economic prosperity, social harmony and environmental sustainability in the Upper West Region.'],
        ['⚖️','Core Values','#2980b9','#e6f1fb','about_values','<strong>Transparency</strong> — Open and accountable governance at every level.<br><strong>Inclusivity</strong> — Every voice heard and represented.<br><strong>Accountability</strong> — Responsible use of public resources.'],
      ] as [$ic,$title,$color,$bg,$key,$default]):
        $content = $pc($key,$default);
      ?>
      <div style="background:var(--white);border:1px solid var(--border);border-top:4px solid <?= $color ?>;border-radius:var(--r);padding:26px;">
        <div style="width:46px;height:46px;background:<?= $bg ?>;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;margin-bottom:14px;"><?= $ic ?></div>
        <h3 style="font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--dark);margin-bottom:10px;"><?= $title ?></h3>
        <p style="color:var(--muted);font-size:.88rem;line-height:1.78;"><?= $content ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div></section>
<style>
@media(min-width:768px){#about-top{grid-template-columns:1fr 1fr}}
@media(min-width:640px){#mvv-grid{grid-template-columns:repeat(3,1fr)}}
</style>
<?php require_once __DIR__ . '/footer.php'; ?>
