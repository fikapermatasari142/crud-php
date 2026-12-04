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
include  'config/app.php';


include 'config/app.php';

// menerima id siswa yang dipilih pengguna
$id_siswa = (int)$_GET['id_siswa'];

if (delete_siswa($id_siswa) > 0) {
    echo "<script>
            alert ('Data siswa Berhasil Dihapus');
            document.location.href = 'siswa.php';
         </script>";
} else {
    echo "<script>
            alert ('Data siswa Gagal Dihapus');
            document.location.href = 'siswa.php';
         </script>";
}
?>