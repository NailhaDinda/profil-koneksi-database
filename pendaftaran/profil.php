<?php
// Koneksi database
$host = "localhost";
$user = "root";       // default XAMPP
$pass = "";           // default XAMPP kosong
$db   = "pendaftaran_siswa";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Proses form jika submit
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan_pilihan']);

    $sql = "INSERT INTO pendaftaran (nama_lengkap, email, jurusan_pilihan)
            VALUES ('$nama', '$email', '$jurusan')";

    if (mysqli_query($conn, $sql)) {
        $success = "Pendaftaran berhasil! Terima kasih, $nama.";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profil - Website Sekolah</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- SweetAlert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>

  <style>
    :root {
      --primary: #8B0000;
      --secondary: #B71C1C;
      --background: #FAFAFA;
      --text: #212121;
      --card-bg: #F5F5F5;
      --accent: #FFD54F;
    }
    body {
      background-color: var(--background);
      color: var(--text);
      scroll-behavior: smooth;
    }
    .navbar {
      background-color: var(--primary);
      transition: all 0.3s ease;
    }
    .navbar.shrink {
      padding-top: 5px;
      padding-bottom: 5px;
      background-color: var(--secondary);
    }
    .navbar a { color: white !important; }
    .navbar a:hover { color: var(--accent) !important; }
    h1, h2 { color: var(--primary); }
    .card {
      background-color: var(--card-bg);
      border: 1px solid #E0E0E0;
      transition: transform .3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .btn-primary {
      background-color: var(--primary);
      border: none;
    }
    .btn-primary:hover {
      background-color: var(--secondary);
    }
    footer {
      background-color: var(--primary);
      color: white;
    }
    #scrollTopBtn {
      position: fixed;
      bottom: 25px;
      right: 25px;
      display: none;
      background-color: var(--primary);
      color: white;
      border: none;
      border-radius: 50%;
      padding: 12px;
      font-size: 20px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }
    #scrollTopBtn:hover { background-color: var(--secondary); }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">SMKN Contoh</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
          <li class="nav-item"><a class="nav-link active" href="profile.html">Profil</a></li>
          <li class="nav-item"><a class="nav-link" href="fasilitas.html">Fasilitas</a></li>
          <li class="nav-item"><a class="nav-link" href="kontak.html">Kontak</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <section class="py-5 text-center mt-5">
    <div class="container animate__animated animate__fadeInDown">
      <h1 class="fw-bold display-5">Profil Sekolah</h1>
      <p class="lead">Menyiapkan SDM terampil, berkarakter, dan berdaya saing tinggi berlandaskan IMTAQ dan IPTEK.</p>
    </div>
  </section>

  <!-- VISI & MISI -->
  <section class="container py-4">
    <div class="row g-4">
      <div class="col-lg-6 animate__animated animate__fadeInLeft">
        <div class="card p-4">
          <h2><i class="fa-solid fa-eye"></i> Visi</h2>
          <p>Menyiapkan Sumber Daya Manusia yang terampil, berkarakter, dan berdaya saing berlandaskan IMTAQ dan IPTEK.</p>
        </div>
      </div>
      <div class="col-lg-6 animate__animated animate__fadeInRight">
        <div class="card p-4">
          <h2><i class="fa-solid fa-bullseye"></i> Misi</h2>
          <ol>
            <li>Iklim belajar berkarakter pada norma dan budaya bangsa.</li>
            <li>Pendidikan dan latihan berwawasan mutu dan keunggulan.</li>
            <li>Mencetak tamatan kolaboratif, adaptif, komunikatif, dan mandiri.</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

<!-- Struktur Organisasi -->
<section id="struktur" class="py-5 bg-light" style="font-family: 'Poppins', sans-serif;">
  <div class="container">
    <h2 class="text-center mb-4 fw-bold" style="color: #8B0000;">Struktur Organisasi Sekolah</h2>
    <div class="table-responsive shadow rounded-4">
      <table class="table table-hover table-bordered align-middle">
        <thead class="text-white text-center" style="background-color: #b30000;">
          <tr>
            <th style="width: 90px;">Foto</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Jabatan</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="text-center">
              <img src="img/andi.jpg" alt="Andi Umar Patta" class="rounded-circle shadow-sm" width="60">
            </td>
            <td>1970100519990301012</td>
            <td class="fw-semibold">ANDI UMAR PATTA, S.Pd., M.Si</td>
            <td>Laki-Laki</td>
            <td>KEPALA SEKOLAH</td>
          </tr>
          <tr>
            <td class="text-center">
              <img src="img/sarah.jpg" alt="Sarah Wulan Sari" class="rounded-circle shadow-sm" width="60">
            </td>
            <td>197807042022212021</td>
            <td class="fw-semibold">SARAH WULAN SARI, S.Pd, S.T</td>
            <td>Perempuan</td>
            <td>BENDAHARA</td>
          </tr>
          <tr>
            <td class="text-center">
              <img src="img/takbir.jpg" alt="Takbir" class="rounded-circle shadow-sm" width="60">
            </td>
            <td>196802191993031010</td>
            <td class="fw-semibold">TAKBIR, S.Pd., M.M</td>
            <td>Laki-Laki</td>
            <td>WAKASEK KURIKULUM</td>
          </tr>
          <tr>
            <td class="text-center">
              <img src="img/mansyur.jpg" alt="Mansyur Asyikin" class="rounded-circle shadow-sm" width="60">
            </td>
            <td>196612311995121015</td>
            <td class="fw-semibold">MANSYUR ASYIKIN, S.Pd., M.M</td>
            <td>Laki-Laki</td>
            <td>WAKASEK KESISWAAN</td>
          </tr>
          <tr>
            <td class="text-center">
              <img src="img/rusdi.jpg" alt="Rusdi Palemma" class="rounded-circle shadow-sm" width="60">
            </td>
            <td>196702081993031013</td>
            <td class="fw-semibold">Drs. H. RUSDI PALEMMAI, M.Pd</td>
            <td>Laki-Laki</td>
            <td>WAKASEK HUMAS/HUBIN</td>
          </tr>
          <tr>
            <td class="text-center">
              <img src="img/syamsul.jpg" alt="Syamsul Alam" class="rounded-circle shadow-sm" width="60">
            </td>
            <td>196706051995121004</td>
            <td class="fw-semibold">Drs. SYAMSUL ALAM, M.Pd</td>
            <td>Laki-Laki</td>
            <td>WAKASEK SARANA & PRASARANA</td>
          </tr>
          <tr>
            <td class="text-center">
              <img src="img/yudi.jpg" alt="Yudi Yudayani" class="rounded-circle shadow-sm" width="60">
            </td>
            <td>197601262011011003</td>
            <td class="fw-semibold">YUDI YUDAYANI, S.Pd., M.Pd</td>
            <td>Laki-Laki</td>
            <td>KA. PROG KEAHLIAN TEK. DESAIN PEMODELAN & INFORMASI</td>
          </tr>
          <tr>
            <td class="text-center">
              <img src="img/maruf.jpg" alt="Maruf" class="rounded-circle shadow-sm" width="60">
            </td>
            <td>197406052006051003</td>
            <td class="fw-semibold">MARUF, S.Pd</td>
            <td>Laki-Laki</td>
            <td>KA. PROG KEAHLIAN TEK. MESIN & LOGAM</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Tambahkan Google Fonts di head -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Tambahkan CSS tambahan -->
<style>
  #struktur table {
    font-size: 15px;
    color: #333;
  }
  #struktur tbody tr:hover {
    background-color: #ffeaea;
    transition: 0.3s;
  }
  #struktur th {
    font-weight: 600;
  }
