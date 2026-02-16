<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Pendaftaran;
use App\Models\ContactMessage;
use App\Models\GaleriAlbum;
use App\Models\Kegiatan;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index()
    {
        $storageReady = is_link(public_path('storage')) || is_dir(public_path('storage'));
        $canViewPpdb = auth()->user()?->can('ppdb.view') ?? false;

        $stats = [
            'total_berita' => Berita::count(),
            'total_album' => GaleriAlbum::count(),
            'unread_messages' => ContactMessage::unread()->count(),
        ];

        if ($canViewPpdb) {
            $stats['total_pendaftaran'] = Pendaftaran::count();
            $stats['pending_pendaftaran'] = Pendaftaran::byStatus('pending')->count();
            $stats['accepted_pendaftaran'] = Pendaftaran::byStatus('accepted')->count();
            $stats['reviewed_pendaftaran'] = Pendaftaran::byStatus('reviewed')->count();
        }

        /** @var Collection<int, \App\Models\Pendaftaran> $recentRegistrations */
        $recentRegistrations = $canViewPpdb
            ? Pendaftaran::with('orangTua')->latest()->limit(5)->get()
            : collect();
        $recentMessages = ContactMessage::latest()->limit(5)->get();
        $upcomingAgendas = Kegiatan::query()
            ->whereDate('event_date', '>=', today())
            ->orderBy('event_date')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentRegistrations', 'recentMessages', 'upcomingAgendas', 'storageReady'));
    }
}
