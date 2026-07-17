<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 pb-20">
        <x-slot name="header">

            <nav class="flex items-center text-sm font-medium text-mb-text-muted mb-8 space-x-2">

                <a href="{{ route('startup.index') }}" class="hover:text-[#111111] transition-colors">My Startups</a>

                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>

                </svg>

                <span class="text-[#111111]">{{ $venture->name }}</span>

            </nav>



            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-10">

                <div>

                    <h1 class="text-4xl font-bold text-[#111111] tracking-tighter">{{ $venture->name }}</h1>

                    <div class="flex flex-wrap items-center gap-3 mt-4">

                        <span class="px-4 py-1.5 bg-mb-surface-alt rounded-full text-xs font-semibold text-[#111111]">

                            Category: {{ $venture->industry }}

                        </span>

                        <span
                            class="px-4 py-1.5 bg-blue-50 border border-blue-200 rounded-full text-xs font-semibold text-blue-700 uppercase">

                            Status: {{ $venture->status }}

                        </span>

                        <span class="text-mb-text-muted text-sm font-medium flex items-center gap-1.5 ml-2">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">

                                </path>

                            </svg>

                            Last updated {{ $venture->updated_at->diffForHumans() }}

                        </span>

                    </div>

                </div>



                <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">

                    <a href="{{ route('startup.edit', $venture->id) }}">

                        <x-secondary-button class="gap-2 py-2.5!"><svg class="w-4 h-4" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">

                                </path>

                            </svg>

                            Edit Project</x-secondary-button>

                    </a>
                </div>

            </div>

        </x-slot>

        <div class="mt-6 mb-6">
            <h3 class="text-2xl font-bold text-[#111111] tracking-tight">AI Planning Modules</h3>
        </div>

        @php
            $modules = $venture->modules;
        @endphp


        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <x-module-card title="Business Analysis"
                description="Comprehensive market research and competitive landscape evaluation."
                iconColor="text-blue-600" type="business-analysis" :venture="$venture" :module="$modules->where('module_type', 'business-analysis')->first()"
                :route="route('startup.module.show', ['venture' => $venture->id, 'type' => 'business-analysis'])">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                    </path>
                </svg>
            </x-module-card>

            <x-module-card title="SWOT Analysis"
                description="Identification of Strengths, Weaknesses, Opportunities, and Threats."
                iconColor="text-purple-600" type="swot" :venture="$venture" :module="$modules->where('module_type', 'swot')->first()" :route="route('startup.module.show', ['venture' => $venture->id, 'type' => 'swot'])">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                    </path>
                </svg>
            </x-module-card>

            <x-module-card title="Business Model Canvas"
                description="Strategic management template for developing or documenting models."
                iconColor="text-amber-600" type="bmc" :venture="$venture" :module="$modules->where('module_type', 'bmc')->first()" :route="route('startup.module.show', ['venture' => $venture->id, 'type' => 'bmc'])">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
            </x-module-card>

            <x-module-card title="MVP Planner"
                description="Define the core features required for your Minimum Viable Product."
                iconColor="text-rose-600" type="mvp-planner" :venture="$venture" :module="$modules->where('module_type', 'mvp-planner')->first()" :route="route('startup.module.show', ['venture' => $venture->id, 'type' => 'mvp-planner'])">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                    </path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </x-module-card>

            <x-module-card title="Feature Planner"
                description="Detailed breakdown of product features, prioritization, and user stories."
                iconColor="text-teal-600" type="feature-planner" :venture="$venture" :module="$modules->where('module_type', 'feature-planner')->first()"
                :route="route('startup.module.show', ['venture' => $venture->id, 'type' => 'feature-planner'])">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </x-module-card>

            <x-module-card title="Roadmap"
                description="Strategic timeline outlining project milestones and deliverables."
                iconColor="text-emerald-600" type="roadmap" :venture="$venture" :module="$modules->where('module_type', 'roadmap')->first()" :route="route('startup.module.show', ['venture' => $venture->id, 'type' => 'roadmap'])">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7">
                    </path>
                </svg>
            </x-module-card>

        </div>
    </div>
</x-app-layout>
