<?php
$base = '../../';
require $base.'includes/auth.php';
require $base.'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_barang  = (int)$_POST['id_barang'];
    $id_petugas = (int)$_SESSION['id_petugas'];
    $jumlah     = (int)$_POST['jumlah'];
    $tujuan     = trim($_POST['tujuan']);
    $tanggal    = $_POST['tanggal'];
    $ket        = trim($_POST['keterangan']);
    // Cek stok cukup
    $stok_row = $conn->query("SELECT stok FROM barang WHERE id_barang=$id_barang")->fetch_assoc();
    if ($stok_row && $jumlah > 0 && $jumlah <= $stok_row['stok'] && $tujuan && $tanggal) {
        $stmt = $conn->prepare("INSERT INTO transaksi_keluar(id_barang,id_petugas,jumlah,tujuan,tanggal,keterangan) VALUES(?,?,?,?,?,?)");
        $stmt->bind_param("iiisss", $id_barang, $id_petugas, $jumlah, $tujuan, $tanggal, $ket);
        $stmt->execute();
        // UPDATE stok berkurang
        $conn->query("UPDATE barang SET stok = stok - $jumlah WHERE id_barang = $id_barang");
        header('Location: index.php?ok=1'); exit;
    } else {
        $error = 'Stok tidak mencukupi atau data tidak valid.';
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $r = $conn->query("SELECT id_barang, jumlah FROM transaksi_keluar WHERE id_transaksi=$id")->fetch_assoc();
    if ($r) {
        $conn->query("DELETE FROM transaksi_keluar WHERE id_transaksi=$id");
        // Kembalikan stok (retur)
        $conn->query("UPDATE barang SET stok = stok + {$r['jumlah']} WHERE id_barang = {$r['id_barang']}");
    }
    header('Location: index.php?ok=hapus'); exit;
}

// PERBAIKAN: Kolom 'satuan' dihapus dari SELECT Query barang & riwayat
$barang  = $conn->query("SELECT id_barang, nama_barang, stok FROM barang WHERE stok > 0 ORDER BY nama_barang");
$riwayat = $conn->query("
    SELECT tk.*, b.nama_barang, p.nama_lengkap
    FROM transaksi_keluar tk
    JOIN barang b  ON tk.id_barang  = b.id_barang
    JOIN petugas p ON tk.id_petugas = p.id_petugas
    ORDER BY tk.id_transaksi DESC LIMIT 20
");

include $base.'includes/header.php';
?>
<div class="page-title">Transaksi Barang Keluar</div>
<div class="page-subtitle">Catat barang yang dikeluarkan dari gudang.</div>

<?php if(isset($_GET['ok'])): ?><div class="alert-ok"><i class="bi bi-check-circle"></i> <?=$_GET['ok']==='hapus'?'Transaksi dihapus dan stok dikembalikan.':'Transaksi berhasil disimpan dan stok berkurang.'?></div><?php endif; ?>
<?php if(isset($error)): ?><div class="alert-err"><i class="bi bi-exclamation-circle"></i> <?=$error?></div><?php endif; ?>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="form-card">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
        <div style="width:36px;height:36px;background:#fef3c7;border-radius:10px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-upload" style="color:#92400e"></i></div>
        <strong>Form Barang Keluar</strong>
      </div>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Pilih Barang</label>
          <select name="id_barang" class="form-select" required>
            <option value="">-- Pilih Barang --</option>
            <?php while($b = $barang->fetch_assoc()): ?>
            <option value="<?=$b['id_barang']?>"><?=htmlspecialchars($b['nama_barang'])?> (Stok: <?=$b['stok']?> kg)</option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="row g-2 mb-3">
          <div class="col">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" min="1" placeholder="0" required>
          </div>
          <div class="col">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?=date('Y-m-d')?>" required>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Tujuan</label>
          <input type="text" name="tujuan" class="form-control" placeholder="Toko / pelanggan tujuan" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Keterangan</label>
          <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan tambahan..."></textarea>
        </div>
        <button type="submit" class="btn-hijau w-100"><i class="bi bi-save"></i> Simpan Transaksi</button>
      </form>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card-table">
      <div class="card-header-custom">
        <h6>Riwayat Barang Keluar</h6>
        <span style="font-size:12px;color:var(--abu)">Daftar transaksi barang keluar terbaru</span>
      </div>
      <table>
        <thead><tr><th>Barang</th><th>Petugas</th><th>Jumlah</th><th>Tujuan</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php while($r = $riwayat->fetch_assoc()): ?>
        <tr>
          <td style="font-weight:500"><?=htmlspecialchars($r['nama_barang'])?></td>
          <td style="font-size:12px"><?=htmlspecialchars($r['nama_lengkap'])?></td>
          <td style="color:#d97706;font-weight:600">-<?=number_format($r['jumlah'])?> kg</td>
          <td style="font-size:12px;color:var(--abu)"><?=htmlspecialchars($r['tujuan'])?></td>
          <td style="font-size:12px;color:var(--abu)"><?=date('d M Y',strtotime($r['tanggal']))?></td>
          <td><a href="?hapus=<?=$r['id_transaksi']?>" class="btn-hapus" onclick="return confirm('Hapus transaksi ini? Stok akan dikembalikan (retur).')"><i class="bi bi-trash"></i></a></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include $base.'includes/footer.php'; ?>