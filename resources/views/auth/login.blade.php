<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Sistem PKL</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('startbootstrap-sb-admin-2-gh-pages/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #a5b4fc;
            --accent: #06b6d4;
            --accent-light: #67e8f9;
            --success: #10b981;
            --warning: #f59e0b;
            --dark: #0f172a;
            --dark-card: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
            --glass-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark);
            min-height: 100vh;
            overflow: hidden;
            color: var(--text-primary);
        }

        /* ============================================
                   ANIMATED BACKGROUND
                ============================================ */
        .bg-layer {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }

        .bg-gradient {
            position: absolute;
            inset: -50%;
            background:
                radial-gradient(ellipse 80% 60% at 20% 30%, rgba(99, 102, 241, 0.15) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 70%, rgba(6, 182, 212, 0.12) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 50% 50%, rgba(16, 185, 129, 0.08) 0%, transparent 50%);
            animation: gradientShift 20s ease-in-out infinite alternate;
        }

        @keyframes gradientShift {
            0% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(5%, -5%) rotate(2deg); }
            66% { transform: translate(-3%, 3%) rotate(-1deg); }
            100% { transform: translate(2%, -2%) rotate(1deg); }
        }

        /* Grid overlay */
        .bg-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            animation: gridFloat 30s linear infinite;
        }

        @keyframes gridFloat {
            0% { transform: translateY(0); }
            100% { transform: translateY(-60px); }
        }

        /* Floating particles */
        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.03);
            pointer-events: none;
            animation: particleFloat var(--duration) ease-in-out infinite;
            animation-delay: var(--delay);
        }

        @keyframes particleFloat {
            0%, 100% {
                transform: translateY(0) scale(1);
                opacity: 0.3;
            }
            25% {
                opacity: 0.6;
            }
            50% {
                transform: translateY(-40px) scale(1.2);
                opacity: 0.8;
            }
            75% {
                opacity: 0.4;
            }
        }

        /* Floating orbs */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            animation: orbFloat var(--duration) ease-in-out infinite alternate;
            animation-delay: var(--delay);
        }

        .orb-1 {
            width: 400px;
            height: 400px;
            background: rgba(99, 102, 241, 0.12);
            top: -10%;
            left: -5%;
            --duration: 15s;
            --delay: 0s;
        }

        .orb-2 {
            width: 350px;
            height: 350px;
            background: rgba(6, 182, 212, 0.1);
            bottom: -15%;
            right: -5%;
            --duration: 18s;
            --delay: -3s;
        }

        .orb-3 {
            width: 250px;
            height: 250px;
            background: rgba(16, 185, 129, 0.08);
            top: 40%;
            left: 40%;
            --duration: 20s;
            --delay: -7s;
        }

        @keyframes orbFloat {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(30px, -30px) scale(1.1); }
        }

        /* ============================================
                   MAIN CONTAINER
                ============================================ */
        .container {
            position: relative;
            z-index: 1;
            display: flex;
            min-height: 100vh;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            align-items: center;
            justify-content: center;
        }

        .split-wrapper {
            display: flex;
            width: 100%;
            max-width: 1100px;
            min-height: 600px;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            box-shadow: var(--glass-shadow);
            overflow: hidden;
            animation: containerAppear 1s ease-out;
        }

        @keyframes containerAppear {
            0% {
                opacity: 0;
                transform: scale(0.95) translateY(20px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        /* ============================================
                   LEFT BRAND PANEL
                ============================================ */
        .brand-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 48px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.08), rgba(6, 182, 212, 0.05));
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 30% 20%, rgba(99, 102, 241, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 70% 80%, rgba(6, 182, 212, 0.08) 0%, transparent 50%);
        }

        .brand-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .brand-icon {
            width: 90px;
            height: 90px;
            margin: 0 auto 28px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            color: white;
            box-shadow: 0 20px 40px -10px rgba(99, 102, 241, 0.3);
            animation: iconPulse 3s ease-in-out infinite;
            position: relative;
        }

        .brand-icon::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 28px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            z-index: -1;
            opacity: 0.3;
            animation: iconGlow 3s ease-in-out infinite;
        }

        @keyframes iconGlow {
            0%, 100% { transform: scale(1); opacity: 0.3; }
            50% { transform: scale(1.1); opacity: 0.5; }
        }

        @keyframes iconPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.03); }
        }

        .brand-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #e2e8f0, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            font-size: 0.95rem;
            color: var(--text-secondary);
            font-weight: 400;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        /* Feature list */
        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
            text-align: left;
            max-width: 300px;
            margin: 0 auto;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 0.9rem;
            color: var(--text-secondary);
            animation: featureSlide 0.6s ease-out forwards;
            opacity: 0;
            transform: translateX(-10px);
        }

        .feature-item:nth-child(1) { animation-delay: 0.3s; }
        .feature-item:nth-child(2) { animation-delay: 0.4s; }
        .feature-item:nth-child(3) { animation-delay: 0.5s; }

        @keyframes featureSlide {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .feature-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .feature-icon.purple {
            background: rgba(99, 102, 241, 0.15);
            color: var(--primary-light);
        }

        .feature-icon.cyan {
            background: rgba(6, 182, 212, 0.15);
            color: var(--accent-light);
        }

        .feature-icon.green {
            background: rgba(16, 185, 129, 0.15);
            color: var(--success);
        }

        /* Animated geometric shapes in brand panel */
        .geo-shape {
            position: absolute;
            border: 1px solid rgba(255, 255, 255, 0.05);
            pointer-events: none;
            animation: geoFloat var(--duration) ease-in-out infinite alternate;
        }

        .geo-shape-1 {
            width: 120px;
            height: 120px;
            border-radius: 30px;
            top: 8%;
            right: 10%;
            transform: rotate(45deg);
            --duration: 12s;
        }

        .geo-shape-2 {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            bottom: 15%;
            left: 8%;
            --duration: 15s;
        }

        .geo-shape-3 {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            top: 50%;
            right: 5%;
            transform: rotate(30deg);
            --duration: 10s;
        }

        @keyframes geoFloat {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-15px) rotate(45deg); }
        }

        .geo-shape-2 {
            animation-name: geoFloat2;
        }
        @keyframes geoFloat2 {
            0% { transform: translateY(0) scale(1); }
            100% { transform: translateY(-20px) scale(1.1); }
        }

        .geo-shape-3 {
            animation-name: geoFloat3;
        }
        @keyframes geoFloat3 {
            0% { transform: translateY(0) rotate(30deg); }
            100% { transform: translateY(-12px) rotate(90deg); }
        }

        /* ============================================
                   RIGHT FORM PANEL
                ============================================ */
        .form-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 56px;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            position: relative;
        }

        .form-header {
            margin-bottom: 32px;
        }

        .form-header .welcome {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 6px;
            background: linear-gradient(135deg, #f1f5f9, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-header .welcome-sub {
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 400;
        }

        /* Form elements */
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1rem;
            z-index: 2;
            transition: color 0.3s ease;
            pointer-events: none;
        }

        .input-wrapper.focused .input-icon {
            color: var(--primary-light);
        }

        .form-input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            background: rgba(255, 255, 255, 0.04);
            border: 1.5px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            color: var(--text-primary);
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input::placeholder {
            color: var(--text-muted);
            font-weight: 400;
        }

        .form-input:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.12);
        }

        .form-input:focus {
            background: rgba(99, 102, 241, 0.06);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .form-input.is-invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }

        .invalid-feedback {
            color: #fca5a5;
            font-size: 0.8rem;
            margin-top: 6px;
            display: none;
        }

        .invalid-feedback.d-block {
            display: block;
        }

        /* Password toggle */
        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 1rem;
            padding: 4px;
            transition: color 0.3s ease;
            z-index: 2;
        }

        .password-toggle:hover {
            color: var(--text-secondary);
        }

        /* Remember checkbox */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .custom-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            color: var(--text-secondary);
            user-select: none;
        }

        .custom-checkbox input {
            display: none;
        }

        .checkmark {
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255, 255, 255, 0.15);
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .custom-checkbox input:checked + .checkmark {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-color: transparent;
        }

        .custom-checkbox input:checked + .checkmark::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free', 'Font Awesome 5 Free';
            font-weight: 900;
            font-size: 0.6rem;
            color: white;
        }

        /* Submit button */
        .btn-login {
            width: 100%;
            padding: 15px 24px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            border-radius: 14px;
            color: white;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--accent), var(--primary));
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px -10px rgba(99, 102, 241, 0.4);
        }

        .btn-login:hover::before {
            opacity: 1;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login i, .btn-login span {
            position: relative;
            z-index: 1;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 24px 0;
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.08), transparent);
        }

        /* Register link */
        .register-link {
            text-align: center;
        }

        .register-link a {
            color: var(--primary-light);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .register-link a:hover {
            color: var(--accent-light);
            gap: 10px;
        }

        .register-link small {
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        /* ============================================
                   DEMO ACCOUNTS ACCORDION
                ============================================ */
        .demo-section {
            margin-top: 24px;
        }

        .demo-toggle {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 12px;
            color: var(--text-muted);
            font-family: 'Inter', sans-serif;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .demo-toggle:hover {
            background: rgba(255, 255, 255, 0.06);
            color: var(--text-secondary);
        }

        .demo-toggle i {
            transition: transform 0.3s ease;
        }

        .demo-toggle.active i {
            transform: rotate(180deg);
        }

        .demo-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease, opacity 0.3s ease, margin 0.3s ease;
            opacity: 0;
            margin-top: 0;
        }

        .demo-content.open {
            max-height: 400px;
            opacity: 1;
            margin-top: 8px;
        }

        .demo-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }

        .demo-account {
            padding: 8px 12px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .demo-account:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(99, 102, 241, 0.2);
        }

        .demo-account .demo-role {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .demo-account .demo-email {
            font-size: 0.78rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .demo-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            margin-top: 2px;
        }

        /* Role icon colors */
        .demo-account[data-role="admin"] .demo-role { color: #f59e0b; }
        .demo-account[data-role="guru"] .demo-role { color: #3b82f6; }
        .demo-account[data-role="siswa"] .demo-role { color: #10b981; }
        .demo-account[data-role="industri"] .demo-role { color: #8b5cf6; }

        /* ============================================
                   RESPONSIVE
                ============================================ */
        @media (max-width: 768px) {
            .split-wrapper {
                flex-direction: column;
                border-radius: 24px;
                min-height: auto;
            }

            .brand-panel {
                padding: 40px 32px;
            }

            .brand-panel .feature-list {
                display: none;
            }

            .brand-icon {
                width: 70px;
                height: 70px;
                font-size: 1.6rem;
                margin-bottom: 20px;
            }

            .brand-title {
                font-size: 1.4rem;
            }

            .form-panel {
                padding: 36px 28px;
            }

            .form-header .welcome {
                font-size: 1.3rem;
            }

            .geo-shape {
                display: none;
            }

            .demo-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 12px;
                align-items: stretch;
            }
        }

        @media (max-height: 700px) {
            .brand-panel {
                padding: 24px 32px;
            }
            .form-panel {
                padding: 24px 32px;
            }
            .brand-icon {
                width: 56px;
                height: 56px;
                font-size: 1.3rem;
                margin-bottom: 12px;
                border-radius: 16px;
            }
            .brand-title {
                font-size: 1.3rem;
            }
            .brand-subtitle {
                margin-bottom: 16px;
                font-size: 0.8rem;
            }
            .feature-list {
                gap: 10px;
            }
            .feature-item {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-layer">
        <div class="bg-gradient"></div>
        <div class="bg-grid"></div>
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        <div class="particle" style="width:6px;height:6px;top:15%;left:10%;--duration:8s;--delay:0s;"></div>
        <div class="particle" style="width:4px;height:4px;top:25%;right:15%;--duration:10s;--delay:-2s;"></div>
        <div class="particle" style="width:8px;height:8px;top:60%;left:20%;--duration:12s;--delay:-5s;"></div>
        <div class="particle" style="width:5px;height:5px;top:75%;right:25%;--duration:9s;--delay:-3s;"></div>
        <div class="particle" style="width:3px;height:3px;top:40%;left:60%;--duration:11s;--delay:-7s;"></div>
        <div class="particle" style="width:7px;height:7px;top:85%;left:45%;--duration:13s;--delay:-4s;"></div>
    </div>

    <!-- Main Container -->
    <div class="container">
        <div class="split-wrapper">
            <!-- Left Brand Panel -->
            <div class="brand-panel">
                <div class="geo-shape geo-shape-1"></div>
                <div class="geo-shape geo-shape-2"></div>
                <div class="geo-shape geo-shape-3"></div>

                <div class="brand-content">
                    <div class="brand-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h1 class="brand-title">Sistem PKL</h1>
                    <p class="brand-subtitle">Praktik Kerja Lapangan Terintegrasi<br>untuk Pendidikan Vokasi</p>

                    <div class="feature-list">
                        <div class="feature-item">
                            <div class="feature-icon purple">
                                <i class="fas fa-building"></i>
                            </div>
                            <span>Manajemen data industri &amp; lowongan PKL</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon cyan">
                                <i class="fas fa-book"></i>
                            </div>
                            <span>Jurnal harian &amp; monitoring kegiatan</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon green">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <span>Evaluasi &amp; penilaian terintegrasi</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="form-panel">
                <div class="form-header">
                    <h2 class="welcome">Selamat Datang</h2>
                    <p class="welcome-sub">Silakan masuk ke akun Anda</p>
                </div>

                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf

                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" name="email"
                                   class="form-input @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" required autofocus
                                   placeholder="Alamat Email"
                                   autocomplete="email">
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password"
                                   class="form-input @error('password') is-invalid @enderror"
                                   required placeholder="Password"
                                   autocomplete="current-password"
                                   id="loginPassword">
                            <button type="button" class="password-toggle" onclick="togglePassword()" tabindex="-1">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-options">
                        <label class="custom-checkbox">
                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span class="checkmark"></span>
                            Ingat Saya
                        </label>
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="fas fa-arrow-right"></i>
                        <span>Masuk ke Dashboard</span>
                    </button>

                    <div class="divider">atau</div>

                    <div class="register-link">
                        <small>Belum punya akun?</small>
                        <a href="{{ route('register') }}">
                            Daftar Sekarang <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <!-- Demo Accounts -->
                    <div class="demo-section">
                        <button type="button" class="demo-toggle" onclick="toggleDemo()">
                            <i class="fas fa-chevron-down"></i>
                            <span>Akun Demo</span>
                        </button>
                        <div class="demo-content" id="demoContent">
                            <div class="demo-grid">
                                <div class="demo-account" data-role="admin" onclick="fillDemo('admin@sekolah.test')">
                                    <div class="demo-role"><i class="fas fa-user-shield"></i> Admin</div>
                                    <div class="demo-email">admin@sekolah.test</div>
                                    <span class="demo-badge"><i class="fas fa-key"></i> password</span>
                                </div>
                                <div class="demo-account" data-role="guru" onclick="fillDemo('guru1@sekolah.test')">
                                    <div class="demo-role"><i class="fas fa-chalkboard-teacher"></i> Guru</div>
                                    <div class="demo-email">guru1@sekolah.test</div>
                                    <span class="demo-badge"><i class="fas fa-key"></i> password</span>
                                </div>
                                <div class="demo-account" data-role="siswa" onclick="fillDemo('siswa1@sekolah.test')">
                                    <div class="demo-role"><i class="fas fa-user-graduate"></i> Siswa</div>
                                    <div class="demo-email">siswa1@sekolah.test</div>
                                    <span class="demo-badge"><i class="fas fa-key"></i> password</span>
                                </div>
                                <div class="demo-account" data-role="industri" onclick="fillDemo('industri1@perusahaan.test')">
                                    <div class="demo-role"><i class="fas fa-building"></i> Industri</div>
                                    <div class="demo-email">industri1@perusahaan.test</div>
                                    <span class="demo-badge"><i class="fas fa-key"></i> password</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // ============================================
        // Input focus effects
        // ============================================
        document.querySelectorAll('.input-wrapper').forEach(wrapper => {
            const input = wrapper.querySelector('.form-input');
            if (input) {
                input.addEventListener('focus', () => wrapper.classList.add('focused'));
                input.addEventListener('blur', () => {
                    if (!input.value) wrapper.classList.remove('focused');
                });
                if (input.value) wrapper.classList.add('focused');
            }
        });

        // ============================================
        // Password visibility toggle
        // ============================================
        function togglePassword() {
            const input = document.getElementById('loginPassword');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // ============================================
        // Demo accounts toggle
        // ============================================
        function toggleDemo() {
            const content = document.getElementById('demoContent');
            const btn = document.querySelector('.demo-toggle');
            content.classList.toggle('open');
            btn.classList.toggle('active');
        }

        // ============================================
        // Fill demo credentials
        // ============================================
        function fillDemo(email) {
            const emailInput = document.querySelector('input[name="email"]');
            const passInput = document.querySelector('input[name="password"]');
            if (emailInput) emailInput.value = email;
            if (passInput) passInput.value = 'password';

            // Highlight effect
            if (emailInput) {
                emailInput.style.transition = 'all 0.3s ease';
                emailInput.style.borderColor = '#10b981';
                emailInput.style.boxShadow = '0 0 0 4px rgba(16, 185, 129, 0.15)';
                setTimeout(() => {
                    emailInput.style.borderColor = '';
                    emailInput.style.boxShadow = '';
                }, 2000);
            }

            // Close demo panel
            document.getElementById('demoContent').classList.remove('open');
            document.querySelector('.demo-toggle').classList.remove('active');

            // Trigger focus effect
            const wrapper = emailInput?.closest('.input-wrapper');
            if (wrapper) wrapper.classList.add('focused');

            Swal.fire({
                icon: 'info',
                title: 'Demo Terisi!',
                text: 'Email dan password sudah terisi. Klik "Masuk ke Dashboard" untuk login.',
                timer: 2000,
                showConfirmButton: false,
                background: '#1e293b',
                color: '#f1f5f9',
                iconColor: '#10b981',
                customClass: {
                    popup: 'rounded-3'
                }
            });
        }

        // ============================================
        // SweetAlert2 flash messages
        // ============================================
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false,
                background: '#1e293b',
                color: '#f1f5f9',
                iconColor: '#10b981'
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                timer: 3000,
                showConfirmButton: false,
                background: '#1e293b',
                color: '#f1f5f9',
                iconColor: '#ef4444'
            });
        @endif

        @if ($errors->has('email') || $errors->has('password'))
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: 'Email atau password tidak sesuai. Silakan coba lagi.',
                timer: 3000,
                showConfirmButton: false,
                background: '#1e293b',
                color: '#f1f5f9',
                iconColor: '#ef4444'
            });
        @endif
    </script>
</body>
</html>