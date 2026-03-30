{{-- 
    Floating Bottom Navigation
    thumb-friendly navigation bar — fixed at bottom, centered within max-w-md container
--}}
<nav class="fixed bottom-0 left-1/2 -translate-x-1/2 z-50 w-full max-w-[430px]">
    {{-- Frosted glass base --}}
    <div class="mx-4 mb-4 rounded-3xl border border-[#252525] bg-[#0a0a0a]/90 backdrop-blur-xl px-6 py-3 shadow-xl shadow-black/50">
        <div class="flex items-center justify-between">

            {{-- Home --}}
            <a href="#hero" class="flex flex-col items-center gap-1.5 group touch-target" aria-label="Home">
                <svg class="w-5 h-5 text-[#f5f0eb] group-hover:text-[#e63946] transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </a>

            {{-- Pasangan --}}
            <a href="#couple" class="flex flex-col items-center gap-1.5 group touch-target" aria-label="Pasangan">
                <svg class="w-5 h-5 text-[#f5f0eb] group-hover:text-[#e63946] transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </a>

            {{-- Center CTA — Gold accent --}}
            <a href="#wishes"
               class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#e63946] to-[#c43020] flex items-center justify-center shadow-lg shadow-[#e63946]/30 hover:scale-105 transition-transform active:scale-95"
               aria-label="Kirim Ucapan">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
            </a>

            {{-- Galeri (placeholder) --}}
            <a href="#gallery" class="flex flex-col items-center gap-1.5 group touch-target" aria-label="Galeri">
                <svg class="w-5 h-5 text-[#f5f0eb] group-hover:text-[#e63946] transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </a>

            {{-- Info --}}
            <a href="#couple" class="flex flex-col items-center gap-1.5 group touch-target" aria-label="Info">
                <svg class="w-5 h-5 text-[#f5f0eb] group-hover:text-[#e63946] transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </a>

        </div>
    </div>
</nav>
