<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionStatusHistory extends Model
{
    protected $fillable = ['transaction_id', 'user_id', 'status', 'note'];

    public function transaction(): BelongsTo { return $this->belongsTo(LaundryTransaction::class, 'transaction_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
