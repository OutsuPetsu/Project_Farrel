@extends('layouts.app')
@section('title', 'Data Layanan')

@section('content')
<header class="page-head">
    <div>
        <h1>Data Layanan</h1>
        <p>Daftar layanan laundry dan tarif yang digunakan untuk transaksi.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Kembali ke dashboard</a>
</header>

<section class="grid-kpi" aria-label="Ringkasan layanan">
    <div class="kpi">
        <span>Total layanan</span>
        <strong>{{ count($layanan) }}</strong>
        <small>Jenis layanan tersedia</small>
    </div>
    <div class="kpi">
        <span>Tarif terendah</span>
        <strong>Rp {{ number_format(collect($layanan)->min('tarif'), 0, ',', '.') }}</strong>
        <small>Mulai dari layanan reguler</small>
    </div>
    <div class="kpi">
        <span>Tarif tertinggi</span>
        <strong>Rp {{ number_format(collect($layanan)->max('tarif'), 0, ',', '.') }}</strong>
        <small>Tarif per satuan layanan</small>
    </div>
</section>

<section class="card">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:8px;align-items:baseline">
        <div>
            <h2>Daftar tarif</h2>
            <p class="muted" style="font-size:13px;margin-top:4px">Tarif dapat berbeda sesuai berat atau jumlah barang.</p>
        </div>
        <span class="muted" style="font-size:13px">{{ count($layanan) }} layanan</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Estimasi</th>
                    <th class="r">Tarif</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($layanan as $item)
                    <tr>
                        <td><strong>{{ $item['nama'] }}</strong></td>
                        <td class="muted">{{ $item['kategori'] }}</td>
                        <td class="muted">Per {{ $item['satuan'] }}</td>
                        <td>{{ $item['estimasi'] }}</td>
                        <td class="r num"><strong>Rp {{ number_format($item['tarif'], 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted" style="text-align:center;padding:28px">Belum ada layanan yang tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
