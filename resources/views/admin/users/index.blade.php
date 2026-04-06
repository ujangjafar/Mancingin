@extends('layouts.admin')
@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')
@section('page-subtitle', 'Kelola akun customer Mancingin')

@section('content')

<div class="flex gap-3 mb-6">
    <form method="GET" class="flex gap-2 flex-1">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
               class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
        <button type="submit" class="wave-bg text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90">
            <i class="fas fa-search"></i>
        </button>
        @if(request('search'))
        <a href="{{ route('admin.users.index') }}" class="border border-gray-200 text-gray-500 px-4 py-2.5 rounded-xl text-sm hover:bg-gray-50">Reset</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr class="text-left text-xs text-gray-500">
                    <th class="px-5 py-4 font-semibold">Customer</th>
                    <th class="px-5 py-4 font-semibold">Email</th>
                    <th class="px-5 py-4 font-semibold">Telepon</th>
                    <th class="px-5 py-4 font-semibold">Total Order</th>
                    <th class="px-5 py-4 font-semibold">Status</th>
                    <th class="px-5 py-4 font-semibold">Bergabung</th>
                    <th class="px-5 py-4 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-ocean-600 rounded-full flex items-center justify-center font-bold text-white text-sm">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-gray-500">{{ $user->email }}</td>
                    <td class="px-5 py-4 text-gray-500">{{ $user->phone ?? '-' }}</td>
                    <td class="px-5 py-4">
                        <span class="bg-ocean-100 text-ocean-700 text-xs font-bold px-2.5 py-1 rounded-full">
                            {{ $user->orders_count }} pesanan
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        @if($user->email_verified_at)
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">
                            <i class="fas fa-check mr-1"></i>Aktif
                        </span>
                        @else
                        <span class="bg-red-100 text-red-700 text-xs font-bold px-2.5 py-1 rounded-full">
                            <i class="fas fa-ban mr-1"></i>Suspended
                        </span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-gray-400 text-xs">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-4">
                        <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST"
                              onsubmit="return confirm('{{ $user->email_verified_at ? 'Suspend' : 'Aktifkan' }} akun {{ $user->name }}?')">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="{{ $user->email_verified_at ? 'bg-red-50 text-red-600 hover:bg-red-100' : 'bg-green-50 text-green-600 hover:bg-green-100' }} px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                {{ $user->email_verified_at ? '🚫 Suspend' : '✅ Aktifkan' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-16 text-gray-400"><div class="text-4xl mb-2">👥</div><p>Belum ada customer</p></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-gray-100">{{ $users->links() }}</div>
</div>
@endsection