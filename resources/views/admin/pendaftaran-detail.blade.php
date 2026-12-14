@extends('layouts.admin')

@section('title', 'Detail Pendaftaran')

@section('page-title', 'Detail Pendaftaran')

@section('content')

@php
    $statusLabel = match ($pendaftaran->status) {
        'verifikasi' => 'Menunggu Verifikasi',
        'perlu_perbaikan' => 'Perlu Perbaikan',
        'diterima' => 'Sedang Magang',
        'selesai' => 'Selesai Magang',
        'ditolak' => 'Ditolak',
        default => 'Tidak Diketahui',
    };

    $documentExtension = $pendaftaran->surat_pengantar
        ? strtoupper(pathinfo($pendaftaran->surat_pengantar, PATHINFO_EXTENSION))
        : null;
@endphp

<style>

/* =========================================================
   DETAIL PENDAFTARAN
   Hanya perbaikan tampilan — backend & alur tidak diubah
========================================================= */

.detail-page {
    min-height: calc(100vh - 76px);
    padding: 26px 32px 42px;
    background:
        linear-gradient(
            180deg,
            #f8fafc 0%,
            #f4f7fb 100%
        );
}

.detail-container {
    width: 100%;
    max-width: 1380px;
    margin: 0 auto;
}

/* =========================================================
   TOP BAR
========================================================= */

.detail-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 16px;
}

.detail-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 14px;
    border: 1px solid #dbe3ee;
    border-radius: 10px;
    background: #ffffff;
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
    transition: .2s ease;
}

.detail-back:hover {
    border-color: #bfd3f5;
    background: #f5f9ff;
    color: #2563eb;
    transform: translateY(-1px);
}

.detail-label {
    color: #2563eb;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .08em;
    text-transform: uppercase;
}

/* =========================================================
   HERO
========================================================= */

.detail-hero {
    position: relative;
    overflow: hidden;
    margin-bottom: 16px;
    padding: 28px 30px;
    border: 1px solid #d8e5f4;
    border-radius: 18px;
    background:
        radial-gradient(
            circle at 92% 10%,
            rgba(59, 130, 246, .13),
            transparent 26%
        ),
        linear-gradient(
            135deg,
            #ffffff 0%,
            #f6f9ff 55%,
            #edf4ff 100%
        );
    box-shadow:
        0 8px 28px rgba(15, 23, 42, .045);
}

.detail-hero::before {
    content: "";
    position: absolute;
    right: -90px;
    bottom: -135px;
    width: 310px;
    height: 310px;
    border-radius: 50%;
    background: rgba(37, 99, 235, .045);
}

.detail-hero::after {
    content: "";
    position: absolute;
    right: 120px;
    top: -120px;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(96, 165, 250, .04);
}

.detail-hero-content {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
}

.detail-hero-eyebrow {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 9px;
    color: #3b82f6;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .12em;
    text-transform: uppercase;
}

.detail-hero-eyebrow::before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #3b82f6;
    box-shadow: 0 0 0 5px rgba(59, 130, 246, .08);
}

.detail-hero-title {
    margin: 0;
    color: #1e293b;
    font-size: clamp(25px, 2.5vw, 32px);
    font-weight: 900;
    line-height: 1.18;
    letter-spacing: -.035em;
}

.detail-hero-text {
    max-width: 680px;
    margin: 9px 0 0;
    color: #64748b;
    font-size: 13px;
    line-height: 1.75;
}

.detail-hero-id {
    flex-shrink: 0;
    min-width: 132px;
    padding: 14px 17px;
    border: 1px solid #dce8f8;
    border-radius: 14px;
    background: rgba(255, 255, 255, .78);
    box-shadow:
        0 8px 20px rgba(37, 99, 235, .06);
}

.detail-hero-id-label {
    color: #94a3b8;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .06em;
    text-transform: uppercase;
}

.detail-hero-id-number {
    margin-top: 5px;
    color: #1e3a8a;
    font-size: 20px;
    font-weight: 900;
}

/* =========================================================
   ALERT
========================================================= */

.detail-alert {
    margin-bottom: 15px;
    padding: 13px 16px;
    border-radius: 12px;
    font-size: 12px;
    line-height: 1.65;
}

.detail-alert-success {
    border: 1px solid #bbf7d0;
    background: #f0fdf4;
    color: #166534;
}

.detail-alert-error {
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #991b1b;
}

.detail-alert-validation {
    border: 1px solid #fde68a;
    background: #fffbeb;
    color: #92400e;
}

