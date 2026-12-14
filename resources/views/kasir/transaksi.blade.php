@extends('layouts.app')
@section('title', 'Transaksi Kasir')

@section('content')
<header class="page-head">
    <div>
        <h1>Transaksi baru</h1>
        <p>Catat pesanan pelanggan, hitung biaya, lalu cetak nota.</p>
    </div>
</header>

<div class="row">
    <div class="col-2" style="display:flex;flex-direction:column;gap:16px;flex-basis:460px;flex-grow:3">

        <form class="card" method="POST" action="{{ route('kasir.transaksi.store') }}">
            @csrf
            <h2>Data pesanan</h2>
            @if ($errors->any())
                <div role="alert" style="margin:12px 0;padding:12px 14px;border-radius:10px;background:#fff0ef;color:#B3261E">
                    <ul style="margin:0;padding-left:20px">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @if (session('transaksi_tersimpan'))
                <div role="status" style="margin:12px 0;padding:12px 14px;border-radius:10px;background:#eaf6ef;color:#17613A">Transaksi {{ session('transaksi_tersimpan.nota') }} berhasil disimpan.</div>
            @endif
            <div class="fields">
                <div class="field"><label for="pelanggan">Pelanggan</label><input id="pelanggan" name="pelanggan" type="text" value="{{ old('pelanggan', $pelanggan) }}" required maxlength="100"></div>
                <div class="field"><label for="hp">Nomor telepon</label><input id="hp" name="hp" type="tel" value="{{ old('hp') }}" maxlength="30" placeholder="Nomor telepon (opsional)"></div>
            </div>

            <div id="item-transaksi" style="display:grid;gap:12px;margin:16px 0">
                @php($barisItems = old('items', [['layanan' => '', 'jumlah' => '']]))
                @foreach ($barisItems as $index => $baris)
                    <div class="fields item-row" style="grid-template-columns:repeat(auto-fit,minmax(150px,1fr));align-items:end">
                        <div class="field">
                            <label>Layanan</label>
                            <select name="items[{{ $index }}][service_id]" required>
                                <option value="">Pilih layanan</option>
                                @foreach ($layanan as $l)<option value="{{ $l['id'] }}" @selected((string)($baris['service_id'] ?? '') === (string)$l['id'])>{{ $l['nama'] }} - Rp {{ number_format($l['tarif'], 0, ',', '.') }}/{{ $l['satuan'] }}</option>@endforeach
                            </select>
                        </div>
                        <div class="field"><label>Berat / jumlah</label><input name="items[{{ $index }}][jumlah]" type="number" min="0.01" max="10000" step="0.01" value="{{ $baris['jumlah'] ?? '' }}" required placeholder="Contoh: 2.5"></div>
                        <button type="button" class="btn btn-outline remove-item" onclick="this.closest('.item-row').remove()">Hapus item</button>
                    </div>
                @endforeach
            </div>
            <button id="tambah-item" type="button" class="btn btn-outline" style="align-self:flex-start">Tambah item</button>

            <div class="table-wrap">
                <table style="min-width:440px">
                    <thead><tr><th>Layanan</th><th class="r">Jumlah</th><th class="r">Tarif</th><th class="r">Subtotal</th></tr></thead>
                    <tbody>
                        @forelse ($items as $i)
                            <tr>
                                <td>{{ $i['layanan'] }}</td>
                                <td class="r num">{{ $i['qty'] }}</td>
                                <td class="r num">{{ number_format($i['tarif'], 0, ',', '.') }}</td>
                                <td class="r num">{{ number_format($i['subtotal'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="muted" style="text-align:center;padding:18px">Nota akan tampil setelah transaksi disimpan.</td></tr>
                        @endforelse
                        <tr>
                            <td colspan="3"><strong>Total</strong></td>
                            <td class="r num" style="font-family:var(--font-head);font-size:20px;font-weight:700">Rp {{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <section style="border-top:1px solid var(--line);padding-top:18px;display:grid;gap:14px">
                <div>
                    <h2>Jadwal kurir</h2>
                    <p class="muted" style="font-size:13px;margin-top:4px">Tentukan waktu penjemputan atau pengantaran untuk pesanan ini.</p>
                </div>
                <div class="fields">
                    <div class="field"><label for="jadwal_jenis">Jenis tugas</label><select id="jadwal_jenis" name="jadwal_jenis" required><option value="Penjemputan" @selected(old('jadwal_jenis') === 'Penjemputan')>Penjemputan</option><option value="Pengantaran" @selected(old('jadwal_jenis', 'Pengantaran') === 'Pengantaran')>Pengantaran</option></select></div>
                    <div class="field"><label for="jadwal_tanggal">Tanggal</label><input id="jadwal_tanggal" name="jadwal_tanggal" type="date" min="{{ now()->toDateString() }}" value="{{ old('jadwal_tanggal', now()->toDateString()) }}" required></div>
                    <div class="field"><label for="jadwal_jam">Jam</label><input id="jadwal_jam" name="jadwal_jam" type="time" value="{{ old('jadwal_jam') }}" required></div>
                    <div class="field"><label for="kurir">Kurir</label><select id="kurir" name="kurir"><option value="">Belum ditugaskan</option>@foreach ($kurir as $k)<option value="{{ $k->id }}" @selected(old('kurir') == $k->id)>{{ $k->name }}</option>@endforeach</select></div>
                </div>
                <div class="field"><label for="alamatKirim">Alamat penjemputan / pengantaran</label><input id="alamatKirim" name="alamat" type="text" value="{{ old('alamat') }}" maxlength="255" required placeholder="Alamat pelanggan"></div>
            </section>

            <div class="actions">
                <a href="{{ route('kasir.transaksi') }}" class="btn btn-ghost">Batalkan</a>
                <button type="submit" class="btn">Simpan transaksi</button>
            </div>
        </form>

    </div>

    <aside class="card col-1" style="flex:2 1 300px">
        <div style="display:flex;justify-content:space-between;align-items:baseline;gap:8px;flex-wrap:wrap">
            <h2>Pratinjau nota</h2><span class="muted" style="font-size:12px">{{ $tanggal }}</span>
        </div>

        <div class="nota">
            <div style="text-align:center">
                <strong style="font-family:var(--font-head);font-size:18px">FreshClean Laundry</strong><br>
                <span class="muted">Nota No. {{ $noNota ?? 'Belum dibuat' }}</span>
            </div>
            <hr>
            <div class="nota-line"><span class="muted">Pelanggan</span><span>{{ $transaksiTersimpan['pelanggan'] ?? '-' }}</span></div>
            @if (!empty($transaksiTersimpan['hp']))<div class="nota-line"><span class="muted">Telepon</span><span>{{ $transaksiTersimpan['hp'] }}</span></div>@endif
            <hr>
            @foreach ($items as $i)
                <div class="nota-line num"><span>{{ $i['layanan'] }} {{ $i['qty'] }}</span><span>{{ number_format($i['subtotal'], 0, ',', '.') }}</span></div>
            @endforeach
            <hr>
            <div class="nota-line nota-total num"><span>Total</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
            <div class="nota-line muted"><span>Status bayar</span><span>{{ $transaksiTersimpan['pembayaran'] ?? '-' }}</span></div>
            <div class="nota-line muted"><span>Estimasi</span><span>{{ $transaksiTersimpan['estimasi'] ?? '-' }}</span></div>
        </div>

        @if ($transaksiTersimpan)
            <button type="button" class="btn btn-dark" style="min-height:48px" onclick="window.print()">Cetak nota</button>
        @endif
    </aside>
</div>

<template id="template-item">
    <div class="fields item-row" style="grid-template-columns:repeat(auto-fit,minmax(150px,1fr));align-items:end">
        <div class="field"><label>Layanan</label><select required><option value="">Pilih layanan</option>@foreach ($layanan as $l)<option value="{{ $l['id'] }}">{{ $l['nama'] }} - Rp {{ number_format($l['tarif'], 0, ',', '.') }}/{{ $l['satuan'] }}</option>@endforeach</select></div>
        <div class="field"><label>Berat / jumlah</label><input type="number" min="0.01" max="10000" step="0.01" required placeholder="Contoh: 2.5"></div>
        <button type="button" class="btn btn-outline remove-item">Hapus item</button>
    </div>
</template>
<script>
    (() => {
        const container = document.getElementById('item-transaksi');
        const template = document.getElementById('template-item');
        let nextIndex = {{ count($barisItems) }};
        document.getElementById('tambah-item').addEventListener('click', () => {
            const row = template.content.firstElementChild.cloneNode(true);
            row.querySelector('select').name = `items[${nextIndex}][service_id]`;
            row.querySelector('input').name = `items[${nextIndex}][jumlah]`;
            row.querySelector('.remove-item').addEventListener('click', () => row.remove());
            container.appendChild(row);
            nextIndex++;
        });
    })();
</script>
@endsection
