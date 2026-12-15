@extends('layouts.mahasiswa')

@section('title', 'Dashboard Mahasiswa')
@section('page-title', 'Dashboard')

@section('content')

<div class="md-dashboard" data-dashboard="mahasiswa">

    <div class="md-container">


        @include('partials.peserta-dashboard-style')

        {{-- =====================================================
             HERO — panel langit + foto kantor, sama seperti landing
        ====================================================== --}}
        @php
            $statusNow = $pendaftaran?->status;
            $tahap = [
                ['judul' => 'Akun dibuat', 'selesai' => true],
                ['judul' => 'Pendaftaran dikirim', 'selesai' => (bool) $pendaftaran],
                ['judul' => 'Penempatan divisi', 'selesai' => (bool) ($pendaftaran?->division_id)],
                ['judul' => 'Hasil verifikasi', 'selesai' => in_array($statusNow, ['diterima', 'ditolak', 'selesai'], true)],
            ];
            $jumlahSelesai = collect($tahap)->where('selesai', true)->count();
            $persen = (int) round(($jumlahSelesai / count($tahap)) * 100);
            $jamSekarang = now()->hour;
            $sapaan = $jamSekarang < 11 ? 'Selamat pagi' : ($jamSekarang < 15 ? 'Selamat siang' : ($jamSekarang < 18 ? 'Selamat sore' : 'Selamat malam'));
            $namaDepan = \Illuminate\Support\Str::of($user->name)->explode(' ')->first();
        @endphp

        <section class="pd-hero">
            <img src="{{ asset('images/kantor-diskominfo.jpg') }}" alt="" class="pd-hero-photo" aria-hidden="true">
            <span class="pd-hero-tint" aria-hidden="true"></span>
            <span class="pd-cloud a"></span>
            <span class="pd-cloud b"></span>

            <div class="pd-hero-grid">
                <div class="pd-hero-main">
                    <span class="pd-hero-badge"><i></i>Portal Peserta Magang</span>

                    <h1 class="pd-hero-title">
                        {{ $sapaan }}, <em>{{ $namaDepan }}</em> 👋
                    </h1>

                    <p class="pd-hero-desc">
                        Pantau proses pendaftaran magang, informasi divisi, dan status
                        pengajuan Anda dari satu dashboard.
                    </p>

                    <div class="pd-hero-actions">
                        <a href="{{ route('mahasiswa.status') }}" class="pd-btn primary">
                            Pantau Status
                            <b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg></b>
                        </a>
                        <a href="{{ route('mahasiswa.divisi') }}" class="pd-btn ghost">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-5h6v5"/></svg>
                            Jelajahi Divisi
                        </a>
                    </div>
                </div>

                <div class="pd-progress">
                    <div class="pd-progress-head">
                        <div>
                            <span class="pd-progress-kicker">Progres Pendaftaran</span>
                            <strong>{{ $pendaftaran ? \App\Models\Pendaftaran::labelStatus($statusNow) : 'Belum mendaftar' }}</strong>
                        </div>
                        <div class="pd-ring" style="--p: {{ $persen }}">
                            <span>{{ $persen }}%</span>
                        </div>
                    </div>

                    <ol class="pd-steps">
                        @foreach($tahap as $t)
                            <li class="{{ $t['selesai'] ? 'done' : ($loop->index === $jumlahSelesai ? 'now' : '') }}">
                                <span class="pd-step-dot">
                                    @if($t['selesai'])
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                                    @else
                                        {{ $loop->iteration }}
                                    @endif
                                </span>
                                {{ $t['judul'] }}
                            </li>
                        @endforeach
                    </ol>

                    @if($pendaftaran?->division)
                        <div class="pd-progress-foot">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/></svg>
                            {{ $pendaftaran->division->name }}
                        </div>
                    @elseif(! $pendaftaran)
                        <a href="{{ route('mahasiswa.pendaftaran') }}" class="pd-progress-foot link">
                            Mulai pendaftaran sekarang →
                        </a>
                    @endif
                </div>
            </div>
        </section>



        {{-- =====================================================
             NOTIFICATION
        ====================================================== --}}

        @if($unreadNotificationCount > 0)

            <section class="md-notification md-interactive-surface">

                <div class="md-notification-left">

                    <div class="md-notification-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path
                                d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"
                            />
                            <path d="M10 21h4"/>
                        </svg>

                    </div>

                    <div>

                        <div class="md-notification-title">

                            Anda memiliki
                            {{ $unreadNotificationCount }}
                            notifikasi baru.

                        </div>

                        <div class="md-notification-description">

                            Periksa notifikasi untuk mendapatkan
                            informasi terbaru mengenai proses magang Anda.

                        </div>

                    </div>

                </div>


                <a
                    href="{{ route('mahasiswa.notifikasi') }}"
                    class="md-notification-button"
                >

                    Lihat Notifikasi

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        aria-hidden="true"
                    >
                        <path d="M5 12h14"/>
                        <path d="m13 6 6 6-6 6"/>
                    </svg>

                </a>

            </section>

        @endif


        {{-- =====================================================
             SUMMARY
        ====================================================== --}}

        <div class="md-section-header">

            <h2 class="md-section-title">
                Ringkasan Anda
            </h2>

            <p class="md-section-description">
                Kondisi terbaru akun dan pendaftaran Anda.
            </p>

        </div>


        {{-- =====================================================
             STAT
        ====================================================== --}}

        <section class="md-stat-grid">


            {{-- STATUS --}}

            <div
                class="md-stat md-stat-primary md-tone-blue"
            >

                <div class="md-stat-top">

                    <div class="md-stat-icon">

                        @if($pendaftaran)

                            @if($pendaftaran->status === 'diterima')

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <circle cx="12" cy="12" r="8"/>
                                    <path d="m8 12 2.5 2.5L16 9"/>
                                </svg>

                            @elseif($pendaftaran->status === 'ditolak')

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    aria-hidden="true"
                                >
                                    <circle cx="12" cy="12" r="8"/>
                                    <path d="m9 9 6 6"/>
                                    <path d="m15 9-6 6"/>
                                </svg>

                            @else

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    aria-hidden="true"
                                >
                                    <circle cx="12" cy="12" r="8"/>
                                    <path d="M12 8v4l2.5 2"/>
                                </svg>

                            @endif

                        @else

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                aria-hidden="true"
                            >
                                <path d="M12 5v14"/>
                                <path d="M5 12h14"/>
                            </svg>

                        @endif

                    </div>


                    @if($pendaftaran)

                        @if($pendaftaran->status === 'verifikasi')

                            <span class="md-stat-badge">
                                Sedang Proses
                            </span>

                        @elseif($pendaftaran->status === 'diterima')

                            <span
                                class="md-stat-badge md-badge-success"
                            >
                                Selesai
                            </span>

                        @elseif($pendaftaran->status === 'ditolak')

                            <span
                                class="md-stat-badge md-badge-danger"
                            >
                                Selesai
                            </span>

                        @endif

                    @else

                        <span
                            class="md-stat-badge md-badge-neutral"
                        >
                            Belum
                        </span>

                    @endif

                </div>


                <div class="md-stat-value">

                    @if($pendaftaran)

                        @if($pendaftaran->status === 'verifikasi')
                            Menunggu
                        @elseif($pendaftaran->status === 'diterima')
                            Diterima
                        @elseif($pendaftaran->status === 'ditolak')
                            Ditolak
                        @else
                            {{ \App\Models\Pendaftaran::labelStatus($pendaftaran->status) }}
                        @endif

                    @else

                        Belum Daftar

                    @endif

                </div>

                <div class="md-stat-label">
                    Status Pendaftaran
                </div>

                <div class="md-stat-helper">
                    Klik Pantau Status untuk melihat detail proses.
                </div>

            </div>


            {{-- DIVISI --}}

            <div
                class="md-stat md-tone-purple"
            >

                <div class="md-stat-top">

                    <div class="md-stat-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M3 21h18"/>
                            <path d="M5 21V8l7-5 7 5v13"/>
                            <path d="M9 21v-5h6v5"/>
                            <path d="M9 10h.01"/>
                            <path d="M15 10h.01"/>
                        </svg>

                    </div>

                    <span class="md-stat-badge">
                        Divisi
                    </span>

                </div>


                <div class="md-stat-value">

                    @if(
                        $pendaftaran &&
                        $pendaftaran->division
                    )

                        {{ $pendaftaran->division->name }}

                    @elseif($pendaftaran)

                        Menunggu Sekretariat

                    @else

                        Belum Ditempatkan

                    @endif

                </div>

                <div class="md-stat-label">
                    Divisi Magang
                </div>

                <div class="md-stat-helper">
                    Posisi yang terkait dengan pengajuan Anda.
                </div>

            </div>


            {{-- NOTIFIKASI --}}

            <div
                class="md-stat md-tone-blue"
            >

                <div class="md-stat-top">

                    <div class="md-stat-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path
                                d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"
                            />
                            <path d="M10 21h4"/>
                        </svg>

                    </div>


                    @if($unreadNotificationCount > 0)

                        <span
                            class="md-stat-badge md-badge-danger"
                        >
                            Baru
                        </span>

                    @else

                        <span
                            class="md-stat-badge md-badge-success"
                        >
                            Terbaca
                        </span>

                    @endif

                </div>


                <div class="md-stat-value">
                    {{ $unreadNotificationCount }}
                </div>

                <div class="md-stat-label">
                    Notifikasi Belum Dibaca
                </div>

                <div class="md-stat-helper">
                    Informasi terbaru dari sistem.
                </div>

            </div>

        </section>


        {{-- =====================================================
             MAIN GRID
        ====================================================== --}}

        <div class="md-main-grid">


            {{-- =================================================
                 LEFT COLUMN
            ================================================== --}}

            <div>


                {{-- INFORMASI PESERTA --}}

                <section class="md-card md-interactive-card">

                    <div class="md-card-header">

                        <div class="md-card-heading">

                            <div class="md-card-heading-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <circle cx="12" cy="8" r="3"/>
                                    <path d="M5 20a7 7 0 0 1 14 0"/>
                                </svg>

                            </div>

                            <div>

                                <h2 class="md-card-title">
                                    Informasi Peserta
                                </h2>

                                <p class="md-card-description">
                                    Data yang digunakan dalam proses pendaftaran.
                                </p>

                            </div>

                        </div>


                        <a
                            href="{{ route('mahasiswa.profile') }}"
                            class="md-card-action"
                        >

                            Edit Profil

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                aria-hidden="true"
                            >
                                <path d="M5 12h14"/>
                                <path d="m13 6 6 6-6 6"/>
                            </svg>

                        </a>

                    </div>


                    <div class="md-card-body">

                        <div class="md-profile-grid">


                            <div class="md-profile-item">

                                <div class="md-profile-label">
                                    Jenis Peserta
                                </div>

                                <div class="md-profile-value">
                                    {{ $user->jenisPesertaLabel() }}
                                </div>

                            </div>


                            <div class="md-profile-item">

                                <div class="md-profile-label">
                                    {{ $user->labelNomorIdentitas() }}
                                </div>

                                <div class="md-profile-value">
                                    {{ $user->nomorIdentitas() ?? '-' }}
                                </div>

                            </div>


                            <div class="md-profile-item">

                                <div class="md-profile-label">
                                    {{ $user->labelAsalInstansi() }}
                                </div>

                                <div class="md-profile-value">
                                    {{ $user->asal_instansi ?? '-' }}
                                </div>

                            </div>


                            <div class="md-profile-item">

                                <div class="md-profile-label">

                                    @if($user->isSiswaSMK())
                                        Kelas
                                    @else
                                        Semester
                                    @endif

                                </div>


                                <div class="md-profile-value">

                                    @if($user->isSiswaSMK())

                                        {{ $user->kelas ?? '-' }}

                                    @else

                                        {{
                                            $user->semester
                                            ? 'Semester ' . $user->semester
                                            : '-'
                                        }}

                                    @endif

                                </div>

                            </div>


                        </div>

                    </div>

                </section>


                {{-- =================================================
                     PENDAFTARAN
                ================================================== --}}

                <section class="md-card md-interactive-card">

                    <div class="md-card-header">

                        <div class="md-card-heading">

                            <div class="md-card-heading-icon green">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <rect
                                        x="4"
                                        y="3"
                                        width="16"
                                        height="18"
                                        rx="2"
                                    />
                                    <path d="M8 8h8"/>
                                    <path d="M8 12h8"/>
                                    <path d="M8 16h5"/>
                                </svg>

                            </div>


                            <div>

                                <h2 class="md-card-title">
                                    Pendaftaran Magang
                                </h2>

                                <p class="md-card-description">
                                    Ringkasan pengajuan magang Anda.
                                </p>

                            </div>

                        </div>


                        @if($pendaftaran)

                            <a
                                href="{{ route('mahasiswa.status') }}"
                                class="md-card-action"
                            >

                                Lihat Status

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    aria-hidden="true"
                                >
                                    <path d="M5 12h14"/>
                                    <path d="m13 6 6 6-6 6"/>
                                </svg>

                            </a>

                        @endif

                    </div>


                    @if($pendaftaran)

                        <div class="md-card-body">


                            {{-- STATUS --}}

                            @if($pendaftaran->status === 'verifikasi')

                                <div class="md-application-status waiting">

                                    <div class="md-application-status-icon">

                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <circle
                                                cx="12"
                                                cy="12"
                                                r="8"
                                            />
                                            <path d="M12 8v4l2.5 2"/>
                                        </svg>

                                    </div>


                                    <div>

                                        <div class="md-application-status-title">
                                            Pendaftaran sedang diverifikasi
                                        </div>

                                        <div class="md-application-status-text">
                                            Admin sedang memeriksa data
                                            pendaftaran Anda. Silakan
                                            menunggu informasi selanjutnya.
                                        </div>

                                    </div>

                                </div>


                            @elseif($pendaftaran->status === 'diterima')

                                <div class="md-application-status accepted">

                                    <div class="md-application-status-icon">

                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2.2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="m5 12 4 4L19 6"/>
                                        </svg>

                                    </div>


                                    <div>

                                        <div class="md-application-status-title">
                                            Pendaftaran diterima
                                        </div>

                                        <div class="md-application-status-text">
                                            Selamat! Pendaftaran magang Anda
                                            telah diterima oleh admin.
                                        </div>

                                    </div>

                                </div>


                            @elseif($pendaftaran->status === 'ditolak')

                                <div class="md-application-status rejected">

                                    <div class="md-application-status-icon">

                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M7 7l10 10"/>
                                            <path d="M17 7 7 17"/>
                                        </svg>

                                    </div>


                                    <div>

                                        <div class="md-application-status-title">
                                            Pendaftaran ditolak
                                        </div>

                                        <div class="md-application-status-text">
                                            Silakan periksa catatan admin
                                            untuk mengetahui informasi
                                            lebih lanjut.
                                        </div>

                                    </div>

                                </div>

                            @endif


                            {{-- DATA --}}

                            <div class="md-application-grid">


                                <div class="md-application-item">

                                    <div class="md-application-label">
                                        {{ $user->labelNomorIdentitas() }}
                                    </div>

                                    <div class="md-application-value">
                                        {{ $user->nomorIdentitas() ?? '-' }}
                                    </div>

                                </div>


                                <div class="md-application-item">

                                    <div class="md-application-label">

                                        @if($user->isSiswaSMK())
                                            Kelas
                                        @else
                                            Semester
                                        @endif

                                    </div>

                                    <div class="md-application-value">

                                        @if($user->isSiswaSMK())

                                            {{ $user->kelas ?? '-' }}

                                        @else

                                            {{
                                                $user->semester
                                                ? 'Semester ' . $user->semester
                                                : '-'
                                            }}

                                        @endif

                                    </div>

                                </div>


                                <div class="md-application-item">

                                    <div class="md-application-label">
                                        No. HP
                                    </div>

                                    <div class="md-application-value">

                                        {{
                                            $pendaftaran->no_hp
                                            ?? $user->no_hp
                                            ?? '-'
                                        }}

                                    </div>

                                </div>


                                <div class="md-application-item featured">

                                    <div class="md-application-label">
                                        Divisi Magang
                                    </div>

                                    <div class="md-application-value">

                                        {{
                                            $pendaftaran
                                                ->division
                                                ?->name
                                            ?? 'Menunggu penetapan Sekretariat'
                                        }}

                                    </div>

                                </div>


                                <div class="md-application-item">

                                    <div class="md-application-label">
                                        Tanggal Pendaftaran
                                    </div>

                                    <div class="md-application-value">

                                        {{
                                            $pendaftaran
                                                ->created_at
                                                ?->format('d/m/Y H:i')
                                            ?? '-'
                                        }}

                                    </div>

                                </div>


                                <div class="md-application-item">

                                    <div class="md-application-label">
                                        Status
                                    </div>

                                    <div
                                        class="md-application-value md-application-status-value"
                                    >

                                        @if($pendaftaran->status === 'verifikasi')

                                            <span
                                                class="md-stat-badge md-badge-warning"
                                            >
                                                Menunggu Verifikasi
                                            </span>

                                        @elseif($pendaftaran->status === 'diterima')

                                            <span
                                                class="md-stat-badge md-badge-success"
                                            >
                                                Diterima
                                            </span>

                                        @elseif($pendaftaran->status === 'ditolak')

                                            <span
                                                class="md-stat-badge md-badge-danger"
                                            >
                                                Ditolak
                                            </span>

                                        @else

                                            <span
                                                class="md-stat-badge md-badge-neutral"
                                            >
                                                {{
                                                    ucfirst(
                                                        $pendaftaran->status
                                                    )
                                                }}
                                            </span>

                                        @endif

                                    </div>

                                </div>


                            </div>


                            {{-- CATATAN ADMIN --}}

                            @if($pendaftaran->catatan_admin)

                                <div class="md-note">

                                    <div class="md-note-head">

                                        <div class="md-note-icon">

                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                aria-hidden="true"
                                            >
                                                <path
                                                    d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H9l-5 4V5z"
                                                />
                                                <path d="M8 8h8"/>
                                                <path d="M8 12h6"/>
                                            </svg>

                                        </div>

                                        <div class="md-note-title">
                                            Catatan Admin
                                        </div>

                                    </div>


                                    <div class="md-note-text">
                                        {{ $pendaftaran->catatan_admin }}
                                    </div>

                                </div>

                            @endif


                            {{-- ACTION --}}

                            <div class="md-actions">

                                <a
                                    href="{{ route('mahasiswa.status') }}"
                                    class="md-action primary"
                                >

                                    Lihat Status Pendaftaran

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M5 12h14"/>
                                        <path d="m13 6 6 6-6 6"/>
                                    </svg>

                                </a>


                                <a
                                    href="{{ route('mahasiswa.notifikasi') }}"
                                    class="md-action secondary"
                                >
                                    Lihat Notifikasi
                                </a>


                                {{-- UNDUH DOKUMEN (PERBAIKAN NO. 3 & 4) --}}

                                @if($pendaftaran->punyaSuratBalasan())
                                    <a
                                        href="{{ route('mahasiswa.dokumen.unduh', [$pendaftaran, 'surat-balasan']) }}"
                                        class="md-action secondary"
                                    >
                                        Unduh Surat Balasan
                                    </a>
                                @endif

                                @if($pendaftaran->punyaSertifikat())
                                    <a
                                        href="{{ route('mahasiswa.dokumen.unduh', [$pendaftaran, 'sertifikat']) }}"
                                        class="md-action primary"
                                    >
                                        Unduh Sertifikat
                                    </a>
                                @endif

                            </div>

                        </div>


                    @else


                        {{-- EMPTY STATE --}}

                        <div class="md-empty">

                            <div class="md-empty-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <rect
                                        x="4"
                                        y="3"
                                        width="16"
                                        height="18"
                                        rx="2"
                                    />
                                    <path d="M8 7h8"/>
                                    <path d="M8 11h8"/>
                                    <path d="M8 15h5"/>
                                </svg>

                            </div>


                            <div class="md-empty-title">
                                Belum Ada Pendaftaran
                            </div>


                            <p class="md-empty-description">
                                Anda belum memiliki pendaftaran magang.
                                Mulai dengan melihat informasi divisi
                                yang tersedia terlebih dahulu.
                            </p>


                            <div class="md-empty-actions">

                                <a
                                    href="{{ route('mahasiswa.divisi') }}"
                                    class="md-action secondary"
                                >
                                    Lihat Informasi Divisi
                                </a>


                                <a
                                    href="{{ route('mahasiswa.pendaftaran') }}"
                                    class="md-action primary"
                                >

                                    Daftar Magang

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M5 12h14"/>
                                        <path d="m13 6 6 6-6 6"/>
                                    </svg>

                                </a>

                            </div>

                        </div>

                    @endif

                </section>

            </div>


            {{-- =================================================
                 RIGHT COLUMN
            ================================================== --}}

            <aside>


                {{-- QUICK ACCESS --}}

                <section class="md-card md-interactive-card">

                    <div class="md-card-header">

                        <div class="md-card-heading">

                            <div class="md-card-heading-icon purple">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="M12 3v18"/>
                                    <path d="M3 12h18"/>
                                </svg>

                            </div>

                            <div>

                                <h2 class="md-card-title">
                                    Akses Cepat
                                </h2>

                                <p class="md-card-description">
                                    Fitur yang sering Anda gunakan.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="md-card-body">

                        <div class="md-quick-list">


                            {{-- DIVISI --}}

                            <a
                                href="{{ route('mahasiswa.divisi') }}"
                                class="md-quick"
                            >

                                <div class="md-quick-icon blue">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M3 21h18"/>
                                        <path d="M5 21V8l7-5 7 5v13"/>
                                        <path d="M9 21v-5h6v5"/>
                                    </svg>

                                </div>


                                <div class="md-quick-content">

                                    <div class="md-quick-title">
                                        Informasi Divisi
                                    </div>

                                    <div class="md-quick-description">
                                        Lihat posisi yang tersedia
                                    </div>

                                </div>


                                <span class="md-quick-arrow">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M5 12h14"/>
                                        <path d="m13 6 6 6-6 6"/>
                                    </svg>

                                </span>

                            </a>


                            {{-- STATUS --}}

                            <a
                                href="{{ route('mahasiswa.status') }}"
                                class="md-quick md-interactive-link"
                            >

                                <div class="md-quick-icon green">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        aria-hidden="true"
                                    >
                                        <circle cx="12" cy="12" r="8"/>
                                        <path d="M12 8v4l2.5 2"/>
                                    </svg>

                                </div>


                                <div class="md-quick-content">

                                    <div class="md-quick-title">
                                        Status Pendaftaran
                                    </div>

                                    <div class="md-quick-description">
                                        Pantau progres pengajuan
                                    </div>

                                </div>


                                <span class="md-quick-arrow">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M5 12h14"/>
                                        <path d="m13 6 6 6-6 6"/>
                                    </svg>

                                </span>

                            </a>


                            {{-- PROFILE --}}

                            <a
                                href="{{ route('mahasiswa.profile') }}"
                                class="md-quick md-interactive-link"
                            >

                                <div class="md-quick-icon purple">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        aria-hidden="true"
                                    >
                                        <circle cx="12" cy="8" r="3"/>
                                        <path d="M5 20a7 7 0 0 1 14 0"/>
                                    </svg>

                                </div>


                                <div class="md-quick-content">

                                    <div class="md-quick-title">
                                        Profil Saya
                                    </div>

                                    <div class="md-quick-description">
                                        Perbarui data pribadi
                                    </div>

                                </div>


                                <span class="md-quick-arrow">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M5 12h14"/>
                                        <path d="m13 6 6 6-6 6"/>
                                    </svg>

                                </span>

                            </a>


                        </div>

                    </div>

                </section>


                {{-- PROFILE REMINDER --}}

                <section class="md-card md-profile-card">

                    <div class="md-profile-card-body">

                        <div class="md-profile-card-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 11v5"/>
                                <path d="M12 8h.01"/>
                            </svg>

                        </div>


                        <div class="md-profile-card-title">
                            Pastikan Data Anda Lengkap
                        </div>


                        <div class="md-profile-card-text">
                            Perbarui profil agar data peserta
                            tetap akurat dan proses administrasi
                            magang berjalan lebih lancar.
                        </div>


                        <a
                            href="{{ route('mahasiswa.profile') }}"
                            class="md-profile-card-link"
                        >

                            Perbarui Profil

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                aria-hidden="true"
                            >
                                <path d="M5 12h14"/>
                                <path d="m13 6 6 6-6 6"/>
                            </svg>

                        </a>

                    </div>

                </section>


            </aside>

        </div>

    </div>

</div>

@endsection
