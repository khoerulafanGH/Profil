<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Galeri - Ibnu</title>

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
                    <li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>
                    <li class="nav-item"><a class="nav-link active" href="galeri.php">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="karyaku.php">Karyaku</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="hubungi.php">Hubungi</a></li>
                    <li class="nav-item"><a class="nav-link" href="sosmed.php">Sosmed</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- JUDUL GALERI -->
    <div class="container my-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Galeri Saya</h2>
            <p class="text-muted">Dokumentasi kegiatan & hasil belajar</p>
        </div>

        <!-- GALERI FOTO -->
        <div class="row g-4">

            <!-- FOTO 1 -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <img src="https://via.placeholder.com/400x250"
                         class="card-img-top"
                         alt="Galeri 1">
                    <div class="card-body text-center">
                        <p class="card-text">Belajar Coding Website</p>
                    </div>
                </div>
            </div>

            <!-- FOTO 2 -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <img src="https://via.placeholder.com/400x250"
                         class="card-img-top"
                         alt="Galeri 2">
                    <div class="card-body text-center">
                        <p class="card-text">Latihan HTML & CSS</p>
                    </div>
                </div>
            </div>

            <!-- FOTO 3 -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <img src="https://via.placeholder.com/400x250"
                         class="card-img-top"
                         alt="Galeri 3">
                    <div class="card-body text-center">
                        <p class="card-text">Projek Website Sederhana</p>
                    </div>
                </div>
            </div>

            <!-- FOTO 4 -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <img src="https://via.placeholder.com/400x250"
                         class="card-img-top"
                         alt="Galeri 4">
                    <div class="card-body text-center">
                        <p class="card-text">Belajar Bootstrap</p>
                    </div>
                </div>
            </div>

            <!-- FOTO 5 -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <img src="https://via.placeholder.com/400x250"
                         class="card-img-top"
                         alt="Galeri 5">
                    <div class="card-body text-center">
                        <p class="card-text">Ekstrakurikuler Coding</p>
                    </div>
                </div>
            </div>

            <!-- FOTO 6 -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <img src="https://via.placeholder.com/400x250"
                         class="card-img-top"
                         alt="Galeri 6">
                    <div class="card-body text-center">
                        <p class="card-text">Belajar Mandiri di Rumah</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
