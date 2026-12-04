@extends('layouts.admin')

@section('title', 'Detail '.$member->member_code.' — '.$labels['brand_name'])

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-lg font-extrabold text-[#002B6B]">{{ $member->name }}</h1>
                <p class="font-mono text-xs text-[#0066CC]">{{ $member->member_code }}</p>
            </div>
            <form action="{{ route('admin.members.reset-password', $member) }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-bold cursor-pointer">
                    Reset Password
                </button>
            </form>
        </div>

        <form action="{{ route('admin.members.update', $member) }}" method="POST" class="space-y-3">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                <input name="name" type="text" value="{{ old('name', $member->name) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp</label>
                    <input name="phone" type="text" value="{{ old('phone', $member->phone) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                    <input name="email" type="email" value="{{ old('email', $member->email) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Bank</label>
                    <input name="bank_name" type="text" value="{{ old('bank_name', $member->bank_name) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">No. Rekening</label>
                    <input name="bank_account_no" type="text" value="{{ old('bank_account_no', $member->bank_account_no) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Atas Nama</label>
                    <input name="bank_account_name" type="text" value="{{ old('bank_account_name', $member->bank_account_name) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            @if(!$member->is_company_root)
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                    <input type="checkbox" name="is_active" value="1" @checked($member->is_active) class="rounded border-slate-300">
                    <span>Akun Mitra Aktif</span>
                </label>
            @endif
            <div>
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#003D99] text-white text-sm font-bold cursor-pointer">Simpan Data</button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm space-y-4">
        <h2 class="text-base font-extrabold text-[#002B6B]">Ringkasan Jaringan Matahari</h2>
        <div class="text-sm space-y-1">
            <div>{{ $labels['sponsor'] }}: <strong>{{ $member->networkNode?->sponsor?->name ?? 'Root Pusat' }}</strong> ({{ $member->networkNode?->sponsor?->member_code ?? '-' }})</div>
            <div>Total Jaringan: <strong class="font-mono">{{ number_format(array_sum($genSummary)) }}</strong> mitra</div>
        </div>
        <div class="space-y-1.5">
            @foreach($genSummary as $gen => $cnt)
                <div class="flex justify-between text-xs px-3 py-2 rounded-lg bg-[#F4F7FB]">
                    <span class="font-bold">Generasi {{ $gen }}</span>
                    <span class="font-mono font-bold text-[#0066CC]">{{ $cnt }} mitra</span>
                </div>
            @endforeach
        </div>
        <h3 class="text-sm font-bold text-slate-800 pt-2">Referensi Langsung Terbaru</h3>
        <ul class="text-xs space-y-1.5">
            @forelse($directReferrals as $ref)
                <li class="flex justify-between border-b border-slate-100 pb-1">
                    <span><strong class="font-mono">{{ $ref->user?->member_code }}</strong> &middot; {{ $ref->user?->name }}</span>
                    <span class="text-slate-500">{{ $ref->joined_at?->format('d M Y') }}</span>
                </li>
            @empty
                <li class="text-slate-500">Belum ada referensi langsung.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
