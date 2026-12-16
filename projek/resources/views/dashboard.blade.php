
@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <section class="welcome">
        <h2>Halo, {{ auth()->user()->name }}! ✨</h2>
        <p>
            Senang melihatmu kembali. Semua aktivitasmu bisa
            dimulai dari satu tempat yang nyaman.
        </p>
    </section>

    <section class="cards">
        <article class="card">
            <div class="card-icon">👤</div>
            <h3>Profil Pengguna</h3>
            <p>
                Nama: {{ auth()->user()->name }}<br>
                Email: {{ auth()->user()->email }}
            </p>
        </article>

        <article class="card">
            <div class="card-icon">🔐</div>
            <h3>Akun Terlindungi</h3>
            <p>
                Kamu sudah masuk ke sistem.
                Halaman ini hanya dapat diakses oleh pengguna login.
            </p>
        </article>

        <article class="card">
            <div class="card-icon">🌷</div>
            <h3>Ruang Pribadi</h3>
            <p>
                Dashboard ini bisa dikembangkan lagi dengan
                fitur, statistik, dan pengaturan akun.
            </p>
        </article>
    </section>

    <section class="content-panel">
        <h3>Aktivitas Terbaru</h3>
        <p class="muted">
            Selamat datang di PurpleSpace! Akunmu sudah terhubung
            dengan database.
        </p>
    </section>
@endsection
