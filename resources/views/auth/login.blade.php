<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Tutor Cerdas</title>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary: #f97316;
            --secondary: #f59e0b;
            --bg-base: #0f172a;
            --bg-card: #1e293b;
            --border-color: rgba(249, 115, 22, 0.2);
            --text-muted: #cbd5e1; /* Lebih terang */
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-base);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden;
            background-image: radial-gradient(circle at 50% 50%, rgba(249, 115, 22, 0.03), transparent 60%);
        }

        /* BG Matrix Dots */
        .bg-pattern {
            position: fixed; inset: 0; z-index: 0;
            background-image: radial-gradient(rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        .login-wrapper {
            position: relative; z-index: 1;
            display: flex; width: 100%; max-width: 1000px;
            margin: 24px; border-radius: 24px; overflow: hidden;
            box-shadow: 0 40px 100px rgba(0,0,0,0.8);
            border: 1px solid rgba(255,255,255,0.08);
            background: var(--bg-card);
        }

        /* LEFT PANEL */
        .login-left {
            flex: 1;
            background: linear-gradient(145deg, rgba(15,23,42,0.95), rgba(30,41,59,0.95));
            border-right: 1px solid rgba(255,255,255,0.05);
            padding: 60px 48px;
            display: flex; flex-direction: column; justify-content: center;
            position: relative; overflow: hidden;
        }
        
        .deco-glow {
            position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.15;
            width: 300px; height: 300px; background: var(--primary);
            top: -100px; left: -100px;
        }

        .brand-logo-wrap {
            width: 56px; height: 56px; position: relative; z-index: 2;
            background: linear-gradient(135deg, var(--bg-card), var(--bg-base));
            border: 1px solid var(--border-color); border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; color: var(--primary); margin-bottom: 32px;
            box-shadow: 0 8px 24px rgba(249, 115, 22, 0.15);
        }
        
        .brand-label {
            position: relative; z-index: 2;
            font-size: 10px; font-weight: 700; letter-spacing: 2px;
            text-transform: uppercase; color: var(--secondary); margin-bottom: 8px;
        }
        .brand-name {
            position: relative; z-index: 2;
            font-size: 2rem; font-weight: 800; color: white; margin-bottom: 16px; line-height: 1.2;
            font-family: 'Fira Code', monospace;
        }
        .brand-desc { 
            position: relative; z-index: 2;
            font-size: 15px; color: var(--text-muted); line-height: 1.65; margin-bottom: 40px; 
        }

        .feature-list { position: relative; z-index: 2; display: flex; flex-direction: column; gap: 16px; }
        .feature-item { display: flex; align-items: center; gap: 14px; font-size: 14px; color: #cbd5e1; font-weight: 500;}
        .feature-item i {
            width: 32px; height: 32px; background: rgba(249, 115, 22, 0.1);
            border: 1px solid rgba(249, 115, 22, 0.2); border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: var(--primary); font-size: 14px; flex-shrink: 0;
        }

        /* RIGHT PANEL */
        .login-right {
            width: 440px; flex-shrink: 0;
            background: var(--bg-card);
            padding: 56px 48px;
            display: flex; flex-direction: column; justify-content: center;
            position: relative;
        }

        .login-title { font-size: 1.6rem; font-weight: 800; color: white; margin-bottom: 8px; }
        .login-subtitle { font-size: 14px; color: var(--text-muted); margin-bottom: 36px; }

        /* Form */
        .form-group { margin-bottom: 22px; }
        .form-label {
            display: block; font-size: 12px; font-weight: 600;
            color: #e2e8f0; letter-spacing: 0.5px;
            text-transform: uppercase; margin-bottom: 8px;
            font-family: 'Fira Code', monospace;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
            color: #475569; font-size: 14px; pointer-events: none;
        }
        .form-input {
            width: 100%; padding: 14px 14px 14px 44px;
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

        /* Checkbox */
        .checkbox-wrap { display: flex; align-items: center; gap: 10px; margin-bottom: 32px; }
        .custom-checkbox {
            width: 18px; height: 18px; appearance: none;
            background: rgba(15,23,42,0.6); border: 1px solid rgba(255,255,255,0.15);
            border-radius: 6px; cursor: pointer; flex-shrink: 0; position: relative; transition: all 0.2s;
        }
        .custom-checkbox:checked { background: var(--primary); border-color: var(--primary); }
        .custom-checkbox:checked::after {
            content: '\f00c'; font-family: 'Font Awesome 6 Free'; font-weight: 900;
            position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
            color: white; font-size: 10px;
        }
        .checkbox-label { font-size: 13.5px; color: var(--text-muted); cursor: pointer; }

        /* Submit */
        .btn-submit {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none; border-radius: 12px; color: white; font-size: 15px; font-weight: 700;
            font-family: 'Inter', sans-serif; cursor: pointer; transition: all 0.25s;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            box-shadow: 0 4px 15px rgba(249, 115, 22, 0.2); margin-bottom: 24px;
        }
        .btn-submit:hover { opacity: 0.9; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(249, 115, 22, 0.3); }

        .login-footer { text-align: center; font-size: 13.5px; color: var(--text-muted); }
        .login-footer a { color: var(--primary); font-weight: 600; text-decoration: none; transition: color 0.2s; }
        .login-footer a:hover { color: var(--primary-light); text-decoration: underline;}

        @media (max-width: 768px) {
            .login-left { display: none; }
            .login-wrapper { max-width: 440px; }
            .login-right { width: 100%; padding: 40px 32px; }
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>

    <div class="login-wrapper">
        <!-- LEFT: Branding -->
        <div class="login-left">
            <div class="deco-glow"></div>

            <div class="brand-logo-wrap"><i class="fas fa-laptop-code"></i></div>
            <div class="brand-label">Sistem Pembelajaran Adaptif</div>
            <h1 class="brand-name">Tutor Cerdas<br>Pemrograman</h1>
            <p class="brand-desc">
                Masuk untuk melanjutkan proses belajar. Sistem akan melacak progres coding Anda dan memberikan rekomendasi materi yang dipersonalisasi.
            </p>

            <div class="feature-list">
                <div class="feature-item"><i class="fas fa-network-wired"></i> Klasifikasi level otomatis (KNN)</div>
                <div class="feature-item"><i class="fas fa-code-branch"></i> Rekomendasi materi cerdas</div>
                <div class="feature-item"><i class="fas fa-terminal"></i> Analisis topik & feedback personal</div>
            </div>
        </div>

        <!-- RIGHT: Form -->
        <div class="login-right">
            <div class="login-title">Akses Dasbor</div>
            <div class="login-subtitle">Masukkan kredensial Anda untuk melanjutkan.</div>

            @if(session('success'))
                <div style="background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3); border-radius: 10px; padding: 12px 16px; font-size: 13px; color: #34d399; margin-bottom: 20px;">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Email Pengguna</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-input @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="email@contoh.com">
                    </div>
                    @error('email')
                        <div class="invalid-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Kata Sandi</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" class="form-input @error('password') is-invalid @enderror" required placeholder="••••••••">
                    </div>
                    @error('password')
                        <div class="invalid-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="checkbox-wrap">
                    <input class="custom-checkbox" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="checkbox-label" for="remember">Ingat sesi saya</label>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
                </button>

                <div class="login-footer">
                    Belum memiliki akun?&nbsp;
                    <a href="{{ route('register') }}">Buat Akun Baru</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
