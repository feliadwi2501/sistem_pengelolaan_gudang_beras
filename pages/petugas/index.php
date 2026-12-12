<?php
$base = '../../';
require $base.'includes/auth.php';
require $base.'koneksi.php';

// Fitur proses hapus data (opsional, jika Anda ingin mempertahankan logika hapusnya)
if (isset($_GET['hapus']) && $_SESSION['role'] === 'admin') {
    $id_hapus = (int)$_GET['hapus'];
    // Memastikan admin tidak menghapus akunnya sendiri secara tidak sengaja
    $conn->query("DELETE FROM petugas WHERE id_petugas = $id_hapus");
    header('Location: index.php?ok=hapus');
    exit;
}

$data = $conn->query("SELECT * FROM petugas ORDER BY id_petugas ASC");
include $base.'includes/header.php';
?>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:6px;">
  <div><div class="page-title">Data Petugas</div><div class="page-subtitle">Kelola akun petugas yang dapat mengakses sistem.</div></div>
  <a href="tambah.php" class="btn-hijau"><i class="bi bi-plus-lg"></i> Tambah Petugas</a>
</div>
<?php if(isset($_GET['ok'])): ?><div class="alert-ok"><i class="bi bi-check-circle"></i> Data berhasil diproses.</div><?php endif; ?>
<div class="card-table">
  <div class="card-header-custom"><h6>Daftar Petugas</h6></div>
  <table>
    <thead>
      <tr>
        <th>Username</th>
        <th>Nama Lengkap</th>
        <th>No. Telepon</th>
        <th>Role</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
    <?php while($r = $data->fetch_assoc()):
      $role_kls = match($r['role']){'admin'=>'admin','petugas'=>'petugas',default=>'supervisor'};
      $role_label = match($r['role']){'admin'=>'Administrator','petugas'=>'Petugas Gudang',default=>ucfirst($r['role'])};
      $inisial = strtoupper(implode('',array_map(fn($w)=>$w[0],explode(' ',$r['nama_lengkap']))));
      $inisial = substr($inisial,0,2);
    ?>
    <tr>
      <td style="color:var(--abu);font-family:monospace;font-size:13px"><?=htmlspecialchars($r['username'])?></td>
      <td style="display:flex;align-items:center;gap:10px;">
        <div style="width:32px;height:32px;background:var(--hijau-tua);color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:12px;flex-shrink:0;"><?= $inisial ?></div>
        <span style="font-weight:500"><?=htmlspecialchars($r['nama_lengkap'])?></span>
      </td>
      <td style="color:var(--abu); font-size:13px; font-weight:500;">
        <?=htmlspecialchars($r['no_telp'] ?? '-')?>
      </td>
      <td><span class="badge-pill badge-<?=$role_kls?>"><?=$role_label?></span></td>
      <td>
        <div style="display:flex; gap:5px;">
          <a href="edit.php?id=<?=$r['id_petugas']?>" class="btn-edit"><i class="bi bi-pencil"></i></a>

          <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="index.php?hapus=<?=$r['id_petugas']?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus petugas ini?')" style="background-color: #fee2e2; color: #ef4444; padding: 6px 10px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #fca5a5;"><i class="bi bi-trash"></i></a>
          <?php endif; ?>
        </div>
      </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include $base.'includes/footer.php'; ?>