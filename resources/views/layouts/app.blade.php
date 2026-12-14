<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FreshClean Laundry')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/freshclean.css') }}">
</head>
<body>
<div class="app">
    @include('partials.sidebar', ['role' => $role])
    <main class="main">
        <div class="back-nav">
            <button type="button" class="btn btn-ghost" onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '{{ route('login') }}'; }">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/><path d="M20 12H9"/></svg>
                Kembali
            </button>
        </div>
        @if (session('status'))<div role="status" class="notice">{{ session('status') }}</div>@endif
        @if ($errors->any())<div role="alert" class="form-error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
