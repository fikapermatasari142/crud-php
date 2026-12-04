<?php 

include  'database.php';

function select($query)
{
  global $db;

  $result = mysql_query($db, $query);
  $rows = [];

  while ($row = mysql_fetch_assoc($result)){
    $rows[] = $row;
  }
  return $result
}

$data_barang = select("SELECT * FROM barang");

?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>crud php</title>
  </head>
  <body>
    <div>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img src="image/LOGORPL.png" alt="" height="60"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Barang</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Siswa</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Modal
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <form class="d-flex">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
  </div>
</nav>
<div class="container mt-5">
    <h1>DATA BARANG</h1>
   <table class="table table-bordert table-striped">
  <thead class="table-light">
  <thead>
        <tr>
            <th>NO</th>
            <th>NAMA</th>
            <th>Jumlah Produk</th>
            <th>Harga</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
  </thead>
  <tbody>
  <tr>
            <td>1</td>
            <td>RAM</td>
            <td>10</td>
            <td>50.000</td>
            <td>02/02/2026</td>
            <td>
                <button type="button" class="btn btn-success">EDIT</button>
                <button type="button" class="btn btn-secondary">HAPUS</button>
            </td>
        </tr>
        <tr>
            <td>2</td>
            <td>FLASHDISK</td>
            <td>5</td>
            <td>215.000</td>
            <td>02/02/2026</td>
            <td>
                <button type="button" class="btn btn-success">EDIT</button>
                <button type="button" class="btn btn-secondary">HAPUS</button>
            </td>
        </tr>
        <tr>
            <td>3</td>
            <td>MOUSE</td>
            <td>5</td>
            <td>255.000</td>
            <td>02/02/2026</td>
            <td>
                <button type="button" class="btn btn-success">EDIT</button>
                <button type="button" class="btn btn-secondary">HAPUS</button>
            </td>
        </tr>
  </tbody>
</table>
     
    

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    </body>
</html>