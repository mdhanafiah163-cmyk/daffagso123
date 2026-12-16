<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PurpleSpace — Home</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; font-family: 'Segoe UI', sans-serif;
            color: #38246e; background: #faf8ff;
        }
        nav {
            display: flex; justify-content: space-between;
            align-items: center; padding: 22px 8%;
            background: white;
        }
        .brand { font-size: 24px; font-weight: 800; }
        .brand span { color: #9676e8; }
        nav a { text-decoration: none; color: #59447f; margin-left: 24px; }
        nav a.btn { color: white; }
        .btn {
            display: inline-block; padding: 12px 20px;
            background: #7653d6; color: white;
            border-radius: 12px; text-decoration: none;
        }
        .hero {
            min-height: 75vh; display: flex; align-items: center;
            padding: 70px 10%;
            background: radial-gradient(circle at 85% 20%, #e5d9ff, transparent 35%),
                        linear-gradient(120deg, #faf8ff, #f0eaff);
        }
        .hero-content { max-width: 680px; }
        .tag {
            display: inline-block; padding: 9px 14px;
            background: white; color: #7653d6;
            border-radius: 30px; font-size: 13px;
        }
        h1 { font-size: clamp(38px, 6vw, 65px); line-height: 1.12; margin: 22px 0; }
        h1 span { color: #8968df; }
        p { color: #7d7394; line-height: 1.8; }
        .actions { display: flex; gap: 14px; margin-top: 28px; flex-wrap: wrap; }
        .secondary {
            display: inline-block; padding: 12px 20px;
            border: 1px solid #d9cafa; border-radius: 12px;
            text-decoration: none; color: #7653d6;
        }

        .nav-menu { display: flex; align-items: center; }

        /* Jam, hari & tanggal di samping tombol Daftar */
        .header-clock {
            display: flex; flex-direction: column; align-items: center;
            margin-left: 24px; padding: 6px 18px; line-height: 1.3; text-align: center;
            background: #f5f0ff; border: 1px solid #e5d9ff; border-radius: 14px;
        }
        .clock-time {
            font-size: 20px; font-weight: 800; color: #38246e;
            font-variant-numeric: tabular-nums;
        }
        .clock-meta { font-size: 12px; color: #7d7394; }
        .clock-meta #clock-day { color: #7653d6; font-weight: 600; }

        footer { padding: 24px; text-align: center; color: #8a829e; }
        @media (max-width: 550px) {
            nav { padding: 14px 18px; flex-wrap: wrap; gap: 10px; }
            nav a { margin-left: 10px; font-size: 13px; }
            .nav-menu { flex-wrap: wrap; justify-content: flex-end; row-gap: 8px; }
            .header-clock { margin-left: 10px; padding: 4px 10px; }
            .clock-time { font-size: 15px; }
            .clock-meta { font-size: 10px; }
            .brand { font-size: 19px; }
            .hero { padding: 55px 24px; }
        }
    </style>
</head>
<body>

<nav>
    <div class="brand">✦ Purple<span>Space</span></div>

    <div class="nav-menu">
        <a href="{{ url('/') }}">Home</a>
        @if (Route::has('produk'))
            <a href="{{ route('produk') }}">Produk</a>
        @endif

        @guest
            @if (Route::has('login'))
                <a href="{{ route('login') }}">Masuk</a>
            @endif
            @if (Route::has('register'))
                <a class="btn" href="{{ route('register') }}">Daftar</a>
            @endif
        @else
            @if (Route::has('dashboard'))
                <a class="btn" href="{{ route('dashboard') }}">Dashboard</a>
            @endif
        @endguest

        <div class="header-clock" aria-live="off">
            <div class="clock-time" id="clock-time">--:--:--</div>
            <div class="clock-meta">
                <span id="clock-day">Memuat…</span>, <span id="clock-date">&nbsp;</span>
            </div>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="hero-content">
        <span class="tag">✦ Ruang digital yang lebih nyaman</span>
        <h1>Mulai langkahmu di <span>ruang yang tepat.</span></h1>
        <p>
            Kelola akunmu dengan mudah melalui tampilan yang modern,
            sederhana, dan elegan. Daftar sekarang untuk mulai menggunakan
            dashboard pribadimu.
        </p>

        <div class="actions">
            @if (Route::has('register'))
                <a class="btn" href="{{ route('register') }}">Mulai Sekarang →</a>
            @endif
            @if (Route::has('login'))
                <a class="secondary" href="{{ route('login') }}">Saya Sudah Punya Akun</a>
            @endif
        </div>
    </div>
</section>
<section style="padding: 60px 8%;">
    <h2 style="margin:0 0 6px;">Produk Terbaru</h2>
    <p>Beberapa produk yang baru ditambahkan.</p>

    @if (isset($featured) && $featured->count())
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(230px,1fr)); gap:20px; margin-top:24px;">
            @foreach ($featured as $product)
                <div style="background:white; border:1px solid #e5d9ff; border-radius:18px; padding:22px;">
                    <h3 style="margin:0 0 6px;">{{ $product->nama }}</h3>
                    <div style="font-size:18px; font-weight:800; color:#7653d6; margin:8px 0;">
                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                    </div>
                    <a class="btn" href="{{ route('produk.detail', $product) }}">Lihat Detail</a>
                </div>
            @endforeach
        </div>
        <p style="margin-top:24px;"><a class="secondary" href="{{ route('produk') }}">Lihat Semua Produk →</a></p>
    @else
        <p>Belum ada produk.</p>
    @endif
</section>
<footer>© {{ date('Y') }} PurpleSpace. Dibuat dengan penuh kreativitas.</footer>

<script>
    // url() tidak error walaupun nama route belum terdaftar
    const API_WAKTU = @json(url('/api/waktu'));
    const TZ = 'Asia/Jakarta';
    let offset = 0; // selisih waktu server - waktu perangkat

    const el = {
        day:  document.getElementById('clock-day'),
        time: document.getElementById('clock-time'),
        date: document.getElementById('clock-date'),
    };

    async function sinkronWaktu() {
        try {
            const res = await fetch(API_WAKTU, {
                headers: { 'Accept': 'application/json' },
                cache: 'no-store'
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            offset = Number(data.timestamp) - Date.now();
        } catch (err) {
            console.error('Gagal mengambil waktu dari server:', err);
            // offset tetap, jam memakai waktu perangkat
        }
    }

    function tampilkanWaktu() {
        const now = new Date(Date.now() + offset);

        el.day.textContent = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long', timeZone: TZ
        }).format(now);

        el.time.textContent = new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit', minute: '2-digit', second: '2-digit',
            hourCycle: 'h23', timeZone: TZ
        }).format(now).replace(/\./g, ':') + ' WIB';

        el.date.textContent = new Intl.DateTimeFormat('id-ID', {
            day: 'numeric', month: 'long', year: 'numeric', timeZone: TZ
        }).format(now);
    }

    (async function () {
        tampilkanWaktu();                    // tampil dulu dari waktu perangkat
        await sinkronWaktu();
        tampilkanWaktu();
        setInterval(tampilkanWaktu, 1000);   // update tiap detik
        setInterval(sinkronWaktu, 60000);    // sinkron ulang tiap 1 menit
    })();
</script>

</body>
</html>