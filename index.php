<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pribadi - Ibnu</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Ibnu</a>

            <!-- Tombol hamburger (HP) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="karyaku.php">Karyaku</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="hubungi.php">Hubungi</a></li>
                    <li class="nav-item"><a class="nav-link" href="sosmed.php">Sosmed</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- PROFIL -->
    <div class="container mt-5" id="profil">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow text-center">
                    <div class="card-body">

                        <img src="https://cdn-icons-png.flaticon.com/512/4794/4794936.png"
                             width="150"
                             class="rounded-circle mb-3"
                             alt="Foto Profil">

                        <h3>Ibnu</h3>
                        <p class="text-muted">Siswa MTsN 1 Banjarnegara</p>

                        <hr>

                        <p><strong>Kelas:</strong> 8</p>
                        <p><strong>Ekstrakurikuler:</strong> Coding Website</p>
                        <p><strong>Hobi:</strong> Ngoding & Teknologi</p>

                        <p class="mt-3">
                            Saya sedang belajar membuat website menggunakan
                            HTML, CSS, dan Bootstrap.
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
