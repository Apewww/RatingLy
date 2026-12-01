@extends('layouts.app')

@section('title', 'Daftar Akun - RatingLy')

@section('content')
<div class="max-w-md mx-auto mt-6 rounded-2xl surface-card p-6 sm:p-8">
    <h1 class="text-2xl font-bold text-white mb-1">Buat Akun Member</h1>
    <p class="text-sm text-slate-400 mb-6">Tampilan form registrasi akun member RatingLy.</p>

    <form method="GET" action="{{ route('profile.index') }}" class="space-y-4">
        <div>
            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Lengkap</label>
            <input type="text" required class="w-full rounded-xl bg-[#080B12] border border-[#263149] px-3.5 py-2.5 text-sm text-white">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Email</label>
            <input type="email" required class="w-full rounded-xl bg-[#080B12] border border-[#263149] px-3.5 py-2.5 text-sm text-white">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Password</label>
            <input type="password" required class="w-full rounded-xl bg-[#080B12] border border-[#263149] px-3.5 py-2.5 text-sm text-white">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Konfirmasi Password</label>
            <input type="password" required class="w-full rounded-xl bg-[#080B12] border border-[#263149] px-3.5 py-2.5 text-sm text-white">
        </div>
        <button type="submit" class="w-full py-2.5 rounded-xl btn-accent text-sm font-semibold text-white">Daftar</button>
    </form>
</div>
@endsection