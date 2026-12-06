<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — Sistem Rental Buku Komik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bangers&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fafaf9;
            /* Pola Halftone Screentone ala Kertas Manga */
            background-image: radial-gradient(#d6d3d1 1.2px, transparent 1.2px);
            background-size: 18px 18px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #18181b;
        }

        /* Bingkai Panel Komik Utama */
        .manga-container {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            max-width: 920px;
            width: 100%;
            background-color: #ffffff;
            border: 3px solid #18181b;
            border-radius: 14px;
            box-shadow: 10px 10px 0px #18181b;
            overflow: hidden;
        }

        /* Panel Kiri: Ilustrasi Anime & Nuansa Manga */
        .manga-art-panel {
            background-color: #18181b;
            background-image: radial-gradient(#3f3f46 1.2px, transparent 1.2px);
            background-size: 14px 14px;
            color: #ffffff;
            padding: 36px 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 3px solid #18181b;
            position: relative;
        }

        .jp-badge {
            display: inline-block;
            background-color: #f43f5e;
            color: #ffffff;
            border: 2px solid #ffffff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.12em;
            padding: 4px 12px;
            border-radius: 4px;
            width: fit-content;
            box-shadow: 3px 3px 0px rgba(255,255,255,0.25);
        }

        /* Balon Dialog Komik */
        .speech-bubble {
            background-color: #ffffff;
            color: #18181b;
            border: 2.5px solid #18181b;
            border-radius: 14px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 700;
            position: relative;
            box-shadow: 4px 4px 0px #f43f5e;
            margin-top: 16px;
        }
        .speech-bubble::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 36px;
            border-width: 10px 10px 0;
            border-style: solid;
            border-color: #ffffff transparent;
            display: block;
            width: 0;
        }

        /* Ilustrasi Karakter Anime Pembaca Komik */
        .anime-character-box {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 12px 0;
        }

        .manga-title-jp {
            font-size: 26px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }
        .manga-title-jp span {
            color: #f43f5e;
        }

        /* Panel Kanan: Form Login */
        .login-form-panel {
            padding: 42px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: #ffffff;
        }

        .form-header {
            margin-bottom: 24px;
        }
        .form-header h1 {
            font-size: 24px;
            font-weight: 800;
            color: #18181b;
            margin-bottom: 6px;
        }
        .form-header p {
            font-size: 13.5px;
            color: #57534e;
        }

        .input-group {
            margin-bottom: 18px;
        }
        .input-group label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #18181b;
            margin-bottom: 6px;
        }
        .input-group input {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #18181b;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fafaf9;
            transition: all 0.15s ease;
        }
        .input-group input:focus {
            outline: none;
            background-color: #ffffff;
            box-shadow: 4px 4px 0px #f43f5e;
        }

        .remember-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            font-size: 13px;
        }
        .remember-row label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #57534e;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-manga-login {
            width: 100%;
            background-color: #f43f5e;
            color: #ffffff;
            border: 2.5px solid #18181b;
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 4px 4px 0px #18181b;
            transition: transform 0.1s ease, box-shadow 0.1s ease;
        }
        .btn-manga-login:hover {
            background-color: #e11d48;
            transform: translate(-1px, -1px);
            box-shadow: 5px 5px 0px #18181b;
        }
        .btn-manga-login:active {
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0px #18181b;
        }

        .demo-accounts {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1.5px dashed #d6d3d1;
            font-size: 11.5px;
            color: #57534e;
        }
        .demo-accounts strong {
            display: block;
            color: #18181b;
            margin-bottom: 4px;
            font-size: 11px;
            text-transform: uppercase;
        }
        .demo-code {
            font-family: 'JetBrains Mono', monospace;
            background-color: #f4f4f5;
            padding: 2px 6px;
            border-radius: 4px;
            color: #18181b;
        }

        .error-msg {
            background-color: #fff1f2;
            border: 1.5px solid #f43f5e;
            color: #be123c;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        @media (max-width: 768px) {
            .manga-container { grid-template-columns: 1fr; }
            .manga-art-panel { display: none; }
        }
    </style>
