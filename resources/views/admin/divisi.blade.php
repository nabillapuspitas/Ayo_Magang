@extends('layouts.admin')

@section('title', 'Kelola Divisi')

@section('page-title', 'Kelola Divisi')

@section('admin-content')

<style>

/* =========================================================
   PREMIUM DIVISION MANAGEMENT
   UI/UX ONLY
========================================================= */

.division-page {
    min-height: calc(100vh - 76px);
    padding: 30px;
    background:
        radial-gradient(
            circle at 0% 0%,
            rgba(37, 99, 235, .055),
            transparent 28%
        ),
        radial-gradient(
            circle at 100% 10%,
            rgba(37, 99, 235, .045),
            transparent 26%
        ),
        #f7f9fc;
}

.division-container {
    width: 100%;
    max-width: 1250px;
    margin: 0 auto;
}


/* =========================================================
   PAGE HEADER
========================================================= */

.division-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 24px;
}

.division-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 9px;
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .11em;
    text-transform: uppercase;
}

.division-eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #2563eb;
    box-shadow: 0 0 0 4px rgba(37,99,235,.09);
}

.division-title {
    margin: 0;
    color: #172033;
    font-size: 28px;
    line-height: 1.15;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.division-description {
    max-width: 690px;
    margin: 8px 0 0;
    color: #718096;
    font-size: 12px;
    line-height: 1.7;
}

.add-division-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 41px;
    padding: 0 15px;
    border: 0;
    border-radius: 10px;
    background:
        var(--ds-gradient);
    color: white;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    box-shadow:
        0 8px 20px rgba(37,99,235,.18);
    transition:
        transform .2s ease,
        box-shadow .2s ease;
}

.add-division-button:hover {
    transform: translateY(-1px);
    box-shadow:
        0 11px 24px rgba(37,99,235,.24);
}

.add-division-button svg {
    width: 15px;
    height: 15px;
}


/* =========================================================
   ALERT
========================================================= */

.division-alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 18px;
    padding: 13px 15px;
    border-radius: 11px;
    font-size: 12px;
    line-height: 1.6;
}

.division-alert-success {
    border: 1px solid #bce8cd;
    background: #f0fdf4;
    color: #166534;
}

.division-alert-error {
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #991b1b;
}

.division-alert-icon {
    width: 25px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 8px;
    background: rgba(255,255,255,.8);
}


/* =========================================================
   STATISTICS
========================================================= */

.division-stats {
    display: grid;
    grid-template-columns:
        repeat(3, minmax(0, 1fr));
    gap: 13px;
    margin-bottom: 27px;
}

.division-stat-card {
    position: relative;
    overflow: hidden;
    min-height: 135px;
    padding: 18px;
    border: 1px solid #e2e8f0;
    border-radius: 15px;
    background: white;
    box-shadow:
        0 7px 22px rgba(15,23,42,.03);
    transition:
        transform .2s ease,
        box-shadow .2s ease,
        border-color .2s ease;
}

.division-stat-card:hover {
    transform: translateY(-2px);
    border-color: #d4ddea;
    box-shadow:
        0 12px 28px rgba(15,23,42,.055);
}

.division-stat-card::after {
    content: "";
    position: absolute;
    width: 125px;
    height: 125px;
    right: -65px;
    bottom: -75px;
    border-radius: 50%;
    background: var(--stat-soft);
    opacity: .7;
    display: none;
}

.division-stat-top {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.division-stat-icon {
    width: 39px;
    height: 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: var(--stat-soft);
    color: var(--stat-color);
}

.division-stat-icon svg {
    width: 18px;
    height: 18px;
}

.division-stat-badge {
    padding: 5px 8px;
    border-radius: 999px;
    background: var(--stat-soft);
    color: var(--stat-color);
    font-size: 11px;
    font-weight: 700;
}

.division-stat-label {
    position: relative;
    z-index: 2;
    margin-top: 15px;
    color: #8d97a6;
    font-size: 12px;
    font-weight: 700;
}

.division-stat-number {
    position: relative;
    z-index: 2;
    margin-top: 4px;
    color: #172033;
    font-size: 26px;
    line-height: 1;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.division-stat-note {
    position: relative;
    z-index: 2;
    margin-top: 7px;
    color: #a2aab7;
    font-size: 11px;
}


/* =========================================================
   SECTION HEADER
========================================================= */

.division-section-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 14px;
}

.division-section-title {
    margin: 0;
    color: #202b3d;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: -.02em;
}

.division-section-description {
    margin: 4px 0 0;
    color: #98a2b3;
    font-size: 12px;
}


/* =========================================================
   EMPTY STATE
========================================================= */

.division-empty {
    padding: 75px 25px;
    text-align: center;
    border: 1px solid #e2e8f0;
    border-radius: 17px;
    background: white;
    box-shadow:
        0 8px 26px rgba(15,23,42,.03);
}

.division-empty-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 17px;
    background:
        linear-gradient(
            135deg,
            #edf4ff,
            #EFF6FF
        );
    color: #2563eb;
}

.division-empty-title {
    margin: 0;
    color: #172033;
    font-size: 17px;
    font-weight: 700;
}

.division-empty-description {
    max-width: 440px;
    margin: 7px auto 0;
    color: #8a94a5;
    font-size: 12px;
    line-height: 1.7;
}


/* =========================================================
   DIVISION GRID
========================================================= */

.division-grid {
    display: grid;
    grid-template-columns:
        repeat(2, minmax(0, 1fr));
    gap: 15px;
}


/* =========================================================
   DIVISION CARD
========================================================= */

.division-card {
    position: relative;
    overflow: hidden;
    border: 1px solid #e1e7ef;
    border-radius: 17px;
    background: white;
    box-shadow:
        0 7px 24px rgba(15,23,42,.035);
    transition:
        transform .22s ease,
        box-shadow .22s ease,
        border-color .22s ease;
}

.division-card:hover {
    transform: translateY(-2px);
    border-color: #d3ddea;
    box-shadow:
        0 14px 32px rgba(15,23,42,.06);
}

/* =========================================================
   DIVISION IMAGE
========================================================= */

.division-image-wrap {
    position: relative;
    height: 165px;
    overflow: hidden;
    background: linear-gradient(135deg, #eef4ff 0%, #EFF6FF 100%);
}

.division-image {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    transition: transform .35s ease;
}

.division-card:hover .division-image {
    transform: scale(1.035);
}

.division-image-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(15,23,42,0) 45%, rgba(15,23,42,.22) 100%);
    pointer-events: none;
}

.division-image-empty {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9bb6ea;
}

.division-image-empty svg {
    width: 43px;
    height: 43px;
    opacity: .8;
}

.division-image-badge {
    position: absolute;
    left: 12px;
    bottom: 11px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 8px;
    border-radius: 999px;
    background: rgba(255,255,255,.9);
    color: #344054;
    font-size: 11px;
    font-weight: 700;
    backdrop-filter: blur(8px);
}

/* =========================================================
   IMAGE UPLOAD
========================================================= */

.division-upload {
    position: relative;
    overflow: hidden;
    border: 1px dashed #cbd5e1;
    border-radius: 12px;
    background: #f8fafc;
    transition: border-color .18s ease, background .18s ease;
}

