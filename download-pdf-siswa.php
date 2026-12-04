<?php

session_start();

// membatasi halaman login
if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('Harap login terlebih dahulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}

// membatasi halaman sesuai user login
if ($_SESSION["level"] != 1 and $_SESSION["level"] != 3) {
    echo "<script>
            alert('Anda tidak punya hak akses');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}

require __DIR__ . '/vendor/autoload.php';
require 'config/app.php';

use Spipu\Html2Pdf\Html2Pdf;

$data_siswa = select("SELECT * FROM siswa");

$content = '<style type="text/css">
    .gambar {
        width: 50px;
    }
</style>';

$content .= '
<page>
    <table border="1" align="center">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Jenis Kelamin</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Foto</th>
        </tr>';

$no = 1;
foreach ($data_siswa as $siswa) {
    $nama = $siswa['nama'];
    $jurusan = $siswa['jurusan'];
    $jk = $siswa['jk'];
    $telepon = $siswa['telepon'];
    $email = $siswa['email'];
    $foto = $siswa['foto'];
    $content .= "<tr>";
    $content .= "<td>" . $no++ . "</td>";
    $content .= "<td>" . $nama . "</td>";
    $content .= "<td>" . $jurusan . "</td>";
    $content .= "<td>" . $jk . "</td>";
    $content .= "<td>" . $telepon . "</td>";
    $content .= "<td>" . $email . "</td>";
   if ($foto != "" && file_exists("assets/img/" . $foto)) {
    $foto_path = __DIR__ . '/assets/img/' . $foto;
    $content .= '<td><img src="' . $foto_path . '" width="50"></td>';
} else {
    $content .= '<td>-</td>';
}

  $content .="</tr>";
}
$content .= '
    </table>
</page>';

$html2pdf = new Html2Pdf();
$html2pdf->writeHTML($content);
ob_start();
$html2pdf->output("Laporan-siswa.pdf");