<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Password Baru | Washy Laundry</title>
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

        /* Latar Belakang Gelembung */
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
            padding: 40px 50px;
            position: relative;
            z-index: 10;
        }

        .brand-logo {
            width: 80px; height: 80px;
            background: white;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 10px 25px rgba(30, 58, 138, 0.15);
            transform: rotate(-5deg);
            border: 2px solid var(--blueberry-soft);
        }

        .logo-img { width: 75%; height: auto; object-fit: contain; }

        .form-control-custom {
            background: #f0f7ff;
            border: 2px solid transparent;
            border-radius: 15px;
            padding: 10px 20px 10px 45px;
            height: auto;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .form-control-custom:focus {
            background: white;
            border-color: var(--blueberry-vibrant);
            box-shadow: none;
            outline: none;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 15px;
        }

        .input-group-custom i {
            position: absolute;
            left: 18px; top: 15px;
            color: var(--blueberry-vibrant);
            z-index: 5;
        }

        .btn-blueberry {
            background: linear-gradient(135deg, var(--blueberry-dark), var(--blueberry-vibrant));
            border: none;
            border-radius: 15px;
            padding: 12px;
            font-weight: 700;
            color: white;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-blueberry:hover {
            transform: translateY(-2px);
            color: white;
        }

        .invalid-feedback { font-size: 0.75rem; font-weight: 600; margin-left: 5px; }
    </style>
</head>
<body>

    <div class="bg-bubbles">
        <div class="bubble" style="width: 80px; height: 80px; left: 10%; animation-duration: 8s;"></div>
        <div class="bubble" style="width: 120px; height: 120px; left: 80%; animation-duration: 12s;"></div>
    </div>

    <div class="login-card text-center">
        <div class="brand-logo">
            <img src="{{ asset('vendor/adminlte/dist/img/washy.png') }}" alt="Logo" class="logo-img">
        </div>

        <h4 class="font-weight-bold text-dark mb-1">Set Password Baru</h4>
        <p class="text-muted small mb-4">Gunakan kombinasi password yang kuat.</p>

        <form method="POST" action="{{ route('password.store') }}" class="text-left">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="input-group-custom">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" class="form-control form-control-custom @error('email') is-invalid @enderror"
                    placeholder="Email" value="{{ old('email', $request->email) }}" required readonly>
                @error('email')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>

            <div class="input-group-custom">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" class="form-control form-control-custom @error('password') is-invalid @enderror"
                    placeholder="Password Baru" required autofocus>
                @error('password')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>

            <div class="input-group-custom">
                <i class="fas fa-check-circle"></i>
                <input type="password" name="password_confirmation" class="form-control form-control-custom"
                    placeholder="Ulangi Password" required>
            </div>

            <button type="submit" class="btn btn-blueberry btn-block">
                PERBARUI PASSWORD <i class="fas fa-save ml-2"></i>
            </button>
        </form>
    </div>

</body>
</html>
