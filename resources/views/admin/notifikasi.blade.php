@extends('layouts.admin')

@section('title', 'Notifikasi Admin')

@section('page-title', 'Notifikasi')

@section('admin-content')

<style>

/* =========================================================
   PREMIUM ADMIN NOTIFICATION
   UI/UX ONLY
========================================================= */

.notification-page {
    min-height: calc(100vh - 76px);
    padding: 30px;
    background:
        radial-gradient(
            circle at 0% 0%,
            rgba(37,99,235,.055),
            transparent 28%
        ),
        radial-gradient(
            circle at 100% 0%,
            rgba(15, 61, 122,.04),
            transparent 25%
        ),
        #f7f9fc;
}

.notification-container {
    width: 100%;
    max-width: 1120px;
    margin: 0 auto;
}


/* =========================================================
   PAGE HEADER
========================================================= */

.notification-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 20px;
}

.notification-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 8px;
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .11em;
    text-transform: uppercase;
}

.notification-eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #2563eb;
    box-shadow:
        0 0 0 4px rgba(37,99,235,.08);
}

.notification-title {
    margin: 0;
    color: #172033;
    font-size: 28px;
    line-height: 1.15;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.notification-subtitle {
    max-width: 680px;
    margin: 7px 0 0;
    color: #718096;
    font-size: 11px;
    line-height: 1.7;
}


/* =========================================================
   READ ALL
========================================================= */

.notification-header-action {
    flex-shrink: 0;
}

.read-all-form {
    margin: 0;
}

.read-all-button {
    min-height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 14px;
    border: 1px solid #dbe7fa;
    border-radius: 10px;
    background: #ffffff;
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    box-shadow:
        0 6px 18px rgba(15,23,42,.03);
    transition:
        background .18s ease,
        border-color .18s ease,
        transform .18s ease,
        box-shadow .18s ease;
}

.read-all-button:hover {
    background: #eff6ff;
    border-color: #bfdbfe;
    transform: translateY(-1px);
    box-shadow:
        0 9px 21px rgba(37,99,235,.08);
}

.read-all-button svg {
    width: 14px;
    height: 14px;
}

.all-read {
    min-height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 13px;
    border-radius: 10px;
    background: #f1f5f9;
    color: #64748B;
    font-size: 12px;
    font-weight: 700;
}

.all-read svg {
    width: 14px;
    height: 14px;
}


/* =========================================================
   SUMMARY
========================================================= */

.notification-summary {
    display: grid;
    grid-template-columns:
        1.4fr
        1fr
        1fr;
    gap: 13px;
    margin-bottom: 18px;
}

.notification-summary-card {
    position: relative;
    overflow: hidden;
    min-height: 110px;
    padding: 16px;
    border: 1px solid #e3e8f0;
    border-radius: 15px;
    background: #ffffff;
    box-shadow:
        0 6px 20px rgba(15,23,42,.028);
}

.notification-summary-card::after {
    content: "";
    position: absolute;
    width: 110px;
    height: 110px;
    right: -57px;
    bottom: -64px;
    border-radius: 50%;
    background: var(--summary-soft);
    opacity: .55;
    display: none;
}

.notification-summary-top {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.notification-summary-icon {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: var(--summary-soft);
    color: var(--summary-color);
}

.notification-summary-icon svg {
    width: 17px;
    height: 17px;
}

.notification-summary-badge {
    padding: 4px 7px;
    border-radius: 999px;
    background: var(--summary-soft);
    color: var(--summary-color);
    font-size: 11px;
    font-weight: 700;
}

.notification-summary-label {
    position: relative;
    z-index: 2;
    margin-top: 12px;
    color: #64748B;
    font-size: 11px;
    font-weight: 700;
}

.notification-summary-number {
    position: relative;
    z-index: 2;
    margin-top: 4px;
    color: #172033;
    font-size: 24px;
    line-height: 1;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.notification-summary-number.blue {
    color: #2563eb;
}


/* =========================================================
   STATUS BAR
========================================================= */

.notification-status {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 18px;
    padding: 13px 15px;
    border: 1px solid #e2e8f0;
    border-radius: 13px;
    background: white;
}

.notification-status-main {
    display: flex;
    align-items: center;
    gap: 10px;
}

.notification-status-icon {
    width: 31px;
    height: 31px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #edf4ff;
    color: #2563eb;
}

.notification-status-icon svg {
    width: 15px;
    height: 15px;
}

.notification-status-title {
    color: #344054;
    font-size: 11px;
    font-weight: 700;
}

.notification-status-text {
    margin-top: 2px;
    color: #98a2b3;
    font-size: 11px;
}

.notification-unread {
    min-width: 31px;
    height: 31px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 8px;
    border-radius: 9px;
    background: #edf4ff;
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
}


/* =========================================================
   ALERT
========================================================= */

.notification-alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 14px;
    padding: 12px 14px;
    border-radius: 11px;
    font-size: 12px;
    line-height: 1.6;
}

.notification-alert-success {
    border: 1px solid #bbf7d0;
    background: #f0fdf4;
    color: #166534;
}

.notification-alert-error {
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #991b1b;
}

.notification-alert-icon {
    width: 25px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 8px;
    background: rgba(255,255,255,.82);
}

.notification-alert-title {
    margin-bottom: 2px;
    font-weight: 700;
}


/* =========================================================
   EMPTY STATE
========================================================= */

.notification-empty {
    padding: 70px 25px;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    background: white;
    text-align: center;
    box-shadow:
        0 8px 26px rgba(15,23,42,.03);
}

.notification-empty-icon {
    width: 62px;
    height: 62px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
    border-radius: 17px;
    background:
        linear-gradient(
            135deg,
            #edf4ff,
            #EFF6FF
        );
    color: #2563eb;
}

.notification-empty-icon svg {
    width: 26px;
    height: 26px;
}

.notification-empty-title {
    margin: 0;
    color: #172033;
    font-size: 16px;
    font-weight: 700;
}

.notification-empty-text {
    max-width: 420px;
    margin: 7px auto 0;
    color: #98a2b3;
    font-size: 12px;
    line-height: 1.7;
}


/* =========================================================
   LIST
========================================================= */

.notification-list {
    display: flex;
    flex-direction: column;
    gap: 11px;
}


/* =========================================================
   CARD
========================================================= */

.notification-card {
    position: relative;
    overflow: hidden;
    padding: 18px;
    border: 1px solid #e2e8f0;
    border-radius: 17px;
    background: white;
    box-shadow:
        0 7px 23px rgba(15,23,42,.035);
    transition:
        transform .2s ease,
        box-shadow .2s ease,
        border-color .2s ease;
}

.notification-card:hover {
    transform: translateY(-2px);
    border-color: #d5dfed;
    box-shadow:
        0 13px 30px rgba(15,23,42,.065);
}

.notification-card.unread {
    border-color: #bfd7fb;
    background:
        linear-gradient(
            135deg,
            #ffffff,
            #f8fbff
        );
}

.notification-card.unread::before {
    content: "";
    position: absolute;
    top: 0;
    bottom: 0;
    left: 0;
    width: 3px;
    background:
        var(--ds-gradient);
}


/* =========================================================
   NOTIFICATION MAIN
========================================================= */

.notification-main {
    display: flex;
    align-items: flex-start;
    gap: 13px;
}

.notification-icon {
    width: 41px;
    height: 41px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 11px;
    background: #f1f5f9;
    color: #64748b;
}

.notification-card.unread .notification-icon {
    background: #dbeafe;
    color: #2563eb;
}

.notification-icon.new {
    background: #edf4ff;
    color: #2563eb;
}

.notification-icon.status {
    background: #ecfdf5;
    color: #059669;
}

.notification-icon.info {
    background: #f1f5f9;
    color: #64748b;
}

.notification-icon svg {
    width: 19px;
    height: 19px;
}


/* =========================================================
   BODY
========================================================= */

.notification-body {
    min-width: 0;
    flex: 1;
}

.notification-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
}

.notification-title {
    margin: 0;
    color: #172033;
    font-size: 11px;
    line-height: 1.4;
    font-weight: 700;
}

.notification-date {
    flex-shrink: 0;
    color: #64748B;
    font-size: 11px;
    white-space: nowrap;
}

.notification-read-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 5px;
    font-size: 11px;
    font-weight: 700;
}

