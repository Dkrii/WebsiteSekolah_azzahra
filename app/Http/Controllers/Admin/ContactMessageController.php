<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ContactService;
use Illuminate\Http\RedirectResponse;

class ContactMessageController extends Controller
{
    public function __construct(private ContactService $contactService)
    {
    }

    public function markAsRead(int $id): RedirectResponse
    {
        abort_unless(auth()->user()?->can('manage-content'), 403);

        $this->contactService->markAsRead($id);

        return back()->with('success', 'Pesan berhasil ditandai sebagai dibaca.');
    }
}
