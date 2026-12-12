<?php if (!isset($_SESSION)) session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gudang Beras - Sistem Inventori</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root { --hijau-tua:#1a4731; --hijau-medium:#2d6a4f; --hijau-muda:#e8f5e9; --krem:#f5f5f0; --abu:#6b7280; --border:#e5e7eb; }
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Segoe UI',sans-serif;background:var(--krem);display:flex;min-height:100vh;}
.sidebar{width:200px;background:var(--hijau-tua);color:white;display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:100;}
.sidebar-brand{padding:20px 16px;border-bottom:1px solid rgba(255,255,255,0.1);}
.brand-icon{width:36px;height:36px;background:rgba(255,255,255,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;margin-bottom:8px;}
.sidebar-brand h6{font-size:15px;font-weight:600;margin:0;}
.sidebar-brand small{font-size:11px;color:rgba(255,255,255,0.6);}
.menu-label{font-size:10px;font-weight:600;color:rgba(255,255,255,0.4);padding:16px 16px 8px;letter-spacing:1px;}
.sidebar-menu a{display:flex;align-items:center;gap:10px;padding:10px 16px;color:rgba(255,255,255,0.75);text-decoration:none;font-size:13px;transition:all 0.15s;}
.sidebar-menu a:hover,.sidebar-menu a.active{background:rgba(255,255,255,0.12);color:white;}
.sidebar-menu a i{font-size:16px;width:18px;}
.sidebar-footer{padding:16px;border-top:1px solid rgba(255,255,255,0.1);}
.sidebar-footer a{display:flex;align-items:center;gap:8px;color:rgba(255,255,255,0.7);text-decoration:none;font-size:13px;}
.sidebar-footer a:hover{color:white;}
.main-wrapper{margin-left:200px;flex:1;display:flex;flex-direction:column;min-height:100vh;}
.topbar{background:white;border-bottom:1px solid var(--border);padding:0 24px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:99;}
.topbar-search{position:relative;}
.topbar-search input{border:1px solid var(--border);border-radius:8px;padding:8px 14px 8px 36px;font-size:13px;width:280px;background:var(--krem);outline:none;}
.topbar-search i{position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--abu);}
.topbar-right{display:flex;align-items:center;gap:16px;}
.user-avatar{width:34px;height:34px;background:var(--hijau-tua);color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;}
.main-content{padding:28px 24px;flex:1;}
.page-title{font-size:22px;font-weight:700;color:#1f2937;margin-bottom:4px;}
.page-subtitle{font-size:13px;color:var(--abu);margin-bottom:24px;}
.stat-card{background:white;border-radius:12px;padding:20px;border:1px solid var(--border);}
.stat-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;margin-bottom:12px;font-size:18px;}
.stat-value{font-size:26px;font-weight:700;color:#1f2937;}
.stat-label{font-size:12px;color:var(--abu);margin-bottom:4px;}
.stat-change{font-size:11px;color:var(--abu);margin-top:4px;}
.card-table{background:white;border-radius:12px;border:1px solid var(--border);overflow:hidden;}
.card-header-custom{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.card-header-custom h6{font-size:15px;font-weight:600;margin:0;}
.card-table table{width:100%;border-collapse:collapse;}
.card-table thead th{font-size:11px;font-weight:600;color:var(--abu);text-transform:uppercase;letter-spacing:0.5px;padding:12px 20px;border-bottom:1px solid var(--border);background:#fafafa;}
.card-table tbody td{padding:13px 20px;font-size:13px;border-bottom:1px solid var(--border);vertical-align:middle;}
.card-table tbody tr:last-child td{border-bottom:none;}
.card-table tbody tr:hover{background:#fafafa;}
.badge-pill{padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500;}
.badge-premium{background:#dbeafe;color:#1d4ed8;}
.badge-medium{background:#d1fae5;color:#065f46;}
.badge-organik{background:#fef3c7;color:#92400e;}
.badge-khusus{background:#f3e8ff;color:#6b21a8;}
.badge-admin{background:#dbeafe;color:#1d4ed8;}
.badge-petugas{background:#f3f4f6;color:#374151;}
.badge-supervisor{background:#fef3c7;color:#92400e;}
.badge-petani{background:#d1fae5;color:#065f46;}
.badge-distributor{background:#dbeafe;color:#1d4ed8;}
.badge-koperasi{background:#f3e8ff;color:#6b21a8;}
.stok-cukup{color:#16a34a;font-weight:600;}
.stok-rendah{color:#d97706;font-weight:600;}
.stok-habis{color:#dc2626;font-weight:600;}
.btn-hijau{background:var(--hijau-tua);color:white;border:none;border-radius:8px;padding:8px 16px;font-size:13px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;text-decoration:none;}
.btn-hijau:hover{background:var(--hijau-medium);color:white;}
.btn-edit{background:#eff6ff;color:#2563eb;border:none;border-radius:6px;padding:5px 10px;font-size:13px;cursor:pointer;}
.btn-hapus{background:#fef2f2;color:#dc2626;border:none;border-radius:6px;padding:5px 10px;font-size:13px;cursor:pointer;}
.form-card{background:white;border-radius:12px;border:1px solid var(--border);padding:24px;}
.form-label{font-size:13px;font-weight:500;color:#374151;margin-bottom:6px;}
.form-control,.form-select{font-size:13px;border-radius:8px;border:1px solid var(--border);padding:9px 12px;}
.form-control:focus,.form-select:focus{border-color:var(--hijau-medium);box-shadow:0 0 0 3px rgba(45,106,79,0.1);}
.alert-ok{background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;border-radius:8px;padding:12px 16px;font-size:13px;margin-bottom:16px;}
.alert-err{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;border-radius:8px;padding:12px 16px;font-size:13px;margin-bottom:16px;}
.search-box{position:relative;display:inline-block;}
.search-box input{padding:8px 12px 8px 34px;border-radius:8px;border:1px solid var(--border);font-size:13px;width:260px;outline:none;}
.search-box i{position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--abu);}
</style>
</head>
<body>
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon">🌾</div>
    <h6>Gudang Beras</h6>
    <small>Sistem Inventori</small>
  </div>
  <div class="sidebar-menu">
    <div class="menu-label">MENU</div>
    <?php
    $hal = basename($_SERVER['PHP_SELF']);
    $fol = basename(dirname($_SERVER['PHP_SELF']));
    ?>
    <a href="<?=$base?>dashboard.php" class="<?=($hal=='dashboard.php')?'active':''?>"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="<?=$base?>pages/barang/index.php" class="<?=($fol=='barang')?'active':''?>"><i class="bi bi-box-seam"></i> Data Barang</a>
    <a href="<?=$base?>pages/supplier/index.php" class="<?=($fol=='supplier')?'active':''?>"><i class="bi bi-truck"></i> Data Supplier</a>
    <a href="<?=$base?>pages/petugas/index.php" class="<?=($fol=='petugas')?'active':''?>"><i class="bi bi-people"></i> Data Petugas</a>
    <a href="<?=$base?>pages/transaksi_masuk/index.php" class="<?=($fol=='transaksi_masuk')?'active':''?>"><i class="bi bi-download"></i> Barang Masuk</a>
    <a href="<?=$base?>pages/transaksi_keluar/index.php" class="<?=($fol=='transaksi_keluar')?'active':''?>"><i class="bi bi-upload"></i> Barang Keluar</a>
    <a href="<?=$base?>pages/laporan/index.php" class="<?=($fol=='laporan')?'active':''?>"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
  </div>
  <div class="sidebar-footer">
    <a href="<?=$base?>logout.php"><i class="bi bi-box-arrow-left"></i> Keluar</a>
  </div>
</div>
<div class="main-wrapper">
  <div class="topbar">
    <div class="topbar-search">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="Cari barang, supplier, transaksi...">
    </div>
    <div class="topbar-right">
      <i class="bi bi-bell" style="font-size:18px;color:var(--abu)"></i>
      <div class="user-avatar"><?=strtoupper(substr($_SESSION['nama']??'A',0,2))?></div>
      <div>
        <div style="font-size:13px;font-weight:600"><?=htmlspecialchars($_SESSION['nama']??'Admin')?></div>
        <div style="font-size:11px;color:var(--abu)"><?=ucfirst($_SESSION['role']??'admin')?></div>
      </div>
    </div>
  </div>
  <div class="main-content">
