@extends('layouts.app')
@section('title', 'Jadwal Kurir')

@php
    $pill = [
        'Selesai'              => 'pill-ok',
        'Sudah dijemput'       => 'pill-ok',
        'Sudah diantar'        => 'pill-ok',
        'Dalam perjalanan'     => 'pill-info',
        'Menunggu cucian siap' => 'pill-warn',
        'Menunggu'             => '',
    ];
@endphp

@section('content')
<header class="page-head">
    <div>
        <h1>Jadwal Kurir</h1>
        <p>Jadwal penjemputan dan pengantaran dari transaksi tersimpan.</p>
    </div>
</header>

@if (session('status'))
    <div role="status" style="padding:12px 14px;border-radius:10px;background:#eaf6ef;color:#17613A">{{ session('status') }}</div>
@endif

<section class="grid-kpi" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr))">
    @foreach ($ringkas as $label => $jumlah)
        <div class="kpi" style="padding:18px 20px;gap:4px">
            <span>{{ $label }}</span>
            <strong style="font-size:26px">{{ $jumlah }}</strong>
        </div>
    @endforeach
</section>

<section style="display:flex;flex-direction:column;gap:12px">
    @forelse ($tugas as [$jam, $jenis, $nama, $info, $status, $opsi, $aktif, $alamat, $tanggal])
        <div class="task">
            <div class="task-time"><strong class="num">{{ $jam }}</strong><small>{{ $jenis }}</small></div>
            <div class="task-info">
                <strong style="font-size:15px">{{ $nama }}</strong>
                <span>{{ $alamat }}</span>
                <span class="muted" style="font-size:12px">{{ $tanggal }} - {{ $info }}</span>
            </div>
            <span class="pill {{ $pill[$status] ?? '' }}">{{ $status }}</span>
            @if ($status === 'Menunggu')
                <form method="POST" action="{{ route('kurir.tugas.konfirmasi', $info) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn">{{ $jenis === 'Penjemputan' ? 'Konfirmasi dijemput' : 'Konfirmasi diantar' }}</button>
                </form>
            @endif
        </div>
    @empty
        <div class="card muted" style="text-align:center;padding:28px">Belum ada jadwal. Jadwal akan muncul setelah transaksi baru disimpan.</div>
    @endforelse
</section>
@endsection
