<?php
$base = '../../';
require $base.'includes/auth.php';
require $base.'koneksi.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama_supplier']);
    $kontak = trim($_POST['kontak']);
    $alamat = trim($_POST['alamat']);
    
    // KITA AKALI DI SINI: Isi kolom jenis otomatis di PHP biar database tidak eror
    $jenis  = 'Utama'; 

    if ($nama && $kontak && $alamat) {
        // Kolom jenis tetap dimasukkan ke INSERT agar database menerima datanya
        $stmt = $conn->prepare("INSERT INTO supplier(nama_supplier, kontak, alamat, jenis) VALUES(?,?,?,?)");
        $stmt->bind_param("ssss", $nama, $kontak, $alamat, $jenis);
        if ($stmt->execute()) { header('Location: index.php?ok=tambah'); exit; }
        else $error = 'Gagal menyimpan data supplier.';
    } else $error = 'Semua field wajib diisi.';
}
include $base.'includes/header.php';
?>
<div class="page-title">Tambah Supplier</div>
<div class="page-subtitle">Tambahkan data supplier baru ke dalam sistem.</div>
<?php if($error): ?><div class="alert-err"><i class="bi bi-exclamation-circle"></i> <?=htmlspecialchars($error)?></div><?php endif; ?>

<div class="form-card" style="max-width:500px;">
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Nama Supplier</label>
      <input type="text" name="nama_supplier" class="form-control" placeholder="cth: PT. Jaya Beras" value="<?=htmlspecialchars($_POST['nama_supplier']??'')?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Kontak / No. Telp</label>
      <input type="text" name="kontak" class="form-control" placeholder="cth: 08123456789" value="<?=htmlspecialchars($_POST['kontak']??'')?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap supplier..." required><?=htmlspecialchars($_POST['alamat']??'') ?></textarea>
    </div>
    <div style="display:flex;gap:10px;margin-top:8px;">
      <button type="submit" class="btn-hijau"><i class="bi bi-check-lg"></i> Simpan</button>
      <a href="index.php" style="padding:8px 16px;border:1px solid var(--border);border-radius:8px;font-size:13px;text-decoration:none;color:#374151;">Batal</a>
    </div>
  </form>
</div>
<?php include $base.'includes/footer.php'; ?>