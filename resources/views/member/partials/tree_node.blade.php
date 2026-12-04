<div class="inline-flex flex-col items-center">
    <a href="{{ route('member.network.visual', ['root' => $node['user']->member_code]) }}" class="min-w-[165px] rounded-xl border {{ $node['generation'] === 0 ? 'bg-[#002B6B] text-white border-[#002B6B]' : 'bg-white text-slate-900 border-[#DCE4F0] hover:border-[#0066CC]' }} px-3.5 py-2.5 shadow-sm text-center transition">
        <div class="text-[10px] font-bold uppercase tracking-wider {{ $node['generation'] === 0 ? 'text-amber-200' : 'text-slate-400' }}">
            {{ $node['generation'] === 0 ? 'Akar Fokus' : 'Gen '.$node['generation'] }}
        </div>
        <div class="font-mono text-xs font-bold mt-0.5 {{ $node['generation'] === 0 ? 'text-white' : 'text-[#0066CC]' }}">{{ $node['user']->member_code }}</div>
        <div class="text-xs font-bold truncate max-w-[150px]">{{ $node['user']->name }}</div>
        <div class="text-[10px] mt-1 {{ $node['generation'] === 0 ? 'text-slate-200' : 'text-slate-500' }}">Cabang langsung: {{ $node['direct_count'] }}</div>
    </a>

    @if(!empty($node['children']))
        <div class="w-px h-5 bg-slate-300"></div>
        <div class="flex items-start gap-4 pt-3 border-t border-slate-300">
            @foreach($node['children'] as $child)
                @include('member.partials.tree_node', ['node' => $child])
            @endforeach
        </div>
    @endif
</div>
