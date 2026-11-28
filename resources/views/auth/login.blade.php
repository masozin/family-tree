<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk - Keluargaku (Pohon Keluarga)</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('image/favicon.ico') }}">

    <style>
        /* =========================================
           Tema & Variabel Warna
           ========================================= */
        :root {
            --color-dark: #04342C;
            --color-bg-mobile: #9FE1CB;
            --color-primary: #0F6E56;
            --color-secondary: #5DCAA5;
            --color-white: #ffffff;
            --color-gray-50: #f9fafb;
            --color-gray-200: #e5e7eb;
            --color-gray-400: #9ca3af;
            --color-error-text: #501313;
            --color-error-bg: #FCEBEB;
            --color-error-border: #F7C1C1;

            --font-sans: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* =========================================
           Reset & Base Styles
           ========================================= */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-sans);
            color: var(--color-dark);
            background-color: var(--color-bg-mobile);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* =========================================
           Layout Utama
           ========================================= */
        .layout-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        @media (min-width: 1024px) {
            .layout-wrapper {
                flex-direction: row;
            }
        }

        /* =========================================
           Panel Kiri (Visual / Desktop Only)
           ========================================= */
        .panel-left {
            display: none;
            width: 50%;
            background-color: var(--color-dark);
            position: relative;
            overflow: hidden;
            justify-content: center;
            align-items: center;
        }

        @media (min-width: 1024px) {
            .panel-left {
                display: flex;
            }
        }

        /* Efek Cahaya / Orbs */
        .orb {
            position: absolute;
            border-radius: 50%;
        }

        .orb-bottom {
            bottom: -8rem;
            left: -10rem;
            width: 24rem;
            height: 24rem;
            background-color: var(--color-primary);
            filter: blur(100px);
            opacity: 0.7;
        }

        .orb-top {
            top: -8rem;
            right: -10rem;
            width: 24rem;
            height: 24rem;
            background-color: var(--color-secondary);
            filter: blur(120px);
            opacity: 0.4;
        }

        /* Glassmorphism Card di Panel Kiri */
        .glass-card {
            position: relative;
            z-index: 10;
            text-align: center;
            padding: 3rem 2.5rem;
            margin: 0 3rem;
            border-radius: 1.5rem;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            max-width: 32rem;
        }

        .glass-badge {
            display: inline-block;
            color: var(--color-secondary);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            background-color: rgba(15, 110, 86, 0.4);
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            border: 1px solid rgba(93, 202, 165, 0.2);
            margin-bottom: 1rem;
        }

        .glass-title {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--color-white);
            margin-bottom: 1rem;
            line-height: 1.2;
            letter-spacing: -0.025em;
        }

        .glass-text {
            font-size: 1rem;
            font-weight: 300;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.8);
        }

        /* Ikon Dekoratif di Glass Card */
        .deco-icons {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 2rem;
            gap: 1rem;
        }

        .deco-line {
            width: 2px;
            height: 1.5rem;
            background: rgba(255, 255, 255, 0.4);
        }

        .deco-circles {
            display: flex;
            gap: 3rem;
            position: relative;
        }

        .deco-circles::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 25%;
            right: 25%;
            height: 2px;
            background: rgba(255, 255, 255, 0.4);
            z-index: -1;
        }

        .deco-circle-item {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.6);
            background-color: var(--color-primary);
        }

        .deco-circle-main {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            border: 2px solid var(--color-secondary);
            background-color: var(--color-dark);
            box-shadow: 0 4px 6px -1px rgba(93, 202, 165, 0.2);
        }

        /* =========================================
           Panel Kanan (Form Login)
           ========================================= */
        .panel-right {
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2rem;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 1.5rem 1.5rem 0 0;
            margin-top: 4rem;
            box-shadow: 0 -10px 40px rgba(29, 158, 117, 0.25);
            position: relative;
            z-index: 10;
            backdrop-filter: blur(4px);
            min-height: calc(100vh - 4rem);
        }

        @media (min-width: 1024px) {
            .panel-right {
                width: 50%;
                padding: 4rem;
                background-color: var(--color-white);
                border-radius: 0;
                margin-top: 0;
                box-shadow: none;
                backdrop-filter: none;
                min-height: 100vh;
            }
        }

        .form-container {
            width: 100%;
            max-width: 28rem;
            margin: auto;
        }

        .form-header {
            margin-bottom: 2.5rem;
            text-align: center;
        }

        @media (min-width: 1024px) {
            .form-header {
                text-align: left;
            }
        }

        .form-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 0.5rem;
        }

        .form-subtitle {
            font-size: 0.875rem;
            color: var(--color-primary);
        }

        /* =========================================
           Elemen Form
           ========================================= */
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-label {
            display: block;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 0.375rem;
            font-size: 0.875rem;
        }

        .form-input {
            display: block;
            width: 100%;
            padding: 0.875rem 1rem;
            font-size: 1rem;
            color: var(--color-dark);
            background-color: var(--color-gray-50);
            border: 1px solid var(--color-gray-200);
            border-radius: 0.75rem;
            transition: var(--transition-smooth);
            outline: none;
        }

        .form-input:focus {
            background-color: var(--color-white);
            border-color: var(--color-secondary);
            box-shadow: 0 0 0 3px rgba(93, 202, 165, 0.3);
        }

        /* Input Password Khusus (Padding Kanan untuk Ikon) */
        .form-input-password {
            padding-right: 3rem;
        }

        .btn-toggle-password {
            position: absolute;
            right: 0;
            bottom: 0;
            height: 3rem;
            padding: 0 1rem;
            background: transparent;
            border: none;
            cursor: pointer;
            color: var(--color-gray-400);
            transition: var(--transition-smooth);
            display: flex;
            align-items: center;
        }

        .btn-toggle-password:hover {
            color: var(--color-primary);
        }

        .btn-toggle-password svg {
            width: 1.25rem;
            height: 1.25rem;
        }

        /* Checkbox Remember Me */
        .checkbox-group {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .checkbox-input {
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 0.25rem;
            border: 1px solid var(--color-gray-200);
            accent-color: var(--color-primary);
            cursor: pointer;
        }

        .checkbox-label {
            margin-left: 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--color-dark);
            transition: var(--transition-smooth);
        }

        .checkbox-group:hover .checkbox-label {
            color: var(--color-primary);
        }

        /* Tombol Submit */
        .btn-submit {
            display: flex;
            justify-content: center;
            width: 100%;
            padding: 1rem;
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--color-white);
            background-color: var(--color-primary);
            border: none;
            border-radius: 0.75rem;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(29, 158, 117, 0.25);
            transition: var(--transition-smooth);
        }

        .btn-submit:hover {
            background-color: var(--color-secondary);
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(93, 202, 165, 0.35);
        }

        .btn-submit:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(93, 202, 165, 0.5);
        }

        /* Error Messages */
        .error-message {
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: var(--color-error-text);
            background-color: var(--color-error-bg);
            border: 1px solid var(--color-error-border);
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
        }

        /* Footer */
        .footer {
            margin-top: 5rem;
            text-align: center;
            font-size: 0.75rem;
            color: rgba(15, 110, 86, 0.6);
            font-weight: 500;
            letter-spacing: 0.05em;
        }

        .footer span {
            font-weight: 700;
            color: var(--color-primary);
        }

        /* Utility Helper */
        .hidden {
            display: none !important;
        }
    </style>
