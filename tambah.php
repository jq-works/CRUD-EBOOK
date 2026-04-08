<?php
include 'config.php';

if(isset($_POST['submit'])) {
    $judul    = $_POST['judul'];
    $penulis  = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    
    // Logika Upload Foto
    $nama_file = $_FILES['sampul']['name'];
    $tmp_file  = $_FILES['sampul']['tmp_name'];
    $ekstensi  = pathinfo($nama_file, PATHINFO_EXTENSION);
    $nama_baru = time() . "." . $ekstensi; // Rename agar tidak duplikat
    $path      = "assets/uploads/" . $nama_baru;

    if(move_uploaded_file($tmp_file, $path)) {
        $query = "INSERT INTO buku (judul, penulis, penerbit, sampul) VALUES ('$judul', '$penulis', '$penerbit', '$nama_baru')";
        if(mysqli_query($conn, $query)) {
            header("Location: index.php");
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h3>Tambah Buku Baru</h3>
    <form method="POST" enctype="multipart/form-data" class="col-md-6">
        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Penulis</label>
            <input type="text" name="penulis" class="form-control">
        </div>
        <div class="mb-3">
            <label>Penerbit</label>
            <input type="text" name="penerbit" class="form-control">
        </div>
        <div class="mb-3">
            <label>Foto Sampul</label>
            <input type="file" name="sampul" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Simpan Buku</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>