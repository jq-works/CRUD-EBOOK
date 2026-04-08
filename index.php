<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Inventaris Buku Digital</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Daftar Inventaris Buku</h2>
    <a href="tambah.php" class="btn btn-primary mb-3">Tambah Buku Baru</a>
    
    <table class="table table-bordered shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Sampul</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($conn, "SELECT * FROM buku");
            while($data = mysqli_fetch_array($query)) {
            ?>
            <tr class="align-middle">
                <td class="text-center">
                    <img src="assets/uploads/<?php echo $data['sampul']; ?>" width="70" class="rounded">
                </td>
                <td><?php echo $data['judul']; ?></td>
                <td><?php echo $data['penulis']; ?></td>
                <td><?php echo $data['penerbit']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $data['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus.php?id=<?php echo $data['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>