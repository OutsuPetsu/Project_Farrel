<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaundryTransaction extends Model
{
    protected $table = 'laundry_transactions';

    protected $fillable = ['note_number', 'customer_id', 'cashier_id', 'customer_name', 'customer_phone',
        'total', 'payment_status', 'payment_method', 'payment_reference', 'payment_url', 'status', 'estimate'];

    protected function casts(): array
    {
        return ['total' => 'integer'];
    }

    public function customer(): BelongsTo { return $this->belongsTo(User::class, 'customer_id'); }
    public function cashier(): BelongsTo { return $this->belongsTo(User::class, 'cashier_id'); }
    public function items(): HasMany { return $this->hasMany(TransactionItem::class, 'transaction_id'); }
    public function schedule(): HasMany { return $this->hasMany(CourierSchedule::class, 'transaction_id'); }
    public function statusHistory(): HasMany { return $this->hasMany(TransactionStatusHistory::class, 'transaction_id')->latest(); }
}
