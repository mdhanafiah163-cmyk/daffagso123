@extends('layouts.public')

@section('content')
<link rel="stylesheet" href="{{ asset('css/shop.css') }}">
<style>
    .field{margin-bottom:14px}
    .field input,.field textarea{width:100%;padding:12px 14px;border:1px solid #e5dff0;border-radius:10px;font-family:inherit;font-size:14px;outline:none}
    .field input:focus,.field textarea:focus{border-color:#7653d6}
    .results{border:1px solid #e5dff0;border-radius:10px;margin-top:6px;max-height:210px;overflow:auto;display:none;background:#fff}
    .results div{padding:10px 14px;cursor:pointer;font-size:13px;border-bottom:1px solid #f1edf8}
    .results div:hover{background:#f7f3ff}
    .picked{margin-top:8px;font-size:13px;color:#226b45}
    .opt{display:flex;gap:12px;align-items:flex-start;padding:12px 14px;border:1px solid #e5dff0;border-radius:12px;margin-bottom:10px;cursor:pointer}
    .opt:hover{border-color:#7653d6}
    .opt input{margin-top:4px}
    .opt .t{flex:1;font-size:14px}
    .opt small{color:#8a829e;display:block}
    .opt b{color:#7653d6;white-space:nowrap}
    .hint{color:#8a829e;font-size:13px;margin:0}
    .stack{display:flex;flex-direction:column;gap:20px}
    #submit-btn:disabled{opacity:.5;cursor:not-allowed}
</style>

<div class="shop">
    <a href="{{ route('produk.detail', $product) }}" class="back">← Kembali</a>
    <h1>Checkout</h1>
    <p class="sub">Isi alamat, pilih kurir dan metode pembayaran.</p>

    @if ($errors->any())
        <div class="flash flash-err" id="error-box">
            <strong>Periksa kembali:</strong>
            <ul style="margin:6px 0 0 18px;padding:0">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.store', $product) }}" method="POST" class="checkout" id="checkout-form">
        @csrf
        <input type="hidden" name="destination_id" id="destination_id" value="{{ old('destination_id') }}">
        <input type="hidden" name="destination_label" id="destination_label" value="{{ old('destination_label') }}">
        <input type="hidden" name="courier" id="courier" value="{{ old('courier') }}">
        <input type="hidden" name="courier_service" id="courier_service" value="{{ old('courier_service') }}">

        <div class="stack">

            {{-- 1. Jumlah --}}
            <div class="panel">
                <h3>1. Jumlah</h3>
                <div class="stepper">
                    <button type="button" id="minus">−</button>
                    <input type="number" id="qty" name="quantity" min="1" max="{{ $product->stok }}"
                           value="{{ old('quantity', 1) }}" required>
                    <button type="button" id="plus">+</button>
                </div>
                <div class="hint" style="margin-top:8px">Stok tersedia: {{ $product->stok }} · Berat: {{ $product->berat }} g/pcs</div>
            </div>

            {{-- 2. Alamat --}}
            <div class="panel">
                <h3>2. Alamat pengiriman</h3>

                <div class="field">
                    <input type="text" name="recipient_name" placeholder="Nama penerima"
                           value="{{ old('recipient_name', auth()->user()->name) }}" required>
                </div>

                <div class="field">
                    <input type="text" name="recipient_phone" placeholder="No. HP / WhatsApp"
                           value="{{ old('recipient_phone') }}" required>
                </div>

                <div class="field">
                    <input type="text" id="dest-search" placeholder="Cari kecamatan / kelurahan tujuan (min. 3 huruf)" autocomplete="off">
                    <div class="results" id="dest-results"></div>
                    <div class="picked" id="dest-picked"></div>
                </div>

                <div class="field">
                    <textarea name="shipping_address" rows="3"
                              placeholder="Alamat lengkap (jalan, nomor rumah, RT/RW, patokan)" required>{{ old('shipping_address') }}</textarea>
                </div>
            </div>

            {{-- 3. Kurir --}}
            <div class="panel">
                <h3>3. Pilih kurir</h3>
                <div id="courier-box"><p class="hint">Memuat... (kalau tulisan ini tidak berubah, skrip belum jalan)</p></div>
            </div>

            {{-- 4. Pembayaran --}}
            <div class="panel">
                <h3>4. Metode pembayaran</h3>

                <label class="opt">
                    <input type="radio" name="payment_method" value="midtrans"
                           {{ old('payment_method', 'midtrans') === 'midtrans' ? 'checked' : '' }}>
                    <span class="t">Bayar online
                        <small>Transfer bank, e-wallet, QRIS, kartu (via Midtrans)</small>
                    </span>
                </label>

                <label class="opt">
                    <input type="radio" name="payment_method" value="cod"
                           {{ old('payment_method') === 'cod' ? 'checked' : '' }}>
                    <span class="t">COD (Bayar di tempat)
                        <small>Bayar tunai ke kurir saat paket sampai</small>
                    </span>
                </label>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="panel" style="position:sticky;top:20px">
            <h3>Ringkasan pesanan</h3>
            <div class="row"><span>Produk</span><strong>{{ $product->nama }}</strong></div>
            <div class="row"><span>Harga satuan</span><span>Rp {{ number_format($product->harga, 0, ',', '.') }}</span></div>
            <div class="row"><span>Jumlah</span><span id="sumQty">1</span></div>
            <div class="row"><span>Subtotal</span><span id="sumSub">Rp {{ number_format($product->harga, 0, ',', '.') }}</span></div>
            <div class="row"><span>Ongkir</span><span id="sumShip">-</span></div>
            <div class="row row-total"><span>Total</span><span id="sumTotal">Rp {{ number_format($product->harga, 0, ',', '.') }}</span></div>

            <button type="submit" id="submit-btn" class="btn btn-primary btn-block" style="margin-top:20px" disabled>
                Buat Pesanan
            </button>
            <p class="hint" style="margin-top:10px">Tombol aktif setelah kurir dipilih.</p>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var box = document.getElementById('courier-box');

    try {
        var PRICE      = {{ (int) $product->harga }};
        var MAX        = {{ (int) $product->stok }};
        var PRODUCT_ID = {{ (int) $product->id }};
        var TOKEN      = '{{ csrf_token() }}';
        var URL_SEARCH = '{{ route('ongkir.search') }}';
        var URL_COST   = '{{ route('ongkir.cost') }}';

        var qty      = document.getElementById('qty');
        var search   = document.getElementById('dest-search');
        var results  = document.getElementById('dest-results');
        var picked   = document.getElementById('dest-picked');
        var submit   = document.getElementById('submit-btn');
        var shipping = 0;
        var timer    = null;

        function rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }

        function say(text, ok) {
            picked.textContent = text;
            picked.style.color = ok ? '#226b45' : '#c03939';
        }

        function render() {
            var v = parseInt(qty.value, 10) || 1;
            v = Math.max(1, Math.min(MAX, v));
            qty.value = v;
            document.getElementById('sumQty').textContent   = v;
            document.getElementById('sumSub').textContent   = rp(PRICE * v);
            document.getElementById('sumShip').textContent  = shipping ? rp(shipping) : '-';
            document.getElementById('sumTotal').textContent = rp(PRICE * v + shipping);
        }

        function resetCourier(msg) {
            shipping = 0;
            document.getElementById('courier').value = '';
            document.getElementById('courier_service').value = '';
            submit.disabled = true;
            box.innerHTML = '';
            var p = document.createElement('p');
            p.className = 'hint';
            p.textContent = msg;
            box.appendChild(p);
            render();
        }

        function loadCosts() {
            var dest = document.getElementById('destination_id').value;
            if (!dest) return;

            resetCourier('Menghitung ongkir...');

            fetch(URL_COST, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': TOKEN
                },
                body: JSON.stringify({
                    product_id: PRODUCT_ID,
                    quantity: parseInt(qty.value, 10) || 1,
                    destination_id: dest
                })
            })
            .then(function (res) {
                return res.json().then(function (data) { return { ok: res.ok, data: data }; });
            })
            .then(function (r) {
                var data = r.data;
                if (!r.ok || !Array.isArray(data) || !data.length) {
                    resetCourier((data && (data.error || data.message)) || 'Tidak ada layanan kurir untuk tujuan ini.');
                    return;
                }

                box.innerHTML = '';
                data.forEach(function (o) {
                    var label = document.createElement('label');
                    label.className = 'opt';

                    var radio = document.createElement('input');
                    radio.type = 'radio';
                    radio.name = 'kurir_pilihan';

                    var t = document.createElement('span');
                    t.className = 't';
                    t.textContent = o.courier_name + ' · ' + o.service;

                    var small = document.createElement('small');
                    small.textContent = (o.description || '') + (o.etd ? ' · Estimasi ' + o.etd : '');
                    t.appendChild(small);

                    var price = document.createElement('b');
                    price.textContent = rp(o.cost);

                    label.appendChild(radio);
                    label.appendChild(t);
                    label.appendChild(price);

                    radio.addEventListener('change', function () {
                        document.getElementById('courier').value = o.courier;
                        document.getElementById('courier_service').value = o.service;
                        shipping = o.cost;
                        submit.disabled = false;
                        render();
                    });

                    box.appendChild(label);
                });
            })
            .catch(function (err) {
                console.error(err);
                resetCourier('Gagal menghitung ongkir: ' + err.message);
            });
        }

        search.addEventListener('input', function () {
            clearTimeout(timer);
            var q = search.value.trim();

            if (q.length < 3) {
                results.style.display = 'none';
                say('', true);
                return;
            }

            say('Mencari lokasi...', true);

            timer = setTimeout(function () {
                fetch(URL_SEARCH + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
                .then(function (res) {
                    return res.json().then(function (data) { return { ok: res.ok, data: data }; });
                })
                .then(function (r) {
                    var list = r.data;
                    results.innerHTML = '';

                    if (!r.ok || !Array.isArray(list)) {
                        say((list && (list.error || list.message)) || 'Gagal mengambil data lokasi.', false);
                        results.style.display = 'none';
                        return;
                    }
                    if (!list.length) {
                        say('Lokasi tidak ditemukan, coba kata kunci lain.', false);
                        results.style.display = 'none';
                        return;
                    }

                    say('Pilih salah satu lokasi di bawah:', true);
                    list.forEach(function (d) {
                        var row = document.createElement('div');
                        row.textContent = d.label;
                        row.addEventListener('click', function () {
                            document.getElementById('destination_id').value = d.id;
                            document.getElementById('destination_label').value = d.label;
                            search.value = '';
                            results.style.display = 'none';
                            say('✓ Tujuan: ' + d.label, true);
                            loadCosts();
                        });
                        results.appendChild(row);
                    });
                    results.style.display = 'block';
                })
                .catch(function (err) {
                    console.error(err);
                    say('Error: ' + err.message, false);
                });
            }, 400);
        });

        document.getElementById('minus').addEventListener('click', function () {
            qty.value = (parseInt(qty.value, 10) || 1) - 1; render(); loadCosts();
        });
        document.getElementById('plus').addEventListener('click', function () {
            qty.value = (parseInt(qty.value, 10) || 1) + 1; render(); loadCosts();
        });
        qty.addEventListener('change', function () { render(); loadCosts(); });

        var oldLabel = document.getElementById('destination_label').value;
        if (oldLabel) { say('✓ Tujuan: ' + oldLabel, true); }

        var errBox = document.getElementById('error-box');
        if (errBox) { errBox.scrollIntoView({ behavior: 'smooth', block: 'center' }); }

        resetCourier('Pilih tujuan dulu untuk melihat ongkir.');
        render();
    } catch (err) {
        console.error(err);
        box.textContent = 'Error skrip: ' + err.message;
    }
});
</script>
@endsection