@extends('layouts.admin')

@section('admin-content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA ALUMNI
    |--------------------------------------------------------------------------
    | Halaman ini menampilkan data alumni yang dikelola
    | melalui tabel alumnis.
    |
    | Admin dapat menambah, mengedit, dan menghapus data alumni.
    */

    $totalAlumniCount = $totalAlumni ?? $alumnis->total();

@endphp


<div class="alumni-page">

    @include('partials.panel-banner', [
        'kicker' => 'Informasi Alumni',
        'judul' => 'Jejak alumni program magang',
        'deskripsi' => 'Kelola profil alumni yang tampil di halaman utama, lengkap dengan kegiatan selama magang dan testimoninya.',
        'aksi' => [
            ['label' => 'Tambah Alumni', 'url' => route('admin.alumni.create'), 'utama' => true, 'ikon' => 'plus'],
        ],
    ])

    @if(session('success'))
        <div class="alumni-alert alumni-alert-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 6 9 17l-5-5"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alumni-alert alumni-alert-error">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v4"/>
                <path d="M12 16h.01"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- =========================================================
         HERO HEADER
    ========================================================== --}}

    <section class="alumni-hero">

        <div class="alumni-hero-decoration alumni-decoration-one"></div>
        <div class="alumni-hero-decoration alumni-decoration-two"></div>
        <div class="alumni-hero-decoration alumni-decoration-three"></div>

        <div class="alumni-hero-content">

            <div class="alumni-hero-icon">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M16 3.5a4 4 0 0 1 0 7.75"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                </svg>

            </div>


            <div>

                <div class="alumni-hero-eyebrow">
                    PORTAL MAGANG DISKOMINFO
                </div>

                <h1 class="alumni-hero-title">
                    Informasi Alumni
                </h1>

                <p class="alumni-hero-description">
                    Kenali para peserta yang telah menyelesaikan
                    perjalanan magangnya dan menjadi bagian dari
                    alumni program magang Diskominfo.
                </p>

            </div>

        </div>


        <div class="alumni-hero-stat">

            <div class="alumni-hero-stat-icon">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                    <path d="M19 8v6"/>
                    <path d="M22 11h-6"/>
                </svg>

            </div>

            <div>

                <span>
                    Total Alumni
                </span>

                <strong>
                    {{ number_format($totalAlumniCount) }}
                </strong>

            </div>

        </div>

    </section>



    {{-- =========================================================
         STATISTICS
    ========================================================== --}}

    <section class="alumni-summary-grid">

        <div class="alumni-summary-card">

            <div class="summary-icon summary-icon-blue">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21a8 8 0 0 1 16 0"/>
                </svg>

            </div>

            <div class="summary-content">

                <span>
                    Seluruh Alumni
                </span>

                <strong>
                    {{ number_format($totalAlumniCount) }}
                </strong>

                <small>
                    Peserta telah selesai magang
                </small>

            </div>

        </div>


        <div class="alumni-summary-card">

            <div class="summary-icon summary-icon-green">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M4 5h16v14H4z"/>
                    <path d="M8 9h8"/>
                    <path d="M8 13h6"/>
                </svg>

            </div>

            <div class="summary-content">

                <span>
                    Data Ditampilkan
                </span>

                <strong>
                    {{ number_format($alumnis->count()) }}
                </strong>

                <small>
                    Alumni pada halaman ini
                </small>

            </div>

        </div>


        <div class="alumni-summary-card">

            <div class="summary-icon summary-icon-purple">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M3 10.5 12 5l9 5.5-9 5.5-9-5.5Z"/>
                    <path d="M7 13.5V18c2.5 2 7.5 2 10 0v-4.5"/>
                </svg>

            </div>

            <div class="summary-content">

                <span>
                    Status
                </span>

                <strong>
                    {{ number_format($totalMahasiswa ?? 0) }}
                </strong>

                <small>
                    Total alumni mahasiswa
                </small>

            </div>

        </div>


        <div class="alumni-summary-card">

            <div class="summary-icon summary-icon-orange">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>

            </div>

            <div class="summary-content">

                <span>
                    Terakhir Diperbarui
                </span>

                <strong>
                    {{ number_format($totalSiswaSMK ?? 0) }}
                </strong>

                <small>
                    Total alumni siswa SMK
                </small>

            </div>

        </div>

    </section>



    {{-- =========================================================
         FILTER
    ========================================================== --}}

    <section class="alumni-filter-section">

        <div class="filter-top">

            <div>

                <div class="filter-title">
                    Temukan Alumni
                </div>

                <div class="filter-description">
                    Gunakan pencarian dan filter untuk menemukan
                    alumni tertentu.
                </div>

            </div>

        </div>


        <form
            method="GET"
            action="{{ route('admin.alumni.index') }}"
            class="alumni-filter-form"
        >

            {{-- SEARCH --}}

            <div class="alumni-search">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-4-4"/>
                </svg>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, divisi, aktivitas, sekolah atau kampus..."
                    autocomplete="off"
                >

            </div>


            {{-- YEAR --}}

            <div class="alumni-select-wrapper">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4"/>
                    <path d="M8 2v4"/>
                    <path d="M3 10h18"/>
                </svg>

                <select name="year">

                    <option value="">
                        Semua Tahun
                    </option>

                    @foreach($years ?? [] as $year)

                        <option
                            value="{{ $year }}"
                            @selected((string) request('year') === (string) $year)
                        >
                            {{ $year }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- TYPE --}}

            <div class="alumni-select-wrapper">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21a8 8 0 0 1 16 0"/>
                </svg>

                <select name="jenis_peserta">

                    <option value="">
                        Semua Peserta
                    </option>

                    <option
                        value="mahasiswa"
                        @selected(request('jenis_peserta') === 'mahasiswa')
                    >
                        Mahasiswa
                    </option>

                    <option
                        value="siswa_smk"
                        @selected(request('jenis_peserta') === 'siswa_smk')
                    >
                        Siswa SMK
                    </option>

                </select>

            </div>


            {{-- STATUS --}}

            <div class="alumni-select-wrapper">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M8 12l2.5 2.5L16 9"/>
                </svg>

                <select name="status">

                    <option value="">
                        Semua Status
                    </option>

                    <option
                        value="aktif"
                        @selected(request('status') === 'aktif')
                    >
                        Aktif
                    </option>

                    <option
                        value="nonaktif"
                        @selected(request('status') === 'nonaktif')
                    >
                        Nonaktif
                    </option>

                </select>

            </div>


            {{-- FILTER BUTTON --}}

            <button
                type="submit"
                class="alumni-filter-button"
            >

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M4 6h16"/>
                    <path d="M7 12h10"/>
                    <path d="M10 18h4"/>
                </svg>

                Filter

            </button>


            {{-- RESET --}}

            @if(
                request()->filled('search') ||
                request()->filled('year') ||
                request()->filled('jenis_peserta') ||
                request()->filled('status')
            )

                <a
                    href="{{ route('admin.alumni.index') }}"
                    class="alumni-reset-button"
                >
                    Reset
                </a>

            @endif

        </form>

    </section>



    {{-- =========================================================
         LIST HEADER
    ========================================================== --}}

    <div class="alumni-list-header">

        <div>

            <h2>
                Daftar Alumni
            </h2>

            <p>
                Alumni yang telah menyelesaikan program magang
                Diskominfo.
            </p>

        </div>


        <div class="alumni-list-header-actions">

            <div class="alumni-result-count">

                <span>
                    Menampilkan
                </span>

                <strong>
                    {{ $alumnis->count() }}
                </strong>

                <span>
                    dari {{ $alumnis->total() }} alumni
                </span>

            </div>

            <a
                href="{{ route('admin.alumni.create') }}"
                class="alumni-add-button"
            >
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M12 5v14"/>
                    <path d="M5 12h14"/>
                </svg>

                Tambah Alumni
            </a>

        </div>

    </div>



    {{-- =========================================================
         ALUMNI GRID
    ========================================================== --}}

    @if($alumnis->count())

        <section class="alumni-grid">

            @foreach($alumnis as $alumni)

                @php

                   /*
                    |--------------------------------------------------------------------------
                    | RELATION DATA
                    |--------------------------------------------------------------------------
                    */

                    $user = $alumni->pendaftaran?->user;

                    $division = $alumni->division
                        ?? $alumni->pendaftaran?->division;


                    /*
                    |--------------------------------------------------------------------------
                    | BASIC DATA
                    |--------------------------------------------------------------------------
                    */

                    // Utamakan alumnis.nama jika ada, lalu fallback ke user->name / display_name
                    $name = $alumni->nama
                        ?? $user?->name
                        ?? $alumni->display_name
                        ?? '-';

                    $email = $user?->email
                        ?? $alumni->display_email
                        ?? '-';

                    $jenisPeserta = $user?->jenis_peserta
                        ?? $alumni->display_jenis_peserta
                        ?? null;

                    // Jika pendaftaran_id null, langsung set '-' (karena tidak ada relasi user)
                    $institution = $alumni->pendaftaran_id
                        ? ($user?->asal_instansi ?? $alumni->display_institution ?? '-')
                        : '-';

                    $divisionName = $division?->name
                        ?? $alumni->display_division
                        ?? '-';



                    /*
                    |--------------------------------------------------------------------------
                    | ACTIVITY
                    |--------------------------------------------------------------------------
                    */

                    $activity = $alumni->current_activity
                        ?? '-';


                    /*
                    |--------------------------------------------------------------------------
                    | PHOTO
                    |--------------------------------------------------------------------------
                    */

                    $photo = $alumni->photo ?? null;

                    $photoUrl = $photo
                        ? asset('storage/' . $photo)
                        : null;


                    /*
                    |--------------------------------------------------------------------------
                    | INITIAL
                    |--------------------------------------------------------------------------
                    */

                    $initial = $name !== '-'
                        ? strtoupper(mb_substr($name, 0, 1))
                        : 'A';


                    /*
                    |--------------------------------------------------------------------------
                    | PARTICIPANT LABEL
                    |--------------------------------------------------------------------------
                    */

                    $jenisLabel = match ($jenisPeserta) {

                        'mahasiswa'
                            => 'Mahasiswa',

                        'siswa_smk'
                            => 'Siswa SMK',

                        default
                            => 'Peserta Magang',

                    };


                    /*
                    |--------------------------------------------------------------------------
                    | INSTITUTION LABEL
                    |--------------------------------------------------------------------------
                    */

                    $institutionLabel = match ($jenisPeserta) {

                        'mahasiswa'
                            => 'Perguruan Tinggi',

                        'siswa_smk'
                            => 'Sekolah',

                        default
                            => 'Institusi',

                    };


                    /*
                    |--------------------------------------------------------------------------
                    | YEAR
                    |--------------------------------------------------------------------------
                    */

                    $completionDate =
                        $alumni->pendaftaran?->updated_at;

                    $graduationYear = $completionDate
                        ? $completionDate->year
                        : '-';


                    /*
                    |--------------------------------------------------------------------------
                    | DETAIL DATA
                    |--------------------------------------------------------------------------
                    */

                    $detailData = [

                        'name' => $name,

                        'email' => $email,

                        'jenis' => $jenisLabel,

                        'division' => $divisionName,

                        'institution' => $institution,

                        'institutionLabel' => $institutionLabel,

                        'activity' => $activity,

                        'internshipActivity' =>
                            $alumni->internship_activity ?? '-',

                        'testimonial' =>
                            $alumni->testimonial ?? '-',

                        'year' => $graduationYear,

                        'photo' => $photoUrl,

                    ];

                @endphp


                {{-- =================================================
                     CARD
                ================================================== --}}

                <article class="alumni-card">


                    {{-- PHOTO AREA --}}

                    <div class="alumni-card-photo">

                        @if($photoUrl)

                            <img
                                src="{{ $photoUrl }}"
                                alt="{{ $name }}"
                                loading="lazy"
                            >

                        @else

                            <div class="alumni-card-placeholder">

                                <span>
                                    {{ $initial }}
                                </span>

                            </div>

                        @endif


                        {{-- PHOTO OVERLAY --}}

                        <div class="alumni-photo-overlay"></div>


                        {{-- STATUS --}}

                        <div
                            class="alumni-status-badge
                                {{ $alumni->is_active ? 'status-active' : 'status-inactive' }}"
                        >

                            <span class="status-dot"></span>

                            {{ $alumni->is_active ? 'Aktif' : 'Nonaktif' }}

                        </div>


                        {{-- YEAR --}}

                        <div class="alumni-year-badge">

                            {{ $graduationYear }}

                        </div>

                    </div>


                    {{-- CARD BODY --}}

                    <div class="alumni-card-body">


                        {{-- TYPE --}}

                        <div class="alumni-type">

                            <span class="type-dot"></span>

                            {{ $jenisLabel }}

                        </div>


                        {{-- NAME --}}

                        <h3 class="alumni-name">
                            {{ $name }}
                        </h3>


                        {{-- DIVISION --}}

                        <div class="alumni-division">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M4 21v-8"/>
                                <path d="M4 13h8"/>
                                <path d="M12 13v8"/>
                                <path d="M12 13l8-5"/>
                                <path d="M12 13l8 5"/>
                                <path d="M12 13V4"/>
                            </svg>

                            <span>
                                {{ $divisionName }}
                            </span>

                        </div>


                        {{-- INFORMATION --}}

                        <div class="alumni-info-list">


                            <div class="alumni-info-row">

                                <div class="info-row-icon">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="M3 21h18"/>
                                        <path d="M5 21V5l7-3 7 3v16"/>
                                        <path d="M9 9h1"/>
                                        <path d="M14 9h1"/>
                                        <path d="M9 13h1"/>
                                        <path d="M14 13h1"/>
                                    </svg>

                                </div>

                                <div class="info-row-content">

                                    <small>
                                        {{ $institutionLabel }}
                                    </small>

                                    <span title="{{ $institution }}">
                                        {{ $institution }}
                                    </span>

                                </div>

                            </div>


                            @if(!empty($alumni->internship_activity))

                        <div class="alumni-info-row">

                            <div class="info-row-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <rect x="3" y="7" width="18" height="13" rx="2"/>
                                    <path d="M8 7V5a4 4 0 0 1 8 0v2"/>
                                    <path d="M3 12h18"/>
                                </svg>

                            </div>

                            <div class="info-row-content">

                                <small>
                                    Saat Magang
                                </small>

                                <span title="{{ $alumni->internship_activity }}">
                                    {{ $alumni->internship_activity }}
                                </span>

                            </div>

                        </div>

                    @endif


                    @if($activity !== '-')

                                <div class="alumni-info-row">

                                    <div class="info-row-icon">

                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <circle cx="12" cy="12" r="9"/>
                                            <path d="M12 7v5l3 2"/>
                                        </svg>

                                    </div>

                                    <div class="info-row-content">

                                        <small>
                                            Aktivitas Saat Ini
                                        </small>

                                        <span title="{{ $activity }}">
                                            {{ $activity }}
                                        </span>

                                    </div>

                                </div>

                            @endif

                        </div>


                        {{-- VIEW BUTTON --}}

                        <button
                            type="button"
                            class="alumni-view-button"
                            data-alumni='@json(
                                $detailData,
                                JSON_HEX_TAG |
                                JSON_HEX_APOS |
                                JSON_HEX_AMP |
                                JSON_HEX_QUOT
                            )'
                            onclick="openAlumniDetail(this)"
                        >

                            <span>
                                Lihat Profil
                            </span>

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M5 12h14"/>
                                <path d="m13 6 6 6-6 6"/>
                            </svg>

                        </button>

                        <div class="alumni-card-actions">

                            <a
                                href="{{ route('admin.alumni.edit', $alumni) }}"
                                class="alumni-edit-button"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M12 20h9"/>
                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                </svg>

                                Edit
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.alumni.destroy', $alumni) }}"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data alumni ini?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="alumni-delete-button"
                                >
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="M3 6h18"/>
                                        <path d="M8 6V4h8v2"/>
                                        <path d="M19 6l-1 14H6L5 6"/>
                                        <path d="M10 11v6"/>
                                        <path d="M14 11v6"/>
                                    </svg>

                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                </article>

            @endforeach

        </section>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        @if($alumnis->hasPages())

            <div class="alumni-pagination-wrapper">

                <div class="pagination-info">

                    Halaman
                    <strong>
                        {{ $alumnis->currentPage() }}
                    </strong>

                    dari
                    <strong>
                        {{ $alumnis->lastPage() }}
                    </strong>

                </div>


                <div class="pagination-links">

                    {{ $alumnis->withQueryString()->links() }}

                </div>

            </div>

        @endif


    @else


        {{-- =====================================================
             EMPTY STATE
        ====================================================== --}}

        <section class="alumni-empty">

            <div class="empty-illustration">

                <div class="empty-circle">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                        <path d="M16 11h6"/>
                        <path d="M19 8v6"/>
                    </svg>

                </div>

            </div>


            <h3>
                Belum Ada Alumni
            </h3>

            <p>
                Belum terdapat data alumni yang sesuai
                dengan kriteria pencarian tersebut.
            </p>


            @if(
                request()->filled('search') ||
                request()->filled('year') ||
                request()->filled('jenis_peserta') ||
                request()->filled('status')
            )

                <a
                    href="{{ route('admin.alumni.index') }}"
                    class="empty-reset-button"
                >
                    Tampilkan Semua Alumni
                </a>

            @endif

        </section>

    @endif

