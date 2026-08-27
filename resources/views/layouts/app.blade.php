<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Warehouse Management System') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #f4f7fb;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* =========================
           LEFT SIDE
        ========================= */

        .login-brand {
            width: 55%;
            min-height: 100vh;
            position: relative;
            overflow: hidden;

            background:
                linear-gradient(135deg,
                    rgba(15, 23, 42, 0.97),
                    rgba(30, 41, 59, 0.95));

            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
        }

        .login-brand::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.10);
            top: -180px;
            left: -180px;
        }

        .login-brand::after {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: rgba(14, 165, 233, 0.08);
            bottom: -200px;
            right: -150px;
        }

        .brand-content {
            position: relative;
            z-index: 2;
            max-width: 620px;
            width: 100%;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 55px;
        }

        .brand-logo-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            background: #2563eb;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 25px;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.35);
        }

        .brand-logo-text {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand-logo-text span {
            display: block;
            color: #93c5fd;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 1.5px;
            margin-top: 3px;
        }

        .brand-title {
            font-size: clamp(38px, 4vw, 58px);
            line-height: 1.08;
            font-weight: 800;
            letter-spacing: -2px;
            margin-bottom: 22px;
        }

        .brand-title span {
            color: #60a5fa;
        }

        .brand-description {
            color: #cbd5e1;
            font-size: 16px;
            line-height: 1.8;
            max-width: 500px;
            margin-bottom: 40px;
        }

        /* Warehouse Illustration */

        .warehouse-illustration {
            margin-top: 30px;
            position: relative;
            height: 180px;
            max-width: 520px;
        }

        .warehouse-building {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 130px;
            border-radius: 8px 8px 0 0;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.10);
        }

        .warehouse-roof {
            position: absolute;
            left: -15px;
            top: -35px;
            width: calc(100% + 30px);
            height: 45px;
            background: #334155;
            clip-path: polygon(5% 100%, 12% 0, 88% 0, 95% 100%);
        }

        .warehouse-door {
            position: absolute;
            bottom: 0;
            left: 42%;
            width: 90px;
            height: 95px;
            background: #0f172a;
            border: 5px solid #475569;
            border-bottom: none;
        }

        .rack {
            position: absolute;
            bottom: 18px;
            width: 100px;
            height: 80px;
            border-left: 5px solid #64748b;
            border-right: 5px solid #64748b;
        }

        .rack::before,
        .rack::after {
            content: "";
            position: absolute;
            left: -5px;
            width: 100px;
            height: 5px;
            background: #64748b;
        }

        .rack::before {
            top: 25px;
        }

        .rack::after {
            top: 52px;
        }

        .rack-1 {
            left: 35px;
        }

        .rack-2 {
            right: 35px;
        }

        .box {
            position: absolute;
            width: 18px;
            height: 15px;
            background: #3b82f6;
            border-radius: 2px;
        }

        .box-1 {
            bottom: 45px;
            left: 60px;
        }

        .box-2 {
            bottom: 72px;
            left: 85px;
        }

        .box-3 {
            bottom: 45px;
            right: 60px;
        }

        .box-4 {
            bottom: 72px;
            right: 85px;
        }

        /* =========================
           RIGHT SIDE
        ========================= */

        .login-panel {
            width: 45%;
            min-height: 100vh;
            background: #ffffff;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 40px;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
        }

        .mobile-logo {
            display: none;
        }

        .login-header {
            margin-bottom: 35px;
        }

        .login-header h1 {
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -1px;
            margin-bottom: 10px;
        }

        .login-header p {
            color: #64748b;
            font-size: 14px;
            margin: 0;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 15px;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            height: 52px;
            padding: 0 16px 0 45px;

            border: 1px solid #e2e8f0;
            border-radius: 10px;

            background: #f8fafc;
            color: #0f172a;

            font-family: 'Inter', sans-serif;
            font-size: 14px;

            outline: none;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            background: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.10);
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);

            border: none;
            background: transparent;
            color: #94a3b8;

            cursor: pointer;
            padding: 5px;
        }

        .password-toggle:hover {
            color: #475569;
        }

        .login-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 5px 0 25px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;

            color: #64748b;
            font-size: 13px;
        }

        .remember-me input {
            width: 16px;
            height: 16px;
            accent-color: #2563eb;
        }

        .forgot-password {
            color: #2563eb;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            height: 52px;

            border: none;
            border-radius: 10px;

            background: #2563eb;
            color: white;

            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 700;

            cursor: pointer;

            transition: all 0.2s ease;
        }

        .btn-login:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.22);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .login-footer {
            text-align: center;
            margin-top: 35px;
            padding-top: 25px;
            border-top: 1px solid #f1f5f9;
        }

        .login-footer p {
            margin: 0;
            color: #94a3b8;
            font-size: 11px;
        }

        .error-message {
            color: #dc2626;
            font-size: 12px;
            margin-top: 7px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {

            .login-brand {
                display: none;
            }

            .login-panel {
                width: 100%;
                padding: 30px 20px;
            }

            .mobile-logo {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 12px;
                margin-bottom: 45px;
            }

            .mobile-logo-icon {
                width: 45px;
                height: 45px;
                border-radius: 12px;
                background: #2563eb;

                display: flex;
                align-items: center;
                justify-content: center;

                color: white;
            }

            .mobile-logo span {
                font-size: 18px;
                font-weight: 800;
                color: #0f172a;
            }
        }

        @media (max-width: 480px) {

            .login-panel {
                padding: 25px 18px;
            }

            .login-header h1 {
                font-size: 27px;
            }

            .login-options {
                align-items: flex-start;
                gap: 15px;
            }

            .forgot-password {
                text-align: right;
            }
        }
    </style>
</head>

<body>
    <div id="app">
        <div class="login-wrapper">
            <section class="login-brand">

                <div class="brand-content">

                    <div class="brand-logo">

                        <div class="brand-logo-icon">
                            <i class="fa-solid fa-warehouse"></i>
                        </div>

                        <div class="brand-logo-text">
                            WAREHOUSE
                            <span>MANAGEMENT SYSTEM</span>
                        </div>

                    </div>

                    <h2 class="brand-title">
                        Manage Your
                        <span>Warehouse</span>
                        Smarter.
                    </h2>

                    <p class="brand-description">
                        Kelola stock, rak, barang masuk, barang keluar,
                        dan aktivitas gudang secara lebih terstruktur
                        dalam satu sistem.
                    </p>

                    <div class="warehouse-illustration">

                        <div class="warehouse-building">

                            <div class="warehouse-roof"></div>

                            <div class="rack rack-1"></div>
                            <div class="rack rack-2"></div>

                            <div class="warehouse-door"></div>

                            <div class="box box-1"></div>
                            <div class="box box-2"></div>
                            <div class="box box-3"></div>
                            <div class="box box-4"></div>

                        </div>

                    </div>

                </div>

            </section>


            <!-- =========================
                 LOGIN PANEL
            ========================== -->

            <section class="login-panel">

                <div class="login-container">

                    <!-- Mobile Logo -->

                    <div class="mobile-logo">

                        <div class="mobile-logo-icon">
                            <i class="fa-solid fa-warehouse"></i>
                        </div>

                        <span>WMS</span>

                    </div>


                    <!-- Content dari halaman login -->

                    @yield('content')


                    <!-- Footer -->

                    <div class="login-footer">

                        <p>
                            Warehouse Management System
                            &copy; {{ date('Y') }}
                        </p>

                    </div>

                </div>

            </section>

        </div>

    </div>

    <!-- Password Toggle -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const passwordInput = document.querySelector('input[type="password"]');

            if (!passwordInput) return;

            const wrapper = passwordInput.closest('.input-wrapper');

            if (!wrapper) return;

            const toggle = document.createElement('button');

            toggle.type = 'button';
            toggle.className = 'password-toggle';
            toggle.innerHTML = '<i class="fa-solid fa-eye"></i>';

            wrapper.appendChild(toggle);

            toggle.addEventListener('click', function() {

                if (passwordInput.type === 'password') {

                    passwordInput.type = 'text';

                    toggle.innerHTML =
                        '<i class="fa-solid fa-eye-slash"></i>';

                } else {

                    passwordInput.type = 'password';

                    toggle.innerHTML =
                        '<i class="fa-solid fa-eye"></i>';
                }

            });

        });
    </script>

</body>

</html>
