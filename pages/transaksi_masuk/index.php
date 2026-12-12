<?php
$base = '../../';
require $base.'includes/auth.php';
require $base.'koneksi.php';

// Proses simpan transaksi masuk
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_barang   = (int)$_POST['id_barang'];
    $id_supplier = (int)$_POST['id_supplier'];
    $id_petugas  = (int)$_SESSION['id_petugas'];
    $jumlah      = (int)$_POST['jumlah'];
    $tanggal     = $_POST['tanggal'];
    $ket         = trim($_POST['keterangan']);

    if ($id_barang && $id_supplier && $jumlah > 0 && $tanggal) {
        // INSERT transaksi
        $stmt = $conn->prepare("INSERT INTO transaksi_masuk(id_barang,id_supplier,id_petugas,jumlah,tanggal,keterangan) VALUES(?,?,?,?,?,?)");
        $stmt->bind_param("iiiiss", $id_barang, $id_supplier, $id_petugas, $jumlah, $tanggal, $ket);
        $stmt->execute();
        // UPDATE stok barang (stok bertambah)
        $conn->query("UPDATE barang SET stok = stok + $jumlah WHERE id_barang = $id_barang");
        header('Location: index.php?ok=1'); exit;
    }
}

// Hapus transaksi masuk (retur)
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    // Ambil jumlah dan id_barang sebelum hapus
    $r = $conn->query("SELECT id_barang, jumlah FROM transaksi_masuk WHERE id_transaksi=$id")->fetch_assoc();
    if ($r) {
        $conn->query("DELETE FROM transaksi_masuk WHERE id_transaksi=$id");
        // Kembalikan stok
        $conn->query("UPDATE barang SET stok = stok - {$r['jumlah']} WHERE id_barang = {$r['id_barang']}");
    }
    header('Location: index.php?ok=hapus'); exit;
}

// PERBAIKAN: Kolom 'satuan' dihapus dari Query karena tidak ada di database
$barang   = $conn->query("SELECT id_barang, nama_barang FROM barang ORDER BY nama_barang");
$supplier = $conn->query("SELECT id_supplier, nama_supplier FROM supplier ORDER BY nama_supplier");
$riwayat  = $conn->query("
    SELECT tm.*, b.nama_barang, s.nama_supplier, p.nama_lengkap
    FROM transaksi_masuk tm
    JOIN barang b   ON tm.id_barang   = b.id_barang
    JOIN supplier s ON tm.id_supplier = s.id_supplier
    JOIN petugas p  ON tm.id_petugas  = p.id_petugas
    ORDER BY tm.id_transaksi DESC LIMIT 20
");

include $base.'includes/header.php';
?>
<div class="page-title">Transaksi Barang Masuk</div>
<div class="page-subtitle">Catat barang yang masuk ke gudang dari supplier.</div>

<?php if(isset($_GET['ok'])): ?><div class="alert-ok"><i class="bi bi-check-circle"></i> <?=$_GET['ok']==='hapus'?'Transaksi dihapus dan stok dikembalikan.':'Transaksi berhasil disimpan dan stok bertambah.'?></div><?php endif; ?>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="form-card">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
        <div style="width:36px;height:36px;background:var(--hijau-muda);border-radius:10px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-download" style="color:var(--hijau-tua)"></i></div>
        <strong>Form Barang Masuk</strong>
      </div>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Pilih Barang</label>
          <select name="id_barang" class="form-select" required>
            <option value="">-- Pilih Barang --</option>
            <?php while($b = $barang->fetch_assoc()): ?>
            <option value="<?=$b['id_barang']?>"><?=htmlspecialchars($b['nama_barang'])?> (kg)</option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Pilih Supplier</label>
          <select name="id_supplier" class="form-select" required>
            <option value="">-- Pilih Supplier --</option>
            <?php while($s = $supplier->fetch_assoc()): ?>
            <option value="<?=$s['id_supplier']?>"><?=htmlspecialchars($s['nama_supplier'])?></option>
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
        <h6>Riwayat Barang Masuk</h6>
        <span style="font-size:12px;color:var(--abu)">Daftar transaksi barang masuk terbaru</span>
      </div>
      <table>
        <thead><tr><th>Barang</th><th>Supplier</th><th>Petugas</th><th>Jumlah</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php while($r = $riwayat->fetch_assoc()): ?>
        <tr>
          <td style="font-weight:500"><?=htmlspecialchars($r['nama_barang'])?></td>
          <td style="font-size:12px;color:var(--abu)"><?=htmlspecialchars($r['nama_supplier'])?></td>
          <td style="font-size:12px"><?=htmlspecialchars($r['nama_lengkap'])?></td>
          <td style="color:#16a34a;font-weight:600">+=<?=number_format($r['jumlah'])?> kg</td>
          <td style="font-size:12px;color:var(--abu)"><?=date('d M Y',strtotime($r['tanggal']))?></td>
          <td><a href="?hapus=<?=$r['id_transaksi']?>" class="btn-hapus" onclick="return confirm('Hapus transaksi ini? Stok akan dikurangi kembali.')"><i class="bi bi-trash"></i></a></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include $base.'includes/footer.php'; ?>