<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Tambah Data</title>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">DATA ALUMNI</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <a href="../auth/logout.php" role="button" class="btn btn-danger">logout</a>
      </form>
    </div>
  </div>
</nav>

    <div class="container">
    <div class="form-tambah mt-5 row justify-content-center">

    <?php
include 'koneksi.php';

function input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$nama = $_POST['nama'];
$nik = $_POST['nik'];
$nisn = $_POST['nisn'];
$tempat_lahir = $_POST['tempat_lahir'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$alamat = $_POST['alamat'];
$tahun_lulus = $_POST['tahun_lulus']; 
$jurusan = $_POST['jurusan'];

$sql = "INSERT INTO tb_alumni (nama, nik, nisn, tempat_lahir, tanggal_lahir, alamat, tahun_lulus, jurusan) VALUES ('$nama', '$nik', '$nisn', '$tempat_lahir', '$tanggal_lahir', '$alamat', '$tahun_lulus', '$jurusan')";

        $hasil=mysqli_query($koneksi,$sql);

        if ($hasil) {
            header("Location:index.php");
        }
        else {
            echo "Data Gagal disimpan.";

        }

    }
?>

        <h3 align="center">Tambah Data Baru<br>
        Data Alumnis SMK Telkom Lampung</h3>
        
        <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="POST" class="col-lg-4 mt-3">
            <table class="table-tambah">
                    <label for="nama" class="form-label">Nama</label>
                    <input class="form-control mb-3" type="text" name="nama" id="nama" placeholder="Masukan Merk" required>

                    <label for="nik" class="form-label">NIK</label>
                    <input class="form-control mb-3" type="text" name="nik" id="nik" placeholder="Masukan NIK" required>

                     <label for="nisn" class="form-label">NISN</label>
                    <input class="form-control mb-3" type="text" name="nisn" id="nisn" placeholder="Masukan NISN" required>

                     <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                    <input class="form-control mb-3" type="text" name="tempat_lahir" id="tempat_lahir" placeholder="Masukan Tempat Lahir" required>

                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input class="form-control mb-3" type="date" name="tanggal_lahir" id="tanggal_lahir" placeholder="Masukan Tanggal lahir" required>

                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea class="form-control mb-3" type="text" name="alamat" id="alamat" placeholder="Masukan Alamat" required></textarea>

                    <label for="tahun_lulus" class="form-label">Tahun Lulus</label>
                    <input class="form-control mb-3" type="text" name="tahun_lulus" id="tahun_lulus" placeholder="Masukan Tahun Lulus" required>

                    <label for="jurusan" class="form-label">Jurusan</label>
                    <input class="form-control mb-3" type="text" name="jurusan" id="jurusan" placeholder="Masukan Jurusan" required>

                <br>
            </table>
            
            <div class="button-group mb-5">
                <button type="submit" class="btn btn-success" value="submit">Tambah</button>
                <a href="index.php" class="btn btn-danger">Batal</a>
            </div>
        </form>
    </div>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
