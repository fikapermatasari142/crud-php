<?php
session_start();
include 'config/app.php';
$title = 'Data Akun';
include 'layout/header.php';

// --- Pagination ---
$jumlahDataPerhalaman = 5;
$jumlahData = count(select("SELECT * FROM akun"));
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerhalaman);
$halamanAktif = (isset($_GET['halaman']) ? $_GET['halaman'] : 1);
$awalData = ($jumlahDataPerhalaman * $halamanAktif) - $jumlahDataPerhalaman;

$data_akun = select("SELECT * FROM akun ORDER BY id_akun DESC LIMIT $awalData, $jumlahDataPerhalaman");
?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-user"></i> Data Akun</h3>
  </div>
  <div class="card-body">
    <div class="d-flex flex-wrap align-items-center mb-3" style="gap: 8px;">
      <a href="tambah-akun.php" class="btn btn-sm btn-primary"><i class="fas fa-plus-circle"></i> Tambah</a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped" style="width:100%">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Email</th>
            <th>Password</th>
            <th>Level</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = $awalData + 1; ?>
          <?php foreach ($data_akun as $akun) : ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= $akun['nama']; ?></td>
            <td><?= $akun['username']; ?></td>
            <td><?= $akun['email']; ?></td>
            <td><?= $akun['password']; ?></td>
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

    <!-- Pagination -->
    <nav aria-label="Page navigation">
      <ul class="pagination justify-content-end mt-3">
        <?php if ($halamanAktif > 1) : ?>
          <li class="page-item">
            <a class="page-link" href="?halaman=<?= $halamanAktif - 1 ?>" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a>
          </li>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
          <li class="page-item <?= ($i == $halamanAktif ? 'active' : ''); ?>">
            <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
          </li>
        <?php endfor; ?>

        <?php if ($halamanAktif < $jumlahHalaman) : ?>
          <li class="page-item">
            <a class="page-link" href="?halaman=<?= $halamanAktif + 1 ?>" aria-label="Next"><span aria-hidden="true">&raquo;</span></a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</div>

<?php include 'layout/footer.php'; ?>