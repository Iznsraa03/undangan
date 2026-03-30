@extends('layouts.app')

@section('title', 'Undangan Digital — Eternal Ember')
@section('description', 'Undangan Digital Eksklusif dengan Estetika Obsidian Black & Burning Rose')

@section('content')

{{-- ============================================================
     HERO SECTION — Full height with couple's background photo
     ============================================================ --}}
<section id="hero" class="snap-section relative h-screen flex flex-col justify-end overflow-hidden">

    {{-- Background Image --}}
    <div class="absolute inset-0 z-0">
        @php
            $bgPath = asset('storage/hero-bg.webp');
            $fallback = 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?q=80&w=1000&auto=format&fit=crop';
        @endphp
        <img src="{{ file_exists(public_path('storage/hero-bg.webp')) ? $bgPath : $fallback }}"
             alt="Foto Pasangan"
             loading="lazy"
             class="w-full h-full object-cover object-top">
        {{-- Layered gradient: clear top → heavy dark bottom --}}
        <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-transparent to-[#0a0a0a]"></div>
        <div class="absolute bottom-0 left-0 right-0 h-2/3 bg-gradient-to-t from-[#0a0a0a] via-[#0a0a0a]/80 to-transparent"></div>
    </div>

    {{-- Gold ornament top --}}
    <div class="absolute top-8 left-0 right-0 z-10 flex flex-col items-center">
        <div class="w-px h-10 bg-gradient-to-b from-transparent to-[#d4af37]"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-[#d4af37] mt-1"></div>
    </div>

    {{-- Hero Content (pinned to bottom) --}}
    <div class="relative z-10 px-8 pb-20 text-center">

        {{-- Wedding label --}}
        <p class="text-[#d4af37] tracking-[0.25em] text-[10px] uppercase font-medium mb-5">
            ✦ The Wedding of ✦
        </p>

        {{-- Couple Names --}}
        <h1 class="font-display text-[3.2rem] font-semibold leading-none mb-1 italic drop-shadow-lg" style="font-family: var(--font-display)">
            Romeo
        </h1>
        <p class="text-[#e63946] text-3xl font-light italic font-display mb-1 tracking-widest" style="font-family: var(--font-display)">&</p>
        <h1 class="font-display text-[3.2rem] font-semibold leading-none mb-8 italic drop-shadow-lg" style="font-family: var(--font-display)">
            Juliet
        </h1>

        {{-- Greeting Card (Glassmorphism) --}}
        <div class="glass-card rounded-3xl p-6 animate-fade-in text-left">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-px bg-[#d4af37]"></div>
                <p class="text-[#d4af37] text-[10px] uppercase tracking-[0.2em] font-medium">Kepada Yth.</p>
            </div>
            <h2 class="text-xl font-display text-[#f5f0eb] leading-snug mb-3" style="font-family: var(--font-display)">
                {{ $guestName }}
            </h2>
            <p class="text-[#a89f96] text-xs leading-relaxed mb-5">
                Kami mengundang Anda untuk hadir dan berbagi kebahagiaan di hari istimewa kami.
            </p>
            <a href="#wishes"
               class="inline-flex items-center gap-2 bg-[#e63946] text-white px-6 py-2.5 rounded-full text-xs font-semibold tracking-wide hover:bg-[#d62839] transition-smooth active:scale-95 shadow-lg shadow-[#e63946]/25">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                Buka Undangan
            </a>
        </div>

        {{-- Scroll hint --}}
        <div class="mt-5 flex flex-col items-center gap-1">
            <div class="w-px h-8 bg-gradient-to-b from-[#d4af37]/60 to-transparent"></div>
            <svg class="w-3.5 h-3.5 text-[#d4af37]/50 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </div>
</section>

{{-- ============================================================
     SECTION: PASANGAN — Info singkat mempelai & tanggal acara
     ============================================================ --}}
<section id="couple" class="snap-section bg-[#0a0a0a] flex flex-col justify-center px-8 py-20">
    {{-- Decorative top --}}
    <div class="flex flex-col items-center mb-10">
        <div class="w-1.5 h-1.5 rounded-full bg-[#d4af37]"></div>
        <div class="w-px h-10 bg-gradient-to-b from-[#d4af37] to-transparent mt-1"></div>
    </div>

    {{-- Mempelai Pria --}}
    <div class="text-center mb-8">
        <span class="text-[#6b6057] text-[10px] uppercase tracking-[0.2em]">Mempelai Pria</span>
        <h2 class="font-display text-3xl italic text-[#f5f0eb] mt-2 mb-1" style="font-family: var(--font-display)">Romeo Montague</h2>
        <p class="text-[#a89f96] text-xs">Putra dari Bapak Montague & Ibu Montague</p>
    </div>

    {{-- Divider --}}
    <div class="flex items-center justify-center gap-4 my-6">
        <div class="h-px flex-1 bg-gradient-to-r from-transparent to-[#d4af37]/30"></div>
        <span class="font-display text-2xl text-[#e63946] italic" style="font-family: var(--font-display)">&</span>
        <div class="h-px flex-1 bg-gradient-to-l from-transparent to-[#d4af37]/30"></div>
    </div>

    {{-- Mempelai Wanita --}}
    <div class="text-center mb-12">
        <span class="text-[#6b6057] text-[10px] uppercase tracking-[0.2em]">Mempelai Wanita</span>
        <h2 class="font-display text-3xl italic text-[#f5f0eb] mt-2 mb-1" style="font-family: var(--font-display)">Juliet Capulet</h2>
        <p class="text-[#a89f96] text-xs">Putri dari Bapak Capulet & Ibu Capulet</p>
    </div>

    {{-- Info Acara --}}
    <div class="glass-card rounded-3xl p-6">
        <p class="text-[#d4af37] text-[10px] uppercase tracking-[0.2em] text-center mb-6">Waktu & Tempat</p>
        <div class="space-y-5">
            <div class="flex items-start gap-4">
                <div class="w-8 h-8 rounded-xl bg-[#e63946]/10 border border-[#e63946]/20 flex items-center justify-center flex-shrink-0 mt-px">
                    <svg class="w-4 h-4 text-[#e63946]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-[#f5f0eb] text-sm font-medium">Sabtu, 12 Juli 2025</p>
                    <p class="text-[#6b6057] text-xs">Pukul 10.00 WIB — Selesai</p>
                </div>
            </div>
            <div class="flex items-start gap-4">
                <div class="w-8 h-8 rounded-xl bg-[#d4af37]/10 border border-[#d4af37]/20 flex items-center justify-center flex-shrink-0 mt-px">
                    <svg class="w-4 h-4 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-[#f5f0eb] text-sm font-medium">Grand Ballroom Verona</p>
                    <p class="text-[#6b6057] text-xs">Jl. Cinta No. 14, Jakarta Selatan</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     SECTION: BUKU TAMU — Livewire real-time wishes
     ============================================================ --}}
<section id="wishes" class="snap-section bg-[#0a0a0a] pb-32">
    <livewire:digital-wish :guest="$guest" />
</section>

@endsection

@push('styles')
<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.8s ease-out 0.3s both;
    }
</style>
@endpush