.division-upload:hover {
    border-color: #60a5fa;
    background: #f8fbff;
}

.division-upload-input {
    position: absolute;
    width: 1px;
    height: 1px;
    opacity: 0;
    pointer-events: none;
}

.division-upload-label {
    min-height: 145px;
    padding: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.division-upload-content {
    width: 100%;
    text-align: center;
}

.division-upload-icon {
    width: 42px;
    height: 42px;
    margin: 0 auto 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #edf4ff;
    color: #2563eb;
}

.division-upload-icon svg {
    width: 19px;
    height: 19px;
}

.division-upload-title {
    color: #344054;
    font-size: 12px;
    font-weight: 700;
}

.division-upload-description {
    margin-top: 4px;
    color: #98a2b3;
    font-size: 11px;
    line-height: 1.6;
}

.division-upload-preview {
    position: relative;
    display: none;
    height: 155px;
    overflow: hidden;
    border-radius: 10px;
}

.division-upload-preview.show {
    display: block;
}

.division-upload-preview img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
}

.division-upload-preview-overlay {
    position: absolute;
    inset: auto 0 0;
    padding: 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    background: linear-gradient(transparent, rgba(15,23,42,.72));
}

.division-upload-preview-name {
    min-width: 0;
    overflow: hidden;
    color: white;
    font-size: 11px;
    font-weight: 700;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.division-upload-change {
    flex-shrink: 0;
    border: 0;
    border-radius: 7px;
    padding: 6px 8px;
    background: rgba(255,255,255,.92);
    color: #344054;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.division-current-image {
    margin-bottom: 8px;
    display: none;
    gap: 10px;
    align-items: center;
    padding: 8px;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    background: #fafbfc;
}

.division-current-image.show {
    display: flex;
}

.division-current-image img {
    width: 54px;
    height: 42px;
    flex-shrink: 0;
    object-fit: cover;
    border-radius: 7px;
}

.division-current-image-info {
    min-width: 0;
}

.division-current-image-title {
    color: #344054;
    font-size: 11px;
    font-weight: 700;
}

.division-current-image-description {
    margin-top: 2px;
    color: #98a2b3;
    font-size: 11px;
}

.division-accent {
    height: 4px;
    background:
        var(--ds-gradient);
}

.division-accent.inactive {
    background:
        linear-gradient(
            90deg,
            #cbd5e1,
            #94a3b8
        );
}

.division-card-body {
    padding: 19px;
}

.division-card-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
}

.division-card-main {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    min-width: 0;
}

.division-card-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 11px;
}

.division-card-icon.active {
    background: #edf4ff;
    color: #2563eb;
}

.division-card-icon.inactive {
    background: #f1f5f9;
    color: #64748B;
}

.division-card-icon svg {
    width: 19px;
    height: 19px;
}

.division-card-title-wrap {
    min-width: 0;
}

.division-card-title-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
}

.division-card-title {
    margin: 0;
    color: #172033;
    font-size: 16px;
    line-height: 1.4;
    font-weight: 700;
    word-break: break-word;
}

.division-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 7px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
}

.division-status.active {
    background: #ecfdf5;
    color: #047857;
}

.division-status.inactive {
    background: #f1f5f9;
    color: #64748b;
}

.division-status-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: currentColor;
}

.division-category {
    margin-top: 4px;
    color: #2563eb;
    font-size: 11px;
    font-weight: 700;
}

.division-id {
    flex-shrink: 0;
    color: #c0c7d2;
    font-size: 11px;
    font-weight: 700;
}

.division-description {
    min-height: 56px;
    margin-top: 17px;
    color: #657084;
    font-size: 12px;
    line-height: 1.7;
}

.division-description.empty {
    color: #b1b8c3;
    font-style: italic;
}


/* =========================================================
   META DATA
========================================================= */

.division-meta {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 9px;
    margin-top: 16px;
}

.division-meta-card {
    min-width: 0;
    padding: 11px;
    border: 1px solid #edf0f4;
    border-radius: 10px;
    background: #fafbfc;
}

.division-meta-label {
    color: #9aa3b2;
    font-size: 11px;
    font-weight: 700;
}

.division-meta-value {
    margin-top: 4px;
    color: #344054;
    font-size: 12px;
    font-weight: 700;
}

.division-meta-value.slug {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.division-meta-row {
    display: flex;
    align-items: center;
    gap: 8px;
}

.division-meta-icon {
    width: 29px;
    height: 29px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 8px;
    background: white;
    border: 1px solid #e5e9ef;
    color: #2563eb;
}

.division-meta-icon svg {
    width: 14px;
    height: 14px;
}


/* =========================================================
   CARD ACTIONS
========================================================= */

.division-actions {
    display: grid;
    grid-template-columns:
        1fr 1.25fr 1fr;
    gap: 7px;
    margin-top: 17px;
    padding-top: 15px;
    border-top: 1px solid #edf0f4;
}

.division-action {
    min-height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 0 9px;
    border: 0;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition:
        background .18s ease,
        color .18s ease,
        transform .18s ease;
}

.division-action:hover {
    transform: translateY(-1px);
}

.division-action svg {
    width: 13px;
    height: 13px;
}

.division-action.edit {
    background: #edf4ff;
    color: #2563eb;
}

.division-action.edit:hover {
    background: #dfeaff;
}

.division-action.toggle-off {
    background: #fff8e8;
    color: #b45309;
}

.division-action.toggle-off:hover {
    background: #fef3c7;
}

.division-action.toggle-on {
    background: #ecfdf5;
    color: #047857;
}

.division-action.toggle-on:hover {
    background: #dff8e9;
}

.division-action.delete {
    background: #fef2f2;
    color: #dc2626;
}

.division-action.delete:hover {
    background: #fee2e2;
}

.division-action.disabled {
    background: #f8fafc;
    color: #b2bac5;
    cursor: not-allowed;
}

.division-action.disabled:hover {
    transform: none;
}


/* =========================================================
   MODAL
========================================================= */

.division-modal {
    position: fixed;
    z-index: 200;
    inset: 0;
    display: none;
}

.division-modal.show {
    display: block;
}

.division-modal-backdrop {
    position: absolute;
    inset: 0;
    background:
        rgba(15,23,42,.42);
    backdrop-filter:
        blur(5px);
}

.division-modal-container {
    position: relative;
    z-index: 2;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 18px;
}

.division-modal-card {
    width: 100%;
    max-width: 680px;
    max-height: 92vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.8);
    border-radius: 18px;
    background: white;
    box-shadow:
        0 30px 24px rgba(15,23,42,.22);
    animation:
        divisionModalIn .2s ease-out;
}

@keyframes divisionModalIn {

    from {
        opacity: 0;
        transform:
            translateY(12px)
            scale(.985);
    }

    to {
        opacity: 1;
        transform:
            translateY(0)
            scale(1);
    }

}

.division-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 17px 19px;
    border-bottom: 1px solid #edf0f4;
}

.division-modal-heading {
    display: flex;
    align-items: center;
    gap: 10px;
}

.division-modal-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #edf4ff;
    color: #2563eb;
}

.division-modal-icon svg {
    width: 17px;
    height: 17px;
}

.division-modal-title {
    margin: 0;
    color: #172033;
    font-size: 13px;
    font-weight: 700;
}

