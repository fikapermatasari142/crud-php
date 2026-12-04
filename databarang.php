<?php
session_start();
include 'config/app.php';
$title = 'Data Barang';
include 'layout/header.php';

// --- Filter ---
$where = "";
$tgl_awal = "";
$tgl_akhir = "";
if (isset($_GET['filter'])) {
  $tgl_awal  = strip_tags($_GET['tgl_awal']);
  $tgl_akhir = strip_tags($_GET['tgl_akhir']);
  $where = "WHERE DATE(tanggal) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

// --- Pagination ---
$jumlahDataPerhalaman = 2;
$jumlahData = count(select("SELECT * FROM barang $where"));
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerhalaman);
$halamanAktif = (isset($_GET['halaman']) ? $_GET['halaman'] : 1);
$awalData = ($jumlahDataPerhalaman * $halamanAktif) - $jumlahDataPerhalaman;

// INI CUMA SATU-SATUNYA QUERY DATA_BARANG, JANGAN ADA LAGI DI BAWAH
$data_barang = select("SELECT * FROM barang $where ORDER BY id_barang DESC LIMIT $awalData, $jumlahDataPerhalaman");
?>

<div class="card">
  <div class="card-header">
    <h3 class="card-title mb-0"><i class="fas fa-list"></i> Data Barang</h3>
  </div>
  <div class="card-body">
    <div class="d-flex align-items-center mb-3" style="gap: 8px;">
      <a href="tambah-barang.php" class="btn btn-sm btn-primary"><i class="fas fa-plus-circle"></i> Tambah</a>
      <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalFilter">
        <i class="fas fa-filter"></i> Filter Data
      </button>
      <?php if (isset($_GET['filter'])) : ?>
        <a href="databarang.php" class="btn btn-sm btn-secondary">Reset Filter</a>
      <?php endif; ?>
    </div>
    <div class="table-responsive">
      <table class="table table-bordered table-striped" style="width:100%; vertical-align: middle;">
        <thead class="text-center">
          <tr><th>NO</th><th>NAMA</th><th>Jumlah Produk</th><th>Harga</th><th>Barcode</th><th>Tanggal</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php $no = $awalData + 1; ?>
          <?php foreach ($data_barang as $barang) : ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= $barang['nama']; ?></td>
            <td class="text-center"><?= $barang['jumlah']; ?></td>
            <td>Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?></td>
            <td class="text-center">
              <img src="barcode.php?text=<?= $barang['barcode']; ?>" alt="<?= $barang['barcode']; ?>" style="height:45px;">
              <br><small><?= $barang['barcode']; ?></small>
            </td>
            <td class="text-center text-nowrap"><?= date("d/m/y | H:i:s", strtotime($barang['tanggal'])); ?></td>
            <td width="15%" class="text-center">
              <div class="d-flex justify-content-center" style="gap:5px;">
                <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-sm btn-success">Ubah</a>
                <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin Data Barang Akan Dihapus?.');">Hapus</a>
              </div>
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
            <a class="page-link" href="?halaman=<?= $halamanAktif - 1 ?><?= ($tgl_awal ? '&filter=1&tgl_awal=' . $tgl_awal . '&tgl_akhir=' . $tgl_akhir : ''); ?>" aria-label="Previous">
              <span aria-hidden="true">&laquo;</span>
            </a>
          </li>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
          <li class="page-item <?= ($i == $halamanAktif ? 'active' : ''); ?>">
            <a class="page-link" href="?halaman=<?= $i; ?><?= ($tgl_awal ? '&filter=1&tgl_awal=' . $tgl_awal . '&tgl_akhir=' . $tgl_akhir : ''); ?>"><?= $i; ?></a>
          </li>
        <?php endfor; ?>

        <?php if ($halamanAktif < $jumlahHalaman) : ?>
          <li class="page-item">
            <a class="page-link" href="?halaman=<?= $halamanAktif + 1 ?><?= ($tgl_awal ? '&filter=1&tgl_awal=' . $tgl_awal . '&tgl_akhir=' . $tgl_akhir : ''); ?>" aria-label="Next">
              <span aria-hidden="true">&raquo;</span>
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</div>

<!-- Modal Filter -->
<div class="modal fade" id="modalFilter" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success">
        <h5 class="modal-title text-white"><i class="fas fa-search"></i> Filter Data</h5>
        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form action="" method="get">
        <div class="modal-body">
          <div class="form-group">
            <label><b>Tanggal Awal</b></label>
            <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal; ?>" required>
          </div>
          <div class="form-group">
            <label><b>Tanggal Akhir</b></label>
            <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir; ?>" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" name="filter" value="1" class="btn btn-success">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'layout/footer.php'; ?>