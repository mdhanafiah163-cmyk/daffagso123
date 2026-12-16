
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Aurora</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="dashboard-page">

    <aside class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="logo">
            <span class="brand-icon">✿</span> Aurora
        </a>

        <div class="sidebar-label">MENU UTAMA</div>

        <nav class="side-nav">
            <a href="{{ route('dashboard') }}" class="side-link active">
                <span>▦</span> Dashboard
            </a>
            <a href="#aktivitas" class="side-link">
                <span>◷</span> Aktivitas
            </a>
            <a href="#statistik" class="side-link">
                <span>▥</span> Statistik
            </a>
        </nav>

        <div class="sidebar-label">PREFERENSI</div>

        <nav class="side-nav">
            <a href="#profil" class="side-link">
                <span>♙</span> Profil Saya
            </a>
            <a href="#pengaturan" class="side-link">
                <span>⚙</span> Pengaturan
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-note">
                <span class="note-icon">✧</span>
                <h4>Tetap Bertumbuh!</h4>
                <p>Setiap langkah kecil membawamu lebih dekat ke tujuan.</p>
            </div>

            <div class="sidebar-user">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="user-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Member Aurora</span>
                </div>
                <span class="online-dot"></span>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    ↪ Keluar dari akun
                </button>
            </form>
        </div>
    </aside>

    <main class="dashboard-main">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" id="menuToggle"
                    type="button" aria-label="Buka menu">☰</button>
                <div>
                    <span class="eyebrow">RUANG PRIBADIMU</span>
                    <h2>Dashboard</h2>
                </div>
            </div>

            <div class="topbar-right">
                <div class="date-chip">
                    <span>◷</span>
                    {{ now()->translatedFormat('d F Y') }}
                </div>
                <div class="avatar top-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <section class="welcome-banner">
            <div class="welcome-text">
                <span class="welcome-tag">✦ SELAMAT DATANG KEMBALI</span>
                <h1>Halo, {{ auth()->user()->name }}! 👋</h1>
                <p>
                    Senang melihatmu kembali. Mari jadikan hari ini
                    lebih produktif, bermakna, dan penuh inspirasi.
                </p>
                <a href="#aktivitas" class="btn banner-btn">
                    Jelajahi Dashboard →
                </a>
            </div>

            <div class="welcome-illustration">
                <div class="sun"></div>
                <div class="flower-art">✿</div>
                <div class="floating-star star-one">✦</div>
                <div class="floating-star star-two">✧</div>
                <div class="illustration-caption">A new day, a new beginning</div>
            </div>
        </section>

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <section class="section-heading" id="statistik">
            <div>
                <h2>Ringkasan Kamu</h2>
                <p>Informasi akun dan ruang aktivitasmu.</p>
            </div>
            <span class="status-pill">● Akun aktif</span>
        </section>

        <section class="summary-grid">
            <article class="summary-card">
                <div class="summary-top">
                    <span class="summary-icon lilac">♙</span>
                    <span class="trend">✓ Aktif</span>
                </div>
                <p>Status Akun</p>
                <h3>Terverifikasi Login</h3>
                <span class="card-caption">Kamu berhasil masuk ke Aurora.</span>
            </article>

            <article class="summary-card">
                <div class="summary-top">
                    <span class="summary-icon peach">✿</span>
                    <span class="trend">Member</span>
                </div>
                <p>Keanggotaan</p>
                <h3>Aurora Member</h3>
                <span class="card-caption">Selamat menjadi bagian komunitas.</span>
            </article>

            <article class="summary-card">
                <div class="summary-top">
                    <span class="summary-icon mint">◷</span>
                    <span class="trend">Tersimpan</span>
                </div>
                <p>Bergabung Sejak</p>
                <h3>{{ auth()->user()->created_at?->format('d M Y') ?? '-' }}</h3>
                <span class="card-caption">Tanggal akun kamu dibuat.</span>
            </article>
        </section>

        <section class="content-grid" id="aktivitas">
            <article class="panel activity-panel">
                <div class="panel-heading">
                    <div>
                        <h2>Aktivitas Terbaru</h2>
                        <p>Informasi sesi akunmu.</p>
                    </div>
                    <span class="panel-symbol">✧</span>
                </div>

                <div class="activity-item">
                    <span class="activity-icon lilac">✓</span>
                    <div>
                        <h4>Login berhasil</h4>
                        <p>Kamu telah masuk ke dashboard Aurora.</p>
                    </div>
                    <span class="activity-time">Sekarang</span>
                </div>

                <div class="activity-item">
                    <span class="activity-icon peach">♙</span>
                    <div>
                        <h4>Informasi profil</h4>
                        <p>{{ auth()->user()->email }}</p>
                    </div>
                    <span class="activity-time">Akun</span>
                </div>

                <div class="activity-item">
                    <span class="activity-icon mint">✿</span>
                    <div>
                        <h4>Ruang Aurora</h4>
                        <p>Dashboard siap kamu jelajahi.</p>
                    </div>
                    <span class="activity-time">Hari ini</span>
                </div>
            </article>

            <article class="panel profile-panel" id="profil">
                <div class="panel-heading">
                    <div>
                        <h2>Profil Saya</h2>
                        <p>Informasi akun saat ini.</p>
                    </div>
                    <span class="panel-symbol">♡</span>
                </div>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <h3>{{ auth()->user()->name }}</h3>
                <p class="profile-email">{{ auth()->user()->email }}</p>
                <span class="profile-badge">✦ Aurora Member</span>

                <div class="profile-details">
                    <div>
                        <span>Nama pengguna</span>
                        <strong>{{ auth()->user()->name }}</strong>
                    </div>
                    <div>
                        <span>Email</span>
                        <strong>{{ auth()->user()->email }}</strong>
                    </div>
                </div>
            </article>
        </section>

        <footer class="dashboard-footer">
            <span>© {{ date('Y') }} Aurora</span>
            <span>Made with ♡ for a brighter day</span>
        </footer>
    </main>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('menuToggle');
        const overlay = document.getElementById('sidebarOverlay');

        function closeSidebar() {
            sidebar.classList.remove('sidebar-open');
            overlay.classList.remove('overlay-visible');
        }

        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('sidebar-open');
            overlay.classList.toggle('overlay-visible');
        });

        overlay.addEventListener('click', closeSidebar);

        document.querySelectorAll('.side-link').forEach(link => {
            link.addEventListener('click', closeSidebar);
        });
    </script>
</body>
</html>