.division-modal-subtitle {
    margin-top: 3px;
    color: #98a2b3;
    font-size: 11px;
}

.division-modal-close {
    width: 31px;
    height: 31px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 8px;
    background: #f8fafc;
    color: #64748B;
    cursor: pointer;
    transition:
        background .18s ease,
        color .18s ease;
}

.division-modal-close:hover {
    background: #f1f5f9;
    color: #475569;
}

.division-modal-close svg {
    width: 15px;
    height: 15px;
}

.division-form {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
}

.division-form-grid {
    display: grid;
    grid-template-columns:
        repeat(2, minmax(0, 1fr));
    gap: 13px;
}

.division-form-field {
    min-width: 0;
}

.division-form-field.full {
    grid-column: 1 / -1;
}

.division-form-label {
    display: block;
    margin-bottom: 6px;
    color: #344054;
    font-size: 12px;
    font-weight: 700;
}

.division-form-required {
    color: #ef4444;
}

.division-input {
    width: 100%;
    border: 1px solid #dde4ed;
    border-radius: 10px;
    background: #f9fbfd;
    color: #172033;
    outline: none;
    padding: 10px 12px;
    font-size: 12px;
    transition:
        border-color .18s ease,
        background .18s ease,
        box-shadow .18s ease;
}

.division-input:hover {
    background: white;
}

.division-input:focus {
    background: white;
    border-color: #60a5fa;
    box-shadow:
        0 0 0 3px rgba(37,99,235,.08);
}

.division-input::placeholder {
    color: #b2bac5;
}

textarea.division-input {
    min-height: 90px;
    resize: vertical;
}

.division-helper {
    margin-top: 5px;
    color: #a1a9b6;
    font-size: 11px;
    line-height: 1.6;
}

.division-active-box {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px;
    border: 1px solid #e7ebf1;
    border-radius: 10px;
    background: #f8fafc;
}

.division-active-box input {
    width: 16px;
    height: 16px;
    accent-color: #2563eb;
}

.division-active-title {
    color: #344054;
    font-size: 12px;
    font-weight: 700;
}

.division-active-description {
    margin-top: 2px;
    color: #98a2b3;
    font-size: 11px;
}

.division-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 7px;
    padding: 15px 20px;
    border-top: 1px solid #edf0f4;
    background: #fcfdff;
}

