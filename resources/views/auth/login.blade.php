@extends('layouts.app')

@section('title', 'Masuk Portal — '.($labels['brand_name'] ?? 'Terapi Mbahkung'))

@section('body')
<main class="portal-shell min-h-screen flex items-center justify-center px-4 py-10">
    <section class="w-full max-w-md bg-white border border-[#C5E1E5] rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-[#062F4F] via-[#0B4F6C] to-[#0F766E] text-white px-6 py-5 border-b-2 border-emerald-300/40">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-tm.png') }}" alt="{{ $labels['brand_name'] ?? 'Terapi Mbahkung' }}" width="44" height="44" class="w-11 h-11 rounded-xl object-cover border border-amber-300/60 shadow-md shrink-0 bg-[#0D3B2E]">
                <div>
                    <h1 class="text-lg font-extrabold">{{ $labels['brand_name'] ?? 'Terapi Mbahkung' }}</h1>
                    <p class="text-xs text-teal-100">Masuk ke Area {{ $labels['member'] ?? 'Mitra' }} atau Panel Admin</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            @if($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="identity" class="block text-sm font-bold text-[#063954] mb-1">ID Mitra / No. WhatsApp / Email</label>
                    <input
                        id="identity"
                        name="identity"
                        type="text"
                        required
                        autofocus
                        value="{{ old('identity') }}"
                        placeholder="TM-00001 / 0812xxx / email"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-[#063954] mb-1">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"
                    >
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-[#0F766E]">
                    <span>Ingat sesi saya di perangkat ini</span>
                </label>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#0369A1] to-[#0F766E] hover:from-[#075985] hover:to-[#115E59] text-white font-bold text-sm shadow-sm transition cursor-pointer">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-5 pt-4 border-t border-[#C5E1E5] text-center text-xs text-slate-500">
                Belum mengaktifkan produk?
                <a href="{{ route('activation.form') }}" class="font-bold text-[#0F766E] hover:underline">Aktivasi Kode Produk</a>
            </div>
        </div>
    </section>
</main>
@endsection
