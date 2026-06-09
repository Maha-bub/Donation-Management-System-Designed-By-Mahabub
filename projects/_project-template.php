<?php
/* ============================================================
   projects/_project-template.php  ⚠️ Do NOT edit directly
   ============================================================ */
require_once '../includes/db.php';
require_once '../includes/auth.php';
if (!function_exists('t')) require_once '../includes/lang.php';
require_donor_login();

/* Sync raised/pct from DB campaign record if slug matches */
try {
  $stmt = $pdo->prepare("SELECT raised_amount, goal_amount, pct_funded FROM campaigns WHERE slug=? AND status='active'");
  $stmt->execute([$project_slug ?? '']);
  $db_c = $stmt->fetch();
  if ($db_c) {
    $raised = '৳' . number_format($db_c['raised_amount'], 0);
    $goal   = '৳' . number_format($db_c['goal_amount'],   0);
    $pct    = (string)$db_c['pct_funded'];
  }
} catch(Exception $e) { /* keep static values if DB missing */ }

include '../includes/header.php';
?>
<link rel="stylesheet" href="../assets/css/project-style.css">

<!-- ═══════════════ HERO ═══════════════ -->
<div class="project-hero">
  <?php if (!empty($project_hero_image)): ?>
    <img src="<?= htmlspecialchars($project_hero_image) ?>" alt="<?= htmlspecialchars($project_title) ?>" class="project-hero-bg">
  <?php endif; ?>

  <div class="project-hero-inner">
    <div class="badge"><?= htmlspecialchars($project_badge) ?></div>
    <h1><?= htmlspecialchars($project_title) ?></h1>
    <p><?= htmlspecialchars($project_intro) ?></p>
    <div class="pp-hero-btns">
      <a href="../donate.php?project=<?= urlencode($project_title) ?>" class="pp-btn-donate">
        <i class="fas fa-heart"></i> <?= t('donate_now') ?>
      </a>
      <a href="../project.php" class="pp-btn-back">
        <i class="fas fa-arrow-left"></i> <?= t('see_all_projects') ?>
      </a>
    </div>
  </div>
</div>
<div class="project-hero-rule"></div>

<!-- Breadcrumb -->
<div class="pp-breadcrumb">
  <a href="../index.php"><i class="fas fa-home"></i> <?= t('home') ?></a>
  <span class="sep">›</span>
  <a href="../project.php"><?= t('projects') ?></a>
  <span class="sep">›</span>
  <span class="current"><?= htmlspecialchars($project_title) ?></span>
</div>

