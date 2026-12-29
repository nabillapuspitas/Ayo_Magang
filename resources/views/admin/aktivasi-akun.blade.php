@extends('layouts.admin')

@section('title', 'Akun Peserta')

@section('page-title', 'Akun Peserta')

@section('content')

@include('partials.pengaturan-style')

{{-- Pesan berhasil/gagal sudah ditampilkan oleh layout --}}
<div class="ps-wrap">

    @include('partials.panel-banner', [
        'kicker' => 'Akun Peserta',
        'judul' => 'Akun mahasiswa dan siswa SMK',
        'deskripsi' => 'Bantu peserta yang gagal verifikasi dan hapus akun yang tidak dipakai. Cocokkan dulu nama, NIM/NISN, dan nomor HP sebelum mengaktifkan akun.',
    ])

    <section class="ps-card">
        <form method="GET" action="{{ route('admin.aktivasi') }}" class="ps-filter">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, email, NIM/NISN, atau nomor HP" aria-label="Cari akun">
            <select name="jenis" aria-label="Jenis peserta">
                <option value="">Semua jenis</option>
                <option value="mahasiswa" @selected($jenis === 'mahasiswa')>Mahasiswa</option>
                <option value="siswa_smk" @selected($jenis === 'siswa_smk')>Siswa SMK</option>
            </select>
            <select name="status" aria-label="Status akun">
                <option value="">Semua status</option>
                <option value="belum" @selected($status === 'belum')>Belum aktif</option>
                <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            </select>
            <button type="submit" class="ps-btn">Cari</button>
        </form>

        <p class="ps-ringkas">{{ $totalPeserta }} akun peserta, {{ $totalBelumAktif }} belum aktif.</p>

        @if($akun->isEmpty())
            <div class="ps-kosong">{{ $q !== '' || $jenis !== '' || $status === 'aktif' ? 'Tidak ada akun yang sesuai.' : ($status === 'belum' ? 'Semua akun peserta sudah aktif.' : 'Belum ada akun peserta.') }}</div>
        @else
            <div class="ps-scroll">
                <table class="ps-tabel">
                    <thead>
                        <tr>
                            <th>Peserta</th>
                            <th>NIM / NISN</th>
                            <th>Nomor HP</th>
                            <th>Asal Instansi</th>
                            <th>Pendaftaran</th>
                            <th>Akun Dibuat</th>
                            <th>Status</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($akun as $item)
                            <tr>
                                <td class="ps-pelaku"><b>{{ $item->name }}</b><small>{{ $item->email }}</small></td>
                                <td class="ps-pelaku">{{ $item->nomorIdentitas() ?: '-' }}<small style="display:block;">{{ $item->jenisPesertaLabel() }}</small></td>
                                <td>{{ $item->no_hp ?: '-' }}</td>
                                <td>{{ $item->asal_instansi ?: '-' }}</td>
                                <td>{{ $item->pendaftarans_count }}</td>
                                <td>{{ $item->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td>
                                    @if($item->hasVerifiedEmail())
                                        <span class="ps-chip aktif">Aktif</span>
                                    @else
                                        <span class="ps-chip belum">Belum aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="ps-baris-aksi">
                                        @unless($item->hasVerifiedEmail())
                                        <form method="POST" action="{{ route('admin.aktivasi.update', $item) }}" onsubmit="return confirm('Aktifkan akun ini tanpa verifikasi? Pastikan data peserta sudah dicocokkan.')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="ps-btn ps-btn-hijau" aria-label="Bypass verifikasi akun {{ $item->name }}">Bypass Verifikasi</button>
                                        </form>
                                        @endunless
                                        <form method="POST" action="{{ route('admin.aktivasi.destroy', $item) }}" onsubmit="return confirm('Hapus akun ini secara permanen?{{ $item->pendaftarans_count ? ' ' . $item->pendaftarans_count . ' data pendaftaran beserta berkasnya juga ikut terhapus.' : '' }} Data yang dihapus tidak dapat dikembalikan.')">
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
