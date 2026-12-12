<?php
$base = '../../';
require $base.'includes/auth.php';
require $base.'koneksi.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $nama     = trim($_POST['nama_lengkap']);
    $role     = trim($_POST['role']);
    $no_telp  = trim($_POST['no_telp']); // 1. Menangkap data input nomor telepon

    if ($username && $password && $nama && $role && $no_telp) {
        // 2. Query disesuaikan dengan menambahkan kolom no_telp dan 5 buah placeholder (?)
        $stmt = $conn->prepare("INSERT INTO petugas(username, password, nama_lengkap, role, no_telp) VALUES(?,?,?,?,?)");
        // 3. Ditambahkan satu parameter string "s" menjadi "sssss" untuk no_telp
        $stmt->bind_param("sssss", $username, $password, $nama, $role, $no_telp);
        
        if ($stmt->execute()) { 
            header('Location: index.php?ok=tambah'); 
            exit; 
        } else {
            $error = 'Username sudah digunakan.';
        }
    } else {
        $error = 'Semua field wajib diisi.';
    }
}
include $base.'includes/header.php';
?>
<div class="page-title">Tambah Petugas</div>
<div class="page-subtitle">Tambahkan akun petugas baru ke dalam sistem.</div>

<?php if($error): ?><div class="alert-err"><?=$error?></div><?php endif; ?>

<div class="form-card" style="max-width:500px;">
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" placeholder="cth: budi.s" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Nama Lengkap</label>
      <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama lengkap petugas" required>
    </div>
    
    <div class="mb-3">
      <label class="form-label">No. Telepon</label>
      <input type="text" name="no_telp" class="form-control" placeholder="cth: 08123456789" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Role</label>
      <select name="role" class="form-select" required>
        <option value="">-- Pilih Role --</option>
        <option value="admin">Administrator</option>
        <option value="petugas">Petugas Gudang</option>
      </select>
    </div>
    <div style="display:flex;gap:10px;">
      <button type="submit" class="btn-hijau"><i class="bi bi-check-lg"></i> Simpan</button>
      <a href="index.php" style="padding:8px 16px;border:1px solid var(--border);border-radius:8px;font-size:13px;text-decoration:none;color:#374151;">Batal</a>
    </div>
  </form>
</div>
<?php include $base.'includes/footer.php'; ?>