@extends('layouts.admin')

@section('title', 'Log WA Gateway — '.$labels['brand_name'])

@section('content')
<div class="bg-white border border-[#DCE4F0] rounded-2xl p-5 shadow-sm">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-lg font-extrabold text-[#002B6B]">Log Notifikasi WA Gateway</h1>
            <p class="text-xs text-slate-500">Provider aktif saat ini: <strong class="uppercase">{{ $provider }}</strong></p>
        </div>
    </div>

    <div class="overflow-x-auto border border-[#DCE4F0] rounded-xl">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#F4F7FB] text-xs uppercase text-slate-600 border-b border-[#DCE4F0]">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Penerima</th>
                    <th class="px-4 py-3">Pesan</th>
                    <th class="px-4 py-3">Provider</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE4F0]">
                @forelse($logs as $log)
                    <tr>
                        <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $log->created_at?->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 text-xs">
                            <div class="font-mono font-bold text-[#0066CC]">{{ $log->phone }}</div>
                            <div>{{ $log->user?->name ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-700 max-w-md">{{ \Illuminate\Support\Str::limit($log->message, 120) }}</td>
                        <td class="px-4 py-3 text-xs uppercase font-semibold">{{ $log->provider }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $log->status === 'sent' ? 'bg-emerald-100 text-emerald-800' : ($log->status === 'failed' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-800') }}">
                                {{ $log->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <form action="{{ route('admin.wa-logs.resend', $log) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs font-bold text-[#0066CC] hover:underline cursor-pointer">Kirim Ulang</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada log notifikasi WA.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
</div>
@endsection
