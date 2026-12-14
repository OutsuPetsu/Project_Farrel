<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourierSchedule extends Model
{
    protected $fillable = ['transaction_id', 'courier_id', 'courier_name', 'kind', 'scheduled_date', 'scheduled_time', 'address', 'status'];

    protected function casts(): array
    {
        return ['scheduled_date' => 'date'];
    }

    public function transaction(): BelongsTo { return $this->belongsTo(LaundryTransaction::class, 'transaction_id'); }
    public function courier(): BelongsTo { return $this->belongsTo(User::class, 'courier_id'); }
}
