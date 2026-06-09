<?php
$page_title = "About Us - Esho Desh Gori";
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/lang.php';
require_donor_login();
include 'includes/header.php';
?>

<div class="page-hero page-hero--img">
  <img src="assets/images/projects/abd.webp" alt="About Hero" class="page-hero-bg-img">
  <div class="page-hero-overlay"></div>
  <h1>About <span>Esho Desh Gori</span></h1>
  <p>A movement born from love for Bangladesh — dedicated to lifting lives.</p>
</div>

<div class="about-content">

  <div class="about-img-box">
    <img src="assets/images/projects/abd.webp" alt="Our Work" class="about-img"
         onerror="this.parentNode.innerHTML='<div class=\'about-placeholder\'><i class=\'fas fa-hands-holding-heart\'></i></div>'">
  </div>

  <div class="about-text">
    <div class="section-label"><i class="fas fa-info-circle"></i> Who We Are</div>
    <h2>Building <span>Bangladesh</span> Together</h2>

    <!-- Founder Card -->
    <div class="founder-card">
      <img src="assets/images/founder.jpg"
           alt="Anarul Islam Rana"
           class="founder-photo"
           onerror="this.outerHTML='<div class=\'founder-photo-placeholder\'><i class=\'fas fa-user\'></i></div>'">
      <div>
        <div class="founder-name">Anarul Islam Rana</div>
        <div class="founder-role">Founder &amp; Chairman, Esho Desh Gori</div>
        <p style="font-size:13px;color:#6b7280;margin-top:6px;line-height:1.5;">
          "Every act of kindness, no matter how small, builds a better Bangladesh."
        </p>
      </div>
    </div>

    <p>Esho Desh Gori (এসো দেশ গড়ি) is a non-profit charitable foundation based in Dhaka, Bangladesh. Founded with a single vision — to serve those who have the least — we have been working tirelessly across the country since 2018.</p>
    <p>From distributing school bags to orphaned children, installing tubewells in waterless villages, building homes for the homeless, and running medical camps in remote areas — our work touches every corner of society.</p>

    <div class="about-values">
      <div class="value-card"><i class="fas fa-eye"></i><h4>Transparency</h4><p>Every taka is accounted for. We publish full reports.</p></div>
      <div class="value-card"><i class="fas fa-heart"></i><h4>Compassion</h4><p>We serve without discrimination — every human life has equal worth.</p></div>
      <div class="value-card"><i class="fas fa-bolt"></i><h4>Impact</h4><p>We focus on projects with real, measurable change for real families.</p></div>
      <div class="value-card"><i class="fas fa-handshake"></i><h4>Community</h4><p>We partner with local communities, not just donate from a distance.</p></div>
    </div>
  </div>
</div>

<div class="stats-bar">
  <div class="stat-item"><div class="stat-num">12K+</div><div class="stat-label"><?= t('stats_families') ?></div></div>
  <div class="stat-item"><div class="stat-num">৳2.4Cr</div><div class="stat-label"><?= t('stats_raised') ?></div></div>
  <div class="stat-item"><div class="stat-num">50+</div><div class="stat-label"><?= t('stats_projects') ?></div></div>
  <div class="stat-item"><div class="stat-num">8K+</div><div class="stat-label"><?= t('stats_donors') ?></div></div>
</div>

<div class="team-section">
  <div style="max-width:1100px;margin:0 auto;text-align:center;">
    <div class="section-label" style="margin:0 auto 12px;"><i class="fas fa-users"></i> Our Team</div>
    <h2 class="section-title">The People <span>Behind the Mission</span></h2>
  </div>
  <div class="team-grid">
    <div class="team-card">
      <img src="assets/images/founder.jpg" alt="Anarul Islam Rana" class="team-img"
           onerror="this.outerHTML='<div class=\'team-img-placeholder\'><i class=\'fas fa-user\'></i></div>'">
      <div class="team-info"><h3>Anarul Islam Rana</h3><span>Founder &amp; Chairman</span></div>
    </div>
    <div class="team-card">
      <div class="team-img-placeholder"><i class="fas fa-user"></i></div>
      <div class="team-info"><h3>Fatima Khanam</h3><span>Executive Director</span></div>
    </div>
    <div class="team-card">
      <div class="team-img-placeholder"><i class="fas fa-user"></i></div>
      <div class="team-info"><h3>Ariful Haque</h3><span>Head of Projects</span></div>
    </div>
    <div class="team-card">
      <div class="team-img-placeholder"><i class="fas fa-user"></i></div>
      <div class="team-info"><h3>Sumaiya Begum</h3><span>Community Coordinator</span></div>
    </div>
  </div>
</div>

<div class="cta-band">
  <h2>Ready to Make a Difference?</h2>
  <p>Join thousands of donors who are building Bangladesh — one act of kindness at a time.</p>
  <a href="donate.php"><button class="btn-primary" style="margin:0 auto;display:inline-flex;font-size:15px;padding:13px 34px;"><i class="fas fa-heart"></i> <?= t('donate_now') ?></button></a>
</div>

<?php include 'includes/footer.php'; ?>
