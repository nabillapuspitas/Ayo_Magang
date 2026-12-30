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
    font-size: 12px;
    font-weight: 700;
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
    display: none;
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
    display: none;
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
    font-size: 12px;
    font-weight: 700;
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
    font-weight: 700;
    line-height: 1.18;
    letter-spacing: -0.02em;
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
    color: #64748B;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
}

.detail-hero-id-number {
    margin-top: 5px;
    color: #1e3a8a;
    font-size: 20px;
    font-weight: 700;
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
    font-weight: 700;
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
    background: #EFF6FF;
    color: #0F3D7A;
}

.detail-status-icon.rejected {
    background: #fef2f2;
    color: #dc2626;
}

.detail-status-label {
    color: #64748B;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
}

.detail-status-title {
    margin-top: 3px;
    color: #243247;
    font-size: 16px;
    font-weight: 700;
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
    font-size: 12px;
    font-weight: 700;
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
    background: #EFF6FF;
    color: #0F3D7A;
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
    font-size: 16px;
    font-weight: 700;
}

.detail-card-subtitle {
    margin: 4px 0 0;
    color: #64748B;
    font-size: 13px;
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
    font-size: 12px;
    font-weight: 700;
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
    font-weight: 700;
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
    font-size: 12px;
    font-weight: 700;
}

.detail-document-info {
    flex: 1;
    min-width: 0;
}

.detail-document-title {
    color: #334155;
    font-size: 12px;
    font-weight: 700;
}

.detail-document-description {
    margin-top: 4px;
    color: #64748B;
    font-size: 12px;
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
    font-weight: 700;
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
    font-weight: 700;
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
    font-weight: 700;
}

.detail-form-select,
.detail-form-textarea {
    width: 100%;
    border: 1px solid #cfd9e5;
    border-radius: 10px;
    background: #ffffff;
    color: #334155;
    font-family: var(--ds-font);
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
    color: #64748B;
    font-size: 12px;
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
        var(--ds-gradient);
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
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
    color: #64748B;
    font-size: 12px;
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
    font-weight: 700;
}

.detail-history-text {
    color: #64748b;
    font-size: 11px;
    line-height: 1.7;
}

.detail-history-text strong {
    color: #334155;
    font-weight: 700;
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
    font-weight: 700;
}


/* =========================================================
   FOOTER DETAIL
========================================================= */

.detail-footer {
    margin-top: 28px;
    padding: 16px 0 4px;
    text-align: center;
    color: #64748B;
    font-size: 11px;
}


/* =========================================================
   PERBAIKAN: PENEMPATAN, DOKUMEN ADMIN, RIWAYAT STATUS
========================================================= */

.detail-placement-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 8px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
}

