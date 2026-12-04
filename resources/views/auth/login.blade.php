@extends('layouts.app')

@section('title', 'Masuk Portal — '.($labels['brand_name'] ?? 'Terapi Mbahkung'))

@section('body')
<main class="min-h-screen flex items-center justify-center px-4 py-10">
    <section class="w-full max-w-md bg-white border border-[#DCE4F0] rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-[#002B6B] to-[#003D99] text-white px-6 py-5 border-b-2 border-[#C89B3C]/60">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-[#0D3B2E] border border-[#C89B3C] flex items-center justify-center font-extrabold text-amber-200 text-sm">TM</span>
                <div>
                    <h1 class="text-lg font-extrabold">{{ $labels['brand_name'] ?? 'Terapi Mbahkung' }}</h1>
                    <p class="text-xs text-slate-200">Masuk ke Area {{ $labels['member'] ?? 'Mitra' }} atau Panel Admin</p>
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
                    <label for="identity" class="block text-sm font-bold text-slate-800 mb-1">ID Mitra / No. WhatsApp / Email</label>
                    <input
                        id="identity"
                        name="identity"
                        type="text"
                        required
                        autofocus
                        value="{{ old('identity') }}"
                        placeholder="TM-00001 / 0812xxx / email"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-slate-800 mb-1">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0066CC]"
                    >
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-[#0066CC]">
                    <span>Ingat sesi saya di perangkat ini</span>
                </label>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-[#003D99] hover:bg-[#002B6B] text-white font-bold text-sm transition cursor-pointer">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-5 pt-4 border-t border-[#DCE4F0] text-center text-xs text-slate-500">
                Belum mengaktifkan produk?
                <a href="{{ route('home') }}" class="font-bold text-[#0066CC] hover:underline">Aktivasi Kode Produk</a>
            </div>
        </div>
    </section>
</main>
@endsection
