<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-20">
        <x-slot name="header">
            <nav class="flex items-center text-sm font-medium text-[#71717A] mb-8 space-x-2">
                <a href="{{ route('startup.index') }}" class="hover:text-[#111111] transition-colors">My Startups</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <a href="{{ route('startup.show', $venture->id) }}" class="hover:text-[#111111] transition-colors">{{ $venture->name }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-[#111111]">Feature Planner</span>
            </nav>

            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-10">
                <div>
                    <h1 class="text-4xl font-bold text-[#111111] tracking-tighter">Feature Planner</h1>
                    <p class="mt-2 text-[#71717A] text-lg">Detailed breakdown of product features, prioritization, and user stories.</p>
                </div>

                {{-- Regenerate Form --}}
                <form action="{{ url('/startups/' . $venture->id . '/modules/feature-planner/generate') }}" method="POST">
                    @csrf
                    <x-primary-button type="submit" class="gap-2 !py-2.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        Regenerate
                    </x-primary-button>
                </form>
            </div>
        </x-slot>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-8">
                
                {{-- Notifikasi --}}
                @if((session('success') || session('error')) && session('module_type') === 'feature_planner')
                    <div class="p-4 rounded-2xl {{ session('success') ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }} border border-emerald-100 text-sm font-bold text-center">
                        {{ session('success') ?? session('error') }}
                    </div>
                @endif

                @foreach($data['epics'] ?? [] as $epic)
                <div class="bg-white border border-[#E4E4E7] rounded-[30px] p-6 md:p-8">
                    <div class="flex items-center gap-2 mb-6">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <h2 class="text-xl font-bold text-[#111111]">Epic: {{ $epic['name'] ?? 'Untitled' }}</h2>
                    </div>

                    <div class="space-y-4">
                        @foreach($epic['features'] ?? [] as $feature)
                        <div class="p-4 bg-[#F4F4F5] rounded-[20px] flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div>
                                <h4 class="font-bold text-sm text-[#111111]">{{ $feature['title'] ?? 'Untitled Feature' }}</h4>
                                <p class="text-xs text-[#71717A] mt-1">{{ $feature['description'] ?? '' }}</p>
                            </div>
                            <span class="px-3 py-1 border rounded-full text-[10px] font-bold whitespace-nowrap 
                                {{ ($feature['priority'] ?? '') == 'High' ? 'bg-red-50 border-red-100 text-red-700' : 'bg-blue-50 border-blue-100 text-blue-700' }}">
                                {{ strtoupper($feature['priority'] ?? 'MEDIUM') }} PRIORITY
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>

            <div class="lg:col-span-4 space-y-6">
                <x-ai-insight title="AI Feature Insights">
                    {{ $data['ai_insight'] ?? 'Insight sedang diproses oleh AI...' }}
                </x-ai-insight>
            </div>
        </div>
    </div>
</x-app-layout>