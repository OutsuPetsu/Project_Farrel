<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        return view('admin.users', ['role' => 'admin', 'users' => User::query()->whereIn('role', ['admin', 'kasir', 'kurir'])->orderBy('role')->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'in:admin,kasir,kurir'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        User::create($data);

        return redirect()->route('admin.users')->with('status', 'Akun staf berhasil dibuat.');
    }
}
