<?php
$conn = mysqli_connect("localhost", "root", "", "pendaftaran_siswa");

if (!$conn) die("Koneksi gagal: ".mysqli_connect_error());

// Ambil id dari URL
$id = intval($_GET['id']);
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pendaftaran WHERE id_pendaftar=$id"));

// Jika form disubmit
if (isset($_POST['submit'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan_pilihan']);
    
    mysqli_query($conn, "UPDATE pendaftaran SET 
        nama_lengkap='$nama', 
        email='$email', 
        jurusan_pilihan='$jurusan' 
        WHERE id_pendaftar=$id");
    
    header("Location: lihat_data.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Data</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
<h2>Edit Data Pendaftar</h2>
<form method="POST">
    <div class="mb-3">
        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control" value="<?= $data['nama_lengkap'] ?>" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>" required>
    </div>
    <div class="mb-3">
        <label>Jurusan Pilihan</label>
        <select name="jurusan_pilihan" class="form-select" required>
            <option value="Teknik Komputer dan Jaringan" <?= $data['jurusan_pilihan']=='Teknik Komputer dan Jaringan'?'selected':'' ?>>Teknik Komputer dan Jaringan</option>
            <option value="Teknik Pemesinan" <?= $data['jurusan_pilihan']=='Teknik Pemesinan'?'selected':'' ?>>Teknik Pemesinan</option>
            <option value="Teknik Pengelasan" <?= $data['jurusan_pilihan']=='Teknik Pengelasan'?'selected':'' ?>>Teknik Pengelasan</option>
            <option value="Teknik Kendaraan Ringan" <?= $data['jurusan_pilihan']=='Teknik Kendaraan Ringan'?'selected':'' ?>>Teknik Kendaraan Ringan</option>
            <option value="Desain Permodelan & Informasi Bangunan" <?= $data['jurusan_pilihan']=='Desain Permodelan & Informasi Bangunan'?'selected':'' ?>>Desain Permodelan & Informasi Bangunan</option>
            <option value="Teknik Audio Video" <?= $data['jurusan_pilihan']=='Teknik Audio Video'?'selected':'' ?>>Teknik Audio Video</option>
            <option value="Teknik Elektronika Industri" <?= $data['jurusan_pilihan']=='Teknik Elektronika Industri'?'selected':'' ?>>Teknik Elektronika Industri</option>
            <option value="Teknik Instalasi Tenaga Listrik" <?= $data['jurusan_pilihan']=='Teknik Instalasi Tenaga Listrik'?'selected':'' ?>>Teknik Instalasi Tenaga Listrik</option>
            <option value="Teknik & Bisnis Sepeda Motor" <?= $data['jurusan_pilihan']=='Teknik & Bisnis Sepeda Motor'?'selected':'' ?>>Teknik & Bisnis Sepeda Motor</option>

        </select>
    </div>
    <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="lihat_data.php" class="btn btn-secondary">Batal</a>
</form>
</div>
</body>
</html>
