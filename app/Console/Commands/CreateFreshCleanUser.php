<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateFreshCleanUser extends Command
{
    protected $signature = 'app:create-user';
    protected $description = 'Buat akun admin, kasir, atau kurir FreshClean Laundry.';

    public function handle(): int
    {
        $role = $this->choice('Peran akun', ['admin', 'kasir', 'kurir']);
        $name = $this->ask('Nama');
        $email = $this->ask('Email');
        $password = $this->secret('Kata sandi (minimal 8 karakter)');
        $confirmation = $this->secret('Ulangi kata sandi');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Alamat email tidak valid.');
            return self::FAILURE;
        }
        if (strlen($password) < 8 || $password !== $confirmation) {
            $this->error('Kata sandi harus minimal 8 karakter dan kedua isian harus sama.');
            return self::FAILURE;
        }
        if (User::where('email', $email)->exists()) {
            $this->error('Email tersebut sudah digunakan.');
            return self::FAILURE;
        }

        User::create(['name' => $name, 'email' => $email, 'password' => $password, 'role' => $role]);
        $this->info("Akun {$role} berhasil dibuat.");

        return self::SUCCESS;
    }
}
