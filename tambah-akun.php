<?php
session_start();
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Kalau tombol tambah diklik
if (isset($_POST['tambah'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $level    = $_POST['level'];

    $query = "INSERT INTO akun (nama, username, email, password, level) VALUES ('$nama', '$username', '$email', '$password', '$level')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Akun berhasil ditambahkan!'); document.location.href='akun.php';</script>";
        exit;
    } else {
        // Ini biar ketahuan errornya apa
        echo "<script>alert('GAGAL: " . mysqli_error($koneksi) . "');</script>";
    }
}

include 'layout/header.php';
?>

<div class="container mt-5">
    <h2>Tambah Akun</h2>
    <hr>
    <form action="" method="post">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama" required>
        </div>
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukkan Email" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
        </div>
       <div class="mb-3">
            <label>Level</label>
             <select name="level" class="form-control" required>
                 <option value="">-- Pilih Level --</option>
                 <option value="1">1 - Admin</option>
                 <option value="2">2 - Operator Barang</option>
                <option value="3">3 - Operator Siswa</option>
             </select>
        </div>
        <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
        <a href="akun.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include 'layout/footer.php'; ?>