@extends('layouts.app')
@section('title', 'Profil Laundry')

@section('content')
<header class="page-head">
    <div>
        <h1>Profil Laundry</h1>
        <p>Informasi usaha yang ditampilkan kepada pelanggan.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Kembali ke dashboard</a>
</header>

<section class="row">
    <article class="card col-1">
        <div class="brand-mark" style="width:52px;height:52px;border-radius:14px">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"/></svg>
        </div>
        <div>
            <h2>{{ $profil['nama'] }}</h2>
            <p class="muted" style="font-size:13px;margin-top:6px">Layanan laundry dan perawatan pakaian</p>
        </div>
        <div class="progress-row">
            <div><span>Jam operasional</span></div>
            <strong>{{ $profil['jam_buka'] }}–{{ $profil['jam_tutup'] }}</strong>
        </div>
        <p class="muted" style="font-size:13px">Pastikan alamat dan kontak selalu diperbarui agar pelanggan mudah menghubungi toko.</p>
    </article>

    <form class="card col-2" method="POST" action="{{ route('admin.profil-laundry.update') }}">
        @csrf
        @if (session('status'))
            <div role="status" style="margin-bottom:12px;padding:12px 14px;border-radius:10px;background:#eaf6ef;color:#17613A">{{ session('status') }}</div>
        @endif
        <div>
            <h2>Informasi usaha</h2>
            <p class="muted" style="font-size:13px;margin-top:4px">Atur nama, kontak, dan alamat laundry.</p>
        </div>

        <div class="fields">
            <div class="field">
                <label for="nama-usaha">Nama usaha</label>
                <input id="nama-usaha" name="nama_usaha" type="text" value="{{ $profil['nama'] }}">
            </div>
            <div class="field">
                <label for="telepon">Nomor telepon</label>
                <input id="telepon" name="telepon" type="tel" value="{{ $profil['telepon'] }}">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ $profil['email'] }}">
            </div>
            <div class="field">
                <label for="alamat">Alamat</label>
                <input id="alamat" name="alamat" type="text" value="{{ $profil['alamat'] }}">
            </div>
            <div class="field">
                <label for="jam-buka">Jam buka</label>
                <input id="jam-buka" name="jam_buka" type="time" value="{{ $profil['jam_buka'] }}">
            </div>
            <div class="field">
                <label for="jam-tutup">Jam tutup</label>
                <input id="jam-tutup" name="jam_tutup" type="time" value="{{ $profil['jam_tutup'] }}">
            </div>
        </div>

        <div class="actions">
            <button type="submit" class="btn">Simpan profil</button>
        </div>
    </form>
</section>
@endsection