</div>



{{-- ============================================================
     DETAIL MODAL
============================================================= --}}

<div
    id="alumniDetailModal"
    class="alumni-detail-modal-overlay"
>

    <div class="alumni-detail-modal">


        {{-- HEADER --}}

        <div class="detail-modal-header">

            <div>

                <div class="detail-modal-eyebrow">
                    PROFIL ALUMNI
                </div>

                <h2>
                    Detail Alumni
                </h2>

            </div>


            <button
                type="button"
                class="detail-modal-close"
                onclick="closeAlumniDetail()"
                aria-label="Tutup"
            >

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M18 6 6 18"/>
                    <path d="m6 6 12 12"/>
                </svg>

            </button>

        </div>



        {{-- BODY --}}

        <div class="detail-modal-body">


            {{-- PROFILE HEADER --}}

            <div class="detail-profile">

                <div class="detail-profile-photo-wrapper">

                    <img
                        id="detailPhoto"
                        class="detail-profile-photo"
                        alt="Foto alumni"
                    >

                    <div
                        id="detailPhotoPlaceholder"
                        class="detail-profile-placeholder"
                    >
                        A
                    </div>

                </div>


                <div class="detail-profile-main">

                    <div class="detail-status">

                        <span></span>

                        Alumni

                    </div>

                    <h3 id="detailName">
                        -
                    </h3>

                    <p id="detailDivision">
                        -
                    </p>

                </div>

            </div>



            {{-- INFORMATION GRID --}}

            <div class="detail-information-grid">


                <div class="detail-information-card">

                    <div class="detail-information-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21a8 8 0 0 1 16 0"/>
                        </svg>

                    </div>

                    <div>

                        <small>
                            Jenis Peserta
                        </small>

                        <strong id="detailJenis">
                            -
                        </strong>

                    </div>

                </div>


                <div class="detail-information-card">

                    <div class="detail-information-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>

                    </div>

                    <div>

                        <small>
                            Tahun Selesai
                        </small>

                        <strong id="detailYear">
                            -
                        </strong>

                    </div>

                </div>


                <div class="detail-information-card detail-information-full">

                    <div class="detail-information-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M3 21h18"/>
                            <path d="M5 21V5l7-3 7 3v16"/>
                            <path d="M9 9h1"/>
                            <path d="M14 9h1"/>
                            <path d="M9 13h1"/>
                            <path d="M14 13h1"/>
                        </svg>

                    </div>

                    <div>

                        <small id="detailInstitutionLabel">
                            Institusi
                        </small>

                        <strong id="detailInstitution">
                            -
                        </strong>

                    </div>

                </div>


                <div class="detail-information-card detail-information-full">

                    <div class="detail-information-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <rect x="3" y="7" width="18" height="13" rx="2"/>
                            <path d="M8 7V5a4 4 0 0 1 8 0v2"/>
                            <path d="M3 12h18"/>
                        </svg>

                    </div>

                    <div>

                        <small>
                            Saat Magang Mengerjakan Apa
                        </small>

                        <strong id="detailInternshipActivity">
                            -
                        </strong>

                    </div>

                </div>


                <div class="detail-information-card detail-information-full">

                    <div class="detail-information-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M12 2v20"/>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>

                    </div>

                    <div>

                        <small>
                            Aktivitas Saat Ini
                        </small>

                        <strong id="detailActivity">
                            -
                        </strong>

                    </div>

                </div>


                <div class="detail-information-card detail-information-full">

                    <div class="detail-information-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M8 10h8"/>
                            <path d="M8 14h5"/>
                            <path d="M5 4h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/>
                        </svg>

                    </div>

                    <div>

                        <small>
                            Testimoni
                        </small>

                        <strong id="detailTestimonial">
                            -
                        </strong>

                    </div>

                </div>


            </div>



            {{-- EMAIL --}}

            <div
                class="detail-email"
                id="detailEmailWrapper"
            >

                <div class="detail-email-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <rect
                            x="3"
                            y="5"
                            width="18"
                            height="14"
                            rx="2"
                        />

                        <path d="m3 7 9 6 9-6"/>
                    </svg>

                </div>

                <div>

                    <small>
                        Email
                    </small>

                    <strong id="detailEmail">
                        -
                    </strong>

                </div>

            </div>

        </div>



        {{-- FOOTER --}}

        <div class="detail-modal-footer">

            <button
                type="button"
                class="detail-close-button"
                onclick="closeAlumniDetail()"
            >
                Tutup
            </button>

        </div>

    </div>

