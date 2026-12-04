<?php
session_start();
include 'config/app.php';
$title = 'Ubah Siswa';
include 'layout/header.php';

$id_siswa = (int)$_GET['id_siswa'];
$siswa = select("SELECT * FROM siswa WHERE id_siswa = $id_siswa")[0];

// kalau tombol ubah ditekan - UPDATE LANGSUNG, TANPA FUNGSI
if (isset($_POST['ubah'])) {
  $nama    = htmlspecialchars($_POST['nama']);
  $jurusan = htmlspecialchars($_POST['jurusan']);
  $jk      = htmlspecialchars($_POST['jk']);
  $telepon = htmlspecialchars($_POST['telepon']);
  $alamat  = $_POST['alamat'];
  $email   = htmlspecialchars($_POST['email']);
  $fotoLama = $_POST['fotoLama'];

  // cek foto baru atau tidak - PINDAH MANUAL, BIAR PASTI KE-SIMPAN
  if ($_FILES['foto']['error'] === 4) {
    $foto = $fotoLama;
  } else {
    $foto = $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], 'assets/img/' . $foto);
  }

  $query = "UPDATE siswa SET
              nama = '$nama',
              jurusan = '$jurusan',
              jk = '$jk',
              telepon = '$telepon',
              alamat = '$alamat',
              email = '$email',
              foto = '$foto'
            WHERE id_siswa = $id_siswa";

  mysqli_query($db, $query);

  if (mysqli_affected_rows($db) > 0) {
    echo "<script>alert('Data Siswa Berhasil Diubah'); document.location.href='siswa.php';</script>";
  } else {
    echo "<script>alert('Data Siswa Gagal Diubah'); document.location.href='siswa.php';</script>";
  }
}
?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-edit"></i> Ubah Siswa</h3>
  </div>
  <form action="" method="post" enctype="multipart/form-data">
    <div class="card-body">
      <input type="hidden" name="id_siswa" value="<?= $siswa['id_siswa']; ?>">
      <input type="hidden" name="fotoLama" value="<?= $siswa['foto']; ?>">

      <div class="form-group">
        <label>Nama Siswa</label>
        <input type="text" name="nama" class="form-control" value="<?= $siswa['nama']; ?>" required>
      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label>Jurusan</label>
            <select name="jurusan" class="form-control" required>
              <option value="TL" <?= $siswa['jurusan']=='KEPERAWATAN' ? 'selected' : ''; ?>>ATPH</option>
              <option value="TSM" <?= $siswa['jurusan']=='TSM' ? 'selected' : ''; ?>>TSM</option>
              <option value="TKR" <?= $siswa['jurusan']=='TKR' ? 'selected' : ''; ?>>TKR</option>
              <option value="RPL" <?= $siswa['jurusan']=='RPL' ? 'selected' : ''; ?>>RPL</option>
              <option value="TAB" <?= $siswa['jurusan']=='TAB' ? 'selected' : ''; ?>>TAB</option>
              <option value="APHP" <?= $siswa['jurusan']=='APHP' ? 'selected' : ''; ?>>APHP</option>
            </select>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jk" class="form-control" required>
              <option value="laki laki" <?= $siswa['jk']=='laki laki' ? 'selected' : ''; ?>>laki laki</option>
              <option value="perempuan" <?= $siswa['jk']=='perempuan' ? 'selected' : ''; ?>>perempuan</option>
            </select>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label>Telepon</label>
            <input type="number" name="telepon" class="form-control" value="<?= $siswa['telepon']; ?>" required>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="email..." value="<?= $siswa['email']; ?>" required>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" id="alamat" class="form-control"><?= $siswa['alamat']; ?></textarea>
      </div>

      <div class="form-group">
  <label>Foto</label>
  <input type="file" name="foto" class="form-control">
  <small class="text-muted">Biarkan kosong kalau foto tidak mau diganti. Foto lama: <?= $siswa['foto']; ?></small>
</div>

    </div>
    <div class="card-footer">
      <a href="siswa.php" class="btn btn-secondary">Kembali</a>
      <button type="submit" name="ubah" class="btn btn-primary float-right"><i class="fas fa-save"></i> Ubah</button>
    </div>
  </form>
</div>

<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
<script>
    CKEDITOR.replace('alamat', {
        filebrowserBrowseUrl: 'assets/ckfinder/ckfinder.html',
        filebrowserUploadUrl: 'assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
        height: '400px'
    });
</script>

<?php include 'layout/footer.php'; ?>