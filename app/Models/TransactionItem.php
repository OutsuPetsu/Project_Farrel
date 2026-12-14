<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionItem extends Model
{
    protected $fillable = ['transaction_id', 'service_id', 'service_name', 'unit', 'quantity', 'rate', 'subtotal'];

    protected function casts(): array
    {
        return ['quantity' => 'decimal:2', 'rate' => 'integer', 'subtotal' => 'integer'];
    }

    public function transaction(): BelongsTo { return $this->belongsTo(LaundryTransaction::class, 'transaction_id'); }
    public function service(): BelongsTo { return $this->belongsTo(LaundryService::class, 'service_id'); }
}
