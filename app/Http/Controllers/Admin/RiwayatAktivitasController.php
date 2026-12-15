<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Riwayat Aktivitas pengelola — khusus Super Admin.
 */
class RiwayatAktivitasController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = $request->query('kategori');

        $log = LogAktivitas::query()
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('nama_pelaku', 'like', '%' . $q . '%')
                    ->orWhere('aksi', 'like', '%' . $q . '%')
                    ->orWhere('objek', 'like', '%' . $q . '%');
            }))
            ->when(isset(LogAktivitas::KATEGORI[$kategori]), fn ($query) => $query->where('kategori', $kategori))
            ->latest('created_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.riwayat-aktivitas', [
            'user' => auth()->user(),
            'log' => $log,
            'filters' => ['q' => $q, 'kategori' => $kategori],
            'totalHariIni' => LogAktivitas::whereDate('created_at', today())->count(),
            'totalMingguIni' => LogAktivitas::where('created_at', '>=', now()->startOfWeek())->count(),
        ]);
    }
}
