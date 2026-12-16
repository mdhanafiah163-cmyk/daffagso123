
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aurora — Bloom Beautifully')</title>
    <meta name="theme-color" content="#fcf8ff">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap');

        :root {
            --purple: #9165d9;
            --purple-dark: #7046b5;
            --pink: #f2c6df;
            --ink: #40334f;
            --muted: #91849e;
            --bg: #fdf9ff;
            --white: #fff;
            --line: #eee4f5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            background: var(--bg);
            line-height: 1.7;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input {
            font: inherit;
        }

        button, a {
            -webkit-tap-highlight-color: transparent;
        }

        /* NAVBAR TEMPLATE */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(253, 249, 255, .91);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--line);
        }

        .nav-container {
            width: min(1160px, calc(100% - 44px));
            min-height: 78px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            color: #59416d;
            white-space: nowrap;
        }

        .logo span {
            color: var(--purple);
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 34px;
        }

        .nav-link {
            color: #81748e;
            font-size: 13px;
            font-weight: 700;
            transition: .25s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--purple-dark);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-login {
            color: var(--purple-dark);
            font-size: 13px;
            font-weight: 700;
        }

        .nav-register {
            padding: 11px 19px;
            background: var(--purple);
            color: white;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            transition: .25s;
        }

        .nav-register:hover {
            background: var(--purple-dark);
            transform: translateY(-2px);
        }

        .menu-toggle {
            display: none;
            width: 43px;
            height: 43px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: white;
            color: var(--purple);
            font-size: 22px;
            cursor: pointer;
        }

        /* BUTTONS */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 23px;
            border-radius: 30px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .25s;
        }

        .btn:hover {
            transform: translateY(-3px);
        }

        .btn-primary {
            background: linear-gradient(120deg, #a17ae8, #7950c5);
            color: white;
            box-shadow: 0 10px 25px #9165d92c;
        }

        .btn-primary:hover {
            box-shadow: 0 12px 30px #9165d950;
        }

        .btn-outline {
            border-color: #e5d7f0;
            background: #ffffffad;
            color: #72558e;
        }

        .btn-full {
            width: 100%;
            margin-top: 18px;
        }

        /* LANDING PAGE */

        .hero {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 85% 25%, #f2d8f0 0, transparent 35%),
                radial-gradient(ellipse at 15% 90%, #e8dcff 0, transparent 40%),
                #fdf9ff;
        }

        .hero-container {
            width: min(1160px, calc(100% - 44px));
            min-height: 610px;
            padding: 70px 0 75px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            align-items: center;
            gap: 40px;
        }

        .eyebrow, .section-label {
            display: inline-block;
            color: #9675bd;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .eyebrow {
            padding: 9px 15px;
            border: 1px solid #e9d9f2;
            background: #ffffffa8;
            border-radius: 30px;
        }

        .hero h1 {
            margin: 25px 0 18px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(43px, 5.3vw, 70px);
            line-height: 1.15;
            letter-spacing: -2px;
        }

        .hero h1 em {
            color: var(--purple);
            font-weight: 500;
        }

        .hero-description {
            max-width: 465px;
            color: var(--muted);
            font-size: 14px;
            line-height: 2;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
            margin-top: 28px;
        }

        .hero-note {
            margin-top: 28px;
            color: #a092ad;
            font-size: 11px;
        }

        .hero-note span {
            color: #c98cba;
            margin-right: 7px;
        }

        .hero-visual {
            position: relative;
            display: grid;
            place-items: center;
            min-height: 430px;
        }

        .flower-card {
            position: relative;
            z-index: 2;
            width: min(350px, 82%);
            padding: 22px;
            border: 1px solid white;
            border-radius: 26px;
            background: linear-gradient(145deg, white, #fff6fd);
            box-shadow: 0 25px 70px #77528c20;
            transform: rotate(-3deg);
            transition: .4s;
        }

        .flower-card:hover {
            transform: rotate(0) translateY(-5px);
        }

        .flower-top {
            display: flex;
            justify-content: space-between;
            color: #a18bb4;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .flower-illustration {
            position: relative;
            height: 220px;
            margin: 15px 0;
            display: grid;
            place-items: center;
            overflow: hidden;
            border-radius: 18px;
            background: linear-gradient(145deg, #f5eaff, #ffe9f3);
        }

        .flower-ring {
            position: absolute;
            width: 160px;
            height: 160px;
            border: 1px solid #d8b9ed;
            border-radius: 50%;
        }

        .flower-symbol {
            position: relative;
            z-index: 1;
            color: #b78ce5;
            font-size: 125px;
            line-height: 1;
            text-shadow: 0 10px 30px #b78ce544;
            animation: float 4s ease-in-out infinite;
        }

        .spark {
            position: absolute;
            color: #b28ad2;
            font-size: 25px;
        }

        .spark-one { top: 30px; left: 40px; }
        .spark-two { top: 50px; right: 40px; }
        .spark-three { bottom: 25px; left: 65px; }

        .flower-message {
            padding: 4px;
        }

        .flower-message small {
            color: #ac8ec6;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .flower-message h3 {
            margin: 8px 0;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            line-height: 1.3;
        }

        .flower-message p {
            color: #9b8da5;
            font-size: 10px;
        }

        .floating-note {
            position: absolute;
            z-index: 3;
            padding: 13px 17px;
            border: 1px solid white;
            border-radius: 14px;
            background: #ffffffed;
            box-shadow: 0 12px 35px #80669b20;
            color: #6d5680;
            font-size: 11px;
            animation: float 4s ease-in-out infinite;
        }

        .note-left { top: 20%; left: 0; }
        .note-right { right: 0; bottom: 18%; animation-delay: -2s; }

        /* PRODUCT SECTION */

        .products {
            padding: 100px 22px;
            background: white;
        }

        .section-heading {
            max-width: 580px;
            margin: 0 auto 45px;
            text-align: center;
        }

        .section-heading h2, .cta h2 {
            margin: 15px 0;
            font-family: 'Playfair Display', serif;
            font-size: clamp(34px, 4vw, 49px);
            line-height: 1.25;
        }

        .section-heading h2 em {
            color: var(--purple);
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
        }

        .product-grid {
            width: min(1060px, 100%);
            margin: auto;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .product-card {
            padding: 28px;
            border-radius: 22px;
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 18px 40px #65507812;
        }

        .lilac { background: #f5efff; }
        .peach { background: #fff0f3; }
        .green { background: #edf7f0; }

        .product-icon {
            display: grid;
            place-items: center;
            width: 50px;
            height: 50px;
            margin-bottom: 22px;
            border-radius: 15px;
            background: #ffffffb8;
            color: var(--purple);
            font-size: 25px;
        }

        .product-card small {
            color: #a194b0;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .product-card h3 {
            margin: 8px 0;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
        }

        .product-card p {
            min-height: 78px;
            color: #8a7f94;
            font-size: 12px;
            line-height: 1.9;
        }

        .product-link {
            display: inline-block;
            margin-top: 18px;
            color: var(--purple-dark);
            font-size: 11px;
            font-weight: 800;
        }

        /* CALL TO ACTION AND FOOTER */

        .cta {
            position: relative;
            overflow: hidden;
            padding: 85px 22px;
            text-align: center;
            color: white;
            background: linear-gradient(130deg, #8b68c8, #ac80c8, #d39ab9);
        }

        .cta .section-label {
            color: #f7eaff;
        }

        .cta h2 em {
            color: #ffe7f5;
        }

        .cta p {
            max-width: 420px;
            margin: 0 auto 25px;
            color: #f8efff;
            font-size: 13px;
        }

        .btn-light {
            background: white;
            color: #7450be;
        }

        .footer {
            padding: 28px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            background: #fffafd;
        }

        .footer p, .footer small {
            color: #998da3;
            font-size: 11px;
        }

        /* LOGIN & REGISTER */

        .auth-page {
            min-height: calc(100vh - 78px);
            padding: 45px 22px 65px;
            background:
                radial-gradient(ellipse at 10% 20%, #f0e3ff, transparent 38%),
                radial-gradient(ellipse at 90% 80%, #ffe8f2, transparent 35%),
                var(--bg);
        }

        .auth-wrapper {
            width: min(1020px, 100%);
            margin: auto;
            display: grid;
            grid-template-columns: .88fr 1.12fr;
            overflow: hidden;
            border: 1px solid white;
            border-radius: 28px;
            background: #ffffffed;
            box-shadow: 0 25px 80px #77528c16;
            animation: fadeUp .65s ease both;
        }

        .auth-art {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 570px;
            padding: 36px;
            overflow: hidden;
            color: white;
            background: linear-gradient(145deg, #c7a9ed, #a88bd5 52%, #d5a4c7);
        }

        .auth-art::after {
            content: '✿';
            position: absolute;
            right: -45px;
            bottom: -100px;
            color: #ffffff18;
            font-size: 300px;
        }

        .auth-art .logo {
            position: relative;
            z-index: 1;
            color: white;
        }

        .auth-art-content {
            position: relative;
            z-index: 1;
            margin: auto 0;
        }

        .big-flower {
            margin-bottom: 20px;
            font-size: 75px;
            line-height: 1.2;
        }

        .auth-art h2 {
            margin: 16px 0;
            font-family: 'Playfair Display', serif;
            font-size: 39px;
            line-height: 1.25;
        }

        .auth-art-content p {
            color: #fff8ff;
            font-size: 13px;
            line-height: 2;
        }

        .art-footer {
            position: relative;
            z-index: 1;
            padding-top: 18px;
            border-top: 1px solid #ffffff55;
            font-size: 12px;
        }

        .auth-form {
            align-self: center;
            padding: 45px 48px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 25px;
            color: #8e7b9e;
            font-size: 11px;
            font-weight: 600;
        }

        .back-link:hover {
            color: var(--purple-dark);
        }

        .form-heading {
            margin-bottom: 25px;
        }

        .mini-logo {
            display: block;
            color: var(--purple);
            font-size: 27px;
        }

        .form-heading h1 {
            margin: 8px 0;
            font-family: 'Playfair Display', serif;
            font-size: 31px;
            line-height: 1.3;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 12px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #5d4b6c;
            font-size: 12px;
            font-weight: 700;
        }

        .form-group > input,
        .password-field input {
            display: block;
            width: 100%;
            height: 48px;
            padding: 0 13px;
            border: 1px solid #e9e0ef;
            border-radius: 11px;
            outline: none;
            background: #fffaff;
            color: var(--ink);
            font-size: 12px;
            transition: .2s;
        }

        .form-group input:focus {
            border-color: #a78bfa;
            box-shadow: 0 0 0 3px #a78bfa20;
        }

        .form-group input::placeholder {
            color: #b2a6bb;
        }

        .password-field {
            position: relative;
        }

        .password-field input {
            padding-right: 95px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #8a64c0;
            font-size: 10px;
            font-weight: 800;
            cursor: pointer;
        }

        .remember {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            color: #897d93;
            font-size: 11px;
            line-height: 1.7;
        }

        .remember input {
            width: 14px;
            height: 14px;
            margin-top: 4px;
            accent-color: var(--purple);
        }

        .switch-auth {
            margin-top: 22px;
            text-align: center;
            color: #96899f;
            font-size: 11px;
        }

        .switch-auth a {
            color: #885ac7;
            font-weight: 800;
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px;
            border: 1px solid #f3c4d4;
            border-radius: 11px;
            background: #fff1f5;
            color: #a53b64;
            font-size: 12px;
        }

        /* ANIMATION */

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-9px); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .nav-menu { gap: 20px; }
            .hero-container { gap: 15px; }
            .hero h1 { font-size: 51px; }
            .auth-form { padding: 35px 28px; }
            .auth-art { padding: 28px; }
        }

        @media (max-width: 680px) {
            .nav-container {
                width: calc(100% - 32px);
                min-height: 70px;
            }

            .menu-toggle { display: block; }

            .nav-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                padding: 22px;
                flex-direction: column;
                align-items: stretch;
                gap: 20px;
                border-bottom: 1px solid var(--line);
                background: #fffaff;
                box-shadow: 0 15px 25px #77528c10;
            }

            .nav-menu.show { display: flex; }

            .nav-actions {
                padding-top: 15px;
                border-top: 1px solid var(--line);
                flex-direction: column;
                align-items: stretch;
            }

            .nav-login, .nav-register { text-align: center; }

            .hero-container {
                width: calc(100% - 38px);
                grid-template-columns: 1fr;
                padding: 50px 0 60px;
            }

            .hero h1 {
                font-size: clamp(43px, 11vw, 58px);
            }

            .hero-description { font-size: 13px; }
            .hero-visual { min-height: 400px; }
            .flower-card { width: min(330px, 80%); }
            .note-left { left: 0; }
            .note-right { right: 0; }

            .products { padding: 75px 20px; }

            .product-grid {
                max-width: 430px;
                grid-template-columns: 1fr;
            }

            .product-card p { min-height: auto; }
            .cta { padding: 70px 22px; }

            .footer {
                flex-direction: column;
                text-align: center;
            }

            .auth-page { padding: 22px 14px 40px; }

            .auth-wrapper {
                grid-template-columns: 1fr;
                border-radius: 22px;
            }

            .auth-art { min-height: 290px; padding: 24px; }

            .big-flower {
                margin: 15px 0 5px;
                font-size: 45px;
            }

            .auth-art h2 { font-size: 30px; }
            .auth-art-content p { font-size: 12px; }
            .art-footer { margin-top: 20px; }

            .auth-form { padding: 28px 22px; }
            .form-heading h1 { font-size: 28px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                scroll-behavior: auto !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="{{ route('home') }}" class="logo">
                <span>✿</span> Aurora.
            </a>

            <button class="menu-toggle" id="menuToggle"
                type="button" aria-label="Buka menu"
                aria-expanded="false" aria-controls="navMenu">
                ☰
            </button>

            <div class="nav-menu" id="navMenu">
                <a href="{{ route('home') }}"
                   class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    Home
                </a>

                <a href="{{ route('home') }}#produk" class="nav-link">
                    Produk
                </a>

                <div class="nav-actions">
                  @guest
    <a href="{{ route('login') }}" class="nav-login">
        Masuk
    </a>
@endguest

                   
@auth
    <a href="{{ route('dashboard') }}" class="nav-register">
        Dashboard ↗
    </a>
@else
    <a href="{{ route('register') }}" class="nav-register">
        Daftar Sekarang ↗
    </a>
@endauth

                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script>
        // Mobile navbar
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');

        if (menuToggle && navMenu) {
            menuToggle.addEventListener('click', function () {
                const opened = navMenu.classList.toggle('show');

                menuToggle.textContent = opened ? '✕' : '☰';
                menuToggle.setAttribute('aria-expanded', String(opened));
            });

            navMenu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    navMenu.classList.remove('show');
                    menuToggle.textContent = '☰';
                    menuToggle.setAttribute('aria-expanded', 'false');
                });
            });
        }

        // Show/hide password
        function togglePassword(id, button) {
            const input = document.getElementById(id);

            if (!input) return;

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Sembunyikan' : 'Lihat';
        }
    </script>
</body>
</html>
