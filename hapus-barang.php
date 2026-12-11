<?php
session_start(); // <-- INI YANG KURANG! WAJIB ADA DI BARIS PALING ATAS

// membatasi hlmn sblm login
if (!isset($_SESSION["login"])){
  echo "<script>
          alert('login dulu');
          document.location.href = 'login.php';
          </script>";
        exit;
}
include  'config/app.php';

// menerima id barang yang dipilih pengguna
$id_barang = (int)$_GET['id_barang'];

if (delete_barang($id_barang) > 0) {
    echo "<script>
            alert ('Data Barang Berhasil Dihapus');
            document.location.href = 'databarang.php';
         </script>";
} else {
    echo "<script>
            alert ('Data Barang Gagal Dihapus');
            document.location.href = 'databarang.php';
         </script>";
}
?>