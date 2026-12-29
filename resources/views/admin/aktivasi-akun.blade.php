@extends('layouts.admin')

@section('title', 'Aktivasi Akun')

@section('page-title', 'Aktivasi Akun')

@section('content')

@include('partials.pengaturan-style')

{{-- Pesan berhasil/gagal sudah ditampilkan oleh layout --}}
<div class="ps-wrap">

    @include('partials.panel-banner', [
        'kicker' => 'Aktivasi Akun',
        'judul' => 'Bantu peserta yang gagal verifikasi',
        'deskripsi' => 'Aktifkan akun peserta yang tidak menerima kode WhatsApp atau email verifikasi. Cocokkan dulu nama, NIM/NISN, dan nomor HP dengan peserta.',
    ])

    <section class="ps-card">
        <form method="GET" action="{{ route('admin.aktivasi') }}" class="ps-filter">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, email, NIM/NISN, atau nomor HP" aria-label="Cari akun">
            <button type="submit" class="ps-btn">Cari</button>
        </form>

        @if($akun->isEmpty())
            <div class="ps-kosong">{{ $q !== '' ? 'Tidak ada akun yang sesuai.' : 'Semua akun peserta sudah aktif.' }}</div>
        @else
            <div class="ps-scroll">
                <table class="ps-tabel">
                    <thead>
                        <tr>
                            <th>Peserta</th>
                            <th>NIM / NISN</th>
                            <th>Nomor HP</th>
                            <th>Asal Instansi</th>
                            <th>Mendaftar</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($akun as $item)
                            <tr>
                                <td class="ps-pelaku"><b>{{ $item->name }}</b><small>{{ $item->email }}</small></td>
                                <td>{{ $item->nomorIdentitas() ?: '-' }}</td>
                                <td>{{ $item->no_hp ?: '-' }}</td>
                                <td>{{ $item->asal_instansi ?: '-' }}</td>
                                <td>{{ $item->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td>
                                    <div class="ps-baris-aksi">
                                        <form method="POST" action="{{ route('admin.aktivasi.update', $item) }}" onsubmit="return confirm('Aktifkan akun ini tanpa verifikasi? Pastikan data peserta sudah dicocokkan.')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="ps-btn ps-btn-hijau" aria-label="Bypass verifikasi akun {{ $item->name }}">Bypass Verifikasi</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.aktivasi.destroy', $item) }}" onsubmit="return confirm('Hapus akun ini secara permanen? Akun yang dihapus tidak dapat dikembalikan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ps-btn ps-btn-merah" aria-label="Hapus akun {{ $item->name }}">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($akun->hasPages())
                <div class="ps-hal">{{ $akun->links('partials.paginasi') }}</div>
            @endif
        @endif
    </section>
</div>

@endsection
