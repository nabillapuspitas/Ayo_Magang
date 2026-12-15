<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * =====================================================
     * DAFTAR NOTIFIKASI ADMIN
     * =====================================================
     *
     * Menampilkan seluruh notifikasi yang ditujukan
     * kepada akun admin yang sedang login.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        /*
         * =================================================
         * AMBIL SEMUA NOTIFIKASI ADMIN
         * =================================================
         */

        $notifications = $user
            ->notifications()
            ->latest()
            ->get();


        /*
         * =================================================
         * JUMLAH BELUM DIBACA
         * =================================================
         */

        $unreadCount = $user
            ->notifications()
            ->whereNull('read_at')
            ->count();


        /*
         * =================================================
         * RETURN VIEW
         * =================================================
         */

        return view('admin.notifikasi', [
            'user' => $user,
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }


    /**
     * =====================================================
     * TANDAI SATU NOTIFIKASI SUDAH DIBACA
     * =====================================================
     *
     * Admin hanya boleh mengubah notifikasi miliknya sendiri.
     */
    public function markAsRead(
        Request $request,
        Notification $notification
    ): RedirectResponse {

        $user = $request->user();


        /*
         * =================================================
         * KEAMANAN
         * =================================================
         *
         * Pastikan notifikasi memang milik admin
         * yang sedang login.
         */

        if (
            $notification->user_id !== $user->id
        ) {

            abort(
                403,
                'Anda tidak memiliki akses ke notifikasi ini.'
            );
        }


        /*
         * =================================================
         * TANDAI SUDAH DIBACA
         * =================================================
         */

        $notification->markAsRead();


        /*
         * =================================================
         * REDIRECT
         * =================================================
         */

        return redirect()
            ->route('admin.notifikasi')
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
         * =================================================
         * UPDATE NOTIFIKASI
         * =================================================
         *
         * Hanya notifikasi milik admin yang sedang login
         * dan belum dibaca yang diperbarui.
         */

        $user
            ->notifications()
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);


        /*
         * =================================================
         * REDIRECT
         * =================================================
         */

        return redirect()
            ->route('admin.notifikasi')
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
                true
            )
        );
    }

}
