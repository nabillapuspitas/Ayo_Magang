<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * =====================================================
     * DAFTAR NOTIFIKASI MAHASISWA
     * =====================================================
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | Ambil semua notifikasi milik user yang sedang login
        |--------------------------------------------------------------------------
        */
        $notifications = $user->notifications()
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Hitung jumlah notifikasi yang belum dibaca
        |--------------------------------------------------------------------------
        */
        $unreadCount = $user->notifications()
            ->whereNull('read_at')
            ->count();

        return view('mahasiswa.notifikasi', [
            'user' => $user,
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }


    /**
     * =====================================================
     * TANDAI SATU NOTIFIKASI SUDAH DIBACA
     * =====================================================
     */
    public function markAsRead(
        Request $request,
        Notification $notification
    ): RedirectResponse {

        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | Keamanan:
        | Pastikan notifikasi memang milik user yang sedang login.
        |--------------------------------------------------------------------------
        */
        if ($notification->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke notifikasi ini.');
        }

        /*
        |--------------------------------------------------------------------------
        | Tandai sudah dibaca
        |--------------------------------------------------------------------------
        */
        $notification->markAsRead();

        return redirect()
            ->route('mahasiswa.notifikasi')
            ->with(
                'success',
                'Notifikasi telah ditandai sebagai sudah dibaca.'
            );
    }


    /**
     * =====================================================
     * TANDAI SEMUA NOTIFIKASI SUDAH DIBACA
     * =====================================================
     */
    public function markAllAsRead(
        Request $request
    ): RedirectResponse {

        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | Hanya notifikasi milik user yang login
        | dan belum dibaca yang akan diperbarui.
        |--------------------------------------------------------------------------
        */
        $user->notifications()
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return redirect()
            ->route('mahasiswa.notifikasi')
            ->with(
                'success',
                'Semua notifikasi telah ditandai sebagai sudah dibaca.'
            );
    }

    /**
     * Buka notifikasi (seperti membuka chat di WhatsApp):
     * otomatis ditandai sudah dibaca, lalu diarahkan ke halaman terkait.
     */
    public function buka(
        Request $request,
        Notification $notification
    ): RedirectResponse {
        if ($notification->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke notifikasi ini.');
        }

        if (is_null($notification->read_at)) {
            $notification->update(['read_at' => now()]);
        }

        return redirect()->to(
            \App\Http\Controllers\NotifikasiLiveController::tujuan(
                $notification,
                false
            )
        );
    }

}
