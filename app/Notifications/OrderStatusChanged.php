<?php

namespace App\Notifications;

use App\Models\LaundryTransaction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification
{
    use Queueable;

    public function __construct(private readonly LaundryTransaction $transaction, private readonly string $message) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $url = match ($notifiable->role) {
            'admin' => route('admin.transaksi'),
            'kasir' => route('kasir.status-pesanan'),
            'kurir' => route('kurir.tugas'),
            default => route('pelanggan.pesanan'),
        };
        return [
            'title' => 'Pesanan ' . $this->transaction->note_number,
            'message' => $this->message,
            'status' => $this->transaction->status,
            'url' => $url,
        ];
    }
}
