
<?php if (session_status() == PHP_SESSION_NONE) { session_start(); } ?>
<?php $page = basename($_SERVER['PHP_SELF']); ?>
<?php $lv = $_SESSION['level'] ?? 1; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= $title ?? 'CRUD PHP'; ?></title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link rel="stylesheet" href="dist/css/custom.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a></li>
      <li class="nav-item d-none d-sm-inline-block"><a href="index.php" class="nav-link">Home</a></li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><span class="nav-link">Halo, <?= $_SESSION['nama'] ?? 'Admin'; ?> 👋</span></li>
      <li class="nav-item"><a class="nav-link" data-widget="navbar-search" href="#" role="button"><i class="fas fa-search"></i></a></li>
    </ul>
  </nav>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="index.php" class="brand-link">
    <img src="assets/img/logorpl.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.9">
    <span class="brand-text">CRUD PHP - FZ</span>
  </a>
  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
      <div class="image"><img src="assets/img/fz.jpeg" class="img-circle elevation-2" alt="User Image"></div>
      <div class="info">
        <a href="#" class="d-block text-white"><?= $_SESSION['nama'] ?? 'Admin'; ?></a>
      </div>
    </div>
    <div class="form-inline">
      <div class="input-group sidebar-search" data-widget="sidebar-search">
        <input class="form-control form-control-sidebar" type="search" placeholder="Cari menu..." aria-label="Search">
        <div class="input-group-append"><button class="btn btn-sidebar"><i class="fas fa-search fa-fw"></i></button></div>
      </div>
    </div>
    <nav class="mt-3">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-header">MENU UTAMA</li>
        <li class="nav-item"><a href="index.php" class="nav-link <?= ($page=='index.php'?'active':''); ?>"><span class="icon-box" style="background:#007bff;"><i class="fas fa-tachometer-alt"></i></span><p>Dashboard</p></a></li>
        <?php if ($lv == 1 || $lv == 2) : ?>
        <li class="nav-item"><a href="databarang.php" class="nav-link <?= (in_array($page,['databarang.php','tambah-barang.php','ubah-barang.php'])?'active':''); ?>"><span class="icon-box" style="background:#17a2b8;"><i class="fas fa-box"></i></span><p>Data Barang</p></a></li>
        <?php endif; ?>
        <?php if ($lv == 1 || $lv == 3) : ?>
        <li class="nav-item"><a href="siswa.php" class="nav-link <?= (in_array($page,['siswa.php','tambah-siswa.php','ubah-siswa.php'])?'active':''); ?>"><span class="icon-box" style="background:#28a745;"><i class="fas fa-users"></i></span><p>Data Siswa</p></a></li>
        <?php endif; ?>
        <?php if ($lv == 1) : ?>
        <li class="nav-item"><a href="akun.php" class="nav-link <?= (in_array($page,['akun.php','tambah-akun.php','ubah-akun.php'])?'active':''); ?>"><span class="icon-box" style="background:#ffc107; color:#333;"><i class="fas fa-user"></i></span><p>Akun</p></a></li>
        <?php endif; ?>
        <li class="nav-header">LAINNYA</li>
        <li class="nav-item"><a href="logout.php" class="nav-link logout-btn" onclick="return confirm('Yakin mau logout?');"><span class="icon-box" style="background:#dc3545;"><i class="fas fa-sign-out-alt"></i></span><p>Logout</p></a></li>
      </ul>
    </nav>
  </div>
</aside>
  <div class="content-wrapper">
    <section class="content pt-3"><div class="container-fluid">