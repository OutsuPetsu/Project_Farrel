@extends('layouts.topbar')
@section('title', 'Notifikasi')
@section('content')
<header class="page-head"><div><h1>Notifikasi</h1><p>Pembaruan pesanan dan pembayaran.</p></div></header>
<section class="card notification-list">
    @forelse ($notifications as $notification)
        <article class="notification-item {{ $notification->read_at ? '' : 'unread' }}">
            <div><strong>{{ $notification->data['title'] ?? 'Pembaruan' }}</strong><p>{{ $notification->data['message'] ?? '' }}</p><small>{{ $notification->created_at->format('d/m/Y H:i') }}</small></div>
            @if (!$notification->read_at)<form method="POST" action="{{ route('notifications.read', $notification->id) }}">@csrf<button class="btn btn-outline" type="submit">Buka & tandai dibaca</button></form>@endif
        </article>
    @empty
        <p class="muted">Belum ada notifikasi.</p>
    @endforelse
    {{ $notifications->links() }}
</section>
@endsection
