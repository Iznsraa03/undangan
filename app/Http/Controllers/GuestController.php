<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuestController extends Controller
{
    /**
     * Display the invitation for a specific guest.
     */
    public function show(?Guest $guest = null): View
    {
        // If guest is found via slug, mark as opened
        if ($guest) {
            $guest->update(['is_opened' => true]);
        }

        // Default name if no guest/slug provided
        $guestName = $guest ? $guest->name : 'Tamu Undangan';

        return view('welcome', compact('guest', 'guestName'));
    }
}
