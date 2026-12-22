<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >
    <!--
    <link rel="icon" type="image/png" href="{{ asset('public/build/assets/img/logo1.png') }}">
    -->
    
    <link rel="icon" type="image/png" href="{{ asset('build/assets/img/logo1.png') }}">
    <title>
        @yield('title', 'Portal Magang Diskominfo')
    </title>


    <!-- Gantilah bagian <head> kamu dengan kode ini -->
<link rel="stylesheet" href="{{ asset('build/assets/app-dYHfPaXM.css') }}">
<script src="{{ asset('build/assets/app-DUr89oQr.js') }}" defer></script>
    
    {{-- Styling utama seluruh halaman dipusatkan di resources/css/app.css. --}}
    {{-- Design system Ayo Magang (Gambar 15) --}}
    @include('partials.design-system')
    {{-- gaya panel dimuat di <head> agar tidak ada kedipan tampilan saat pindah halaman --}}
    @include('partials.panel-polish', ['bagian' => 'gaya'])

    @stack('styles')
</head>

<body>

<div
    class="app-shell"
    data-app-shell
>

    {{-- =========================================================
         SIDEBAR OVERLAY
    ========================================================== --}}

    <div
        class="sidebar-overlay"
        id="sidebarOverlay"
        aria-hidden="true"
    ></div>


    {{-- =========================================================
         SIDEBAR
    ========================================================== --}}

    <aside
        class="sidebar"
        id="sidebar"
        aria-label="Navigasi utama"
    >

        {{-- =====================================================
             BRAND
        ====================================================== --}}

        <div class="sidebar-brand">

            <a
                href="{{ url('/') }}"
                class="brand-link"
                aria-label="Portal Magang Diskominfo"
            >

                <div class="brand-visual">

                    <div class="brand-mark">
                        <img src="{{ asset('images/logo-grobogan.png') }}" alt="Logo Kabupaten Grobogan" class="logo-grobogan">
                    </div>

                    <span class="brand-status"></span>

                </div>


                <div class="brand-content">

                    <span class="brand-title">
                        Portal Magang
                    </span>

                    <span class="brand-subtitle">
                        Diskominfo Grobogan
                    </span>

                </div>

            </a>

        </div>


        {{-- =====================================================
             SIDEBAR CONTENT
        ====================================================== --}}

        <div class="sidebar-content">

            <nav
                class="sidebar-nav"
                aria-label="Menu utama"
            >

                @yield('sidebar')

            </nav>

        </div>


        {{-- =====================================================
             SIDEBAR FOOTER
        ====================================================== --}}

        <div class="sidebar-footer">

            @auth


                {{-- =================================================
                     USER CARD
                ================================================== --}}

                <a
                    href="{{ auth()->user()->isAdmin() ? route('admin.akun-saya') : route('mahasiswa.profile') }}"
                    class="sidebar-user-card"
                    style="text-decoration:none;color:inherit"
                    title="{{ auth()->user()->isAdmin() ? 'Akun saya & ganti password' : 'Profil saya' }}"
                >

                    <div class="sidebar-user-avatar">
                        @if(auth()->user()->foto_profil)
                            <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:inherit;display:block">
                        @else
                            {{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        @endif
                    </div>


                    <div class="sidebar-user-info">

                        <span class="sidebar-user-name">
                            {{ auth()->user()->name ?? 'Pengguna' }}
                        </span>


                        <span class="sidebar-user-role">

                            @if(auth()->user()->isAdmin())

                                <span class="role-dot admin"></span>
                                {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Administrator' }}

                            @elseif(
                                (auth()->user()->jenis_peserta ?? '')
                                === 'siswa_smk'
                            )

                                <span class="role-dot student"></span>
                                Siswa SMK

                            @else

                                <span class="role-dot student"></span>
                                Mahasiswa

                            @endif

                        </span>

                    </div>


                    <span class="user-card-arrow">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                            width="18"
                            height="18"
                        >
                            <path d="m9 18 6-6-6-6" />
                        </svg>

                    </span>

                </a>


                {{-- =================================================
                     LOGOUT
                ================================================== --}}

                <form
                    method="POST"
                    action="{{ route('logout') }}"
                    class="logout-form"
                >

                    @csrf

                    <button
                        type="submit"
                        class="btn-logout"
                        title="Keluar"
                        aria-label="Keluar dari akun"
                    >

                        <span class="logout-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                                width="18"
                                height="18"
                            >
                                <path
                                    d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"
                                />

                                <path
                                    d="m16 17 5-5-5-5"
                                />

                                <path
                                    d="M21 12H9"
                                />
                            </svg>

                        </span>


                        <span class="logout-label">
                            Keluar
                        </span>


                        <span class="logout-arrow">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                                width="16"
                                height="16"
                            >
                                <path d="m9 18 6-6-6-6" />
                            </svg>

                        </span>

                    </button>

                </form>

            @endauth

        </div>

    </aside>


    {{-- =========================================================
         MAIN WRAPPER
    ========================================================== --}}

    <div class="main-wrapper">


        {{-- =====================================================
             TOPBAR
        ====================================================== --}}

        <header class="topbar">

            <div class="topbar-left">

                {{-- =================================================
                     MOBILE MENU
                ================================================== --}}

                <button
                    type="button"
                    class="mobile-menu-button"
                    id="mobileMenuButton"
                    aria-label="Buka menu navigasi"
                    aria-controls="sidebar"
                    aria-expanded="false"
                >

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.9"
                        stroke-linecap="round"
                        aria-hidden="true"
                        width="20"
                        height="20"
                    >
                        <path d="M4 6h16" />
                        <path d="M4 12h16" />
                        <path d="M4 18h16" />
                    </svg>

                </button>


                {{-- =================================================
                     PAGE HEADING
                ================================================== --}}

                <div class="page-heading">

                    <span class="page-kicker">
                        {{ auth()->user()?->isAdmin() ? 'Panel Admin' : 'Portal Peserta' }}
                        <span aria-hidden="true">&rsaquo;</span>
                        @yield('page-title', 'Dashboard')
                    </span>

                    <h1 class="page-title">
                        @yield('page-title', 'Dashboard')
                    </h1>


                </div>

            </div>


            {{-- =====================================================
                 TOPBAR RIGHT
            ====================================================== --}}

            <div class="topbar-right">

                <span class="topbar-date">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" width="16" height="16" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </span>

                @auth

                    {{-- =================================================
                         NOTIFICATION
                    ================================================== --}}

                    @if(auth()->user()->isAdmin())

                        <a
                            href="{{ route('admin.notifikasi') }}"
                            class="notification-button"
                            title="Notifikasi"
                            aria-label="Notifikasi"
                        >

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                                width="20"
                                height="20"
                            >
                                <path
                                    d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"
                                />

                                <path d="M10 21h4" />
                            </svg>


                            @if(($unreadCount ?? 0) > 0)

                                <span
                                    class="notification-dot"
                                    aria-hidden="true"
                                ></span>

                            @endif

                        </a>

                    @else

                        <a
                            href="{{ route('mahasiswa.notifikasi') }}"
                            class="notification-button"
                            title="Notifikasi"
                            aria-label="Notifikasi"
                        >

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                                width="20"
                                height="20"
                            >
                                <path
                                    d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"
                                />

                                <path d="M10 21h4" />
                            </svg>


                            @if(($unreadCount ?? 0) > 0)

                                <span
                                    class="notification-dot"
                                    aria-hidden="true"
                                ></span>

                            @endif

                        </a>

                    @endif


                    {{-- =================================================
                         DIVIDER
                    ================================================== --}}

                    <div
                        class="topbar-divider"
                        aria-hidden="true"
                    ></div>


                    {{-- =================================================
                         USER
                    ================================================== --}}

                    <div class="topbar-user">

                        <div class="topbar-user-text">

                            <span class="topbar-user-name">
                                {{ auth()->user()->name ?? 'Pengguna' }}
                            </span>


                            <span class="topbar-user-role">

                                @if(auth()->user()->isAdmin())

                                    {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Administrator' }}

                                @elseif(
                                    (auth()->user()->jenis_peserta ?? '')
                                    === 'siswa_smk'
                                )

                                    Siswa SMK

                                @else

                                    Mahasiswa

                                @endif

                            </span>

                        </div>


                        <div class="avatar">
                        @if(auth()->user()->foto_profil)
                            <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:inherit;display:block">
                        @else
                            {{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        @endif
                    </div>

                    </div>

                @endauth

            </div>

        </header>


        {{-- =====================================================
             MAIN CONTENT
        ====================================================== --}}

        <main class="page-content">

            {{-- =================================================
                 SUCCESS
            ================================================== --}}

            @if(session('success'))

                <div
                    class="alert alert-success"
                    id="successAlert"
                    role="alert"
                    aria-live="polite"
                >

                    <span
                        class="alert-icon"
                        aria-hidden="true"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            width="18"
                            height="18"
                        >
                            <path d="m5 12 4 4L19 6" />
                        </svg>

                    </span>

                    <span>
                        {{ session('success') }}
                    </span>

                    <button
                        type="button"
                        class="alert-close"
                        data-dismiss-alert
                        aria-label="Tutup pesan berhasil"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                            width="16"
                            height="16"
                        >
                            <path d="M6 6l12 12" />
                            <path d="M18 6L6 18" />
                        </svg>

                    </button>

                </div>

            @endif


            {{-- =================================================
                 ERROR
            ================================================== --}}

            @if(session('error'))

                <div
                    class="alert alert-danger"
                    id="errorAlert"
                    role="alert"
                    aria-live="assertive"
                >

                    <span
                        class="alert-icon"
                        aria-hidden="true"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            width="18"
                            height="18"
                        >
                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                            />

                            <path d="M12 8v4" />
                            <path d="M12 16h.01" />

                        </svg>

                    </span>

                    <span>
                        {{ session('error') }}
                    </span>

                    <button
                        type="button"
                        class="alert-close"
                        data-dismiss-alert
                        aria-label="Tutup pesan error"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                            width="16"
                            height="16"
                        >
                            <path d="M6 6l12 12" />
                            <path d="M18 6L6 18" />
                        </svg>

                    </button>

                </div>

            @endif


            {{-- =================================================
                 VALIDATION ERROR
            ================================================== --}}

            @if($errors->any())

                <div
                    class="alert alert-danger"
                    id="validationAlert"
                    role="alert"
                    aria-live="assertive"
                >

                    <span
                        class="alert-icon"
                        aria-hidden="true"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            width="18"
                            height="18"
                        >
                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                            />

                            <path d="M12 8v4" />
                            <path d="M12 16h.01" />

                        </svg>

                    </span>


                    <div>

                        <strong>
                            Periksa kembali data yang diisi
                        </strong>

                        <ul class="alert-error-list">

                            @foreach($errors->all() as $error)

                                <li>
                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>


                    <button
                        type="button"
                        class="alert-close"
                        data-dismiss-alert
                        aria-label="Tutup pesan validasi"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                            width="16"
                            height="16"
                        >
                            <path d="M6 6l12 12" />
                            <path d="M18 6L6 18" />
                        </svg>

                    </button>

                </div>

            @endif


            {{-- =================================================
                 PAGE CONTENT
            ================================================== --}}

            @yield('content')

        </main>


        {{-- =====================================================
             FOOTER
        ====================================================== --}}

        <footer class="page-footer">

            <span>
                © {{ date('Y') }}
            </span>

            <strong>
                Portal Magang Diskominfo
            </strong>

            <span>
                Kabupaten Grobogan
            </span>

        </footer>

    </div>

</div>


{{-- =========================================================
     SIDEBAR JAVASCRIPT
========================================================== --}}

<script>
(function () {
    'use strict';

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const menuButton = document.getElementById('mobileMenuButton');
    const shell = document.querySelector('[data-app-shell]');

    let lastFocusedElement = null;


    function isMobile() {
        return window.innerWidth <= 900;
    }


    function getFocusableElements() {
        if (!sidebar) return [];

        return Array.from(
            sidebar.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]), ' +
                'select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            )
        ).filter((element) => {
            return element.offsetParent !== null;
        });
    }


    function setSidebarState(isOpen, restoreFocus = true) {

        if (!sidebar || !overlay) return;

        const mobile = isMobile();


        if (!mobile) {

            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            document.body.classList.remove('sidebar-open');

            if (menuButton) {
                menuButton.setAttribute('aria-expanded', 'false');
            }

            return;
        }


        if (isOpen) {

            lastFocusedElement = document.activeElement;

            sidebar.classList.add('open');
            overlay.classList.add('open');
            document.body.classList.add('sidebar-open');

            if (menuButton) {
                menuButton.setAttribute('aria-expanded', 'true');
            }


            const firstFocusable = getFocusableElements()[0];

            if (firstFocusable) {

                window.setTimeout(
                    () => firstFocusable.focus(),
                    80
                );

            }

        } else {

            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            document.body.classList.remove('sidebar-open');

            if (menuButton) {
                menuButton.setAttribute('aria-expanded', 'false');
            }


            if (
                restoreFocus &&
                lastFocusedElement &&
                typeof lastFocusedElement.focus === 'function'
            ) {
                window.setTimeout(
                    () => lastFocusedElement.focus(),
                    30
                );
            }

        }

    }


    window.toggleSidebar = function () {

        if (!sidebar) return;

        setSidebarState(
            !sidebar.classList.contains('open')
        );

    };


    window.closeSidebar = function () {
        setSidebarState(false);
    };


    if (menuButton) {

        menuButton.addEventListener(
            'click',
            function () {
                window.toggleSidebar();
            }
        );

    }


    if (overlay) {

        overlay.addEventListener(
            'click',
            function () {
                window.closeSidebar();
            }
        );

    }


    document.addEventListener(
        'keydown',
        function (event) {

            if (event.key === 'Escape') {

                if (
                    sidebar &&
                    sidebar.classList.contains('open')
                ) {
                    window.closeSidebar();
                }

                return;
            }


            if (
                event.key === 'Tab' &&
                sidebar &&
                sidebar.classList.contains('open') &&
                isMobile()
            ) {

                const focusable = getFocusableElements();

                if (!focusable.length) return;


                const first = focusable[0];
                const last = focusable[focusable.length - 1];


                if (
                    event.shiftKey &&
                    document.activeElement === first
                ) {

                    event.preventDefault();
                    last.focus();

                } else if (
                    !event.shiftKey &&
                    document.activeElement === last
                ) {

                    event.preventDefault();
                    first.focus();

                }

            }

        }
    );


    document.addEventListener(
        'click',
        function (event) {

            const link = event.target.closest(
                '.sidebar .nav-link'
            );

            if (!link) return;

            if (isMobile()) {
                window.closeSidebar();
            }

        }
    );


    window.addEventListener(
        'resize',
        function () {

            if (!isMobile()) {
                setSidebarState(false, false);
            }

        }
    );


    /*
     * Alert interaction.
     * Tidak mengubah session, route, backend, atau data.
     * Hanya menghapus elemen alert dari tampilan.
     */

    document
        .querySelectorAll('[data-dismiss-alert]')
        .forEach(function (button) {

            button.addEventListener(
                'click',
                function () {

                    const alert = button.closest('.alert');

                    if (!alert) return;


                    alert.animate(
                        [
                            {
                                opacity: 1,
                                transform: 'translateY(0)',
                                maxHeight: `${alert.offsetHeight}px`
                            },
                            {
                                opacity: 0,
                                transform: 'translateY(-6px)',
                                maxHeight: '0px'
                            }
                        ],
                        {
                            duration: 180,
                            easing: 'ease',
                            fill: 'forwards'
                        }
                    ).finished
                        .then(() => alert.remove())
                        .catch(() => alert.remove());

                }
            );

        });


    /*
     * Success message otomatis hilang setelah beberapa detik.
     * Error dan validation tetap sampai pengguna menutupnya.
     */

    const successAlert =
        document.getElementById('successAlert');


    if (successAlert) {

        window.setTimeout(
            function () {

                const closeButton =
                    successAlert.querySelector(
                        '[data-dismiss-alert]'
                    );

                if (closeButton) {
                    closeButton.click();
                }

            },
            5000
        );

    }


    /*
     * Keyboard shortcut:
     * Alt + M membuka/menutup sidebar pada mobile/tablet.
     */

    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.altKey &&
                event.key.toLowerCase() === 'm' &&
                isMobile()
            ) {

                event.preventDefault();
                window.toggleSidebar();

            }

        }
    );


    /*
     * Hindari animasi masuk berulang ketika halaman dipulihkan
     * dari browser back-forward cache.
     */

    if (
        shell &&
        !window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches
    ) {

        shell.animate(
            [
                {
                    opacity: 0.96
                },
                {
                    opacity: 1
                }
            ],
            {
                duration: 220,
                easing: 'ease-out'
            }
        );

    }

})();
</script>


@stack('scripts')

@include('partials.panel-polish', ['bagian' => 'skrip'])
@include('partials.notifikasi-live')

</body>
</html>