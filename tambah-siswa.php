<?php
session_start();

$title = 'Tambah Siswa';
include_once 'config/database.php';
include_once 'config/app.php';
include_once 'config/controller.php';

if(isset($_POST['tambah'])){
    if(create_siswa($_POST) > 0){
        echo "<script>alert('Data Siswa Berhasil Ditambahkan'); document.location.href='siswa.php';</script>";
    } else {
        echo "<script>alert('Data Siswa Gagal Ditambahkan'); document.location.href='siswa.php';</script>";
    }
}

include 'layout/header.php';
?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users"></i> Tambah Siswa</h3>
      </div>
      <div class="card-body">
        <form method="post" enctype="multipart/form-data">
          <div class="form-group">
            <label>Nama Siswa</label>
            <input type="text" name="nama" class="form-control" placeholder="Nama Siswa..." required>
          </div>

          <div class="row">
            <div class="form-group col-md-6">
              <label for="jurusan">Jurusan</label>
              <select name="jurusan" id="jurusan" class="form-control" required>
                <option value="">-- pilih jurusan --</option>
                <option value="TBSM">TEKNIK BISNIS SEPEDA MOTOR</option>
                <option value="INFORMATIKA">INFORMATIKA</option>
                <option value="KEPERAWATAN">KEPERAWATAN</option>
                <option value="TAB">TEKNIK ALAT BERAT</option>
                <option value="RPL">REKAYASA PERANGKAT LUNAK</option>
                <option value="TKR">TEKNIK KENDARAAN RINGAN</option>
              </select>
            </div>
            <div class="form-group col-md-6">
              <label for="jk">Jenis Kelamin</label>
              <select name="jk" id="jk" class="form-control" required>
                <option value="">-- pilih jenis kelamin --</option>
                <option value="laki laki">Laki - Laki</option>
                <option value="perempuan">Perempuan</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label>Telepon</label>
            <input type="tel" name="telepon" class="form-control" placeholder="08xx..." required>
          </div>

          <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" id="alamat" class="form-control"></textarea>
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="email..." required>
          </div>

          <div class="form-group">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control" id="foto" onchange="previewImg()">
            <img src="" alt="" class="img-thumbnail img-preview mt-2" width="100px" style="display:none;">
          </div>

          <button type="submit" name="tambah" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
          <a href="siswa.php" class="btn btn-secondary">Kembali</a>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  function previewImg(){
    const foto = document.querySelector('#foto');
    const imgPreview = document.querySelector('.img-preview');

    const fileFoto = new FileReader();
    fileFoto.readAsDataURL(foto.files[0]);

    fileFoto.onload = function(e){
      imgPreview.src = e.target.result;
      imgPreview.style.display = 'block';
    }
  }
</script>

<?php include 'layout/footer.php'; ?>