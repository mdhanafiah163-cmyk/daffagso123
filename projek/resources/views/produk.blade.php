
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk — PurpleSpace</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            color: #38246e;
            background: #faf8ff;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            background: white;
        }

        .brand {
            font-size: 24px;
            font-weight: 800;
        }

        .brand span { color: #9676e8; }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 26px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #59447f;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #8968df;
        }

        .nav-menu .btn {
            background: #7653d6;
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
        }

        .hero {
            padding: 65px 20px 40px;
            text-align: center;
            background: linear-gradient(130deg, #f6f1ff, #e9dfff);
        }

        .hero span {
            color: #8968df;
            font-weight: 700;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 48px);
            margin: 15px 0;
        }

        .hero p {
            max-width: 570px;
            margin: auto;
            line-height: 1.8;
            color: #7d7394;
        }

        .products {
            max-width: 1100px;
            margin: auto;
            padding: 45px 22px 70px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        .product-card {
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 10px 35px #4430800c;
            transition: transform .2s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-art {
            min-height: 175px;
            display: grid;
            place-items: center;
            font-size: 65px;
            background: linear-gradient(135deg, #eee5ff, #dcd0ff);
        }

        .product-card:nth-child(2) .product-art {
            background: linear-gradient(135deg, #fceafa, #eed7ff);
        }

        .product-card:nth-child(3) .product-art {
            background: linear-gradient(135deg, #e2f7f0, #d9e7ff);
        }

        .product-info { padding: 23px; }

        .category {
            color: #8968df;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .product-info h2 {
            font-size: 20px;
            margin: 12px 0 8px;
        }

        .product-info p {
            font-size: 14px;
            color: #7d7394;
            line-height: 1.7;
        }

        .detail {
            display: inline-block;
            margin-top: 10px;
            padding: 11px 16px;
            border-radius: 10px;
            background: #f0eaff;
            color: #7653d6;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        footer {
            padding: 24px;
            text-align: center;
            color: #8a829e;
            background: white;
        }

        @media (max-width: 750px) {
            .products { grid-template-columns: 1fr; max-width: 450px; }
            nav { padding: 18px; }
            .nav-menu { gap: 12px; }
            .nav-menu a { font-size: 13px; }
            .brand { font-size: 19px; }
        }
    </style>
</head>

<body>
    <nav>
        <div class="brand">✦ Purple<span>Space</span></div>

        <div class="nav-menu">
            <a href="{{ route('home') }}">Home</a>
            <a class="active" href="{{ route('produk') }}">Produk</a>
            <!DOCTYPE html>

        </div>
    </nav>

    <section class="hero">
        <span>✦ KOLEKSI KAMI</span>
        <h1>Temukan Produk Favoritmu</h1>
        <p>
            Jelajahi koleksi pilihan dengan pengalaman website yang
            sederhana, nyaman, dan elegan.
        </p>
    </section>

    <section class="products">
        <article class="product-card">
            <div class="product-art">💻</div>
            <div class="product-info">
                <span class="category">Digital</span>
                <h2>Digital Workspace</h2>
                <p>Ruang kerja digital untuk membantu aktivitasmu menjadi lebih teratur.</p>
                <a class="detail" href="{{ route('register') }}">Jelajahi →</a>
            </div>
        </article>

        <article class="product-card">
            <div class="product-art">🎨</div>
            <div class="product-info">
                <span class="category">Kreativitas</span>
                <h2>Creative Collection</h2>
                <p>Koleksi inspirasi untuk mendukung kreativitas dan ide-ide baru.</p>
                <a class="detail" href="{{ route('register') }}">Jelajahi →</a>
            </div>
        </article>

        <article class="product-card">
            <div class="product-art">✨</div>
            <div class="product-info">
                <span class="category">Premium</span>
                <h2>Premium Experience</h2>
                <p>Pengalaman digital yang dirancang agar lebih praktis dan nyaman.</p>
                <a class="detail" href="{{ route('register') }}">Jelajahi →</a>
            </div>
        </article>
    </section>

    <footer>
        © {{ date('Y') }} PurpleSpace. Dibuat dengan penuh kreativitas.
    </footer>
</body>
</html>
