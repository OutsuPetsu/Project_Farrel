@extends('layouts.topbar')
@section('title', 'Pesanan Saya')

@section('content')
<header class="page-head">
    <div>
        <h1>Halo, {{ $nama }}</h1>
        <p>Pesan layanan laundry dan pantau progres pesanan Anda.</p>
    </div>
    <a href="#form-pesanan" class="btn">Buat pesanan</a>
</header>

<section class="card" style="display:grid;gap:12px">
    <div>
        <h2>{{ $profil['nama'] }}</h2>
        <p class="muted" style="font-size:13px;margin-top:4px">Informasi laundry</p>
    </div>
    <div class="fields">
        <div><strong>Telepon</strong><p class="muted" style="margin-top:4px">{{ $profil['telepon'] }}</p></div>
        <div><strong>Email</strong><p class="muted" style="margin-top:4px">{{ $profil['email'] }}</p></div>
        <div><strong>Alamat</strong><p class="muted" style="margin-top:4px">{{ $profil['alamat'] }}</p></div>
        <div><strong>Jam operasional</strong><p class="muted" style="margin-top:4px">{{ str_replace(':', '.', $profil['jam_buka']) }}–{{ str_replace(':', '.', $profil['jam_tutup']) }}</p></div>
    </div>
</section>

