<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Washy Laundry</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        :root {
            --blueberry-dark: #1e3a8a;
            --blueberry-vibrant: #3b82f6;
            --blueberry-soft: #eff6ff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--blueberry-soft);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 40px 0;
        }

        /* Latar Belakang Dekoratif */
        .bg-bubbles {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        .bubble {
            position: absolute;
            background: var(--blueberry-vibrant);
            opacity: 0.1;
            border-radius: 50%;
            bottom: -100px;
            animation: rise 10s infinite ease-in;
        }

        @keyframes rise {
            0% { transform: translateY(0) scale(1); opacity: 0.1; }
            100% { transform: translateY(-1000px) scale(1.5); opacity: 0; }
        }

        .register-card {
            background: white;
            border-radius: 40px;
            box-shadow: 0 25px 50px rgba(30, 58, 138, 0.15);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            border: 1px solid rgba(255,255,255,0.8);
            position: relative;
            z-index: 10;
        }

        .brand-logo {
            width: 65px;
            height: 65px;
            background: linear-gradient(135deg, var(--blueberry-dark), var(--blueberry-vibrant));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 8px 15px rgba(59, 130, 246, 0.2);
            transform: rotate(5deg);
        }

        .form-control-custom {
            background: #f0f7ff;
            border: 2px solid transparent;
            border-radius: 15px;
            padding: 12px 20px 12px 45px;
            height: auto;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .form-control-custom:focus {
            background: white;
            border-color: var(--blueberry-vibrant);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.1);
            outline: none;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 18px;
        }

        .input-group-custom i {
            position: absolute;
            left: 18px;
            top: 16px;
            color: var(--blueberry-vibrant);
            z-index: 5;
        }

        .btn-blueberry {
            background: linear-gradient(135deg, var(--blueberry-dark), var(--blueberry-vibrant));
            border: none;
            border-radius: 15px;
            padding: 14px;
            font-weight: 700;
            color: white;
            letter-spacing: 1px;
            transition: all 0.3s;
            box-shadow: 0 8px 20px rgba(30, 58, 138, 0.2);
            margin-top: 10px;
        }

        .btn-blueberry:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(30, 58, 138, 0.3);
            color: white;
        }

        label {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--blueberry-dark);
            margin-left: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .brand-logo {
    width: 85px;
    height: 85px;
    background: white; /* Latar putih agar logo washy kontras */
    border-radius: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 10px 20px rgba(30, 58, 138, 0.15);
    transform: rotate(5deg); /* Miring ke kanan untuk Register, beda dengan Login (Variasi) */
    border: 2px solid var(--blueberry-soft);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.brand-logo:hover {
    transform: rotate(0deg) scale(1.1);
}

.logo-img {
    width: 75%; /* Sesuaikan ukuran logo washy di dalam kotak */
    height: auto;
    object-fit: contain;
}
    </style>
</head>
<body>

    <div class="bg-bubbles">
        <div class="bubble" style="width: 80px; height: 80px; left: 5%; animation-duration: 8s;"></div>
        <div class="bubble" style="width: 120px; height: 120px; left: 15%; animation-duration: 12s; animation-delay: 2s;"></div>
        <div class="bubble" style="width: 90px; height: 90px; left: 75%; animation-duration: 10s; animation-delay: 4s;"></div>
        <div class="bubble" style="width: 50px; height: 50px; left: 90%; animation-duration: 15s; animation-delay: 1s;"></div>
    </div>

    <div class="register-card text-center">
    <div class="brand-logo shadow-sm">
        <img src="{{ asset('vendor/adminlte/dist/img/washy.png') }}" alt="Blueberry Logo" class="logo-img">
    </div>

        <h3 class="font-weight-bold text-dark mb-1">Register </h3>
        <p class="text-muted small mb-4">Dapatkan poin melimpah setiap kali cuci!</p>

        <form method="POST" action="{{ route('register') }}" class="text-left">
            @csrf

            <div class="input-group-custom">
                <label for="name">Nama Lengkap</label>
                <i class="fas fa-user" style="top: 38px;"></i>
                <input type="text" name="name" id="name" class="form-control form-control-custom @error('name') is-invalid @enderror"
                    placeholder="Masukkan nama Anda" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <span class="invalid-feedback d-block mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="input-group-custom">
                <label for="email">Email</label>
                <i class="fas fa-envelope" style="top: 38px;"></i>
                <input type="email" name="email" id="email" class="form-control form-control-custom @error('email') is-invalid @enderror"
                    placeholder="nama@example.com" value="{{ old('email') }}" required>
                @error('email')
                    <span class="invalid-feedback d-block mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="input-group-custom">
                        <label for="password">Password</label>
                        <i class="fas fa-lock" style="top: 38px;"></i>
                        <input type="password" name="password" id="password" class="form-control form-control-custom @error('password') is-invalid @enderror"
                            placeholder="••••••••" required>
                        @error('password')
                            <span class="invalid-feedback d-block mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group-custom">
                        <label for="password_confirmation">Konfirmasi</label>
                        <i class="fas fa-shield-alt" style="top: 38px;"></i>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-custom"
                            placeholder="••••••••" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-blueberry btn-block shadow">
                DAFTAR SEKARANG 🫐
            </button>

            <div class="mt-4 text-center">
                <p class="small text-muted">Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-primary font-weight-bold">Masuk di sini</a>
                </p>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
