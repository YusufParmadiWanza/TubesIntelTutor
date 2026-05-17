<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Tutor Cerdas</title>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary: #f97316;
            --secondary: #f59e0b;
            --bg-base: #0f172a;
            --bg-card: #1e293b;
            --text-muted: #cbd5e1; /* Lebih terang */
        }

        body {
            font-family: 'Inter', sans-serif; background-color: var(--bg-base);
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            padding: 24px; position: relative; overflow-x: hidden;
            background-image: radial-gradient(circle at 50% 50%, rgba(249, 115, 22, 0.04), transparent 60%);
        }

        .bg-pattern {
            position: fixed; inset: 0; z-index: 0;
            background-image: radial-gradient(rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 24px 24px;
        }

        .register-wrapper {
            position: relative; z-index: 1; width: 100%; max-width: 540px;
            background: var(--bg-card); border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px; overflow: hidden; box-shadow: 0 40px 100px rgba(0,0,0,0.8);
        }

        .register-header {
            padding: 40px 40px 32px; border-bottom: 1px dashed rgba(255,255,255,0.1);
            text-align: center; position: relative; overflow: hidden;
        }
        
        .deco-glow {
            position: absolute; border-radius: 50%; filter: blur(60px); opacity: 0.15;
            width: 200px; height: 200px; background: var(--primary);
            top: -50px; left: 50%; transform: translateX(-50%);
        }

        .register-logo {
            position: relative; z-index: 2; width: 64px; height: 64px;
            background: linear-gradient(135deg, var(--bg-card), var(--bg-base));
            border: 1px solid rgba(249, 115, 22, 0.2); border-radius: 16px; margin: 0 auto 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; color: var(--primary); box-shadow: 0 8px 24px rgba(249, 115, 22, 0.15);
        }
        .register-label {
            position: relative; z-index: 2; font-size: 10px; font-weight: 700; letter-spacing: 2px;
            text-transform: uppercase; color: var(--secondary); margin-bottom: 8px;
        }
        .register-title { position: relative; z-index: 2; font-size: 1.6rem; font-weight: 800; color: white; margin-bottom: 6px; font-family: 'Fira Code', monospace;}
        .register-sub { position: relative; z-index: 2; font-size: 13.5px; color: var(--text-muted); }

        .register-body { padding: 36px 48px; }

        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block; font-size: 11px; font-weight: 600; color: #e2e8f0;
            letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 8px;
            font-family: 'Fira Code', monospace;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
            color: #475569; font-size: 14px; pointer-events: none;
        }
        .form-input {
            width: 100%; padding: 13px 14px 13px 44px;
            background: rgba(15,23,42,0.8); border: 1px solid rgba(255,255,255,0.2);
            border-radius: 12px; color: white; font-size: 14px; font-family: 'Inter', sans-serif;
            transition: all 0.2s; outline: none;
        }
        .form-input::placeholder { color: #94a3b8; }
        .form-input:focus {
            border-color: var(--primary); background: rgba(249,115,22,0.05);
            box-shadow: 0 0 0 3px rgba(249,115,22,0.15);
        }
        .form-input.is-invalid { border-color: #ef4444; }
        .invalid-msg { font-size: 12px; color: #ef4444; margin-top: 6px; }

        .btn-submit {
            width: 100%; padding: 15px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none; border-radius: 12px; color: white; font-size: 15px; font-weight: 700;
            font-family: 'Inter', sans-serif; cursor: pointer; transition: all 0.25s;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            box-shadow: 0 4px 15px rgba(249, 115, 22, 0.2); margin-top: 32px; margin-bottom: 24px;
        }
        .btn-submit:hover { opacity: 0.9; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(249, 115, 22, 0.3); }

        .login-link { text-align: center; font-size: 13.5px; color: var(--text-muted); }
        .login-link a { color: var(--primary); font-weight: 600; text-decoration: none; transition: color 0.2s; }
        .login-link a:hover { color: var(--primary-light); text-decoration: underline; }
        
        @media (max-width: 500px) {
            .register-body { padding: 32px 24px; }
            .register-header { padding: 32px 24px 24px; }
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>

    <div class="register-wrapper">
        <div class="register-header">
            <div class="deco-glow"></div>
            <div class="register-logo"><i class="fas fa-terminal"></i></div>
            <div class="register-label">Tutor Cerdas</div>
            <div class="register-title">Registrasi Akun</div>
            <div class="register-sub">Bergabung untuk mulai perjalanan belajar coding Anda</div>
        </div>

        <div class="register-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-wrap">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="name" class="form-input @error('name') is-invalid @enderror" value="{{ old('name') }}" required autofocus placeholder="Masukkan nama lengkap">
                    </div>
                    @error('name') <div class="invalid-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email Pengguna</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-input @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="email@contoh.com">
                    </div>
                    @error('email') <div class="invalid-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Kata Sandi</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" class="form-input @error('password') is-invalid @enderror" required placeholder="Minimal 8 karakter">
                    </div>
                    @error('password') <div class="invalid-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Sandi</label>
                    <div class="input-wrap">
                        <i class="fas fa-check-double input-icon"></i>
                        <input type="password" name="password_confirmation" class="form-input" required placeholder="Ulangi kata sandi">
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-user-plus"></i> Buat Akun Baru
                </button>

                <div class="login-link">
                    Sudah memiliki akun?&nbsp;
                    <a href="{{ route('login') }}">Masuk ke Dasbor</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
