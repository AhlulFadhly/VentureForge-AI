<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-20">

        <x-slot name="header">
            <nav class="flex items-center text-sm font-medium text-[#71717A] mb-8 space-x-2">
                <a href="{{ route('startup.index') }}" class="hover:text-[#111111] transition-colors">My Startups</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <a href="{{ route('startup.show', $venture->id) }}" class="hover:text-[#111111] transition-colors">
                    {{ $venture->name }}
                </a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-[#111111]">Business Model Canvas</span>
            </nav>
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-10">
                <div>
                    <h1 class="text-4xl font-bold text-[#111111] tracking-tighter">Business Model Canvas</h1>
                    <p class="mt-2 text-[#71717A] text-lg">Strategic management template for {{ $venture->name }}.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
                    <form action="{{ url('/startups/' . $venture->id . '/modules/bmc/generate') }}" method="POST" class="inline">
                        @csrf
                        <x-primary-button type="submit" class="gap-2 !py-2.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                </path>
                            </svg>
                            Regenerate
                        </x-primary-button>
                    </form>
                </div>
            </div>
        </x-slot>

        <div class="bg-[#F4F4F5] rounded-[30px] p-6 md:p-10 w-full mb-8">

            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-[#111111]">The Canvas</h2>
                <span class="px-3 py-1 bg-[#E4E4E7] rounded-md text-[11px] font-bold text-[#71717A] uppercase tracking-wide">Latest</span>
            </div>

            <div class="flex flex-col gap-5">
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

                    <div class="lg:col-span-1 bg-white border border-[#E4E4E7] rounded-[24px] p-6 hover:border-blue-400 transition-colors h-full">
                        <div class="flex items-center gap-2 mb-5">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1">
                                </path>
                            </svg>
                            <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wide">Key Partners</h3>
                        </div>
                        <ul class="space-y-4 text-sm text-[#71717A] leading-relaxed list-disc list-outside ml-4 marker:text-[#E4E4E7]">
                            @forelse($data['key_partners'] ?? [] as $item)
                                <li>{{ $item }}</li>
                            @empty
                                <li>-</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="lg:col-span-1 flex flex-col gap-5">
                        <div class="bg-white border border-[#E4E4E7] rounded-[24px] p-6 hover:border-amber-500 transition-colors flex-1">
                            <div class="flex items-center gap-2 mb-4">
                                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wide">Activities</h3>
                            </div>
                            <ul class="space-y-3 text-sm text-[#71717A] leading-relaxed list-disc list-outside ml-4 marker:text-[#E4E4E7]">
                                @forelse($data['key_activities'] ?? [] as $item)
                                    <li>{{ $item }}</li>
                                @empty
                                    <li>-</li>
                                @endforelse
                            </ul>
                        </div>
                        <div class="bg-white border border-[#E4E4E7] rounded-[24px] p-6 hover:border-teal-500 transition-colors flex-1">
                            <div class="flex items-center gap-2 mb-4">
                                <svg class="w-5 h-5 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                                    </path>
                                </svg>
                                <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wide">Resources</h3>
                            </div>
                            <ul class="space-y-3 text-sm text-[#71717A] leading-relaxed list-disc list-outside ml-4 marker:text-[#E4E4E7]">
                                @forelse($data['key_resources'] ?? [] as $item)
                                    <li>{{ $item }}</li>
                                @empty
                                    <li>-</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <div class="lg:col-span-1 bg-white border border-[#E4E4E7] rounded-[24px] p-6 hover:border-indigo-400 transition-colors h-full relative overflow-hidden">
                        <div class="absolute inset-0 bg-indigo-50/30"></div>
                        <div class="relative z-10">
                            <div class="flex items-center gap-2 mb-5">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7">
                                    </path>
                                </svg>
                                <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wide">Value Prop</h3>
                            </div>
                            <ul class="space-y-4 text-sm text-[#111111] font-medium leading-relaxed list-disc list-outside ml-4 marker:text-indigo-300">
                                @forelse($data['value_propositions'] ?? [] as $item)
                                    <li>{{ $item }}</li>
                                @empty
                                    <li>-</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <div class="lg:col-span-1 flex flex-col gap-5">
                        <div class="bg-white border border-[#E4E4E7] rounded-[24px] p-6 hover:border-rose-400 transition-colors flex-1">
                            <div class="flex items-center gap-2 mb-4">
                                <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                    </path>
                                </svg>
                                <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wide">Relationships</h3>
                            </div>
                            <ul class="space-y-3 text-sm text-[#71717A] leading-relaxed list-disc list-outside ml-4 marker:text-[#E4E4E7]">
                                @forelse($data['customer_relationships'] ?? [] as $item)
                                    <li>{{ $item }}</li>
                                @empty
                                    <li>-</li>
                                @endforelse
                            </ul>
                        </div>
                        <div class="bg-white border border-[#E4E4E7] rounded-[24px] p-6 hover:border-sky-400 transition-colors flex-1">
                            <div class="flex items-center gap-2 mb-4">
                                <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                                <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wide">Channels</h3>
                            </div>
                            <ul class="space-y-3 text-sm text-[#71717A] leading-relaxed list-disc list-outside ml-4 marker:text-[#E4E4E7]">
                                @forelse($data['channels'] ?? [] as $item)
                                    <li>{{ $item }}</li>
                                @empty
                                    <li>-</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <div class="lg:col-span-1 bg-white border border-[#E4E4E7] rounded-[24px] p-6 hover:border-purple-400 transition-colors h-full">
                        <div class="flex items-center gap-2 mb-5">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wide">Segments</h3>
                        </div>
                        <ul class="space-y-4 text-sm text-[#71717A] leading-relaxed list-disc list-outside ml-4 marker:text-[#E4E4E7]">
                            @forelse($data['customer_segments'] ?? [] as $item)
                                <li>{{ $item }}</li>
                            @empty
                                <li>-</li>
                            @endforelse
                        </ul>
                    </div>

                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mt-2">

                    <div class="bg-white border border-[#E4E4E7] rounded-[24px] p-6 hover:border-red-400 transition-colors">
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                            </svg>
                            <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wide">Cost Structure</h3>
                        </div>
                        <ul class="space-y-3 text-sm text-[#71717A] leading-relaxed list-disc list-outside ml-4 marker:text-[#E4E4E7]">
                            @forelse($data['cost_structure'] ?? [] as $item)
                                <li>{{ $item }}</li>
                            @empty
                                <li>-</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="bg-white border border-[#E4E4E7] rounded-[24px] p-6 hover:border-emerald-400 transition-colors">
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                            <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wide">Revenue Streams</h3>
                        </div>
                        <ul class="space-y-3 text-sm text-[#71717A] leading-relaxed list-disc list-outside ml-4 marker:text-[#E4E4E7]">
                            @forelse($data['revenue_streams'] ?? [] as $item)
                                <li>{{ $item }}</li>
                            @empty
                                <li>-</li>
                            @endforelse
                        </ul>
                    </div>

                </div>
            </div>

        </div>

        <div class="w-full">
            <x-ai-insight title="AI Strategic Insight">
                {{ $data['ai_insight'] ?? 'Insight model bisnis sedang diproses oleh AI...' }}
            </x-ai-insight>
        </div>

    </div>
</x-app-layout>