.modal-button {
    min-height: 37px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 0 13px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.modal-button.cancel {
    border: 1px solid #dde4ed;
    background: white;
    color: #64748b;
}

.modal-button.cancel:hover {
    background: #f8fafc;
}

.modal-button.submit {
    border: 0;
    background:
        var(--ds-gradient);
    color: white;
    box-shadow:
        0 5px 14px rgba(37,99,235,.15);
}

.modal-button.submit:hover {
    box-shadow:
        0 8px 18px rgba(37,99,235,.20);
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1050px) {

    .division-grid {
        grid-template-columns: 1fr;
    }

}

@media (max-width: 800px) {

    .division-page {
        padding: 22px 15px 40px;
    }

    .division-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .division-stats {
        grid-template-columns: 1fr;
    }

    .add-division-button {
        width: 100%;
    }

}

@media (max-width: 600px) {

    .division-image-wrap {
        height: 145px;
    }

    .division-title {
        font-size: 24px;
    }

    .division-meta {
        grid-template-columns: 1fr;
    }

    .division-actions {
        grid-template-columns: 1fr;
    }

    .division-form-grid {
        grid-template-columns: 1fr;
    }

    .division-form-field.full {
        grid-column: auto;
    }

    .division-modal-container {
        align-items: flex-end;
        padding: 10px;
    }

    .division-modal-card {
        max-height: 94vh;
        border-radius: 17px 17px 0 0;
    }

    .division-modal-footer {
        flex-direction: column-reverse;
    }

    .modal-button {
        width: 100%;
    }

}


/* =========================================================
   PERBAIKAN: KUOTA & JURUSAN TERKAIT
========================================================= */

.division-status.kuota-penuh {
    background: #fef2f2;
    color: #b91c1c;
}

.division-status.kuota-tersedia {
    background: #eff6ff;
    color: #1d4ed8;
}

.division-kuota-form {
    grid-column: 1 / -1;
    margin: 0;
}

.division-action.kuota {
    width: 100%;
    background: #f8fafc;
    color: #334155;
    border: 1px solid #e2e8f0;
}

.division-action.kuota:hover {
    background: #f1f5f9;
}

.division-jurusan {
    margin-top: 8px;
    color: #64748b;
    font-size: 11px;
    line-height: 1.6;
}

.division-jurusan strong {
    color: #334155;
}

</style>


<div class="division-page">

    <div class="division-container">

        @php
            $kuotaPenuhBanner = $divisions->filter(fn ($d) => $d->isKuotaPenuh())->count();
            $tanpaJurusan = $divisions->filter(fn ($d) => empty($d->daftarJurusan()))->count();
        @endphp
        @include('partials.panel-banner', [
            'kicker' => 'Manajemen Divisi',
            'judul' => 'Kelola divisi & kuota magang',
            'deskripsi' => 'Atur informasi divisi, jurusan yang sesuai untuk penempatan otomatis, serta status kuota setiap divisi.',
            'stats' => [
                ['nilai' => $kuotaPenuhBanner, 'label' => 'Kuota penuh'],
                ['nilai' => $tanpaJurusan, 'label' => 'Tanpa jurusan terkait', 'sorot' => $tanpaJurusan > 0],
            ],
            'aksi' => [
                ['label' => 'Tambah Divisi', 'onclick' => 'openCreateModal()', 'utama' => true, 'ikon' => 'plus'],
            ],
        ])


        {{-- =====================================================
             HEADER
        ====================================================== --}}

        <div class="division-header">

            <div>

                <div class="division-eyebrow">

                    <span class="division-eyebrow-dot"></span>

                    Manajemen Program

                </div>


                <h1 class="division-title">
                    Kelola Divisi
                </h1>


                <p class="division-description">

                    Kelola informasi, status, dan kebutuhan setiap
                    divisi yang tersedia untuk peserta magang
                    Diskominfo Kabupaten Grobogan.

                </p>

            </div>


            <button
                type="button"
                onclick="openCreateModal()"
                class="add-division-button"
            >

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                >
                    <path d="M12 5v14"/>
                    <path d="M5 12h14"/>
                </svg>

                Tambah Divisi

            </button>

        </div>



        {{-- =====================================================
             FLASH
        ====================================================== --}}

        @if(session('success'))

            <div class="division-alert division-alert-success">

                <div class="division-alert-icon">

                    <svg
                        width="15"
                        height="15"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="m5 12 4 4L19 6"/>
                    </svg>

                </div>


                <div>

                    <strong style="display:block;">
                        Berhasil
                    </strong>

                    {{ session('success') }}

                </div>

            </div>

        @endif


        @if(session('error'))

            <div class="division-alert division-alert-error">

                <div class="division-alert-icon">

                    <svg
                        width="15"
                        height="15"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v4"/>
                        <path d="M12 16h.01"/>
                    </svg>

                </div>


                <div>

                    <strong style="display:block;">
                        Tidak dapat diproses
                    </strong>

                    {{ session('error') }}

                </div>

            </div>

        @endif


        @if($errors->any())

            <div class="division-alert division-alert-error">

                <div class="division-alert-icon">

                    <svg
                        width="15"
                        height="15"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v4"/>
                        <path d="M12 16h.01"/>
                    </svg>

                </div>


                <div>

                    <strong style="display:block;">
                        Terdapat kesalahan
                    </strong>


                    <ul
                        style="
                            margin:5px 0 0 16px;
                            padding:0;
                            list-style:disc;
                        "
                    >

                        @foreach($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        @endif



        {{-- =====================================================
             STATISTICS
        ====================================================== --}}

        @php

            $totalDivisi =
                $divisions->count();

            $divisiAktif =
                $divisions
                    ->where('is_active', true)
                    ->count();

            $divisiNonaktif =
                $divisions
                    ->where('is_active', false)
                    ->count();

        @endphp


        <div class="division-stats">


            {{-- TOTAL --}}

            <div
                class="division-stat-card"
                style="
                    --stat-color:#2563eb;
                    --stat-soft:#edf4ff;
                "
            >

                <div class="division-stat-top">

                    <div class="division-stat-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M3 21h18"/>
                            <path d="M5 21V8l7-5 7 5v13"/>
                            <path d="M9 21v-5h6v5"/>
                            <path d="M9 10h.01"/>
                            <path d="M15 10h.01"/>
                        </svg>

                    </div>


                    <span class="division-stat-badge">
                        Total
                    </span>

                </div>


                <div class="division-stat-label">
                    Total Divisi
                </div>


                <div class="division-stat-number">
                    {{ $totalDivisi }}
                </div>


                <div class="division-stat-note">
                    Seluruh divisi terdaftar
                </div>

            </div>



            {{-- AKTIF --}}

            <div
                class="division-stat-card"
                style="
                    --stat-color:#16a34a;
                    --stat-soft:#ecfdf5;
                "
            >

                <div class="division-stat-top">

                    <div class="division-stat-icon">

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

                    </div>


                    <span class="division-stat-badge">
                        Aktif
                    </span>

                </div>


                <div class="division-stat-label">
                    Divisi Aktif
                </div>


                <div class="division-stat-number">
                    {{ $divisiAktif }}
                </div>


                <div class="division-stat-note">
                    Dapat dipilih peserta
                </div>

            </div>



            {{-- NONAKTIF --}}

            <div
                class="division-stat-card"
                style="
                    --stat-color:#64748b;
                    --stat-soft:#f1f5f9;
                "
            >

                <div class="division-stat-top">

                    <div class="division-stat-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        >
                            <circle cx="12" cy="12" r="8"/>
                            <path d="M8.5 8.5l7 7"/>
                            <path d="M15.5 8.5l-7 7"/>
                        </svg>

                    </div>


                    <span class="division-stat-badge">
                        Nonaktif
                    </span>

                </div>


                <div class="division-stat-label">
                    Divisi Nonaktif
                </div>


                <div class="division-stat-number">
                    {{ $divisiNonaktif }}
                </div>


                <div class="division-stat-note">
                    Tidak ditampilkan peserta
                </div>

            </div>


        </div>



        {{-- =====================================================
             SECTION HEADER
        ====================================================== --}}

        <div class="division-section-header">

            <div>

                <h2 class="division-section-title">
                    Daftar Divisi
                </h2>


                <p class="division-section-description">
                    Kelola informasi dan status setiap divisi.
                </p>

            </div>


            <div
                style="
                    color:#98a2b3;
                    font-size: 12px;
                    font-weight: 700;
                "
            >

                {{ $totalDivisi }} divisi

            </div>

        </div>



        {{-- =====================================================
             EMPTY
        ====================================================== --}}

        @if($divisions->isEmpty())

            <div class="division-empty">

                <div class="division-empty-icon">

                    <svg
                        width="26"
                        height="26"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >

                        <path d="M3 21h18"/>

                        <path
                            d="M5 21V8l7-5 7 5v13"
                        />

                        <path
                            d="M9 21v-5h6v5"
                        />

                    </svg>

                </div>


                <h3 class="division-empty-title">
                    Belum Ada Divisi
                </h3>


                <p class="division-empty-description">

                    Belum ada divisi yang tersedia.
                    Tambahkan divisi pertama untuk mulai
                    menyediakan pilihan bagi peserta magang.

                </p>


                <button
                    type="button"
                    onclick="openCreateModal()"
                    class="add-division-button"
                    style="margin-top:18px;"
                >

                    <svg
                        width="14"
                        height="14"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >
                        <path d="M12 5v14"/>
                        <path d="M5 12h14"/>
                    </svg>

                    Tambah Divisi

                </button>

            </div>


        @else


            {{-- =================================================
                 DIVISION GRID
            ================================================== --}}

            <div class="division-grid">


                @foreach($divisions as $division)

                    <article class="division-card">

                        {{-- FOTO DIVISI --}}

                        <div class="division-image-wrap">

                            @if($division->image)

                                <img
                                    src="{{ asset('storage/' . $division->image) }}"
                                    alt="Foto {{ $division->name }}"
                                    class="division-image"
                                    loading="lazy"
                                >

                                <div class="division-image-overlay"></div>

                                <span class="division-image-badge">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <path d="m21 15-5-5L5 21"/>
                                    </svg>
                                    Foto Divisi
                                </span>

                            @else

                                <div class="division-image-empty">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <path d="m21 15-5-5L5 21"/>
                                    </svg>
                                </div>

                            @endif

                        </div>


                        {{-- ACCENT --}}

                        <div
                            class="
                                division-accent
                                {{ !$division->is_active ? 'inactive' : '' }}
                            "
                        ></div>



                        <div class="division-card-body">


                            {{-- HEADER --}}

                            <div class="division-card-header">


                                <div class="division-card-main">


                                    <div
                                        class="
                                            division-card-icon
                                            {{ $division->is_active
                                                ? 'active'
                                                : 'inactive'
                                            }}
                                        "
                                    >

                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >

                                            <path d="M3 21h18"/>

                                            <path
                                                d="M5 21V8l7-5 7 5v13"
                                            />

                                            <path
                                                d="M9 21v-5h6v5"
                                            />

                                            <path
                                                d="M9 10h.01"
                                            />

                                            <path
                                                d="M15 10h.01"
                                            />

                                        </svg>

                                    </div>



                                    <div class="division-card-title-wrap">


                                        <div class="division-card-title-row">

                                            <h2 class="division-card-title">

                                                {{ $division->name }}

                                            </h2>


                                            @if($division->is_active)

                                                <span
                                                    class="
                                                        division-status
                                                        active
                                                    "
                                                >

                                                    <span
                                                        class="
                                                            division-status-dot
                                                        "
                                                    ></span>

                                                    Aktif

                                                </span>

                                            @else

                                                <span
                                                    class="
                                                        division-status
                                                        inactive
                                                    "
                                                >

                                                    <span
                                                        class="
                                                            division-status-dot
                                                        "
                                                    ></span>

                                                    Nonaktif

                                                </span>

                                            @endif


                                            {{-- KUOTA (PERBAIKAN NO. 5) --}}
                                            <span class="division-status {{ $division->isKuotaPenuh() ? 'kuota-penuh' : 'kuota-tersedia' }}">
                                                <span class="division-status-dot"></span>
                                                {{ $division->kuotaLabel() }}
                                            </span>

                                        </div>


                                        @if($division->category)

                                            <div class="division-category">

                                                {{ $division->category }}

                                            </div>

                                        @endif


                                        <div class="division-jurusan">
                                            <strong>Jurusan terkait:</strong>
                                            {{ $division->daftarJurusan() ? implode(', ', $division->daftarJurusan()) : 'belum diisi (peserta tidak akan ditempatkan otomatis ke divisi ini)' }}
                                        </div>

                                    </div>

                                </div>


                                <span class="division-id">

                                    #{{ $division->id }}

                                </span>

                            </div>



                            {{-- DESCRIPTION --}}

                            <div
                                class="
                                    division-description
                                    {{
                                        !$division->hero_description &&
                                        !$division->program_description
                                            ? 'empty'
                                            : ''
                                    }}
                                "
                            >

                                @if($division->hero_description)

                                    {{ $division->hero_description }}

                                @elseif($division->program_description)

                                    {{ $division->program_description }}

                                @else

                                    Belum ada deskripsi divisi.

                                @endif

                            </div>



                            {{-- META --}}

                            <div class="division-meta">


                                {{-- PENDAFTARAN --}}

                                <div class="division-meta-card">

                                    <div class="division-meta-row">


                                        <div class="division-meta-icon">

                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >

                                                <path d="M4 4h16v16H4z"/>

                                                <path d="M8 8h8"/>

                                                <path d="M8 12h8"/>

                                                <path d="M8 16h5"/>

                                            </svg>

                                        </div>


                                        <div>

                                            <div class="division-meta-label">

                                                Pendaftaran

                                            </div>


                                            <div class="division-meta-value">

                                                {{
                                                    $division
                                                        ->pendaftarans()
                                                        ->count()
                                                }}

                                            </div>

                                        </div>

                                    </div>

                                </div>



                                {{-- SLUG --}}

                                <div class="division-meta-card">


                                    <div class="division-meta-label">
                                        Slug
                                    </div>


                                    <div
                                        class="
                                            division-meta-value
                                            slug
                                        "
                                        title="{{ $division->slug }}"
                                    >

                                        {{ $division->slug }}

                                    </div>


                                </div>


                            </div>



                            {{-- ACTIONS --}}

                            <div class="division-actions">


                                {{-- EDIT --}}

                                <button
                                    type="button"
                                    onclick="openEditModal({{ $division->id }})"
                                    class="
                                        division-action
                                        edit
                                    "
                                >

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >

                                        <path
                                            d="M12 20h9"
                                        />

                                        <path
                                            d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"
                                        />

                                    </svg>

                                    Edit

                                </button>



                                {{-- TOGGLE --}}

                                <form
                                    action="{{
                                        route(
                                            'admin.divisi.toggle',
                                            $division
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
                                            division-action
                                            {{
                                                $division->is_active
                                                    ? 'toggle-off'
                                                    : 'toggle-on'
                                            }}
                                        "
                                        style="width:100%;"
                                    >

                                        @if($division->is_active)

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
                                                    r="8"
                                                />

                                                <path d="M8 8l8 8"/>

                                            </svg>

                                            Nonaktifkan

                                        @else

                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2.2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >

                                                <path
                                                    d="m5 12 4 4L19 6"
                                                />

                                            </svg>

                                            Aktifkan

                                        @endif

                                    </button>

                                </form>



                                {{-- TANDAI KUOTA (PERBAIKAN NO. 5) --}}

                                <form
                                    action="{{ route('admin.divisi.kuota', $division) }}"
                                    method="POST"
                                    class="division-kuota-form"
                                >
                                    @csrf
                                    @method('PUT')

                                    <button
                                        type="submit"
                                        class="division-action kuota {{ $division->isKuotaPenuh() ? 'is-penuh' : '' }}"
                                    >
                                        {{ $division->isKuotaPenuh() ? 'Tandai Kuota Tersedia' : 'Tandai Kuota Penuh' }}
                                    </button>
                                </form>



                                {{-- DELETE --}}

                                @if(
                                    $division
                                        ->pendaftarans()
                                        ->count() === 0
                                )

                                    <form
                                        action="{{
                                            route(
                                                'admin.divisi.destroy',
                                                $division
                                            )
                                        }}"
                                        method="POST"
                                        style="margin:0;"
                                        onsubmit="return confirm(
                                            'Yakin ingin menghapus divisi {{ addslashes($division->name) }}?'
                                        )"
                                    >

                                        @csrf

                                        @method('DELETE')


                                        <button
                                            type="submit"
                                            class="
                                                division-action
                                                delete
                                            "
                                            style="width:100%;"
                                        >

                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >

                                                <path
                                                    d="M4 7h16"
                                                />

                                                <path
                                                    d="M10 11v6"
                                                />

                                                <path
                                                    d="M14 11v6"
                                                />

                                                <path
                                                    d="M5 7l1 14h12l1-14"
                                                />

                                                <path
                                                    d="M9 7V4h6v3"
                                                />

                                            </svg>

                                            Hapus

                                        </button>

                                    </form>

                                @else

                                    <span
                                        class="
                                            division-action
                                            disabled
                                        "
                                        title="Divisi memiliki data pendaftaran"
                                    >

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
                                                y="10"
                                                width="14"
                                                height="10"
                                                rx="2"
                                            />

                                            <path
                                                d="M8 10V7a4 4 0 0 1 8 0v3"
                                            />

                                        </svg>

                                        Terkunci

                                    </span>

                                @endif


                            </div>


                        </div>

                    </article>

                @endforeach


            </div>

        @endif


    </div>

