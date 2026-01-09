<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | PSB SMK NURYANA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Montserrat:wght@800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-pink: #db2777;
            --accent-pink: #f472b6;
            --deep-rose: #831843;
            --glass-pink: rgba(255, 255, 255, 0.07);
        }

        body {
            /* Background yang selaras dengan login (Deep Berry Gradient) */
            background: radial-gradient(circle at top right, #831843, #4c0519);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 40px 0;
        }

        /* Dekorasi Glow Lembut */
        .glow-circle {
            position: absolute;
            width: 400px;
            height: 400px;
            background: var(--accent-pink);
            filter: blur(180px);
            border-radius: 50%;
            z-index: -1;
            opacity: 0.2;
        }

        .register-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
            z-index: 10;
        }

        /* NAMA SEKOLAH */
        .school-name {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 1.8rem;
            text-align: center;
            margin-bottom: 25px;
            background: linear-gradient(to right, #ffffff, #f9a8d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 2px;
            text-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .card-register {
            background: var(--glass-pink);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 28px;
            padding: 40px 35px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
        }

        .register-header h2 {
            color: #fff1f2;
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 8px;
        }

        .register-header p {
            color: #fbcfe8;
            font-size: 0.85rem;
            margin-bottom: 30px;
            opacity: 0.8;
        }

        .form-label {
            color: #f9a8d4;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .form-control {
            background: rgba(76, 5, 25, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 12px 18px;
            color: #ffffff;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(76, 5, 25, 0.6);
            border-color: var(--accent-pink);
            box-shadow: 0 0 0 5px rgba(244, 114, 182, 0.2);
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.3);
            font-size: 0.9rem;
        }

        .btn-daftar {
            background: linear-gradient(135deg, #db2777 0%, #be185d 100%);
            border: none;
            border-radius: 14px;
            padding: 14px;
            font-weight: 700;
            color: white;
            width: 100%;
            margin-top: 10px;
            transition: all 0.4s;
            box-shadow: 0 10px 20px -5px rgba(219, 39, 119, 0.4);
        }

        .btn-daftar:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px -5px rgba(219, 39, 119, 0.6);
            filter: brightness(1.1);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #fbcfe8;
            font-size: 0.85rem;
        }

        .login-link a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 700;
            border-bottom: 2px solid var(--accent-pink);
            padding-bottom: 2px;
        }

        .login-link a:hover {
            color: var(--accent-pink);
        }
    </style>
</head>
<body>

<div class="glow-circle" style="top: -100px; left: -100px;"></div>
<div class="glow-circle" style="bottom: -150px; right: -100px; background: #be185d;"></div>

<div class="register-container">
    <div class="school-name">
        SMK NURYANA
    </div>

    <div class="card-register">
        <div class="register-header text-center">
            <h2>Buat Akun Baru</h2>
            <p>Lengkapi data untuk mulai mendaftar</p>
        </div>

        <form method="POST" action="/register">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Nama sesuai ijazah" required value="{{ old('name') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Email Aktif</label>
                <input type="email" name="email" class="form-control" placeholder="contoh@gmail.com" required value="{{ old('email') }}">
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
            </div>

            <button type="submit" class="btn btn-daftar">
                Daftar Sekarang
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="/login">Login di sini</a>
        </div>
    </div>
</div>

</body>
</html>