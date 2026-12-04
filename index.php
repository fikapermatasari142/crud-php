<?php 
session_start();

include 'config/app.php';

// membatasi hlmn sblm login
if (!isset($_SESSION["login"])){
  echo "<script>
          alert('login dulu dong');
          document.location.href = 'login.php';
          </script>";
        exit;
}

$title = 'Dashboard';

include  'layout/header.php';

// --- Hitung total data asli dari database ---
$jumlahBarang = count(select("SELECT * FROM barang"));
$jumlahSiswa  = count(select("SELECT * FROM siswa"));
$jumlahAkun   = count(select("SELECT * FROM akun"));
?>

<!-- Small boxes - 3 Box Sesuai Project -->
<div class="row">
  <?php if ($_SESSION['level'] == 1 || $_SESSION['level'] == 2) : ?>
  <div class="col-lg-4 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3><?= $jumlahBarang; ?></h3>
        <p>Total Data Barang</p>
      </div>
      <div class="icon">
        <i class="fas fa-box"></i>
      </div>
      <a href="databarang.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($_SESSION['level'] == 1 || $_SESSION['level'] == 3) : ?>
  <div class="col-lg-4 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3><?= $jumlahSiswa; ?></h3>
        <p>Total Data Siswa</p>
      </div>
      <div class="icon">
        <i class="fas fa-users"></i>
      </div>
      <a href="siswa.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($_SESSION['level'] == 1) : ?>
  <div class="col-lg-4 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3><?= $jumlahAkun; ?></h3>
        <p>Total Akun</p>
      </div>
      <div class="icon">
        <i class="fas fa-user"></i>
      </div>
      <a href="akun.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- Card Selamat Datang -->
<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-tachometer-alt"></i> Dashboard</h3>
  </div>
  <div class="card-body">
    <p>Selamat datang, <b><?= $_SESSION['nama'] ?? 'Admin'; ?></b>!</p>
    <p>Silakan pilih menu di sebelah kiri untuk mengelola Data Barang, Data Siswa, dan Akun.</p>
  </div>
</div>

<?php include 'layout/footer.php'; ?>