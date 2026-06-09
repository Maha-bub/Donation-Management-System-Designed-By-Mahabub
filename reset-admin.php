<?php
require_once 'includes/db.php';
$name='Mahabubul Alam';$email='mdmahabubulalam0511@gmail.com';
$password='Admin@1234';$role='super_admin';
$hash=password_hash($password,PASSWORD_BCRYPT);
try{
  $pdo->prepare("DELETE FROM admins WHERE email=?")->execute([$email]);
  $pdo->prepare("INSERT INTO admins (name,email,password,role) VALUES (?,?,?,?)")->execute([$name,$email,$hash,$role]);
  echo "<div style='font-family:sans-serif;max-width:480px;margin:40px auto;padding:24px;border:2px solid #1a7a4a;border-radius:12px;'>";
  echo "<h2 style='color:#1a7a4a;'>✅ Admin Reset Successful!</h2><br>";
  echo "<b>Email:</b> $email<br><b>Password:</b> $password<br><br>";
  echo "<a href='auth/admin-login.php' style='background:#1a7a4a;color:#fff;padding:10px 22px;border-radius:8px;text-decoration:none;display:inline-block;'>→ Go to Admin Login</a><br><br>";
  echo "<span style='color:#e53e3e;font-size:13px;'>⚠️ Delete this file immediately after logging in!</span></div>";
}catch(Exception $e){
  echo "<pre style='color:red;padding:20px;'>Error: ".$e->getMessage()."</pre>";
}
