<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard mahasiswa.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | PENDAFTARAN TERBARU
        |--------------------------------------------------------------------------
        */

        $pendaftaran = $user->pendaftarans()
            ->with('division')
            ->latest()
            ->first();


        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI BELUM DIBACA
        |--------------------------------------------------------------------------
        */

        $unreadNotifications = $user->notifications()
            ->whereNull('read_at')
            ->latest()
            ->get();


        /*
        |--------------------------------------------------------------------------
        | JUMLAH NOTIFIKASI BELUM DIBACA
        |--------------------------------------------------------------------------
        */

        $unreadNotificationCount = $unreadNotifications->count();


        return view('mahasiswa.dashboard', [
            'user' => $user,
            'pendaftaran' => $pendaftaran,
            'unreadNotifications' => $unreadNotifications,
            'unreadNotificationCount' => $unreadNotificationCount,
        ]);
    }
}