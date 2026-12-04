<?php
session_start();
include 'config/app.php';
$title = 'Data Siswa';
include 'layout/header.php';

// --- Pagination ---
$jumlahDataPerhalaman = 4;
$jumlahData = count(select("SELECT * FROM siswa"));
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerhalaman);
$halamanAktif = (isset($_GET['halaman']) ? $_GET['halaman'] : 1);
$awalData = ($jumlahDataPerhalaman * $halamanAktif) - $jumlahDataPerhalaman;

// INI CUMA SATU-SATUNYA QUERY DATA_SISWA, JANGAN ADA LAGI DI BAWAH
$data_siswa = select("SELECT * FROM siswa ORDER BY id_siswa DESC LIMIT $awalData, $jumlahDataPerhalaman");
?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-users"></i> Data Siswa</h3>
  </div>
  <div class="card-body">
    <a href="tambah-siswa.php" class="btn btn-sm btn-primary mb-3"><i class="fas fa-plus"></i> Tambah Siswa</a>
    <a href="download-excel-siswa.php" class="btn btn-sm btn-success mb-3">Download Excel</a>
    <a href="download-pdf-siswa.php" class="btn btn-sm btn-danger mb-3">Download PDF</a>

    <div class="table-responsive">
      <table class="table table-bordered table-striped" style="width:100%">
        <thead>
          <tr>
            <th>NO</th>
            <th>NAMA</th>
            <th>Jurusan</th>
            <th>Jenis Kelamin</th>
            <th>Telepon</th>
            <th>Alamat</th>
            <th>Email</th>
            <th>Foto</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = $awalData + 1; ?>
          <?php foreach ($data_siswa as $siswa) : ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= $siswa['nama']; ?></td>
            <td><?= $siswa['jurusan']; ?></td>
            <td><?= $siswa['jk']; ?></td>
            <td><?= $siswa['telepon']; ?></td>
            <td><?= $siswa['alamat']; ?></td>
            <td><?= $siswa['email']; ?></td>
            <td class="text-center"><img src="assets/img/<?= $siswa['foto']; ?>" width="60" alt="<?= $siswa['nama']; ?>"></td>
            <td width="15%" class="text-center">
              <a href="detail-siswa.php?id_siswa=<?= $siswa['id_siswa']; ?>" class="btn btn-sm btn-info">Detail</a>
              <a href="ubah-siswa.php?id_siswa=<?= $siswa['id_siswa']; ?>" class="btn btn-sm btn-success"><i class="fas fa-edit"></i> Ubah</a>
              <a href="hapus-siswa.php?id_siswa=<?= $siswa['id_siswa']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin Data Siswa Akan Dihapus?.');"><i class="fas fa-trash"></i> Hapus</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination Bootstrap Tetap Ada -->
    <nav aria-label="Page navigation">
      <ul class="pagination justify-content-end mt-3">
        <?php if ($halamanAktif > 1) : ?>
          <li class="page-item">
            <a class="page-link" href="?halaman=<?= $halamanAktif - 1 ?>" aria-label="Previous">
              <span aria-hidden="true">&laquo;</span>
            </a>
          </li>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
          <li class="page-item <?= ($i == $halamanAktif ? 'active' : ''); ?>">
            <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
          </li>
        <?php endfor; ?>

        <?php if ($halamanAktif < $jumlahHalaman) : ?>
          <li class="page-item">
            <a class="page-link" href="?halaman=<?= $halamanAktif + 1 ?>" aria-label="Next">
              <span aria-hidden="true">&raquo;</span>
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</div>

<?php include 'layout/footer.php'; ?>