</div>



{{-- ============================================================
     STYLE
============================================================= --}}

<style>

/* ============================================================
   BASE
============================================================ */

.alumni-page {
    width: 100%;
    max-width: 1600px;
    margin: 0 auto;
    padding-bottom: 40px;
    color: #172033;
}


/* ============================================================
   ALERT
============================================================ */

.alumni-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
    padding: 14px 16px;
    border-radius: 14px;
    font-size: 13px;
    font-weight: 600;
}

.alumni-alert svg {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
}

.alumni-alert-success {
    color: #047857;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
}

.alumni-alert-error {
    color: #b91c1c;
    background: #fef2f2;
    border: 1px solid #fecaca;
}


/* ============================================================
   HERO
============================================================ */

.alumni-hero {
    position: relative;
    overflow: hidden;

    min-height: 210px;

    padding: 34px 38px;

    border-radius: 24px;

    background:
        linear-gradient(
            135deg,
            #0f172a 0%,
            #172554 48%,
            #1e3a8a 100%
        );

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 30px;

    margin-bottom: 24px;

    box-shadow:
        0 20px 24px rgba(15, 23, 42, .15);
}


.alumni-hero-content {
    position: relative;
    z-index: 2;

    display: flex;
    align-items: center;
    gap: 22px;
}


