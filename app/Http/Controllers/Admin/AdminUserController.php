<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->withCount('orders')->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $orders = $user->orders()->with('items')->latest()->paginate(10);
        return view('admin.users.show', compact('user', 'orders'));
    }

    public function toggle(User $user)
    {
        // Toggle: jika email_verified_at null = banned, isi = aktif
        if ($user->email_verified_at) {
            $user->update(['email_verified_at' => null]);
            $msg = 'Akun ' . $user->name . ' berhasil disuspend.';
        } else {
            $user->update(['email_verified_at' => now()]);
            $msg = 'Akun ' . $user->name . ' berhasil diaktifkan.';
        }

        return back()->with('success', $msg);
    }
}