<!-- ═══════════════ CONTENT ═══════════════ -->
<div class="section-wrap" style="background:#f0faf4;">
  <div class="project-content">

    <!-- LEFT -->
    <div>
      <div class="project-main-img">
        <?php if (!empty($project_image)): ?>
          <img src="<?= htmlspecialchars($project_image) ?>" alt="<?= htmlspecialchars($project_title) ?>" class="proj-img">
        <?php else: ?>
          <div class="proj-placeholder" style="background:<?= $project_color ?>;"><i class="<?= htmlspecialchars($project_icon) ?>"></i></div>
        <?php endif; ?>
      </div>

      <div class="project-desc">
        <span class="pp-section-label">About This Project</span>
        <h2><?= htmlspecialchars($project_title) ?></h2>
        <?php foreach ($description as $para): ?><p><?= htmlspecialchars($para) ?></p><?php endforeach; ?>
      </div>

      <div class="impact-grid">
        <?php foreach ($impact as $item): ?>
          <div class="impact-card">
            <i class="<?= htmlspecialchars($item['icon']) ?>"></i>
            <span><?= htmlspecialchars($item['text']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="pp-how-block" style="margin-top:24px;">
        <span class="pp-section-label">How It Works</span>
        <h2>Your Donation in 3 Steps</h2>
        <div class="how-steps">
          <div class="how-step"><div class="step-num">1</div><div class="step-text"><h4>You Donate</h4><p>Choose your amount and donate securely through our payment gateway.</p></div></div>
          <div class="how-step"><div class="step-num">2</div><div class="step-text"><h4>We Deliver</h4><p>Our ground team identifies beneficiaries and delivers directly to them.</p></div></div>
          <div class="how-step"><div class="step-num">3</div><div class="step-text"><h4>You See the Impact</h4><p>We share photos and updates so you can see exactly how your donation helped.</p></div></div>
        </div>
      </div>
    </div>

    <!-- RIGHT SIDEBAR -->
    <div class="donate-sidebar">
      <h3>Support This Project</h3>

      <div class="sidebar-meta">
        <span><?= t('raised') ?>: <strong><?= htmlspecialchars($raised) ?></strong></span>
        <span><?= t('goal') ?>: <?= htmlspecialchars($goal) ?></span>
      </div>
      <div class="progress-bar" style="height:8px;margin-bottom:4px;">
        <div class="progress-fill" data-w="<?= htmlspecialchars($pct) ?>%"></div>
      </div>
      <p style="font-size:12px;color:#718096;text-align:right;margin-bottom:16px;"><?= htmlspecialchars($pct) ?>% funded</p>

      <!-- Quick-donate form → passes project + amount to donate.php -->
      <form id="sidebarDonateForm" action="../donate.php" method="GET">
        <input type="hidden" name="project" value="<?= htmlspecialchars($project_title) ?>">
        <input type="hidden" name="project" value="<?= htmlspecialchars($project_title) ?>">

        <span class="sidebar-label">Choose an Amount:</span>
        <div class="amount-picks" style="margin-bottom:10px;">
          <button type="button" class="amount-pick sidebar-pick" data-amount="200">৳ 200</button>
          <button type="button" class="amount-pick sidebar-pick" data-amount="500">৳ 500</button>
          <button type="button" class="amount-pick sidebar-pick" data-amount="1000">৳ 1,000</button>
          <button type="button" class="amount-pick sidebar-pick" data-amount="2000">৳ 2,000</button>
        </div>

        <div class="sidebar-custom-amount">
          <label for="sidebarCustomAmt" style="font-size:12px;font-weight:600;color:#4a5568;margin-bottom:5px;display:block;">Or enter custom amount (BDT):</label>
          <div class="sidebar-amount-row">
            <span class="taka-sign">৳</span>
            <input type="number" id="sidebarCustomAmt" name="amount" min="1" placeholder="e.g. 1500" class="sidebar-amount-input" required>
          </div>
        </div>

        <button type="submit" class="pp-sidebar-donate" style="margin-top:14px;">
          <i class="fas fa-heart"></i> <?= t('donate_now') ?>
        </button>
      </form>

      <hr>

      <div class="pp-project-id">
        <div class="pp-id-icon" style="background:<?= $project_color ?>;"><i class="<?= htmlspecialchars($project_icon) ?>"></i></div>
        <div>
          <div class="pp-id-name"><?= htmlspecialchars($project_title) ?></div>
          <div class="pp-id-cat"><?= htmlspecialchars($project_badge) ?> Project</div>
        </div>
      </div>

      <ul class="pp-trust-list">
        <li><i class="fas fa-shield-halved"></i> 100% secure payment</li>
        <li><i class="fas fa-check-circle"></i> Verified charity</li>
        <li><i class="fas fa-camera"></i> Photo updates for donors</li>
      </ul>

      <div class="sidebar-help">
        <div class="help-label">Need Help?</div>
        <div class="help-number">+8801792861249</div>
      </div>
    </div>

  </div>
</div>

<!-- Related Projects -->
<div class="related-strip">
  <div class="section-inner">
    <h3>Explore Other Projects</h3>
    <div class="related-grid">
      <a href="school-bags.php" class="related-card"><div class="related-icon" style="background:linear-gradient(135deg,#1a3a5c,#3b82c4);"><i class="fas fa-backpack"></i></div><div class="related-info"><div class="r-title">School Bags</div><div class="r-sub">Education</div></div></a>
      <a href="healing-bangladesh.php" class="related-card"><div class="related-icon" style="background:linear-gradient(135deg,#0a3d3a,#0d9488);"><i class="fas fa-heart-pulse"></i></div><div class="related-info"><div class="r-title">Healing Bangladesh</div><div class="r-sub">Healthcare</div></div></a>
      <a href="gift-of-water.php" class="related-card"><div class="related-icon" style="background:linear-gradient(135deg,#0c3d4a,#0891b2);"><i class="fas fa-droplet"></i></div><div class="related-info"><div class="r-title">Gift of Water</div><div class="r-sub">Water</div></div></a>
      <a href="emergency-aid.php" class="related-card"><div class="related-icon" style="background:linear-gradient(135deg,#4a0a1a,#e11d48);"><i class="fas fa-hand-holding-heart"></i></div><div class="related-info"><div class="r-title">Emergency Aid</div><div class="r-sub">Emergency</div></div></a>
      <a href="build-a-masjid.php" class="related-card"><div class="related-icon" style="background:linear-gradient(135deg,#2d1a5c,#7c3aed);"><i class="fas fa-mosque"></i></div><div class="related-info"><div class="r-title">Build a Masjid</div><div class="r-sub">Faith</div></div></a>
      <a href="sponsor-yateem.php" class="related-card"><div class="related-icon" style="background:linear-gradient(135deg,#3a1a10,#c05020);"><i class="fas fa-child"></i></div><div class="related-info"><div class="r-title">Sponsor a Yateem</div><div class="r-sub">Orphan</div></div></a>
    </div>
  </div>
</div>

<script>
/* ── Sidebar quick-pick amount buttons ── */
document.querySelectorAll('.sidebar-pick').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var amt = this.getAttribute('data-amount');
    document.getElementById('sidebarCustomAmt').value = amt;
    document.querySelectorAll('.sidebar-pick').forEach(function(b){ b.classList.remove('active'); });
    this.classList.add('active');
  });
});
</script>

<?php include '../includes/footer.php'; ?>
