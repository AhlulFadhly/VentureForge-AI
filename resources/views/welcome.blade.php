<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo-2.svg') }}">
    <title>{{ config('app.name', 'VentureForge AI') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-[#111111] selection:bg-black selection:text-white">

    <x-landing-navbar />

    <main class="pt-40 flex flex-col items-center">
    
        <!-- 1. HERO SECTION -->
        <div class="px-4 text-center w-full max-w-7xl mx-auto">
            <h1 class="text-5xl md:text-7xl lg:text-[80px] font-bold tracking-tighter leading-[1.05] max-w-4xl mx-auto mb-6 text-[#111111]">
                Discover real-world<br />business inspiration.
            </h1>

            <p class="text-lg md:text-xl text-mb-text-muted max-w-2xl mx-auto mb-10">
                Featuring over 1,000 AI-generated business plans, and 200 pitch decks —<br class="hidden md:block"/> New content weekly.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mb-24">
                <a href="{{ route('register') }}" class="px-6 py-3.5 bg-[#111111] text-white rounded-full text-sm font-semibold hover:bg-black/80 transition-colors">
                    Join for free
                </a>
                <a href="#how-it-works" class="px-6 py-3.5 bg-white border border-mb-border text-[#111111] rounded-full text-sm font-semibold hover:bg-mb-surface-alt flex items-center transition-colors">
                    See how it works 
                    <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

            <div class="flex flex-col items-center">
                <p class="text-xs font-medium text-mb-text-light mb-6">Trusted by design teams at</p>
                <div class="flex flex-wrap justify-center items-center gap-10 opacity-40 grayscale">
                    <span class="font-bold text-xl tracking-tighter">Metalab</span>
                    <span class="font-bold text-xl tracking-tighter">Meta</span>
                    <span class="font-bold text-xl tracking-tighter">airbnb</span>
                    <span class="font-bold text-xl tracking-tighter uppercase">Cursor</span>
                </div>
            </div>
        </div>

        <!-- 2. APP MOCKUP SECTION -->
        <div class="w-full max-w-6xl mx-auto mt-20 px-4">
            <div class="w-full bg-gradient-to-b from-[#F4F4F5] to-white rounded-[40px] pt-12 px-4 md:px-12 flex justify-center overflow-hidden h-125 border border-[#E4E4E7]/50 shadow-sm">
                <div class="w-full max-w-4xl bg-white rounded-t-3xl shadow-lg border border-mb-border flex flex-col overflow-hidden transform transition-transform hover:-translate-y-2 duration-500">
                    <div class="h-12 border-b border-mb-border flex items-center px-4 gap-2 bg-mb-surface">
                        <div class="w-3 h-3 rounded-full bg-rose-400"></div>
                        <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                        <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                        <div class="mx-auto h-7 w-64 bg-white border border-mb-border rounded-md flex items-center px-2 text-[10px] text-mb-text-light font-mono justify-center">
                            app.ventureforge.ai
                        </div>
                    </div>
                    <div class="flex-1 bg-white relative overflow-hidden">
                        <!-- Decorative mockup content -->
                        <div class="absolute inset-0 p-8 grid grid-cols-3 gap-6 opacity-30 pointer-events-none">
                            <div class="col-span-1 space-y-4">
                                <div class="h-4 bg-gray-200 rounded w-1/2"></div>
                                <div class="h-20 bg-gray-100 rounded-xl"></div>
                                <div class="h-20 bg-gray-100 rounded-xl"></div>
                            </div>
                            <div class="col-span-2 space-y-4">
                                <div class="h-32 bg-indigo-50 rounded-2xl border border-indigo-100"></div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="h-40 bg-emerald-50 rounded-2xl border border-emerald-100"></div>
                                    <div class="h-40 bg-amber-50 rounded-2xl border border-amber-100"></div>
                                </div>
                            </div>
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center backdrop-blur-[2px]">
                            <span class="text-[#111111] font-bold text-lg bg-white/80 border border-[#E4E4E7] px-8 py-4 rounded-full shadow-sm backdrop-blur-md">
                                AI-Powered Dashboard
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. HOW IT WORKS (FLOW) -->
        <div id="how-it-works" class="w-full max-w-7xl mx-auto px-4 py-32 border-t border-[#E4E4E7] mt-10">
            <div class="text-center mb-16">
                <span class="text-indigo-600 font-bold text-sm tracking-widest uppercase mb-2 block">Workflow</span>
                <h2 class="text-3xl md:text-5xl font-bold tracking-tighter text-[#111111]">From raw idea to execution.</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
                <!-- Line connector (hidden on mobile) -->
                <div class="hidden md:block absolute top-12 left-1/6 right-1/6 h-[2px] bg-gradient-to-r from-transparent via-[#E4E4E7] to-transparent z-0"></div>

                <!-- Step 1 -->
                <div class="bg-white border border-[#E4E4E7] rounded-[32px] p-8 relative z-10 hover:shadow-lg transition-shadow duration-300 hover:border-amber-300">
                    <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                    </div>
                    <span class="text-[#71717A] font-bold text-sm mb-2 block">Step 01</span>
                    <h3 class="text-xl font-bold text-[#111111] mb-3">Describe your vision</h3>
                    <p class="text-[#71717A] text-sm leading-relaxed">Input your startup idea, target market, and basic concept. The more details you provide, the better the AI adapts.</p>
                </div>

                <!-- Step 2 -->
                <div class="bg-white border border-[#E4E4E7] rounded-[32px] p-8 relative z-10 hover:shadow-lg transition-shadow duration-300 hover:border-indigo-300">
                    <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <span class="text-[#71717A] font-bold text-sm mb-2 block">Step 02</span>
                    <h3 class="text-xl font-bold text-[#111111] mb-3">AI Engine processes</h3>
                    <p class="text-[#71717A] text-sm leading-relaxed">Our system routes your idea through advanced LLMs to generate professional business models, SWOTs, and Roadmaps.</p>
                </div>

                <!-- Step 3 -->
                <div class="bg-white border border-[#E4E4E7] rounded-[32px] p-8 relative z-10 hover:shadow-lg transition-shadow duration-300 hover:border-emerald-300">
                    <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="text-[#71717A] font-bold text-sm mb-2 block">Step 03</span>
                    <h3 class="text-xl font-bold text-[#111111] mb-3">Launch & Iterate</h3>
                    <p class="text-[#71717A] text-sm leading-relaxed">Export your pitch-ready documents to PDF, share with investors, or regenerate sections instantly to pivot your strategy.</p>
                </div>
            </div>
        </div>

        <!-- 4. TECH STACK / FEATURES SECTION -->
        <div id="features" class="w-full bg-[#F4F4F5] py-32 px-4">
            <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-3xl md:text-5xl font-bold tracking-tighter text-[#111111] mb-6">Powered by industry-leading AI models.</h2>
                    <p class="text-lg text-[#71717A] mb-8 leading-relaxed">
                        We don't restrict you to one brain. VentureForge uses OpenRouter to seamlessly connect your ideas with the world's most advanced Large Language Models, ensuring top-tier strategic analysis.
                    </p>
                    
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-4 bg-white p-4 rounded-2xl border border-[#E4E4E7]">
                            <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold">O</div>
                            <div>
                                <h4 class="font-bold text-[#111111] text-sm">OpenAI GPT-4o</h4>
                                <p class="text-xs text-[#71717A]">For deep market analysis & business logic.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 bg-white p-4 rounded-2xl border border-[#E4E4E7]">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold">G</div>
                            <div>
                                <h4 class="font-bold text-[#111111] text-sm">Google Gemini 2.5</h4>
                                <p class="text-xs text-[#71717A]">Fast generation and roadmap structuring.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 bg-white p-4 rounded-2xl border border-[#E4E4E7]">
                            <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold">C</div>
                            <div>
                                <h4 class="font-bold text-[#111111] text-sm">Claude 3.5 Sonnet</h4>
                                <p class="text-xs text-[#71717A]">Human-like feature planning and user stories.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="bg-white p-6 rounded-[30px] border border-[#E4E4E7] shadow-sm aspect-square flex flex-col justify-end">
                            <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mb-auto">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path></svg>
                            </div>
                            <h3 class="font-bold text-[#111111]">BMC Generator</h3>
                            <p class="text-xs text-[#71717A] mt-1">9-pillar canvas in seconds.</p>
                        </div>
                        <div class="bg-white p-6 rounded-[30px] border border-[#E4E4E7] shadow-sm aspect-square flex flex-col justify-end">
                            <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mb-auto">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            </div>
                            <h3 class="font-bold text-[#111111]">SWOT Analysis</h3>
                            <p class="text-xs text-[#71717A] mt-1">Identify risks and opportunities.</p>
                        </div>
                    </div>
                    <div class="space-y-4 pt-8">
                        <div class="bg-white p-6 rounded-[30px] border border-[#E4E4E7] shadow-sm aspect-square flex flex-col justify-end">
                            <div class="w-10 h-10 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center mb-auto">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h3 class="font-bold text-[#111111]">Milestone Roadmap</h3>
                            <p class="text-xs text-[#71717A] mt-1">Clear 3-phase project timelines.</p>
                        </div>
                        <div class="bg-[#111111] p-6 rounded-[30px] border border-black shadow-sm aspect-square flex flex-col justify-center items-center text-center">
                            <h3 class="font-bold text-white mb-2">+ Many more</h3>
                            <p class="text-xs text-gray-400">MVP Planner, Features, Insights.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. BOTTOM CTA SECTION -->
        <div class="w-full bg-[#111111] py-32 px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-4xl md:text-6xl font-bold tracking-tighter text-white mb-6">Stop planning.<br />Start building.</h2>
                <p class="text-xl text-gray-400 mb-10">Join forward-thinking founders using AI to accelerate their startup journey.</p>
                <a href="{{ route('register') }}" class="inline-block px-8 py-4 bg-white text-[#111111] rounded-full text-base font-bold hover:scale-105 transition-transform duration-300 shadow-[0_0_40px_rgba(255,255,255,0.2)]">
                    Create your first startup for free
                </a>
            </div>
        </div>

    </main>

    <x-landing-footer />

</body>
</html>