</div>



{{-- =========================================================
     CREATE MODAL
========================================================= --}}

<div
    id="createModal"
    class="division-modal"
>

    <div
        class="division-modal-backdrop"
        onclick="closeCreateModal()"
    ></div>


    <div class="division-modal-container">

        <div class="division-modal-card">


            {{-- HEADER --}}

            <div class="division-modal-header">

                <div class="division-modal-heading">

                    <div class="division-modal-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                        >
                            <path d="M12 5v14"/>
                            <path d="M5 12h14"/>
                        </svg>

                    </div>


                    <div>

                        <h2 class="division-modal-title">
                            Tambah Divisi
                        </h2>


                        <p class="division-modal-subtitle">
                            Tambahkan divisi baru untuk program magang.
                        </p>

                    </div>

                </div>


                <button
                    type="button"
                    onclick="closeCreateModal()"
                    class="division-modal-close"
                    aria-label="Tutup"
                >

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >
                        <path d="M6 6l12 12"/>
                        <path d="M18 6 6 18"/>
                    </svg>

                </button>

            </div>



            {{-- FORM --}}

            <form
                action="{{ route('admin.divisi.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="division-form"
            >

                @csrf


                <div class="division-form-grid">


                    {{-- NAMA --}}

                    <div class="division-form-field full">

                        <label
                            for="create_name"
                            class="division-form-label"
                        >
                            Nama Divisi
                            <span class="division-form-required">*</span>
                        </label>


                        <input
                            type="text"
                            id="create_name"
                            name="name"
                            required
                            placeholder="Contoh: Bidang Informatika"
                            class="division-input"
                        >

                    </div>



                    {{-- CATEGORY --}}

                    <div class="division-form-field full">

                        <label
                            for="create_category"
                            class="division-form-label"
                        >
                            Kategori
                        </label>


                        <input
                            type="text"
                            id="create_category"
                            name="category"
                            placeholder="Contoh: Teknologi Informasi"
                            class="division-input"
                        >

                    </div>



                    {{-- HERO DESCRIPTION --}}

                    <div class="division-form-field full">

                        <label
                            for="create_hero_description"
                            class="division-form-label"
                        >
                            Deskripsi Singkat
                        </label>


                        <textarea
                            id="create_hero_description"
                            name="hero_description"
                            rows="3"
                            placeholder="Deskripsi singkat mengenai divisi..."
                            class="division-input"
                        ></textarea>

                    </div>



                    {{-- PROGRAM DESCRIPTION --}}

                    <div class="division-form-field full">

                        <label
                            for="create_program_description"
                            class="division-form-label"
                        >
                            Deskripsi Program
                        </label>


                        <textarea
                            id="create_program_description"
                            name="program_description"
                            rows="4"
                            placeholder="Jelaskan program magang di divisi ini..."
                            class="division-input"
                        ></textarea>

                    </div>



                    {{-- DUTIES --}}

                    <div class="division-form-field">

                        <label
                            for="create_duties"
                            class="division-form-label"
                        >
                            Tugas
                        </label>


                        <textarea
                            id="create_duties"
                            name="duties"
                            rows="5"
                            placeholder="Satu tugas per baris..."
                            class="division-input"
                        ></textarea>


                        <p class="division-helper">

                            Contoh:
                            Mengelola website
                            <br>
                            Membantu pengembangan aplikasi

                        </p>

                    </div>



                    {{-- QUALIFICATION --}}

                    <div class="division-form-field">

                        <label
                            for="create_qualification"
                            class="division-form-label"
                        >
                            Kualifikasi
                        </label>


                        <textarea
                            id="create_qualification"
                            name="qualification"
                            rows="5"
                            placeholder="Satu kualifikasi per baris..."
                            class="division-input"
                        ></textarea>

                    </div>



                    {{-- REQUIREMENTS --}}

                    <div class="division-form-field">

                        <label
                            for="create_requirements"
                            class="division-form-label"
                        >
                            Persyaratan
                        </label>


                        <textarea
                            id="create_requirements"
                            name="requirements"
                            rows="5"
                            placeholder="Satu persyaratan per baris..."
                            class="division-input"
                        ></textarea>

                    </div>



                    {{-- BENEFITS --}}

                    <div class="division-form-field">

                        <label
                            for="create_benefits"
                            class="division-form-label"
                        >
                            Benefit
                        </label>


                        <textarea
                            id="create_benefits"
                            name="benefits"
                            rows="5"
                            placeholder="Satu benefit per baris..."
                            class="division-input"
                        ></textarea>

                    </div>



                    {{-- JURUSAN TERKAIT (PERBAIKAN NO. 6) --}}

                    <div class="division-form-field full">

                        <label
                            for="create_jurusan_terkait"
                            class="division-form-label"
                        >
                            Jurusan Terkait
                        </label>

                        <textarea
                            id="create_jurusan_terkait"
                            name="jurusan_terkait"
                            rows="3"
                            placeholder="Contoh: Informatika, Sistem Informasi, Rekayasa Perangkat Lunak"
                            class="division-input"
                        >{{ old('jurusan_terkait') }}</textarea>

                        <p class="division-helper">
                            Pisahkan dengan koma atau baris baru. Peserta dengan jurusan yang sesuai
                            akan ditempatkan otomatis ke divisi ini selama kuota belum penuh.
                        </p>

                    </div>



                    {{-- FOTO DIVISI --}}

                    <div class="division-form-field full">

                        <label class="division-form-label">
                            Foto Divisi
                        </label>

                        <div class="division-upload">

                            <input
                                type="file"
                                id="create_image"
                                name="image"
                                class="division-upload-input"
                                accept="image/jpeg,image/png,image/webp"
                                onchange="previewDivisionImage(this, 'createImagePreview', 'createImagePreviewImg', 'createImageFileName', 'createUploadBox')"
                            >

                            <label
                                for="create_image"
                                class="division-upload-label"
                                id="createUploadBox"
                            >
                                <div class="division-upload-content">
                                    <div class="division-upload-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 16V4"/>
                                            <path d="m7 9 5-5 5 5"/>
                                            <path d="M4 20h16"/>
                                        </svg>
                                    </div>
                                    <div class="division-upload-title">Pilih foto divisi</div>
                                    <div class="division-upload-description">JPG, JPEG, PNG, atau WEBP • Maksimal 2 MB</div>
                                </div>
                            </label>

                            <div id="createImagePreview" class="division-upload-preview">
                                <img id="createImagePreviewImg" src="" alt="Preview foto divisi">
                                <div class="division-upload-preview-overlay">
                                    <span id="createImageFileName" class="division-upload-preview-name"></span>
                                    <button type="button" class="division-upload-change" onclick="document.getElementById('create_image').click()">Ganti Foto</button>
                                </div>
                            </div>

                        </div>

                        <p class="division-helper">
                            Gunakan foto yang mewakili bidang atau aktivitas divisi agar tampilan lebih menarik.
                        </p>

                    </div>


                    {{-- ACTIVE --}}

                    <div class="division-form-field full">

                        <label class="division-active-box">

                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                checked
                            >


                            <div>

                                <div class="division-active-title">
                                    Aktifkan divisi
                                </div>


                                <div class="division-active-description">
                                    Divisi dapat langsung dipilih peserta.
                                </div>

                            </div>

                        </label>

                    </div>



                    {{-- KUOTA PENUH (PERBAIKAN NO. 5) --}}

                    <div class="division-form-field full">

                        <label class="division-active-box">

                            <input
                                type="checkbox"
                                
                                name="kuota_penuh"
                                value="1"
                                @checked(old('kuota_penuh'))
                            >

                            <div>

                                <div class="division-active-title">
                                    Kuota penuh
                                </div>

                                <div class="division-active-description">
                                    Divisi tidak menerima penempatan baru dari sistem.
                                </div>

                            </div>

                        </label>

                    </div>


                </div>



                {{-- FOOTER --}}

                <div class="division-modal-footer">

                    <button
                        type="button"
                        onclick="closeCreateModal()"
                        class="modal-button cancel"
                    >
                        Batal
                    </button>


                    <button
                        type="submit"
                        class="modal-button submit"
                    >

                        <svg
                            width="13"
                            height="13"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                        >
                            <path d="m5 12 4 4L19 6"/>
                        </svg>

                        Simpan Divisi

                    </button>

                </div>


            </form>

        </div>

    </div>