.detail-alert-validation ul {
    margin: 8px 0 0 18px;
    padding: 0;
}

/* =========================================================
   STATUS
========================================================= */

.detail-status-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 18px;
    padding: 17px 20px;
    border: 1px solid #dfe7f0;
    border-radius: 16px;
    background: #ffffff;
    box-shadow:
        0 5px 18px rgba(15, 23, 42, .035);
}

.detail-status-main {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}

.detail-status-icon {
    flex-shrink: 0;
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    font-size: 18px;
    font-weight: 800;
}

.detail-status-icon.waiting {
    background: #fffbeb;
    color: #d97706;
}

.detail-status-icon.revision {
    background: #fff7ed;
    color: #ea580c;
}

.detail-status-icon.accepted {
    background: #ecfdf5;
    color: #059669;
}

.detail-status-icon.completed {
    background: #eef2ff;
    color: #4f46e5;
}

.detail-status-icon.rejected {
    background: #fef2f2;
    color: #dc2626;
}

.detail-status-label {
    color: #94a3b8;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .06em;
    text-transform: uppercase;
}

.detail-status-title {
    margin-top: 3px;
    color: #243247;
    font-size: 16px;
    font-weight: 850;
}

.detail-status-description {
    margin-top: 4px;
    color: #64748b;
    font-size: 12px;
    line-height: 1.6;
}

.detail-status-pill {
    flex-shrink: 0;
    padding: 7px 12px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.detail-status-pill.waiting {
    background: #fff8e6;
    color: #b45309;
}

.detail-status-pill.revision {
    background: #fff7ed;
    color: #c2410c;
}

.detail-status-pill.accepted {
    background: #ecfdf5;
    color: #047857;
}

.detail-status-pill.completed {
    background: #eef2ff;
    color: #4338ca;
}

.detail-status-pill.rejected {
    background: #fef2f2;
    color: #b91c1c;
}

/* =========================================================
   CONTENT GRID
========================================================= */

.detail-content-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.65fr) minmax(340px, .85fr);
    gap: 18px;
    align-items: start;
}

/* =========================================================
   CARD
========================================================= */

.detail-card {
    overflow: hidden;
    margin-bottom: 18px;
    border: 1px solid #dfe7f0;
    border-radius: 16px;
    background: #ffffff;
    box-shadow:
        0 5px 18px rgba(15, 23, 42, .03);
}

.detail-card-header {
    padding: 15px 18px;
    border-bottom: 1px solid #edf1f5;
    background:
        linear-gradient(
            180deg,
            #ffffff,
            #fbfcfe
        );
}

.detail-card-title {
    margin: 0;
    color: #26364f;
    font-size: 14px;
    font-weight: 850;
}

.detail-card-subtitle {
    margin: 4px 0 0;
    color: #94a3b8;
    font-size: 11px;
    line-height: 1.6;
}

.detail-card-body {
    padding: 17px 18px;
}

/* =========================================================
   DATA PESERTA
========================================================= */

.detail-data-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 11px;
}

.detail-data-item {
    min-width: 0;
    padding: 11px 13px;
    border: 1px solid #e8edf3;
    border-radius: 11px;
    background: #fafbfd;
    transition: .2s ease;
}

.detail-data-item:hover {
    border-color: #d6e3f4;
    background: #fcfdff;
}

.detail-data-label {
    color: #98a2b3;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .055em;
    text-transform: uppercase;
}

.detail-data-value {
    margin-top: 5px;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.55;
    word-break: break-word;
}

/* =========================================================
   DIVISI
========================================================= */

.detail-note {
    padding: 14px;
    border: 1px solid #e7edf4;
    border-radius: 12px;
    background: #f8fafc;
}

.detail-note .detail-data-value {
    margin-top: 0;
    color: #26364f;
    font-size: 13px;
    font-weight: 850;
}

.detail-note-text {
    margin-top: 7px;
    color: #64748b;
    font-size: 12px;
    line-height: 1.75;
    white-space: pre-line;
}

/* =========================================================
   DOCUMENT
========================================================= */

.detail-document {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 14px;
    border: 1px solid #e1e8f0;
    border-radius: 13px;
    background: #fafcff;
}

.detail-document-icon {
    flex-shrink: 0;
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: #fef2f2;
    color: #dc2626;
    font-size: 10px;
    font-weight: 900;
}

.detail-document-info {
    flex: 1;
    min-width: 0;
}