</head>
<body>

    <div class="manga-container">
        {{-- PANEL KIRI: ILUSTRASI ANIME & MANGA --}}
        <div class="manga-art-panel">
            <div>
                <span class="jp-badge">コミックレンタル // VOL. 01</span>
                <div class="speech-bubble">
                    "Selamat datang kembali! Koleksi manga volume terbaru sudah siap disewa hari ini!"
                </div>
            </div>

            {{-- Ilustrasi Karakter Anime Pembaca Komik --}}
            <div class="anime-character-box">
                <svg width="210" height="210" viewBox="0 0 240 240" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Lingkaran Panel Latar -->
                    <circle cx="120" cy="120" r="98" fill="#27272a" stroke="#f43f5e" stroke-width="3" stroke-dasharray="8 6"/>
                    <!-- Efek Garis Kecepatan Manga -->
                    <line x1="35" y1="55" x2="60" y2="70" stroke="#f43f5e" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="185" y1="50" x2="205" y2="38" stroke="#fbbf24" stroke-width="2.5" stroke-linecap="round"/>
                    <circle cx="195" cy="75" r="4" fill="#f43f5e"/>
                    <circle cx="45" cy="95" r="3" fill="#fbbf24"/>

                    <!-- Rambut Belakang Anime -->
                    <path d="M68 115C65 72 90 48 120 48C150 48 175 72 172 115C176 135 170 158 160 168L80 168C70 158 64 135 68 115Z" fill="#09090b" stroke="#ffffff" stroke-width="2.5"/>
                    
                    <!-- Wajah Anime -->
                    <path d="M84 102C84 82 100 68 120 68C140 68 156 82 156 102C156 125 141 142 120 144C99 142 84 125 84 102Z" fill="#ffe4e6" stroke="#18181b" stroke-width="2.5"/>
                    
                    <!-- Rona Pipi Anime -->
                    <ellipse cx="97" cy="120" rx="6" ry="3.5" fill="#fda4af"/>
                    <ellipse cx="143" cy="120" rx="6" ry="3.5" fill="#fda4af"/>

                    <!-- Mata Anime Ekspresif -->
                    <ellipse cx="102" cy="108" rx="6.5" ry="8" fill="#18181b"/>
                    <circle cx="100" cy="105" r="2.5" fill="#ffffff"/>
                    <circle cx="104" cy="111" r="1.2" fill="#f43f5e"/>

                    <ellipse cx="138" cy="108" rx="6.5" ry="8" fill="#18181b"/>
                    <circle cx="136" cy="105" r="2.5" fill="#ffffff"/>
                    <circle cx="140" cy="111" r="1.2" fill="#f43f5e"/>

                    <!-- Mulut Senyum Kecil -->
                    <path d="M116 126Q120 130 124 126" stroke="#18181b" stroke-width="2.2" stroke-linecap="round"/>

                    <!-- Poni Rambut Anime -->
                    <path d="M78 102C82 72 102 58 120 58C138 58 158 72 162 102C154 88 145 84 138 96C132 82 125 80 120 95C114 80 107 82 101 96C94 84 86 88 78 102Z" fill="#18181b" stroke="#ffffff" stroke-width="2"/>
                    <!-- Jepit Rambut Merah -->
                    <rect x="142" y="76" width="12" height="5" rx="2" transform="rotate(25 142 76)" fill="#f43f5e"/>

                    <!-- Buku Manga yang Sedang Dipegang -->
                    <path d="M62 146L120 156L178 146L170 202L120 212L70 202L62 146Z" fill="#f43f5e" stroke="#18181b" stroke-width="3" stroke-linejoin="round"/>
                    <path d="M68 142L120 152L172 142L166 196L120 206L74 196L68 142Z" fill="#ffffff" stroke="#18181b" stroke-width="2.5" stroke-linejoin="round"/>
                    <line x1="120" y1="152" x2="120" y2="206" stroke="#18181b" stroke-width="2.5"/>
                    <!-- Garis Teks di Halaman Komik -->
                    <line x1="80" y1="162" x2="110" y2="166" stroke="#a1a1aa" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="80" y1="172" x2="108" y2="176" stroke="#a1a1aa" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="130" y1="166" x2="160" y2="162" stroke="#a1a1aa" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="132" y1="176" x2="160" y2="172" stroke="#a1a1aa" stroke-width="2.5" stroke-linecap="round"/>
                    <!-- Tangan Memegang Buku -->
                    <circle cx="67" cy="174" r="8" fill="#ffe4e6" stroke="#18181b" stroke-width="2.5"/>
                    <circle cx="173" cy="174" r="8" fill="#ffe4e6" stroke="#18181b" stroke-width="2.5"/>
                </svg>
            </div>

            <div>
                <h2 class="manga-title-jp">KOMIKU <span>RENTAL</span> SYSTEM</h2>
                <p style="font-size: 12.5px; color: #a1a1aa; margin-top: 6px;">
                    Platform Manajemen Katalog, Sirkulasi Peminjaman & Hak Akses RBAC.
                </p>
            </div>
        </div>

        {{-- PANEL KANAN: FORM LOGIN --}}
        <div class="login-form-panel">
            <div class="form-header">
                <h1>Masuk ke Sistem</h1>
                <p>Silakan login sesuai akun Admin, Kasir, atau Member Anda.</p>
            </div>

            @if ($errors->any())
                <div class="error-msg">
                    Email atau password tidak sesuai. Silakan periksa kembali.
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="input-group">
                    <label for="email">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', 'admin@rental.com') }}" required autofocus>
                </div>

                <div class="input-group">
                    <label for="password">Kata Sandi</label>
                    <input id="password" type="password" name="password" required placeholder="••••••••••••">
                </div>

                <div class="remember-row">
                    <label for="remember_me">
                        <input id="remember_me" type="checkbox" name="remember">
                        <span>Ingat sesi saya</span>
                    </label>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" style="color: #f43f5e; font-weight: 700; text-decoration: none;">
                            Daftar Member Baru →
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-manga-login">
                    Masuk Sekarang →
                </button>
            </form>
            <div style="margin-top: 28px; padding-top: 16px; border-top: 1.5px dashed #d6d3d1; text-align: center; font-size: 12px; font-weight: 600; color: #78716c;">
     Muhammad Rifqi Alfaris &copy; 2026
</div>
            </div>
        </div>
    </div>

</body>
</html>