<?php
$page_title = "Our Projects - Esho Desh Gori";
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/lang.php';
require_donor_login();

$campaigns = $pdo->query("SELECT * FROM campaigns WHERE status='active' ORDER BY id ASC")->fetchAll();

$slug_map = [
  'school-bags'        => 'projects/school-bags.php',
  'income-generating'  => 'projects/income-generating.php',
  'healing-bangladesh' => 'projects/healing-bangladesh.php',
  'donate-a-house'     => 'projects/donate-a-house.php',
  'build-a-masjid'     => 'projects/build-a-masjid.php',
  'gift-of-water'      => 'projects/gift-of-water.php',
  'donate-a-quran'     => 'projects/donate-a-quran.php',
  'emergency-aid'      => 'projects/emergency-aid.php',
  'feed-daily'         => 'projects/feed-daily.php',
  'sponsor-yateem'     => 'projects/sponsor-yateem.php',
];
$card_img = [
  'school-bags'        => 'assets/images/projects/School_bag.webp',
  'income-generating'  => 'assets/images/projects/abd.webp',
  'healing-bangladesh' => 'assets/images/projects/abd.webp',
  'donate-a-house'     => 'assets/images/projects/house-donate.webp',
  'build-a-masjid'     => 'assets/images/projects/mosque.webp',
  'gift-of-water'      => 'assets/images/projects/tubweel.jpg',
  'donate-a-quran'     => 'assets/images/projects/quran.webp',
  'emergency-aid'      => 'assets/images/projects/relif.jpg',
  'feed-daily'         => 'assets/images/projects/water.webp',
  'sponsor-yateem'     => 'assets/images/projects/abd.webp',
];

include 'includes/header.php';
?>

<div class="page-hero">
  <h1>Our <span><?= t('projects') ?></span></h1>
  <p><?= t('choose_cause_sub') ?></p>
</div>

<div class="section-wrap cards-section">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-label"><i class="fas fa-hand-holding-heart"></i> <?= t('our_projects') ?></div>
      <h2 class="section-title"><?= t('choose_cause') ?></h2>
      <p class="section-subtitle"><?= t('choose_cause_sub') ?></p>
    </div>

    <?php if (empty($campaigns)): ?>
      <div style="text-align:center;padding:60px 20px;color:#6b7280;">
        <i class="fas fa-folder-open" style="font-size:48px;margin-bottom:14px;opacity:.3;"></i>
        <p>No active campaigns at the moment. Please check back soon.</p>
      </div>
    <?php else: ?>
    <div class="cards-grid">
      <?php foreach ($campaigns as $c):
        $slug = $c['slug'];
        $link = $slug_map[$slug] ?? '#';
        $img  = $card_img[$slug]  ?? '';
        $pct  = min((int)$c['pct_funded'], 100);
      ?>
      <div class="card">
        <div class="card-img" style="background:<?= htmlspecialchars($c['color']) ?>;">
          <?php if ($img): ?>
            <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($c['title']) ?>" class="card-real-img">
          <?php else: ?>
            <i class="<?= htmlspecialchars($c['icon']) ?> card-img-icon"></i>
          <?php endif; ?>
          <div class="card-img-label"><?= htmlspecialchars($c['category']) ?></div>
        </div>
        <div class="card-body">
          <div class="card-title"><?= htmlspecialchars($c['title']) ?></div>
          <div class="card-desc"><?= htmlspecialchars($c['intro'] ?? '') ?></div>
          <div class="progress-bar"><div class="progress-fill" data-w="<?= $pct ?>%"></div></div>
          <div class="card-meta">
            <span><?= t('raised') ?>: <strong>৳<?= number_format($c['raised_amount'],0) ?></strong></span>
            <span><?= t('goal') ?>: ৳<?= number_format($c['goal_amount'],0) ?></span>
          </div>
          <a href="<?= htmlspecialchars($link) ?>">
            <button class="btn-card"><i class="fas fa-arrow-right"></i> View &amp; Donate</button>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
