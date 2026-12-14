{{--
    BAGIAN-BAGIAN LANDING PAGE (di bawah hero)
    Gaya disamakan dengan hero: panel membulat, bento grid,
    judul besar dengan "chip" ikon, warna biru Diskominfo.
--}}
@php
    $ikon = [
        'panah' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>',
        'topi' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V16c3 2 9 2 12 0v-5.5"/></svg>',
        'gedung' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-5h6v5"/></svg>',
        'cek' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>',
        'grafik' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/></svg>',
        'orang' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>',
        'perisai' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg>',
        'bintang' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="m12 3 2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.6 6.6 19.5l1.2-6L3.3 9.3l6.1-.7L12 3Z"/></svg>',
        'info' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>',
    ];
    $langkah = [
        ['no' => '01', 'tag' => 'Mulai', 'judul' => 'Daftar Akun', 'teks' => 'Buat akun dengan email dan nomor WhatsApp aktif, lalu verifikasi email.', 'ikon' => 'orang'],
        ['no' => '02', 'tag' => 'Kirim', 'judul' => 'Kirim Pendaftaran', 'teks' => 'Lengkapi profil termasuk jurusan, lalu unggah surat pengantar dalam format PDF.', 'ikon' => 'topi'],
        ['no' => '03', 'tag' => 'Penempatan', 'judul' => 'Penempatan Divisi', 'teks' => 'Kamu ditempatkan otomatis sesuai jurusan. Jika kuota penuh, Sekretariat yang menentukan.', 'ikon' => 'gedung'],
        ['no' => '04', 'tag' => 'Selesai', 'judul' => 'Verifikasi & Konfirmasi', 'teks' => 'Admin memeriksa pendaftaran. Hasil dan surat balasan dikirim lewat email dan WhatsApp.', 'ikon' => 'cek'],
    ];
@endphp

@include('partials.landing-sections-style')


{{-- pita berjalan: divisi & keunggulan --}}
        @php
            $pita = collect($divisions)->map(fn ($d) => ['ikon' => 'divisi', 'teks' => $d->name])
                ->merge([
                    ['ikon' => 'cek', 'teks' => 'Penempatan sesuai jurusan'],
                    ['ikon' => 'surat', 'teks' => 'Surat balasan resmi'],
                    ['ikon' => 'sertifikat', 'teks' => 'Sertifikat magang'],
                    ['ikon' => 'notif', 'teks' => 'Notifikasi email & WhatsApp'],
                ])
                ->values();
        @endphp

        <section class="lp-marquee" aria-label="Divisi dan keunggulan program">
            <div class="lp-marquee-track">
                @foreach([0, 1] as $salinan)
                    <ul class="lp-marquee-group" @if($salinan) aria-hidden="true" @endif>
                        @foreach($pita as $item)
                            <li class="lp-marquee-item">
                                <span class="lp-marquee-icon">
                                    @if($item['ikon'] === 'divisi')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/></svg>
                                    @elseif($item['ikon'] === 'cek')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
                                    @elseif($item['ikon'] === 'surat')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                                    @elseif($item['ikon'] === 'sertifikat')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="6"/><path d="M8.5 13.5 7 22l5-3 5 3-1.5-8.5"/></svg>
                                    @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>
                                    @endif
                                </span>
                                {{ $item['teks'] }}
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </section>


