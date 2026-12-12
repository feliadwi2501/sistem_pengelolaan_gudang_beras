<?php
$base = '../../';
require $base.'includes/auth.php';
require $base.'koneksi.php';

$tab    = $_GET['tab'] ?? 'stok';
$dari   = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

// Query laporan stok - PERBAIKAN: Kolom satuan tidak dipanggil
$laporan_stok = $conn->query("SELECT *, CASE WHEN stok < 10 THEN 'Hampir Habis' WHEN stok < 30 THEN 'Rendah' ELSE 'Cukup' END AS status FROM barang ORDER BY stok ASC");
$total_stok   = $conn->query("SELECT COALESCE(SUM(stok),0) AS n FROM barang")->fetch_assoc()['n'];

// Query laporan masuk - PERBAIKAN: Menghapus b.satuan
$where_m = [];
if ($dari)   $where_m[] = "tm.tanggal >= '$dari'";
if ($sampai) $where_m[] = "tm.tanggal <= '$sampai'";
$wm = $where_m ? 'WHERE '.implode(' AND ',$where_m) : '';
$laporan_masuk = $conn->query("
    SELECT tm.tanggal, b.kode_barang, b.nama_barang, s.nama_supplier, p.nama_lengkap, tm.jumlah, tm.keterangan
    FROM transaksi_masuk tm
    JOIN barang b ON tm.id_barang=b.id_barang
    JOIN supplier s ON tm.id_supplier=s.id_supplier
    JOIN petugas p ON tm.id_petugas=p.id_petugas
    $wm ORDER BY tm.tanggal DESC
");

// Query laporan keluar - PERBAIKAN: Menghapus b.satuan
$where_k = [];
if ($dari)   $where_k[] = "tk.tanggal >= '$dari'";
if ($sampai) $where_k[] = "tk.tanggal <= '$sampai'";
$wk = $where_k ? 'WHERE '.implode(' AND ',$where_k) : '';
$laporan_keluar = $conn->query("
    SELECT tk.tanggal, b.kode_barang, b.nama_barang, p.nama_lengkap, tk.jumlah, tk.tujuan, tk.keterangan
    FROM transaksi_keluar tk
    JOIN barang b ON tk.id_barang=b.id_barang
    JOIN petugas p ON tk.id_petugas=p.id_petugas
    $wk ORDER BY tk.tanggal DESC
");

include $base.'includes/header.php';
?>
<div class="page-title">Laporan</div>
<div class="page-subtitle">Hasilkan dan lihat laporan inventori gudang.</div>

<div style="display:flex;gap:8px;margin-bottom:20px;">
  <?php foreach(['stok'=>'Laporan Stok Barang','masuk'=>'Laporan Barang Masuk','keluar'=>'Laporan Barang Keluar'] as $k=>$l): ?>
  <a href="?tab=<?=$k?>" style="padding:10px 18px;border-radius:10px;font-size:13px;text-decoration:none;border:1px solid var(--border);display:flex;align-items:center;gap:8px;<?=$tab===$k?'background:var(--hijau-muda);border-color:var(--hijau-medium);font-weight:600;color:var(--hijau-tua);':'background:white;color:#374151;'?>">
    <i class="bi bi-<?=$k==='stok'?'archive':($k==='masuk'?'download':'upload')?>"></i> <?=$l?>
  </a>
  <?php endforeach; ?>
</div>

<?php if($tab !== 'stok'): ?>
<div class="form-card mb-3">
  <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
    <input type="hidden" name="tab" value="<?=$tab?>">
    <div><label class="form-label">Dari Tanggal</label><input type="date" name="dari" class="form-control" value="<?=htmlspecialchars($dari)?>"></div>
    <div><label class="form-label">Sampai Tanggal</label><input type="date" name="sampai" class="form-control" value="<?=htmlspecialchars($sampai)?>"></div>
    <button type="submit" class="btn-hijau"><i class="bi bi-funnel"></i> Tampilkan</button>
    <a href="?tab=<?=$tab?>" style="padding:8px 14px;border:1px solid var(--border);border-radius:8px;font-size:13px;text-decoration:none;color:#374151;">Reset</a>
  </form>
</div>
<?php endif; ?>

<div class="card-table">
  <?php if($tab==='stok'): ?>
  <table>
    <thead><tr><th>Kode</th><th>Nama Barang</th><th>Stok</th><th>Status</th></tr></thead>
    <tbody>
    <?php while($r=$laporan_stok->fetch_assoc()):
      $s_kls = match($r['status']){'Hampir Habis'=>'stok-habis','Rendah'=>'stok-rendah',default=>'stok-cukup'};
      $s_bg  = match($r['status']){'Hampir Habis'=>'#fef2f2;color:#dc2626','Rendah'=>'#fef3c7;color:#92400e',default=>'#f0fdf4;color:#16a34a'};
    ?>
    <tr>
      <td style="font-family:monospace;font-size:12px;color:var(--abu)"><?=htmlspecialchars($r['kode_barang'])?></td>
      <td style="font-weight:500"><?=htmlspecialchars($r['nama_barang'])?></td>
      <td class="<?=$s_kls?>"><?=$r['stok']?> kg</td>
      <td><span class="badge-pill" style="background:<?=$s_bg?>"><?=$r['status']?></span></td>
    </tr>
    <?php endwhile; ?>
    <tr style="background:#f9fafb;font-weight:600">
      <td colspan="2" style="padding:12px 20px;font-size:13px">Total</td>
      <td style="padding:12px 20px;color:var(--hijau-tua);font-size:14px"><?=number_format($total_stok)?> kg</td>
      <td></td>
    </tr>
    </tbody>
  </table>

  <?php elseif($tab==='masuk'): ?>
  <table>
    <thead><tr><th>Tanggal</th><th>Kode</th><th>Nama Barang</th><th>Supplier</th><th>Petugas</th><th>Jumlah</th><th>Keterangan</th></tr></thead>
    <tbody>
    <?php while($r=$laporan_masuk->fetch_assoc()): ?>
    <tr>
      <td style="font-size:12px;color:var(--abu)"><?=date('d M Y',strtotime($r['tanggal']))?></td>
      <td style="font-family:monospace;font-size:12px;color:var(--abu)"><?=htmlspecialchars($r['kode_barang'])?></td>
      <td style="font-weight:500"><?=htmlspecialchars($r['nama_barang'])?></td>
      <td style="font-size:12px"><?=htmlspecialchars($r['nama_supplier'])?></td>
      <td style="font-size:12px"><?=htmlspecialchars($r['nama_lengkap'])?></td>
      <td style="color:#16a34a;font-weight:600">+$<?=number_format($r['jumlah'])?> kg</td>
      <td style="font-size:12px;color:var(--abu)"><?=htmlspecialchars($r['keterangan'])?:'-'?></td>
    </tr>
    <?php endwhile; ?>
    </tbody>
  </table>

  <?php else: ?>
  <table>
    <thead><tr><th>Tanggal</th><th>Kode</th><th>Nama Barang</th><th>Petugas</th><th>Jumlah</th><th>Tujuan</th><th>Keterangan</th></tr></thead>
    <tbody>
    <?php while($r=$laporan_keluar->fetch_assoc()): ?>
    <tr>
      <td style="font-size:12px;color:var(--abu)"><?=date('d M Y',strtotime($r['tanggal']))?></td>
      <td style="font-family:monospace;font-size:12px;color:var(--abu)"><?=htmlspecialchars($r['kode_barang'])?></td>
      <td style="font-weight:500"><?=htmlspecialchars($r['nama_barang'])?></td>
      <td style="font-size:12px"><?=htmlspecialchars($r['nama_lengkap'])?></td>
      <td style="color:#d97706;font-weight:600">-<?=number_format($r['jumlah'])?> kg</td>
      <td style="font-size:12px"><?=htmlspecialchars($r['tujuan'])?></td>
      <td style="font-size:12px;color:var(--abu)"><?=htmlspecialchars($r['keterangan'])?:'-'?></td>
    </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  <?php endif; ?>

  <div style="padding:12px 20px;font-size:11px;color:var(--abu);">
    Laporan dihasilkan pada <?=date('d M Y')?> • Oleh <?=htmlspecialchars($_SESSION['nama'] ?? 'Petugas')?>
  </div>
</div>

<?php include $base.'includes/footer.php'; ?>