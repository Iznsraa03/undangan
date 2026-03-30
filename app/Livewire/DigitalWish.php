<?php

namespace App\Livewire;

use App\Models\Wish;
use Livewire\Component;
use Livewire\Attributes\Validate;

class DigitalWish extends Component
{
    public $guestId;
    
    #[Validate('required|min:3|max:50')]
    public $name;

    #[Validate('required|min:5|max:500')]
    public $message;

    public function mount($guest = null)
    {
        if ($guest) {
            $this->guestId = $guest->id;
            $this->name = $guest->name;
        }
    }

    public function sendWish()
    {
        $this->validate();

        Wish::create([
            'guest_id' => $this->guestId,
            'name' => $this->name,
            'message' => $this->message,
            'is_visible' => true,
        ]);

        $this->reset(['message']);
        
        session()->flash('success', 'Terima kasih atas ucapan dan doanya! ✨');
    }

    public function render()
    {
        $wishes = Wish::where('is_visible', true)
            ->latest()
            ->take(20)
            ->get();

        return view('livewire.digital-wish', [
            'wishes' => $wishes
        ]);
    }
}
