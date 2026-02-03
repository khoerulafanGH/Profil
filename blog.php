<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Blog - Ibnu</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- NAVBAR (TETAP ADA) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">Ibnu</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="karyaku.php">Karyaku</a></li>
                    <li class="nav-item"><a class="nav-link active" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="hubungi.php">Hubungi</a></li>
                    <li class="nav-item"><a class="nav-link" href="sosmed.php">Sosmed</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HALAMAN BLOG -->
    <div class="container my-5">
        <h2 class="text-center mb-4">Blog Saya</h2>
        <p class="text-center text-muted mb-5">
            Catatan dan pengalaman saya belajar coding & teknologi
        </p>

        <div class="row">

            <!-- ARTIKEL 1 -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="https://cdn-icons-png.flaticon.com/512/919/919827.png" class="card-img-top" alt="HTML">
                    <div class="card-body">
                        <h5 class="card-title">Belajar HTML Dasar</h5>
                        <p class="card-text">
                            HTML adalah bahasa dasar untuk membuat struktur website.
                            Saya mulai belajar dari tag dasar seperti html, head, dan body.
                        </p>
                        <a href="#" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                    </div>
                    <div class="card-footer text-muted">
                        Diposting: 2026
                    </div>
                </div>
            </div>

            <!-- ARTIKEL 2 -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="https://cdn-icons-png.flaticon.com/512/919/919826.png" class="card-img-top" alt="CSS">
                    <div class="card-body">
                        <h5 class="card-title">Mengenal CSS</h5>
                        <p class="card-text">
                            CSS digunakan untuk mempercantik tampilan website,
                            seperti warna, font, dan layout halaman.
                        </p>
                        <a href="#" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                    </div>
                    <div class="card-footer text-muted">
                        Diposting: 2026
                    </div>
                </div>
            </div>

            <!-- ARTIKEL 3 -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="https://cdn-icons-png.flaticon.com/512/5968/5968672.png" class="card-img-top" alt="Bootstrap">
                    <div class="card-body">
                        <h5 class="card-title">Belajar Bootstrap</h5>
                        <p class="card-text">
                            Bootstrap membantu membuat website responsif
                            dengan cepat menggunakan class siap pakai.
                        </p>
                        <a href="#" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                    </div>
                    <div class="card-footer text-muted">
                        Diposting: 2026
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
