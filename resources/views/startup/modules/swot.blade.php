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
                <span class="text-[#111111]">SWOT Analysis</span>
            </nav>

            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-10">
                <div>
                    <h1 class="text-4xl font-bold text-[#111111] tracking-tighter">SWOT Analysis</h1>
                    <p class="mt-2 text-[#71717A] text-lg">AI-generated market positioning report.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
                    <form action="{{ url('/startups/' . $venture->id . '/modules/swot/generate') }}" method="POST" class="inline">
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

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <div class="lg:col-span-8 bg-[#F4F4F5] rounded-[30px] p-6 md:p-8">

                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-bold text-[#111111]">Strategic Quadrants</h2>
                    <span class="px-3 py-1 bg-[#E4E4E7] rounded-md text-[11px] font-bold text-[#71717A] uppercase tracking-wider">Latest</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div class="bg-white border border-[#E4E4E7] rounded-[24px] p-6 flex flex-col hover:border-emerald-500 transition-colors duration-300">
                        <div class="flex items-center gap-2.5 mb-5">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            <h3 class="text-sm font-bold text-[#111111] tracking-wide uppercase">Strengths</h3>
                        </div>
                        <ul class="space-y-4 text-sm text-[#71717A] leading-relaxed list-disc list-outside ml-4 marker:text-[#E4E4E7]">
                            @forelse($data['strengths'] ?? [] as $item)
                                <li>{{ $item }}</li>
                            @empty
                                <li>Belum ada data kekuatan. Silakan klik Regenerate.</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="bg-white border border-[#E4E4E7] rounded-[24px] p-6 flex flex-col hover:border-red-500 transition-colors duration-300">
                        <div class="flex items-center gap-2.5 mb-5">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                            </svg>
                            <h3 class="text-sm font-bold text-[#111111] tracking-wide uppercase">Weaknesses</h3>
                        </div>
                        <ul class="space-y-4 text-sm text-[#71717A] leading-relaxed list-disc list-outside ml-4 marker:text-[#E4E4E7]">
                            @forelse($data['weaknesses'] ?? [] as $item)
                                <li>{{ $item }}</li>
                            @empty
                                <li>Belum ada data kelemahan. Silakan klik Regenerate.</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="bg-white border border-[#E4E4E7] rounded-[24px] p-6 flex flex-col hover:border-blue-500 transition-colors duration-300">
                        <div class="flex items-center gap-2.5 mb-5">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                </path>
                            </svg>
                            <h3 class="text-sm font-bold text-[#111111] tracking-wide uppercase">Opportunities</h3>
                        </div>
                        <ul class="space-y-4 text-sm text-[#71717A] leading-relaxed list-disc list-outside ml-4 marker:text-[#E4E4E7]">
                            @forelse($data['opportunities'] ?? [] as $item)
                                <li>{{ $item }}</li>
                            @empty
                                <li>Belum ada data peluang. Silakan klik Regenerate.</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="bg-white border border-[#E4E4E7] rounded-[24px] p-6 flex flex-col hover:border-amber-500 transition-colors duration-300">
                        <div class="flex items-center gap-2.5 mb-5">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                </path>
                            </svg>
                            <h3 class="text-sm font-bold text-[#111111] tracking-wide uppercase">Threats</h3>
                        </div>
                        <ul class="space-y-4 text-sm text-[#71717A] leading-relaxed list-disc list-outside ml-4 marker:text-[#E4E4E7]">
                            @forelse($data['threats'] ?? [] as $item)
                                <li>{{ $item }}</li>
                            @empty
                                <li>Belum ada data ancaman. Silakan klik Regenerate.</li>
                            @endforelse
                        </ul>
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