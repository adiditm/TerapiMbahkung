@extends('layouts.admin')

@section('title', 'Detail '.$member->member_code.' — '.$labels['brand_name'])

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-start">
    <div class="space-y-5">
        <div class="portal-card border rounded-2xl p-5">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#E3DCC8]">
                <div>
                    <h1 class="text-lg font-bold text-[#062C3C]">{{ $member->name }}</h1>
                    <p class="font-mono text-xs font-bold text-[#0B5E56]">{{ $member->member_code }}</p>
                </div>
                <a href="{{ route('admin.members.index') }}" class="text-xs font-bold text-[#0B5E56] hover:underline">&larr; Semua {{ $labels['member'] }}</a>
            </div>

            @if($errors->default->any())
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->default->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.members.update', $member) }}" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label for="member_name" class="block text-xs font-bold text-[#062C3C] mb-1">Nama Lengkap</label>
                    <input id="member_name" name="name" type="text" value="{{ old('name', $member->name) }}" required class="w-full rounded-xl border border-[#C4D3CE] px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="member_phone" class="block text-xs font-bold text-[#062C3C] mb-1">No. WhatsApp</label>
                        <input id="member_phone" name="phone" type="text" value="{{ old('phone', $member->phone) }}" required class="w-full rounded-xl border border-[#C4D3CE] px-3 py-2 text-sm font-mono">
                    </div>
                    <div>
                        <label for="member_email" class="block text-xs font-bold text-[#062C3C] mb-1">Email</label>
                        <input id="member_email" name="email" type="email" value="{{ old('email', $member->email) }}" class="w-full rounded-xl border border-[#C4D3CE] px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <div>
                        <label for="member_bank_name" class="block text-xs font-bold text-[#062C3C] mb-1">Bank</label>
                        <input id="member_bank_name" name="bank_name" type="text" value="{{ old('bank_name', $member->bank_name) }}" class="w-full rounded-xl border border-[#C4D3CE] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="member_bank_account_no" class="block text-xs font-bold text-[#062C3C] mb-1">No. Rekening</label>
                        <input id="member_bank_account_no" name="bank_account_no" type="text" value="{{ old('bank_account_no', $member->bank_account_no) }}" class="w-full rounded-xl border border-[#C4D3CE] px-3 py-2 text-sm font-mono">
                    </div>
                    <div>
                        <label for="member_bank_account_name" class="block text-xs font-bold text-[#062C3C] mb-1">Atas Nama</label>
                        <input id="member_bank_account_name" name="bank_account_name" type="text" value="{{ old('bank_account_name', $member->bank_account_name) }}" class="w-full rounded-xl border border-[#C4D3CE] px-3 py-2 text-sm">
                    </div>
                </div>
                @if(!$member->is_company_root)
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked($member->is_active) class="rounded border-[#C4D3CE] text-[#0F766E]">
                        <span>Akun Mitra Aktif</span>
                    </label>
                @endif
                <div class="pt-1">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#116A4B] to-[#15803D] hover:brightness-110 text-white text-sm font-bold shadow-sm transition cursor-pointer">Simpan Data</button>
                </div>
            </form>
        </div>

        <!-- Explicit Password + Confirmation Card -->
        <div class="portal-card border border-t-[3px] border-t-[#C89B3C] rounded-2xl p-5">
            <div class="pb-3 mb-4 border-b border-[#E3DCC8]">
                <h2 class="text-base font-bold text-[#062C3C]">Ubah Kata Sandi Mitra</h2>
                <p class="text-xs text-slate-600 mt-0.5">Tetapkan kata sandi baru secara manual untuk akun <span class="font-mono font-bold text-[#0B5E56]">{{ $member->member_code }}</span>.</p>
            </div>

            @if($errors->passwordReset->any())
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->passwordReset->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.members.reset-password', $member) }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="reset_password" class="block text-xs font-bold text-[#062C3C] mb-1">Kata Sandi Baru</label>
                        <input
                            id="reset_password"
                            name="password"
                            type="password"
                            required
                            minlength="6"
                            autocomplete="new-password"
                            placeholder="Minimal 6 karakter"
                            class="w-full rounded-xl border border-[#C4D3CE] px-3 py-2 text-sm"
                        >
                    </div>
                    <div>
                        <label for="reset_password_confirmation" class="block text-xs font-bold text-[#062C3C] mb-1">Konfirmasi Kata Sandi Baru</label>
                        <input
                            id="reset_password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            minlength="6"
                            autocomplete="new-password"
                            placeholder="Ulangi kata sandi baru"
                            class="w-full rounded-xl border border-[#C4D3CE] px-3 py-2 text-sm"
                        >
                    </div>
                </div>
                <div class="pt-1">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#116A4B] to-[#15803D] hover:brightness-110 text-white text-sm font-bold shadow-sm transition cursor-pointer">
                        Simpan Kata Sandi Baru
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="portal-card border rounded-2xl p-5 space-y-4">
        <h2 class="text-base font-bold text-[#062C3C] pb-3 border-b border-[#E3DCC8]">Ringkasan Jaringan Matahari</h2>
        <div class="text-sm space-y-1.5">
            <div>{{ $labels['sponsor'] }}: <strong class="text-[#062C3C]">{{ $member->networkNode?->sponsor?->name ?? 'Root Pusat' }}</strong> <span class="font-mono text-xs text-[#0B5E56]">({{ $member->networkNode?->sponsor?->member_code ?? '-' }})</span></div>
            <div>Total Jaringan: <strong class="font-mono text-[#062C3C]">{{ number_format(array_sum($genSummary)) }}</strong> mitra</div>
        </div>
        <div class="space-y-1.5">
            @foreach($genSummary as $gen => $cnt)
                <div class="flex justify-between text-xs px-3 py-2 rounded-lg bg-[#F3F8F6] border border-[#CAD8D4]">
                    <span class="font-bold text-[#062C3C]">Generasi {{ $gen }}</span>
                    <span class="font-mono font-bold text-[#0B5E56]">{{ $cnt }} mitra</span>
                </div>
            @endforeach
        </div>
        <h3 class="text-sm font-bold text-[#062C3C] pt-2">Referensi Langsung Terbaru</h3>
        <ul class="text-xs space-y-1.5">
            @forelse($directReferrals as $ref)
                <li class="flex justify-between border-b border-[#E3ECE8] pb-1.5">
                    <span><strong class="font-mono text-[#0B5E56]">{{ $ref->user?->member_code }}</strong> &middot; {{ $ref->user?->name }}</span>
                    <span class="text-slate-600">{{ $ref->joined_at?->format('d M Y') }}</span>
                </li>
            @empty
                <li class="text-slate-600">Belum ada referensi langsung.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
