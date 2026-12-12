<?php
$base = '../../';
require $base.'includes/auth.php';
require $base.'koneksi.php';

// Hapus Supplier
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM supplier WHERE id_supplier=$id");
    header('Location: index.php?ok=hapus'); exit;
}

// Pencarian & pagination
$search = trim($_GET['q'] ?? '');
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 8;
$offset = ($page - 1) * $limit;
$where  = $search ? "WHERE nama_supplier LIKE '%".($conn->real_escape_string($search))."%' OR kontak LIKE '%".($conn->real_escape_string($search))."%'" : '';

$total  = $conn->query("SELECT COUNT(*) AS n FROM supplier $where")->fetch_assoc()['n'];
$pages  = ceil($total / $limit);
// PERBAIKAN: Memastikan query mengambil kolom yang ada (tanpa kolom jenis jika sebelumnya ada secara spesifik)
$data   = $conn->query("SELECT * FROM supplier $where ORDER BY id_supplier DESC LIMIT $limit OFFSET $offset");

include $base.'includes/header.php';
?>

<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:6px;">
  <div>
    <div class="page-title">Data Supplier</div>
    <div class="page-subtitle">Kelola daftar supplier atau pemasok barang gudang.</div>
  </div>
  <a href="tambah.php" class="btn-hijau"><i class="bi bi-plus-lg"></i> Tambah Supplier</a>
</div>

<?php if(isset($_GET['ok'])): ?>
<div class="alert-ok"><i class="bi bi-check-circle"></i>
  <?=match($_GET['ok']){'hapus'=>'Data supplier berhasil dihapus.','tambah'=>'Data supplier berhasil ditambahkan.','edit'=>'Data supplier berhasil diperbarui.', default=>'Berhasil.'}?>
</div>
<?php endif; ?>

<div class="card-table">
  <div class="card-header-custom">
    <h6>Daftar Supplier</h6>
    <form method="GET" style="display:flex;gap:8px;align-items:center;">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" name="q" value="<?=htmlspecialchars($search)?>" placeholder="Cari nama atau kontak...">
      </div>
      <button type="submit" class="btn-hijau" style="padding:8px 14px;">Cari</button>
    </form>
  </div>
  <table>
    <thead><tr>
      <th>Nama Supplier</th><th>Kontak / No. Telp</th><th>Alamat</th><th>Aksi</th>
    </tr></thead>
    <tbody>
    <?php while($r = $data->fetch_assoc()): ?>
    <tr>
      <td style="font-weight:500"><?=htmlspecialchars($r['nama_supplier'])?></td>
      <td><?=htmlspecialchars($r['kontak'])?></td>
      <td><?=htmlspecialchars($r['alamat'])?></td>
      <td>
        <a href="edit.php?id=<?=$r['id_supplier']?>" class="btn-edit"><i class="bi bi-pencil"></i></a>
        <a href="index.php?hapus=<?=$r['id_supplier']?>" class="btn-hapus" onclick="return confirm('Hapus supplier ini?')"><i class="bi bi-trash"></i></a>
      </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  <div style="padding:12px 20px;display:flex;align-items:center;justify-content:space-between;">
    <div style="font-size:12px;color:var(--abu)">Menampilkan <?=min($offset+1,$total)?>-<?=min($offset+$limit,$total)?> dari <?=$total?> supplier</div>
    <div style="display:flex;gap:4px;">
      <?php for($i=1;$i<=$pages;$i++): ?>
      <a href="?page=<?=$i?>&q=<?=urlencode($search)?>" style="padding:5px 10px;border-radius:6px;font-size:13px;text-decoration:none;border:1px solid var(--border);<?=$i==$page?'background:var(--hijau-tua);color:white;border-color:var(--hijau-tua);':'color:#374151;'?>"><?=$i?></a>
      <?php endfor; ?>
    </div>
  </div>
</div>

<?php include $base.'includes/footer.php'; ?>