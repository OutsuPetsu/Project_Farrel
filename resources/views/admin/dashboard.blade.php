@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<header class="page-head">
    <div>
        <h1>Dashboard Admin</h1>
        <p>Ringkasan transaksi dan operasional FreshClean Laundry yang tersimpan.</p>
    </div>
    <a href="{{ route('admin.transaksi') }}" class="btn">Lihat transaksi</a>
</header>

<section class="grid-kpi">
    @foreach ($kpi as [$label, $nilai, $catatan, $warna])
        <div class="kpi">
            <span>{{ $label }}</span>
            <strong>{{ $nilai }}</strong>
            <small @if($warna) style="color:{{ $warna }};font-weight:500" @endif>{{ $catatan }}</small>
        </div>
    @endforeach
</section>

<section class="row">
    <div class="card col-1">
        <h2>Status pesanan</h2>
        @foreach ($status as [$label, $jumlah, $persen, $warna])
            <div class="progress-row">
                <div><span>{{ $label }}</span><span class="num">{{ $jumlah }}</span></div>
                <div class="track"><i style="width:{{ $persen }}%;background:{{ $warna }}"></i></div>
            </div>
        @endforeach
    </div>
</section>

<section class="row">
    <div id="layanan" class="card col-2">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px;align-items:center">
            <h2>Data layanan dan tarif</h2>
            <a href="{{ route('admin.layanan') }}" class="btn btn-outline">Lihat semua layanan</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Layanan</th><th>Satuan</th><th class="r">Tarif</th><th class="r">Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($layanan as [$nama, $satuan, $tarif, $id])
                        <tr>
                            <td>{{ $nama }}</td>
                            <td class="muted">{{ $satuan }}</td>
                            <td class="r num">Rp {{ number_format($tarif, 0, ',', '.') }}</td>
                            <td class="r">
                                <a href="{{ route('admin.layanan.edit', $id) }}" class="link">Ubah</a>
                                <span style="color:var(--field)">|</span>
                                <form action="{{ route('admin.layanan.destroy', $id) }}" method="POST" style="display:inline" onsubmit="return confirm('Nonaktifkan layanan {{ addslashes($nama) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-danger" style="border:0;background:none;cursor:pointer;font:inherit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div id="profil" class="card col-1">
        <h2>Profil laundry</h2>
        <p class="muted" style="font-size:14px">FreshClean Laundry</p>
        <p class="muted" style="font-size:13px">Kelola nama usaha, kontak, alamat, dan jam operasional.</p>
        <a href="{{ route('admin.profil-laundry') }}" class="btn btn-outline">Kelola profil</a>
    </div>
</section>
@endsection