.alumni-hero-icon {
    width: 66px;
    height: 66px;

    flex-shrink: 0;

    border-radius: 19px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: rgba(255,255,255,.13);

    border: 1px solid rgba(255,255,255,.16);

    color: #ffffff;

    backdrop-filter: blur(10px);
}


.alumni-hero-icon svg {
    width: 31px;
    height: 31px;
}


.alumni-hero-eyebrow {
    margin-bottom: 7px;

    color: #93c5fd;

    font-size: 11px;
    font-weight: 700;

    letter-spacing: .12em;
}


.alumni-hero-title {
    margin: 0;

    color: #ffffff;

    font-size: 32px;
    font-weight: 700;

    letter-spacing: -0.02em;
}


.alumni-hero-description {
    max-width: 650px;

    margin: 10px 0 0;

    color: rgba(255,255,255,.68);

    font-size: 14px;

    line-height: 1.7;
}


.alumni-hero-stat {
    position: relative;
    z-index: 2;

    min-width: 190px;

    display: flex;
    align-items: center;

    gap: 14px;

    padding: 18px 20px;

    border-radius: 17px;

    background: rgba(255,255,255,.09);

    border: 1px solid rgba(255,255,255,.12);

    backdrop-filter: blur(10px);
}


.alumni-hero-stat-icon {
    width: 43px;
    height: 43px;

    flex-shrink: 0;

    border-radius: 13px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: rgba(147,197,253,.14);

    color: #bfdbfe;
}


.alumni-hero-stat-icon svg {
    width: 21px;
    height: 21px;
}


.alumni-hero-stat span {
    display: block;

    margin-bottom: 2px;

    color: rgba(255,255,255,.58);

    font-size: 11px;
}


.alumni-hero-stat strong {
    color: #ffffff;

    font-size: 24px;
    font-weight: 700;
}


/* DECORATION */

.alumni-hero-decoration {
    position: absolute;

    border-radius: 50%;

    pointer-events: none;
}


.alumni-decoration-one {
    width: 260px;
    height: 260px;

    right: 120px;
    top: -150px;

    background: rgba(96,165,250,.10);
}


.alumni-decoration-two {
    width: 180px;
    height: 180px;

    right: -50px;
    bottom: -100px;

    background: rgba(129,140,248,.12);
}


