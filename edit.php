<?php
include 'config.php';
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM buku WHERE id=$id"));

if(isset($_POST['update'])) {
    $judul    = $_POST['judul'];
    $penulis  = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    
    if($_FILES['sampul']['name'] != "") {
        // Jika upload foto baru
        $nama_file = $_FILES['sampul']['name'];
        $tmp_file  = $_FILES['sampul']['tmp_name'];
        $nama_baru = time() . "." . pathinfo($nama_file, PATHINFO_EXTENSION);
        move_uploaded_file($tmp_file, "assets/uploads/" . $nama_baru);
        
        // Hapus foto lama agar tidak nyampah
        unlink("assets/uploads/" . $data['sampul']);
        $sampul_final = $nama_baru;
    } else {
        // Jika tidak ganti foto
        $sampul_final = $data['sampul'];
    }

    $query = "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', sampul='$sampul_final' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h3>Edit Data Buku</h3>
    <form method="POST" enctype="multipart/form-data" class="col-md-6">
        <input type="text" name="judul" value="<?php echo $data['judul']; ?>" class="form-control mb-3">
        <input type="text" name="penulis" value="<?php echo $data['penulis']; ?>" class="form-control mb-3">
        <input type="text" name="penerbit" value="<?php echo $data['penerbit']; ?>" class="form-control mb-3">
        <p>Foto Saat Ini: <br><img src="assets/uploads/<?php echo $data['sampul']; ?>" width="100"></p>
        <input type="file" name="sampul" class="form-control mb-3">
        <button type="submit" name="update" class="btn btn-warning">Update Data</button>
    </form>
</body>
</html>