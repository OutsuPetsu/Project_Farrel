@extends('layouts.app')
@section('title', 'Ubah Layanan')

@section('content')
<header class="page-head">
    <div>
        <h1>Ubah Layanan</h1>
        <p>Perbarui nama layanan, kategori, satuan, estimasi, atau tarif.</p>
    </div>
    <a href="{{ route('admin.layanan') }}" class="btn btn-outline">Kembali</a>
</header>

<section class="card" style="max-width:720px">
    <form action="{{ route('admin.layanan.update', $item['id']) }}" method="POST" style="display:grid;gap:16px">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div role="alert" style="padding:12px 14px;border-radius:10px;background:#fff0ef;color:#B3261E">
                <ul style="margin:0;padding-left:20px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="field">
            <label for="nama">Nama layanan</label>
            <input id="nama" name="nama" type="text" value="{{ old('nama', $item['nama']) }}" required maxlength="100">
        </div>
        <div class="field">
            <label for="kategori">Kategori</label>
            <input id="kategori" name="kategori" type="text" value="{{ old('kategori', $item['kategori']) }}" required maxlength="60">
        </div>
        <div class="field">
            <label for="satuan">Satuan</label>
            <input id="satuan" name="satuan" type="text" value="{{ old('satuan', $item['satuan']) }}" required maxlength="20">
        </div>
        <div class="field">
            <label for="tarif">Tarif (Rp)</label>
            <input id="tarif" name="tarif" type="number" min="1" step="1" value="{{ old('tarif', $item['tarif']) }}" required>
        </div>
        <div class="field">
            <label for="estimasi">Estimasi</label>
            <input id="estimasi" name="estimasi" type="text" value="{{ old('estimasi', $item['estimasi']) }}" required maxlength="40">
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <button class="btn" type="submit">Simpan perubahan</button>
            <a href="{{ route('admin.layanan') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</section>
@endsection
