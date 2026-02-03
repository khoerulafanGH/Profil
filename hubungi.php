<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hubungi Saya - Ibnu</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- NAVBAR (TETAP ADA) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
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
                    <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    <li class="nav-item"><a class="nav-link active" href="hubungi.php">Hubungi</a></li>
                    <li class="nav-item"><a class="nav-link" href="sosmed.php">Sosmed</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HALAMAN HUBUNGI -->
    <div class="container my-5">
        <div class="row">

            <!-- INFO KONTAK -->
            <div class="col-md-5 mb-4">
                <h3>Hubungi Saya</h3>
                <p class="text-muted">
                    Silakan hubungi saya melalui form atau kontak di bawah ini.
                </p>

                <ul class="list-group">
                    <li class="list-group-item">
                        <strong>Nama:</strong> Ibnu
                    </li>
                    <li class="list-group-item">
                        <strong>Sekolah:</strong> MTsN 1 Banjarnegara
                    </li>
                    <li class="list-group-item">
                        <strong>Email:</strong> ibnu@email.com
                    </li>
                    <li class="list-group-item">
                        <strong>WhatsApp:</strong> 08xxxxxxxxxx
                    </li>
                </ul>
            </div>

            <!-- FORM KONTAK -->
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="mb-3">Form Kontak</h4>

                        <form>
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" class="form-control" placeholder="Masukkan nama">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" placeholder="Masukkan email">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pesan</label>
                                <textarea class="form-control" rows="4" placeholder="Tulis pesan"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Kirim Pesan
                            </button>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