.alumni-decoration-three {
    width: 100px;
    height: 100px;

    left: 44%;
    bottom: -70px;

    background: rgba(59,130,246,.10);
}


/* ============================================================
   SUMMARY
============================================================ */

.alumni-summary-grid {
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 16px;

    margin-bottom: 24px;
}


.alumni-summary-card {
    display: flex;
    align-items: center;

    gap: 14px;

    padding: 19px;

    background: #ffffff;

    border: 1px solid #e8edf5;

    border-radius: 17px;

    box-shadow:
        0 5px 20px rgba(15,23,42,.035);

    transition:
        transform .22s ease,
        box-shadow .22s ease;
}


.alumni-summary-card:hover {
    transform: translateY(-2px);

    box-shadow:
        0 12px 28px rgba(15,23,42,.07);
}


.summary-icon {
    width: 45px;
    height: 45px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 13px;
}


.summary-icon svg {
    width: 21px;
    height: 21px;
}


.summary-icon-blue {
    background: #eff6ff;
    color: #2563eb;
}


.summary-icon-green {
    background: #ecfdf5;
    color: #059669;
}


.summary-icon-purple {
    background: #EFF6FF;
    color: #0F3D7A;
}


.summary-icon-orange {
    background: #fff7ed;
    color: #ea580c;
}


.summary-content {
    min-width: 0;
}


.summary-content span {
    display: block;

    color: #64748b;

    font-size: 11px;
    font-weight: 600;
}


.summary-content strong {
    display: block;

    margin-top: 2px;

    color: #172033;

    font-size: 20px;
    font-weight: 700;
}


.summary-content small {
    display: block;

    margin-top: 2px;

    color: #64748B;

    font-size: 12px;

    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}


/* ============================================================
   FILTER
============================================================ */

.alumni-filter-section {
    margin-bottom: 28px;

    padding: 20px;

    background: #ffffff;

    border: 1px solid #e8edf5;

    border-radius: 18px;

    box-shadow:
        0 5px 20px rgba(15,23,42,.035);
}


.filter-top {
    margin-bottom: 15px;
}


.filter-title {
    color: #172033;

    font-size: 15px;
    font-weight: 700;
}


.filter-description {
    margin-top: 3px;

    color: #64748B;

    font-size: 12px;
}


.alumni-filter-form {
    display: grid;

    grid-template-columns:
        minmax(260px, 1fr)
        160px
        160px
        160px
        auto;

    gap: 10px;

    align-items: center;
}


.alumni-search,
.alumni-select-wrapper {
    height: 46px;

    display: flex;
    align-items: center;

    border: 1px solid #e2e8f0;

    border-radius: 11px;

    background: #f8fafc;

    transition: .2s ease;
}


.alumni-search {
    gap: 10px;

    padding: 0 14px;
}


.alumni-search svg,
.alumni-select-wrapper svg {
    width: 17px;
    height: 17px;

    flex-shrink: 0;

    color: #64748B;
}


.alumni-search:focus-within,
.alumni-select-wrapper:focus-within {
    border-color: #93c5fd;

    background: #ffffff;

    box-shadow:
        0 0 0 3px rgba(59,130,246,.08);
}


.alumni-search input {
    width: 100%;

    border: 0;
    outline: 0;

    background: transparent;

    color: #334155;

    font-size: 12px;
}


.alumni-search input::placeholder {
    color: #64748B;
}


.alumni-select-wrapper {
    position: relative;

    gap: 8px;

    padding: 0 12px;
}


.alumni-select-wrapper select {
    width: 100%;

    height: 100%;

    border: 0;
    outline: 0;

    background: transparent;

    color: #475569;

    font-size: 12px;

    cursor: pointer;
}


.alumni-filter-button {
    height: 46px;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    gap: 8px;

    padding: 0 19px;

    border: 0;
    border-radius: 11px;

    background: #172033;

    color: #ffffff;

    font-size: 12px;
    font-weight: 700;

    cursor: pointer;

    transition: .2s ease;
}


.alumni-filter-button svg {
    width: 16px;
    height: 16px;
}


.alumni-filter-button:hover {
    background: #0f172a;

    transform: translateY(-1px);

    box-shadow:
        0 8px 18px rgba(15,23,42,.16);
}


.alumni-reset-button {
    padding: 0 8px;

    color: #64748b;

    font-size: 12px;
    font-weight: 600;

    text-decoration: none;

    white-space: nowrap;
}


.alumni-reset-button:hover {
    color: #2563eb;
}


/* ============================================================
   LIST HEADER
============================================================ */

.alumni-list-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;

    gap: 20px;

    margin-bottom: 16px;
}


.alumni-list-header h2 {
    margin: 0;

    color: #172033;

    font-size: 20px;
    font-weight: 700;

    letter-spacing: -.02em;
}


.alumni-list-header p {
    margin: 5px 0 0;

    color: #64748B;

    font-size: 12px;
}


.alumni-result-count {
    display: flex;
    align-items: center;

    gap: 4px;

    color: #64748B;

    font-size: 11px;
}


.alumni-result-count strong {
    color: #334155;

    font-weight: 700;
}


/* ============================================================
   ALUMNI GRID
============================================================ */

.alumni-grid {
    display: grid;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 18px;
}


/* ============================================================
   CARD
============================================================ */

.alumni-card {
    overflow: hidden;

    background: #ffffff;

    border: 1px solid #e8edf5;

    border-radius: 18px;

    box-shadow:
        0 5px 20px rgba(15,23,42,.035);

    transition:
        transform .25s ease,
        box-shadow .25s ease,
        border-color .25s ease;
}


.alumni-card:hover {
    transform: translateY(-2px);

    border-color: #dbe5f3;

    box-shadow:
        0 18px 24px rgba(15,23,42,.10);
}


/* ============================================================
   PHOTO
============================================================ */

.alumni-card-photo {
    position: relative;

    height: 225px;

    overflow: hidden;

    background:
        linear-gradient(
            135deg,
            #eef4ff,
            #e2e8f0
        );
}


.alumni-card-photo img {
    width: 100%;
    height: 100%;

    display: block;

    object-fit: cover;

    transition:
        transform .45s ease;
}


.alumni-card:hover
.alumni-card-photo img {
    transform: scale(1.045);
}


.alumni-card-placeholder {
    width: 100%;
    height: 100%;

    display: flex;
    align-items: center;
    justify-content: center;

    background:
        radial-gradient(
            circle at 30% 20%,
            #dbeafe 0,
            #eff6ff 35%,
            #f8fafc 100%
        );
}


