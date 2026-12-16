
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register — PurpleSpace</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f7f3ff, #ece5ff);
            color: #38246e;
        }
        nav {
            display: flex; justify-content: space-between;
            align-items: center; padding: 22px 8%;
            background: rgba(255,255,255,.7);
        }
        nav strong { font-size: 23px; }
        nav a { color: #7653d6; text-decoration: none; margin-left: 20px; }
        .wrap { display: flex; justify-content: center; padding: 35px 18px; }
        .panel {
            width: 100%; max-width: 460px; padding: 34px;
            background: white; border-radius: 25px;
            box-shadow: 0 20px 60px #5c3ba51c;
        }
        h1 { margin: 0 0 10px; }
        .muted { color: #8a829e; line-height: 1.6; }
        label { display: block; margin: 15px 0 7px; font-size: 14px; }
        input {
            width: 100%; padding: 13px;
            border: 1px solid #e2dcef; border-radius: 12px;
            outline: none; font-size: 15px;
        }
        input:focus { border-color: #7653d6; }
        button {
            width: 100%; padding: 14px; margin-top: 22px;
            border: 0; border-radius: 12px; color: white;
            font-weight: 700; cursor: pointer; font-size: 15px;
            background: linear-gradient(100deg, #7653d6, #a58bed);
        }
        .error { color: #c03952; font-size: 13px; margin-top: 6px; }
        .notice {
            padding: 12px; background: #fff0f0;
            color: #b42335; border-radius: 10px; margin-top: 14px;
        }
        .foot { text-align: center; margin-top: 20px; font-size: 14px; }
        .foot a { color: #7653d6; font-weight: 700; }
    </style>
</head>
<body>
    <nav>
        <strong>✦ PurpleSpace</strong>
        <div>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('login') }}">Login</a>
        </div>
    </nav>

    <div class="wrap">
        <form class="panel" method="POST" action="{{ route('register.submit') }}">
            @csrf
            <h1>Buat akun baru 🌷</h1>
            <p class="muted">Bergabung dan mulai perjalananmu bersama kami.</p>

            @if ($errors->any())
                <div class="notice">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <label for="name">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="email">Alamat email</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}" required>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Password (minimal 8 karakter)</label>
            <input id="password" type="password" name="password"
                   minlength="8" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password_confirmation">Konfirmasi password</label>
            <input id="password_confirmation" type="password"
                   name="password_confirmation" minlength="8" required>

            <button type="submit">Daftar & Masuk →</button>

            <div class="foot">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login di sini</a>
            </div>
        </form>
    </div>
</body>
</html>
