@extends('layouts.app')
@section('title', 'Status Pesanan')

@section('content')
<header class="page-head">
    <div>
        <h1>Status Pesanan</h1>
        <p>Pantau tahapan pengerjaan setiap pesanan pelanggan.</p>
    </div>
    <a href="{{ route('kasir.transaksi') }}" class="btn">Buat transaksi</a>
</header>

@if (session('status'))
    <div role="status" style="margin-bottom:16px;padding:12px 14px;border-radius:10px;background:#eaf6ef;color:#17613A">{{ session('status') }}</div>
@endif

<section style="display:flex;flex-direction:column;gap:16px">
    @forelse ($pesanan as $item)
        <article class="card order-card">
            <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:8px;align-items:flex-start">
                <div>
                    <h2>{{ $item['pelanggan'] }}</h2>
                    @if (isset($item['layanan']))
                        <p style="font-size:13px;margin-top:8px">{{ $item['layanan'] }} | Total Rp {{ number_format($item['total'], 0, ',', '.') }}</p>
                        <p class="muted" style="font-size:12px;margin-top:4px">Status kurir: {{ $item['statusKurir'] }}</p>
                    @endif
                    <p class="muted" style="font-size:13px;margin-top:4px">Pesanan {{ $item['nomor'] }} · {{ $item['tanggal'] }}</p>
                </div>
                <span class="pill order-status {{ $item['tahap'] === 4 ? 'pill-ok' : ($item['tahap'] === 3 ? 'pill-info' : 'pill-warn') }}">
                    <i aria-hidden="true"></i>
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

            @if (isset($item['layanan']))
                <div class="order-actions">
                    @if ($item['bolehLanjut'])
                        <form action="{{ route('kasir.status-pesanan.progress', $item['nomor']) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn">{{ ['Mulai proses cuci', 'Lanjutkan ke setrika', 'Siapkan untuk diantar'][$item['tahap']] }}</button>
                        </form>
                    @elseif ($item['menungguJemput'])
                        <span class="muted" style="font-size:13px">Menunggu kurir menjemput sebelum proses dimulai.</span>
                    @endif
                    <form action="{{ route('kasir.status-pesanan.destroy', $item['nomor']) }}" method="POST" onsubmit="return confirm('Hapus pesanan {{ addslashes($item['nomor']) }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/></svg>
                            Hapus pesanan
                        </button>
                    </form>
                </div>
            @endif
            @if ($item['pembayaran'] !== 'Lunas')
                <form class="order-actions" action="{{ route('kasir.status-pesanan.paid', $item['nomor']) }}" method="POST">@csrf @method('PATCH')<button type="submit" class="btn btn-outline">Catat pembayaran tunai</button></form>
            @endif
            <details class="status-history"><summary>Riwayat status pesanan</summary>@foreach ($item['history'] as $event)<p><strong>{{ $event['status'] }}</strong> · {{ $event['date'] }} — {{ $event['note'] }} · {{ $event['user'] }}</p>@endforeach</details>
        </article>
    @empty
        <div class="card muted" style="text-align:center;padding:28px">Belum ada pesanan untuk ditampilkan.</div>
    @endforelse
</section>
@endsection
