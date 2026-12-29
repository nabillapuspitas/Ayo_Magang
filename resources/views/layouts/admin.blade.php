@extends('layouts.app')

@section('title', $title ?? 'Admin - Portal Magang Diskominfo')

@section('page-title', $pageTitle ?? 'Dashboard Admin')


{{-- =========================================================
     SIDEBAR ADMIN
     Menggunakan Design System dari resources/css/app.css
     Backend, route, variable, dan alur tetap dipertahankan.
========================================================= --}}

@section('sidebar')

    <div class="nav-section">

        <div class="nav-section-title">
            Menu Utama
        </div>


        {{-- =====================================================
             DASHBOARD
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('admin.dashboard') }}"
                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('admin.dashboard') ? 'page' : 'false' }}"
            >

                <span
                    class="nav-icon"
                    aria-hidden="true"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        width="20"
                        height="20"
                    >
                        <rect x="3" y="3" width="7" height="7" rx="1.2" />
                        <rect x="14" y="3" width="7" height="7" rx="1.2" />
                        <rect x="3" y="14" width="7" height="7" rx="1.2" />
                        <rect x="14" y="14" width="7" height="7" rx="1.2" />
                    </svg>
                </span>

                <span class="nav-label">
                    Dashboard
                </span>

            </a>

        </div>


        {{-- =====================================================
             DIVISI
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('admin.divisi') }}"
                class="nav-link {{ request()->routeIs('admin.divisi*') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('admin.divisi*') ? 'page' : 'false' }}"
            >

                <span
                    class="nav-icon"
                    aria-hidden="true"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        width="20"
                        height="20"
                    >
                        <path d="M3 21h18" />
                        <path d="M5 21V8l7-5 7 5v13" />
                        <path d="M9 21v-5h6v5" />
                        <path d="M9 10h.01" />
                        <path d="M15 10h.01" />
                    </svg>
                </span>

                <span class="nav-label">
                    Kelola Divisi
                </span>

            </a>

        </div>


        {{-- =====================================================
             PENDAFTARAN
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('admin.pendaftaran') }}"
                class="nav-link {{ request()->routeIs('admin.pendaftaran*') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('admin.pendaftaran*') ? 'page' : 'false' }}"
            >

                <span
                    class="nav-icon"
                    aria-hidden="true"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        width="20"
                        height="20"
                    >
                        <rect x="4" y="3" width="16" height="18" rx="2" />
                        <path d="M8 8h8" />
                        <path d="M8 12h8" />
                        <path d="M8 16h5" />
                    </svg>
                </span>

                <span class="nav-label">
                    Pendaftaran
                </span>

                @if(($pendingPendaftaran ?? 0) > 0)

                    <span
                        class="nav-badge"
                        aria-label="{{ $pendingPendaftaran }} pendaftaran menunggu"
                        title="{{ $pendingPendaftaran }} pendaftaran menunggu"
                    >
                        {{
                            $pendingPendaftaran > 99
                                ? '99+'
                                : $pendingPendaftaran
                        }}
                    </span>

                @endif

            </a>

        </div>


        {{-- =====================================================
             INFORMASI ALUMNI
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('admin.alumni.index') }}"
                class="nav-link {{ request()->routeIs('admin.alumni*') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('admin.alumni*') ? 'page' : 'false' }}"
            >

                <span
                    class="nav-icon"
                    aria-hidden="true"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        width="20"
                        height="20"
                    >
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />

                        <circle
                            cx="9"
                            cy="7"
                            r="4"
                        />

                        <path d="M19 8v6" />

                        <path d="M22 11h-6" />
                    </svg>
                </span>

                <span class="nav-label">
                    Informasi Alumni
                </span>

            </a>

        </div>


        {{-- =====================================================
             NOTIFIKASI
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('admin.notifikasi') }}"
                class="nav-link {{ request()->routeIs('admin.notifikasi*') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('admin.notifikasi*') ? 'page' : 'false' }}"
            >

                <span
                    class="nav-icon"
                    aria-hidden="true"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        width="20"
                        height="20"
                    >
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                        <path d="M10 21h4" />
                    </svg>
                </span>

                <span class="nav-label">
                    Notifikasi
                </span>

                @if(($unreadCount ?? 0) > 0)

                    <span
                        class="nav-badge"
                        aria-label="{{ $unreadCount }} notifikasi belum dibaca"
                        title="{{ $unreadCount }} notifikasi belum dibaca"
                    >
                        {{
                            $unreadCount > 99
                                ? '99+'
                                : $unreadCount
                        }}
                    </span>

                @endif

            </a>

        </div>


        {{-- =====================================================
             LAPORAN
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('admin.laporan') }}"
                class="nav-link {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('admin.laporan*') ? 'page' : 'false' }}"
            >

                <span
                    class="nav-icon"
                    aria-hidden="true"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        width="20"
                        height="20"
                    >
                        <path d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                        <path d="M8 8h8" />
                        <path d="M8 12h8" />
                        <path d="M8 16h5" />
                    </svg>
                </span>

                <span class="nav-label">
                    Laporan
                </span>

            </a>

        </div>


        {{-- =====================================================
             AKTIVASI AKUN (ADMIN & SUPER ADMIN)
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('admin.aktivasi') }}"
                class="nav-link {{ request()->routeIs('admin.aktivasi*') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('admin.aktivasi*') ? 'page' : 'false' }}"
            >

                <span class="nav-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" width="20" height="20">
                        <path d="M12 3 4 6v6c0 5 3.4 8.4 8 9 4.6-.6 8-4 8-9V6l-8-3Z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </span>

                <span class="nav-label">
                    Akun Peserta
                </span>

            </a>

        </div>


        @if(auth()->user()?->isSuperAdmin())
        {{-- =====================================================
             AKUN PENGELOLA (PERBAIKAN NO. 10)
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('admin.akun') }}"
                class="nav-link {{ request()->routeIs('admin.akun*') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('admin.akun*') ? 'page' : 'false' }}"
            >

                <span
                    class="nav-icon"
                    aria-hidden="true"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        width="20"
                        height="20"
                    >
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1" />
                        <path d="M19 4l1.5 1.5L23 3" />
                    </svg>
                </span>

                <span class="nav-label">
                    Akun Pengelola
                </span>

            </a>

        </div>

        {{-- PENGATURAN SISTEM (khusus Super Admin) --}}
        <div class="nav-item">
            <a
                href="{{ route('admin.pengaturan') }}"
                class="nav-link {{ request()->routeIs('admin.pengaturan*') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('admin.pengaturan*') ? 'page' : 'false' }}"
            >
                <span class="nav-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" width="20" height="20">
                        <circle cx="12" cy="12" r="3" />
                        <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z" />
                    </svg>
                </span>
                <span class="nav-label">Pengaturan Sistem</span>
            </a>
        </div>

        {{-- RIWAYAT AKTIVITAS (khusus Super Admin) --}}
        <div class="nav-item">
            <a
                href="{{ route('admin.riwayat') }}"
                class="nav-link {{ request()->routeIs('admin.riwayat*') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('admin.riwayat*') ? 'page' : 'false' }}"
            >
                <span class="nav-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" width="20" height="20">
                        <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                        <path d="M3 3v5h5" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </span>
                <span class="nav-label">Riwayat Aktivitas</span>
            </a>
        </div>
        @endif

    </div>

@endsection


{{-- =========================================================
     ADMIN CONTENT
========================================================= --}}

@section('content')

    @yield('admin-content')

@endsection