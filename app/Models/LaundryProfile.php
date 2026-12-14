<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaundryProfile extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'address', 'opens_at', 'closes_at'];

    public function toFormArray(): array
    {
        return ['nama' => $this->name, 'telepon' => $this->phone, 'email' => $this->email,
            'alamat' => $this->address, 'jam_buka' => substr($this->getRawOriginal('opens_at') ?: '08:00', 0, 5),
            'jam_tutup' => substr($this->getRawOriginal('closes_at') ?: '20:00', 0, 5)];
    }
}
