@extends('layouts.app')
@section('title', 'Transaksi Admin')

@php
    $statusClass = [
        'Diproses' => 'pill-warn',
    'Diterima' => 'pill-info',
        'Siap diantar' => 'pill-info',
        'Dicuci' => 'pill-warn',
        'Selesai' => 'pill-ok',
    ];
@endphp

@section('content')
<header class="page-head">
    <div>
        <h1>Transaksi</h1>
        <p>Pantau pesanan, pembayaran, dan proses layanan laundry.</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <span class="muted">Pembuatan transaksi dilakukan oleh kasir.</span>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Kembali ke dashboard</a>
    </div>
</header>

<section class="grid-kpi" aria-label="Ringkasan transaksi">
    <div class="kpi">
        <span>Total transaksi</span>
        <strong>{{ count($transaksi) }}</strong>
        <small>Transaksi pada daftar ini</small>
    </div>
    <div class="kpi">
        <span>Belum lunas</span>
        <strong>{{ collect($transaksi)->where('pembayaran', 'Belum lunas')->count() }}</strong>
        <small>Perlu ditindaklanjuti</small>
    </div>
    <div class="kpi">
        <span>Total nilai transaksi</span>
        <strong>Rp {{ number_format(collect($transaksi)->sum('total'), 0, ',', '.') }}</strong>
        <small>Nilai seluruh transaksi pada daftar</small>
    </div>
</section>

<section class="card">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:8px;align-items:baseline">
        <div>
            <h2>Daftar transaksi</h2>
            <p class="muted" style="font-size:13px;margin-top:4px">Ringkasan pesanan pelanggan dan status pengerjaannya.</p>
        </div>
        <span class="muted" style="font-size:13px">{{ count($transaksi) }} transaksi</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No. nota</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Pembayaran</th>
                    <th>Status pesanan</th>
                    <th class="r">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksi as $item)
                    <tr>
                        <td class="num"><strong>{{ $item['nota'] }}</strong></td>
                        <td class="muted">{{ $item['tanggal'] }}</td>
                        <td>{{ $item['pelanggan'] }}</td>
                        <td>{{ $item['layanan'] }}</td>
                        <td>
                            <span class="pill {{ $item['pembayaran'] === 'Lunas' ? 'pill-ok' : 'pill-warn' }}">{{ $item['pembayaran'] }}</span>
                            @if ($item['payment_status'] !== 'paid')
                                <form method="POST" action="{{ route('admin.transaksi.paid', $item['nota']) }}">@csrf @method('PATCH')<button class="link" type="submit">Catat tunai</button></form>
                            @endif
                        </td>
                        <td>
                            <span class="pill {{ $statusClass[$item['status']] ?? '' }}">{{ $item['status'] }}</span>
                        </td>
                        <td class="r num"><strong>Rp {{ number_format($item['total'], 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="muted" style="text-align:center;padding:28px">Belum ada transaksi yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
