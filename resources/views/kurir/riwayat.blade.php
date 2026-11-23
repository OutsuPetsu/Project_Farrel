@extends('layouts.app')
@section('title', 'Riwayat Tugas Kurir')

@section('content')
<header class="page-head">
    <div>
        <h1>Riwayat Tugas</h1>
        <p>Daftar penjemputan dan pengantaran yang sudah diselesaikan.</p>
    </div>
</header>

<section class="grid-kpi" aria-label="Ringkasan riwayat tugas">
    <div class="kpi">
        <span>Total tugas selesai</span>
        <strong>{{ count($riwayat) }}</strong>
        <small>Tugas pada riwayat ini</small>
    </div>
    <div class="kpi">
        <span>Penjemputan</span>
        <strong>{{ collect($riwayat)->where('jenis', 'Penjemputan')->count() }}</strong>
        <small>Tugas yang selesai dijemput</small>
    </div>
    <div class="kpi">
        <span>Pengantaran</span>
        <strong>{{ collect($riwayat)->where('jenis', 'Pengantaran')->count() }}</strong>
        <small>Tugas yang selesai diantar</small>
    </div>
</section>

<section class="card">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:8px;align-items:baseline">
        <div>
            <h2>Tugas selesai</h2>
            <p class="muted" style="font-size:13px;margin-top:4px">Riwayat tugas kurir sebelumnya.</p>
        </div>
        <span class="muted" style="font-size:13px">{{ count($riwayat) }} tugas</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Jenis tugas</th>
                    <th>Pelanggan</th>
                    <th>No. pesanan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $tugas)
                    <tr>
                        <td>{{ $tugas['tanggal'] }}</td>
                        <td class="num">{{ $tugas['jam'] }}</td>
                        <td>{{ $tugas['jenis'] }}</td>
                        <td>{{ $tugas['pelanggan'] }}</td>
                        <td class="muted">{{ $tugas['pesanan'] }}</td>
                        <td><span class="pill pill-ok">Selesai</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted" style="text-align:center;padding:28px">Belum ada riwayat tugas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
