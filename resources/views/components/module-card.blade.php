@props(['type', 'title', 'description', 'iconColor', 'module', 'route', 'venture'])

{{-- Tambahkan class 'relative' agar notifikasi bisa melayang di dalam card ini --}}
<div class="relative bg-white border border-mb-border rounded-[24px] p-6 flex flex-col h-full hover:border-[#111111] transition-colors overflow-hidden">
    
    {{-- NOTIFIKASI MELAYANG (Hanya muncul jika module_type sama dengan type card ini) --}}
    @if((session('success') || session('error')) && session('module_type') === $type)
        <div x-data="{ show: true }" 
             x-init="setTimeout(() => show = false, 6000)" 
             x-show="show"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="absolute top-4 left-4 right-4 z-10 shadow-sm rounded-xl">
             
            @if(session('success'))
                <div class="p-2.5 text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-xl text-center">
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="p-2.5 text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-100 rounded-xl text-center">
                    {{ session('error') }}
                </div>
            @endif
        </div>
    @endif
    
    <div class="flex justify-between items-start">
        {{-- Icon --}}
        <div class="w-10 h-10 flex items-center justify-center {{ $iconColor }}">
            {{ $slot }}
        </div>

        {{-- Status --}}
        @if($module)
            <span class="px-3 py-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 rounded-full flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                Completed
            </span>
        @else
            <span class="px-3 py-1 text-[10px] font-bold text-amber-700 bg-amber-50 rounded-full flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                Pending
            </span>
        @endif
    </div>

    <h4 class="text-lg font-bold text-[#111111] mt-5">
        {{ $title }}
    </h4>

    <p class="mt-2 text-mb-text-muted text-sm leading-relaxed">
        {{ $description }}
    </p>

    {{-- Kunci tinggi minimum area ini agar ukuran card selalu sejajar --}}
    <div class="mt-auto pt-6 min-h-[110px] flex flex-col justify-end">
        @if($module)
            <p class="text-[11px] font-medium text-mb-text-muted mb-4 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Generated {{ $module->updated_at->diffForHumans() }}
            </p>

            <div class="flex gap-2">
                {{-- Regenerate --}}
                <form action="{{ route('startup.generate-module', ['venture' => $venture->id, 'type' => $type]) }}" method="POST" class="w-1/2" x-data="{ loading: false }" @submit="loading = true">
                    @csrf
                    <x-secondary-button type="submit" class="w-full justify-center !px-0" x-bind:disabled="loading">
                        <template x-if="!loading">
                            <span>Regenerate</span>
                        </template>
                        <template x-if="loading">
                            <span class="flex items-center justify-center">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                            </span>
                        </template>
                    </x-secondary-button>
                </form>

                {{-- Detail --}}
                <a href="{{ $route }}" class="w-1/2 py-2 bg-mb-surface-alt rounded-full text-sm font-semibold text-[#111111] hover:bg-mb-border transition-colors text-center flex items-center justify-center">
                    Open Detail
                </a>
            </div>
        @else
            <form action="{{ route('startup.generate-module', ['venture' => $venture->id, 'type' => $type]) }}" method="POST" class="w-full" x-data="{ loading: false }" @submit="loading = true">
                @csrf
                <x-primary-button type="submit" class="w-full justify-center gap-2 py-3" x-bind:disabled="loading">
                    <template x-if="!loading">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            Generate Now
                        </span>
                    </template>
                    <template x-if="loading">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                            Generating...
                        </span>
                    </template>
                </x-primary-button>
            </form>
        @endif
    </div>
</div>