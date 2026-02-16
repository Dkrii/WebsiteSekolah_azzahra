<?php

namespace App\Http\Controllers;

use App\Services\ContactService;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    /**
     * Show the contact page.
     */
    public function index()
    {
        $profile = SchoolProfile::first();

        return view('kontak', compact('profile'));
    }

    /**
     * Store a new contact message.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $this->contactService->storeMessage($request->only(['name', 'email', 'phone', 'subject', 'message']));

        return redirect()->route('kontak')
            ->with('success', 'Pesan Anda berhasil dikirim! Kami akan segera merespon.');
    }
}
