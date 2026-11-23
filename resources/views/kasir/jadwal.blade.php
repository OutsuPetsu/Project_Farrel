@extends('layouts.app')
@section('title', 'Jadwal Kurir')

@php
    $kelasStatus = [
        'Selesai' => 'pill-ok',
        'Dalam perjalanan' => 'pill-info',
        'Menunggu cucian siap' => 'pill-warn',
        'Menunggu' => '',
    ];
@endphp

@section('content')
<header class="page-head">
    <div>
        <h1>Jadwal Kurir</h1>
        <p>Pantau status penjemputan dan pengantaran pesanan.</p>
    </div>
    <a href="{{ route('kasir.transaksi') }}" class="btn btn-outline">Kembali ke transaksi</a>
</header>

<section class="grid-kpi" aria-label="Ringkasan jadwal kurir">
    <div class="kpi">
        <span>Penjemputan</span>
        <strong>{{ collect($jadwal)->where('jenis', 'Penjemputan')->count() }}</strong>
        <small>Jadwal hari ini</small>
    </div>
    <div class="kpi">
        <span>Pengantaran</span>
        <strong>{{ collect($jadwal)->where('jenis', 'Pengantaran')->count() }}</strong>
        <small>Jadwal hari ini</small>
    </div>
    <div class="kpi">
        <span>Kurir bertugas</span>
        <strong>{{ collect($jadwal)->pluck('kurir')->unique()->count() }}</strong>
        <small>Kurir terjadwal</small>
    </div>
</section>

<section class="card">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:8px;align-items:baseline">
        <div>
            <h2>Daftar tugas kurir</h2>
            <p class="muted" style="font-size:13px;margin-top:4px">Jadwal dan status pengantaran hari ini.</p>
        </div>
        <span class="muted" style="font-size:13px">{{ count($jadwal) }} tugas</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Jenis tugas</th>
                    <th>Pelanggan</th>
                    <th>Kurir</th>
                    <th>No. pesanan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jadwal as $tugas)
                    <tr>
                        <td class="num"><strong>{{ $tugas['jam'] }}</strong></td>
                        <td>{{ $tugas['jenis'] }}</td>
                        <td>{{ $tugas['pelanggan'] }}</td>
                        <td>{{ $tugas['kurir'] }}</td>
                        <td class="muted">{{ $tugas['pesanan'] }}</td>
                        <td><span class="pill {{ $kelasStatus[$tugas['status']] ?? '' }}">{{ $tugas['status'] }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted" style="text-align:center;padding:28px">Belum ada jadwal kurir hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