</style>


  <!-- PROGRAM KEAHLIAN -->
  <section class="container py-5">
    <h2 class="text-center mb-4"><i class="fa-solid fa-book-open-reader"></i> Program Keahlian</h2>
    <div class="row row-cols-1 row-cols-md-3 g-3">
      <div class="col"><div class="card p-3">Teknik Komputer dan Jaringan</div></div>
      <div class="col"><div class="card p-3">Teknik Instalasi Tenaga Listrik</div></div>
      <div class="col"><div class="card p-3">Teknik Pemesinan</div></div>
      <div class="col"><div class="card p-3">Teknik Pengelasan</div></div>
      <div class="col"><div class="card p-3">Teknik Kendaraan Ringan</div></div>
      <div class="col"><div class="card p-3">Desain Permodelan & Informasi Bangunan</div></div>
      <div class="col"><div class="card p-3">Teknik & Bisnis Sepeda Motor</div></div>
      <div class="col"><div class="card p-3">Teknik Elektronika Industri</div></div>
      <div class="col"><div class="card p-3">Teknik Audio Video</div></div>
    </div>
  </section>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
<div class="container">
  <a class="navbar-brand fw-bold" href="#">SMKN Contoh</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
      <li class="nav-item"><a class="nav-link active" href="profile.php">Profil</a></li>
      <li class="nav-item"><a class="nav-link" href="fasilitas.html">Fasilitas</a></li>
      <li class="nav-item"><a class="nav-link" href="kontak.html">Kontak</a></li>
    </ul>
  </div>
