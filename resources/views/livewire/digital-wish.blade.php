<div class="px-6 pt-12 pb-6" id="wishes">

    {{-- Section Header --}}
    <div class="text-center mb-10">
        <div class="flex flex-col items-center mb-6">
            <div class="w-1.5 h-1.5 rounded-full bg-[#d4af37]"></div>
            <div class="w-px h-8 bg-gradient-to-b from-[#d4af37] to-transparent mt-1"></div>
        </div>
        <h2 class="font-display text-3xl italic text-[#f5f0eb] mb-2" style="font-family: var(--font-display)">
            Buku Tamu
        </h2>
        <p class="text-[#6b6057] text-xs tracking-wide">Ucapan & doa restu untuk kami</p>
    </div>

    {{-- Form Card --}}
    <div class="rounded-3xl p-5 mb-8 border border-[#252525] bg-[#111111]">
        <form wire:submit.prevent="sendWish" class="space-y-4">

            {{-- Name Field --}}
            <div>
                <label class="block text-[10px] uppercase tracking-[0.15em] text-[#6b6057] mb-2">
                    Nama Anda
                </label>
                <input type="text"
                       wire:model="name"
                       placeholder="Nama Lengkap"
                       style="font-size: 16px; background: #1c1c1c; color: #f5f0eb; border: 1px solid #252525; border-radius: 12px; padding: 12px 16px; width: 100%; outline: none;"
                       {{ $guestId ? 'readonly' : '' }}>
                @error('name')
                    <span class="text-[#e63946] text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- Message Field --}}
            <div>
                <label class="block text-[10px] uppercase tracking-[0.15em] text-[#6b6057] mb-2">
                    Pesan & Doa
                </label>
                <textarea wire:model="message"
                          rows="3"
                          placeholder="Tulis ucapan tulus Anda di sini..."
                          style="font-size: 16px; background: #1c1c1c; color: #f5f0eb; border: 1px solid #252525; border-radius: 12px; padding: 12px 16px; width: 100%; outline: none; resize: none;"></textarea>
                @error('message')
                    <span class="text-[#e63946] text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- Submit Button --}}
            <button type="submit"
                    class="w-full bg-[#e63946] text-white py-3 rounded-2xl text-sm font-semibold tracking-wide hover:bg-[#d62839] transition-smooth active:scale-95 shadow-md shadow-[#e63946]/20">
                ✨ Kirim Ucapan
            </button>
        </form>

        {{-- Success Message --}}
        @if (session()->has('success'))
        <div class="mt-3 px-4 py-3 bg-[#1a2e1a] border border-green-700/30 text-green-400 text-xs rounded-xl text-center">
            {{ session('success') }}
        </div>
        @endif
    </div>

    {{-- Wishes List --}}
    @if($wishes->count())
    <div class="space-y-3">
        <p class="text-[10px] uppercase tracking-[0.15em] text-[#6b6057] mb-4 pl-1">
            {{ $wishes->count() }} Ucapan
        </p>
        @foreach($wishes as $wish)
        <div class="rounded-2xl p-5 border border-[#252525] bg-[#111111] border-l-2 border-l-[#d4af37]"
             wire:key="{{ $wish->id }}">
            <div class="flex justify-between items-center mb-2.5">
                <span class="text-[#f1d38a] text-sm font-medium">{{ $wish->name }}</span>
                <span class="text-[#6b6057] text-[9px] uppercase tracking-wider">{{ $wish->created_at->diffForHumans() }}</span>
            </div>
            <p class="text-[#a89f96] text-xs leading-relaxed">
                "{{ $wish->message }}"
            </p>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-10 text-[#3a3a3a]">
        <svg class="w-8 h-8 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
        </svg>
        <p class="text-xs">Jadilah yang pertama memberi ucapan</p>
    </div>
    @endif
</div>