.alumni-card-placeholder span {
    width: 90px;
    height: 90px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 28px;

    background: #ffffff;

    color: #2563eb;

    font-size: 40px;
    font-weight: 700;

    box-shadow:
        0 12px 30px rgba(37,99,235,.10);
}


.alumni-photo-overlay {
    position: absolute;

    inset: 0;

    background:
        linear-gradient(
            to bottom,
            rgba(15,23,42,.02) 30%,
            rgba(15,23,42,.28) 100%
        );

    pointer-events: none;
}


.alumni-status-badge {
    position: absolute;

    top: 13px;
    right: 13px;

    display: inline-flex;
    align-items: center;

    gap: 6px;

    padding: 7px 10px;

    border-radius: 999px;

    background: rgba(255,255,255,.94);

    color: #047857;

    font-size: 12px;
    font-weight: 700;

    box-shadow:
        0 5px 15px rgba(15,23,42,.08);

    backdrop-filter: blur(7px);
}


.status-dot {
    width: 6px;
    height: 6px;

    border-radius: 50%;

    background: #10b981;

    box-shadow:
        0 0 0 3px rgba(16,185,129,.12);
}


.alumni-year-badge {
    position: absolute;

    bottom: 13px;
    left: 13px;

    padding: 6px 10px;

    border-radius: 8px;

    background: rgba(15,23,42,.70);

    color: #ffffff;

    font-size: 11px;
    font-weight: 700;

    backdrop-filter: blur(6px);
}


/* ============================================================
   CARD BODY
============================================================ */

.alumni-card-body {
    padding: 18px;
}


.alumni-type {
    display: inline-flex;
    align-items: center;

    gap: 6px;

    margin-bottom: 7px;

    color: #64748b;

    font-size: 12px;
    font-weight: 600;
}


.type-dot {
    width: 6px;
    height: 6px;

    border-radius: 50%;

    background: #60a5fa;
}


.alumni-name {
    margin: 0;

    color: #172033;

    font-size: 18px;
    font-weight: 700;

    line-height: 1.3;

    letter-spacing: -.02em;

    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}


.alumni-division {
    display: flex;
    align-items: center;

    gap: 6px;

    margin-top: 7px;

    color: #64748b;

    font-size: 11px;
}


.alumni-division svg {
    width: 14px;
    height: 14px;

    flex-shrink: 0;

    color: #64748B;
}


.alumni-division span {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}


/* ============================================================
   INFO
============================================================ */

.alumni-info-list {
    margin-top: 17px;

    padding-top: 14px;

    border-top: 1px solid #eef2f7;
}


.alumni-info-row {
    display: flex;
    align-items: center;

    gap: 10px;

    min-width: 0;

    margin-bottom: 11px;
}


.alumni-info-row:last-child {
    margin-bottom: 0;
}


.info-row-icon {
    width: 30px;
    height: 30px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 9px;

    background: #f8fafc;

    color: #64748b;
}


.info-row-icon svg {
    width: 15px;
    height: 15px;
}


.info-row-content {
    min-width: 0;
}


.info-row-content small {
    display: block;

    margin-bottom: 2px;

    color: #64748B;

    font-size: 12px;
    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: .04em;
}


.info-row-content span {
    display: block;

    color: #475569;

    font-size: 11px;
    font-weight: 550;

    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}


/* ============================================================
   VIEW BUTTON
============================================================ */

.alumni-view-button {
    width: 100%;

    height: 40px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    margin-top: 18px;

    padding: 0 13px;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

    background: #ffffff;

    color: #2563eb;

    font-size: 11px;
    font-weight: 700;

    cursor: pointer;

    transition: .2s ease;
}


.alumni-view-button svg {
    width: 15px;
    height: 15px;

    transition:
        transform .2s ease;
}


.alumni-view-button:hover {
    border-color: #bfdbfe;

    background: #eff6ff;
}


.alumni-view-button:hover svg {
    transform: translateX(3px);
}


/* ============================================================
   PAGINATION
============================================================ */

.alumni-pagination-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 20px;

    margin-top: 24px;

    padding: 15px 18px;

    background: #ffffff;

    border: 1px solid #e8edf5;

    border-radius: 14px;
}


.pagination-info {
    color: #64748B;

    font-size: 11px;
}


.pagination-info strong {
    color: #475569;
}


.pagination-links {
    display: flex;
    align-items: center;
}


/* Laravel Pagination */

.pagination-links nav {
    display: flex;
    align-items: center;
}


.pagination-links nav > div:first-child {
    display: none;
}


.pagination-links nav > div:last-child {
    display: flex;
    align-items: center;

    gap: 5px;
}


.pagination-links a,
.pagination-links span {
    min-width: 32px;
    height: 32px;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    padding: 0 9px;

    border: 1px solid #e2e8f0;

    border-radius: 8px;

    background: #ffffff;

    color: #64748b;

    font-size: 11px;

    text-decoration: none;
}


.pagination-links a:hover {
    border-color: #bfdbfe;

    background: #eff6ff;

    color: #2563eb;
}


.pagination-links span[aria-current="page"] {
    border-color: #2563eb;

    background: #2563eb;

    color: #ffffff;
}


/* ============================================================
   EMPTY
============================================================ */

.alumni-empty {
    padding: 80px 30px;

    text-align: center;

    background: #ffffff;

    border: 1px solid #e8edf5;

    border-radius: 20px;
}


.empty-illustration {
    margin-bottom: 20px;
}


.empty-circle {
    width: 84px;
    height: 84px;

    margin: 0 auto;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 26px;

    background: #eff6ff;

    color: #3b82f6;
}


.empty-circle svg {
    width: 40px;
    height: 40px;
}


.alumni-empty h3 {
    margin: 0;

    color: #172033;

    font-size: 18px;
}


.alumni-empty p {
    max-width: 450px;

    margin: 8px auto 20px;

    color: #64748B;

    font-size: 12px;

    line-height: 1.7;
}


.empty-reset-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    height: 40px;

    padding: 0 16px;

    border-radius: 10px;

    background: #172033;

    color: #ffffff;

    font-size: 11px;
    font-weight: 700;

    text-decoration: none;
}


/* ============================================================
   DETAIL MODAL
============================================================ */

