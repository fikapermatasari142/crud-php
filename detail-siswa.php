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

include 'config/database.php';
include 'config/app.php';


$title = 'Detail Siswa';
include 'layout/header.php';

//mngambil id siswa dari url
$id_siswa = (int)$_GET['id_siswa'];

//menampilkan data sswa
$siswa = select("SELECT * FROM siswa WHERE id_siswa = $id_siswa")[0];

?>
<div class="container mt-5">
    <h1>Data <?= $siswa['nama'] ?></h1>
    <hr>
    
   <table class="table table-bordered table-striped">
  <thead class="table-light">
    <tr>
    <td>Nama</td>
    <td>: <?= $siswa['nama']; ?></td>
</tr>
<tr>
    <td>Jurusan</td>
    <td>: <?= $siswa['jurusan']; ?></td>
</tr>
<tr>
    <td>Jenis Kelamin</td>
    <td>: <?= $siswa['jk']; ?></td>
</tr>
<tr>
    <td>Telepon</td>
    <td>: <?= $siswa['telepon']; ?></td>
</tr>
<tr>
    <td>Alamat</td>
    <td>: <?= $siswa['alamat']; ?></td>
</tr>
<tr>
    <td>Email</td>
    <td>: <?= $siswa['email']; ?></td>
</tr>
<tr>
    <td width="50%">Foto</td>
    <td>:<br><img src="assets/img/<?= $siswa['foto'];?>" width="150" style="border-radius:8px; object-fitcover;"></td>
</tr>
    
</table> 
<a href="siswa.php" class="btn btn-secondary btn-sm" style="float: right ;">kembali</a>
</div>
<?php include 'layout/footer.php'; ?>