<?php

include 'database.php';
function select($query)
{
  global $db;

  $result = mysqli_query($db, $query);
  $rows = [];

  while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
  }
  return $rows;
}
//fungsi mengubah data barang
function update_barang($post)
{
  global $db;

  $id_barang = $post['id_barang'];
  $nama      = $post['nama'];
  $jumlah    = $post['jumlah'];
  $harga     = $post['harga'];
  $barcode   = rand(100000, 999999);

  //query ubah data
  $query = "UPDATE barang SET nama = '$nama', jumlah = '$jumlah', harga = '$harga' WHERE id_barang = $id_barang";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}

//fungsi hapus data barang
function delete_barang($id_barang)
{
  global $db;

  //query hps dta brg
  $query = "DELETE FROM barang WHERE id_barang = $id_barang";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}

//fungsi menambahkan  (create)
function create_barang($post)
{
    global $db;
    $nama = $post['nama'];
    $jumlah = $post['jumlah'];
    $harga = $post['harga'];
    $id_akun = isset($post['id_akun']) ? (int)$post['id_akun'] : 1;

    // bikin brcode otomatis, ngikutin id trakhir
    $query_max = mysqli_query($db, "SELECT MAX(id_barang) as max_id FROM barang");
    $data_max = mysqli_fetch_assoc($query_max);
    $id_baru = $data_max['max_id'] + 1;
    $barcode = 'BRG' . str_pad($id_baru, 4, '0', STR_PAD_LEFT);

    //query tmbh dta - pake nama kolom biar gak error kalau nambah kolom
    $query = "INSERT INTO barang (nama, jumlah, harga, barcode, tanggal, id_akun) VALUES('$nama', '$jumlah', '$harga', '$barcode', CURRENT_TIMESTAMP(), '$id_akun')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}
// fungsi tambah siswa
function create_siswa($post) {
    global $db;
    $nama    = $post['nama'];
    $jurusan = $post['jurusan'];
    $jk      = $post['jk'];
    $telepon = $post['telepon'];
    $alamat  = $post['alamat'];
    $email   = $post['email'];
    $id_akun = isset($post['id_akun']) ? (int)$post['id_akun'] : 1;
    $foto    = upload_foto();

    if (!$foto) {
        return false;
    }

    $query = "INSERT INTO siswa (nama, jurusan, jk, telepon, alamat, email, foto, id_akun) VALUES('$nama', '$jurusan', '$jk', '$telepon', '$alamat', '$email', '$foto', '$id_akun')";
    mysqli_query($db, $query);
    return mysqli_affected_rows($db);
}

// fungsi upload foto siswa
function upload_foto() {
    $nama_file = $_FILES['foto']['name'];
    $ukuran    = $_FILES['foto']['size'];
    $error     = $_FILES['foto']['error'];
    $tmp_name  = $_FILES['foto']['tmp_name'];

    if ($error == 4) {
        echo "<script>alert('Pilih foto dulu!');</script>";
        return false;
    }

    $ekstensi_valid = ['jpg', 'jpeg', 'png'];
    $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    //if (!in_array($ekstensi, $ekstensi_valid)) {
    //    echo "<script>alert('Foto harus jpg / jpeg / png');</script>";
   //     return false;
   // }

    if ($ukuran > 2000000) {
        echo "<script>alert('Ukuran foto max 2MB');</script>";
        return false;
    }

    $nama_baru = uniqid() . '.' . $ekstensi;
    move_uploaded_file($tmp_name, 'image/' . $nama_baru);
    return $nama_baru;
}

//fungsi hapus data siswa
function delete_siswa($id_siswa)
{
  global $db;

// ambil foto sesuai data yang dipilih 
$foto = select("SELECT * FROM siswa WHERE id_siswa = $id_siswa")[0];
unlink("assets/img/". $foto['foto']);

  //query hps dta siswa
  $query = "DELETE FROM siswa WHERE id_siswa = $id_siswa";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}
// fungsi tambah akun
function create_akun($post) {
    global $db;
    $nama     = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email    = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level    = strip_tags($post['level']);

      // enkripsi password
      $password = password_hash($password, PASSWORD_DEFAULT);

      // query tambah data
    $query = "INSERT INTO akun VALUES(null, '$nama', '$username', '$email', '$password', '$level')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}
//fungsi hapus akun
function delete_akun($id_akun)
{
  global $db;

  //query hps dta siswa
  $query = "DELETE FROM akun WHERE id_akun = $id_akun";

  mysqli_query($db, $query);

  return mysqli_affected_rows($db);
}
// fungsi ubah akun
function update_akun($post) {
    global $db;

    $id_akun  = $post['id_akun'];
    $nama     = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email    = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level    = strip_tags($post['level']);

    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    // query ubah data
    $query = "UPDATE akun SET nama = '$nama', username = '$username', email = '$email', password = '$password', level = '$level' WHERE id_akun = $id_akun";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}