.alumni-detail-modal-overlay {
    position: fixed;

    inset: 0;

    z-index: 99999;

    display: none;
    align-items: center;
    justify-content: center;

    padding: 20px;

    background: rgba(15,23,42,.58);

    backdrop-filter: blur(5px);
}


.alumni-detail-modal-overlay.show {
    display: flex;
}


.alumni-detail-modal {
    width: min(680px, 100%);

    max-height: calc(100vh - 40px);

    overflow: auto;

    background: #ffffff;

    border-radius: 22px;

    box-shadow:
        0 30px 24px rgba(15,23,42,.25);

    animation:
        alumniModalIn .22s ease;
}


@keyframes alumniModalIn {

    from {
        opacity: 0;
        transform: translateY(12px) scale(.98);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

}


.detail-modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;

    padding: 22px 24px;

    border-bottom: 1px solid #eef2f7;
}


.detail-modal-eyebrow {
    margin-bottom: 4px;

    color: #3b82f6;

    font-size: 12px;
    font-weight: 700;

    letter-spacing: .1em;
}


.detail-modal-header h2 {
    margin: 0;

    color: #172033;

    font-size: 20px;
}


.detail-modal-close {
    width: 35px;
    height: 35px;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 0;

    border-radius: 10px;

    background: #f1f5f9;

    color: #64748b;

    cursor: pointer;

    transition: .2s ease;
}


.detail-modal-close svg {
    width: 17px;
    height: 17px;
}


.detail-modal-close:hover {
    background: #e2e8f0;

    color: #172033;
}


/* ============================================================
   MODAL BODY
============================================================ */

.detail-modal-body {
    padding: 24px;
}


.detail-profile {
    display: flex;
    align-items: center;

    gap: 18px;

    padding-bottom: 22px;

    border-bottom: 1px solid #eef2f7;
}


.detail-profile-photo-wrapper {
    position: relative;

    width: 90px;
    height: 90px;

    flex-shrink: 0;
}


.detail-profile-photo,
.detail-profile-placeholder {
    width: 90px;
    height: 90px;

    border-radius: 22px;
}


.detail-profile-photo {
    display: none;

    object-fit: cover;
}


.detail-profile-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;

    background: #eff6ff;

    color: #2563eb;

    font-size: 32px;
    font-weight: 700;
}


.detail-profile-main {
    min-width: 0;
}


.detail-status {
    display: inline-flex;
    align-items: center;

    gap: 6px;

    margin-bottom: 6px;

    color: #059669;

    font-size: 12px;
    font-weight: 700;
}


.detail-status span {
    width: 6px;
    height: 6px;

    border-radius: 50%;

    background: #10b981;
}


.detail-profile-main h3 {
    margin: 0;

    color: #172033;

    font-size: 22px;
    font-weight: 700;
}


.detail-profile-main p {
    margin: 4px 0 0;

    color: #64748b;

    font-size: 12px;
}


/* ============================================================
   DETAIL INFORMATION
============================================================ */

.detail-information-grid {
    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    gap: 11px;

    margin-top: 20px;
}


.detail-information-card {
    display: flex;
    align-items: center;

    gap: 11px;

    min-width: 0;

    padding: 13px;

    border: 1px solid #edf1f6;

    border-radius: 12px;

    background: #f8fafc;
}


.detail-information-full {
    grid-column: 1 / -1;
}


.detail-information-icon {
    width: 34px;
    height: 34px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 9px;

    background: #ffffff;

    color: #3b82f6;
}


.detail-information-icon svg {
    width: 16px;
    height: 16px;
}


.detail-information-card small {
    display: block;

    margin-bottom: 2px;

    color: #64748B;

    font-size: 12px;
}


.detail-information-card strong {
    display: block;

    color: #334155;

    font-size: 11px;

    font-weight: 600;

    word-break: break-word;
}


/* EMAIL */

.detail-email {
    display: flex;
    align-items: center;

    gap: 11px;

    margin-top: 11px;

    padding: 13px;

    border-radius: 12px;

    background: #eff6ff;

    border: 1px solid #dbeafe;
}


.detail-email-icon {
    width: 34px;
    height: 34px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    border-radius: 9px;

    background: #ffffff;

    color: #2563eb;
}


.detail-email-icon svg {
    width: 16px;
    height: 16px;
}


.detail-email small {
    display: block;

    color: #64748b;

    font-size: 12px;
}


.detail-email strong {
    display: block;

    margin-top: 2px;

    color: #1e40af;

    font-size: 11px;

    word-break: break-word;
}


/* ============================================================
   MODAL FOOTER
============================================================ */

.detail-modal-footer {
    display: flex;
    justify-content: flex-end;

    padding: 16px 24px;

    border-top: 1px solid #eef2f7;
}


.detail-close-button {
    height: 38px;

    padding: 0 17px;

    border: 0;

    border-radius: 10px;

    background: #172033;

    color: #ffffff;

    font-size: 11px;
    font-weight: 700;

    cursor: pointer;
}




/* ============================================================
   ADMIN ACTIONS
============================================================ */

.alumni-list-header-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 14px;
}

.alumni-add-button {
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 0 16px;
    border-radius: 10px;
    background: #2563eb;
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s ease;
}

.alumni-add-button svg {
    width: 16px;
    height: 16px;
}

.alumni-add-button:hover {
    background: #1d4ed8;
    transform: translateY(-1px);
    box-shadow: 0 8px 18px rgba(37,99,235,.22);
}

.alumni-card-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-top: 9px;
}

.alumni-card-actions form {
    margin: 0;
}

.alumni-edit-button,
.alumni-delete-button {
    width: 100%;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
    box-sizing: border-box;
}

.alumni-edit-button {
    border: 1px solid #dbeafe;
    background: #eff6ff;
    color: #2563eb;
}

.alumni-edit-button:hover {
    border-color: #93c5fd;
    background: #dbeafe;
}

.alumni-delete-button {
    border: 1px solid #fee2e2;
    background: #fef2f2;
    color: #dc2626;
}

.alumni-delete-button:hover {
    border-color: #fecaca;
    background: #fee2e2;
}

.alumni-edit-button svg,
.alumni-delete-button svg {
    width: 15px;
    height: 15px;
}

.alumni-status-badge.status-active {
    background: rgba(16,185,129,.95);
}

.alumni-status-badge.status-inactive {
    background: rgba(100,116,139,.95);
}

.alumni-status-badge.status-inactive .status-dot {
    background: #e2e8f0;
}