.detail-document-title {
    color: #334155;
    font-size: 12px;
    font-weight: 850;
}

.detail-document-description {
    margin-top: 4px;
    color: #94a3b8;
    font-size: 10px;
}

.detail-document-link {
    flex-shrink: 0;
    min-height: 37px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 13px;
    border: 1px solid #d7e5f8;
    border-radius: 9px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    transition: .2s ease;
}

.detail-document-link:hover {
    border-color: #bfdbfe;
    background: #dbeafe;
}

/* =========================================================
   VERIFIKASI
========================================================= */

.detail-verification,
.detail-completed {
    margin-bottom: 18px;
    padding: 20px;
    border: 1px solid #dfe7f0;
    border-radius: 16px;
    background: #ffffff;
    box-shadow:
        0 5px 18px rgba(15, 23, 42, .03);
}

.detail-verification {
    border-color: #cfe0ff;
    background:
        linear-gradient(
            180deg,
            #f4f8ff 0%,
            #ffffff 72%
        );
}

.detail-verification-title,
.detail-completed-title {
    margin: 0;
    color: #26364f;
    font-size: 16px;
    font-weight: 900;
}

.detail-verification-description,
.detail-completed-text {
    margin: 7px 0 0;
    color: #64748b;
    font-size: 12px;
    line-height: 1.75;
}

.detail-form-group {
    margin-top: 17px;
}

.detail-form-label {
    display: block;
    margin-bottom: 8px;
    color: #334155;
    font-size: 12px;
    font-weight: 800;
}

.detail-form-select,
.detail-form-textarea {
    width: 100%;
    border: 1px solid #cfd9e5;
    border-radius: 10px;
    background: #ffffff;
    color: #334155;
    font-family: inherit;
    font-size: 12px;
    transition:
        border-color .2s ease,
        box-shadow .2s ease;
}

.detail-form-select {
    height: 43px;
    padding: 0 12px;
}

.detail-form-textarea {
    min-height: 120px;
    padding: 12px;
    line-height: 1.65;
    resize: vertical;
}

.detail-form-select:focus,
.detail-form-textarea:focus {
    outline: none;
    border-color: #60a5fa;
    box-shadow:
        0 0 0 3px rgba(59, 130, 246, .10);
}

.detail-form-hint {
    margin-top: 6px;
    color: #94a3b8;
    font-size: 10px;
    line-height: 1.6;
}

.detail-required {
    color: #dc2626;
}

.detail-required-note {
    display: none;
    margin-top: 9px;
    padding: 10px 11px;
    border: 1px solid #fed7aa;
    border-radius: 9px;
    background: #fff7ed;
    color: #c2410c;
    font-size: 11px;
}

.detail-required-note.show {
    display: block;
}

/* =========================================================
   BUTTON
========================================================= */

.detail-submit {
    width: 100%;
    min-height: 44px;
    margin-top: 17px;
    border: 0;
    border-radius: 10px;
    background:
        linear-gradient(
            135deg,
            #2563eb,
            #4f46e5
        );
    color: #ffffff;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    box-shadow:
        0 8px 18px rgba(37, 99, 235, .15);
    transition:
        transform .2s ease,
        box-shadow .2s ease,
        opacity .2s ease;
}

.detail-submit:hover {
    opacity: .96;
    transform: translateY(-1px);
    box-shadow:
        0 11px 22px rgba(37, 99, 235, .20);
}

.detail-submit.finish {
    background:
        linear-gradient(
            135deg,
            #059669,
            #10b981
        );
    box-shadow:
        0 8px 18px rgba(5, 150, 105, .14);
}

.detail-submit.finish:hover {
    box-shadow:
        0 11px 22px rgba(5, 150, 105, .20);
}

/* =========================================================
   FOOTER
========================================================= */

.detail-footer {
    margin-top: 26px;
    text-align: center;
    color: #94a3b8;
    font-size: 10px;
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1100px) {

    .detail-page {
        padding: 24px 22px 36px;
    }

    .detail-content-grid {
        grid-template-columns: minmax(0, 1fr) minmax(300px, .8fr);
    }

}

@media (max-width: 900px) {

    .detail-content-grid {
        grid-template-columns: 1fr;
    }

    aside {
        width: 100%;
    }

}

