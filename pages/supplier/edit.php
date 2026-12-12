<?php
$base = '../../';
require $base.'includes/auth.php';
require $base.'koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$row = $conn->query("SELECT * FROM supplier WHERE id_supplier=$id")->fetch_assoc();
if (!$row) { header('Location: index.php'); exit; }
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama_supplier']);
    $kontak = trim($_POST['kontak']);
    $alamat = trim($_POST['alamat']);

    // PERBAIKAN: Menghapus jenis dari perintah UPDATE
    $stmt = $conn->prepare("UPDATE supplier SET nama_supplier=?, kontak=?, alamat=? WHERE id_supplier=?");
    $stmt->bind_param("sssi", $nama, $kontak, $alamat, $id);
    if ($stmt->execute()) { header('Location: index.php?ok=edit'); exit; }
    else $error = 'Gagal memperbarui data.';
}
include $base.'includes/header.php';
?>
<div class="page-title">Edit Supplier</div>
<div class="page-subtitle">Perbarui informasi data supplier yang sudah ada.</div>
<?php if($error): ?><div class="alert-err"><?=htmlspecialchars($error)?></div><?php endif; ?>

<div class="form-card" style="max-width:500px;">
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Nama Supplier</label>
      <input type="text" name="nama_supplier" class="form-control" value="<?=htmlspecialchars($row['nama_supplier'])?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Kontak / No. Telp</label>
      <input type="text" name="kontak" class="form-control" value="<?=htmlspecialchars($row['kontak'])?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <textarea name="alamat" class="form-control" rows="3" required><?=htmlspecialchars($row['alamat'])?></textarea>
    </div>
    <div style="display:flex;gap:10px;margin-top:8px;">
      <button type="submit" class="btn-hijau"><i class="bi bi-check-lg"></i> Perbarui</button>
      <a href="index.php" style="padding:8px 16px;border:1px solid var(--border);border-radius:8px;font-size:13px;text-decoration:none;color:#374151;">Batal</a>
    </div>
  </form>
</div>
<?php include $base.'includes/footer.php'; ?>