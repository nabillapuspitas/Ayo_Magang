<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/*
|--------------------------------------------------------------------------
| LAPORAN PENDAFTARAN
|--------------------------------------------------------------------------
|
| Perbaikan no. 9: filter periode, divisi, status, lalu ekspor ke
| PDF atau Excel untuk arsip dinas.
|
| Paket yang dibutuhkan (jalankan sekali di folder project):
|   composer require dompdf/dompdf phpoffice/phpspreadsheet
|
*/

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->kumpulkanData($request);

        return view('admin.laporan', array_merge($data, [
            'user' => auth()->user(),
        ]));
    }


    /*
    |--------------------------------------------------------------------------
    | EKSPOR PDF
    |--------------------------------------------------------------------------
    */

    public function exportPdf(Request $request): Response|RedirectResponse
    {
        if (!class_exists(\Dompdf\Dompdf::class)) {
            return $this->paketBelumTerpasang('dompdf/dompdf');
        }

        $data = $this->kumpulkanData($request);

        $html = view('admin.laporan-pdf', array_merge($data, [
            'dicetakOleh' => auth()->user()?->name,
            'dicetakPada' => now(),
        ]))->render();

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $this->namaFile('pdf') . '"',
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | EKSPOR EXCEL
    |--------------------------------------------------------------------------
    */

    public function exportExcel(Request $request): Response|RedirectResponse
    {
        if (!class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class)) {
            return $this->paketBelumTerpasang('phpoffice/phpspreadsheet');
        }

        $data = $this->kumpulkanData($request);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

        /*
        | Sheet 1: data pendaftaran
        */
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Pendaftaran');

        $sheet->setCellValue('A1', 'LAPORAN PENDAFTARAN MAGANG');
        $sheet->setCellValue('A2', 'Diskominfo Kabupaten Grobogan');
        $sheet->setCellValue('A3', 'Filter: ' . $data['keteranganFilter']);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $header = [
            'No',
            'Tanggal Daftar',
            'Nama',
            'Email',
            'Jenis Peserta',
            'NIM / NISN',
            'Asal Instansi',
            'Jurusan',
            'No. HP',
            'Alamat Asal',
            'Divisi',
            'Ditempatkan Oleh',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Status',
        ];

        $sheet->fromArray($header, null, 'A5');
        $sheet->getStyle('A5:O5')->getFont()->setBold(true);
        $sheet->getStyle('A5:O5')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB('DBEAFE');

        $baris = 6;

        foreach ($data['pendaftarans'] as $i => $p) {
            $sheet->fromArray([
                $i + 1,
                $p->created_at?->format('d/m/Y H:i'),
                $p->user?->name,
                $p->user?->email,
                $p->user?->jenisPesertaLabel(),
                $p->nomorIdentitas(),
                $p->user?->asal_instansi,
                $p->user?->jurusan,
                $p->no_hp,
                $p->user?->alamat,
                $p->division?->name ?? 'Belum ditempatkan',
                $p->ditempatkanOlehLabel(),
                $p->tanggal_mulai?->format('d/m/Y'),
                $p->tanggal_selesai?->format('d/m/Y'),
                Pendaftaran::labelStatus($p->status),
            ], null, 'A' . $baris);

            // NIM/NISN dan No. HP sebagai teks supaya angka 0 di depan tidak hilang
            $sheet->setCellValueExplicit('F' . $baris, (string) $p->nomorIdentitas(), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('I' . $baris, (string) $p->no_hp, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);

            // alamat diketik bebas: simpan sebagai teks agar tidak terbaca sebagai rumus
            $sheet->setCellValueExplicit('J' . $baris, (string) $p->user?->alamat, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);

            $baris++;
        }

        foreach (range('A', 'O') as $kolom) {
            $sheet->getColumnDimension($kolom)->setAutoSize(true);
        }

        $sheet->getColumnDimension('J')->setAutoSize(false)->setWidth(45);
        $sheet->getStyle('J6:J' . max(6, $baris - 1))->getAlignment()->setWrapText(true);

        /*
        | Sheet 2: rekap per divisi
        */
        $rekap = $spreadsheet->createSheet();
        $rekap->setTitle('Rekap per Divisi');
        $rekap->fromArray([
            'Divisi',
            'Total',
            'Verifikasi',
            'Perlu Perbaikan',
            'Diterima',
            'Selesai',
            'Ditolak',
        ], null, 'A1');
        $rekap->getStyle('A1:G1')->getFont()->setBold(true);

        $baris = 2;

        foreach ($data['rekapDivisi'] as $item) {
            $rekap->fromArray([
                $item['name'],
                $item['total'],
                $item['verifikasi'],
                $item['perbaikan'],
                $item['diterima'],
                $item['selesai'],
                $item['ditolak'],
            ], null, 'A' . $baris, true);

            $baris++;
        }

        foreach (range('A', 'G') as $kolom) {
            $rekap->getColumnDimension($kolom)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0);

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        ob_start();
        $writer->save('php://output');
        $isi = ob_get_clean();

        return response($isi, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $this->namaFile('xlsx') . '"',
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | DATA LAPORAN (DIPAKAI HALAMAN & EKSPOR)
    |--------------------------------------------------------------------------
    */

    private function kumpulkanData(Request $request): array
    {
        $filters = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'division_id' => ['nullable', 'string'],
            'status' => ['nullable', 'in:verifikasi,perlu_perbaikan,diterima,selesai,ditolak'],
        ], [
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal mulai.',
        ]);

        $pendaftarans = Pendaftaran::query()
            ->with([
                'user',
                'division',
            ])
            ->when(
                $filters['tanggal_mulai'] ?? null,
                fn ($q, $tanggal) => $q->whereDate('created_at', '>=', $tanggal)
            )
            ->when(
                $filters['tanggal_akhir'] ?? null,
                fn ($q, $tanggal) => $q->whereDate('created_at', '<=', $tanggal)
            )
            ->when(
                ($filters['division_id'] ?? null) === 'belum',
                fn ($q) => $q->whereNull('division_id')
            )
            ->when(
                ($filters['division_id'] ?? null) && $filters['division_id'] !== 'belum',
                fn ($q) => $q->where('division_id', (int) $filters['division_id'])
            )
            ->when(
                $filters['status'] ?? null,
                fn ($q, $status) => $q->where('status', $status)
            )
            ->latest()
            ->get();

        $totalVerifikasi = $pendaftarans->where('status', 'verifikasi')->count();
        $totalPerbaikan = $pendaftarans->where('status', 'perlu_perbaikan')->count();

        $divisions = Division::query()
            ->orderBy('name')
            ->get();

        return [
            'pendaftarans' => $pendaftarans,
            'totalPendaftaran' => $pendaftarans->count(),
            'totalVerifikasi' => $totalVerifikasi,
            'totalPerbaikan' => $totalPerbaikan,
            'totalDiproses' => $totalVerifikasi + $totalPerbaikan,
            'totalDiterima' => $pendaftarans->where('status', 'diterima')->count(),
            'totalSelesai' => $pendaftarans->where('status', 'selesai')->count(),
            'totalDitolak' => $pendaftarans->where('status', 'ditolak')->count(),
            'totalMahasiswa' => $pendaftarans
                ->filter(fn ($p) => $p->user?->jenis_peserta === 'mahasiswa')
                ->count(),
            'totalSiswaSmk' => $pendaftarans
                ->filter(fn ($p) => $p->user?->jenis_peserta === 'siswa_smk')
                ->count(),
            'rekapDivisi' => $this->rekapDivisi($divisions, $pendaftarans),
            'divisions' => $divisions,
            'filters' => $filters,
            'keteranganFilter' => $this->keteranganFilter($filters, $divisions),
        ];
    }

    private function rekapDivisi(Collection $divisions, Collection $pendaftarans): Collection
    {
        $hitung = function (Collection $items, string $id, string $name) {
            return [
                'id' => $id,
                'name' => $name,
                'total' => $items->count(),
                'verifikasi' => $items->where('status', 'verifikasi')->count(),
                'perbaikan' => $items->where('status', 'perlu_perbaikan')->count(),
                'diterima' => $items->where('status', 'diterima')->count(),
                'selesai' => $items->where('status', 'selesai')->count(),
                'ditolak' => $items->where('status', 'ditolak')->count(),
            ];
        };

        $rekap = $divisions->map(
            fn ($division) => $hitung(
                $pendaftarans->where('division_id', $division->id),
                (string) $division->id,
                $division->name
            )
        );

        $belum = $pendaftarans->whereNull('division_id');

        if ($belum->isNotEmpty()) {
            $rekap->push($hitung($belum, 'belum', 'Belum ditempatkan (menunggu Sekretariat)'));
        }

        return $rekap->values();
    }

    private function keteranganFilter(array $filters, Collection $divisions): string
    {
        $bagian = [];

        if (!empty($filters['tanggal_mulai']) || !empty($filters['tanggal_akhir'])) {
            $bagian[] = 'Periode ' .
                (!empty($filters['tanggal_mulai']) ? \Illuminate\Support\Carbon::parse($filters['tanggal_mulai'])->format('d/m/Y') : 'awal') .
                ' s.d. ' .
                (!empty($filters['tanggal_akhir']) ? \Illuminate\Support\Carbon::parse($filters['tanggal_akhir'])->format('d/m/Y') : 'sekarang');
        }

        if (!empty($filters['division_id'])) {
            $bagian[] = 'Divisi ' . ($filters['division_id'] === 'belum'
                ? 'belum ditempatkan'
                : ($divisions->firstWhere('id', (int) $filters['division_id'])?->name ?? '-'));
        }

        if (!empty($filters['status'])) {
            $bagian[] = 'Status ' . Pendaftaran::labelStatus($filters['status']);
        }

        return $bagian ? implode(', ', $bagian) : 'Semua data';
    }

    private function namaFile(string $ekstensi): string
    {
        return 'laporan-pendaftaran-magang-' . now()->format('Y-m-d-His') . '.' . $ekstensi;
    }

    private function paketBelumTerpasang(string $paket): RedirectResponse
    {
        return back()->with(
            'error',
            'Fitur ekspor belum aktif. Jalankan perintah "composer require ' . $paket . '" di folder project, lalu coba lagi.'
        );
    }
}
