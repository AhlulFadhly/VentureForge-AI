<x-app-layout>
    <x-slot name="header">
        <nav class="flex items-center text-sm font-medium text-mb-text-muted mb-8 space-x-2">
            <a href="{{ route('startup.index') }}" class="hover:text-[#111111] transition-colors">My Startups</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            {{-- Menyesuaikan teks breadcrumb berdasarkan mode --}}
            <span class="text-[#111111]">{{ isset($venture) ? 'Edit Venture' : 'Create Startup' }}</span>
        </nav>

        <h2 class="text-4xl font-bold text-[#111111] tracking-tighter">
            {{ isset($venture) ? 'Edit Venture' : 'New Venture' }}
        </h2>
        <p class="mt-2 text-mb-text-muted text-lg">
            {{ isset($venture) ? 'Perbarui detail rencana bisnis Anda.' : 'Mulai langkah pertama untuk mewujudkan ide besar Anda.' }}
        </p>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 pb-20">
        <div class="bg-mb-surface-alt rounded-[40px] p-8 md:p-12">
            {{-- 1. Gunakan route update jika ada $venture, jika tidak gunakan store --}}
            <form action="{{ isset($venture) ? route('startup.update', $venture->id) : route('startup.store') }}" method="POST" class="space-y-8">
                @csrf
                {{-- 2. Jika edit, tambahkan method PUT --}}
                @if(isset($venture)) @method('PUT') @endif

                <div>
                    <label for="name" class="block text-sm font-bold text-[#111111] mb-3">Venture Name</label>
                    <input type="text" id="name" name="name"
                        value="{{ old('name', $venture->name ?? '') }}"
                        class="w-full bg-white border border-mb-border rounded-[20px] px-6 py-4 text-[#111111] placeholder-mb-text-light focus:border-[#111111] focus:ring-0 transition-colors"
                        placeholder="e.g. EcoTrack AI" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label for="category" class="block text-sm font-bold text-[#111111] mb-3">Industry / Category</label>
                        <select id="category" name="category"
                            class="w-full bg-white border border-mb-border rounded-[20px] px-6 py-4 text-[#111111] focus:border-[#111111] focus:ring-0 transition-colors"
                            required>
                            <option value="" disabled {{ !isset($venture) ? 'selected' : '' }}>Select an industry...</option>
                            @foreach(['SaaS', 'Fintech', 'E-commerce', 'Healthtech', 'Edutech', 'Other'] as $cat)
                                <option value="{{ $cat }}" {{ old('category', $venture->industry ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="target_date" class="block text-sm font-bold text-[#111111] mb-3">Target Launch (Optional)</label>
                        <input type="month" id="target_date" name="target_date"
                            value="{{ old('target_date', isset($venture->target_date) ? \Carbon\Carbon::parse($venture->target_date)->format('Y-m') : '') }}"
                            class="w-full bg-white border border-mb-border rounded-[20px] px-6 py-4 text-[#111111] focus:border-[#111111] focus:ring-0 transition-colors">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-bold text-[#111111] mb-3">Vision & Short Description</label>
                    <textarea id="description" name="description" rows="5"
                        class="w-full bg-white border border-mb-border rounded-[20px] px-6 py-4 text-[#111111] placeholder-mb-text-light focus:border-[#111111] focus:ring-0 transition-colors resize-none"
                        placeholder="Ceritakan secara singkat masalah apa yang ingin Anda selesaikan..." required>{{ old('description', $venture->description ?? '') }}</textarea>
                </div>

                <div class="h-px w-full bg-mb-border my-8"></div>

                <div class="flex flex-col-reverse md:flex-row justify-end items-center gap-4">
                    <a href="{{ isset($venture) ? route('startup.show', $venture->id) : route('startup.index') }}"
                        class="w-full md:w-auto text-center px-6 py-3 text-sm font-semibold text-mb-text-muted hover:text-[#111111] transition-colors">
                        Cancel
                    </a>

                    {{-- 3. Teks tombol berubah dinamis --}}
                    <x-primary-button class="w-full md:w-auto px-8 py-4">
                        {{ isset($venture) ? 'Update Venture' : 'Create Venture' }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>