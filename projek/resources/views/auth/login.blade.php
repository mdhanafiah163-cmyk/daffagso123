<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Purple Space</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center;
            font-family: 'Segoe UI', sans-serif; background: #f7f5fc; color: #30284a;
        }
        .box { width: 100%; max-width: 400px; background: #fff; padding: 32px; border-radius: 20px;
               box-shadow: 0 8px 30px #4430801a; }
        h1 { margin: 0 0 20px; color: #7653d6; }
        label { display: block; margin: 14px 0 6px; font-weight: 600; font-size: 14px; }
        input { width: 100%; padding: 12px 14px; border: 1px solid #e5dff0; border-radius: 10px; font-size: 14px; }
        button { width: 100%; margin-top: 20px; padding: 12px; border: 0; border-radius: 10px;
                 background: #7653d6; color: #fff; cursor: pointer; font-size: 15px; }
        .err { color: #c03939; font-size: 12px; margin-top: 5px; }
        .ok { background: #e6f8ee; color: #226b45; padding: 12px; border-radius: 10px; margin-bottom: 14px; }
        p { text-align: center; font-size: 14px; }
        a { color: #7653d6; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Masuk</h1>

        @if (session('success')) <div class="ok">{{ session('success') }}</div> @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email') <div class="err">{{ $message }}</div> @enderror

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Masuk</button>
        </form>

        <p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
        <p><a href="{{ route('home') }}">← Kembali ke beranda</a></p>
    </div>
</body>
</html>