.notification-read-status.unread {
    color: #2563eb;
}

.notification-read-status.read {
    color: #64748B;
}

.notification-status-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: currentColor;
}

.notification-message {
    margin: 11px 0 0;
    color: #64748b;
    font-size: 11px;
    line-height: 1.8;
}


/* =========================================================
   META
========================================================= */

.notification-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 11px;
}

.notification-type {
    display: inline-flex;
    align-items: center;
    padding: 5px 8px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
}

.notification-type.new {
    background: #edf4ff;
    color: #2563eb;
}

.notification-type.status {
    background: #ecfdf5;
    color: #059669;
}

.notification-type.info {
    background: #f1f5f9;
    color: #64748b;
}


/* =========================================================
   ACTIONS
========================================================= */

.notification-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid #edf1f5;
}

.notification-action-primary {
    min-height: 31px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 0 10px;
    border-radius: 8px;
    background:
        var(--ds-gradient);
    color: white;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    box-shadow:
        0 5px 14px rgba(37,99,235,.13);
    transition:
        transform .18s ease,
        box-shadow .18s ease;
}

.notification-action-primary:hover {
    transform: translateY(-1px);
    box-shadow:
        0 8px 18px rgba(37,99,235,.20);
}

.notification-action-primary svg {
    width: 12px;
    height: 12px;
}

