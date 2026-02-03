<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Karyaku - Ibnu</title>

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
                    <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link active" href="karyaku.php">Karyaku</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="hubungi.php">Hubungi</a></li>
                    <li class="nav-item"><a class="nav-link" href="sosmed.php">Sosmed</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- JUDUL KARYAKU -->
    <div class="container my-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Karyaku</h2>
            <p class="text-muted">Daftar projek dan hasil belajar saya</p>
        </div>

        <!-- DAFTAR KARYA / PROJEK -->
        <div class="row g-4">

            <!-- KARYA 1 -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Website Profil Pribadi</h5>
                        <p class="card-text">
                            Website sederhana berisi profil, galeri, dan karyaku
                            yang dibuat menggunakan HTML, CSS, dan Bootstrap.
                        </p>
                    </div>
                    <div class="card-footer text-center">
                        <span class="badge bg-primary">HTML</span>
                        <span class="badge bg-success">CSS</span>
                        <span class="badge bg-info text-dark">Bootstrap</span>
                    </div>
                </div>
            </div>

            <!-- KARYA 2 -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Halaman Galeri</h5>
                        <p class="card-text">
                            Halaman galeri untuk menampilkan dokumentasi kegiatan
                            dan hasil belajar dengan layout grid Bootstrap.
                        </p>
                    </div>
                    <div class="card-footer text-center">
                        <span class="badge bg-primary">HTML</span>
                        <span class="badge bg-info text-dark">Bootstrap</span>
                    </div>
                </div>
            </div>

            <!-- KARYA 3 -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Latihan Navbar</h5>
                        <p class="card-text">
                            Membuat navbar responsif dengan menu dan fitur
                            sticky agar tetap tampil saat halaman di-scroll.
                        </p>
                    </div>
                    <div class="card-footer text-center">
                        <span class="badge bg-primary">HTML</span>
                        <span class="badge bg-info text-dark">Bootstrap</span>
                    </div>
                </div>
            </div>

            <!-- KARYA 4 -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Latihan Card Bootstrap</h5>
                        <p class="card-text">
                            Membuat tampilan card untuk menampilkan konten
                            seperti profil, galeri, dan projek.
                        </p>
                    </div>
                    <div class="card-footer text-center">
                        <span class="badge bg-info text-dark">Bootstrap</span>
                    </div>
                </div>
            </div>

            <!-- KARYA 5 -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Latihan Layout Grid</h5>
                        <p class="card-text">
                            Mengatur tata letak halaman menggunakan sistem grid
                            Bootstrap agar rapi dan responsif.
                        </p>
                    </div>
                    <div class="card-footer text-center">
                        <span class="badge bg-primary">HTML</span>
                        <span class="badge bg-info text-dark">Bootstrap</span>
                    </div>
                </div>
            </div>

            <!-- KARYA 6 -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Belajar Mandiri Coding</h5>
                        <p class="card-text">
                            Kumpulan latihan dan eksperimen coding yang saya
                            kerjakan secara mandiri di rumah.
                        </p>
                    </div>
                    <div class="card-footer text-center">
                        <span class="badge bg-secondary">Learning</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
