<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | PSB SMK Nuryana</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palette Warna Pink Modern */
            --primary-pink: #db2777;    /* Pink cerah (Deep Pink) */
            --soft-pink: #fdf2f8;       /* Background pink sangat muda */
            --accent-rose: #f472b6;     /* Aksen pink lembut */
            --dark-pink: #831843;       /* Warna teks/hover gelap */
        }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--soft-pink);
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR - Menggunakan Gradient Pink */
        .topbar {
            background: linear-gradient(135deg, #db2777 0%, #be185d 100%);
            padding: 14px 0;
            box-shadow: 0 4px 12px rgba(219, 39, 119, 0.2);
            border-bottom: 3px solid var(--accent-rose);
        }

        .app-title {
            font-weight: 700;
            font-size: 20px;
            color: #ffffff;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .app-title span {
            color: #ffd1dc; /* Pink pastel untuk teks highlight */
        }

        .content-wrapper {
            flex: 1;
        }

        /* Tombol Logout - Disesuaikan agar matching */
        .btn-logout {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.4);
            font-size: 13px;
            padding: 6px 16px;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background-color: #ffffff;
            border-color: #ffffff;
            color: var(--primary-pink);
        }

        /* Footer - Minimalis dengan nuansa pink muda */
        footer {
            background: #ffffff;
            border-top: 1px solid #f9a8d4;
            color: #9d174d;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="app-title">
            PSB <span>SMK</span> Nuryana
        </div>

        <form action="/logout" method="POST" class="m-0">
            @csrf
            <button class="btn btn-logout fw-semibold">
                Logout
            </button>
        </form>
    </div>
</div>

<div class="content-wrapper">
    <div class="container my-4">
        @yield('content')
    </div>
</div>

<footer class="text-center py-3">
    © 2026 PSB SMK Nuryana
</footer>

</body>
</html>