.notification-action-secondary {
    min-height: 31px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 10px;
    border: 1px solid #dbe7fa;
    border-radius: 8px;
    background: white;
    color: #2563eb;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition:
        background .18s ease,
        border-color .18s ease;
}

.notification-action-secondary:hover {
    background: #eff6ff;
    border-color: #bfdbfe;
}


/* =========================================================
   FOOTER
========================================================= */

.notification-footer {
    margin-top: 27px;
    color: #64748B;
    font-size: 11px;
    text-align: center;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .notification-summary {
        grid-template-columns: 1fr;
    }

}

@media (max-width: 700px) {

    .notification-page {
        padding: 22px 15px 45px;
    }

    .notification-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .notification-header-action,
    .read-all-form,
    .read-all-button,
    .all-read {
        width: 100%;
    }

    .notification-status {
        align-items: flex-start;
        flex-direction: column;
    }

    .notification-top {
        align-items: flex-start;
        flex-direction: column;
        gap: 4px;
    }

    .notification-date {
        order: 2;
    }

}

@media (max-width: 520px) {

    .notification-title {
        font-size: 12px;
    }

    .notification-card {
        padding: 15px;
    }

    .notification-main {
        gap: 10px;
    }

    .notification-icon {
        width: 37px;
        height: 37px;
    }

}

</style>


