<?php
require_once __DIR__ . '/lang.php';
$root = $root ?? '';
?>
<footer>
  <div class="footer-inner">
    <div class="footer-brand">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
        <img src="<?= $root ?>assets/images/logo.png" alt="EDG Logo"
             style="width:46px;height:46px;border-radius:50%;object-fit:contain;background:rgba(255,255,255,0.1);padding:4px;"
             onerror="this.style.display='none'">
        <div>
          <div style="font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:#cde8d8;line-height:1.1;">Esho Desh Gori</div>
          <div style="font-size:11px;color:rgba(255,255,255,0.4);">Building Bangladesh Together</div>
        </div>
      </div>
      <p><?= t('footer_desc') ?></p>
      <div class="footer-social">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-youtube"></i></a>
        <a href="#"><i class="fab fa-whatsapp"></i></a>
        <a href="#"><i class="fab fa-tiktok"></i></a>
      </div>
      <!-- Founder info -->
      <div style="margin-top:18px;padding:14px;background:rgba(255,255,255,0.06);border-radius:12px;border:1px solid rgba(255,255,255,0.1);">
        <div style="font-size:11px;color:rgba(255,255,255,0.4);letter-spacing:1px;text-transform:uppercase;margin-bottom:6px;">Founder</div>
        <div style="display:flex;align-items:center;gap:10px;">
          <img src="<?= $root ?>assets/images/founder.jpg"
               alt="Anarul Islam Rana"
               style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,0.2);"
               onerror="this.style.background='rgba(255,255,255,0.1)';this.removeAttribute('src');">
          <div>
            <div style="font-size:13px;font-weight:600;color:#cde8d8;">Anarul Islam Rana</div>
            <div style="font-size:11px;color:rgba(255,255,255,0.45);">Founder & Chairman</div>
          </div>
        </div>
      </div>
    </div>

    <div class="footer-col">
      <h4><?= t('quick_links') ?></h4>
      <ul>
        <li><a href="<?= $root ?>index.php"><?= t('home') ?></a></li>
        <li><a href="<?= $root ?>about-us.php"><?= t('about') ?></a></li>
        <li><a href="<?= $root ?>project.php"><?= t('our_projects') ?></a></li>
        <li><a href="<?= $root ?>gallery.php"><?= t('gallery') ?></a></li>
        <li><a href="<?= $root ?>contact-us.php"><?= t('contact') ?></a></li>
        <li><a href="<?= $root ?>donate.php"><?= t('donate_now') ?></a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4><?= t('our_projects') ?></h4>
      <ul>
        <li><a href="<?= $root ?>projects/school-bags.php">School Bags</a></li>
        <li><a href="<?= $root ?>projects/healing-bangladesh.php">Healing Bangladesh</a></li>
        <li><a href="<?= $root ?>projects/build-a-masjid.php">Build a Masjid</a></li>
        <li><a href="<?= $root ?>projects/gift-of-water.php">Gift of Water</a></li>
        <li><a href="<?= $root ?>projects/feed-daily.php">Feed Daily</a></li>
        <li><a href="<?= $root ?>projects/sponsor-yateem.php">Sponsor a Yateem</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4><?= t('contact') ?></h4>
      <ul>
        <li><a href="mailto:letsbuildthecountry6@gmail.com"><i class="fas fa-envelope" style="color:#4caf73;margin-right:6px;"></i>letsbuildthecountry6@gmail.com</a></li>
        <li><a href="tel:+8801792861249"><i class="fas fa-phone" style="color:#4caf73;margin-right:6px;"></i>+880 1792-861249</a></li>
        <li><a href="#"><i class="fas fa-location-dot" style="color:#4caf73;margin-right:6px;"></i>Dhaka, Bangladesh</a></li>
        <li><a href="#"><i class="fas fa-clock" style="color:#4caf73;margin-right:6px;"></i>Sat–Thu, 9 AM – 6 PM</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <span>&copy; <?= date('Y') ?> Esho Desh Gori Foundation. <?= t('all_rights') ?></span>
    <span>Made with <i class="fas fa-heart" style="color:#4caf73;"></i> for Bangladesh</span>
  </div>
</footer>

<script src="<?= $root ?>assets/js/script.js"></script>
</body>
</html>
