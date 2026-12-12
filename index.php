<?php
session_start();
if (isset($_SESSION['id_petugas'])) {
    header('Location: dashboard.php'); exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'koneksi.php';
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $stmt = $conn->prepare("SELECT * FROM petugas WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    if ($user && $password === $user['password']) {
        $_SESSION['id_petugas']  = $user['id_petugas'];
        $_SESSION['nama']        = $user['nama_lengkap'];
        $_SESSION['username']    = $user['username'];
        $_SESSION['role']        = $user['role'];
        header('Location: dashboard.php'); exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Gudang Beras</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Segoe UI',sans-serif;min-height:100vh;display:flex;}
.login-left{
  width:50%;background:#1a4731;color:white;
  display:flex;flex-direction:column;justify-content:space-between;padding:32px;
  position:relative;overflow:hidden;
}
.login-left .brand{display:flex;align-items:center;gap:10px;}
.brand-icon{width:40px;height:40px;background:rgba(255,255,255,0.15);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;}
.brand-name{font-size:16px;font-weight:600;}
.brand-sub{font-size:12px;opacity:0.7;}
.grain-pattern{position:absolute;top:80px;right:40px;opacity:0.15;font-size:24px;line-height:1.8;letter-spacing:8px;}
.login-left .tagline{font-size:28px;font-weight:700;line-height:1.3;margin-bottom:12px;}
.login-left .tagline-sub{font-size:13px;opacity:0.8;}
.login-left .copy{font-size:11px;opacity:0.5;}
.login-right{width:50%;background:white;display:flex;align-items:center;justify-content:center;padding:48px;}
.login-box{width:100%;max-width:380px;}
.login-box h4{font-size:22px;font-weight:700;color:#1f2937;margin-bottom:6px;}
.login-box p{font-size:13px;color:#6b7280;margin-bottom:28px;}
.form-label{font-size:13px;font-weight:500;color:#374151;margin-bottom:6px;display:block;}
.input-wrap{position:relative;margin-bottom:16px;}
.input-wrap i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9ca3af;font-size:14px;}
.input-wrap input{width:100%;padding:10px 12px 10px 36px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;outline:none;}
.input-wrap input:focus{border-color:#2d6a4f;box-shadow:0 0 0 3px rgba(45,106,79,0.1);}
.btn-login{width:100%;background:#1a4731;color:white;border:none;border-radius:8px;padding:11px;font-size:14px;font-weight:500;cursor:pointer;margin-top:8px;}
.btn-login:hover{background:#2d6a4f;}
.error-box{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:16px;}
.footer-note{font-size:12px;color:#9ca3af;text-align:center;margin-top:20px;}
</style>
</head>
<body>
<div class="login-left">
  <div class="brand">
    <div class="brand-icon">🌾</div>
    <div>
      <div class="brand-name">Gudang Beras</div>
      <div class="brand-sub">Sistem Inventori</div>
    </div>
  </div>
  <div class="grain-pattern">
    🌾🌾🌾🌾🌾<br>🌾🌾🌾🌾🌾<br>🌾🌾🌾🌾🌾<br>
    🌾🌾🌾🌾🌾<br>🌾🌾🌾🌾🌾<br>🌾🌾🌾🌾🌾<br>🌾🌾🌾🌾🌾
  </div>
  <div>
    <div class="tagline">Kelola stok beras Anda dengan mudah &amp; profesional.</div>
    <div class="tagline-sub">Pantau barang masuk, keluar, dan laporan stok dalam satu sistem terpadu.</div>
  </div>
  <div class="copy">© 2026 Sistem Gudang Beras</div>
</div>
<div class="login-right">
  <div class="login-box">
    <h4>Selamat datang kembali</h4>
    <p>Masuk dengan akun petugas Anda untuk melanjutkan.</p>
    <?php if ($error): ?>
    <div class="error-box"><i class="bi bi-exclamation-circle"></i> <?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <form method="POST">
      <label class="form-label">Username</label>
      <div class="input-wrap">
        <i class="bi bi-person"></i>
        <input type="text" name="username" placeholder="Masukkan username" value="<?=htmlspecialchars($_POST['username']??'')?>" required>
      </div>
      <label class="form-label">Password</label>
      <div class="input-wrap">
        <i class="bi bi-lock"></i>
        <input type="password" name="password" placeholder="Masukkan password" required>
      </div>
      <button type="submit" class="btn-login">Masuk ke Dashboard</button>
    </form>
    <div class="footer-note">Hanya petugas terdaftar yang dapat mengakses sistem ini.</div>
  </div>
</div>
</body>
</html>
