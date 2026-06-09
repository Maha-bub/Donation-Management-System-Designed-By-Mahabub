<?php
/* ============================================================
   includes/header.php  —  Top bar + Navbar
   ============================================================ */
if (session_status() === PHP_SESSION_NONE) session_start();
if (!defined('BASE_URL')) require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/lang.php';

$in_projects = (strpos($_SERVER['PHP_SELF'], '/projects/') !== false);
$root        = $in_projects ? '../' : '';
$current     = basename($_SERVER['PHP_SELF']);

$_is_donor  = donor_logged_in();
$_is_guest  = guest_allowed();
$_user_name = $_is_donor ? donor_name() : ($_is_guest ? t('guest') : '');

$dir = IS_RTL ? 'rtl' : 'ltr';

/* ── Load active campaigns for nav dropdown ── */
$_nav_campaigns = [];
try {
    $_nav_campaigns = $pdo->query(
        "SELECT slug, title, icon FROM campaigns WHERE status='active' ORDER BY sort_order ASC, id ASC"
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) { /* silently fail if table not ready yet */ }

/* slug → dedicated page map */
$_slug_to_page = [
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

function nav_campaign_link(array $c, string $root, array $map): string {
    $slug = $c['slug'];
    $icon = htmlspecialchars($c['icon'] ?? 'fas fa-hand-holding-heart');
    $name = htmlspecialchars($c['title']);
    if (isset($map[$slug])) {
        $href = $root . $map[$slug];
    } else {
        $href = $root . 'donate.php?project=' . urlencode($c['title']);
    }
    return "<a href=\"$href\"><i class=\"$icon\"></i> $name</a>";
}
?>
<!DOCTYPE html>
<html lang="<?= CURRENT_LANG ?>" dir="<?= $dir ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title ?? 'Esho Desh Gori') ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="<?= $root ?>assets/css/style.css">
  <?php if (IS_RTL): ?>
  <style>body{direction:rtl;text-align:right;} .footer-inner,.header-inner,.top-bar{direction:rtl;} nav{flex-direction:row-reverse;} .dropdown{left:auto;right:0;}</style>
  <?php endif; ?>
</head>
<body>

<div class="mobile-overlay" id="mobileOverlay"></div>

<!-- MOBILE DRAWER -->
<div class="mobile-nav" id="mobileNav">
  <div class="mobile-nav-header">
    <div style="display:flex;align-items:center;gap:10px;">
      <img src="<?= $root ?>assets/images/logo.svg" alt="Logo" style="width:32px;height:32px;object-fit:contain;border-radius:50%;background:#0f5432;padding:2px;" onerror="this.src='<?= $root ?>assets/images/logo.png'">
      <div class="logo-text">Esho Desh Gori<span>Building Bangladesh Together</span></div>
    </div>
    <button class="mobile-close" id="mobileClose"><i class="fas fa-times"></i></button>
  </div>
  <div class="mobile-nav-body">
    <a href="<?= $root ?>index.php"><button class="mobile-nav-link <?= $current==='index.php'?'active':'' ?>"><i class="fas fa-home"></i> <?= t('home') ?></button></a>
    <button class="mobile-nav-link" id="mobileProjectsBtn"><span><i class="fas fa-hand-holding-heart"></i> <?= t('projects') ?></span><i class="fas fa-chevron-down"></i></button>
    <div class="mobile-dropdown" id="mobileDropdown">
      <?php if (empty($_nav_campaigns)): ?>
        <a href="<?= $root ?>project.php"><i class="fas fa-hand-holding-heart"></i> All Projects</a>
      <?php else: ?>
        <?php foreach ($_nav_campaigns as $c): echo nav_campaign_link($c, $root, $_slug_to_page) . "\n"; endforeach; ?>
      <?php endif; ?>
    </div>
    <a href="<?= $root ?>about-us.php"><button class="mobile-nav-link <?= $current==='about-us.php'?'active':'' ?>"><i class="fas fa-info-circle"></i> <?= t('about') ?></button></a>
    <a href="<?= $root ?>gallery.php"><button class="mobile-nav-link <?= $current==='gallery.php'?'active':'' ?>"><i class="fas fa-images"></i> <?= t('gallery') ?></button></a>
    <a href="<?= $root ?>contact-us.php"><button class="mobile-nav-link <?= $current==='contact-us.php'?'active':'' ?>"><i class="fas fa-envelope"></i> <?= t('contact') ?></button></a>
    <?php if ($_is_guest): ?>
      <a href="<?= $root ?>auth/login.php?mode=login"><button class="mobile-nav-link" style="color:#1a7a4a;"><i class="fas fa-right-to-bracket"></i> <?= t('login') ?></button></a>
      <a href="<?= $root ?>auth/register.php"><button class="mobile-nav-link" style="color:#1a7a4a;"><i class="fas fa-user-plus"></i> <?= t('register') ?></button></a>
    <?php elseif ($_is_donor): ?>
      <a href="<?= BASE_URL ?>/auth/logout.php"><button class="mobile-nav-link" style="color:#991b1b;"><i class="fas fa-sign-out-alt"></i> <?= t('logout') ?></button></a>
    <?php endif; ?>
  </div>
  <div class="mobile-nav-footer">
    <a href="<?= $root ?>donate.php"><button class="btn-donate" style="width:100%;justify-content:center;"><i class="fas fa-heart"></i> <?= t('donate_now') ?></button></a>
  </div>
</div>

<!-- TOP BAR -->
<div class="top-bar">
  <div class="contact-info">
    <a href="mailto:letsbuildthecountry6@gmail.com"><i class="fas fa-envelope"></i> letsbuildthecountry6@gmail.com</a>
    <a href="tel:+8801792861249" class="phone-link"><i class="fas fa-phone"></i> +880 1792-861249</a>
  </div>
  <div class="social-links">
    <a href="#"><i class="fab fa-facebook-f"></i></a>
    <a href="#"><i class="fab fa-instagram"></i></a>
    <a href="#"><i class="fab fa-youtube"></i></a>
    <a href="#"><i class="fab fa-whatsapp"></i></a>
  </div>
</div>

<!-- HEADER -->
<header>
  <div class="header-inner">

    <a href="<?= $root ?>index.php" class="logo">
      <div class="logo-icon">
        <img src="<?= $root ?>assets/images/logo.svg" alt="EDG Logo" onerror="this.src='<?= $root ?>assets/images/logo.png'">
      </div>
      <div class="logo-text">Esho Desh Gori<span>Building Bangladesh Together</span></div>
    </a>

    <nav id="desktopNav">
      <div class="nav-item"><a class="nav-link <?= $current==='index.php'?'active':'' ?>" href="<?= $root ?>index.php"><?= t('home') ?></a></div>
      <div class="nav-item">
        <button class="nav-link <?= $in_projects?'active':'' ?>"><?= t('projects') ?> <i class="fas fa-chevron-down"></i></button>
        <div class="dropdown">
          <?php if (empty($_nav_campaigns)): ?>
            <a href="<?= $root ?>project.php"><i class="fas fa-hand-holding-heart"></i> All Projects</a>
          <?php else: ?>
            <?php foreach ($_nav_campaigns as $c): echo nav_campaign_link($c, $root, $_slug_to_page) . "\n"; endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
      <div class="nav-item"><a class="nav-link <?= $current==='about-us.php'?'active':'' ?>" href="<?= $root ?>about-us.php"><?= t('about') ?></a></div>
      <div class="nav-item"><a class="nav-link <?= $current==='gallery.php'?'active':'' ?>" href="<?= $root ?>gallery.php"><?= t('gallery') ?></a></div>
      <div class="nav-item"><a class="nav-link <?= $current==='contact-us.php'?'active':'' ?>" href="<?= $root ?>contact-us.php"><?= t('contact') ?></a></div>
    </nav>

    <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">

      <!-- Language Switcher -->
      <div class="lang-switcher">
        <button class="lang-btn" id="langBtn"><i class="fas fa-globe"></i> <?= strtoupper(CURRENT_LANG) ?> <i class="fas fa-chevron-down" style="font-size:9px;"></i></button>
        <div class="lang-dropdown">
          <a href="?lang=en" class="<?= CURRENT_LANG==='en'?'lang-active':'' ?>"><span class="lang-flag">🇬🇧</span> English</a>
          <a href="?lang=bn" class="<?= CURRENT_LANG==='bn'?'lang-active':'' ?>"><span class="lang-flag">🇧🇩</span> বাংলা</a>
          <a href="?lang=ar" class="<?= CURRENT_LANG==='ar'?'lang-active':'' ?>"><span class="lang-flag">🇸🇦</span> العربية</a>
        </div>
      </div>

      <?php if ($_is_donor): ?>
        <div class="user-pill">
          <i class="fas fa-user-circle"></i>
          <span><?= htmlspecialchars(explode(' ', $_user_name)[0]) ?></span>
          <a href="<?= BASE_URL ?>/auth/logout.php" class="pill-logout" title="<?= t('logout') ?>"><i class="fas fa-sign-out-alt"></i></a>
        </div>
      <?php elseif ($_is_guest): ?>
        <div class="user-pill guest-pill">
          <i class="fas fa-user-secret"></i>
          <span><?= t('guest') ?></span>
          <a href="<?= BASE_URL ?>/auth/login.php?mode=login" class="pill-login"><?= t('login') ?></a>
          <span style="color:#ccc;font-size:11px;">|</span>
          <a href="<?= BASE_URL ?>/auth/register.php" class="pill-login"><?= t('register') ?></a>
        </div>
      <?php endif; ?>

      <a href="<?= $root ?>donate.php" id="desktopDonate">
        <button class="btn-donate"><i class="fas fa-heart"></i> <?= t('donate_now') ?></button>
      </a>
      <button class="hamburger" id="hamburger"><i class="fas fa-bars"></i></button>
    </div>

  </div>
</header>