{{-- =====================================================
     TENTANG — bento
====================================================== --}}
<section class="lp2-section" id="tentang">
    <div class="lp2-container">
        <div class="lp2-head">
            <span class="lp2-kicker">Tentang Program</span>
            <h2 class="lp2-h2">
                Program magang yang
                <span class="lp2-chip">{!! $ikon['topi'] !!}</span>
                nyata dan terarah,
                <span class="lp2-muted">ditempatkan
                <span class="lp2-chip alt">{!! $ikon['cek'] !!}</span>
                sesuai jurusanmu</span>
            </h2>
        </div>

        <div class="lp2-bento">
            <article class="lp2-card lp2-card-sky lp2-span-rows">
                <span class="lp2-cloud a"></span>
                <span class="lp2-cloud b"></span>
                <div class="lp2-card-top">
                    <span class="lp2-logo">Diskominfo Grobogan</span>
                    <span class="lp2-round">{!! $ikon['gedung'] !!}</span>
                </div>
                <div class="lp2-sky-art">
                    @include('partials.ilustrasi-magang')
                </div>
                <div class="lp2-float">
                    <span class="lp2-float-num stat-number">{{ number_format($divisiAktif ?? 0) }}</span>
                    <span class="lp2-float-text">divisi aktif tempat peserta ditempatkan sesuai jurusan</span>
                </div>
            </article>

            <article class="lp2-card lp2-card-soft">
                <span class="lp2-label">Total Pendaftar</span>
                <span class="lp2-big stat-number">{{ number_format($totalPendaftar ?? 0, 0, ',', '.') }}</span>
                <p class="lp2-text">Mahasiswa dan siswa yang sudah mendaftar melalui portal ini.</p>
                <div class="lp2-avatars" aria-hidden="true">
                    <i>M</i><i>A</i><i>G</i><i>+</i>
                </div>
            </article>

            <article class="lp2-card lp2-card-accent">
                <div class="lp2-card-top">
                    <span class="lp2-label">Pendaftaran Diterima</span>
                    <span class="lp2-round light">{!! $ikon['cek'] !!}</span>
                </div>
                <span class="lp2-big stat-number">{{ number_format($totalDiterima ?? 0, 0, ',', '.') }}</span>
                <p class="lp2-text">Peserta yang sudah diterima dan mendapat surat balasan resmi.</p>
            </article>

            <article class="lp2-card lp2-card-navy">
                <div class="lp2-card-top">
                    <span class="lp2-label">Total Alumni</span>
                    <span class="lp2-round glass">{!! $ikon['topi'] !!}</span>
                </div>
                <span class="lp2-big stat-number">{{ number_format($totalAlumni ?? 0, 0, ',', '.') }}</span>
                <p class="lp2-text">Alumni yang telah menyelesaikan program magang.</p>
            </article>

            <article class="lp2-card lp2-card-white">
                <span class="lp2-label">Kenapa magang di sini?</span>
                <ul class="lp2-feature-list">
                    <li><span>{!! $ikon['perisai'] !!}</span><div><b>Lingkungan Profesional</b>Mengenal proses kerja dan tanggung jawab di instansi pemerintahan.</div></li>
                    <li><span>{!! $ikon['grafik'] !!}</span><div><b>Pengembangan Kompetensi</b>Menerapkan ilmu dan keterampilan sesuai bidang divisi.</div></li>
                    <li><span>{!! $ikon['topi'] !!}</span><div><b>Penempatan Sesuai Jurusan</b>Divisi ditentukan otomatis sesuai jurusanmu.</div></li>
                </ul>
            </article>
        </div>
    </div>
</section>

{{-- =====================================================
     DIVISI
====================================================== --}}
<section class="lp2-section lp2-tint" id="divisi">
    <div class="lp2-container">
        <div class="lp2-head lp2-head-split">
            <div>
                <span class="lp2-kicker">Pilihan Divisi</span>
                <h2 class="lp2-h2 left">
                    Temukan divisi
                    <span class="lp2-chip">{!! $ikon['gedung'] !!}</span>
                    yang sesuai
                    <span class="lp2-muted">dengan bidang studimu</span>
                </h2>
            </div>
            <p class="lp2-lead">
                Kenali setiap divisi beserta status kuotanya. Peserta tidak memilih
                divisi sendiri: penempatan ditentukan sesuai jurusan.
            </p>
        </div>

        <div class="lp2-div-grid division-grid">
            @forelse($divisions as $division)
                <article class="lp2-div-card division-card">
                    <div class="lp2-div-media">
                        @if($division->image)
                            <img src="{{ asset('storage/' . $division->image) }}" alt="{{ $division->name }}" loading="lazy">
                        @else
                            <div class="lp2-div-empty">
                                <span class="lp2-cloud a"></span>
                                <span class="lp2-div-letter">{{ mb_strtoupper(mb_substr(trim(preg_replace('/^Bidang\s+/i', '', $division->name)), 0, 1)) }}</span>
                            </div>
                        @endif
                        <span class="lp2-div-status {{ $division->isKuotaPenuh() ? 'penuh' : '' }}">
                            <i></i>{{ $division->kuotaLabel() }}
                        </span>
                    </div>
                    <div class="lp2-div-body">
                        @if($division->category)
                            <span class="lp2-div-cat">{{ $division->category }}</span>
                        @endif
                        <h3 class="lp2-div-name">{{ $division->name }}</h3>
                        <p class="lp2-div-desc">
                            {{ $division->hero_description ?: $division->program_description ?: 'Informasi program magang tersedia pada divisi ini.' }}
                        </p>
                        @if($division->daftarJurusan())
                            <div class="lp2-tags">
                                @foreach(array_slice($division->daftarJurusan(), 0, 3) as $j)
                                    <span>{{ $j }}</span>
                                @endforeach
                                @if(count($division->daftarJurusan()) > 3)
                                    <span>+{{ count($division->daftarJurusan()) - 3 }}</span>
                                @endif
                            </div>
                        @endif
                        <a href="{{ route('divisi.publik', $division) }}" class="lp2-div-link">
                            Lihat Detail Divisi
                            <b>{!! $ikon['panah'] !!}</b>
                        </a>
                    </div>
                </article>
            @empty
                <div class="lp2-empty">Belum terdapat divisi aktif yang tersedia untuk ditampilkan.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- =====================================================
     ALUR PENDAFTARAN — panel biru seperti hero
