<?php
$base = '';
require 'includes/auth.php';
require 'koneksi.php';

// Query statistik
$total_barang   = $conn->query("SELECT COUNT(*) AS n FROM barang")->fetch_assoc()['n'];
$total_supplier = $conn->query("SELECT COUNT(*) AS n FROM supplier")->fetch_assoc()['n'];
$total_petugas  = $conn->query("SELECT COUNT(*) AS n FROM petugas")->fetch_assoc()['n'];
$total_masuk    = $conn->query("SELECT COALESCE(SUM(jumlah),0) AS n FROM transaksi_masuk")->fetch_assoc()['n'];
$total_keluar   = $conn->query("SELECT COALESCE(SUM(jumlah),0) AS n FROM transaksi_keluar")->fetch_assoc()['n'];
$total_stok     = $conn->query("SELECT COALESCE(SUM(stok),0) AS n FROM barang")->fetch_assoc()['n'];

// Stok rendah (stok < 30) - PERBAIKAN: Menghapus kolom satuan dari SELECT
$stok_rendah = $conn->query("SELECT nama_barang, stok FROM barang WHERE stok < 30 ORDER BY stok ASC LIMIT 8");

// Aktivitas terbaru (gabungan masuk & keluar) - PERBAIKAN: Menghapus kolom b.satuan dari kedua SELECT
$aktivitas = $conn->query("
    (SELECT 'masuk' AS tipe, b.nama_barang, p.nama_lengkap AS petugas, tm.jumlah, tm.tanggal
     FROM transaksi_masuk tm
     JOIN barang b ON tm.id_barang = b.id_barang
     JOIN petugas p ON tm.id_petugas = p.id_petugas
     ORDER BY tm.id_transaksi DESC LIMIT 5)
    UNION ALL
    (SELECT 'keluar' AS tipe, b.nama_barang, p.nama_lengkap AS petugas, tk.jumlah, tk.tanggal
     FROM transaksi_keluar tk
     JOIN barang b ON tk.id_barang = b.id_barang
     JOIN petugas p ON tk.id_petugas = p.id_petugas
     ORDER BY tk.id_transaksi DESC LIMIT 5)
    ORDER BY tanggal DESC LIMIT 6
");

include 'includes/header.php';
?>

<div class="page-title">Dashboard</div>
<div class="page-subtitle">Selamat datang kembali. Ini ringkasan gudang Anda hari ini.</div>

<div class="row g-3 mb-4">
  <div class="col"><div class="stat-card">
    <div class="stat-icon" style="background:#e8f5e9;color:#1a4731;"><i class="bi bi-box-seam"></i></div>
    <div class="stat-label">Total Barang</div>
    <div class="stat-value"><?=$total_barang?></div>
    <div class="stat-change">Jenis barang terdaftar</div>
  </div></div>
  <div class="col"><div class="stat-card">
    <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="bi bi-truck"></i></div>
    <div class="stat-label">Total Supplier</div>
    <div class="stat-value"><?=$total_supplier?></div>
    <div class="stat-change">Supplier aktif</div>
  </div></div>
  <div class="col"><div class="stat-card">
    <div class="stat-icon" style="background:#f3e8ff;color:#6b21a8;"><i class="bi bi-people"></i></div>
    <div class="stat-label">Total Petugas</div>
    <div class="stat-value"><?=$total_petugas?></div>
    <div class="stat-change">Aktif semua</div>
  </div></div>
  <div class="col"><div class="stat-card">
    <div class="stat-icon" style="background:#d1fae5;color:#065f46;"><i class="bi bi-download"></i></div>
    <div class="stat-label">Barang Masuk</div>
    <div class="stat-value"><?=number_format($total_masuk)?> kg</div>
    <div class="stat-change">Total semua transaksi</div>
  </div></div>
  <div class="col"><div class="stat-card">
    <div class="stat-icon" style="background:#fef3c7;color:#92400e;"><i class="bi bi-upload"></i></div>
    <div class="stat-label">Barang Keluar</div>
    <div class="stat-value"><?=number_format($total_keluar)?> kg</div>
    <div class="stat-change">Total semua transaksi</div>
  </div></div>
  <div class="col"><div class="stat-card">
    <div class="stat-icon" style="background:#f0fdf4;color:#15803d;"><i class="bi bi-archive"></i></div>
    <div class="stat-label">Total Stok</div>
    <div class="stat-value"><?=number_format($total_stok)?> kg</div>
    <div class="stat-change">Stok keseluruhan</div>
  </div></div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card-table">
      <div class="card-header-custom">
        <h6>⚠️ Ringkasan Stok Barang</h6>
        <a href="pages/barang/index.php" style="font-size:12px;color:#2d6a4f;text-decoration:none;">Lihat semua →</a>
      </div>
      <table>
        <thead><tr>
          <th>Nama Barang</th><th colspan="2">Stok (KG)</th><th>Status</th><th>Indikator</th>
        </tr></thead>
        <tbody>
        <?php while($r = $stok_rendah->fetch_assoc()):
          $pct = min(100, ($r['stok']/50)*100);
          $kls = $r['stok']<10 ? 'stok-habis' : 'stok-rendah';
          $status = $r['stok']<10 ? 'Hampir Habis' : 'Rendah';
          $bar = $r['stok']<10 ? '#dc2626' : '#d97706';
        ?>
        <tr>
          <td><?=htmlspecialchars($r['nama_barang'])?></td>
          <td class="<?=$kls?>" colspan="2"><?=$r['stok']?> kg</td>
          <td><span class="badge-pill" style="background:<?=$r['stok']<10?'#fef2f2':'#fef3c7'?>;color:<?=$r['stok']<10?'#dc2626':'#92400e'?>"><?=$status?></span></td>
          <td><div style="width:100px;height:6px;background:#f3f4f6;border-radius:3px;"><div style="width:<?=$pct?>%;height:6px;background:<?=$bar?>;border-radius:3px;"></div></div></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card-table">
      <div class="card-header-custom">
        <h6>Aktivitas Terbaru</h6>
        <a href="pages/transaksi_masuk/index.php" style="font-size:12px;color:#2d6a4f;text-decoration:none;">Lihat →</a>
      </div>
      <div style="padding:4px 0;">
      <?php while($a = $aktivitas->fetch_assoc()):
        $icon = $a['tipe']==='masuk' ? '⬇️' : '⬆️';
        $warna = $a['tipe']==='masuk' ? '#d1fae5' : '#fef3c7';
      ?>
      <div style="display:flex;align-items:center;gap:12px;padding:12px 20px;border-bottom:1px solid #f3f4f6;">
        <div style="width:32px;height:32px;background:<?=$warna?>;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px;"><?=$icon?></div>
        <div style="flex:1;">
          <div style="font-size:13px;font-weight:500"><?=htmlspecialchars($a['nama_barang'])?></div>
          <div style="font-size:11px;color:var(--abu)"><?=number_format($a['jumlah'])?> kg • oleh <?=htmlspecialchars($a['petugas'])?></div>
        </div>
        <div style="font-size:11px;color:var(--abu)"><?=date('d M',strtotime($a['tanggal']))?></div>
      </div>
      <?php endwhile; ?>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>