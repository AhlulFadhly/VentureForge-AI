<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-20">
        <x-slot name="header">
            <nav class="flex items-center text-sm font-medium text-[#71717A] mb-8 space-x-2">
                <a href="{{ route('startup.index') }}" class="hover:text-[#111111] transition-colors">My Startups</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <a href="{{ route('startup.show', $venture->id) }}" class="hover:text-[#111111] transition-colors">{{ $venture->name }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-[#111111]">MVP Planner</span>
            </nav>

            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-10">
                <div>
                    <h1 class="text-4xl font-bold text-[#111111] tracking-tighter">{{ $venture->name }} MVP Planner</h1>
                    <p class="mt-2 text-[#71717A] text-lg">Define the core features required for your Minimum Viable Product.</p>
                </div>
                
                {{-- Tombol Regenerate dengan Form --}}
                <form action="{{ url('/startups/' . $venture->id . '/modules/mvp-planner/generate') }}" method="POST">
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
                @if((session('success') || session('error')) && session('module_type') === 'mvp_planner')
                    <div class="p-4 rounded-2xl {{ session('success') ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }} border border-emerald-100 text-sm font-bold text-center">
                        {{ session('success') ?? session('error') }}
                    </div>
                @endif
                
                <div class="bg-[#F4F4F5] rounded-[30px] p-8 md:p-10">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-[#111111]">MVP Core Focus</h2>
                        <span class="px-4 py-1.5 bg-emerald-50 border border-emerald-200 rounded-full text-[11px] font-bold text-emerald-700 tracking-wide uppercase">Phase 1</span>
                    </div>
                    <p class="text-[#71717A] leading-relaxed text-[15px]">
                        {{ $data['mvp_goal'] ?? 'Tujuan MVP belum didefinisikan oleh AI.' }}
                    </p>
                </div>

                <div class="bg-white border border-[#E4E4E7] rounded-[30px] p-8 md:p-10">
                    <h2 class="text-xl font-bold text-[#111111] mb-6">Feature Prioritization Matrix</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        <div class="p-6 bg-[#FAFAFA] border border-[#E4E4E7] rounded-[24px] hover:border-emerald-500 transition-colors">
                            <h3 class="font-bold text-[#111111] text-sm uppercase tracking-wide mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Must Haves
                            </h3>
                            <ul class="space-y-3 text-xs text-[#71717A] list-disc ml-3">
                                @foreach($data['must_have'] ?? [] as $item) <li>{{ $item }}</li> @endforeach
                            </ul>
                        </div>

                        <div class="p-6 bg-[#FAFAFA] border border-[#E4E4E7] rounded-[24px] hover:border-blue-500 transition-colors">
                            <h3 class="font-bold text-[#111111] text-sm uppercase tracking-wide mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Should Haves
                            </h3>
                            <ul class="space-y-3 text-xs text-[#71717A] list-disc ml-3">
                                @foreach($data['should_have'] ?? [] as $item) <li>{{ $item }}</li> @endforeach
                            </ul>
                        </div>

                        <div class="p-6 bg-[#FAFAFA] border border-[#E4E4E7] rounded-[24px] hover:border-amber-500 transition-colors">
                            <h3 class="font-bold text-[#111111] text-sm uppercase tracking-wide mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                Future Scope
                            </h3>
                            <ul class="space-y-3 text-xs text-[#71717A] list-disc ml-3">
                                @foreach($data['future_scope'] ?? [] as $item) <li>{{ $item }}</li> @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-[#E4E4E7] rounded-[30px] p-8 md:p-10">
                    <h2 class="text-xl font-bold text-[#111111] mb-6">Success & Launch Criteria</h2>
                    <div class="space-y-4">
                        @foreach($data['success_criteria'] ?? [] as $index => $item)
                        <div class="flex items-start gap-4 p-4 rounded-xl border border-[#E4E4E7]">
                            <span class="text-sm font-bold text-[#111111] bg-[#F4F4F5] px-2.5 py-1 rounded">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h4 class="font-bold text-sm text-[#111111]">{{ $item['title'] ?? '' }}</h4>
                                <p class="text-xs text-[#71717A] mt-1">{{ $item['description'] ?? '' }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <x-ai-insight title="AI Strategic Insight">
                    {{ $data['ai_insight'] ?? 'Insight sedang diproses oleh AI...' }}
                </x-ai-insight>
            </div>
        </div>
    </div>
</x-app-layout>