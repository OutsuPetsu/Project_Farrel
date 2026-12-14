<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"><title>Daftar Pelanggan · FreshClean</title>
    <link rel="stylesheet" href="{{ asset('css/freshclean.css') }}">
</head>
<body>
<main class="login-form" style="min-height:100vh">
    <section class="login-box">
        <a href="{{ route('login') }}" class="link">← Kembali ke login</a>
        <div><h1>Buat akun pelanggan</h1><p class="muted">Daftar untuk membuat pesanan dan memantau status cucian.</p></div>
        @if ($errors->any())<div role="alert" class="form-error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('register.store') }}" class="auth-form">
            @csrf
            <div class="field"><label for="name">Nama</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name"></div>
            <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></div>
            <div class="field"><label for="phone">Nomor telepon</label><input id="phone" name="phone" value="{{ old('phone') }}" required maxlength="30" autocomplete="tel"></div>
            <div class="field"><label for="address">Alamat</label><input id="address" name="address" value="{{ old('address') }}" required maxlength="255" autocomplete="street-address"></div>
            <div class="field"><label for="password">Kata sandi (minimal 8 karakter)</label><input id="password" type="password" name="password" required autocomplete="new-password"></div>
            <div class="field"><label for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>
            <button class="btn" type="submit">Daftar</button>
        </form>
    </section>
</main>
</body>
</html>
