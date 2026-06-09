<?php
$page_title = "Esho Desh Gori - Home";
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/lang.php';
require_donor_login();

/* Load ACTIVE campaigns from DB for the cards section */
$campaigns = $pdo->query("SELECT * FROM campaigns WHERE status='active' ORDER BY id ASC")->fetchAll();

/* Gallery images for homepage preview */
$gallery_images = [
  ['src'=>'assets/images/projects/relif.jpg',         'title'=>'Emergency Relief Work 2024'],
  ['src'=>'assets/images/projects/School_bag.webp',   'title'=>'School Bags Distribution'],
  ['src'=>'assets/images/projects/tubweel.jpg',        'title'=>'Tubewell Installation'],
  ['src'=>'assets/images/projects/mosque.webp',        'title'=>'Masjid Construction'],
  ['src'=>'assets/images/projects/quran.webp',         'title'=>'Quran Distribution'],
  ['src'=>'assets/images/projects/house-donate.webp',  'title'=>'Home for a Family'],
  ['src'=>'assets/images/projects/abd.webp',           'title'=>'Community Programme'],
  ['src'=>'assets/images/gallery/photo8.jpg',          'title'=>'Clean Water Initiative'],
  ['src'=>'assets/images/gallery/photo9.webp',         'title'=>'Food & Water Drive'],
];
$gallery_preview = array_slice($gallery_images, 0, 6); // first 6 on homepage

/* Map project slug → page file */
$slug_map = [
  'school-bags'       => 'projects/school-bags.php',
  'income-generating' => 'projects/income-generating.php',
  'healing-bangladesh'=> 'projects/healing-bangladesh.php',
  'donate-a-house'    => 'projects/donate-a-house.php',
  'build-a-masjid'    => 'projects/build-a-masjid.php',
  'gift-of-water'     => 'projects/gift-of-water.php',
  'donate-a-quran'    => 'projects/donate-a-quran.php',
  'emergency-aid'     => 'projects/emergency-aid.php',
  'feed-daily'        => 'projects/feed-daily.php',
  'sponsor-yateem'    => 'projects/sponsor-yateem.php',
];

/* Map slug → card image */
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

<!-- ═══════════════════════════════════════════════
     CAROUSEL
     ═══════════════════════════════════════════════ -->
<div class="carousel" id="carousel">
  <div class="carousel-track" id="carouselTrack">

    <div class="slide slide-1">
      <img src="assets/images/projects/relif.jpg" alt="Relief" class="slide-bg-img">
      <div class="slide-content">
        <div class="slide-tag">✨ <?= t('stats_families') ?></div>
        <h1>Help Us Build a<br><em>Better Bangladesh</em></h1>
        <p>Every donation brings hope to the underprivileged. Join thousands of donors transforming lives across the nation.</p>
        <div class="slide-actions">
          <a href="donate.php"><button class="btn-primary"><i class="fas fa-heart"></i> <?= t('donate_now') ?></button></a>
          <a href="about-us.php"><button class="btn-outline">Learn More</button></a>
        </div>
      </div>
    </div>

    <div class="slide slide-2">
      <img src="assets/images/projects/School_bag.webp" alt="Education" class="slide-bg-img">
      <div class="slide-content">
        <div class="slide-tag">🎒 Education Matters</div>
        <h1>Give a Child a<br><em>School Bag Today</em></h1>
        <p>Education is the most powerful weapon. Donate a school bag and change the course of a child's future.</p>
        <div class="slide-actions">
          <a href="projects/school-bags.php"><button class="btn-primary"><i class="fas fa-backpack"></i> Donate School Bags</button></a>
          <a href="project.php"><button class="btn-outline"><?= t('see_all_projects') ?></button></a>
        </div>
      </div>
    </div>

    <div class="slide slide-3">
      <img src="assets/images/projects/tubwell.jpg" alt="Water" class="slide-bg-img">
      <div class="slide-content">
        <div class="slide-tag">💧 Clean Water For All</div>
        <h1>Gift the <em>Blessing<br>of Clean Water</em></h1>
        <p>Thousands lack safe drinking water. Install a tubewell and give communities the gift of life.</p>
        <div class="slide-actions">
          <a href="projects/gift-of-water.php"><button class="btn-primary"><i class="fas fa-droplet"></i> Gift Water</button></a>
          <a href="gallery.php"><button class="btn-outline"><?= t('see_more') ?></button></a>
        </div>
      </div>
    </div>

  </div>
  <button class="carousel-btn prev" id="prevBtn"><i class="fas fa-chevron-left"></i></button>
  <button class="carousel-btn next" id="nextBtn"><i class="fas fa-chevron-right"></i></button>
  <div class="carousel-dots">
    <div class="dot active" data-index="0"></div>
    <div class="dot" data-index="1"></div>
    <div class="dot" data-index="2"></div>
  </div>
