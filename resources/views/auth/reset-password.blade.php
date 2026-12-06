@extends('layouts.app')

@section('title', 'Buat Kata Sandi Baru — '.($labels['brand_name'] ?? 'Terapi Mbahkung'))

@section('body')
<main class="portal-shell min-h-screen flex items-center justify-center px-4 py-10">
    <section class="public-card w-full max-w-md rounded-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-[#041826] via-[#072B3A] to-[#0D3B2E] text-white px-6 py-5 border-b border-[#C89B3C]/45">
            <div class="flex items-center gap-3.5">
                <img src="{{ asset('images/logo-tm.png') }}" alt="{{ $labels['brand_name'] ?? 'Terapi Mbahkung' }}" width="44" height="44" class="w-11 h-11 rounded-xl object-cover border border-[#C89B3C]/80 shadow-md shrink-0 bg-[#0D3B2E]">
                <div>
                    <h1 class="font-display text-xl font-bold text-[#FFFDF7]">Buat Kata Sandi Baru</h1>
                    <p class="text-xs text-amber-200/85 font-medium">Atur ulang kata sandi akun {{ $labels['brand_name'] ?? 'Terapi Mbahkung' }}</p>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-7">
            @if(! $tokenValid)
                <div class="mb-5 rounded-xl bg-amber-50 border border-amber-300 px-4 py-3.5 text-sm text-amber-900">
                    Tautan reset kata sandi tidak valid atau sudah kedaluwarsa.
                </div>
                <div class="space-y-3">
                    <a href="{{ route('password.request') }}" class="block w-full text-center py-3 px-4 rounded-xl bg-gradient-to-r from-[#116A4B] to-[#15803D] hover:brightness-110 text-white font-bold text-sm shadow-md transition">
                        Minta Tautan Reset Baru
                    </a>
                    <div class="text-center">
                        <a href="{{ route('login') }}" class="text-xs font-bold text-[#0B5E56] hover:underline">&larr; Kembali ke Halaman Login</a>
                    </div>
                </div>
            @else
                <div class="rounded-xl bg-[#F6EFE0] border border-[#D8C59B] px-4 py-3 mb-4 text-sm">
                    <span class="block text-[11px] font-semibold uppercase tracking-wide text-[#7B5D1E]">Akun Terverifikasi</span>
                    <strong class="text-[#062C3C]">{{ $targetUser->name }}</strong>
                    <span class="font-mono font-bold text-[#0B5E56]">({{ $targetUser->member_code }})</span>
                </div>

                @if($errors->any())
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="member_code" value="{{ $memberCode }}">

                    <div>
                        <label for="password" class="block text-sm font-bold text-[#062C3C] mb-1">Kata Sandi Baru</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            minlength="6"
                            autofocus
                            autocomplete="new-password"
                            placeholder="Minimal 6 karakter"
                            class="w-full rounded-xl border border-[#C4D3CE] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-bold text-[#062C3C] mb-1">Konfirmasi Kata Sandi Baru</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            minlength="6"
                            autocomplete="new-password"
                            placeholder="Ulangi kata sandi baru"
                            class="w-full rounded-xl border border-[#C4D3CE] bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                    </div>

                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#116A4B] to-[#15803D] hover:brightness-110 text-white font-bold text-sm shadow-md transition cursor-pointer">
                        Simpan Kata Sandi Baru
                    </button>
                </form>
            @endif
        </div>
    </section>
</main>
@endsection
