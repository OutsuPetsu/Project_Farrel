@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
<header class="page-head"><div><h1>Akun Staf</h1><p>Buat akun untuk admin, kasir, dan kurir.</p></div></header>
@if (session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif
@if ($errors->any())<div class="form-error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<section class="row">
    <form class="card col-1 auth-form" method="POST" action="{{ route('admin.users.store') }}">
        @csrf<h2>Buat akun staf</h2>
        <div class="field"><label for="name">Nama</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="100"></div>
        <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required></div>
        <div class="field"><label for="phone">Nomor telepon</label><input id="phone" name="phone" value="{{ old('phone') }}" maxlength="30"></div>
        <div class="field"><label for="role">Peran</label><select id="role" name="role" required><option value="kasir">Kasir</option><option value="kurir">Kurir</option><option value="admin">Admin</option></select></div>
        <div class="field"><label for="password">Kata sandi</label><input id="password" name="password" type="password" required minlength="8"></div>
        <div class="field"><label for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" name="password_confirmation" type="password" required></div>
        <button class="btn" type="submit">Buat akun</button>
    </form>
    <section class="card col-2"><h2>Akun staf terdaftar</h2><div class="table-wrap"><table><thead><tr><th>Nama</th><th>Email</th><th>Peran</th></tr></thead><tbody>
        @forelse($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ ucfirst($user->role) }}</td></tr>@empty<tr><td colspan="3" class="muted">Belum ada akun staf.</td></tr>@endforelse
    </tbody></table></div></section>
</section>
@endsection