.detail-placement-badge.sistem { background: #eff6ff; color: #1d4ed8; }
.detail-placement-badge.sekretariat { background: #EFF6FF; color: #0F3D7A; }
.detail-placement-badge.menunggu { background: #fff7ed; color: #c2410c; }

.detail-alert-inline {
    margin-top: 12px;
    padding: 10px 12px;
    border: 1px solid #fed7aa;
    border-radius: 10px;
    background: #fff7ed;
    color: #9a3412;
    font-size: 11px;
    line-height: 1.6;
}

.detail-form-file {
    width: 100%;
    padding: 10px;
    border: 1px dashed #cbd5e1;
    border-radius: 10px;
    background: #f8fafc;
    color: #334155;
    font-family: var(--ds-font);
    font-size: 12px;
}

.detail-submit.secondary {
    background: #ffffff;
    color: #2563eb;
    border: 1px solid #bfdbfe;
    box-shadow: none;
}

.detail-file-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 12px;
    padding: 11px 12px;
    border: 1px solid #dcfce7;
    border-radius: 10px;
    background: #f0fdf4;
    color: #166534;
    font-size: 11px;
}

.detail-file-row a {
    color: #15803d;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
}

.detail-meta-line {
    margin-top: 8px;
    color: #64748b;
    font-size: 11px;
    line-height: 1.7;
}

.detail-timeline {
    position: relative;
    margin: 0;
    padding: 0 0 0 18px;
    list-style: none;
}

.detail-timeline::before {
    content: "";
    position: absolute;
    top: 6px;
    bottom: 6px;
    left: 5px;
    width: 2px;
    background: #e2e8f0;
}

.detail-timeline-item {
    position: relative;
    padding: 0 0 14px 10px;
}

.detail-timeline-item:last-child { padding-bottom: 0; }

.detail-timeline-item::before {
    content: "";
    position: absolute;
    top: 5px;
    left: -17px;
    width: 10px;
    height: 10px;
    border: 2px solid #ffffff;
    border-radius: 50%;
    background: #2563eb;
    box-shadow: 0 0 0 2px #bfdbfe;
}

.detail-timeline-title { color: #334155; font-size: 12px; font-weight: 700; }
.detail-timeline-meta { margin-top: 2px; color: #64748B; font-size: 12px; }

.detail-timeline-text {
    margin-top: 4px;
    color: #64748b;
    font-size: 11px;
    line-height: 1.6;
    white-space: pre-line;
}

</style>


<div class="detail-page">

    <div class="detail-container">

        {{-- =====================================================
             BANNER DETAIL — selaras gaya dashboard
        ====================================================== --}}
        @php
            $pesertaDetail = $pendaftaran->user;
            $statusNow = $pendaftaran->status;
            $deskripsiStatus = match ($statusNow) {
                'verifikasi' => 'Pendaftaran sedang menunggu pemeriksaan admin.',
                'perlu_perbaikan' => 'Dokumen dikembalikan ke peserta untuk diperbaiki.',
                'diterima' => 'Peserta telah diterima dan sedang menjalani magang.',
                'selesai' => 'Peserta telah menyelesaikan seluruh kegiatan magang.',
                'ditolak' => 'Pendaftaran tidak dapat diterima.',
                default => 'Status pendaftaran telah diperbarui.',
            };
            $tonStatus = match ($statusNow) {
                'diterima', 'selesai' => 'ok',
                'perlu_perbaikan' => 'warn',
                'ditolak' => 'bad',
                default => 'wait',
            };
            $tahapDetail = [
                ['judul' => 'Dikirim', 'ket' => optional($pendaftaran->created_at)?->locale('id')->translatedFormat('d M Y'), 'selesai' => true],
                ['judul' => 'Penempatan', 'ket' => $pendaftaran->division?->name ? \Illuminate\Support\Str::limit($pendaftaran->division->name, 26) : 'Menunggu Sekretariat', 'selesai' => (bool) $pendaftaran->division_id],
                ['judul' => 'Verifikasi', 'ket' => in_array($statusNow, ['verifikasi', 'perlu_perbaikan'], true) ? $statusLabel : 'Selesai diperiksa', 'selesai' => ! in_array($statusNow, ['verifikasi', 'perlu_perbaikan'], true)],
                ['judul' => $statusNow === 'ditolak' ? 'Ditolak' : 'Diterima', 'ket' => $statusNow === 'ditolak' ? 'Pendaftaran ditolak' : (in_array($statusNow, ['diterima', 'selesai'], true) ? 'Sedang / sudah magang' : 'Belum diputuskan'), 'selesai' => in_array($statusNow, ['diterima', 'selesai', 'ditolak'], true), 'gagal' => $statusNow === 'ditolak'],
                ['judul' => 'Selesai', 'ket' => $statusNow === 'selesai' ? 'Magang selesai' : '—', 'selesai' => $statusNow === 'selesai'],
            ];
            $sekarangIdx = collect($tahapDetail)->search(fn ($t) => ! $t['selesai']);
        @endphp

        <section class="dt-hero">
            <img src="{{ asset('images/kantor-diskominfo.jpg') }}" alt="" class="dt-hero-photo" aria-hidden="true">
            <span class="dt-hero-tint" aria-hidden="true"></span>
            <span class="pd-cloud a"></span>

            <div class="dt-hero-top">
                <a href="{{ route('admin.pendaftaran') }}" class="fp-back dt-back">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    Kembali ke Pendaftaran
                </a>
                <span class="dt-id">Pendaftaran #{{ $pendaftaran->id }}</span>
            </div>

            <div class="dt-hero-main">
                <div class="dt-person">
                    <div class="dt-avatar">
                        @if($pesertaDetail?->foto_profil)
                            <img src="{{ asset('storage/' . $pesertaDetail->foto_profil) }}" alt="">
                        @else
                            {{ mb_strtoupper(mb_substr($pesertaDetail?->name ?? 'P', 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <span class="dt-kicker">Peserta Magang</span>
                        <h2 class="dt-name">{{ $pesertaDetail?->name ?? 'Peserta tidak ditemukan' }}</h2>
                        <div class="dt-chips">
                            <span>{{ $pesertaDetail?->jenis_peserta === 'siswa_smk' ? 'Siswa SMK' : 'Mahasiswa' }}</span>
                            @if($pesertaDetail?->jenis_peserta === 'siswa_smk' ? $pendaftaran->nisn : $pendaftaran->nim)
                                <span>{{ $pesertaDetail?->jenis_peserta === 'siswa_smk' ? 'NISN ' . $pendaftaran->nisn : 'NIM ' . $pendaftaran->nim }}</span>
                            @endif
                            @if($pesertaDetail?->asal_instansi)
                                <span>{{ \Illuminate\Support\Str::limit($pesertaDetail->asal_instansi, 40) }}</span>
                            @endif
                            @if($pesertaDetail?->jurusan)
                                <span>{{ $pesertaDetail->jurusan }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="dt-status">
                    <span class="dt-status-pill {{ $tonStatus }}"><i></i>{{ $statusLabel }}</span>
                    <p>{{ $deskripsiStatus }}</p>
                    @if($pendaftaran->surat_pengantar)
                        <a href="{{ route('admin.pendaftaran.dokumen', [$pendaftaran, 'surat-pengantar']) }}" target="_blank" rel="noopener" class="pd-btn primary dt-doc">
                            Buka Surat Pengantar
                            <b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg></b>
                        </a>
                    @endif
                </div>
            </div>

            <ol class="dt-steps">
                @foreach($tahapDetail as $t)
                    <li class="{{ ($t['gagal'] ?? false) ? 'gagal' : ($t['selesai'] ? 'done' : ($loop->index === $sekarangIdx ? 'now' : '')) }}">
                        <span class="dt-step-dot">
                            @if($t['gagal'] ?? false)
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                            @elseif($t['selesai'])
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                            @else
                                {{ $loop->iteration }}
                            @endif
                        </span>
                        <span class="dt-step-text">
                            <strong>{{ $t['judul'] }}</strong>
                            <small>{{ $t['ket'] }}</small>
                        </span>
                    </li>
                @endforeach
            </ol>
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


                            <div class="detail-data-item">

                                <div class="detail-data-label">
                                    Rencana Periode Magang
                                </div>

                                <div class="detail-data-value">
                                    {{ $pendaftaran->periodeMagang() }}
                                </div>

                            </div>


                            <div class="detail-data-item" style="grid-column: 1 / -1;">

                                <div class="detail-data-label">
                                    Alamat Asal
                                </div>

                                <div class="detail-data-value">
                                    {{ $pendaftaran->user?->alamat ?: '-' }}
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


                {{-- DIVISI & PENEMPATAN (PERBAIKAN NO. 6) --}}
                <section class="detail-card">

                    <div class="detail-card-header">

                        <h2 class="detail-card-title">
                            Divisi Penempatan
                        </h2>

                        <p class="detail-card-subtitle">
                            Ditempatkan otomatis sesuai jurusan, atau ditetapkan Sekretariat bila kuota penuh atau tidak ada divisi yang sesuai.
                        </p>

                    </div>

                    <div class="detail-card-body">

                        <div class="detail-note">

                            <div class="detail-data-value">
                                {{ $pendaftaran->division?->name ?? 'Belum ditempatkan' }}
                            </div>

                            @if($pendaftaran->division_id === null)
                                <span class="detail-placement-badge menunggu">
                                    Menunggu penetapan Sekretariat
                                </span>
                            @elseif($pendaftaran->ditempatkan_oleh === 'sistem')
                                <span class="detail-placement-badge sistem">
                                    Ditempatkan oleh Sistem (sesuai jurusan)
                                </span>
                            @elseif($pendaftaran->ditempatkan_oleh === 'sekretariat')
                                <span class="detail-placement-badge sekretariat">
                                    Ditetapkan oleh Sekretariat
                                </span>
                            @endif

                            <div class="detail-note-text">
                                Jurusan peserta: <strong>{{ $pendaftaran->user?->jurusan ?: '-' }}</strong>
                                @if($pendaftaran->division?->isKuotaPenuh())
                                    <br>Divisi ini sedang ditandai <strong>kuota penuh</strong>.
                                @endif
                            </div>

                        </div>

                        @if(!$pendaftaran->isFinal())

                            <form
                                action="{{ route('admin.pendaftaran.divisi', $pendaftaran) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PUT')

                                <div class="detail-form-group">

                                    <label
                                        for="division_id"
                                        class="detail-form-label"
                                    >
                                        {{ $pendaftaran->division_id ? 'Pindahkan ke Divisi Lain' : 'Tetapkan Divisi (Sekretariat)' }}
                                    </label>

                                    <select
                                        name="division_id"
                                        id="division_id"
                                        class="detail-form-select"
                                        required
                                    >
                                        <option value="">-- Pilih Divisi --</option>

                                        @foreach($divisiPilihan as $divisi)
                                            <option
                                                value="{{ $divisi->id }}"
                                                @selected((int) old('division_id', $pendaftaran->division_id) === $divisi->id)
                                            >
                                                {{ $divisi->name }}{{ $divisi->cocokDenganJurusan($pendaftaran->user?->jurusan) ? ' - sesuai jurusan' : '' }}{{ $divisi->isKuotaPenuh() ? ' (kuota penuh)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>

                                </div>

                                <button
                                    type="submit"
                                    class="detail-submit secondary"
                                >
                                    Simpan Penempatan
                                </button>

                            </form>

                        @endif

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
                                    href="{{ route('admin.pendaftaran.dokumen', [$pendaftaran, 'surat-pengantar']) }}"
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


                        @if($pendaftaran->division_id === null)
                            <div class="detail-alert-inline">
                                Divisi peserta belum ditetapkan. Tetapkan divisi pada kartu
                                <strong>Divisi Penempatan</strong> sebelum memilih keputusan <strong>Diterima</strong>.
                            </div>
                        @endif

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
                                    Catatan wajib diisi jika peserta diterima,
                                    ditolak, atau dikembalikan untuk perbaikan.
                                    Catatan dikirim ke peserta.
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


                {{-- =================================================
                     KONFIRMASI PENERIMAAN (PERBAIKAN NO. 2)
                ================================================== --}}
                @if($pendaftaran->status === 'diterima')

                    <section class="detail-completed">

                        <h2 class="detail-completed-title">
                            Konfirmasi Penerimaan
                        </h2>

                        <p class="detail-completed-text">
                            Konfirmasi dikirim otomatis ke email dan WhatsApp peserta saat status diubah menjadi Diterima.
                        </p>

                        <div class="detail-meta-line">
                            Email: <strong>{{ $pendaftaran->user?->email ?? '-' }}</strong><br>
                            WhatsApp: <strong>{{ $pendaftaran->user?->no_hp ?: '-' }}</strong>
                        </div>

                        @if($pendaftaran->konfirmasi_terkirim_at)
                            <div class="detail-file-row">
                                <span>Terkirim {{ $pendaftaran->konfirmasi_terkirim_at->format('d/m/Y H:i') }}</span>
                            </div>
                        @else
                            <div class="detail-alert-inline">
                                Konfirmasi belum berhasil terkirim ke email maupun WhatsApp.
                            </div>
                        @endif

                        <form
                            action="{{ route('admin.pendaftaran.konfirmasi', $pendaftaran) }}"
                            method="POST"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="detail-submit secondary"
                            >
                                {{ $pendaftaran->konfirmasi_terkirim_at ? 'Kirim Ulang Konfirmasi' : 'Kirim Konfirmasi' }}
                            </button>
                        </form>

                    </section>

                @endif


                {{-- =================================================
                     SURAT BALASAN (PERBAIKAN NO. 3)
                ================================================== --}}
                @if($pendaftaran->bisaUnggahSuratBalasan())

                    <section class="detail-completed">

                        <h2 class="detail-completed-title">
                            Surat Balasan
                        </h2>

                        <p class="detail-completed-text">
                            Unggah surat balasan resmi. Surat dikirim ke email peserta, diberitahukan lewat
                            WhatsApp dan notifikasi website, dan dapat diunduh dari halaman status peserta.
                        </p>

                        @if($pendaftaran->surat_balasan)
                            <div class="detail-file-row">
                                <span>
                                    Terkirim {{ $pendaftaran->surat_balasan_dikirim_at?->format('d/m/Y H:i') ?? '-' }}
                                </span>
                                <a href="{{ route('admin.pendaftaran.dokumen', [$pendaftaran, 'surat-balasan']) }}">
                                    Unduh
                                </a>
                            </div>
                        @endif

                        <form
                            action="{{ route('admin.pendaftaran.surat-balasan', $pendaftaran) }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >
                            @csrf

                            <div class="detail-form-group">
                                <label
                                    for="surat_balasan"
                                    class="detail-form-label"
                                >
                                    {{ $pendaftaran->surat_balasan ? 'Ganti Surat Balasan' : 'File Surat Balasan' }}
                                </label>

                                <input
                                    type="file"
                                    name="surat_balasan"
                                    id="surat_balasan"
                                    accept="application/pdf,.pdf"
                                    class="detail-form-file"
                                    data-max-mb="5"
                                    required
                                >

                                <div class="detail-form-hint">
                                    Format PDF, ukuran maksimal 5 MB.
                                </div>
                            </div>

                            <button
                                type="submit"
                                class="detail-submit"
                            >
                                Unggah &amp; Kirim Surat Balasan
                            </button>
                        </form>

                    </section>

                @endif


                {{-- =================================================
                     SERTIFIKAT (PERBAIKAN NO. 4)
                ================================================== --}}
                @if($pendaftaran->bisaUnggahSertifikat())

                    <section class="detail-completed">

                        <h2 class="detail-completed-title">
                            Sertifikat Magang
                        </h2>

                        <p class="detail-completed-text">
                            Unggah sertifikat. Sertifikat dikirim ke email peserta, diberitahukan lewat
                            WhatsApp dan notifikasi website, dan dapat diunduh dari dashboard peserta.
                        </p>

                        @if($pendaftaran->sertifikat)
                            <div class="detail-file-row">
                                <span>
                                    Terkirim {{ $pendaftaran->sertifikat_dikirim_at?->format('d/m/Y H:i') ?? '-' }}
                                </span>
                                <a href="{{ route('admin.pendaftaran.dokumen', [$pendaftaran, 'sertifikat']) }}">
                                    Unduh
                                </a>
                            </div>
                        @endif

                        <form
                            action="{{ route('admin.pendaftaran.sertifikat', $pendaftaran) }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >
                            @csrf

                            <div class="detail-form-group">
                                <label
                                    for="sertifikat"
                                    class="detail-form-label"
                                >
                                    {{ $pendaftaran->sertifikat ? 'Ganti Sertifikat' : 'File Sertifikat' }}
                                </label>

                                <input
                                    type="file"
                                    name="sertifikat"
                                    id="sertifikat"
                                    accept="application/pdf,.pdf"
                                    class="detail-form-file"
                                    data-max-mb="5"
                                    required
                                >

                                <div class="detail-form-hint">
                                    Format PDF, ukuran maksimal 5 MB.
                                </div>
                            </div>

                            <button
                                type="submit"
                                class="detail-submit finish"
                            >
                                Unggah &amp; Kirim Sertifikat
                            </button>
                        </form>

                    </section>

                @endif


                {{-- RIWAYAT --}}

                <section class="detail-card detail-history-card">

                    <div class="detail-card-header">

                        <div>

                            <h2 class="detail-card-title">
                                Riwayat Status
                            </h2>

                            <p class="detail-card-subtitle">
                                Setiap perubahan status dicatat beserta pengubah dan waktunya.
                            </p>

                        </div>

                    </div>

                    <div class="detail-card-body">

                        @if($pendaftaran->statusHistories->isEmpty())

                            <div class="detail-note">
                                <div class="detail-note-text" style="margin-top:0;">
                                    Belum ada riwayat tercatat. Riwayat mulai dicatat sejak pembaruan sistem ini.
                                </div>
                            </div>

                        @else

                            <ol class="detail-timeline">

                                @foreach($pendaftaran->statusHistories as $riwayat)

                                    <li class="detail-timeline-item">

                                        <div class="detail-timeline-title">
                                            @if($riwayat->status_lama && $riwayat->status_lama !== $riwayat->status_baru)
                                                {{ $riwayat->statusLamaLabel() }} &rarr; {{ $riwayat->statusBaruLabel() }}
                                            @else
                                                {{ $riwayat->statusBaruLabel() }}
                                            @endif
                                        </div>

                                        <div class="detail-timeline-meta">
                                            {{ $riwayat->created_at?->format('d/m/Y H:i') }}
                                            &middot; oleh {{ $riwayat->namaPengubah() }}
                                        </div>

                                        @if($riwayat->keterangan)
                                            <div class="detail-timeline-text">{{ $riwayat->keterangan }}</div>
                                        @endif

                                    </li>

                                @endforeach

                            </ol>

                        @endif

                    </div>

                
</section>

            </aside>

        </div>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    /* Pesan bila ukuran file melebihi batas (Gambar 40) */
    document.querySelectorAll('input[type="file"][data-max-mb]').forEach(function (input) {
        input.addEventListener('change', function () {
            const maks = parseFloat(input.dataset.maxMb) * 1024 * 1024;
            const file = input.files && input.files[0];

            if (file && file.size > maks) {
                alert('Ukuran file melebihi ' + input.dataset.maxMb + ' MB. Silakan pilih file yang lebih kecil.');
                input.value = '';
            }
        });
    });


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
            ['diterima', 'ditolak', 'perlu_perbaikan'].includes(statusSelect.value);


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
                    ['diterima', 'ditolak', 'perlu_perbaikan'].includes(statusSelect.value);


                if (
                    needsNote &&
                    catatanAdmin &&
                    !catatanAdmin.value.trim()
                ) {

                    event.preventDefault();

                    if (requiredNote) {
                        requiredNote.classList.add('show');
                    }

                    catatanAdmin.focus();

                }

            }
        );

    }

});

</script>

@endsection