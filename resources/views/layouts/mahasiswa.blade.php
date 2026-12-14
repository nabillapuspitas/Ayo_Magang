@extends('layouts.app')

@section('title', $title ?? 'Mahasiswa - Portal Magang Diskominfo')

@section('page-title', $pageTitle ?? 'Dashboard')


{{-- =========================================================
     SIDEBAR MAHASISWA
     Menggunakan Design System dari resources/css/app.css
     Backend, route, variable, dan alur tetap dipertahankan.
========================================================= --}}

@section('sidebar')

    <div class="nav-section">

        <div class="nav-section-title">
            Menu Saya
        </div>


        {{-- =====================================================
             DASHBOARD
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('mahasiswa.dashboard') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('mahasiswa.dashboard') ? 'page' : 'false' }}"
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
                        <rect
                            x="3"
                            y="3"
                            width="7"
                            height="7"
                            rx="1.2"
                        />

                        <rect
                            x="14"
                            y="3"
                            width="7"
                            height="7"
                            rx="1.2"
                        />

                        <rect
                            x="3"
                            y="14"
                            width="7"
                            height="7"
                            rx="1.2"
                        />

                        <rect
                            x="14"
                            y="14"
                            width="7"
                            height="7"
                            rx="1.2"
                        />
                    </svg>

                </span>

                <span class="nav-label">
                    Dashboard
                </span>

            </a>

        </div>


        {{-- =====================================================
             INFORMASI DIVISI
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('mahasiswa.divisi') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.divisi*') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('mahasiswa.divisi*') ? 'page' : 'false' }}"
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
                    Informasi Divisi
                </span>

            </a>

        </div>


        {{-- =====================================================
             PENDAFTARAN MAGANG
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('mahasiswa.pendaftaran') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.pendaftaran*') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('mahasiswa.pendaftaran*') ? 'page' : 'false' }}"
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
                        <rect
                            x="4"
                            y="3"
                            width="16"
                            height="18"
                            rx="2"
                        />

                        <path d="M8 8h8" />
                        <path d="M8 12h8" />
                        <path d="M8 16h5" />
                    </svg>

                </span>

                <span class="nav-label">
                    Pendaftaran Magang
                </span>

            </a>

        </div>


        {{-- =====================================================
             STATUS PENDAFTARAN
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('mahasiswa.status') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.status') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('mahasiswa.status') ? 'page' : 'false' }}"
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
                        <circle
                            cx="12"
                            cy="12"
                            r="8.5"
                        />

                        <path d="M12 7v5l3 2" />
                    </svg>

                </span>

                <span class="nav-label">
                    Status Pendaftaran
                </span>

            </a>

        </div>


        {{-- =====================================================
             NOTIFIKASI
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('mahasiswa.notifikasi') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.notifikasi*') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('mahasiswa.notifikasi*') ? 'page' : 'false' }}"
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
                        <path
                            d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"
                        />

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
             PROFILE
        ====================================================== --}}

        <div class="nav-item">

            <a
                href="{{ route('mahasiswa.profile') }}"
                class="nav-link {{ request()->routeIs('mahasiswa.profile*') ? 'active' : '' }}"
                aria-current="{{ request()->routeIs('mahasiswa.profile*') ? 'page' : 'false' }}"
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
                        <circle
                            cx="12"
                            cy="8"
                            r="3"
                        />

                        <path d="M5 20a7 7 0 0 1 14 0" />
                    </svg>

                </span>

                <span class="nav-label">
                    Profile
                </span>

            </a>

        </div>

    </div>

@endsection