<?php
/* ============================================================
   donate.php  —  DONATION PAGE
   ============================================================ */

/* ── POST Handler — form submit এলে এখানে আসবে ── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'includes/db.php';

    /* ── Input sanitize ── */
    $project   = trim(strip_tags($_POST['project']   ?? ''));
    $intention = trim(strip_tags($_POST['intention'] ?? ''));
    $name      = trim(strip_tags($_POST['name']      ?? ''));
    $phone     = trim(strip_tags($_POST['phone']     ?? ''));
    $city      = trim(strip_tags($_POST['city']      ?? ''));
    $address   = trim(strip_tags($_POST['address']   ?? ''));
    $amount    = floatval($_POST['amount'] ?? 0);
    $ip        = $_SERVER['REMOTE_ADDR'] ?? null;

    /* ── Basic validation ── */
    $errors = [];
    if (empty($project))               $errors[] = 'Project is required.';
    if (empty($intention))             $errors[] = 'Intention is required.';
    if (empty($name))                  $errors[] = 'Name is required.';
    if (!preg_match('/^01[0-9]{9}$/', $phone))
                                       $errors[] = 'Invalid phone number.';
    if (empty($city))                  $errors[] = 'City is required.';
    if (empty($address))               $errors[] = 'Address is required.';
    if ($amount <= 0)                  $errors[] = 'Invalid donation amount.';

    if (empty($errors)) {
        /* ── Insert into DB ── */
        $stmt = $pdo->prepare("
            INSERT INTO donations
                (project, intention, name, phone, city, address, amount, ip_address)
            VALUES
                (:project, :intention, :name, :phone, :city, :address, :amount, :ip)
        ");
        $stmt->execute([
            ':project'   => $project,
            ':intention' => $intention,
            ':name'      => $name,
            ':phone'     => $phone,
            ':city'      => $city,
            ':address'   => $address,
            ':amount'    => $amount,
            ':ip'        => $ip,
        ]);

        /* ── Success — redirect করুন payment gateway এ অথবা thank you page এ ── */
        header('Location: donate.php?success=1');
        exit;
    }
    /* Error হলে নিচে form render হবে $errors সহ */
}

$page_title = "Donate - Esho Desh Gori";
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/lang.php';
require_donor_login();

/* ── Pre-fill values from GET (coming from project pages) ── */
$prefill_project = trim(strip_tags($_GET['project'] ?? ''));
$prefill_amount  = intval($_GET['amount'] ?? 0);
include 'includes/header.php';

/* Success message দেখানো */
$show_success = isset($_GET['success']);
?>

<!-- Page Hero -->
<div class="page-hero">
  <h1>Donate & <span>Make a Difference</span></h1>
  <p>Secure Online Donation Gateway</p>
</div>
<div class="page-hero-rule"></div>