</div>
</nav>

<!-- HERO -->
<section class="py-5 text-center mt-5">
<div class="container animate__animated animate__fadeInDown">
  <h1 class="fw-bold display-5">Profil Sekolah</h1>
  <p class="lead">Menyiapkan SDM terampil, berkarakter, dan berdaya saing tinggi berlandaskan IMTAQ dan IPTEK.</p>
</div>
</section>

<!-- FORM PENDAFTARAN -->
<section class="container py-5">
<h2 class="text-center mb-4"><i class="fa-solid fa-pen-to-square"></i> Form Pendaftaran Siswa Baru</h2>

<?php
if ($success) {
    echo "<div class='alert alert-success text-center'>$success</div>";
}
if ($error) {
    echo "<div class='alert alert-danger text-center'>$error</div>";
}
?>

<form id="formDaftar" class="card p-4 mx-auto animate__animated animate__fadeInUp" 
      style="max-width:600px;" action="" method="POST">
  <div class="mb-3">
    <label for="nama" class="form-label">Nama Lengkap</label>
    <input type="text" id="nama" name="nama_lengkap" class="form-control" placeholder="Masukkan nama Anda" required>
  </div>
  <div class="mb-3">
    <label for="email" class="form-label">Email Aktif</label>
    <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan email" required>
  </div>
  <div class="mb-3">
    <label for="jurusan" class="form-label">Pilih Jurusan</label>
    <select id="jurusan" name="jurusan_pilihan" class="form-select" required>
      <option value="">-- Pilih Program Keahlian --</option>
       <option>Teknik Komputer dan Jaringan</option>
      <option>Teknik Pemesinan</option>
      <option>Teknik Pengelasan</option>
      <option>Teknik Kendaraan Ringan</option>
      <option>Desain Permodelan & Informasi Bangunan</option>
      <option>Teknik Audio Video</option>
      <option>Teknik Elektronika Industri</option>
      <option>Teknik Instalasi Tenaga Listrik</option>
      <option>Teknik & Bisnis Sepeda Motor</option>
    </select>
  </div>
  <button type="submit" class="btn btn-primary w-100">
    <i class="fa-solid fa-paper-plane"></i> Daftar
  </button>
</form>
</section>

<!-- FOOTER -->
<footer class="text-center py-4 mt-5">
<p>© 2025 SMKN Contoh | Dibuat dengan ❤️ Bootstrap & JS | All Rights Reserved</p>
</footer>

<!-- Scroll Top Button -->
<button id="scrollTopBtn" onclick="scrollToTop()"><i class="fa-solid fa-arrow-up"></i></button>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Navbar shrink saat scroll
window.addEventListener('scroll', function () {
  const nav = document.querySelector('.navbar');
  nav.classList.toggle('shrink', window.scrollY > 50);

  const btn = document.getElementById('scrollTopBtn');
  btn.style.display = (window.scrollY > 300) ? 'block' : 'none';
});

// Scroll ke atas
function scrollToTop() {
  window.scrollTo({top: 0, behavior: 'smooth'});
}

// SweetAlert saat submit
$('#formDaftar').on('submit', function(e){
  // Hanya tampilkan alert, form tetap submit ke PHP
  e.preventDefault();
  const nama = $('#nama').val().trim();
  if(nama !== '') {
    Swal.fire({
      icon: 'success',
      title: 'Pendaftaran Terkirim!',
      text: `Terima kasih, ${nama}`,
      confirmButtonColor: '#8B0000'
    }).then(() => {
      this.submit(); // submit form setelah SweetAlert
    });
  }
});
</script>
</body>
</html>
