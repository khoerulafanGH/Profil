<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sosial Media - Ibnu</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- NAVBAR (TETAP ADA) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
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
                    <li class="nav-item"><a class="nav-link" href="karyaku.php">Karyaku</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="hubungi.php">Hubungi</a></li>
                    <li class="nav-item"><a class="nav-link active" href="sosmed.php">Sosmed</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HALAMAN SOSMED -->
    <div class="container my-5">
        <h2 class="text-center mb-4">Sosial Media Saya</h2>
        <p class="text-center text-muted mb-5">
            Ikuti saya di media sosial berikut
        </p>

        <div class="row justify-content-center">

            <!-- INSTAGRAM -->
            <div class="col-md-3 mb-4">
                <div class="card shadow text-center h-100">
                    <div class="card-body">
                        <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png"
                             width="60" class="mb-3" alt="Instagram">
                        <h5>Instagram</h5>
                        <p class="text-muted">@ibnu_</p>
                        <a href="#" class="btn btn-danger btn-sm">Kunjungi</a>
                    </div>
                </div>
            </div>

            <!-- WHATSAPP -->
            <div class="col-md-3 mb-4">
                <div class="card shadow text-center h-100">
                    <div class="card-body">
                        <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png"
                             width="60" class="mb-3" alt="WhatsApp">
                        <h5>WhatsApp</h5>
                        <p class="text-muted">08xxxxxxxxxx</p>
                        <a href="#" class="btn btn-success btn-sm">Chat</a>
                    </div>
                </div>
            </div>

            <!-- GITHUB -->
            <div class="col-md-3 mb-4">
                <div class="card shadow text-center h-100">
                    <div class="card-body">
                        <img src="https://cdn-icons-png.flaticon.com/512/733/733553.png"
                             width="60" class="mb-3" alt="GitHub">
                        <h5>GitHub</h5>
                        <p class="text-muted">ibnu</p>
                        <a href="#" class="btn btn-dark btn-sm">Lihat</a>
                    </div>
                </div>
            </div>

            <!-- EMAIL -->
            <div class="col-md-3 mb-4">
                <div class="card shadow text-center h-100">
                    <div class="card-body">
                        <img src="https://cdn-icons-png.flaticon.com/512/732/732200.png"
                             width="60" class="mb-3" alt="Email">
                        <h5>Email</h5>
                        <p class="text-muted">ibnu@email.com</p>
                        <a href="#" class="btn btn-primary btn-sm">Kirim</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