<div class="section-wrap" style="background:#f0faf4;">
  <div class="donate-page-wrap">
    <div class="donate-grid">

      <!-- ── LEFT INFO PANEL ── -->
      <div class="donate-left">
        <div class="donate-panel-title">Accepted Payments</div>
        <div class="donate-panel-sub">All transactions are encrypted &amp; secure</div>

        <div class="secure-badge">
          <i class="fas fa-shield-halved"></i>
          <span>You will be redirected to a<br>secure payment gateway</span>
        </div>

        <div class="payment-label">Payment Methods</div>

        <div class="payment-list">
          <div class="payment-item">
            <div class="payment-icon">📱</div>
            <span>bKash (Online Gateway)</span>
            <div class="payment-check"></div>
          </div>
          <div class="payment-item">
            <div class="payment-icon">🚀</div>
            <span>Nagad / Rocket</span>
            <div class="payment-check"></div>
          </div>
          <div class="payment-item">
            <div class="payment-icon">💳</div>
            <span>Visa / MasterCard / AmEx</span>
            <div class="payment-check"></div>
          </div>
          <div class="payment-item">
            <div class="payment-icon">🏦</div>
            <span>Bank Transfer</span>
            <div class="payment-check"></div>
          </div>
        </div>

        <div class="emergency-block">
          <div class="em-label">Emergency Contact</div>
          <!-- ✏️ Change phone here -->
          <div class="em-number">+8801792861249</div>
        </div>
      </div><!-- end donate-left -->


      <!-- ── RIGHT FORM ── -->
      <div class="donate-right">
        <div class="donate-heading">Complete Your Donation</div>
        <div class="donate-sub">Fill in your details to proceed securely</div>

        <?php if ($show_success): ?>
          <div style="background:#e8f5ee;border:1px solid #a8d5b8;border-radius:10px;padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;gap:12px;">
            <i class="fas fa-check-circle" style="color:#1a7a4a;font-size:20px;"></i>
            <div>
              <strong style="color:#0f5432;">Donation submitted successfully!</strong><br>
              <span style="font-size:13px;color:#4a7a5a;">Thank you. We will contact you shortly to confirm your payment.</span>
            </div>
          </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
          <div style="background:#fff5f5;border:1px solid #f5c6cb;border-radius:10px;padding:14px 18px;margin-bottom:18px;">
            <strong style="color:#c0392b;font-size:13px;"><i class="fas fa-exclamation-circle"></i> Please fix the following:</strong>
            <ul style="margin:8px 0 0 18px;font-size:13px;color:#c0392b;">
              <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form id="donateFormEl" action="donate.php" method="POST">
          <div class="form-grid">

            <!-- Select Project -->
            <div class="form-group">
              <label>Select Project <span class="req">*</span></label>
              <select name="project" required>
                <option value="" disabled <?= $prefill_project ? '' : 'selected' ?>>Choose a project</option>
                <?php
                /* Load active campaigns from DB so new ones auto-appear */
                require_once 'includes/db.php';
                $db_campaigns = $pdo->query("SELECT title FROM campaigns WHERE status='active' ORDER BY sort_order ASC, id ASC")->fetchAll();
                $projects = array_column($db_campaigns, 'title');
                /* Always keep General Fund as last option */
                if (!in_array('General Fund', $projects)) $projects[] = 'General Fund';
                foreach ($projects as $p):
                  $sel = ($prefill_project === $p) ? 'selected' : '';
                ?>
                ?>
                <option <?= $sel ?>><?= htmlspecialchars($p) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Donation Intention -->
            <div class="form-group">
              <label>Donation Intention <span class="req">*</span></label>
              <select name="intention" required>
                <option value="" disabled selected>Choose intention</option>
                <option>Sadaqah</option>
                <option>Zakat</option>
                <option>Lillah</option>
                <option>General Donation</option>
              </select>
            </div>

            <!-- Name -->
            <div class="form-group">
              <label>Your Name <span class="req">*</span></label>
              <input type="text" name="name" placeholder="Enter full name" required>
            </div>

            <!-- Mobile -->
            <div class="form-group">
              <label>Mobile Number <span class="req">*</span></label>
              <input type="tel" name="phone" placeholder="01XXXXXXXXX" required>
            </div>

            <!-- City -->
            <div class="form-group">
              <label>City <span class="req">*</span></label>
              <input type="text" name="city" placeholder="Enter your city" required>
            </div>

            <!-- Address -->
            <div class="form-group">
              <label>Address <span class="req">*</span></label>
              <input type="text" name="address" placeholder="Your full address" required>
            </div>

            <!-- Amount -->
            <div class="form-group full">
              <label>Donation Amount (BDT) <span class="req">*</span></label>
              <!-- Quick pick buttons -->
              <div class="amount-picks">
                <button type="button" class="amount-pick" data-amount="200">৳ 200</button>
                <button type="button" class="amount-pick" data-amount="500">৳ 500</button>
                <button type="button" class="amount-pick" data-amount="1000">৳ 1,000</button>
                <button type="button" class="amount-pick" data-amount="2000">৳ 2,000</button>
                <button type="button" class="amount-pick" data-amount="5000">৳ 5,000</button>
              </div>
              <input type="number" name="amount" id="donateAmount" placeholder="e.g. 500" min="1" value="<?= $prefill_amount > 0 ? $prefill_amount : '' ?>" required>
            </div>

            <!-- CAPTCHA -->
            <div class="form-group full">
              <label>CAPTCHA <span class="req">*</span></label>
              <div class="captcha-row">
                <div class="captcha-img" id="captchaDisplay">15 + 10 = ?</div>
                <input type="text" id="captchaInput" name="captcha" class="captcha-input" placeholder="Enter answer" required>
              </div>
            </div>

            <!-- Submit -->
            <div class="form-group full">
              <button type="submit" class="btn-donate-submit">
                <i class="fas fa-shield-halved"></i> Donate Securely
                <i class="fas fa-arrow-right"></i>
              </button>
            </div>

          </div><!-- end form-grid -->
        </form>
      </div><!-- end donate-right -->

    </div><!-- end donate-grid -->
  </div>
</div>

<?php include 'includes/footer.php'; ?>
<script>
(function(){
  var prefillAmt = <?= $prefill_amount > 0 ? $prefill_amount : 0 ?>;

  /* ── Quick-pick buttons on donate page ── */
  document.querySelectorAll('.amount-pick:not(.sidebar-pick)').forEach(function(btn){
    btn.addEventListener('click', function(){
      document.getElementById('donateAmount').value = this.getAttribute('data-amount');
      document.querySelectorAll('.amount-pick:not(.sidebar-pick)').forEach(function(b){ b.classList.remove('active'); });
      this.classList.add('active');
    });
    /* Highlight matching button if amount was pre-filled */
    if(prefillAmt && parseInt(btn.getAttribute('data-amount')) === prefillAmt){
      btn.classList.add('active');
    }
  });
})();
</script>