@media (max-width: 700px) {

    .detail-page {
        padding: 18px 14px 32px;
    }

    .detail-topbar {
        align-items: flex-start;
    }

    .detail-label {
        display: none;
    }

    .detail-hero {
        padding: 22px 19px;
        border-radius: 15px;
    }

    .detail-hero-content {
        align-items: flex-start;
        flex-direction: column;
    }

    .detail-hero-id {
        width: 100%;
    }

    .detail-status-card {
        align-items: flex-start;
        flex-direction: column;
    }

    .detail-status-pill {
        align-self: flex-start;
    }

    .detail-data-grid {
        grid-template-columns: 1fr;
    }

    .detail-card,
    .detail-verification,
    .detail-completed {
        border-radius: 14px;
    }

    .detail-card-header,
    .detail-card-body {
        padding: 15px;
    }

    .detail-document {
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .detail-document-info {
        min-width: calc(100% - 58px);
    }

    .detail-document-link {
        width: 100%;
    }

}

/* =========================================================
   PERBAIKAN INFORMASI RIWAYAT
========================================================= */

.detail-content-grid {
    align-items: start;
}

.detail-content-grid aside {
    align-self: start;
}

.detail-history-card {
    margin-bottom: 0;
}

.detail-history-card .detail-card-body {
    padding: 14px;
}

.detail-history {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.detail-history-item {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 12px;
    border: 1px solid #e7edf5;
    border-radius: 11px;
    background: #fafcff;
}

.detail-history-icon {
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #edf4ff;
    color: #2563eb;
    font-size: 15px;
}

.detail-history-content {
    flex: 1;
    min-width: 0;
}

.detail-history-title {
    margin-bottom: 4px;
    color: #334155;
    font-size: 12px;
    font-weight: 800;
}

.detail-history-text {
    color: #64748b;
    font-size: 11px;
    line-height: 1.7;
}

.detail-history-text strong {
    color: #334155;
    font-weight: 800;
}

.detail-history-id {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 11px 13px;
    border: 1px solid #dbeafe;
    border-radius: 10px;
    background: linear-gradient(
        135deg,
        #f8fbff,
        #eef5ff
    );
}

.detail-history-id span {
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
}

.detail-history-id strong {
    color: #2563eb;
    font-size: 13px;
    font-weight: 900;
}


/* =========================================================
   FOOTER DETAIL
========================================================= */

.detail-footer {
    margin-top: 28px;
    padding: 16px 0 4px;
    text-align: center;
    color: #94a3b8;
    font-size: 11px;
}

</style>


<div class="detail-page">

    <div class="detail-container">

        {{-- TOP BAR --}}
        <div class="detail-topbar">

            <a
                href="{{ route('admin.pendaftaran') }}"
                class="detail-back"
            >
                ← Kembali ke Pendaftaran
            </a>

            <span class="detail-label">
                Detail Pendaftaran
            </span>

        </div>


        {{-- HERO --}}
        <section class="detail-hero">

            <div class="detail-hero-content">

                <div>

                    <div class="detail-hero-eyebrow">
                        Portal Magang Diskominfo
                    </div>

                    <h1 class="detail-hero-title">
                        Detail Pendaftaran Magang
                    </h1>

                    <p class="detail-hero-text">
                        Tinjau informasi peserta, dokumen, dan
                        tentukan keputusan pendaftaran.
                    </p>

                </div>

                <div class="detail-hero-id">

                    <div class="detail-hero-id-label">
                        ID Pendaftaran
                    </div>

                    <div class="detail-hero-id-number">
                        #{{ $pendaftaran->id }}
                    </div>

                </div>

            </div>

        </section>


        {{-- ALERT --}}
        @if(session('success'))

            <div class="detail-alert detail-alert-success">
                {{ session('success') }}
            </div>

        @endif


        @if(session('error'))

            <div class="detail-alert detail-alert-error">
                {{ session('error') }}
            </div>

        @endif


        @if($errors->any())

            <div class="detail-alert detail-alert-validation">

                <strong>Terjadi kesalahan:</strong>

                <ul>

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- STATUS --}}
        <section class="detail-status-card">

            <div class="detail-status-main">

                @if($pendaftaran->status === 'verifikasi')

                    <div class="detail-status-icon waiting">
                        ⏳
                    </div>

                    <div>

                        <div class="detail-status-label">
                            Status Pendaftaran
                        </div>

                        <div class="detail-status-title">
                            Menunggu Verifikasi
                        </div>

                        <div class="detail-status-description">
                            Pendaftaran sedang diperiksa oleh admin.
                        </div>

                    </div>

                @elseif($pendaftaran->status === 'perlu_perbaikan')

                    <div class="detail-status-icon revision">
                        ↻
                    </div>

                    <div>

                        <div class="detail-status-label">
                            Status Dokumen
                        </div>

                        <div class="detail-status-title">
                            Perlu Perbaikan
                        </div>

                        <div class="detail-status-description">
                            Dokumen telah dikembalikan kepada peserta untuk diperbaiki dan dikirim ulang.
                        </div>

                    </div>

                @elseif($pendaftaran->status === 'diterima')

                    <div class="detail-status-icon accepted">
                        ✓
                    </div>

                    <div>

                        <div class="detail-status-label">
                            Status Magang
                        </div>

                        <div class="detail-status-title">
                            Sedang Magang
                        </div>

                        <div class="detail-status-description">
                            Peserta telah diterima dan sedang menjalani kegiatan magang.
                        </div>

                    </div>

                @elseif($pendaftaran->status === 'selesai')

                    <div class="detail-status-icon completed">
                        ✓
                    </div>

                    <div>

                        <div class="detail-status-label">
                            Status Magang
                        </div>

                        <div class="detail-status-title">
                            Selesai Magang
                        </div>

                        <div class="detail-status-description">
                            Peserta telah menyelesaikan seluruh kegiatan magang.
                        </div>

                    </div>

                @elseif($pendaftaran->status === 'ditolak')

                    <div class="detail-status-icon rejected">
                        ✕
                    </div>

                    <div>

                        <div class="detail-status-label">
                            Status Pendaftaran
                        </div>

                        <div class="detail-status-title">
                            Ditolak
                        </div>

                        <div class="detail-status-description">
                            Pendaftaran telah ditolak.
                        </div>

                    </div>

                @endif

            </div>


            <span
                class="detail-status-pill
                @if($pendaftaran->status === 'verifikasi') waiting
                @elseif($pendaftaran->status === 'perlu_perbaikan') revision
                @elseif($pendaftaran->status === 'diterima') accepted
                @elseif($pendaftaran->status === 'selesai') completed
                @elseif($pendaftaran->status === 'ditolak') rejected
                @endif"
            >
                {{ $statusLabel }}
            </span>

        </section>


        {{-- CONTENT --}}
        <div class="detail-content-grid">


            {{-- LEFT --}}
            <div>


                {{-- DATA PESERTA --}}
                <section class="detail-card">

                    <div class="detail-card-header">

                        <h2 class="detail-card-title">
                            Data Peserta
                        </h2>

                        <p class="detail-card-subtitle">
                            Informasi peserta yang mengajukan pendaftaran.
                        </p>

                    </div>

                    <div class="detail-card-body">

                        <div class="detail-data-grid">

                            <div class="detail-data-item">

                                <div class="detail-data-label">
                                    Nama Lengkap
                                </div>

                                <div class="detail-data-value">
                                    {{ $pendaftaran->user?->name ?? '-' }}
                                </div>

                            </div>


                            <div class="detail-data-item">

                                <div class="detail-data-label">
                                    Email
                                </div>

                                <div class="detail-data-value">
                                    {{ $pendaftaran->user?->email ?? '-' }}
                                </div>

                            </div>


                            <div class="detail-data-item">

                                <div class="detail-data-label">
                                    Jenis Peserta
                                </div>

                                <div class="detail-data-value">

                                    @if($pendaftaran->user?->jenis_peserta === 'mahasiswa')
                                        Mahasiswa
                                    @elseif($pendaftaran->user?->jenis_peserta === 'siswa_smk')
                                        Siswa SMK
                                    @else
                                        -
                                    @endif

                                </div>

                            </div>


                            <div class="detail-data-item">

                                <div class="detail-data-label">
                                    Nomor HP
                                </div>

                                <div class="detail-data-value">
                                    {{ $pendaftaran->no_hp ?? '-' }}
                                </div>

                            </div>


                            @if($pendaftaran->user?->jenis_peserta === 'siswa_smk')

                                <div class="detail-data-item">

                                    <div class="detail-data-label">
                                        NISN
                                    </div>

                                    <div class="detail-data-value">
                                        {{ $pendaftaran->nisn ?? '-' }}
                                    </div>

                                </div>

                                <div class="detail-data-item">

                                    <div class="detail-data-label">
                                        Kelas
                                    </div>

                                    <div class="detail-data-value">
                                        {{ $pendaftaran->kelas ?? '-' }}
                                    </div>

                                </div>

                            @else

                                <div class="detail-data-item">

                                    <div class="detail-data-label">
                                        NIM
                                    </div>

                                    <div class="detail-data-value">
                                        {{ $pendaftaran->nim ?? '-' }}
                                    </div>

                                </div>

                                <div class="detail-data-item">

                                    <div class="detail-data-label">
                                        Semester
                                    </div>

                                    <div class="detail-data-value">
                                        {{ $pendaftaran->semester ?? '-' }}
                                    </div>

                                </div>

                            @endif

                        </div>

                    </div>

                </section>


                {{-- DIVISI --}}
                <section class="detail-card">

                    <div class="detail-card-header">

                        <h2 class="detail-card-title">
                            Divisi Magang
                        </h2>

                    </div>

                    <div class="detail-card-body">

                        <div class="detail-note">

                            <div class="detail-data-value">
                                {{ $pendaftaran->division?->name ?? '-' }}
                            </div>

                            @if($pendaftaran->division?->hero_description)

                                <div class="detail-note-text">
                                    {{ $pendaftaran->division->hero_description }}
                                </div>

                            @endif

                        </div>

                    </div>

                </section>


                {{-- SURAT PENGANTAR --}}
                <section class="detail-card">

                    <div class="detail-card-header">

                        <h2 class="detail-card-title">
                            Surat Pengantar
                        </h2>

                    </div>

                    <div class="detail-card-body">

                        @if($pendaftaran->surat_pengantar)

                            <div class="detail-document">

                                <div class="detail-document-icon">
                                    {{ $documentExtension ?? 'DOC' }}
                                </div>

                                <div class="detail-document-info">

                                    <div class="detail-document-title">
                                        Surat Pengantar Magang
                                    </div>

                                    <div class="detail-document-description">
                                        Format dokumen: {{ $documentExtension }}
                                    </div>

                                </div>

                                <a
                                    href="{{ asset('storage/' . $pendaftaran->surat_pengantar) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="detail-document-link"
                                >
                                    Buka Dokumen
                                </a>

                            </div>

                        @else

                            <div class="detail-note">

                                <div class="detail-note-text">
                                    Surat pengantar belum tersedia.
                                </div>

                            </div>

                        @endif

                    </div>

                </section>


                {{-- CATATAN ADMIN --}}
                <section class="detail-card">

                    <div class="detail-card-header">

                        <h2 class="detail-card-title">
                            Catatan Admin
                        </h2>

                    </div>

                    <div class="detail-card-body">

                        <div class="detail-note">

                            <div class="detail-note-text">

                                {{ $pendaftaran->catatan_admin ?: 'Belum ada catatan dari admin.' }}

                            </div>

                        </div>

                    </div>

                </section>

            </div>


            {{-- RIGHT --}}
            <aside>


                {{-- INFORMASI PENDAFTARAN --}}
                <section class="detail-card">

                    <div class="detail-card-header">

                        <h2 class="detail-card-title">
                            Informasi Pendaftaran
                        </h2>

                    </div>

                    <div class="detail-card-body">

                        <div
                            class="detail-data-grid"
                            style="grid-template-columns: 1fr;"
                        >

                            <div class="detail-data-item">

                                <div class="detail-data-label">
                                    ID Pendaftaran
                                </div>

                                <div class="detail-data-value">
                                    #{{ $pendaftaran->id }}
                                </div>

                            </div>


                            <div class="detail-data-item">

                                <div class="detail-data-label">
                                    Tanggal Pendaftaran
                                </div>

                                <div class="detail-data-value">
                                    {{ $pendaftaran->created_at?->format('d/m/Y H:i') ?? '-' }}
                                </div>

                            </div>


                            <div class="detail-data-item">

                                <div class="detail-data-label">
                                    Terakhir Diperbarui
                                </div>

                                <div class="detail-data-value">
                                    {{ $pendaftaran->updated_at?->format('d/m/Y H:i') ?? '-' }}
                                </div>

                            </div>


                            <div class="detail-data-item">

                                <div class="detail-data-label">
                                    Status
                                </div>

                                <div class="detail-data-value">
                                    {{ $statusLabel }}
                                </div>

                            </div>

                        </div>

                    </div>

                </section>


                {{-- VERIFIKASI --}}
                @if($pendaftaran->status === 'verifikasi')

                    <section class="detail-verification">

                        <h2 class="detail-verification-title">
                            Verifikasi Pendaftaran
                        </h2>

                        <p class="detail-verification-description">
                            Tentukan keputusan terhadap pendaftaran peserta.
                        </p>

                        <p class="detail-verification-description">
                            Jika dokumen belum lengkap atau terdapat kesalahan,
                            pilih <strong>Kembalikan untuk Perbaikan</strong>.
                            Peserta kemudian dapat mengunggah dokumen baru dan
                            mengirimkannya kembali untuk diverifikasi.
                        </p>


                        <form
                            id="verificationForm"
                            action="{{ route('admin.pendaftaran.status', $pendaftaran) }}"
                            method="POST"
                        >

                            @csrf
                            @method('PUT')


                            <div class="detail-form-group">

                                <label
                                    for="status"
                                    class="detail-form-label"
                                >
                                    Keputusan
                                </label>

                                <select
                                    name="status"
                                    id="status"
                                    required
                                    class="detail-form-select"
                                >

                                    <option value="">
                                        -- Pilih Keputusan --
                                    </option>

                                    <option
                                        value="perlu_perbaikan"
                                        @selected(old('status') === 'perlu_perbaikan')
                                    >
                                        Kembalikan untuk Perbaikan
                                    </option>

                                    <option
                                        value="diterima"
                                        @selected(old('status') === 'diterima')
                                    >
                                        Diterima
                                    </option>

                                    <option
                                        value="ditolak"
                                        @selected(old('status') === 'ditolak')
                                    >
                                        Ditolak
                                    </option>

                                </select>

                            </div>


                            <div class="detail-form-group">

                                <label
                                    for="catatan_admin"
                                    class="detail-form-label"
                                >
                                    Catatan Admin

                                    <span
                                        id="requiredIndicator"
                                        class="detail-required"
                                        style="display: none;"
                                    >
                                        *
                                    </span>

                                </label>

                                <textarea
                                    name="catatan_admin"
                                    id="catatan_admin"
                                    rows="5"
                                    maxlength="2000"
                                    class="detail-form-textarea"
                                    placeholder="Masukkan catatan atau informasi untuk peserta..."
                                >{{ old('catatan_admin') }}</textarea>

                                <div class="detail-form-hint">
                                    Catatan wajib diisi jika pendaftaran
                                    dikembalikan untuk perbaikan atau
                                    peserta dinyatakan diterima.
                                </div>

                                <div
                                    id="requiredNote"
                                    class="detail-required-note"
                                >
                                    Catatan admin wajib diisi untuk keputusan ini.
                                </div>

                            </div>


                            <button
                                type="submit"
                                class="detail-submit"
                            >
                                Simpan Keputusan
                            </button>

                        </form>

                    </section>


                {{-- PERLU PERBAIKAN --}}
                @elseif($pendaftaran->status === 'perlu_perbaikan')

                    <section class="detail-completed">

                        <h2 class="detail-completed-title">
                            Menunggu Perbaikan Peserta
                        </h2>

                        <p class="detail-completed-text">
                            Dokumen telah dikembalikan kepada peserta untuk diperbaiki.
                        </p>

                        @if($pendaftaran->catatan_admin)

                            <div class="detail-note">

                                <div class="detail-note-text">

                                    <strong>
                                        Catatan untuk peserta:
                                    </strong>

                                    <br>

                                    {{ $pendaftaran->catatan_admin }}

                                </div>

                            </div>

                        @endif

                        <p class="detail-completed-text">
                            Setelah peserta mengunggah ulang dokumen,
                            status pendaftaran akan kembali menjadi
                            <strong>Menunggu Verifikasi</strong>.
                        </p>

                    </section>


                {{-- SEDANG MAGANG --}}
                @elseif($pendaftaran->status === 'diterima')

                    <section class="detail-completed">

                        <h2 class="detail-completed-title">
                            Peserta Sedang Menjalani Magang
                        </h2>

                        <p class="detail-completed-text">
                            Peserta telah diterima dan sedang menjalani
                            kegiatan magang.
                        </p>

                        <p class="detail-completed-text">
                            Setelah seluruh kegiatan magang selesai,
                            admin dapat menandai status sebagai
                            <strong>Selesai Magang</strong>.
                        </p>


                        <form
                            action="{{ route('admin.pendaftaran.status', $pendaftaran) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah peserta telah menyelesaikan seluruh kegiatan magang?');"
                        >

                            @csrf
                            @method('PUT')

                            <input
                                type="hidden"
                                name="status"
                                value="selesai"
                            >

                            <button
                                type="submit"
                                class="detail-submit finish"
                            >
                                Tandai Magang Selesai
                            </button>

                        </form>

                    </section>


                {{-- SELESAI --}}
                @elseif($pendaftaran->status === 'selesai')

                    <section class="detail-completed">

                        <h2 class="detail-completed-title">
                            Magang Selesai
                        </h2>

                        <p class="detail-completed-text">
                            Peserta telah menyelesaikan seluruh kegiatan magang.
                        </p>

                        <p class="detail-completed-text">
                            Peserta dapat melakukan pendaftaran magang kembali
                            apabila ingin mengajukan program magang baru.
                        </p>

                    </section>


                {{-- DITOLAK --}}
                @elseif($pendaftaran->status === 'ditolak')

                    <section class="detail-completed">

                        <h2 class="detail-completed-title">
                            Pendaftaran Ditolak
                        </h2>

                        <p class="detail-completed-text">
                            Pendaftaran peserta telah ditolak.
                        </p>

                        <p class="detail-completed-text">
                            Peserta dapat mengajukan pendaftaran baru kembali.
                        </p>

                    </section>

                @endif


                {{-- RIWAYAT --}}

                <section class="detail-card detail-history-card">

                    <div class="detail-card-header">

                        <div>

                            <h2 class="detail-card-title">
                                Informasi Riwayat
                            </h2>

                            <p class="detail-card-subtitle">
                                Informasi penyimpanan riwayat pendaftaran peserta.
                            </p>

                        </div>

                    </div>

                    <div class="detail-card-body">

                        <div class="detail-history">

                            <div class="detail-history-item">

                                <div class="detail-history-icon">
                                    📋
                                </div>

                                <div class="detail-history-content">

                                    <div class="detail-history-title">
                                        Riwayat Pendaftaran Tersimpan
                                    </div>

                                    <div class="detail-history-text">
                                        Setiap pengajuan pendaftaran disimpan sebagai data
                                        tersendiri agar riwayat peserta tetap tercatat.
                                    </div>

                                </div>

                            </div>


                            <div class="detail-history-item">

                                <div class="detail-history-icon">
                                    ↻
                                </div>

                                <div class="detail-history-content">

                                    <div class="detail-history-title">
                                        Pendaftaran Berikutnya
                                    </div>

                                    <div class="detail-history-text">
                                        Jika peserta melakukan pendaftaran kembali setelah
                                        status sebelumnya <strong>Selesai Magang</strong>
                                        atau <strong>Ditolak</strong>, data sebelumnya
                                        tetap tersimpan sebagai riwayat.
                                    </div>

                                </div>

                            </div>


                            <div class="detail-history-id">

                                <span>ID Pendaftaran</span>

                                <strong>
                                    #{{ $pendaftaran->id }}
                                </strong>

                            </div>

                        </div>

                    </div>

                </section>

            </aside>

        </div>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const statusSelect =
        document.getElementById('status');

    const catatanAdmin =
        document.getElementById('catatan_admin');

    const requiredIndicator =
        document.getElementById('requiredIndicator');

    const requiredNote =
        document.getElementById('requiredNote');

    const verificationForm =
        document.getElementById('verificationForm');


    function updateCatatanRequirement() {

        if (!statusSelect || !catatanAdmin) {
            return;
        }

        const needsNote =
            [
                'diterima',
                'perlu_perbaikan'
            ].includes(statusSelect.value);


        catatanAdmin.required =
            needsNote;


        if (requiredIndicator) {

            requiredIndicator.style.display =
                needsNote
                    ? 'inline'
                    : 'none';

        }


        if (requiredNote) {

            requiredNote.classList.toggle(
                'show',
                needsNote
            );

        }

    }


    if (statusSelect) {

        statusSelect.addEventListener(
            'change',
            updateCatatanRequirement
        );

        updateCatatanRequirement();

    }


    if (verificationForm) {

        verificationForm.addEventListener(
            'submit',
            function (event) {

                const needsNote =
                    statusSelect &&
                    [
                        'diterima',
                        'perlu_perbaikan'
                    ].includes(
                        statusSelect.value
                    );


                if (
                    needsNote &&
                    catatanAdmin &&
                    !catatanAdmin.value.trim()
                ) {

                    event.preventDefault();

                    alert(
                        'Catatan admin wajib diisi ketika pendaftaran dikembalikan untuk perbaikan atau peserta dinyatakan diterima.'
                    );

                    catatanAdmin.focus();

                }

            }
        );

    }

});

</script>

@endsection