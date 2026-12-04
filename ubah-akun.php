<?php
include 'config/app.php';

$id = $_GET['id_akun'];
$akun = select("SELECT * FROM akun WHERE id_akun = $id")[0];

if(isset($_POST['ubah'])){
    if(update_akun($_POST) > 0){
        echo "<script>alert('Berhasil diubah!'); document.location.href='crud-modal.php';</script>";
    } else {
        echo "<script>alert('Gagal diubah!');</script>";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Ubah Akun</title>
</head>
<body>
<div class="container mt-5" style="max-width:500px">
<h3>Ubah Akun</h3><hr>
<form action="" method="post">
<input type="hidden" name="id_akun" value="<?= $akun['id_akun']; ?>">
<div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" value="<?= $akun['nama']; ?>" required></div>
<div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" value="<?= $akun['username']; ?>" required></div>
<div class="mb-3"><label>Email</label><input type="text" name="email" class="form-control" value="<?= $akun['email']; ?>" required></div>
<div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required minlength="6"></div>
<div class="mb-3"><label>Level</label>
<select name="level" id="level" class="form-control" required>
                      <?php $level = $akun['level']; ?>
                        <option value="1">1 - Admin</option>
                        <option value="2">2 - Operator Barang</option>
                        <option value="3">3 - Operator Siswa</option>
                    </select>
</div>
<button type="submit" name="ubah" class="btn btn-primary">Simpan</button>
<a href="crud-modal.php" class="btn btn-secondary">Kembali</a>
</form>
</div>
</body>
</html>