</div>



{{-- =========================================================
     EDIT MODAL
========================================================= --}}

<div
    id="editModal"
    class="division-modal"
>

    <div
        class="division-modal-backdrop"
        onclick="closeEditModal()"
    ></div>


    <div class="division-modal-container">

        <div class="division-modal-card">


            {{-- HEADER --}}

            <div class="division-modal-header">

                <div class="division-modal-heading">

                    <div class="division-modal-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >

                            <path
                                d="M12 20h9"
                            />

                            <path
                                d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"
                            />

                        </svg>

                    </div>


                    <div>

                        <h2 class="division-modal-title">
                            Edit Divisi
                        </h2>


                        <p class="division-modal-subtitle">
                            Perbarui informasi divisi.
                        </p>

                    </div>

                </div>


                <button
                    type="button"
                    onclick="closeEditModal()"
                    class="division-modal-close"
                    aria-label="Tutup"
                >

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >
                        <path d="M6 6l12 12"/>
                        <path d="M18 6 6 18"/>
                    </svg>

                </button>

            </div>



            {{-- FORM --}}

            <form
                id="editDivisionForm"
                method="POST"
                enctype="multipart/form-data"
                class="division-form"
            >

                @csrf

                @method('PUT')


                <div class="division-form-grid">


                    {{-- NAMA --}}

                    <div class="division-form-field full">

                        <label
                            for="edit_name"
                            class="division-form-label"
                        >
                            Nama Divisi
                            <span class="division-form-required">*</span>
                        </label>


                        <input
                            type="text"
                            id="edit_name"
                            name="name"
                            required
                            class="division-input"
                        >

                    </div>



                    {{-- CATEGORY --}}

                    <div class="division-form-field full">

                        <label
                            for="edit_category"
                            class="division-form-label"
                        >
                            Kategori
                        </label>


                        <input
                            type="text"
                            id="edit_category"
                            name="category"
                            class="division-input"
                        >

                    </div>



                    {{-- HERO DESCRIPTION --}}

                    <div class="division-form-field full">

                        <label
                            for="edit_hero_description"
                            class="division-form-label"
                        >
                            Deskripsi Singkat
                        </label>


                        <textarea
                            id="edit_hero_description"
                            name="hero_description"
                            rows="3"
                            class="division-input"
                        ></textarea>

                    </div>



                    {{-- PROGRAM DESCRIPTION --}}

                    <div class="division-form-field full">

                        <label
                            for="edit_program_description"
                            class="division-form-label"
                        >
                            Deskripsi Program
                        </label>


                        <textarea
                            id="edit_program_description"
                            name="program_description"
                            rows="4"
                            class="division-input"
                        ></textarea>

                    </div>



                    {{-- DUTIES --}}

                    <div class="division-form-field">

                        <label
                            for="edit_duties"
                            class="division-form-label"
                        >
                            Tugas
                        </label>


                        <textarea
                            id="edit_duties"
                            name="duties"
                            rows="5"
                            class="division-input"
                        ></textarea>

                    </div>



                    {{-- QUALIFICATION --}}

                    <div class="division-form-field">

                        <label
                            for="edit_qualification"
                            class="division-form-label"
                        >
                            Kualifikasi
                        </label>


                        <textarea
                            id="edit_qualification"
                            name="qualification"
                            rows="5"
                            class="division-input"
                        ></textarea>

                    </div>



                    {{-- REQUIREMENTS --}}

                    <div class="division-form-field">

                        <label
                            for="edit_requirements"
                            class="division-form-label"
                        >
                            Persyaratan
                        </label>


                        <textarea
                            id="edit_requirements"
                            name="requirements"
                            rows="5"
                            class="division-input"
                        ></textarea>

                    </div>



                    {{-- BENEFITS --}}

                    <div class="division-form-field">

                        <label
                            for="edit_benefits"
                            class="division-form-label"
                        >
                            Benefit
                        </label>


                        <textarea
                            id="edit_benefits"
                            name="benefits"
                            rows="5"
                            class="division-input"
                        ></textarea>

                    </div>



                    {{-- JURUSAN TERKAIT (PERBAIKAN NO. 6) --}}

                    <div class="division-form-field full">

                        <label
                            for="edit_jurusan_terkait"
                            class="division-form-label"
                        >
                            Jurusan Terkait
                        </label>

                        <textarea
                            id="edit_jurusan_terkait"
                            name="jurusan_terkait"
                            rows="3"
                            placeholder="Contoh: Informatika, Sistem Informasi, Rekayasa Perangkat Lunak"
                            class="division-input"
                        ></textarea>

                        <p class="division-helper">
                            Pisahkan dengan koma atau baris baru. Peserta dengan jurusan yang sesuai
                            akan ditempatkan otomatis ke divisi ini selama kuota belum penuh.
                        </p>

                    </div>



                    {{-- FOTO DIVISI --}}

                    <div class="division-form-field full">

                        <label class="division-form-label">
                            Foto Divisi
                        </label>

                        <div id="editCurrentImage" class="division-current-image">
                            <img id="editCurrentImageImg" src="" alt="Foto divisi saat ini">
                            <div class="division-current-image-info">
                                <div class="division-current-image-title">Foto saat ini</div>
                                <div class="division-current-image-description">Upload foto baru jika ingin menggantinya.</div>
                            </div>
                        </div>

                        <div class="division-upload">

                            <input
                                type="file"
                                id="edit_image"
                                name="image"
                                class="division-upload-input"
                                accept="image/jpeg,image/png,image/webp"
                                onchange="previewDivisionImage(this, 'editImagePreview', 'editImagePreviewImg', 'editImageFileName', 'editUploadBox')"
                            >

                            <label
                                for="edit_image"
                                class="division-upload-label"
                                id="editUploadBox"
                            >
                                <div class="division-upload-content">
                                    <div class="division-upload-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 16V4"/>
                                            <path d="m7 9 5-5 5 5"/>
                                            <path d="M4 20h16"/>
                                        </svg>
                                    </div>
                                    <div class="division-upload-title">Pilih foto baru</div>
                                    <div class="division-upload-description">Kosongkan jika ingin mempertahankan foto saat ini.</div>
                                </div>
                            </label>

                            <div id="editImagePreview" class="division-upload-preview">
                                <img id="editImagePreviewImg" src="" alt="Preview foto baru">
                                <div class="division-upload-preview-overlay">
                                    <span id="editImageFileName" class="division-upload-preview-name"></span>
                                    <button type="button" class="division-upload-change" onclick="document.getElementById('edit_image').click()">Ganti Foto</button>
                                </div>
                            </div>

                        </div>

                        <p class="division-helper">
                            JPG, JPEG, PNG, atau WEBP • Maksimal 2 MB.
                        </p>

                    </div>


                    {{-- ACTIVE --}}

                    <div class="division-form-field full">

                        <label class="division-active-box">

                            <input
                                type="checkbox"
                                id="edit_is_active"
                                name="is_active"
                                value="1"
                            >


                            <div>

                                <div class="division-active-title">
                                    Divisi aktif
                                </div>


                                <div class="division-active-description">
                                    Peserta dapat melihat divisi ini.
                                </div>

                            </div>

                        </label>

                    </div>



                    {{-- KUOTA PENUH (PERBAIKAN NO. 5) --}}

                    <div class="division-form-field full">

                        <label class="division-active-box">

                            <input
                                type="checkbox"
                                id="edit_kuota_penuh"
                                name="kuota_penuh"
                                value="1"
                                
                            >

                            <div>

                                <div class="division-active-title">
                                    Kuota penuh
                                </div>

                                <div class="division-active-description">
                                    Divisi tidak menerima penempatan baru dari sistem.
                                </div>

                            </div>

                        </label>

                    </div>


                </div>



                {{-- FOOTER --}}

                <div class="division-modal-footer">

                    <button
                        type="button"
                        onclick="closeEditModal()"
                        class="modal-button cancel"
                    >
                        Batal
                    </button>


                    <button
                        type="submit"
                        class="modal-button submit"
                    >

                        <svg
                            width="13"
                            height="13"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="m5 12 4 4L19 6"/>
                        </svg>

                        Simpan Perubahan

                    </button>

                </div>


            </form>

        </div>

    </div>

