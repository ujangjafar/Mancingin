@extends('layouts.app')
@section('title', 'Login — Mancingin')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-16 bg-ocean-50">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mb-4">
                <span class="text-4xl">🎣</span>
                <span class="text-2xl font-bold text-ocean-800">Mancingin</span>
            </a>
            <h1 class="text-2xl font-bold text-ocean-900">Selamat Datang Kembali!</h1>
            <p class="text-gray-500 text-sm mt-1">Masuk ke akun Mancingin kamu</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-ocean-100 p-8">
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                <div class="flex items-start gap-2">
                    <i class="fas fa-exclamation-circle text-red-500 mt-0.5"></i>
                    <div>
                        @foreach($errors->all() as $error)
                        <p class="text-red-700 text-sm">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-3 top-3.5 text-gray-400 text-sm"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               placeholder="email@kamu.com"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 pl-10 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400 @error('email') border-red-400 @enderror">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3 top-3.5 text-gray-400 text-sm"></i>
                        <input type="password" name="password" required
                               placeholder="Password kamu"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 pl-10 text-sm focus:outline-none focus:ring-2 focus:ring-ocean-400">
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="text-ocean-600 rounded">
                        <span class="text-sm text-gray-600">Ingat saya</span>
                    </label>
                </div>
                <button type="submit"
                    class="w-full wave-bg text-white py-3 rounded-xl font-bold hover:opacity-90 transition flex items-center justify-center gap-2">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>

            <div class="text-center mt-6 pt-6 border-t border-gray-100">
                <p class="text-sm text-gray-600">Belum punya akun?
                    <a href="{{ route('register') }}" class="text-ocean-600 font-semibold hover:underline">Daftar sekarang</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection