@extends('layouts.member')

@section('title', 'Profil & Rekening — '.$labels['brand_name'])

@section('content')
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-6 shadow-sm max-w-2xl">
    <h1 class="text-lg font-extrabold text-[#002B6B]">Profil &amp; Rekening Pencairan Komisi</h1>
    <p class="text-xs text-slate-500 mt-1 mb-5">Pastikan data bank Anda benar untuk mempermudah proses transfer komisi oleh Admin Pusat.</p>

    @if($errors->any())
        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('member.profile.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">ID {{ $labels['member'] }}</label>
                <input type="text" readonly value="{{ $user->member_code }}" class="w-full rounded-xl border border-[#DCE4F0] bg-slate-100 px-3.5 py-2 text-sm font-mono font-bold text-slate-700">
            </div>
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="phone" class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp</label>
                <input id="phone" name="phone" type="text" required value="{{ old('phone', $user->phone) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">
            </div>
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1">Email (Opsional)</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <hr class="border-[#DCE4F0]">
        <h2 class="text-sm font-extrabold text-[#002B6B]">Rekening Bank Pencairan</h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="bank_name" class="block text-xs font-bold text-slate-700 mb-1">Nama Bank</label>
                <input id="bank_name" name="bank_name" type="text" value="{{ old('bank_name', $user->bank_name) }}" placeholder="BCA / BRI / Mandiri" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label for="bank_account_no" class="block text-xs font-bold text-slate-700 mb-1">No. Rekening</label>
                <input id="bank_account_no" name="bank_account_no" type="text" value="{{ old('bank_account_no', $user->bank_account_no) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-mono">
            </div>
            <div>
                <label for="bank_account_name" class="block text-xs font-bold text-slate-700 mb-1">Atas Nama</label>
                <input id="bank_account_name" name="bank_account_name" type="text" value="{{ old('bank_account_name', $user->bank_account_name) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <hr class="border-[#DCE4F0]">
        <h2 class="text-sm font-extrabold text-[#002B6B]">Ubah Kata Sandi (Opsional)</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="new_password" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Baru</label>
                <input id="new_password" name="new_password" type="password" placeholder="Kosongkan jika tidak diubah" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label for="new_password_confirmation" class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                <input id="new_password_confirmation" name="new_password_confirmation" type="password" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-sm font-bold cursor-pointer">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection
