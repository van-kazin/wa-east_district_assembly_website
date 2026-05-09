<?php
require_once __DIR__ . '/functions.php';
$pageTitle = 'Contact & Feedback';
$pageDesc  = 'Send a message or feedback to Wa East District Assembly';
require_once __DIR__ . '/header.php';
?>

<div class="page-banner">
  <h1>Contact & Feedback</h1>
  <p>Reach the Wa East District Assembly — we respond within 2 working days</p>
  <div class="gold-bar"></div>
</div>

<section class="section">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:start;">

      <!-- LEFT: FORM -->
      <div>
        <div class="section-title" style="margin-bottom:8px;">Send Us a Message</div>
        <p style="color:var(--muted);margin-bottom:32px;font-size:.95rem;">Fill in the form and we'll get back to you as soon as possible.</p>

        <div id="form-alert" style="display:none;" class="alert"></div>

        <div class="form-group">
          <label>Full Name <span style="color:var(--red);">*</span></label>
          <input type="text" id="cf-name" placeholder="Your full name">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" id="cf-email" placeholder="your@email.com">
          </div>
          <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" id="cf-phone" placeholder="+233 XXX XXX XXX">
          </div>
        </div>
        <div class="form-group">
          <label>Subject <span style="color:var(--red);">*</span></label>
          <select id="cf-subject">
            <option value="">Select a subject…</option>
            <option>General Enquiry</option>
            <option>Service Request</option>
            <option>Complaint / Feedback</option>
            <option>Project Information</option>
            <option>Document Request</option>
            <option>Media / Press</option>
            <option>Other</option>
          </select>
        </div>
        <div class="form-group">
          <label>Message <span style="color:var(--red);">*</span></label>
          <textarea id="cf-message" placeholder="Write your message here…"></textarea>
        </div>
        <button class="btn btn-primary" id="send-btn" onclick="submitForm()" style="width:100%;font-size:1rem;padding:15px;justify-content:center;">
          Send Message
        </button>
        <p style="font-size:.78rem;color:var(--muted);margin-top:12px;text-align:center;">
          Your message is sent securely. We do not share your details with third parties.
        </p>
      </div>

      <!-- RIGHT: CONTACT INFO -->
      <div>
        <div class="section-title" style="margin-bottom:32px;">Contact Information</div>

        <?php
        $info = [
          ['📍','District Office', h(get_setting('address','P.O. Box 1, Funsi, Upper West Region, Ghana'))],
          ['📞','Phone & Hours', h(get_setting('phone','+233 207 721 831')).'<br><small style="color:var(--muted);">Monday – Friday, 8:00AM – 4:00PM</small>'],
          ['📧','Email', '<a href="mailto:'.h(get_setting('email')).'" style="color:var(--green);">'.h(get_setting('email')).'</a>'],
          ['📱','WhatsApp (DCE)', '<a href="https://wa.me/'.preg_replace('/\D/','',get_setting('whatsapp')).'" target="_blank" style="color:var(--green);">'.h(get_setting('whatsapp')).'</a>'],
        ];
        foreach($info as [$icon,$label,$val]):
        ?>
        <div style="display:flex;gap:16px;margin-bottom:28px;">
          <div style="width:48px;height:48px;background:rgba(26,92,46,.08);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;"><?= $icon ?></div>
          <div>
            <div style="font-weight:700;color:var(--dark);margin-bottom:4px;font-size:.95rem;"><?= $label ?></div>
            <div style="color:var(--muted);font-size:.9rem;"><?= $val ?></div>
          </div>
        </div>
        <?php endforeach; ?>

        <!-- FAQ accordion -->
        <div style="background:var(--card);border-radius:var(--radius);padding:28px;margin-top:8px;border:1px solid var(--border);">
          <h4 style="font-family:'Playfair Display',serif;font-size:1.1rem;margin-bottom:20px;color:var(--dark);">Frequently Asked Questions</h4>
          <?php
          $faqs = [
            ['How do I get a building permit?','Download the application form from the Documents page and submit in person to the Physical Planning Department at our Funsi office.'],
            ['How do I report a broken borehole?','Use this contact form, call our main number, or visit the Works Department in person at the Assembly.'],
            ['What are your office hours?','Monday to Friday, 8:00 AM to 4:00 PM. Closed on public holidays.'],
            ['How do I apply for PWD support?','Visit the Social Welfare & Community Development Department at the Assembly offices in Funsi.'],
          ];
          foreach($faqs as [$q,$a]):
          ?>
          <details style="margin-bottom:14px;border-bottom:1px solid var(--border);padding-bottom:14px;">
            <summary style="cursor:pointer;font-size:.9rem;font-weight:600;color:var(--dark);list-style:none;display:flex;justify-content:space-between;align-items:center;">
              <?= h($q) ?> <span style="color:var(--green);font-size:1.1rem;">+</span>
            </summary>
            <p style="margin-top:10px;color:var(--muted);font-size:.88rem;line-height:1.65;"><?= h($a) ?></p>
          </details>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
async function submitForm() {
  const btn = document.getElementById('send-btn');
  const alert = document.getElementById('form-alert');
  const name    = document.getElementById('cf-name').value.trim();
  const subject = document.getElementById('cf-subject').value;
  const message = document.getElementById('cf-message').value.trim();
  if (!name || !subject || !message) {
    alert.className = 'alert alert-error';
    alert.style.display = 'block';
    alert.textContent = 'Please fill in all required fields (Name, Subject, Message).';
    return;
  }
  btn.disabled = true; btn.textContent = 'Sending…';
  try {
    const res = await api('POST', basePath+'/api/index.php?resource=contact', {
      name, subject, message,
      email: document.getElementById('cf-email').value,
      phone: document.getElementById('cf-phone').value,
    });
    if (res.success) {
      alert.className = 'alert alert-success';
      alert.style.display = 'block';
      alert.textContent = '✓ Message sent successfully! We will respond within 2 working days.';
      ['cf-name','cf-email','cf-phone','cf-message'].forEach(id => document.getElementById(id).value='');
      document.getElementById('cf-subject').value='';
      btn.textContent = 'Message Sent ✓';
    } else {
      throw new Error(res.error || 'Failed to send');
    }
  } catch(e) {
    alert.className = 'alert alert-error';
    alert.style.display = 'block';
    alert.textContent = e.message;
    btn.disabled = false; btn.textContent = 'Send Message';
  }
}
</script>
<style>
@media(max-width:768px){
  section .container > div[style*="grid-template-columns:1fr 1fr"]{grid-template-columns:1fr!important}
  .form-group div[style*="grid-template-columns:1fr 1fr"]{grid-template-columns:1fr!important}
}
</style>
<?php require_once __DIR__ . '/footer.php'; ?>