====================================================== --}}
<section class="lp2-panel-wrap" id="alur">
    <div class="lp2-panel">
        <span class="lp2-cloud a"></span>
        <span class="lp2-cloud b"></span>
        <div class="lp2-container">
            <div class="lp2-head">
                <span class="lp2-kicker on-dark">Proses Pendaftaran</span>
                <h2 class="lp2-h2 on-dark">
                    Mulai perjalanan
                    <span class="lp2-chip glass">{!! $ikon['bintang'] !!}</span>
                    magangmu
                    <span class="lp2-muted on-dark">dalam empat langkah</span>
                </h2>
                <p class="lp2-lead center on-dark">
                    Kamu tidak perlu memilih divisi. Ikuti empat tahap berikut,
                    penempatan ditentukan sesuai jurusanmu.
                </p>
            </div>

            <div class="lp2-steps">
                <div class="lp2-steps-line"><i></i></div>
                @foreach($langkah as $l)
                    <div class="lp2-step">
                        <div class="lp2-step-dot">{{ (int) $l['no'] }}</div>
                        <div class="lp2-step-card">
                            <div class="lp2-card-top">
                                <span class="lp2-step-tag">{{ $l['no'] }} · {{ $l['tag'] }}</span>
                                <span class="lp2-round glass">{!! $ikon[$l['ikon']] !!}</span>
                            </div>
                            <h3>{{ $l['judul'] }}</h3>
                            <p>{{ $l['teks'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="lp2-note">
                <span>{!! $ikon['info'] !!}</span>
                Pastikan data dan dokumen yang kamu masukkan sudah benar sebelum mengirimkan pendaftaran.
            </div>
        </div>
    </div>
</section>

{{-- =====================================================
     MANFAAT
====================================================== --}}
<section class="lp2-section">
    <div class="lp2-container">
        <div class="lp2-head">
            <span class="lp2-kicker">Pengalaman Magang</span>
            <h2 class="lp2-h2">
                Apa yang bisa
                <span class="lp2-chip">{!! $ikon['bintang'] !!}</span>
                kamu dapatkan?
            </h2>
            <p class="lp2-lead center">
                Pengalaman magang dirancang untuk membantu peserta memahami dunia kerja
                dan mengembangkan kemampuan sesuai bidangnya.
            </p>
        </div>

        <div class="lp2-benefits benefit-grid">
            <article class="lp2-benefit soft">
                <span class="lp2-benefit-no">01</span>
                <span class="lp2-benefit-icon">{!! $ikon['grafik'] !!}</span>
                <h3>Pengalaman Praktis</h3>
                <p>Mengaplikasikan pengetahuan yang diperoleh selama pendidikan ke dalam aktivitas kerja yang relevan.</p>
            </article>
            <article class="lp2-benefit navy">
                <span class="lp2-benefit-no">02</span>
                <span class="lp2-benefit-icon">{!! $ikon['orang'] !!}</span>
                <h3>Pengembangan Diri</h3>
                <p>Melatih komunikasi, tanggung jawab, kolaborasi, dan kemampuan menyelesaikan pekerjaan.</p>
            </article>
            <article class="lp2-benefit accent">
                <span class="lp2-benefit-no">03</span>
                <span class="lp2-benefit-icon">{!! $ikon['perisai'] !!}</span>
                <h3>Lingkungan Profesional</h3>
                <p>Mengenal proses kerja dan tata kelola dalam lingkungan pemerintahan secara langsung.</p>
            </article>
        </div>
    </div>
</section>
