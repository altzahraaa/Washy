<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Washy Laundry</title>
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
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        /* Latar Belakang Dekoratif */
        .bg-bubbles {
            position: absolute;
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

        .login-card {
            background: white;
            border-radius: 40px;
            box-shadow: 0 25px 50px rgba(30, 58, 138, 0.15);
            width: 100%;
            max-width: 450px;
            padding: 50px;
            border: 1px solid rgba(255,255,255,0.8);
            position: relative;
            z-index: 10;
        }

        .brand-logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--blueberry-dark), var(--blueberry-vibrant));
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
            transform: rotate(-5deg);
        }

        .form-control-custom {
            background: #f0f7ff;
            border: 2px solid transparent;
            border-radius: 15px;
            padding: 12px 20px 12px 45px;
            height: auto;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .form-control-custom:focus {
            background: white;
            border-color: var(--blueberry-vibrant);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.1);
            outline: none;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-custom i {
            position: absolute;
            left: 18px;
            top: 18px;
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
        }

        .btn-blueberry:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(30, 58, 138, 0.3);
            color: white;
        }

        .custom-control-input:checked ~ .custom-control-label::before {
            background-color: var(--blueberry-dark);
            border-color: var(--blueberry-dark);
        }
        .brand-logo {
    width: 90px;
    height: 90px;
    background: white; /* Mengubah bg menjadi putih agar logo washy terlihat jelas */
    border-radius: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 10px 25px rgba(30, 58, 138, 0.2);
    transform: rotate(-5deg);
    overflow: hidden; /* Memastikan gambar tidak keluar batas */
    border: 3px solid var(--blueberry-soft);
    transition: transform 0.3s ease;
}

.brand-logo:hover {
    transform: rotate(0deg) scale(1.1);
}

.logo-img {
    width: 80%; /* Ukuran gambar di dalam kotak */
    height: auto;
    object-fit: contain;
    /* Memberikan sedikit filter agar warna logo lebih 'pop' jika perlu */
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
}
    </style>
</head>
<body>

    <div class="bg-bubbles">
        <div class="bubble" style="width: 80px; height: 80px; left: 10%; animation-duration: 8s;"></div>
        <div class="bubble" style="width: 120px; height: 120px; left: 20%; animation-duration: 12s; animation-delay: 2s;"></div>
        <div class="bubble" style="width: 60px; height: 60px; left: 70%; animation-duration: 10s; animation-delay: 4s;"></div>
        <div class="bubble" style="width: 100px; height: 100px; left: 85%; animation-duration: 15s; animation-delay: 1s;"></div>
    </div>

    <div class="login-card text-center shadow-lg">
    <div class="brand-logo">
        <img src="{{ asset('vendor/adminlte/dist/img/washy.png') }}" alt="Blueberry Logo" class="logo-img">
    </div>

        <h3 class="font-weight-bold text-dark mb-1">Welcome Back!</h3>
        <p class="text-muted small mb-4">Washy Laundry - Fresh & Clean</p>

        @if (session('status'))
            <div class="alert alert-success small py-2 mb-4" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="text-left">
            @csrf

            <div class="input-group-custom">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" class="form-control form-control-custom @error('email') is-invalid @enderror"
                    placeholder="Email Address" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span class="invalid-feedback d-block ml-1 mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="input-group-custom">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" class="form-control form-control-custom @error('password') is-invalid @enderror"
                    placeholder="Password" required>
                @error('password')
                    <span class="invalid-feedback d-block ml-1 mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4 px-1">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="remember_me" name="remember">
                    <label class="custom-control-label small text-muted" for="remember_me">Ingat Saya</label>
                </div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small font-weight-bold text-primary">Lupa Password?</a>
                @endif
            </div>

            <button type="submit" class="btn btn-blueberry btn-block">
                MASUK SEKARANG <i class="fas fa-arrow-right ml-2"></i>
            </button>

            <div class="mt-4 text-center">
                <p class="small text-muted">Belum jadi member?
                    <a href="{{ route('register') }}" class="text-primary font-weight-bold">Daftar Gratis</a>
                </p>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
