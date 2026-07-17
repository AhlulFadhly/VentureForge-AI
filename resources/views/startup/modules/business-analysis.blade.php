<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-20">
        <x-slot name="header">
            <nav class="flex items-center text-sm font-medium text-[#71717A] mb-8 space-x-2">
                <a href="{{ route('startup.index') }}" class="hover:text-[#111111] transition-colors">My Startups</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <a href="{{ route('startup.show', $venture->id) }}" class="hover:text-[#111111] transition-colors">{{ $venture->name }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-[#111111]">Business Analysis</span>
            </nav>
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-10">
                <div>
                    <h1 class="text-4xl font-bold text-[#111111] tracking-tighter">Business Analysis</h1>
                    <p class="mt-2 text-[#71717A] text-lg">Comprehensive market research & landscape evaluation.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
                    <form action="{{ url('/startups/' . $venture->id . '/modules/business-analysis/generate') }}" method="POST" class="inline">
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
            <!-- KOLOM KIRI: Laporan Analisis -->
            <div class="lg:col-span-8 space-y-8">

                <!-- Section 1: Executive Summary -->
                <div class="bg-[#F4F4F5] rounded-[30px] p-8 md:p-10">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-[#111111]">Executive Summary</h2>
                        <span class="px-4 py-1.5 text-[11px] font-bold text-blue-700 tracking-wide uppercase">Overview</span>
                    </div>
                    <p class="text-[#71717A] leading-relaxed text-[15px]">
                        {{ $data['executive_summary'] ?? 'Ringkasan eksekutif sedang diproses oleh AI...' }}
                    </p>
                </div>

                <!-- Section 2: Target Market Segments -->
                <div class="bg-white border border-[#E4E4E7] rounded-[30px] p-8 md:p-10">
                    <h2 class="text-xl font-bold text-[#111111] mb-6">Target Market Segment</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @php
                            $colors = ['blue', 'purple', 'emerald', 'amber', 'rose'];
                        @endphp

                        @foreach($data['target_markets'] ?? [] as $index => $market)
                            @php $color = $colors[$index % count($colors)]; @endphp
                            <div class="p-6 bg-[#FAFAFA] border border-[#E4E4E7] rounded-[24px] hover:border-{{ $color }}-500 transition-colors duration-300 group">
                                <div class="flex items-center gap-2 mb-4">
                                    <svg class="w-5 h-5 text-{{ $color }}-500 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    <h3 class="font-bold text-[#111111] text-sm uppercase tracking-wide">{{ $market['name'] ?? '' }}</h3>
                                </div>
                                <p class="text-xs text-[#71717A] leading-relaxed">{{ $market['description'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Section 3: Competitive Landscape -->
                <div class="bg-white border border-[#E4E4E7] rounded-[30px] p-8 md:p-10">
                    <h2 class="text-xl font-bold text-[#111111] mb-6">Competitive Landscape</h2>
                    <div class="overflow-hidden border border-[#E4E4E7] rounded-[20px]">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-[#FAFAFA] border-b border-[#E4E4E7]">
                                <tr>
                                    <th scope="col" class="px-6 py-4 font-bold text-[#111111]">Competitor</th>
                                    <th scope="col" class="px-6 py-4 font-bold text-[#111111]">Strengths</th>
                                    <th scope="col" class="px-6 py-4 font-bold text-[#111111]">Our Edge</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E4E4E7]">
                                @foreach($data['competitor_analysis'] ?? [] as $competitor)
                                <tr class="hover:bg-[#FAFAFA] transition-colors">
                                    <td class="px-6 py-4 font-bold text-[#111111] whitespace-nowrap">{{ $competitor['name'] ?? '' }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-rose-50 text-rose-700 border border-rose-100">
                                            {{ $competitor['strength'] ?? '' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            {{ $competitor['our_edge'] ?? '' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- KOLOM KANAN: Sidebar -->
            <div class="lg:col-span-4 space-y-6">
                <x-ai-insight title="AI Strategic Insight">
                    {{ $data['ai_insight'] ?? 'Insight sedang diproses oleh AI...' }}
                </x-ai-insight>
            </div>
        </div>
    </div>
</x-app-layout>