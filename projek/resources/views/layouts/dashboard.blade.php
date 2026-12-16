
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Purple Space</title>
    <style>

/* CRUD PRODUK */

.product-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

.product-table th,
.product-table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #eeeaf5;
    font-size: 14px;
}

.product-table th {
    color: #7653d6;
    background: #f8f5ff;
}

.product-table tr:hover {
    background: #fcfaff;
}

.product-actions {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
}

.action-btn {
    display: inline-block;
    padding: 8px 12px;
    border-radius: 9px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 12px;
}

.btn-detail {
    background: #eee8ff;
    color: #7653d6;
}

.btn-edit {
    background: #e5f2ff;
    color: #2766a5;
}

.btn-delete {
    background: #ffe8e8;
    color: #c03939;
}

.btn-add {
    display: inline-block;
    padding: 12px 18px;
    background: #7653d6;
    color: white;
    border-radius: 11px;
    text-decoration: none;
    font-size: 14px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    font-size: 14px;
}

.form-control {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #e5dff0;
    border-radius: 10px;
    outline: none;
    font-family: inherit;
    font-size: 14px;
}

.form-control:focus {
    border-color: #7653d6;
    box-shadow: 0 0 0 3px #7653d61a;
}

.btn-submit {
    padding: 12px 20px;
    background: #7653d6;
    color: white;
    border: none;
    border-radius: 10px;
    cursor: pointer;
}

.btn-cancel {
    padding: 12px 20px;
    background: #eeeaf5;
    color: #493080;
    border-radius: 10px;
    text-decoration: none;
    font-size: 14px;
}

.form-error {
    color: #c03939;
    font-size: 12px;
    margin-top: 5px;
}

.table-wrapper {
    overflow-x: auto;
}

@media (max-width: 600px) {
    .content-panel {
        padding: 16px;
    }
}

        :root {
            --purple: #7653d6;
            --deep: #38246e;
            --bg: #f7f5fc;
            --text: #30284a;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 250px;
            padding: 28px 18px;
            background: linear-gradient(180deg, #7653d6, #38246e);
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            padding: 0 12px 32px;
        }

        .brand span { color: #e1d4ff; }

        .nav-label {
            padding: 0 12px;
            color: #d8ccf7;
            font-size: 11px;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .nav-link {
            display: block;
            color: #eee8ff;
            text-decoration: none;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 12px;
            transition: .2s;
        }

        .nav-link:hover, .nav-link.active {
            color: white;
            background: rgba(255,255,255,.18);
        }

        .sidebar-bottom { margin-top: auto; }

        .logout-button {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(255,255,255,.4);
            background: transparent;
            color: white;
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .topbar h1 { margin: 0 0 6px; font-size: 26px; }
        .muted { color: #8a829e; font-size: 14px; }

        .profile {
            background: white;
            padding: 10px 16px;
            border-radius: 15px;
            box-shadow: 0 5px 20px #4430800a;
        }

        .welcome {
            padding: 30px;
            color: white;
            border-radius: 24px;
            background: linear-gradient(120deg, #7653d6, #a58bed);
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
        }

        .welcome h2 { font-size: 27px; margin: 0 0 10px; }
        .welcome p { margin: 0; color: #f0eaff; line-height: 1.7; }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .card {
            padding: 23px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 30px #4430800a;
        }

        .card-icon {
            display: inline-grid;
            place-items: center;
            width: 43px;
            height: 43px;
            border-radius: 14px;
            background: #f0eaff;
            font-size: 20px;
        }

        .card h3 { font-size: 15px; margin: 18px 0 8px; }
        .card p { color: #8a829e; font-size: 13px; line-height: 1.6; }

        .notice {
            margin-bottom: 18px;
            padding: 14px 18px;
            border-radius: 12px;
            background: #e6f8ee;
            color: #226b45;
        }

        .content-panel {
            background: white;
            padding: 24px;
            margin-top: 22px;
            border-radius: 20px;
        }

        .menu-toggle {
            display: none;
            border: 0;
            border-radius: 10px;
            padding: 10px 13px;
            background: #eee7ff;
            color: var(--deep);
            cursor: pointer;
        }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); transition: .25s; }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; padding: 20px; }
            .menu-toggle { display: inline-block; }
            .cards { grid-template-columns: 1fr; }
        }

        @media (max-width: 480px) {
            .topbar { align-items: flex-start; }
            .profile { display: none; }
            .welcome { padding: 23px; }
            .welcome h2 { font-size: 23px; }
        }
    </style>
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="brand">✦ Purple<span>Space</span></div>

        <div class="nav-label">MENU UTAMA</div>
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            ◈ &nbsp; Dashboard
        </a>


<a href="{{ route('products.index') }}"
   class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
    ▣ &nbsp; Kelola Produk
</a>


        <a href="{{ route('home') }}" class="nav-link">
            ⌂ &nbsp; Halaman Utama
        </a>

        <div class="sidebar-bottom">
            <div class="nav-label">AKUN</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-button" type="submit">
                    ↪ &nbsp; Keluar dari akun
                </button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div style="display:flex;align-items:center;gap:13px">
                <button class="menu-toggle" id="menuToggle"
                        aria-label="Buka menu">☰</button>
                <div>
                    <h1>@yield('heading', 'Dashboard')</h1>
                    <div class="muted">Selamat datang di ruang kerjamu.</div>
                </div>
            </div>

            <div class="profile">
                👤 {{ auth()->user()->name }}
            </div>
        </header>

        @if (session('success'))
            <div class="notice">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
    <div class="notice"
         style="background:#ffe8e8;color:#a83232;">
        Periksa kembali data yang kamu masukkan.
    </div>
@endif

        @yield('content')
    </main>

    <script>
        const toggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');

        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });

        document.addEventListener('click', (event) => {
            if (
                window.innerWidth <= 900 &&
                !sidebar.contains(event.target) &&
                !toggle.contains(event.target)
            ) {
                sidebar.classList.remove('open');
            }
        });
    </script>
</body>
</html>
