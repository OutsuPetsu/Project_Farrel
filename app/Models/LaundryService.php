<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaundryService extends Model
{
    protected $fillable = ['name', 'category', 'unit', 'rate', 'estimate', 'active'];

    protected function casts(): array
    {
        return ['rate' => 'integer', 'active' => 'boolean'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class, 'service_id');
    }

    public function toFormArray(): array
    {
        return ['id' => $this->id, 'nama' => $this->name, 'kategori' => $this->category,
            'satuan' => $this->unit, 'tarif' => $this->rate, 'estimasi' => $this->estimate];
    }
}
