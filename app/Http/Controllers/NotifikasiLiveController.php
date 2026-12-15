<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Pendaftaran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| NOTIFIKASI LANGSUNG (POP-UP SEPERTI WHATSAPP)
|--------------------------------------------------------------------------
|
| Dipanggil berkala oleh browser (setiap 15 detik) untuk:
| - jumlah notifikasi belum dibaca (angka di ikon lonceng)
| - notifikasi baru sejak id terakhir (ditampilkan sebagai pop-up)
|
*/

class NotifikasiLiveController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();
        $after = (int) $request->query('after', 0);

        $query = Notification::query()
            ->where('user_id', $user->id)
            ->where(function ($q) {
                $q->whereNull('channel')->orWhere('channel', 'website');
            });

        $items = (clone $query)
            ->where('id', '>', $after)
            ->whereNull('read_at')
            ->latest('id')
            ->take(5)
            ->get()
            ->map(fn (Notification $n) => [
                'id' => $n->id,
                'title' => $n->title,
                'message' => Str::limit(preg_replace('/\s+/', ' ', (string) $n->message), 140),
                'time' => $n->created_at?->locale('id')->diffForHumans() ?? '',
                'url' => $user->isAdmin()
                    ? route('admin.notifikasi.buka', $n)
                    : route('mahasiswa.notifikasi.buka', $n),
            ])
            ->values();

                return response()->json([
            'user' => $user->id,
            'all_url' => $user->isAdmin() ? route('admin.notifikasi') : route('mahasiswa.notifikasi'),
            'unread' => (clone $query)->whereNull('read_at')->count(),
            'latest_id' => (int) ((clone $query)->max('id') ?? 0),
            'items' => $items,
        ]);
    }

    /**
     * Halaman tujuan sebuah notifikasi (dipakai saat notifikasi dibuka).
     */
    public static function tujuan(Notification $n, bool $admin): string
    {
        if ($admin) {
            if ($n->related_type === Pendaftaran::class && $n->related_id && Pendaftaran::whereKey($n->related_id)->exists()) {
                return route('admin.pendaftaran.detail', $n->related_id);
            }

            return route('admin.notifikasi');
        }

        return $n->related_type === Pendaftaran::class
            ? route('mahasiswa.status')
            : route('mahasiswa.notifikasi');
    }
}
