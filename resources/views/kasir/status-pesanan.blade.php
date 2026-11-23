@extends('layouts.app')
@section('title', 'Status Pesanan')

@section('content')
<header class="page-head">
    <div>
        <h1>Status Pesanan</h1>
        <p>Pantau tahapan pengerjaan setiap pesanan pelanggan.</p>
    </div>
    <a href="{{ route('kasir.transaksi') }}" class="btn btn-outline">Kembali ke transaksi</a>
</header>

<section style="display:flex;flex-direction:column;gap:16px">
    @forelse ($pesanan as $item)
        <article class="card">
            <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:8px;align-items:flex-start">
                <div>
                    <h2>{{ $item['pelanggan'] }}</h2>
                    <p class="muted" style="font-size:13px;margin-top:4px">Pesanan {{ $item['nomor'] }} · {{ $item['tanggal'] }}</p>
                </div>
                <span class="pill {{ $item['tahap'] === 4 ? 'pill-ok' : ($item['tahap'] === 3 ? 'pill-info' : 'pill-warn') }}">
                    {{ $tahapan[$item['tahap']] }}
                </span>
            </div>

            <ol class="steps" aria-label="Progres pesanan {{ $item['nomor'] }}">
                @foreach ($tahapan as $index => $tahap)
                    <li class="{{ $index < $item['tahap'] ? 'done' : ($index === $item['tahap'] ? 'now' : '') }}">
                        <i aria-hidden="true"></i>
                        <strong>{{ $tahap }}</strong>
                    </li>
                @endforeach
            </ol>
        </article>
    @empty
        <div class="card muted" style="text-align:center;padding:28px">Belum ada pesanan untuk ditampilkan.</div>
    @endforelse
</section>
@endsection
