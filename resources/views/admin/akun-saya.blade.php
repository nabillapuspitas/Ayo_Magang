@extends('layouts.admin')

@section('title', 'Akun Saya')

@section('page-title', 'Akun Saya')

@section('content')

@include('partials.pengaturan-style')

<div class="ps-wrap">

    @include('partials.panel-banner', [
        'kicker' => 'Akun Saya',
        'judul' => $user->name,
        'deskripsi' => $user->email . ' · Level ' . $user->roleLabel() . '. Ganti password secara berkala agar akun pengelola tetap aman.',
    ])

    @if(session('success'))
        <div class="ps-flash ok">{{ session('success') }}</div>
    @endif

    <div class="ps-grid">
        <section class="ps-card">
            <div class="ps-head">
                <span class="ps-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></span>
                <div>
                    <h2 class="ps-judul">Ganti Password</h2>
                    <p class="ps-sub">Masukkan password lama, lalu password baru dua kali.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.akun-saya.password') }}" class="ps-body">
                @csrf
                @method('PUT')

                @foreach([
                    ['current_password', 'Password lama', 'current-password'],
                    ['password', 'Password baru', 'new-password'],
                    ['password_confirmation', 'Ulangi password baru', 'new-password'],
                ] as [$k, $label, $ac])
                    <div class="ps-field">
                        <label for="{{ $k }}">{{ $label }}</label>
                        <input type="password" id="{{ $k }}" name="{{ $k }}" autocomplete="{{ $ac }}" required>
                        @error($k) <div class="ps-err">{{ $message }}</div> @enderror
                    </div>
                @endforeach

                <div class="ps-aksi">
                    <button type="submit" class="ps-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                        Simpan Password Baru
                    </button>
                </div>
            </form>
        </section>

        <section class="ps-card">
            <div class="ps-head">
                <span class="ps-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4 6v6c0 5 3.4 8.4 8 9 4.6-.6 8-4 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg></span>
                <div>
                    <h2 class="ps-judul">Tips Password Aman</h2>
                    <p class="ps-sub">Akun pengelola bisa mengubah data seluruh peserta.</p>
                </div>
            </div>
            <div class="ps-body">
                <ul class="ps-tips">
                    <li>Minimal 8 karakter, campuran huruf dan angka.</li>
                    <li>Jangan memakai password bawaan seperti <code>admin123</code> atau <code>admin12345</code>.</li>
                    <li>Jangan memakai password yang sama dengan email atau media sosial.</li>
                    <li>Jangan bagikan password lewat chat. Bila lupa, minta Super Admin melakukan reset.</li>
                </ul>
            </div>
        </section>
    </div>
</div>

@endsection
