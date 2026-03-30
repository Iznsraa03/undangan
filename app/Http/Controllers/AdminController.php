<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminController extends Controller
{
    /**
     * Display the admin guest list.
     */
    public function index(): View
    {
        $guests = Guest::latest()->get();
        return view('admin.index', compact('guests'));
    }

    /**
     * Store a new guest.
     */
    public function storeGuest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
        ]);

        Guest::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(5),
            'phone_number' => $validated['phone_number'],
            'is_invited' => true,
        ]);

        return redirect()->back()->with('success', 'Tamu berhasil ditambahkan!');
    }

    /**
     * Upload background photo.
     */
    public function uploadBackground(Request $request): RedirectResponse
    {
        $request->validate([
            'background' => 'required|image|mimes:webp,jpg,jpeg,png|max:5000',
        ]);

        if ($request->hasFile('background')) {
            $request->file('background')->storeAs('public', 'hero-bg.webp');
        }

        return redirect()->back()->with('success', 'Background berhasil diperbarui!');
    }
}
