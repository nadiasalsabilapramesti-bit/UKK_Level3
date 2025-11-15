<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = htmlspecialchars($_GET['id']);
    $sql = "SELECT * FROM tb_alumni WHERE id='$id'";
    $result = mysqli_query($koneksi, $sql);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        echo "Data tidak ditemukan!";
        exit;
    }
} else {
    echo "ID tidak ditemukan!";
    exit;
}

if (isset($_POST['submit'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $nik = htmlspecialchars($_POST['nik']);
    $nisn = htmlspecialchars($_POST['nisn']);
    $tempat_lahir = htmlspecialchars($_POST['tempat_lahir']);
    $tanggal_lahir = htmlspecialchars($_POST['tanggal_lahir']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $tahun_lulus = htmlspecialchars($_POST['tahun_lulus']);
    $jurusan = htmlspecialchars($_POST['jurusan']);

    $sql_update = "UPDATE tb_alumni SET
    nama='$nama',
    nik='$nik',
    nisn='$nisn',
    tempat_lahir='$tempat_lahir',
    tanggal_lahir='$tanggal_lahir',
    alamat='$alamat',
    tahun_lulus='$tahun_lulus',
    jurusan='$jurusan'
    WHERE id='$id'";

    if (mysqli_query($koneksi, $sql_update)) {
        header("Location: index.php");
        exit;
    }else {
        echo "Error: ".mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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

    <div class="form-edit mt-5 row justify-content-center">
        <h2 align="center">Edit Data Handphone</h2>
            <form method="POST" class="col-lg-4">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control mb-1" name="nama" id="nama" value=
                "<?php echo $data['nama']; ?>" required>
                <br>
                <label for="nik" class="form-label">NIK</label>
                <input type="text" class="form-control mb-1" name="nik" id="nik" value=
                "<?php echo $data['nik']; ?>" required>
                <br>
                <br>
                <label for="nisn" class="form-label">NISN</label>
                <input type="text" class="form-control mb-1" name="nisn" id="nisn" value=
                "<?php echo $data['nisn']; ?>" required>
                <br>
                <br>
                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                <input type="text" class="form-control mb-1" name="tempat_lahir" id="tempat_lahir" value=
                "<?php echo $data['tempat_lahir']; ?>" required>
                <br>
                <br>
                <label for="tanggal_lahir" class="form-label">Tanggal lahir</label>
                <input type="text" class="form-control mb-1" name="tanggal_lahir" id="tanggal_lahir" value=
                "<?php echo $data['tanggal_lahir']; ?>" required>
                <br>
                <label for="alamat" class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control mb-1" id="alamat" required><?php echo trim($data['alamat']); ?></textarea>
                <br>
                <label for="tahun_lulus" class="form-label">Tahun Lulus</label>
                <input type="text" class="form-control mb-1" name="tahun_lulus" id="tahun_lulus" value=
                "<?php echo $data['tahun_lulus']; ?>" required>
                <br>
                <br>
                <label for="jurusan" class="form-label">Jurusan</label>
                <input type="text" class="form-control mb-1" name="jurusan" id="jurusan" value=
                "<?php echo $data['jurusan']; ?>" required>
                <br>
                <label>Status</label>
                <select name="status" class="form-control">
                <option value="Tersedia">Tersedia</option>
                <option value="Dibeli">Dibeli</option>
                </select>
                <br>
                <button type="submit" name="submit" class="btn btn-success mb-5">Simpan</button>
                    <a href="index.php" class="btn btn-danger mb-5">Batal</a>
        </form>
    </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>