@extends('layouts.app')

@section('title', 'Admin Dashboard — Eternal Ember')

@section('content')
<div class="px-6 py-12 pb-32">
    <div class="mb-10">
        <h1 class="font-display text-3xl text-gold-500 mb-2 italic" style="font-family: var(--font-display)">Admin Panel</h1>
        <p class="text-[#a89f96] text-sm">Kelola daftar tamu dan distribusi undangan</p>
    </div>

    {{-- Background Manager --}}
    <div class="glass-card rounded-2xl p-6 mb-10 glow-rose">
        <h2 class="text-[#f5f0eb] font-semibold mb-4 text-sm uppercase tracking-widest">Background Manager</h2>
        <form action="{{ route('admin.background.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <input type="file" name="background" required
                       class="w-full text-xs text-[#a89f96] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#e63946] file:text-white hover:file:bg-[#d62839] cursor-pointer">
            </div>
            <button type="submit" class="w-full bg-[#1c1c1c] text-[#f5f0eb] py-2 rounded-xl text-xs font-semibold border border-border hover:bg-[#252525] transition-smooth">
                Ganti Foto Background 📸
            </button>
        </form>
    </div>

    {{-- Add Guest Form --}}
    <div class="glass-card rounded-2xl p-6 mb-10 glow-gold">
        <form action="{{ route('admin.guests.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-widest text-[#6b6057] mb-2">Nama Tamu</label>
                <input type="text" name="name" required placeholder="Contoh: John Doe"
                       class="w-full bg-[#1c1c1c] border-border text-[#f5f0eb] rounded-xl px-4 py-3 text-sm focus:ring-[#e63946] focus:border-[#e63946] border">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest text-[#6b6057] mb-2">No. WhatsApp</label>
                <input type="text" name="phone_number" placeholder="Contoh: 628123456789"
                       class="w-full bg-[#1c1c1c] border-border text-[#f5f0eb] rounded-xl px-4 py-3 text-sm focus:ring-[#e63946] focus:border-[#e63946] border">
            </div>
            <button type="submit" class="w-full bg-[#d4af37] text-[#0a0a0a] py-3 rounded-xl text-sm font-bold tracking-wide hover:bg-[#e5c158] transition-smooth active:scale-95 touch-target">
                Tambah Tamu ➕
            </button>
        </form>
    </div>

    {{-- Guest List --}}
    <div class="space-y-4">
        @foreach($guests as $guest)
            <div class="glass-card rounded-2xl p-5 border-l-2 {{ $guest->is_opened ? 'border-l-green-500' : 'border-l-[#e63946]' }}">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-[#f5f0eb] font-semibold text-lg">{{ $guest->name }}</h3>
                        <p class="text-[#6b6057] text-[10px] uppercase tracking-widest">
                            {{ $guest->is_opened ? 'Sudah Dibuka' : 'Belum Dibuka' }}
                        </p>
                    </div>
                    
                    @if($guest->phone_number)
                    @php
                        $link = route('invitation.guest', $guest->slug);
                        $message = "Halo {$guest->name}, kami mengundang Anda ke acara pernikahan Romeo & Juliet. Silakan buka undangan digital Anda di: {$link}";
                        $waUrl = "https://wa.me/{$guest->phone_number}?text=" . urlencode($message);
                    @endphp
                    <a href="{{ $waUrl }}" target="_blank" 
                       class="bg-green-600/20 text-green-400 p-3 rounded-full hover:bg-green-600/40 transition-smooth touch-target border border-green-600/30">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12.031 6.172c-2.277 0-4.131 1.854-4.131 4.131 0 .736.191 1.455.556 2.083l-.59 2.153 2.203-.578c.607.33 1.288.506 1.986.506 2.277 0 4.131-1.854 4.131-4.131e-.001-2.277-1.856-4.131-4.133-4.131e-1zm2.342 5.86c-.102.285-.59.544-.813.578-.224.032-.456.059-1.341-.301-1.059-.434-1.748-1.511-1.801-1.583-.053-.071-.432-.575-.432-1.104s.273-.79.375-.898c.102-.108.223-.135.297-.135s.149 0 .214.004c.068.003.158-.027.248.189.091.216.312.757.34.811s.045.108.012.176c-.033.068-.05.148-.1.21-.05.061-.104.135-.152.189-.047.054-.102.115-.044.216.059.102.258.423.557.69.38.338.706.443.808.494.102.051.161.042.221-.027.059-.068.258-.297.323-.401.068-.102.135-.084.223-.051.088.034.557.264.653.312.097.047.161.071.184.112.024.041.024.237-.078.522z"/>
                        </svg>
                    </a>
                    @endif
                </div>
                
                <div class="text-[10px] bg-[#0a0a0a] p-3 rounded-lg border border-border text-[#a89f96] overflow-x-auto whitespace-nowrap">
                   {{ route('invitation.guest', $guest->slug) }}
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
