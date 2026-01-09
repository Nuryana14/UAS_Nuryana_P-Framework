<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSB SMK Nuryana</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-pink: #db2777;    /* Pink Gelap Dominan */
            --accent-pink: #f472b6;     /* Pink Cerah Aksen */
            --soft-pink-bg: #fff1f2;    /* Background Pink Sangat Muda */
            --dark-rose: #831843;       /* Warna Teks Gelap Rose */
        }

        body {
            background-color: #ffffff;
            font-family: 'Inter', sans-serif;
            color: #4c0519;
        }

        /* NAVBAR */
        .navbar {
            background-color: var(--primary-pink) !important;
            padding: 15px 0;
            border-bottom: 3px solid var(--accent-pink);
        }
        .navbar-brand {
            font-size: 1.5rem;
            letter-spacing: -0.5px;
            color: white !important;
        }
        .navbar-brand span {
            color: #ffd1dc; /* Pink Pastel untuk kontras */
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(135deg, #be185d 0%, #db2777 100%);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        
        /* Efek dekorasi di hero (lingkaran samar pink) */
        .hero::after {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: #fbcfe8;
            filter: blur(100px);
            opacity: 0.3;
        }

        .hero h1 {
            font-weight: 800;
            font-size: 3.5rem;
            margin-bottom: 1rem;
            letter-spacing: -1px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .hero h4 {
            color: #fbcfe8;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .hero p.lead {
            font-size: 1.2rem;
            color: #ffe4e6;
            max-width: 700px;
            margin: 0 auto 2.5rem;
        }

        /* BUTTONS */
        .btn-light {
            background: #ffffff;
            border: none;
            color: var(--primary-pink);
            font-weight: 700;
            padding: 12px 30px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-light:hover {
            background: #ffe4e6;
            color: var(--dark-rose);
            transform: translateY(-3px);
        }
        
        .btn-outline-light {
            border: 2px solid rgba(255,255,255,0.4);
            font-weight: 600;
            padding: 10px 30px;
            border-radius: 8px;
        }
        .btn-outline-light:hover {
            border-color: white;
            background: rgba(255,255,255,0.1);
            transform: translateY(-3px);
        }

        /* FITUR SECTION */
        .features-section {
            background-color: var(--soft-pink-bg);
            padding: 80px 0;
        }

        .section-title {
            font-weight: 800;
            font-size: 2.2rem;
            color: var(--dark-rose);
            margin-bottom: 10px;
        }

        .card-feature {
            border: none;
            border-radius: 20px;
            padding: 40px 30px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(157, 23, 77, 0.05);
            transition: all 0.4s ease;
            height: 100%;
        }

        .card-feature:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(157, 23, 77, 0.1);
            background: linear-gradient(to bottom, #ffffff, #fff1f2);
        }

        .feature-icon {
            font-size: 50px;
            display: inline-block;
            margin-bottom: 20px;
            filter: drop-shadow(0 5px 10px rgba(157, 23, 77, 0.1));
        }

        .card-feature h5 {
            font-weight: 700;
            color: var(--primary-pink);
            margin-bottom: 15px;
        }

        /* FOOTER */
        footer {
            background-color: var(--dark-rose) !important;
            padding: 40px 0;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .footer-text {
            color: #fbcfe8;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">PSB <span>SMK</span> Nuryana</a>
        <div class="ms-auto">
            <a href="/login" class="btn btn-link text-white text-decoration-none fw-semibold me-3">Login</a>
            <a href="/register" class="btn btn-light btn-sm px-4 shadow-sm">Daftar</a>
        </div>
    </div>
</nav>

<section class="hero text-center">
    <div class="container">
        <h4>SMK Nuryana Tahun Ajaran 2026</h4>
        <h1>Penerimaan Siswa Baru</h1>
        <p class="lead">
            Daftar sekolah secara online dengan mudah, cepat, dan transparan melalui sistem terpadu kami.
        </p>

        <div class="d-flex justify-content-center gap-3">
            <a href="/register" class="btn btn-light btn-lg">
                Daftar Sekarang
            </a>
            <a href="/login" class="btn btn-outline-light btn-lg">
                Login Akun
            </a>
        </div>
    </div>
</section>

<section class="features-section">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h3 class="section-title">Fitur Sistem PSB</h3>
                <p class="text-muted fs-5">Seluruh rangkaian pendaftaran kini dalam genggaman Anda</p>
            </div>
        </div>

        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="card card-feature">
                    <div class="feature-icon">📝</div>
                    <h5>Pendaftaran Online</h5>
                    <p class="text-muted">
                        Isi formulir pendaftaran secara mandiri kapan saja tanpa harus datang ke lokasi sekolah.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-feature">
                    <div class="feature-icon">📁</div>
                    <h5>Upload Berkas</h5>
                    <p class="text-muted">
                        Proses digitalisasi dokumen ijazah, rapor, dan syarat lainnya cukup melalui unggahan berkas.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-feature">
                    <div class="feature-icon">✅</div>
                    <h5>Pengumuman</h5>
                    <p class="text-muted">
                        Pantau status verifikasi dan hasil seleksi akhir secara realtime melalui dashboard pendaftar.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="text-white text-center">
    <div class="container">
        <p class="m-0 footer-text">
            © 2026 <strong>PSB SMK Nuryana</strong> | Sistem Penerimaan Siswa Baru Terpadu
        </p>
    </div>
</footer>

</body>
</html>