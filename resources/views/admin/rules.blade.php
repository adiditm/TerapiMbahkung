@extends('layouts.admin')

@section('title', 'Rules Config — '.$labels['brand_name'])

@section('content')
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-6 shadow-sm">
    <h1 class="text-lg font-extrabold text-[#002B6B]">Pengaturan Nilai Sistem (Rules Config)</h1>
    <p class="text-xs text-slate-500 mt-0.5 mb-5">Atur nilai komisi, batas harian, aktivasi fitur tersembunyi, WA Gateway, dan penyamaran istilah.</p>

    @if($errors->any())
        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.rules.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- 1. Branding & Root -->
        <div class="border border-[#DCE4F0] rounded-xl p-4 space-y-3">
            <h2 class="text-sm font-extrabold text-[#002B6B]">Identitas &amp; Top ID Perusahaan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Brand</label>
                    <input name="brand_name" type="text" value="{{ old('brand_name', $values['brand_name'] ?? 'Terapi Mbahkung') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tagline Brand</label>
                    <input name="brand_tagline" type="text" value="{{ old('brand_tagline', $values['brand_tagline'] ?? '') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Top ID Perusahaan (Default Referral)</label>
                    <input name="company_root_code" type="text" value="{{ old('company_root_code', $values['company_root_code'] ?? 'MBAHKUNG') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono uppercase">
                </div>
            </div>
        </div>

        <!-- 2. Sponsor Bonus & Feature Toggles -->
        <div class="border border-[#DCE4F0] rounded-xl p-4 space-y-4">
            <h2 class="text-sm font-extrabold text-[#002B6B]">Komisi Utama &amp; Toggle Fitur Tersembunyi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Komisi Penjualan Langsung / Sponsor (Rp)</label>
                    <input name="sponsor_bonus_amount" type="number" min="0" value="{{ old('sponsor_bonus_amount', $values['sponsor_bonus_amount'] ?? 100000) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Potongan Admin (%)</label>
                    <input name="admin_fee_percent" type="number" min="0" max="50" value="{{ old('admin_fee_percent', $values['admin_fee_percent'] ?? 0) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                <label class="flex items-start gap-3 p-3 rounded-xl bg-[#F4F7FB] border border-[#DCE4F0] cursor-pointer">
                    <input type="checkbox" name="feature_level_bonus_enabled" value="1" @checked(($values['feature_level_bonus_enabled'] ?? '0') === '1') class="mt-0.5 rounded border-slate-300">
                    <span>
                        <strong class="block text-xs text-slate-900">Aktifkan Bonus Level / Generasi</strong>
                        <span class="block text-[11px] text-slate-500">Default nonaktif (disembunyikan). Aktifkan jika ingin menghitung &amp; menampilkan bonus multi-generasi.</span>
                    </span>
                </label>

                <label class="flex items-start gap-3 p-3 rounded-xl bg-[#F4F7FB] border border-[#DCE4F0] cursor-pointer">
                    <input type="checkbox" name="feature_visual_tree_enabled" value="1" @checked(($values['feature_visual_tree_enabled'] ?? '0') === '1') class="mt-0.5 rounded border-slate-300">
                    <span>
                        <strong class="block text-xs text-slate-900">Aktifkan Visual Pohon Matahari</strong>
                        <span class="block text-[11px] text-slate-500">Default nonaktif (hanya mode tabel). Aktifkan untuk menampilkan diagram pohon di Area Mitra.</span>
                    </span>
                </label>
            </div>
        </div>

        <!-- 3. Prepared Level Bonus Settings -->
        <div class="border border-[#DCE4F0] rounded-xl p-4 space-y-3">
            <h2 class="text-sm font-extrabold text-[#002B6B]">Konfigurasi Bonus Level / Generasi (Siap Pakai Saat Diaktifkan)</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kedalaman Generasi</label>
                    <input name="level_bonus_depth" type="number" min="1" max="10" value="{{ old('level_bonus_depth', $values['level_bonus_depth'] ?? 5) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Bonus Level / Hari (Rp)</label>
                    <input name="max_daily_level_bonus" type="number" min="0" value="{{ old('max_daily_level_bonus', $values['max_daily_level_bonus'] ?? 1000000) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Omzet Level / Hari (Rp)</label>
                    <input name="max_daily_level_omzet" type="number" min="0" value="{{ old('max_daily_level_omzet', $values['max_daily_level_omzet'] ?? 10000000) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Bonus Gen 1 (Rp)</label>
                    <input name="level_bonus_gen_1" type="number" min="0" value="{{ old('level_bonus_gen_1', $values['level_bonus_gen_1'] ?? 25000) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Bonus Gen 2 (Rp)</label>
                    <input name="level_bonus_gen_2" type="number" min="0" value="{{ old('level_bonus_gen_2', $values['level_bonus_gen_2'] ?? 15000) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Bonus Gen 3 (Rp)</label>
                    <input name="level_bonus_gen_3" type="number" min="0" value="{{ old('level_bonus_gen_3', $values['level_bonus_gen_3'] ?? 10000) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Bonus Gen 4 (Rp)</label>
                    <input name="level_bonus_gen_4" type="number" min="0" value="{{ old('level_bonus_gen_4', $values['level_bonus_gen_4'] ?? 5000) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Bonus Gen 5 (Rp)</label>
                    <input name="level_bonus_gen_5" type="number" min="0" value="{{ old('level_bonus_gen_5', $values['level_bonus_gen_5'] ?? 5000) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
            </div>
        </div>

        <!-- 4. WA Gateway -->
        <div class="border border-[#DCE4F0] rounded-xl p-4 space-y-3">
            <h2 class="text-sm font-extrabold text-[#002B6B]">Pengaturan WA Gateway</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Provider</label>
                    <select name="wa_gateway_provider" id="wa_gateway_provider" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        @foreach(['log' => 'Mode Simulasi (Log Lokal)', 'fonnte' => 'Fonnte', 'starsender' => 'Starsender', 'wablas' => 'Wablas', 'meta_cloud_api' => 'Meta WhatsApp Cloud API (Resmi)'] as $k => $v)
                            <option value="{{ $k }}" @selected(($values['wa_gateway_provider'] ?? 'log') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div data-wa-provider-panel="fonnte" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Fonnte API Token</label>
                    <input name="wa_fonnte_api_token" type="password" value="{{ old('wa_fonnte_api_token', $values['wa_fonnte_api_token'] ?? '') }}" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
            </div>

            <div data-wa-provider-panel="starsender" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">StarSender API Token</label>
                    <input name="wa_starsender_api_token" type="password" value="{{ old('wa_starsender_api_token', $values['wa_starsender_api_token'] ?? '') }}" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
            </div>

            <div data-wa-provider-panel="wablas" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Wablas API Token</label>
                    <input name="wa_wablas_api_token" type="password" value="{{ old('wa_wablas_api_token', $values['wa_wablas_api_token'] ?? '') }}" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
            </div>

            <div data-wa-provider-panel="meta_cloud_api" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Meta Access Token</label>
                    <input name="wa_meta_access_token" type="password" value="{{ old('wa_meta_access_token', $values['wa_meta_access_token'] ?? '') }}" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Meta Phone Number ID</label>
                    <input name="wa_meta_phone_number_id" type="text" value="{{ old('wa_meta_phone_number_id', $values['wa_meta_phone_number_id'] ?? '') }}" placeholder="Contoh: 123456789012345" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Template Meta</label>
                    <input name="wa_meta_template_name" type="text" value="{{ old('wa_meta_template_name', $values['wa_meta_template_name'] ?? '') }}" placeholder="aktivasi_terapi_mbahkung" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Bahasa Template Meta</label>
                    <input name="wa_meta_template_language" type="text" value="{{ old('wa_meta_template_language', $values['wa_meta_template_language'] ?? 'id') }}" placeholder="id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
            </div>
            <p data-wa-provider-panel="meta_cloud_api" class="text-[11px] text-slate-500">Gunakan permanent/system-user token dan template Meta yang disetujui dengan tepat satu parameter BODY: <code>{{ '{' }}{{ '{' }}1{{ '}' }}{{ '}' }}</code>. Pesan aktivasi di bawah akan dikirim sebagai nilai parameter tersebut.</p>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Template Pesan WA Aktivasi</label>
                <textarea name="wa_activation_template" rows="4" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-mono">{{ old('wa_activation_template', $values['wa_activation_template'] ?? '') }}</textarea>
                <p class="text-[11px] text-slate-500 mt-1">Placeholder: <code>{name}</code>, <code>{member_code}</code>, <code>{password}</code>, <code>{replica_url}</code>, <code>{login_url}</code></p>
            </div>
        </div>

        <!-- 5. Penyamaran Istilah -->
        <div class="border border-[#DCE4F0] rounded-xl p-4 space-y-3">
            <h2 class="text-sm font-extrabold text-[#002B6B]">Penyamaran Istilah (Direct Selling Terminology)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Istilah Member</label>
                    <input name="label_member" type="text" value="{{ old('label_member', $values['label_member'] ?? 'Mitra') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Istilah Sponsor</label>
                    <input name="label_sponsor" type="text" value="{{ old('label_sponsor', $values['label_sponsor'] ?? 'Mitra Pengundang') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Istilah Genealogi</label>
                    <input name="label_network" type="text" value="{{ old('label_network', $values['label_network'] ?? 'Jaringan Kemitraan') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Istilah Bonus Sponsor</label>
                    <input name="label_sponsor_bonus" type="text" value="{{ old('label_sponsor_bonus', $values['label_sponsor_bonus'] ?? 'Komisi Penjualan Langsung') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Istilah Bonus Level</label>
                    <input name="label_level_bonus" type="text" value="{{ old('label_level_bonus', $values['label_level_bonus'] ?? 'Komisi Pengembangan Generasi') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <button type="submit" class="px-6 py-3 rounded-xl bg-[#15803D] hover:bg-[#166534] text-white text-sm font-bold cursor-pointer">
            Simpan Pengaturan Sistem
        </button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const provider = document.getElementById('wa_gateway_provider');
        const panels = document.querySelectorAll('[data-wa-provider-panel]');
        const updatePanels = () => panels.forEach((panel) => {
            panel.classList.toggle('hidden', panel.dataset.waProviderPanel !== provider.value);
        });

        provider.addEventListener('change', updatePanels);
        updatePanels();
    });
</script>
@endsection
