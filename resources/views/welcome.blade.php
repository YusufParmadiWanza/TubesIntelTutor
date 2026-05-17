<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tutor Cerdas Pemrograman Dasar</title>
    <meta name="description" content="Platform try out cerdas yang membaca kekuatan dan kelemahan siswa secara real-time.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            /* Tema: Orange/Amber & Dark Slate (Code Editor Vibe) */
            --primary: #f97316;       /* Orange */
            --primary-light: #fdba74;
            --primary-dark: #ea580c;
            --secondary: #f59e0b;     /* Amber */
            
            --bg-base: #0f172a;       /* Slate 900 */
            --bg-card: #1e293b;       /* Slate 800 */
            --bg-card-hover: #334155; /* Slate 700 */
            
            --border-color: rgba(249, 115, 22, 0.15);
            --text-main: #ffffff;
            --text-muted: #cbd5e1;
            --text-dim: #94a3b8;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-main);
            overflow-x: hidden;
            min-height: 100vh;
            background-image: 
                radial-gradient(circle at 15% 50%, rgba(249, 115, 22, 0.05), transparent 25%),
                radial-gradient(circle at 85% 30%, rgba(245, 158, 11, 0.05), transparent 25%);
        }

        /* ── NAVBAR ── */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 48px;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .nav-logo {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, var(--bg-card), var(--bg-base));
            border: 1px solid var(--border-color);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: var(--primary); font-size: 20px;
        }
        .nav-brand-text { line-height: 1.2; }
        .nav-brand-text .label {
            font-size: 9px; font-weight: 700; letter-spacing: 2px;
            text-transform: uppercase; color: var(--secondary); display: block;
        }
        .nav-brand-text .name {
            font-size: 17px; font-weight: 800; color: white;
            font-family: 'Fira Code', monospace;
        }
        .nav-actions { display: flex; gap: 12px; align-items: center; }
        
        .btn {
            padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 600;
            text-decoration: none; transition: all 0.2s; cursor: pointer;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-ghost {
            color: var(--text-muted); background: transparent; border: 1px solid transparent;
        }
        .btn-ghost:hover { color: white; background: rgba(255,255,255,0.05); }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white; border: none;
            box-shadow: 0 4px 15px rgba(249, 115, 22, 0.2);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(249, 115, 22, 0.3); color: white; }

        /* ── HERO ── */
        .hero {
            position: relative; z-index: 1; min-height: 100vh;
            display: flex; align-items: center; padding: 120px 48px 60px;
            max-width: 1280px; margin: 0 auto;
        }
        .hero-left { flex: 1; max-width: 580px; animation: fadeUp 0.8s ease both; }
        .hero-right { flex: 1; display: flex; justify-content: flex-end; animation: fadeUp 0.8s 0.2s ease both; }
        
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(249, 115, 22, 0.1); border: 1px solid rgba(249, 115, 22, 0.2);
            border-radius: 100px; padding: 6px 16px 6px 8px; margin-bottom: 24px;
        }
        .hero-badge-dot { width: 8px; height: 8px; background: var(--primary); border-radius: 50%; }
        .hero-badge span { font-size: 12px; font-weight: 600; color: var(--primary); font-family: 'Fira Code', monospace;}

        .hero-title {
            font-size: clamp(2.2rem, 4vw, 3.5rem); font-weight: 800; line-height: 1.15;
            color: #f8fafc; margin-bottom: 24px; letter-spacing: -0.5px;
        }
        .hero-title .highlight {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        .hero-sub {
            font-size: 16px; line-height: 1.7; color: var(--text-muted);
            margin-bottom: 40px; max-width: 480px;
        }

        /* ── DASHBOARD PREVIEW CARD ── */
        .dashboard-preview {
            width: 460px;
            background: rgba(30, 41, 59, 0.7);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px; padding: 28px;
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
            position: relative; overflow: hidden;
        }
        .dashboard-preview::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, transparent, var(--primary), var(--secondary), transparent);
        }

        .dp-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px dashed rgba(255,255,255,0.1);
        }
        .dp-title { font-size: 14px; font-weight: 700; color: white; font-family: 'Fira Code', monospace; }
        .dp-badge {
            font-size: 10px; font-weight: 700; background: rgba(249,115,22,0.15);
            color: var(--primary); padding: 4px 10px; border-radius: 6px;
        }

        .dp-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; }
        .dp-stat {
            background: rgba(15,23,42,0.5); border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px; padding: 20px;
        }
        .dp-stat-label { font-size: 12px; color: var(--text-dim); margin-bottom: 8px; font-weight: 500; }
        .dp-stat-value { font-size: 26px; font-weight: 800; color: white; margin-bottom: 4px; }
        .dp-stat-sub { font-size: 12px; font-weight: 500;}
        .dp-stat-sub.up { color: var(--secondary); }
        .dp-stat-sub.warn { color: #ef4444; }

        .dp-feedback {
            background: rgba(249,115,22,0.05); border: 1px solid rgba(249,115,22,0.15);
            border-radius: 16px; padding: 20px; margin-bottom: 24px;
        }
        .dp-feedback-title { font-size: 12px; font-weight: 700; color: var(--primary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px;}
        .dp-feedback p { font-size: 14px; line-height: 1.6; color: #e2e8f0; }

        .dp-progress-wrap { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .dp-progress-label { font-size: 13px; font-weight: 600; color: var(--text-muted); }
        .dp-progress-pct { font-size: 13px; font-weight: 700; color: var(--primary); font-family: 'Fira Code', monospace; }
        .dp-progress-bar-bg { height: 8px; background: rgba(0,0,0,0.3); border-radius: 100px; overflow: hidden; }
        .dp-progress-bar-fill {
            height: 100%; background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 100px; animation: grow 1.5s 0.5s ease both; transform-origin: left;
        }
        @keyframes grow { from { transform: scaleX(0); } to { transform: scaleX(1); } }

        /* ── FEATURES ── */
        .section { padding: 100px 48px; max-width: 1280px; margin: 0 auto; }
        .section-header { text-align: center; margin-bottom: 60px; }
        .section-label {
            display: inline-block; font-size: 12px; font-weight: 700; letter-spacing: 3px;
            text-transform: uppercase; color: var(--primary); margin-bottom: 16px; font-family: 'Fira Code', monospace;
        }
        .section-title { font-size: clamp(1.8rem, 3vw, 2.8rem); font-weight: 800; color: white; margin-bottom: 20px; }
        
        .features-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;
        }
        .feature-card {
            background: var(--bg-card); border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px; padding: 32px; transition: all 0.3s;
        }
        .feature-card:hover { transform: translateY(-5px); border-color: var(--border-color); background: rgba(30, 41, 59, 0.9); }
        .feature-icon {
            width: 56px; height: 56px; border-radius: 14px;
            background: rgba(249,115,22,0.1); border: 1px solid rgba(249,115,22,0.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; color: var(--primary); margin-bottom: 24px;
        }
        .feature-title { font-size: 18px; font-weight: 700; color: white; margin-bottom: 12px; }
        .feature-desc { font-size: 14px; color: var(--text-muted); line-height: 1.7; }

        /* ── STATS STRIP ── */
        .stats-strip {
            background: linear-gradient(90deg, rgba(249,115,22,0.05), rgba(245,158,11,0.05));
            border-top: 1px solid rgba(255,255,255,0.05); border-bottom: 1px solid rgba(255,255,255,0.05);
            padding: 60px 48px;
        }
        .stats-inner {
            max-width: 1280px; margin: 0 auto;
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px; text-align: center;
        }
        .stat-item-num {
            font-size: 2.8rem; font-weight: 800; font-family: 'Fira Code', monospace;
            color: white; margin-bottom: 8px;
        }
        .stat-item-label { font-size: 14px; font-weight: 500; color: var(--primary-light); text-transform: uppercase; letter-spacing: 1px;}

        /* ── FOOTER ── */
        footer { padding: 40px 48px; text-align: center; color: var(--text-dim); font-size: 14px; border-top: 1px solid rgba(255,255,255,0.05); }

        @media (max-width: 768px) {
            .navbar { padding: 16px 24px; }
            .hero { flex-direction: column; padding: 120px 24px 60px; gap: 50px; }
            .hero-right { justify-content: center; width: 100%;}
            .dashboard-preview { width: 100%; max-width: 400px; padding: 20px;}
            .section { padding: 60px 24px; }
            .stats-inner { grid-template-columns: repeat(2,1fr); gap: 40px;}
            .stats-strip { padding: 50px 24px; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="/" class="nav-brand">
            <div class="nav-logo"><i class="fas fa-laptop-code"></i></div>
            <div class="nav-brand-text">
                <span class="label">Sistem Pembelajaran Adaptif</span>
                <span class="name">Tutor Cerdas</span>
            </div>
        </a>
        <div class="nav-actions">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                        <i class="fas fa-columns"></i> Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">Mulai Belajar</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <!-- HERO -->
    <div class="hero">
        <div class="hero-left">
            <div class="hero-badge">
                <div class="hero-badge-dot"></div>
                <span>Algoritma K-Nearest Neighbors (KNN)</span>
            </div>
            <h1 class="hero-title">
                Kuasai <span class="highlight">Pemrograman Dasar</span> dengan sistem belajar yang mengerti Anda.
            </h1>
            <p class="hero-sub">
                Tutor Cerdas menganalisis kemampuan coding Anda secara real-time. Dapatkan rekomendasi materi yang tepat dan soal try out yang menyesuaikan dengan tingkat pemahaman Anda.
            </p>
            <div class="hero-cta" style="display:flex; gap:16px; flex-wrap:wrap;">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 14px 28px; font-size: 16px;">
                        <i class="fas fa-rocket"></i> Daftar Sekarang
                    </a>
                @endif
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-ghost" style="padding: 14px 28px; border: 1px solid rgba(255,255,255,0.1); font-size: 16px;">
                        Dashboard Siswa
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost" style="padding: 14px 28px; border: 1px solid rgba(255,255,255,0.1); font-size: 16px;">
                        Masuk Akun
                    </a>
                @endauth
            </div>
        </div>

        <div class="hero-right">
            <!-- Bentuk yang sama dengan gambar, tapi tema Dark/Orange -->
            <div class="dashboard-preview">
                <div class="dp-header">
                    <span class="dp-title"><i class="fas fa-terminal" style="color:var(--primary); margin-right:8px;"></i>student_dashboard.exe</span>
                    <span class="dp-badge">ONLINE</span>
                </div>
                
                <div class="dp-stats">
                    <div class="dp-stat">
                        <div class="dp-stat-label">Level Kompetensi</div>
                        <div class="dp-stat-value">Menengah</div>
                        <div class="dp-stat-sub up"><i class="fas fa-arrow-up"></i> Tipe Data, Variabel</div>
                    </div>
                    <div class="dp-stat">
                        <div class="dp-stat-label">Topik Perlu Fokus</div>
                        <div class="dp-stat-value">2</div>
                        <div class="dp-stat-sub warn">Perulangan, Array</div>
                    </div>
                </div>

                <div class="dp-feedback">
                    <div class="dp-feedback-title"><i class="fas fa-robot"></i> Tutor AI Feedback</div>
                    <p>Pemahaman struktur percabangan Anda sangat baik. Mari fokuskan 2 sesi belajar berikutnya pada konsep <strong>Perulangan (Looping)</strong> sebelum lanjut ke materi Array.</p>
                </div>

                <div class="dp-progress-wrap">
                    <span class="dp-progress-label">Progress Mastery</span>
                    <span class="dp-progress-pct">72%</span>
                </div>
                <div class="dp-progress-bar-bg">
                    <div class="dp-progress-bar-fill" style="width:72%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- STATS STRIP -->
    <div class="stats-strip">
        <div class="stats-inner">
            <div>
                <div class="stat-item-num">KNN</div>
                <div class="stat-item-label">Klasifikasi Cerdas</div>
            </div>
            <div>
                <div class="stat-item-num">Cosine</div>
                <div class="stat-item-label">Rekomendasi Materi</div>
            </div>
            <div>
                <div class="stat-item-num">Real-time</div>
                <div class="stat-item-label">Analisis Performa</div>
            </div>
            <div>
                <div class="stat-item-num">100%</div>
                <div class="stat-item-label">Feedback Otomatis</div>
            </div>
        </div>
    </div>

    <!-- FEATURES -->
    <section class="section">
        <div class="section-header">
            <span class="section-label">Arsitektur Sistem</span>
            <h2 class="section-title">Teknologi di balik Tutor Cerdas</h2>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-network-wired"></i></div>
                <div class="feature-title">Klasifikasi Level KNN</div>
                <div class="feature-desc">Algoritma K-Nearest Neighbors memetakan level kemampuan coding Anda secara presisi berdasarkan riwayat jawaban try out sebelumnya.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-code-branch"></i></div>
                <div class="feature-title">Rekomendasi Cosine Similarity</div>
                <div class="feature-desc">Sistem secara cerdas menghitung kedekatan (similarity) antar materi untuk merekomendasikan topik belajar yang paling Anda butuhkan.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-chart-pie"></i></div>
                <div class="feature-title">Analisis Topik Real-time</div>
                <div class="feature-desc">Mendeteksi seketika di konsep pemrograman mana Anda sudah mahir, dan di mana Anda masih sering melakukan kesalahan (misal: Looping vs Array).</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-comment-dots"></i></div>
                <div class="feature-title">Feedback Spesifik</div>
                <div class="feature-desc">Tidak hanya nilai angka. Sistem memberikan saran tekstual otomatis apa yang harus dipelajari selanjutnya untuk meningkatkan skill.</div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>&copy; {{ date('Y') }} Tutor Cerdas Pemrograman Dasar &mdash; Intelligent Tutoring System</p>
    </footer>
</body>
</html>