</div>



{{-- =========================================================
     JAVASCRIPT
     LOGIC TETAP
========================================================= --}}

<script>

    const divisions = @json($divisions);


    /* =========================================================
       IMAGE PREVIEW
    ========================================================= */

    function previewDivisionImage(input, previewId, imageId, fileNameId, uploadBoxId) {

        const file = input.files && input.files[0];
        const preview = document.getElementById(previewId);
        const image = document.getElementById(imageId);
        const fileName = document.getElementById(fileNameId);
        const uploadBox = document.getElementById(uploadBoxId);

        if (!file) {
            if (preview) preview.classList.remove('show');
            if (uploadBox) uploadBox.style.display = '';
            return;
        }

        if (!file.type.startsWith('image/')) {
            alert('File yang dipilih harus berupa gambar.');
            input.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            input.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            if (image) image.src = event.target.result;
            if (fileName) fileName.textContent = file.name;
            if (uploadBox) uploadBox.style.display = 'none';
            if (preview) preview.classList.add('show');
        };

        reader.readAsDataURL(file);
    }


    function resetCreateImage() {
        const input = document.getElementById('create_image');
        const preview = document.getElementById('createImagePreview');
        const uploadBox = document.getElementById('createUploadBox');

        if (input) input.value = '';
        if (preview) preview.classList.remove('show');
        if (uploadBox) uploadBox.style.display = '';
    }


    function resetEditImage() {
        const input = document.getElementById('edit_image');
        const preview = document.getElementById('editImagePreview');
        const uploadBox = document.getElementById('editUploadBox');

        if (input) input.value = '';
        if (preview) preview.classList.remove('show');
        if (uploadBox) uploadBox.style.display = '';
    }


    /* =========================================================
       CREATE MODAL
    ========================================================= */

    function openCreateModal() {

        const modal =
            document.getElementById('createModal');

        if (!modal) {

            return;

        }

        resetCreateImage();

        modal.classList.add('show');

        document.body.style.overflow = 'hidden';

        setTimeout(() => {

            const input =
                document.getElementById('create_name');

            if (input) {

                input.focus();

            }

        }, 100);

    }


    function closeCreateModal() {

        const modal =
            document.getElementById('createModal');

        if (!modal) {

            return;

        }

        modal.classList.remove('show');

        resetCreateImage();

        document.body.style.overflow = '';

    }


    /* =========================================================
       EDIT MODAL
    ========================================================= */

    function openEditModal(id) {

        const division =
            divisions.find(
                item =>
                    Number(item.id) === Number(id)
            );


        if (!division) {

            alert(
                'Data divisi tidak ditemukan.'
            );

            return;

        }


        /* FORM ACTION */

        const form =
            document.getElementById(
                'editDivisionForm'
            );


        if (form) {

            form.action =
                "{{ url('/admin/divisi') }}/" +
                division.id;

        }


        /* NAME */

        const nameInput =
            document.getElementById(
                'edit_name'
            );


        if (nameInput) {

            nameInput.value =
                division.name ?? '';

        }


        /* CATEGORY */

        const categoryInput =
            document.getElementById(
                'edit_category'
            );


        if (categoryInput) {

            categoryInput.value =
                division.category ?? '';

        }


        /* HERO DESCRIPTION */

        const heroDescription =
            document.getElementById(
                'edit_hero_description'
            );


        if (heroDescription) {

            heroDescription.value =
                division.hero_description ?? '';

        }


        /* PROGRAM DESCRIPTION */

        const programDescription =
            document.getElementById(
                'edit_program_description'
            );


        if (programDescription) {

            programDescription.value =
                division.program_description ?? '';

        }


        /* DUTIES */

        const duties =
            document.getElementById(
                'edit_duties'
            );


        if (duties) {

            duties.value =
                Array.isArray(
                    division.duties
                )
                    ? division.duties.join('\n')
                    : '';

        }


        /* QUALIFICATION */

        const qualification =
            document.getElementById(
                'edit_qualification'
            );


        if (qualification) {

            qualification.value =
                Array.isArray(
                    division.qualification
                )
                    ? division.qualification.join('\n')
                    : '';

        }


        /* REQUIREMENTS */

        const requirements =
            document.getElementById(
                'edit_requirements'
            );


        if (requirements) {

            requirements.value =
                Array.isArray(
                    division.requirements
                )
                    ? division.requirements.join('\n')
                    : '';

        }


        /* BENEFITS */

        const benefits =
            document.getElementById(
                'edit_benefits'
            );


        if (benefits) {

            benefits.value =
                Array.isArray(
                    division.benefits
                )
                    ? division.benefits.join('\n')
                    : '';

        }


        /* JURUSAN TERKAIT */

        const jurusanTerkait =
            document.getElementById(
                'edit_jurusan_terkait'
            );

        if (jurusanTerkait) {
            jurusanTerkait.value =
                Array.isArray(
                    division.jurusan_terkait
                )
                    ? division.jurusan_terkait.join(', ')
                    : '';
        }


        /* KUOTA PENUH */

        const kuotaPenuh =
            document.getElementById(
                'edit_kuota_penuh'
            );

        if (kuotaPenuh) {
            kuotaPenuh.checked =
                Boolean(
                    division.kuota_penuh
                );
        }


        /* CURRENT IMAGE */

        const currentImageBox =
            document.getElementById('editCurrentImage');

        const currentImage =
            document.getElementById('editCurrentImageImg');

        resetEditImage();

        if (currentImageBox && currentImage) {

            if (division.image) {
                currentImage.src =
                    "{{ asset('storage') }}/" +
                    division.image;

                currentImageBox.classList.add('show');
            } else {
                currentImage.src = '';
                currentImageBox.classList.remove('show');
            }
        }


        /* STATUS */

        const active =
            document.getElementById(
                'edit_is_active'
            );


        if (active) {

            active.checked =
                Boolean(
                    division.is_active
                );

        }


        /* SHOW */

        const modal =
            document.getElementById(
                'editModal'
            );


        if (!modal) {

            return;

        }


        modal.classList.add('show');

        document.body.style.overflow = 'hidden';


        setTimeout(() => {

            if (nameInput) {

                nameInput.focus();

            }

        }, 100);

    }


    function closeEditModal() {

        const modal =
            document.getElementById(
                'editModal'
            );


        if (!modal) {

            return;

        }


        modal.classList.remove('show');

        resetEditImage();

        const currentImageBox =
            document.getElementById('editCurrentImage');

        if (currentImageBox) {
            currentImageBox.classList.remove('show');
        }

        document.body.style.overflow = '';

    }


    /* =========================================================
       ESC KEY
    ========================================================= */

    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape'
            ) {

                closeCreateModal();

                closeEditModal();

            }

        }
    );

</script>

@endsection