@extends('layouts.admin')

@section('title', 'Riwayat Aktivitas')

@section('page-title', 'Riwayat Aktivitas')

@section('content')

@include('partials.pengaturan-style')

<div class="ps-wrap">

    @include('partials.panel-banner', [
        'kicker' => 'Riwayat Aktivitas',
        'judul' => 'Jejak kerja pengelola',
        'deskripsi' => 'Khusus Super Admin: lihat siapa melakukan apa dan kapan, mulai dari verifikasi pendaftaran hingga perubahan akun dan pengaturan.',
        'stats' => [
            ['nilai' => $totalHariIni, 'label' => 'Aktivitas hari ini', 'sorot' => true],
            ['nilai' => $totalMingguIni, 'label' => 'Minggu ini'],
            ['nilai' => $log->total(), 'label' => 'Sesuai filter'],
        ],
    ])

    <section class="ps-card">
        <form method="GET" action="{{ route('admin.riwayat') }}" class="ps-filter">
            <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama pengelola, aksi, atau nama peserta/divisi">
            <select name="kategori" aria-label="Kategori">
                <option value="">Semua kategori</option>
                @foreach(\App\Models\LogAktivitas::KATEGORI as $k => $label)
                    <option value="{{ $k }}" @selected($filters['kategori'] === $k)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="ps-btn">Terapkan</button>
        </form>

        @if($log->isEmpty())
            <div class="ps-kosong">Belum ada aktivitas yang tercatat.</div>
        @else
            <div class="ps-scroll">
                <table class="ps-tabel">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Pengelola</th>
                            <th>Kategori</th>
                            <th>Aktivitas</th>
                            <th>Objek</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($log as $item)
                            <tr>
                                <td class="ps-waktu">
                                    <b>{{ $item->created_at?->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i') }} WIB</b>
                                    <small>{{ $item->created_at?->locale('id')->diffForHumans() }}</small>
                                </td>
                                <td class="ps-pelaku">
                                    <b>{{ $item->nama_pelaku ?? 'Akun terhapus' }}</b>
                                    <small>{{ $item->peran }}{{ $item->ip ? ' · ' . $item->ip : '' }}</small>
                                </td>
                                <td><span class="ps-chip {{ $item->kategori }}">{{ \App\Models\LogAktivitas::KATEGORI[$item->kategori] ?? $item->kategori }}</span></td>
                                <td>{{ $item->aksi }}</td>
                                <td>{{ $item->objek ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($log->hasPages())
                <div class="ps-hal">{{ $log->links('partials.paginasi') }}</div>
            @endif
        @endif
    </section>
</div>

@endsection
