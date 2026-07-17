<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-end">
            <div>
                <h2 class="text-4xl font-bold text-[#111111] tracking-tighter">My Startups</h2>
                <p class="mt-2 text-mb-text-muted text-lg font-medium">Kelola portofolio bisnis dan venture Anda.</p>
            </div>
            <a href="{{ route('startup.create') }}" class="inline-flex items-center justify-center px-6 py-3 bg-[#111111] rounded-full text-sm font-semibold text-white hover:bg-mb-action-hover transition-colors">
                + New Venture
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
        
        {{-- Cek apakah user sudah punya startup di database --}}
        @if($ventures->isEmpty())
            <div class="text-center py-20 bg-mb-surface-alt rounded-[30px] border border-dashed border-mb-border">
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-mb-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-[#111111] mb-2">Belum ada venture</h3>
                <p class="text-mb-text-muted mb-6">Mulai perjalanan startup Anda dengan membuat venture pertama.</p>
                <a href="{{ route('startup.create') }}" class="inline-flex items-center justify-center px-6 py-3 bg-[#111111] rounded-full text-sm font-semibold text-white hover:bg-mb-action-hover transition-colors">
                    + Create First Venture
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                {{-- Mulai Perulangan Data --}}
                @foreach($ventures as $venture)
                    <a href="{{ route('startup.show', $venture->id) }}" class="block p-8 bg-mb-surface-alt rounded-[30px] hover:bg-mb-border transition-colors duration-300 cursor-pointer group">
                        
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mb-6">
                            <svg class="w-6 h-6 text-[#111111]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        
                        <h3 class="text-2xl font-bold text-[#111111] group-hover:underline underline-offset-4 line-clamp-1">
                            {{ $venture->name }}
                        </h3>
                        
                        <p class="mt-3 text-mb-text-muted text-sm leading-relaxed line-clamp-2">
                            {{ $venture->description }}
                        </p>
                        
                        <div class="mt-8 flex items-center gap-3">
                            <span class="px-4 py-1.5 bg-white rounded-full text-[11px] font-bold text-[#111111] uppercase truncate max-w-30">
                                {{ $venture->industry }}
                            </span>
                            
                            @if($venture->status === 'active')
                                <span class="px-4 py-1.5 bg-white rounded-full text-[11px] font-bold text-[#35D07F] uppercase">ACTIVE</span>
                            @else
                                <span class="px-4 py-1.5 bg-mb-border rounded-full text-[11px] font-bold text-mb-text-muted uppercase">{{ $venture->status }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
                {{-- Akhir Perulangan Data --}}
                
            </div>
        @endif
        
    </div>
</x-app-layout>