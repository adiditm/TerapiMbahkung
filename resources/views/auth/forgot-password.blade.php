@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — '.($labels['brand_name'] ?? 'Terapi Mbahkung'))

@section('body')
<main class="portal-shell min-h-screen flex items-center justify-center px-4 py-10">
    <section class="public-card w-full max-w-md rounded-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-[#041826] via-[#072B3A] to-[#0D3B2E] text-white px-6 py-5 border-b border-[#C89B3C]/45">
            <div class="flex items-center gap-3.5">
                <img src="{{ asset('images/logo-tm.png') }}" alt="{{ $labels['brand_name'] ?? 'Terapi Mbahkung' }}" width="44" height="44" class="w-11 h-11 rounded-xl object-cover border border-[#C89B3C]/80 shadow-md shrink-0 bg-[#0D3B2E]">
                <div>
                    <h1 class="font-display text-xl font-bold text-[#FFFDF7]">Lupa Kata Sandi</h1>
                    <p class="text-xs text-amber-200/85 font-medium">Pemulihan akses akun {{ $labels['brand_name'] ?? 'Terapi Mbahkung' }}</p>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-7">
            @if(session('status'))
                <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-300 px-4 py-3 text-sm font-medium text-emerald-900">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <p class="text-xs sm:text-sm text-slate-600 mb-4 leading-relaxed">
                Masukkan <strong>ID {{ $labels['member'] ?? 'Mitra' }}</strong>, <strong>Nomor WhatsApp</strong>, atau <strong>Email</strong> yang terdaftar. Kami akan mengirimkan tautan reset kata sandi ke WhatsApp Anda.
            </p>

            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="identity" class="block text-sm font-bold text-[#062C3C] mb-1">ID Mitra / No. WhatsApp / Email</label>
                    <input
                        id="identity"
                        name="identity"
                        type="text"
                        required
                        autofocus
                        value="{{ old('identity') }}"
                        placeholder="TM-00001 / 0812xxx / email"
                        class="w-full rounded-xl border border-[#C4D3CE] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                    >
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#116A4B] to-[#15803D] hover:brightness-110 text-white font-bold text-sm shadow-md transition cursor-pointer">
                    Kirim Tautan Reset via WhatsApp
                </button>
            </form>

            <div class="mt-5 pt-4 border-t border-[#D8E2DE] space-y-2 text-center text-xs text-slate-600">
                <p>Tidak memiliki akses ke nomor WhatsApp lama? Hubungi Admin Pusat untuk memperbarui kata sandi Anda.</p>
                <div>
                    <a href="{{ route('login') }}" class="font-bold text-[#0B5E56] hover:underline">&larr; Kembali ke Halaman Login</a>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
