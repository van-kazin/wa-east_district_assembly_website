<?php
$BP=BASE_PATH;
$logoPath = get_setting('logo_path','');
$devName  = 'Made by:  King';
$devUrl   = 'https://wa.me/233241651020';
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div style="display:flex;align-items:center;gap:11px;margin-bottom:12px;">
          <?php if($logoPath): ?>
          <img src="<?= $BP ?>/<?= h($logoPath) ?>" alt="Logo" style="height:44px;width:auto;border-radius:8px;" onerror="this.style.display='none'">
          <?php else: ?>
          <div style="width:38px;height:38px;background:linear-gradient(135deg,var(--gold),var(--gold-light));border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;">🏛️</div>
          <?php endif; ?>
          <div style="font-family:'Playfair Display',serif;font-size:1.1rem;color:#fff;font-weight:700;line-height:1.2;"><?= h(get_setting('site_name','Wa East District Assembly')) ?></div>
        </div>
        <p><?= h(get_setting('about_short','')) ?></p>
        <div style="display:flex;gap:10px;margin-top:16px;">
          <a href="mailto:<?= h(get_setting('email')) ?>" style="width:34px;height:34px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.9rem;" title="Email us">✉</a>
          <?php if($wa=get_setting('whatsapp')): ?>
          <a href="https://wa.me/<?= preg_replace('/\D/','',$wa) ?>" target="_blank" style="width:34px;height:34px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.9rem;" title="WhatsApp">📱</a>
          <?php endif; ?>
          <?php if($fb=get_setting('facebook_url')): ?>
          <a href="<?= h($fb) ?>" target="_blank" style="width:34px;height:34px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.82rem;font-weight:700;" title="Facebook">f</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="footer-col">
        <h4>Navigate</h4>
        <a href="<?= $BP ?>/">Home</a>
        <a href="<?= $BP ?>/about.php">About Us</a>
        <a href="<?= $BP ?>/assembly.php">The Assembly</a>
        <a href="<?= $BP ?>/departments.php">Departments</a>
        <a href="<?= $BP ?>/projects.php">Projects</a>
      </div>
      <div class="footer-col">
        <h4>Resources</h4>
        <a href="<?= $BP ?>/news.php">News & Announcements</a>
        <a href="<?= $BP ?>/documents.php">Documents</a>
        <a href="<?= $BP ?>/media.php">Media Gallery</a>
        <a href="<?= $BP ?>/services.php">Services</a>
        <a href="<?= $BP ?>/contact.php">Contact & Feedback</a>
      </div>
      <div class="footer-col">
        <h4>Contact</h4>
        <a><?= h(get_setting('address','P.O. Box 1, Funsi, Upper West Region')) ?></a>
        <a href="tel:<?= h(get_setting('phone')) ?>"><?= h(get_setting('phone','+233 207 721 831')) ?></a>
        <a href="mailto:<?= h(get_setting('email','info@waeastda.gov.gh')) ?>"><?= h(get_setting('email','info@waeastda.gov.gh')) ?></a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> <?= h(get_setting('site_name','Wa East District Assembly')) ?>. All rights reserved.</span>
      <span style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
        <span>Funsi, Upper West Region, Ghana</span>
        <?php if($devName): ?>
        <span style="opacity:.7;">
          <?php if($devUrl): ?><a href="<?= h($devUrl) ?>" target="_blank" style="color:rgba(255,255,255,.5);"><?= h($devName) ?></a>
          <?php else: ?><?= h($devName) ?><?php endif; ?>
        </span>
        <?php endif; ?>
      </span>
    </div>
  </div>
</footer>
</body>
</html>