@if (session('status'))
    <div role="status" style="padding:12px 14px;border-radius:10px;background:#eaf6ef;color:#17613A">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div role="alert" style="padding:12px 14px;border-radius:10px;background:#fff0ef;color:#B3261E">
        <ul style="margin:0;padding-left:20px">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<section id="form-pesanan" class="card">
    <div>
        <h2>Buat pesanan baru</h2>
        <p class="muted" style="font-size:13px;margin-top:4px">Pilih layanan dan atur waktu penjemputan. Kurir akan menjemput ke alamat Anda.</p>
    </div>
    <form action="{{ route('pelanggan.pesanan.store') }}" method="POST" style="display:grid;gap:18px">
        @csrf
        <div class="fields">
            <div class="field"><label>Nama akun</label><input value="{{ $nama }}" readonly></div>
            <div class="field"><label>Nomor telepon</label><input value="{{ $hp }}" readonly></div>
        </div>

        <div id="customer-items" style="display:grid;gap:12px">
            @php($barisItems = old('items', [['layanan' => '', 'jumlah' => '']]))
            @foreach ($barisItems as $index => $baris)
                <div class="fields customer-item" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr));align-items:end">
                    <div class="field">
                        <label>Layanan</label>
                        <select name="items[{{ $index }}][service_id]" required>
                            <option value="">Pilih layanan</option>
                            @foreach ($layanan as $itemLayanan)
                                <option value="{{ $itemLayanan['id'] }}" @selected((string)($baris['service_id'] ?? '') === (string)$itemLayanan['id'])>{{ $itemLayanan['nama'] }} - Rp {{ number_format($itemLayanan['tarif'], 0, ',', '.') }}/{{ $itemLayanan['satuan'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label>Berat / jumlah</label><input name="items[{{ $index }}][jumlah]" type="number" min="0.01" max="10000" step="0.01" value="{{ $baris['jumlah'] ?? '' }}" required placeholder="Contoh: 2.5"></div>
                    <button type="button" class="btn btn-outline" onclick="this.closest('.customer-item').remove()">Hapus item</button>
                </div>
            @endforeach
        </div>
        <button id="customer-add-item" type="button" class="btn btn-outline" style="justify-self:start">Tambah layanan</button>

        <div style="border-top:1px solid var(--line);padding-top:18px;display:grid;gap:14px">
            <h2>Jadwal penjemputan</h2>
            <div class="fields">
                <div class="field"><label for="jadwal_tanggal">Tanggal</label><input id="jadwal_tanggal" name="jadwal_tanggal" type="date" min="{{ now()->toDateString() }}" value="{{ old('jadwal_tanggal', now()->toDateString()) }}" required></div>
                <div class="field"><label for="jadwal_jam">Jam</label><input id="jadwal_jam" name="jadwal_jam" type="time" value="{{ old('jadwal_jam') }}" required></div>
            </div>
            <div class="field"><label for="alamat">Alamat penjemputan</label><input id="alamat" name="alamat" value="{{ old('alamat') }}" maxlength="255" required placeholder="Alamat lengkap"></div>
        </div>

        <div class="actions"><button type="submit" class="btn">Kirim pesanan</button></div>
    </form>
</section>

<section id="riwayat" style="display:grid;gap:16px">
    <div>
        <h2>Pesanan saya</h2>
        <p class="muted" style="font-size:13px;margin-top:4px">Progres pesanan dan riwayat nota dengan nomor telepon akun ini.</p>
    </div>
    @forelse ($pesanan as $order)
        <article class="card">
            <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px">
                <div>
                    <span class="eyebrow">Nota {{ $order['nota'] }}</span>
                    <h2 style="margin-top:4px">{{ $order['layanan'] }}</h2>
                    <p class="muted" style="font-size:13px;margin-top:4px">Dibuat {{ $order['tanggal'] }} | Status kurir: {{ $order['jadwal']['status'] ?? 'Tidak ada jadwal' }} | Pembayaran: {{ $order['pembayaran'] }}</p>
                </div>
                <div style="text-align:right"><span class="muted" style="font-size:13px;display:block">Total tagihan</span><strong class="num" style="font-family:var(--font-head);font-size:20px">Rp {{ number_format($order['total'], 0, ',', '.') }}</strong></div>
            </div>
            <ol class="steps" aria-label="Progres pesanan {{ $order['nota'] }}">
                @foreach ($tahapan as $index => $tahap)
                    <li class="{{ $index < $order['tahap'] ? 'done' : ($index === $order['tahap'] ? 'now' : '') }}"><i></i><strong>{{ $tahap }}</strong></li>
                @endforeach
            </ol>
            <details class="status-history"><summary>Riwayat status</summary>@foreach ($order['history'] as $event)<p><strong>{{ $event['status'] }}</strong> · {{ $event['date'] }} — {{ $event['note'] }}</p>@endforeach</details>
        </article>
    @empty
        <div class="card muted" style="text-align:center;padding:28px">Belum ada pesanan untuk nomor telepon ini. Buat pesanan pertama Anda di atas.</div>
    @endforelse
</section>

<template id="customer-item-template">
    <div class="fields customer-item" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr));align-items:end">
        <div class="field"><label>Layanan</label><select required><option value="">Pilih layanan</option>@foreach ($layanan as $itemLayanan)<option value="{{ $itemLayanan['id'] }}">{{ $itemLayanan['nama'] }} - Rp {{ number_format($itemLayanan['tarif'], 0, ',', '.') }}/{{ $itemLayanan['satuan'] }}</option>@endforeach</select></div>
        <div class="field"><label>Berat / jumlah</label><input type="number" min="0.01" max="10000" step="0.01" required placeholder="Contoh: 2.5"></div>
        <button type="button" class="btn btn-outline remove-customer-item">Hapus item</button>
    </div>
</template>
<script>
    (() => {
        const container = document.getElementById('customer-items');
        const template = document.getElementById('customer-item-template');
        let nextIndex = {{ count($barisItems) }};
        document.getElementById('customer-add-item').addEventListener('click', () => {
            const row = template.content.firstElementChild.cloneNode(true);
            row.querySelector('select').name = `items[${nextIndex}][service_id]`;
            row.querySelector('input').name = `items[${nextIndex}][jumlah]`;
            row.querySelector('.remove-customer-item').addEventListener('click', () => row.remove());
            container.appendChild(row);
            nextIndex++;
        });
    })();
</script>
@endsection
