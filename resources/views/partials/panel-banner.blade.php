{{--
    BANNER HALAMAN PANEL (admin) — panel langit + foto kantor.

    @include('partials.panel-banner', [
        'kicker'    => 'Manajemen Divisi',
        'judul'     => 'Kelola divisi & kuota magang',
        'deskripsi' => '...',
        'stats'     => [['nilai' => 3, 'label' => 'Divisi aktif', 'sorot' => true], ...],
        'aksi'      => [
            ['label' => 'Tambah Divisi', 'url' => '#', 'onclick' => 'openCreateModal()', 'utama' => true, 'ikon' => 'plus'],
            ['label' => 'Tandai dibaca', 'form' => route(...), 'method' => 'PUT', 'utama' => true, 'ikon' => 'cek'],
        ],
    ])
--}}
@php
    $ikonBanner = [
        'plus' => '<path d="M12 5v14"/><path d="M5 12h14"/>',
        'panah' => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
        'cek' => '<path d="m5 12 5 5L20 7"/>',
        'unduh' => '<path d="M12 5v14"/><path d="m6 13 6 6 6-6"/>',
        'saring' => '<path d="M3 5h18l-7 8v6l-4 2v-8L3 5Z"/>',
    ];
@endphp

<section class="dt-hero pb-hero">
    <img src="{{ asset('images/kantor-diskominfo.jpg') }}" alt="" class="dt-hero-photo" aria-hidden="true">
    <span class="dt-hero-tint" aria-hidden="true"></span>
    <span class="pd-cloud a"></span>

    <div class="dt-hero-main pb-main">
        <div class="pb-text">
            <span class="dt-kicker">{{ $kicker }}</span>
            <h2 class="dt-name">{{ $judul }}</h2>
            @if(! empty($deskripsi))
                <p class="ra-desc">{{ $deskripsi }}</p>
            @endif

            @if(! empty($aksi))
                <div class="pd-hero-actions pb-actions">
                    @foreach($aksi as $a)
                        @php
                            $kelas = 'pd-btn ' . (($a['utama'] ?? false) ? 'primary' : 'ghost');
                            $svg = isset($a['ikon'], $ikonBanner[$a['ikon']])
                                ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">' . $ikonBanner[$a['ikon']] . '</svg>'
                                : '';
                        @endphp

                        @if(isset($a['form']))
                            <form action="{{ $a['form'] }}" method="POST" class="pb-form">
                                @csrf
                                @if(! empty($a['method']))
                                    @method($a['method'])
                                @endif
                                <button type="submit" class="{{ $kelas }}">
                                    {{ $a['label'] }}
                                    @if($svg)<b>{!! $svg !!}</b>@endif
                                </button>
                            </form>
                        @elseif(isset($a['onclick']))
                            <button type="button" class="{{ $kelas }}" onclick="{{ $a['onclick'] }}">
                                {{ $a['label'] }}
                                @if($svg)<b>{!! $svg !!}</b>@endif
                            </button>
                        @else
                            <a href="{{ $a['url'] }}" class="{{ $kelas }}">
                                {{ $a['label'] }}
                                @if($svg && ($a['utama'] ?? false))<b>{!! $svg !!}</b>@elseif($svg){!! $svg !!}@endif
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        @if(! empty($stats))
            <div class="dv-stats pb-stats">
                @foreach($stats as $s)
                    <div class="{{ ($s['sorot'] ?? false) ? 'hl' : '' }}">
                        <strong>{{ $s['nilai'] }}</strong>
                        <span>{{ $s['label'] }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
