<?php
$base = '../../';
require $base.'includes/auth.php';
require $base.'koneksi.php';

// Fitur Hapus Barang
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM barang WHERE id_barang=$id");
    header('Location: index.php?ok=hapus'); exit;
}

// Pencarian & pagination
$search = trim($_GET['q'] ?? '');
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 8;
$offset = ($page - 1) * $limit;
$where  = $search ? "WHERE nama_barang LIKE '%".($conn->real_escape_string($search))."%' OR kode_barang LIKE '%".($conn->real_escape_string($search))."%'" : '';

$total  = $conn->query("SELECT COUNT(*) AS n FROM barang $where")->fetch_assoc()['n'];
$pages  = ceil($total / $limit);

// Menggunakan SELECT * karena kolom aslimu memang 'stok'
$data   = $conn->query("SELECT * FROM barang $where ORDER BY id_barang DESC LIMIT $limit OFFSET $offset");

include $base.'includes/header.php';
?>

<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:6px;">
  <div>
    <div class="page-title">Data Barang</div>
    <div class="page-subtitle">Kelola seluruh barang yang tersimpan di gudang.</div>
  </div>
  <a href="tambah.php" class="btn-hijau"><i class="bi bi-plus-lg"></i> Tambah Barang</a>
</div>

<?php if(($_GET['ok']??'') === 'tambah'): ?>
  <div class="alert-ok"><i class="bi bi-check-circle"></i> Barang berhasil ditambahkan!</div>
<?php endif; ?>
<?php if(($_GET['ok']??'') === 'edit'): ?>
  <div class="alert-ok"><i class="bi bi-check-circle"></i> Perubahan data barang berhasil disimpan.</div>
<?php endif; ?>
<?php if(($_GET['ok']??'') === 'hapus'): ?>
  <div class="alert-ok"><i class="bi bi-check-circle"></i> Barang berhasil dihapus dari sistem.</div>
<?php endif; ?>

<div class="card" style="margin-top:14px;">
  <div style="padding:14px 20px;border-bottom:1px solid #edf2f7;display:flex;align-items:center;justify-content:space-between;gap:15px;flex-wrap:wrap;">
    <form method="GET" style="display:flex;gap:6px;max-width:300px;flex:1;">
      <input type="text" name="q" class="form-control" placeholder="Cari kode atau nama..." value="<?=htmlspecialchars($search)?>" style="height:34px;">
      <button type="submit" class="btn-abu" style="height:34px;padding:0 12px;"><i class="bi bi-search"></i></button>
    </form>
  </div>

  <table class="table">
    <thead>
      <tr>
        <th>Kode</th>
        <th>Nama Barang</th>
        <th>Sisa Stok</th>
        <th style="width:90px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
    <?php if($total == 0): ?>
      <tr><td colspan="4" style="text-align:center;color:var(--abu);padding:30px 0;">Tidak ada data barang.</td></tr>
    <?php endif; ?>
    
    <?php while($r = $data->fetch_assoc()):
      // Dikembalikan ke 'stok' sesuai database aslimu
      $stok_kls = $r['stok'] < 10 ? 'stok-habis' : ($r['stok'] < 30 ? 'stok-rendah' : 'stok-cukup');
    ?>
    <tr>
      <td><span style="font-family:monospace;font-size:12px;color:#6b7280"><?=htmlspecialchars($r['kode_barang'])?></span></td>
      <td style="font-weight:500"><?=htmlspecialchars($r['nama_barang'])?></td>
      <td class="<?=$stok_kls?>" style="font-weight:bold;"><?=htmlentities($r['stok']) . ' ' . htmlspecialchars($r['satuan'] ?? 'kg')?></td>
      <td>
        <a href="edit.php?id=<?=$r['id_barang']?>" class="btn-edit"><i class="bi bi-pencil"></i></a>
        <a href="index.php?hapus=<?=$r['id_barang']?>" class="btn-hapus" onclick="return confirm('Hapus barang ini?')"><i class="bi bi-trash"></i></a>
      </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  
  <div style="padding:12px 20px;display:flex;align-items:center;justify-content:space-between;">
    <div style="font-size:12px;color:var(--abu)">Menampilkan <?=min($offset+1,$total)?>-<?=min($offset+$limit,$total)?> dari <?=$total?> barang</div>
    <div style="display:flex;gap:4px;">
      <?php if($page > 1): ?><a href="index.php?q=<?=urlencode($search)?>&page=<?=$page-1?>" class="btn-page"><i class="bi bi-chevron-left"></i></a><?php endif; ?>
      <?php if($page < $pages): ?><a href="index.php?q=<?=urlencode($search)?>&page=<?=$page+1?>" class="btn-page"><i class="bi bi-chevron-right"></i></a><?php endif; ?>
    </div>
  </div>
</div>

<?php include $base.'includes/footer.php'; ?>