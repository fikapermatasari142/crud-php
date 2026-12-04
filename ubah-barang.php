<?php
include 'config/app.php';
$title = 'Ubah Barang';

//mngambil id_barang dari url
$id_barang = (int)$_GET['id_barang'];

$barang = select("SELECT * FROM barang WHERE id_barang = $id_barang")[0];

if(isset($_POST['ubah'])){
    if(update_barang($_POST) > 0){
        echo "<script>alert('Data Barang Berhasil Diubah'); document.location.href='databarang.php';</script>";
    } else {
        echo "<script>alert('Data Barang Gagal Diubah'); document.location.href='databarang.php';</script>";
    }
}

include 'layout/header.php';
?>

<div class="container mt-5">
    <h3>Ubah Barang</h3>
    <hr>
    <form action="" method="post">

        <input type="hidden" name="id_barang" value="<?= $barang['id_barang']; ?>">

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama" class="form-control" id="nama" name="nama" value="<?=$barang['nama']; ?>" placeholder="Nama barang...." required>
        </div>
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" id="jumlah" name="jumlah" value="<?=$barang['jumlah']; ?>" placeholder="Jumlah barang..." required>
        </div>
        <div class="mb-3">
            <label>Harga Barang</label>
            <input type="number" name="harga" class="form-control" id="harga" name="harga" value="<?=$barang['harga']; ?>" placeholder="Harga barang..." required>
        </div>
        <button type="submit" name="ubah" class="btn btn-primary" style="float: right;">Ubah</button>
    </form>
</div>

<?php include 'layout/footer.php'; ?>