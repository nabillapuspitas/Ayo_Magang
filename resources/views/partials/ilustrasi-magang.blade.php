{{--
    Ilustrasi isometrik: tumpukan berkas + sertifikat + lencana centang.
    Dipakai di banner sambutan dashboard. Warna mengikuti design system.
--}}
<svg class="ds-illustration" viewBox="0 0 260 180" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <ellipse cx="132" cy="160" rx="104" ry="14" fill="#DBE6FB" opacity=".7"/>

    {{-- buku/berkas bawah --}}
    <path d="M48 118 132 76l84 42-84 42-84-42Z" fill="#0F3D7A"/>
    <path d="M48 118v10l84 42v-10L48 118Z" fill="#0B2E5E"/>
    <path d="M216 118v10l-84 42v-10l84-42Z" fill="#123F80"/>

    {{-- berkas tengah --}}
    <path d="M58 104 132 67l74 37-74 37-74-37Z" fill="#2563EB"/>
    <path d="M58 104v9l74 37v-9l-74-37Z" fill="#1D4ED8"/>
    <path d="M206 104v9l-74 37v-9l74-37Z" fill="#3B82F6"/>
    <path d="M70 104 132 73l62 31" stroke="#93C5FD" stroke-width="1.5" opacity=".6"/>

    {{-- kertas atas --}}
    <path d="M70 90 132 59l62 31-62 31-62-31Z" fill="#FFFFFF"/>
    <path d="M70 90v6l62 31v-6L70 90Z" fill="#E2E8F0"/>
    <path d="M194 90v6l-62 31v-6l62-31Z" fill="#F1F5F9"/>
    <path d="M104 82l34-17M110 88l38-19M118 93l34-17" stroke="#BFDBFE" stroke-width="4" stroke-linecap="round"/>
    <path d="M124 100l22-11" stroke="#60A5FA" stroke-width="4" stroke-linecap="round"/>

    {{-- sertifikat berdiri --}}
    <g transform="translate(150 20)">
        <path d="M0 18 44 0v52L0 70V18Z" fill="#FFFFFF"/>
        <path d="M0 18 44 0v52L0 70V18Z" stroke="#CBD5E1" stroke-width="1.5"/>
        <path d="M8 26l28-11M8 34l28-11M8 42l18-7" stroke="#CBD5E1" stroke-width="3" stroke-linecap="round"/>
        <circle cx="26" cy="49" r="7" fill="#F59E0B"/>
        <path d="M22 55l-3 10 7-4 6 3-2-10" fill="#D97706"/>
    </g>

    {{-- lencana centang --}}
    <g transform="translate(40 30)">
        <circle cx="22" cy="22" r="22" fill="#FFFFFF"/>
        <circle cx="22" cy="22" r="22" stroke="#DBEAFE" stroke-width="3"/>
        <circle cx="22" cy="22" r="15" fill="#16A34A"/>
        <path d="m15 22 5 5 9-10" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
    </g>

    {{-- titik hiasan --}}
    <circle cx="226" cy="40" r="4" fill="#93C5FD"/>
    <circle cx="238" cy="58" r="2.5" fill="#2563EB"/>
    <circle cx="30" cy="96" r="3" fill="#93C5FD"/>
</svg>
