<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

if (admin_logged_in()) {
    header('Location: ' . BASE_URL . '/admin/');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Both email and password are required.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = ?');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_role'] = $admin['role'];
            try {
                $pdo->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?')->execute([$admin['id']]);
            } catch(Exception $e) {}
            header('Location: ' . BASE_URL . '/admin/');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
$base = BASE_URL;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login — Esho Desh Gori</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;min-height:100vh;background:#0d1117;display:flex;align-items:center;justify-content:center;padding:24px 16px;overflow:hidden;}
body::before{content:'';position:fixed;top:-200px;left:-200px;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(26,122,74,.18),transparent 70%);pointer-events:none;}
body::after{content:'';position:fixed;bottom:-150px;right:-150px;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(15,84,50,.15),transparent 70%);pointer-events:none;}
.card{background:#161b22;border:1px solid rgba(255,255,255,.08);border-radius:24px;box-shadow:0 24px 80px rgba(0,0,0,.6);width:100%;max-width:420px;overflow:hidden;position:relative;z-index:1;}
.card-top{background:linear-gradient(135deg,#0f5432,#1a7a4a);padding:34px 36px 26px;text-align:center;position:relative;overflow:hidden;}
.card-top::before{content:'';position:absolute;top:-60px;right:-60px;width:180px;height:180px;border-radius:50%;border:1px solid rgba(255,255,255,.08);}
.logo-circle{width:68px;height:68px;border-radius:50%;background:rgba(255,255,255,.12);border:2px solid rgba(255,255,255,.22);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;overflow:hidden;position:relative;z-index:1;}
.logo-circle img{width:100%;height:100%;object-fit:contain;padding:8px;}
.card-top h1{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:#fff;margin-bottom:4px;position:relative;z-index:1;}
.card-top p{font-size:12px;color:rgba(255,255,255,.55);position:relative;z-index:1;}
.badge{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:20px;padding:4px 12px;font-size:10px;font-weight:600;color:rgba(255,255,255,.55);letter-spacing:.8px;text-transform:uppercase;margin-top:11px;position:relative;z-index:1;}
.badge::before{content:'';width:6px;height:6px;border-radius:50%;background:#4ade80;animation:blink 2s infinite;}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}
.card-body{padding:26px 32px 30px;}
.form-label{display:block;font-size:12px;font-weight:600;color:#8b949e;margin-bottom:5px;}
.input-wrap{position:relative;margin-bottom:16px;}
.input-wrap i.icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#484f58;font-size:13px;}
.input-wrap input{width:100%;background:#0d1117;border:1.5px solid rgba(255,255,255,.1);border-radius:11px;color:#e6edf3;font-family:'DM Sans',sans-serif;font-size:14px;padding:12px 14px 12px 38px;outline:none;transition:all .2s;}
.input-wrap input:focus{border-color:#1a7a4a;box-shadow:0 0 0 3px rgba(26,122,74,.2);}
.input-wrap input::placeholder{color:#484f58;}
.pw-toggle{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#484f58;font-size:13px;padding:0;}
.pw-toggle:hover{color:#1a7a4a;}
.btn-login{width:100%;background:linear-gradient(135deg,#0f5432,#1a7a4a);color:#fff;border:none;border-radius:30px;padding:14px;font-family:'DM Sans',sans-serif;font-size:15px;font-weight:700;cursor:pointer;transition:all .22s;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 4px 18px rgba(26,122,74,.35);margin-top:4px;}
.btn-login:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(26,122,74,.45);}
.alert-error{background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.25);border-radius:10px;padding:11px 14px;font-size:13px;color:#fca5a5;margin-bottom:18px;display:flex;align-items:center;gap:8px;}
.hint-box{background:rgba(26,122,74,.08);border:1px solid rgba(26,122,74,.2);border-radius:10px;padding:12px 14px;margin-bottom:18px;font-size:12px;color:#6db890;line-height:1.7;}
.hint-box strong{color:#9fd8b8;}
.footer-links{text-align:center;margin-top:18px;padding-top:16px;border-top:1px solid rgba(255,255,255,.06);display:flex;justify-content:center;gap:20px;flex-wrap:wrap;}
.footer-links a{font-size:12px;color:#8b949e;text-decoration:none;transition:color .2s;}
.footer-links a:hover{color:#1a7a4a;}
.footer-links a.reset-link{color:#f87171;}
.footer-links a.reset-link:hover{color:#ef4444;}
</style>
</head>
<body>
<div class="card">
  <div class="card-top">
    <div class="logo-circle">
      <img src="../assets/images/logo.png" alt="Logo"
           onerror="this.outerHTML='<i class=\'fas fa-shield-halved\' style=\'font-size:26px;color:rgba(255,255,255,.8);\'></i>'">
    </div>
    <h1>Admin Panel</h1>
    <p>Restricted access — Esho Desh Gori</p>
    <div class="badge">Secure Connection</div>
  </div>

  <div class="card-body">

    <?php if ($error): ?>
    <div class="alert-error">
      <i class="fas fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="">
      <label class="form-label">Admin Email</label>
      <div class="input-wrap">
        <i class="fas fa-envelope icon"></i>
        <input type="email" name="email" placeholder="admin@example.com" required autofocus>
      </div>

      <label class="form-label">Password</label>
      <div class="input-wrap">
        <i class="fas fa-lock icon"></i>
        <input type="password" name="password" id="adminPw" placeholder="••••••••" required>
        <button type="button" class="pw-toggle" onclick="togglePw()">
          <i class="fas fa-eye" id="pwIcon"></i>
        </button>
      </div>

      <button type="submit" class="btn-login">
        <i class="fas fa-right-to-bracket"></i> Login to Admin Panel
      </button>
    </form>

    <div class="footer-links">
      <a href="<?= $base ?>/auth/login.php"><i class="fas fa-user"></i> Donor Login</a>
      <a href="<?= $base ?>/"><i class="fas fa-home"></i> Website</a>
      <a href="<?= $base ?>/reset-admin.php" class="reset-link"><i class="fas fa-key"></i> Reset Admin</a>
    </div>

  </div>
</div>
<script>
function togglePw(){
  var inp=document.getElementById('adminPw'),ico=document.getElementById('pwIcon');
  if(inp.type==='password'){inp.type='text';ico.classList.replace('fa-eye','fa-eye-slash');}
  else{inp.type='password';ico.classList.replace('fa-eye-slash','fa-eye');}
}
</script>
</body>
</html>