/* ============================================================
   RESPONSIVE
============================================================ */

@media (max-width: 1250px) {

    .alumni-summary-grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

    .alumni-grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

    .alumni-filter-form {
        grid-template-columns:
            minmax(220px, 1fr)
            150px
            150px
            150px
            auto;
    }

}


@media (max-width: 900px) {

    .alumni-hero {
        align-items: flex-start;

        flex-direction: column;
    }

    .alumni-hero-stat {
        width: 100%;
        box-sizing: border-box;
    }

    .alumni-filter-form {
        grid-template-columns:
            1fr 1fr;
    }

    .alumni-search {
        grid-column: 1 / -1;
    }

    .alumni-filter-button {
        width: 100%;
    }

}


@media (max-width: 700px) {

    .alumni-page {
        padding-bottom: 20px;
    }

    .alumni-hero {
        padding: 25px 22px;

        border-radius: 20px;
    }

    .alumni-hero-content {
        align-items: flex-start;
    }

    .alumni-hero-icon {
        width: 52px;
        height: 52px;
    }

    .alumni-hero-icon svg {
        width: 25px;
        height: 25px;
    }

    .alumni-hero-title {
        font-size: 26px;
    }

    .alumni-hero-description {
        font-size: 12px;
    }

    .alumni-summary-grid {
        grid-template-columns: 1fr;
    }

    .alumni-filter-form {
        grid-template-columns: 1fr;
    }

    .alumni-search {
        grid-column: auto;
    }

    .alumni-grid {
        grid-template-columns: 1fr;
    }

    .alumni-list-header {
        align-items: flex-start;

        flex-direction: column;
    }

    .alumni-list-header-actions {
        width: 100%;
        align-items: flex-start;
        justify-content: flex-start;
        flex-direction: column;
    }

    .alumni-result-count {
        align-self: flex-start;
    }

    .alumni-pagination-wrapper {
        align-items: flex-start;

        flex-direction: column;
    }

    .detail-information-grid {
        grid-template-columns: 1fr;
    }

    .detail-information-full {
        grid-column: auto;
    }

}


@media (max-width: 480px) {

    .alumni-hero-content {
        gap: 14px;
    }

    .alumni-hero-icon {
        display: none;
    }

    .alumni-hero-title {
        font-size: 24px;
    }

    .alumni-card-photo {
        height: 210px;
    }

    .detail-profile-main h3 {
        font-size: 18px;
    }

    .detail-profile-photo-wrapper,
    .detail-profile-photo,
    .detail-profile-placeholder {
        width: 72px;
        height: 72px;
    }

    .detail-profile-placeholder {
        font-size: 26px;
    }

}

</style>



{{-- ============================================================
     JAVASCRIPT
============================================================= --}}

<script>

(function () {

    const modal =
        document.getElementById('alumniDetailModal');


    /*
    |--------------------------------------------------------------------------
    | OPEN DETAIL
    |--------------------------------------------------------------------------
    */

    window.openAlumniDetail = function (button) {

        if (!button || !modal) {
            return;
        }


        let alumni;

        try {

            alumni =
                JSON.parse(
                    button.dataset.alumni
                );

        } catch (error) {

            console.error(
                'Data alumni tidak valid:',
                error
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | TEXT DATA
        |--------------------------------------------------------------------------
        */

        const name =
            document.getElementById('detailName');

        const division =
            document.getElementById('detailDivision');

        const jenis =
            document.getElementById('detailJenis');

        const year =
            document.getElementById('detailYear');

        const institution =
            document.getElementById('detailInstitution');

        const institutionLabel =
            document.getElementById(
                'detailInstitutionLabel'
            );

        const activity =
            document.getElementById('detailActivity');

        const internshipActivity =
            document.getElementById('detailInternshipActivity');

        const testimonial =
            document.getElementById('detailTestimonial');

        const email =
            document.getElementById('detailEmail');


        if (name) {
            name.textContent =
                alumni.name || '-';
        }


        if (division) {
            division.textContent =
                alumni.division || '-';
        }


        if (jenis) {
            jenis.textContent =
                alumni.jenis || '-';
        }


        if (year) {
            year.textContent =
                alumni.year || '-';
        }


        if (institution) {
            institution.textContent =
                alumni.institution || '-';
        }


        if (institutionLabel) {
            institutionLabel.textContent =
                alumni.institutionLabel ||
                'Institusi';
        }


        if (activity) {
            activity.textContent =
                alumni.activity || '-';
        }


        if (internshipActivity) {
            internshipActivity.textContent =
                alumni.internshipActivity || '-';
        }


        if (testimonial) {
            testimonial.textContent =
                alumni.testimonial || '-';
        }


        if (email) {
            email.textContent =
                alumni.email || '-';
        }


        /*
        |--------------------------------------------------------------------------
        | PHOTO
        |--------------------------------------------------------------------------
        */

        const photo =
            document.getElementById(
                'detailPhoto'
            );

        const placeholder =
            document.getElementById(
                'detailPhotoPlaceholder'
            );


        if (photo && placeholder && alumni.photo) {

            photo.src =
                alumni.photo;

            photo.style.display =
                'block';

            placeholder.style.display =
                'none';

        } else if (photo && placeholder) {

            photo.src = '';

            photo.style.display =
                'none';

            placeholder.style.display =
                'flex';

            placeholder.textContent =
                alumni.name
                    ? alumni.name
                        .trim()
                        .charAt(0)
                        .toUpperCase()
                    : 'A';

        }


        /*
        |--------------------------------------------------------------------------
        | SHOW MODAL
        |--------------------------------------------------------------------------
        */

        modal.classList.add('show');

        document.body.style.overflow =
            'hidden';

    };


    /*
    |--------------------------------------------------------------------------
    | CLOSE DETAIL
    |--------------------------------------------------------------------------
    */

    window.closeAlumniDetail = function () {

        if (!modal) {
            return;
        }

        modal.classList.remove('show');

        document.body.style.overflow =
            '';

    };


    /*
    |--------------------------------------------------------------------------
    | CLICK OUTSIDE
    |--------------------------------------------------------------------------
    */

    if (modal) {

        modal.addEventListener(
            'click',
            function (event) {

                if (
                    event.target === modal
                ) {

                    window.closeAlumniDetail();

                }

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | ESCAPE
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape' &&
                modal &&
                modal.classList.contains('show')
            ) {

                window.closeAlumniDetail();

            }

        }
    );

})();

</script>

@endsection