<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendaftaran Magang</title>
    <style>
        @page { margin: 24px 28px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 9.5px; color: #0f172a; }
        .kop { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 8px; margin-bottom: 12px; }
        .kop h1 { margin: 0; font-size: 15px; }
        .kop h2 { margin: 2px 0 0; font-size: 12px; font-weight: normal; }
        .meta { margin-bottom: 10px; font-size: 9px; color: #334155; }
        .ringkas { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .ringkas td { border: 1px solid #cbd5e1; padding: 6px; text-align: center; }
        .ringkas .angka { font-size: 13px; font-weight: bold; }
        h3 { font-size: 11px; margin: 14px 0 6px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #cbd5e1; padding: 4px 5px; vertical-align: top; }
        table.data th { background: #dbeafe; text-align: left; }
        .footer { margin-top: 16px; font-size: 8.5px; color: #64748b; }
    </style>
</head>
<body>

<div class="kop">
    <h1>LAPORAN PENDAFTARAN MAGANG</h1>
    <h2>Dinas Komunikasi dan Informatika Kabupaten Grobogan</h2>
</div>

<div class="meta">
    Filter: <strong>{{ $keteranganFilter }}</strong><br>
    Dicetak: {{ $dicetakPada->format('d/m/Y H:i') }}{{ $dicetakOleh ? ' oleh ' . $dicetakOleh : '' }}
</div>

<table class="ringkas">
    <tr>
        <td><div class="angka">{{ $totalPendaftaran }}</div>Total</td>
        <td><div class="angka">{{ $totalVerifikasi }}</div>Verifikasi</td>
        <td><div class="angka">{{ $totalPerbaikan }}</div>Perlu Perbaikan</td>
        <td><div class="angka">{{ $totalDiterima }}</div>Diterima</td>
        <td><div class="angka">{{ $totalSelesai }}</div>Selesai</td>
        <td><div class="angka">{{ $totalDitolak }}</div>Ditolak</td>
        <td><div class="angka">{{ $totalMahasiswa }} / {{ $totalSiswaSmk }}</div>Mahasiswa / Siswa SMK</td>
    </tr>
</table>

<h3>Rekap per Divisi</h3>
<table class="data">
    <thead>
        <tr>
            <th>Divisi</th>
            <th>Total</th>
            <th>Verifikasi</th>
            <th>Perlu Perbaikan</th>
            <th>Diterima</th>
            <th>Selesai</th>
            <th>Ditolak</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rekapDivisi as $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td>{{ $item['total'] }}</td>
                <td>{{ $item['verifikasi'] }}</td>
                <td>{{ $item['perbaikan'] }}</td>
                <td>{{ $item['diterima'] }}</td>
                <td>{{ $item['selesai'] }}</td>
                <td>{{ $item['ditolak'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<h3>Data Pendaftaran ({{ $pendaftarans->count() }})</h3>
<table class="data">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama</th>
            <th>Jenis</th>
            <th>NIM / NISN</th>
            <th>Asal Instansi</th>
            <th>Jurusan</th>
            <th>Alamat Asal</th>
            <th>Divisi</th>
            <th>Ditempatkan Oleh</th>
            <th>Periode Magang</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pendaftarans as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->created_at?->format('d/m/Y') }}</td>
                <td>{{ $p->user?->name ?? '-' }}</td>
                <td>{{ $p->user?->jenisPesertaLabel() ?? '-' }}</td>
                <td>{{ $p->nomorIdentitas() ?? '-' }}</td>
                <td>{{ $p->user?->asal_instansi ?? '-' }}</td>
                <td>{{ $p->user?->jurusan ?? '-' }}</td>
                <td>{{ $p->user?->alamat ?: '-' }}</td>
                <td>{{ $p->division?->name ?? 'Belum ditempatkan' }}</td>
                <td>{{ $p->ditempatkanOlehLabel() }}</td>
                <td>{{ $p->periodeMagang() }}</td>
                <td>{{ \App\Models\Pendaftaran::labelStatus($p->status) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="12" style="text-align:center;">Tidak ada data.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    Dokumen ini dibuat otomatis oleh Portal Magang Diskominfo Kabupaten Grobogan.
</div>

</body>
</html>
