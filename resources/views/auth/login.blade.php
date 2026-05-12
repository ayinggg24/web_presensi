<!DOCTYPE html>
<html>
<head>
    <title>Login - Presensi App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            background: linear-gradient(135deg, #e8f5e9, #f1f8e9);
            min-height: 100vh; display: flex;
            align-items: center; justify-content: center;
        }
        .login-card {
            background: white; border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.07);
            padding: 2rem; width: 100%; max-width: 420px;
        }
        .logo-wrap {
    width: 80px; height: 80px;
    background: transparent;
    display: flex;
    align-items: center; justify-content: center; margin: 0 auto 4px;
}
.logo-wrap img { width: 80px; height: 80px; object-fit: contain; }
        }
        .logo-wrap img { width: 34px; height: 34px; filter: brightness(0) invert(1); }
        .form-label { font-size: 13px; font-weight: 600; color: #2e7d32; }
        .form-control {
            border-radius: 10px; border: 1.5px solid #c8e6c9;
            padding: 10px 14px; transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #43a047;
            box-shadow: 0 0 0 3px rgba(67,160,71,0.15);
        }
        .btn-login {
            background: linear-gradient(135deg, #2e7d32, #43a047);
            border: none; border-radius: 10px;
            padding: 11px; font-weight: 600;
            width: 100%; transition: all 0.2s;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(46,125,50,0.3);
        }
        .pw-toggle {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: #888; padding: 0; line-height: 1;


        }

            /* Matikan icon mata bawaan browser */
input[type="password"]::-ms-reveal,
input[type="password"]::-ms-clear,
input[type="password"]::-webkit-contacts-auto-fill-button,
input[type="password"]::-webkit-credentials-auto-fill-button {
    display: none !important;
    visibility: hidden;
    pointer-events: none;
}
body {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

body::before {
    content: '';
    position: fixed;
    inset: 0;
    background: url("{{ asset('assets/img/bg.jpg') }}") center center / cover no-repeat;
    filter: blur(6px);
    transform: scale(1.05); /* cegah tepi putih saat blur */
    z-index: 0;
}

body::after {
    content: '';
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.35); /* overlay gelap biar login card tetap terbaca */
    z-index: 1;
}.container {
    position: relative;
    z-index: 2;
}
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex flex-column align-items-center">

        {{-- Logo & judul --}}
        <div class="login-card">


    <div class="text-center mb-4">
        <img src="{{ asset('assets/img/logo.png') }}" alt="Logo"
             style="width:90px; object-fit:contain; margin-bottom:8px;">
        <h5 class="fw-bold mb-0" style="color:#1b5e20;">Presensi App</h5>
        <p class="text-muted mb-0" style="font-size:13px;">Masuk untuk melanjutkan</p>
    </div>




            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Username / Email --}}
                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-person me-1"></i>Email
                    </label>
                    <input type="text"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="Masukkan username atau email"
                           autofocus required>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-lock me-1"></i>Password
                    </label>
                    <div class="position-relative">
                        <input type="password"
                               id="pwInput"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password"
                               required>
                        <button type="button" class="pw-toggle" onclick="togglePw()">
                            <i class="bi bi-eye" id="eyeIcon" style="font-size:18px;"></i>
                        </button>
                    </div>
                </div>

                {{-- Tombol login --}}
                <button type="submit" class="btn btn-login btn-primary text-white">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                </button>
            </form>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePw() {
    const inp = document.getElementById('pwInput');
    const ico = document.getElementById('eyeIcon');
    if (inp.type === 'password') {
        inp.type = 'text';
        ico.className = 'bi bi-eye-slash';
    } else {
        inp.type = 'password';
        ico.className = 'bi bi-eye';
    }

}
</script>
</body>
</html>
