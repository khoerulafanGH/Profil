<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - Ibnu</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- NAVBAR (SELALU IKUT) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">Ibnu</a>

            <!-- Tombol hamburger -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="profil.php">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="karyaku.php">Karyaku</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="hubungi.php">Hubungi</a></li>
                    <li class="nav-item"><a class="nav-link" href="sosmed.php">Sosmed</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HALAMAN PROFIL -->
    <div class="container my-5" id="profil">
        <div class="row align-items-center">

            <!-- FOTO PROFIL -->
            <div class="col-md-4 text-center mb-4">
                <img src="https://cdn-icons-png.flaticon.com/512/4794/4794936.png"
                     class="rounded-circle img-fluid"
                     width="200"
                     alt="Foto Profil">
            </div>

            <!-- DESKRIPSI DIRI -->
            <div class="col-md-8">
                <h2 class="mb-3">Tentang Saya</h2>
                <p>
                    Halo, nama saya <strong>Ibnu</strong>. Saya adalah siswa
                    <strong>MTsN 1 Banjarnegara</strong> kelas <strong>8</strong>.
                    Saat ini saya mengikuti ekstrakurikuler
                    <strong>Coding Website</strong>.
                </p>
                <p>
                    Saya tertarik mempelajari dunia teknologi, khususnya
                    pembuatan website menggunakan
                    <strong>HTML, CSS, dan Bootstrap</strong>.
                    Halaman ini saya buat sebagai latihan dan media belajar.
                </p>

                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Sekolah:</strong> MTsN 1 Banjarnegara</li>
                    <li class="list-group-item"><strong>Kelas:</strong> 8</li>
                    <li class="list-group-item"><strong>Hobi:</strong> Ngoding & Teknologi</li>
                    <li class="list-group-item"><strong>Cita-cita:</strong> Programmer</li>
                </ul>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
