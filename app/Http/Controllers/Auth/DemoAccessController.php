<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DemoAccessController extends Controller
{
    public function __invoke(Request $request, string $role): RedirectResponse
    {
        abort_unless(app()->isLocal(), 404);
        abort_unless(in_array($role, ['admin', 'kasir', 'kurir', 'pelanggan'], true), 404);

        $name = ['admin' => 'Admin Demo', 'kasir' => 'Kasir Demo', 'kurir' => 'Kurir Demo', 'pelanggan' => 'Pelanggan Demo'][$role];
        $user = User::firstOrCreate(
            ['email' => 'demo-' . $role . '@freshclean.local'],
            ['name' => $name, 'password' => Str::random(48), 'role' => $role,
                'phone' => $role === 'pelanggan' ? '08000000000' : null, 'address' => $role === 'pelanggan' ? 'Alamat demo' : null],
        );

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route(match ($role) {
            'admin' => 'admin.dashboard', 'kasir' => 'kasir.transaksi',
            'kurir' => 'kurir.tugas', default => 'pelanggan.pesanan',
        });
    }
}