</div>

<!-- STATS BAR -->
<div class="stats-bar">
  <div class="stat-item"><div class="stat-num">12K+</div><div class="stat-label"><?= t('stats_families') ?></div></div>
  <div class="stat-item"><div class="stat-num">৳2.4Cr</div><div class="stat-label"><?= t('stats_raised') ?></div></div>
  <div class="stat-item"><div class="stat-num">50+</div><div class="stat-label"><?= t('stats_projects') ?></div></div>
  <div class="stat-item"><div class="stat-num">8K+</div><div class="stat-label"><?= t('stats_donors') ?></div></div>
</div>

<!-- ═══════════════════════════════════════════════
     CAMPAIGNS SECTION — loaded from DB
     (Admin dashboard থেকে active/inactive হলে এখানে show/hide হবে)
     ═══════════════════════════════════════════════ -->
<div class="section-wrap cards-section">
  <div class="section-inner">
    <div class="section-header">
      <div class="section-label"><i class="fas fa-hand-holding-heart"></i> <?= t('our_projects') ?></div>
      <h2 class="section-title"><?= t('choose_cause') ?></h2>
      <p class="section-subtitle"><?= t('choose_cause_sub') ?></p>
    </div>

    <?php if (empty($campaigns)): ?>
      <p style="text-align:center;color:#6b7280;padding:40px;">No active campaigns at the moment. Please check back soon.</p>
    <?php else: ?>
    <div class="cards-grid">
      <?php foreach ($campaigns as $c):
        $slug   = $c['slug'];
        $img    = !empty($c['image']) ? $c['image'] : ($card_img[$slug] ?? '');
        $pct    = min((int)$c['pct_funded'], 100);
        /* If a dedicated project page exists → go there; else go direct to donate */
        if (isset($slug_map[$slug])) {
            $link = $slug_map[$slug];
        } else {
            $link = 'donate.php?project=' . urlencode($c['title']);
        }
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
            <span><?= t('raised') ?>: <strong>৳<?= number_format($c['raised_amount'], 0) ?></strong></span>
            <span><?= t('goal') ?>: ৳<?= number_format($c['goal_amount'], 0) ?></span>
          </div>
          <a href="<?= htmlspecialchars($link) ?>">
            <button class="btn-card"><i class="fas fa-heart"></i> Donate</button>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div style="text-align:center;margin-top:32px;">
      <a href="project.php">
        <button class="btn-primary" style="font-size:15px;padding:12px 32px;">
          <i class="fas fa-hand-holding-heart"></i> <?= t('see_all_projects') ?>
        </button>
      </a>
    </div>

  </div>
</div>

<!-- CTA BAND -->
<div class="cta-band">
  <h2>Every Taka Counts. Every Soul Matters.</h2>
  <p>Join our growing family of donors who believe in a compassionate, thriving Bangladesh.</p>
  <a href="donate.php">
    <button class="btn-primary" style="margin:0 auto;display:inline-flex;font-size:15px;padding:13px 34px;">
      <i class="fas fa-heart"></i> <?= t('donate_now') ?>
    </button>
  </a>
</div>

<!-- ═══════════════════════════════════════════════
     GALLERY PREVIEW — with real images + See More
     ═══════════════════════════════════════════════ -->
<div class="gallery-section">
  <div style="max-width:1200px;margin:0 auto;">
    <div class="section-label" style="background:rgba(255,255,255,0.12);color:#f0c040;"><i class="fas fa-images"></i> Our Work in Action</div>
    <h2 class="section-title" style="color:white;"><?= t('gallery_title') ?> <span style="color:#f0c040;">Gallery</span></h2>
    <p class="section-subtitle" style="color:rgba(255,255,255,0.6);"><?= t('gallery_sub') ?></p>

    <div class="gallery-grid">
      <!-- Large featured item -->
      <div class="gallery-item large">
        <img src="<?= htmlspecialchars($gallery_preview[0]['src']) ?>" alt="<?= htmlspecialchars($gallery_preview[0]['title']) ?>" class="g-img">
        <div class="gallery-overlay"><p><?= htmlspecialchars($gallery_preview[0]['title']) ?></p></div>
      </div>
      <?php for ($gi = 1; $gi < count($gallery_preview); $gi++): ?>
      <div class="gallery-item">
        <img src="<?= htmlspecialchars($gallery_preview[$gi]['src']) ?>" alt="<?= htmlspecialchars($gallery_preview[$gi]['title']) ?>" class="g-img">
        <div class="gallery-overlay"><p><?= htmlspecialchars($gallery_preview[$gi]['title']) ?></p></div>
      </div>
      <?php endfor; ?>
    </div>

    <div style="text-align:center;margin-top:28px;">
      <a href="gallery.php">
        <button class="btn-primary"><i class="fas fa-images"></i> <?= t('see_more') ?></button>
      </a>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
