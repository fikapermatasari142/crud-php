<?php
session_start();

// membatasi hlmn sblm login
if (!isset($_SESSION["login"])){
  echo "<script>
          alert('login dulu');
          document.location.href = 'login.php';
          </script>";
        exit;
}

include 'config/app.php';
$title = 'Tambah Data Barang';

if(isset($_POST['tambah'])){
    // Tambahin id_akun dari yang lagi login, biar nyambung ke tabel akun
    $_POST['id_akun'] = $_SESSION['id_akun'];
    if(create_barang($_POST) > 0){
        echo "<script>alert('Data Barang Berhasil Ditambahkan'); document.location.href='databarang.php';</script>";
    } else {
        echo "<script>alert('Data Barang Gagal Ditambahkan'); document.location.href='databarang.php';</script>";
    }
}

include 'layout/header.php';
?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-box"></i> Tambah Data Barang</h3>
      </div>
      <div class="card-body">
        <form method="post">
          <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama" class="form-control" placeholder="Nama barang..." required>
          </div>
          <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" placeholder="Jumlah barang..." required>
          </div>
          <div class="form-group">
            <label>Harga Barang</label>
            <input type="number" name="harga" class="form-control" placeholder="Harga barang..." required>
          </div>
          <button type="submit" name="tambah" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
          <a href="databarang.php" class="btn btn-secondary">Kembali</a>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'layout/footer.php'; ?>