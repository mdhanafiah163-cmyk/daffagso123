<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PurpleSpace')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; color: #38246e; background: #faf8ff; }
        nav { display: flex; justify-content: space-between; align-items: center; padding: 22px 8%; background: white; flex-wrap: wrap; gap: 10px; }
        .brand { font-size: 24px; font-weight: 800; color: #38246e; text-decoration: none; }
        .brand span { color: #9676e8; }
        nav a { text-decoration: none; color: #59447f; margin-left: 24px; }
        nav a.btn { color: white; }
        .btn { display: inline-block; padding: 12px 20px; background: #7653d6; color: white; border-radius: 12px; text-decoration: none; border: 0; cursor: pointer; font-size: 14px; font-family: inherit; }
        .secondary { display: inline-block; padding: 12px 20px; border: 1px solid #d9cafa; border-radius: 12px; text-decoration: none; color: #7653d6; background: white; cursor: pointer; font-size: 14px; font-family: inherit; }
        .danger { color: #c0392b; border-color: #f3c4c0; }
        .sm { padding: 8px 14px; font-size: 13px; }
        .container { padding: 50px 8%; }
        h1 { margin: 0 0 8px; }
        p { color: #7d7394; line-height: 1.8; }

        .alert { background: #e9f9ee; color: #1e7e43; border-radius: 12px; padding: 12px 16px; margin-top: 18px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 22px; margin-top: 28px; }
        .card { background: white; border: 1px solid #e5d9ff; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; }
        .card h3 { margin: 0 0 6px; }
        .sku { font-size: 12px; color: #9676e8; }
        .price { font-size: 20px; font-weight: 800; color: #7653d6; margin: 10px 0; }
        .desc { flex: 1; font-size: 14px; margin: 0 0 16px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 12px; background: #f0eaff; color: #7653d6; }
        .badge.habis { background: #ffe8e8; color: #c0392b; }
        .detail-box { max-width: 700px; background: white; border: 1px solid #e5d9ff; border-radius: 20px; padding: 32px; margin-top: 20px; }
        .top-bar { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .actions form { margin: 0; }
        .empty { text-align: center; padding: 60px 0; }
        .pagination { margin-top: 30px; }
        footer { padding: 24px; text-align: center; color: #8a829e; }
        @media (max-width: 550px) { nav { padding: 14px 18px; } nav a { margin-left: 10px; font-size: 13px; } }
    </style>
</head>
<body>
<nav>
    <a href="{{ route('home') }}" class="brand">✦ Purple<span>Space</span></a>
    <div>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('produk') }}">Produk</a>
       @guest
    <a href="{{ route('login') }}">Login</a>
    <a href="{{ route('register') }}">Daftar</a>
@endguest

@auth
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('dashboard') }}">Dashboard Admin</a>
    @else
        <a href="{{ route('orders.index') }}">Riwayat Transaksi</a>
    @endif

    <form action="{{ route('logout') }}" method="POST" style="display:inline">
        @csrf
        <button type="submit">Logout ({{ auth()->user()->name }})</button>
    </form>
@endauth
    </div>
</nav>

@yield('content')

<footer>© {{ date('Y') }} PurpleSpace. Dibuat dengan penuh kreativitas.</footer>
</body>
</html>