<div class="notification-page">

    <div class="notification-container">

        @include('partials.panel-banner', [
            'kicker' => 'Pusat Notifikasi',
            'judul' => $unreadCount > 0 ? 'Ada ' . $unreadCount . ' pemberitahuan baru 🔔' : 'Semua notifikasi sudah dibaca ✨',
            'deskripsi' => 'Pendaftaran baru dan perubahan status peserta. Klik sebuah notifikasi untuk membaca pesannya secara lengkap.',
            'aksi' => $unreadCount > 0
                ? [['label' => 'Tandai Semua Sudah Dibaca', 'form' => route('admin.notifikasi.read.all'), 'method' => 'PUT', 'utama' => true, 'ikon' => 'cek']]
                : [],
        ])


        {{-- =====================================================
             HEADER
        ====================================================== --}}

        <header class="notification-header">

            <div>

                <div class="notification-eyebrow">

                    <span class="notification-eyebrow-dot"></span>

                    Pusat Informasi

                </div>


                <h1 class="notification-title">
                    Notifikasi Admin
                </h1>


                <p class="notification-subtitle">

                    Pantau aktivitas terbaru mengenai
                    pendaftaran dan status peserta magang
                    dari satu tempat.

                </p>

            </div>


            <div class="notification-header-action">

                @if($unreadCount > 0)

                    <form
                        action="{{ route('admin.notifikasi.read.all') }}"
                        method="POST"
                        class="read-all-form"
                    >

                        @csrf

                        @method('PUT')

                        <button
                            type="submit"
                            class="read-all-button"
                        >

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="m5 12 4 4L19 6"/>
                            </svg>

                            Tandai Semua Sudah Dibaca

                        </button>

                    </form>

                @else

                    <div class="all-read">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="m5 12 4 4L19 6"/>
                        </svg>

                        Semua sudah dibaca

                    </div>

                @endif

            </div>

        </header>



        {{-- =====================================================
             SUMMARY
        ====================================================== --}}

        @php

            $totalNotifications =
                $notifications->count();

            $readNotifications =
                $notifications
                    ->filter(
                        fn ($notification) =>
                            !$notification->isUnread()
                    )
                    ->count();

        @endphp


        <section class="notification-summary">


            {{-- UNREAD --}}

            <div
                class="notification-summary-card"
                style="
                    --summary-color:#2563eb;
                    --summary-soft:#edf4ff;
                "
            >

                <div class="notification-summary-top">

                    <div class="notification-summary-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path
                                d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"
                            />
                            <path d="M10 21h4"/>
                        </svg>

                    </div>


                    <span class="notification-summary-badge">
                        Aktif
                    </span>

                </div>


                <div class="notification-summary-label">
                    Belum Dibaca
                </div>


                <div class="notification-summary-number blue">
                    {{ $unreadCount }}
                </div>

            </div>



            {{-- TOTAL --}}

            <div
                class="notification-summary-card"
                style="
                    --summary-color:#0F3D7A;
                    --summary-soft:#EFF6FF;
                "
            >

                <div class="notification-summary-top">

                    <div class="notification-summary-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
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


                    <span class="notification-summary-badge">
                        Total
                    </span>

                </div>


                <div class="notification-summary-label">
                    Semua Notifikasi
                </div>


                <div class="notification-summary-number">
                    {{ $totalNotifications }}
                </div>

            </div>



            {{-- READ --}}

            <div
                class="notification-summary-card"
                style="
                    --summary-color:#059669;
                    --summary-soft:#ecfdf5;
                "
            >

                <div class="notification-summary-top">

                    <div class="notification-summary-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.1"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="m5 12 4 4L19 6"/>
                        </svg>

                    </div>


                    <span class="notification-summary-badge">
                        Selesai
                    </span>

                </div>


                <div class="notification-summary-label">
                    Sudah Dibaca
                </div>


                <div class="notification-summary-number">
                    {{ $readNotifications }}
                </div>

            </div>


        </section>



        {{-- =====================================================
             STATUS
        ====================================================== --}}

        <div class="notification-status">

            <div class="notification-status-main">

                <div class="notification-status-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path
                            d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"
                        />
                        <path d="M10 21h4"/>
                    </svg>

                </div>


                <div>

                    <div class="notification-status-title">
                        Status Notifikasi
                    </div>


                    <div class="notification-status-text">
                        Jumlah notifikasi yang belum dibaca
                    </div>

                </div>

            </div>


            <div class="notification-unread">
                {{ $unreadCount }}
            </div>

        </div>



        {{-- =====================================================
             SUCCESS
        ====================================================== --}}

        @if(session('success'))

            <div class="notification-alert notification-alert-success">

                <div class="notification-alert-icon">

                    <svg
                        width="15"
                        height="15"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.4"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="m5 12 4 4L19 6"/>
                    </svg>

                </div>


                <div>

                    <div class="notification-alert-title">
                        Berhasil
                    </div>


                    {{ session('success') }}

                </div>

            </div>

        @endif



        {{-- =====================================================
             ERROR
        ====================================================== --}}

        @if($errors->any())

            <div class="notification-alert notification-alert-error">

                <div class="notification-alert-icon">

                    <svg
                        width="15"
                        height="15"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v4"/>
                        <path d="M12 16h.01"/>
                    </svg>

                </div>


                <div>

                    <div class="notification-alert-title">
                        Terjadi Kesalahan
                    </div>


                    @foreach($errors->all() as $error)

                        <div>
                            {{ $error }}
                        </div>

                    @endforeach

                </div>

            </div>

        @endif



        {{-- =====================================================
             EMPTY
        ====================================================== --}}

        @if($notifications->isEmpty())


            <section class="notification-empty">

                <div class="notification-empty-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path
                            d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"
                        />
                        <path d="M10 21h4"/>
                    </svg>

                </div>


                <h2 class="notification-empty-title">
                    Belum Ada Notifikasi
                </h2>


                <p class="notification-empty-text">

                    Notifikasi mengenai pendaftaran magang
                    dan aktivitas sistem akan muncul di sini.

                </p>

            </section>


        @else


            {{-- =================================================
                 LIST
            ================================================== --}}

            <section class="notification-list">


                @foreach($notifications as $notification)


                    @php

                        $isUnread =
                            $notification->isUnread();

                        $isPendaftaranBaru =
                            $notification->type
                            === 'pendaftaran_baru';

                        $isPendaftaranStatus =
                            $notification->type
                            === 'pendaftaran_status';

                    @endphp



                    <article
                        class="
                            notification-card
                            {{ $isUnread ? 'unread' : '' }}
                        "
                        data-read-url="{{ route('admin.notifikasi.read', $notification->id) }}"
                        aria-expanded="false"
                    >



                        <div class="notification-main">


                            {{-- ICON --}}

                            <div
                                class="
                                    notification-icon
                                    {{
                                        $isPendaftaranBaru
                                            ? 'new'
                                            : (
                                                $isPendaftaranStatus
                                                    ? 'status'
                                                    : 'info'
                                            )
                                    }}
                                "
                            >

                                @if($isPendaftaranBaru)

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <rect
                                            x="5"
                                            y="3"
                                            width="14"
                                            height="18"
                                            rx="2"
                                        />
                                        <path d="M9 8h6"/>
                                        <path d="M9 12h6"/>
                                        <path d="M9 16h3"/>
                                    </svg>


                                @elseif($isPendaftaranStatus)

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <circle
                                            cx="12"
                                            cy="12"
                                            r="8"
                                        />
                                        <path d="m8.5 12 2.2 2.2 4.8-5"/>
                                    </svg>


                                @else

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <circle
                                            cx="12"
                                            cy="12"
                                            r="8.5"
                                        />
                                        <path d="M12 8v4"/>
                                        <path d="M12 16h.01"/>
                                    </svg>

                                @endif

                            </div>



                            {{-- BODY --}}

                            <div class="notification-body">


                                {{-- TOP --}}

                                <div class="notification-top">

                                    <div>

                                        <h2 class="notification-title">
                                            {{ $notification->title }}
                                        </h2>


                                        @if($isUnread)

                                            <div
                                                class="
                                                    notification-read-status
                                                    unread
                                                "
                                            >

                                                <span
                                                    class="
                                                        notification-status-dot
                                                    "
                                                ></span>

                                                Belum dibaca

                                            </div>

                                        @else

                                            <div
                                                class="
                                                    notification-read-status
                                                    read
                                                "
                                            >

                                                <span
                                                    class="
                                                        notification-status-dot
                                                    "
                                                ></span>

                                                Sudah dibaca

                                            </div>

                                        @endif

                                    </div>


                                    <div class="notification-date">

                                        {{
                                            $notification
                                                ->created_at
                                                ?->locale('id')->translatedFormat(
                                                    'd M Y, H:i'
                                                )
                                        }}

                                    </div>

                                </div>



                                {{-- MESSAGE --}}

                                <p class="notification-message">

                                    {{ $notification->message }}

                                </p>



                                {{-- TYPE --}}

                                <div class="notification-meta">

                                    @if($isPendaftaranBaru)

                                        <span
                                            class="
                                                notification-type
                                                new
                                            "
                                        >
                                            Pendaftaran Baru
                                        </span>


                                    @elseif($isPendaftaranStatus)

                                        <span
                                            class="
                                                notification-type
                                                status
                                            "
                                        >
                                            Status Pendaftaran
                                        </span>


                                    @else

                                        <span
                                            class="
                                                notification-type
                                                info
                                            "
                                        >
                                            Informasi
                                        </span>

                                    @endif

                                </div>



                                {{-- ACTIONS --}}

                                <div class="notification-actions">


                                    {{-- DETAIL PENDAFTARAN --}}

                                    @if(
                                        $notification->related_type
                                        === \App\Models\Pendaftaran::class
                                        &&
                                        $notification->related_id
                                    )

                                        <a
                                            href="{{
                                                route('admin.notifikasi.buka', $notification)
                                            }}"
                                            class="
                                                notification-action-primary
                                            "
                                        >

                                            Lihat Pendaftaran

                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                            >
                                                <path d="M5 12h14"/>
                                                <path d="m13 6 6 6-6 6"/>
                                            </svg>

                                        </a>

                                    @endif



                                    {{-- MARK AS READ --}}

                                    @if($isUnread)

                                        <form
                                            action="{{
                                                route(
                                                    'admin.notifikasi.read',
                                                    $notification
                                                )
                                            }}"
                                            method="POST"
                                            style="margin:0;"
                                        >

                                            @csrf

                                            @method('PUT')


                                            <button
                                                type="submit"
                                                class="
                                                    notification-action-secondary
                                                "
                                            >

                                                Tandai Sudah Dibaca

                                            </button>

                                        </form>

                                    @endif


                                </div>


                            </div>

                        </div>


                                            {{-- tampil setelah kartu dibuka --}}
                        <a href="{{ route('admin.notifikasi.buka', $notification) }}"
                           class="notif-open-link"
                           aria-label="Buka halaman terkait: {{ $notification->title }}">Buka halaman terkait →</a>

                    </article>


                @endforeach


            </section>


        @endif

    </div>

</div>

@endsection