<?php
$page_title = "Gallery - Esho Desh Gori";
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/lang.php';
require_donor_login();
include 'includes/header.php';

/*
 * ✏️ TO ADD MORE PHOTOS:
 *    1. Put image in assets/images/gallery/
 *    2. Add a new entry below in the same format
 *    cat values: education | healthcare | flood | plantation | event | community
 */
$photos = [
  [
    'img'   => 'assets/images/gallery/photo1.webp',
    'title' => 'School Bags Distribution — Sylhet',
    'cat'   => 'education',
    'date'  => 'March 2024',
  ],
  [
    'img'   => 'assets/images/gallery/photo2.webp',
    'title' => 'Community Health Programme',
    'cat'   => 'healthcare',
    'date'  => 'January 2024',
  ],
  [
    'img'   => 'assets/images/gallery/photo3.webp',
    'title' => 'Home For a Family — Rangpur',
    'cat'   => 'community',
    'date'  => 'February 2024',
  ],
  [
    'img'   => 'assets/images/gallery/photo4.webp',
    'title' => 'Masjid Construction — Barisal',
    'cat'   => 'event',
    'date'  => 'June 2024',
  ],
  [
    'img'   => 'assets/images/gallery/photo5.webp',
    'title' => 'Quran Distribution — Dhaka',
    'cat'   => 'education',
    'date'  => 'December 2023',
  ],
  [
    'img'   => 'assets/images/gallery/photo6.jpg',
    'title' => 'Flood Relief Operation — Sunamganj',
    'cat'   => 'flood',
    'date'  => 'April 2024',
  ],
  [
    'img'   => 'assets/images/gallery/photo7.jpg',
    'title' => 'Tubewell Installation — Mymensingh',
    'cat'   => 'plantation',
    'date'  => 'November 2023',
  ],
  [
    'img'   => 'assets/images/gallery/photo8.jpg',
    'title' => 'Clean Water For Villages — Khulna',
    'cat'   => 'flood',
    'date'  => 'March 2024',
  ],
  [
    'img'   => 'assets/images/gallery/photo9.webp',
    'title' => 'Water & Food Initiative — Rajshahi',
    'cat'   => 'community',
    'date'  => 'October 2023',
  ],
];

$cat_labels = [
  'education'  => 'Education',
  'healthcare' => 'Healthcare',
  'flood'      => 'Flood Relief',
  'plantation' => 'Tree Plantation',
  'event'      => 'Events',
  'community'  => 'Community',
];
?>

<!-- HERO -->
<div class="gallery-page-hero gallery-page-hero--img">
  <img src="assets/images/gallery/photo4.webp" alt="Gallery Hero" class="page-hero-bg-img">
  <div class="page-hero-overlay"></div>
  <div class="eyebrow">Our Gallery</div>
  <h1>Moments That <em>Matter</em></h1>
  <p>A glimpse into the lives we're changing together.</p>
</div>

<!-- FILTER + GRID -->
<div class="section-wrap" style="background:#f0faf4;">
  <div class="section-inner">

    <div class="filter-bar" id="filterBar">
      <button class="pill active" data-cat="all">All</button>
      <?php foreach ($cat_labels as $key => $label): ?>
        <button class="pill" data-cat="<?= $key ?>"><?= $label ?></button>
      <?php endforeach; ?>
    </div>

    <p style="font-size:13px; color:#718096; margin-bottom:20px;">
      Showing <strong style="color:#2e7d4f;"><?= count($photos) ?></strong> photos
    </p>

    <div class="gpage-grid">
      <?php foreach ($photos as $photo): ?>
        <?php $label = $cat_labels[$photo['cat']] ?? $photo['cat']; ?>
        <div class="gpage-card" data-cat="<?= $photo['cat'] ?>">

          <div class="gpage-card-img"
               onclick="openLightbox(
                 '<?= htmlspecialchars($photo['img']) ?>',
                 '<?= htmlspecialchars($photo['title']) ?>',
                 '<?= htmlspecialchars($label) ?>',
                 '<?= htmlspecialchars($photo['date']) ?>'
               )">
            <img
              src="<?= htmlspecialchars($photo['img']) ?>"
              alt="<?= htmlspecialchars($photo['title']) ?>"
              loading="lazy"
              onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
            >
            <div class="gpage-card-img-fallback" style="display:none;width:100%;height:100%;background:linear-gradient(135deg,#1a5c2e,#4caf73);align-items:center;justify-content:center;flex-direction:column;color:rgba(255,255,255,0.5);font-size:13px;gap:8px;">
              <i class="fas fa-image" style="font-size:36px;"></i>
              <span>Image coming soon</span>
            </div>
            <div class="gpage-overlay">
              <div class="gpage-zoom"><i class="fas fa-search-plus"></i></div>
            </div>
          </div>

          <div class="gpage-card-body">
            <span class="gpage-tag"><?= htmlspecialchars($label) ?></span>
            <div class="gpage-title"><?= htmlspecialchars($photo['title']) ?></div>
            <div class="gpage-date"><?= htmlspecialchars($photo['date']) ?></div>
          </div>

        </div>
      <?php endforeach; ?>
    </div>

    <div class="gallery-empty" id="galleryEmpty">
      <i class="fas fa-image"></i>
      <p>No photos in this category yet.</p>
    </div>

  </div>
</div>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox">
  <div class="lb-box">
    <div class="lb-img-area">
      <img id="lbImg" src="" alt="Gallery Photo">
    </div>
    <div class="lb-footer">
      <div class="lb-info">
        <div class="lb-tag-small" id="lbTagSmall"></div>
        <div class="lb-title" id="lbTitle"></div>
        <div class="lb-date"  id="lbDate"></div>
      </div>
      <div class="lb-actions">
        <button class="lb-close-btn" onclick="closeLightbox()">
          <i class="fas fa-times"></i>
        </button>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
