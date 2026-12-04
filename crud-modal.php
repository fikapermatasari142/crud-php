<?php
session_start();
include 'config/app.php';
$title = 'Data Akun';
include 'layout/header.php';
$data_akun = select("SELECT * FROM akun ORDER BY id_akun ASC");
?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-user"></i> Data Akun</h3>
    <a href="tambah-akun.php" class="btn btn-sm btn-primary float-right"><i class="fas fa-plus"></i> Tambah</a>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table id="example1" class="table table-bordered table-striped" style="width:100%">
        <thead>
          <tr><th>No</th><th>Nama</th><th>Username</th><th>Email</th><th>Password</th><th>Level</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php $no = 1; ?>
          <?php foreach ($data_akun as $akun) : ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= $akun['nama']; ?></td>
            <td><?= $akun['username']; ?></td>
            <td><?= $akun['email']; ?></td>
            <td>Password Ter-enkripsi</td>
            <td><?= $akun['level']; ?></td>
            <td width="15%" class="text-center">
              <a href="ubah-akun.php?id_akun=<?= $akun['id_akun']; ?>" class="btn btn-sm btn-success">Ubah</a>
              <a href="hapus-akun.php?id_akun=<?= $akun['id_akun']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin Data Akun Akan Dihapus?.');">Hapus</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'layout/footer.php'; ?>