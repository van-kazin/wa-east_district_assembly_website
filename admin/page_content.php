<?php
$adminPageTitle='Edit Page Text';
require_once __DIR__ . '/includes/admin_header.php';
$BP=BASE_PATH;
$pc=function($k,$d=''){$r=DB::one("SELECT content FROM page_content WHERE page_key=?",[$k]);return $r?$r['content']:$d;};
?>
<div class="panel" style="background:rgba(26,92,46,.06);border:1px solid rgba(26,92,46,.2);">
  <p style="font-size:.88rem;color:var(--text);">✏️ Edit the text shown on all public pages. Changes take effect immediately when you save.</p>
</div>

<!-- HOMEPAGE TEXT -->
<div class="panel">
  <div class="panel-header"><h2>🏠 Homepage Text</h2><button class="t-btn primary" onclick="saveSection('home')" style="padding:8px 20px;">Save</button></div>
  <div class="form-group">
    <label>Hero Headline (main title on homepage)</label>
    <input id="pc-home_hero_title" value="<?= h($pc('home_hero_title','Serving the People of Wa East District')) ?>">
  </div>
  <div class="form-group">
    <label>Hero Subtitle (paragraph below headline)</label>
    <textarea id="pc-home_hero_subtitle" style="height:100px;"><?= h($pc('home_hero_subtitle','')) ?></textarea>
  </div>
</div>

<!-- ABOUT PAGE TEXT -->
<div class="panel">
  <div class="panel-header"><h2>ℹ️ About Page Text</h2><button class="t-btn primary" onclick="saveSection('about')" style="padding:8px 20px;">Save</button></div>
  <div class="form-group">
    <label>Introduction Paragraph</label>
    <textarea id="pc-about_intro" style="height:120px;"><?= h($pc('about_intro','')) ?></textarea>
  </div>
  <div class="form-group">
    <label>Mission Statement</label>
    <textarea id="pc-about_mission" style="height:100px;"><?= h($pc('about_mission','')) ?></textarea>
  </div>
  <div class="form-group">
    <label>Vision Statement</label>
    <textarea id="pc-about_vision" style="height:100px;"><?= h($pc('about_vision','')) ?></textarea>
  </div>
  <div class="form-group">
    <label>Core Values <span style="color:var(--muted);font-weight:400;">(you can use &lt;strong&gt;text&lt;/strong&gt; for bold and &lt;br&gt; for line breaks)</span></label>
    <textarea id="pc-about_values" style="height:120px;"><?= h($pc('about_values','')) ?></textarea>
  </div>
</div>

<!-- STATS BAR -->
<div class="panel">
  <div class="panel-header"><h2>📊 Stats Bar (shown across homepage)</h2><button class="t-btn primary" onclick="saveSection('stats')" style="padding:8px 20px;">Save</button></div>
  <p style="color:var(--muted);font-size:.84rem;margin-bottom:18px;">These 5 stats appear in the green banner on the homepage. Edit both the number and the label for each.</p>
  <div style="display:grid;gap:14px;">
    <?php for($i=1;$i<=5;$i++): ?>
    <div style="display:grid;grid-template-columns:1fr 2fr;gap:12px;align-items:center;background:var(--card);padding:14px;border-radius:var(--r-sm);border:1px solid var(--border);">
      <div>
        <label style="font-size:.78rem;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Stat <?= $i ?> — Number/Value</label>
        <input id="pc-stats_value_<?= $i ?>" value="<?= h($pc("stats_value_$i",'—')) ?>" style="padding:9px 12px;border:1.5px solid var(--border);border-radius:var(--r-sm);font-family:'DM Sans',sans-serif;font-size:.9rem;width:100%;">
      </div>
      <div>
        <label style="font-size:.78rem;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Stat <?= $i ?> — Label</label>
        <input id="pc-stats_label_<?= $i ?>" value="<?= h($pc("stats_label_$i",'Label')) ?>" style="padding:9px 12px;border:1.5px solid var(--border);border-radius:var(--r-sm);font-family:'DM Sans',sans-serif;font-size:.9rem;width:100%;">
      </div>
    </div>
    <?php endfor; ?>
  </div>
</div>

<script>
async function saveSection(section){
  const keys={
    home:['home_hero_title','home_hero_subtitle'],
    about:['about_intro','about_mission','about_vision','about_values'],
    stats:['stats_value_1','stats_label_1','stats_value_2','stats_label_2','stats_value_3','stats_label_3','stats_value_4','stats_label_4','stats_value_5','stats_label_5'],
  };
  const data={};
  (keys[section]||[]).forEach(k=>{
    const el=document.getElementById('pc-'+k);
    if(el) data[k]=el.value;
  });
  try{
    const res=await api('POST',BP+'/api/index.php?resource=page_content',data);
    if(res.success) toast('Saved ✓');
    else throw new Error(res.error);
  }catch(e){ toast(e.message,'err'); }
}
</script>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
