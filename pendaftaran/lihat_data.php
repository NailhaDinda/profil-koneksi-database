<?php
// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "pendaftaran_siswa");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// HAPUS DATA
if (isset($_GET['hapus_id'])) {
    $hapus_id = intval($_GET['hapus_id']);
    mysqli_query($conn, "DELETE FROM pendaftaran WHERE id_pendaftar = $hapus_id");
    header("Location: lihat_data.php");
    exit();
}

// Ambil semua data dari tabel pendaftaran
$sql = "SELECT * FROM pendaftaran ORDER BY id_pendaftar DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pendaftar Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h2 class="text-center mb-4">Data Pendaftar Siswa Baru</h2>
    <table class="table table-bordered table-striped">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Jurusan Pilihan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php $no=1; ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_lengkap'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['jurusan_pilihan'] ?></td>
                        <td class="text-center">
                            <a href="?hapus_id=<?= $row['id_pendaftar'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            <a href="edit_data.php?id=<?= $row['id_pendaftar'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">Belum ada data</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>

<?php mysqli_close($conn); ?>
