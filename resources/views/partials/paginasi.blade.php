{{--
    Navigasi halaman untuk tabel admin.
    Pemakaian: {{ $data->links('partials.paginasi') }}
    Dibuat sendiri agar tidak bergantung pada tampilan bawaan Laravel,
    yang namanya dapat berubah antarversi.
--}}
@if($paginator->hasPages())
    <style>
        .pg-nav { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; }
        .pg-info { color: #64748B; font-size: 12px; }
        .pg-tombol { display: flex; flex-wrap: wrap; gap: 6px; }
        .pg-tombol a, .pg-tombol span { min-width: 34px; height: 34px; padding: 0 11px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #D7E0EA; border-radius: 9px; background: #FFFFFF; color: #475569; font-size: 12px; font-weight: 600; text-decoration: none; }
        .pg-tombol a:hover { border-color: #BFDBFE; background: #EFF6FF; color: #2563EB; }
        .pg-tombol .aktif { border-color: #2563EB; background: #2563EB; color: #FFFFFF; }
        .pg-tombol .mati { background: #F8FAFC; color: #94A3B8; }
        .pg-tombol .titik { border-color: transparent; background: transparent; padding: 0 4px; min-width: 0; }
    </style>

    <nav class="pg-nav" aria-label="Navigasi halaman">
        <div class="pg-info">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </div>

        <div class="pg-tombol">
            @if($paginator->onFirstPage())
                <span class="mati" aria-disabled="true">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
            @endif

            @foreach($elements as $element)
                @if(is_string($element))
                    <span class="titik" aria-hidden="true">{{ $element }}</span>
                @else
                    @foreach($element as $page => $url)
                        @if($page == $paginator->currentPage())
                            <span class="aktif" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
            @else
                <span class="mati" aria-disabled="true">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
