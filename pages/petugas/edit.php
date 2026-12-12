<?php
$base = '../../';
require $base.'includes/auth.php';
require $base.'koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$row = $conn->query("SELECT * FROM petugas WHERE id_petugas=$id")->fetch_assoc();
if (!$row) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $nama     = trim($_POST['nama_lengkap']);
    $role     = trim($_POST['role']);
    $no_telp  = trim($_POST['no_telp']); // 1. Menangkap input nomor telepon yang diubah
    
    // 2. Query UPDATE disesuaikan dengan menambahkan kolom no_telp=? dan tipe parameter "sssssi"
    $stmt = $conn->prepare("UPDATE petugas SET username=?, password=?, nama_lengkap=?, role=?, no_telp=? WHERE id_petugas=?");
    $stmt->bind_param("sssssi", $username, $password, $nama, $role, $no_telp, $id);
    
    if ($stmt->execute()) { 
        header('Location: index.php?ok=edit'); 
        exit; 
    }
}
include $base.'includes/header.php';
?>
<div class="page-title">Edit Petugas</div>
<div class="page-subtitle">Perbarui data petugas.</div>

<div class="form-card" style="max-width:500px;">
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" value="<?=htmlspecialchars($row['username'])?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" value="<?=htmlspecialchars($row['password'])?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Nama Lengkap</label>
      <input type="text" name="nama_lengkap" class="form-control" value="<?=htmlspecialchars($row['nama_lengkap'])?>" required>
    </div>
    
    <div class="mb-3">
      <label class="form-label">No. Telepon</label>
      <input type="text" name="no_telp" class="form-control" value="<?=htmlspecialchars($row['no_telp'] ?? '')?>" required>
    </div>
    
    <div class="mb-3">
      <label class="form-label">Role</label>
      <select name="role" class="form-select" required>
        <?php foreach(['admin'=>'Administrator','petugas'=>'Petugas Gudang'] as $v=>$l): ?>
        <option value="<?=$v?>" <?=$row['role']===$v?'selected':''?>><?=$l?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="display:flex;gap:10px;">
      <button type="submit" class="btn-hijau"><i class="bi bi-check-lg"></i> Perbarui</button>
      <a href="index.php" style="padding:8px 16px;border:1px solid var(--border);border-radius:8px;font-size:13px;text-decoration:none;color:#374151;">Batal</a>
    </div>
  </form>
</div>
<?php include $base.'includes/footer.php'; ?>