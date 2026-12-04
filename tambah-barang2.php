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

if(isset($_POST['tambah'])){
    if(create_barang($_POST) > 0){
        echo "<script>alert('Data Barang Berhasil Ditambahkan'); document.location.href='databarang.php';</script>";
    } else {
        echo "<script>alert('Data Barang Gagal Ditambahkan'); document.location.href='databarang.php';</script>";
    }
}

include 'layout/header.php';
?>

<div class="container mt-5">
    <h3>Tambah Data Barang</h3>
    <hr>
    <form method="post">
        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama" class="form-control" placeholder="Nama barang..." required>
        </div>
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" placeholder="Jumlah barang..." required>
        </div>
        <div class="mb-3">
            <label>Harga Barang</label>
            <input type="number" name="harga" class="form-control" placeholder="Harga barang..." required>
        </div>
        <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
        <a href="databarang.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include 'layout/footer.php'; ?>