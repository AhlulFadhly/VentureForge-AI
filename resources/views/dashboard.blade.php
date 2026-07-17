<x-app-layout>
    <!-- Page Heading -->
    <x-slot name="header">
        <h2 class="text-4xl font-bold text-[#111111] tracking-tighter">
            {{ __('Dashboard') }}
        </h2>
        <p class="mt-2 text-mb-text-muted text-lg font-medium">
            Selamat datang kembali, {{ Auth::user()->name }}.
        </p>
    </x-slot>

    <!-- Page Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
        
        <!-- Welcome Banner (Pengganti 3 Kotak) -->
        <div class="bg-[#111111] text-white rounded-[40px] p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-8 relative overflow-hidden">
            
            <!-- Elemen Dekoratif -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>

            <div class="max-w-2xl relative z-10">
                <span class="text-xs font-bold tracking-widest text-gray-400 uppercase">Workspace Overview</span>
                <h2 class="text-3xl md:text-4xl font-bold mt-3 tracking-tight">Siap membangun ide besar Anda selanjutnya?</h2>
                <p class="mt-4 text-gray-400 text-base leading-relaxed">
                    VentureForge membantu Anda mengubah konsep mentah menjadi rencana bisnis terstruktur dengan kekuatan AI. Pantau perkembangan, hasilkan modul baru, dan pertajam strategi startup Anda di sini.
                </p>
            </div>
            
            <div class="flex-shrink-0 relative z-10 w-full md:w-auto mt-4 md:mt-0">
                <a href="{{ route('startup.index') }}" class="w-full md:w-auto inline-flex items-center justify-center px-8 py-4 bg-white text-[#111111] rounded-full text-sm font-bold hover:bg-gray-100 hover:scale-105 transition-all duration-300">
                    Buka My Startups
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>

        <!-- Section: Daftar Aktivitas Terbaru -->
        <div class="mt-16 mb-10">
            <h3 class="text-2xl font-bold text-[#111111] tracking-tight mb-6">Recent Activity</h3>
            
            <div class="bg-white border border-[#E4E4E7] rounded-[30px] overflow-hidden shadow-sm">
                @if($activities->isEmpty())
                    <div class="p-12 text-center flex flex-col items-center">
                        <div class="w-16 h-16 bg-[#F4F4F5] text-[#71717A] rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h4 class="text-[#111111] font-bold">Belum ada aktivitas</h4>
                        <p class="text-mb-text-muted text-sm mt-1">Aktivitas generasi AI Anda akan muncul di sini.</p>
                    </div>
                @else
                    <div class="divide-y divide-[#E4E4E7]">
                        @foreach($activities as $log)
                            <div class="p-6 flex items-center justify-between hover:bg-[#F4F4F5] transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0
                                        {{ $log->action_type === 'created_venture' ? 'bg-emerald-50 text-emerald-600' : 'bg-blue-50 text-blue-600' }}">
                                        
                                        @if($log->action_type === 'created_venture')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                        @endif
                                    </div>
                                    
                                    <div>
                                        <p class="text-sm font-bold text-[#111111]">{{ $log->description }}</p>
                                        <p class="text-xs text-mb-text-muted mt-0.5">{{ $log->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>

                                @if($log->venture_id)
                                    <a href="{{ route('startup.show', $log->venture_id) }}" class="text-xs font-bold text-[#111111] bg-white border border-[#E4E4E7] px-4 py-2 rounded-full hover:bg-gray-50 transition-colors hidden md:block">
                                        View Venture
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </div>
</x-app-layout>