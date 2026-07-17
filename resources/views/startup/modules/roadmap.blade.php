<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-20">
        <x-slot name="header">
            <nav class="flex items-center text-sm font-medium text-[#71717A] mb-8 space-x-2">
                <a href="{{ route('startup.index') }}" class="hover:text-[#111111] transition-colors">My Startups</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <a href="{{ route('startup.show', $venture->id) }}" class="hover:text-[#111111] transition-colors">{{ $venture->name }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-[#111111]">Roadmap</span>
            </nav>

            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-10">
                <div>
                    <h1 class="text-4xl font-bold text-[#111111] tracking-tighter">Product Roadmap</h1>
                    <p class="mt-2 text-[#71717A] text-lg">Strategic timeline outlining project milestones.</p>
                </div>

                {{-- Tombol Regenerate dengan Form --}}
                <form action="{{ url('/startups/' . $venture->id . '/modules/roadmap/generate') }}" method="POST">
                    @csrf
                    <x-primary-button type="submit" class="gap-2 !py-2.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        Regenerate
                    </x-primary-button>
                </form>
            </div>
        </x-slot>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 bg-[#F4F4F5] rounded-[30px] p-6 md:p-10 space-y-8">
                
                {{-- Notifikasi --}}
                @if((session('success') || session('error')) && session('module_type') === 'roadmap')
                    <div class="p-4 rounded-2xl {{ session('success') ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }} border border-emerald-100 text-sm font-bold text-center mb-6">
                        {{ session('success') ?? session('error') }}
                    </div>
                @endif

                @php
                    $phases = [
                        ['key' => 'phase_1', 'name' => 'PHASE 1 (NOW)', 'color' => 'indigo'],
                        ['key' => 'phase_2', 'name' => 'PHASE 2 (NEXT)', 'color' => 'teal'],
                        ['key' => 'phase_3', 'name' => 'PHASE 3 (FUTURE)', 'color' => 'gray']
                    ];
                @endphp

                @foreach($phases as $phase)
                @if(isset($data[$phase['key']]))
                <div class="relative pl-8 border-l-2 border-{{ $phase['color'] }}-500 last:border-l-0 pb-8">
                    <div class="absolute -left-[7px] top-1.5 w-3 h-3 bg-{{ $phase['color'] }}-500 rounded-full"></div>

                    <div class="flex items-center gap-3 mb-3">
                        <span class="text-xs font-bold text-{{ $phase['color'] }}-700 bg-{{ $phase['color'] }}-50 border border-{{ $phase['color'] }}-100 px-3 py-1 rounded-full">
                            {{ $phase['name'] }}
                        </span>
                        <h3 class="text-lg font-bold text-[#111111]">{{ $data[$phase['key']]['title'] ?? 'Milestone' }}</h3>
                    </div>

                    <div class="bg-white border border-[#E4E4E7] rounded-[24px] p-6 space-y-3">
                        <p class="text-sm text-[#71717A] leading-relaxed">{{ $data[$phase['key']]['description'] ?? '' }}</p>
                        
                        @if(!empty($data[$phase['key']]['milestones']))
                        <div class="h-px bg-[#E4E4E7] my-4"></div>
                        <h4 class="text-[10px] font-bold text-[#111111] uppercase tracking-wide mb-3">Key Milestones</h4>
                        <ul class="space-y-2.5">
                            @foreach($data[$phase['key']]['milestones'] as $milestone)
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1.5 w-1.5 h-1.5 bg-{{ $phase['color'] }}-500 rounded-full flex-shrink-0"></span>
                                <span class="text-sm text-[#71717A]">{{ $milestone }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>
                @endif
                @endforeach
            </div>

            <div class="lg:col-span-4 space-y-6">
                <x-ai-insight title="AI Timeline Strategy">
                    {{ $data['ai_insight'] ?? 'Insight sedang diproses oleh AI...' }}
                </x-ai-insight>
            </div>
        </div>
    </div>
</x-app-layout>