</head>

<body>
    <div class="layout-wrapper">

        <!-- Bagian Kiri: Visual / Hero -->
        <div class="panel-left">
            <div class="orb orb-bottom"></div>
            <div class="orb orb-top"></div>

            <div class="glass-card">
                <div class="deco-icons">
                    <div class="deco-circle-main"></div>
                    <div class="deco-line"></div>
                    <div class="deco-circles">
                        <div class="deco-circle-item"></div>
                        <div class="deco-circle-item"></div>
                    </div>
                </div>

                <span class="glass-badge">Arsip Digital Silsilah</span>
                <h1 class="glass-title">Abadikan Akar,<br>Hubungkan Generasi</h1>
                <p class="glass-text">
                    Selamat datang di <strong>keluargaku</strong>. Tempat terbaik untuk merajut silsilah, menjaga
                    kenangan masa lalu, dan mendekatkan yang jauh dalam satu ikatan pohon keluarga.
                </p>
            </div>
        </div>

        <!-- Bagian Kanan: Form Login & Footer -->
        <div class="panel-right">
            <div></div> <!-- Spacer untuk justify-between -->

            <div class="form-container">
                <!-- Identitas Brand & Logo -->
                <div class="form-header">
                    <img src="{{ asset('image/logo.png') }}" alt="Logo Keluargaku"
                        style="height: 96px; width: auto; margin-bottom: 8px;">
                    <h2 class="form-title">Pintu Masuk Keluarga</h2>
                    <p class="form-subtitle">Silakan masuk untuk melanjutkan pencatatan silsilah Anda.</p>
                </div>

                <!-- Form Login -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Input Email -->
                    <div class="form-group">
                        <label for="email" class="form-label">Email Akun</label>
                        <!-- Menggunakan input standar HTML agar class CSS bekerja penuh -->
                        <input id="email" class="form-input" type="email" name="email"
                            value="{{ old('email') }}" required autofocus autocomplete="username"
                            placeholder="nama@email.com" />

                        @if ($errors->has('email'))
                            <p class="error-message">
                                {{ $errors->first('email') }}
                            </p>
                        @endif
                    </div>

                    <!-- Input Password dengan Fitur Show/Hide -->
                    <div class="form-group">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <div style="position: relative;">
                            <input id="password" class="form-input form-input-password" type="password" name="password"
                                required autocomplete="current-password" placeholder="••••••••" />

                            <!-- Tombol Show/Hide Password -->
                            <button type="button" id="togglePassword" class="btn-toggle-password"
                                aria-label="Tampilkan Password">
                                <!-- Ikon Mata (Show) -->
                                <svg id="eyeIcon" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <!-- Ikon Mata Dicoret (Hide) -->
                                <svg id="eyeOffIcon" class="hidden" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.025 10.025 0 014.132-5.4M9.758 9.758a3 3 0 104.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </button>
                        </div>

                        @if ($errors->has('password'))
                            <p class="error-message">
                                {{ $errors->first('password') }}
                            </p>
                        @endif
                    </div>

                    <!-- Remember Me -->
                    <div class="form-group">
                        <label for="remember_me" class="checkbox-group">
                            <input id="remember_me" type="checkbox" class="checkbox-input" name="remember">
                            <span class="checkbox-label">Ingat Akun Saya</span>
                        </label>
                    </div>

                    <!-- Tombol Login -->
                    <button type="submit" class="btn-submit">
                        Masuk ke Silsilah
                    </button>
                </form>
            </div>

            <footer class="footer">
                <p>&copy; {{ date('Y') }} <span>keluargaku</span>. created by Ahmad Khozin</p>
            </footer>
        </div>
    </div>

    <!-- Script Tampilkan/Sembunyikan Password -->
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeOffIcon = document.getElementById('eyeOffIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.add('hidden');
                eyeOffIcon.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('hidden');
                eyeOffIcon.classList.add('hidden');
            }
        });
    </script>
</body>

</html>
