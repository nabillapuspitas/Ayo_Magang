<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Division;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlumniController extends Controller
{
    /**
     * =====================================================
     * HALAMAN INFORMASI ALUMNI
     * =====================================================
     */
    public function index(Request $request): View
    {
        // id alumni => tahun magang (dari riwayat selesai atau isian manual)
        $tahunPerAlumni = Alumni::query()
            ->with('pendaftaran.riwayatSelesai')
            ->get()
            ->mapWithKeys(fn (Alumni $alumni) => [$alumni->id => $alumni->graduation_year]);


        /*
        |--------------------------------------------------------------------------
        | QUERY ALUMNI
        |--------------------------------------------------------------------------
        */

        $query = Alumni::query()
            ->with([
                'pendaftaran.riwayatSelesai',
                'pendaftaran.user',
                'pendaftaran.division',
                'division',
            ]);


        /*
        |--------------------------------------------------------------------------
        | PENCARIAN
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request
                ->string('search')
                ->toString();

            $query->where(function ($q) use ($search) {

                /*
                |--------------------------------------------------------------
                | CARI BERDASARKAN DATA PESERTA
                |--------------------------------------------------------------
                */

                $q->whereHas(
                    'pendaftaran.user',
                    function ($userQuery) use ($search) {

                        $userQuery
                            ->where(
                                'name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'email',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'asal_instansi',
                                'like',
                                "%{$search}%"
                            );

                    }
                );


                // nama yang tersimpan di data alumni (termasuk alumni manual)
                $q->orWhere('nama', 'like', "%{$search}%");


                /*
                |--------------------------------------------------------------
                | CARI BERDASARKAN DIVISI ALUMNI
                |--------------------------------------------------------------
                */

                $q->orWhereHas(
                    'division',
                    function ($divisionQuery) use ($search) {

                        $divisionQuery->where(
                            'name',
                            'like',
                            "%{$search}%"
                        );

                    }
                );


                /*
                |--------------------------------------------------------------
                | CARI BERDASARKAN AKTIVITAS MAGANG
                |--------------------------------------------------------------
                */

                $q->orWhere(
                    'internship_activity',
                    'like',
                    "%{$search}%"
                );


                /*
                |--------------------------------------------------------------
                | CARI BERDASARKAN AKTIVITAS SAAT INI
                |--------------------------------------------------------------
                */

                $q->orWhere(
                    'current_activity',
                    'like',
                    "%{$search}%"
                );

            });
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER TAHUN SELESAI MAGANG
        |--------------------------------------------------------------------------
        */

        if ($request->filled('year')) {

            $year = (int) $request->input('year');

            $query->whereIn('id', $tahunPerAlumni->filter(fn ($tahun) => $tahun === $year)->keys());
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER JENIS PESERTA
        |--------------------------------------------------------------------------
        */

        if ($request->filled('jenis_peserta')) {

            $jenisPeserta = $request->input(
                'jenis_peserta'
            );

            $query->whereHas(
                'pendaftaran.user',
                function ($userQuery) use ($jenisPeserta) {

                    $userQuery->where(
                        'jenis_peserta',
                        $jenisPeserta
                    );

                }
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $status = $request->input('status');

            if ($status === 'aktif') {

                $query->where(
                    'is_active',
                    true
                );

            } elseif ($status === 'nonaktif') {

                $query->where(
                    'is_active',
                    false
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $alumnis = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | DAFTAR TAHUN ALUMNI
        |--------------------------------------------------------------------------
        */

        $years = $tahunPerAlumni
            ->filter(fn ($tahun) => is_int($tahun))
            ->unique()
            ->sortDesc()
            ->values();


        /*
        |--------------------------------------------------------------------------
        | TOTAL ALUMNI
        |--------------------------------------------------------------------------
        */

        $totalAlumni = Alumni::count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL MAHASISWA
        |--------------------------------------------------------------------------
        */

        $totalMahasiswa = Alumni::query()
            ->whereHas(
                'pendaftaran.user',
                function ($query) {

                    $query->where(
                        'jenis_peserta',
                        'mahasiswa'
                    );

                }
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL SISWA SMK
        |--------------------------------------------------------------------------
        */

        $totalSiswaSMK = Alumni::query()
            ->whereHas(
                'pendaftaran.user',
                function ($query) {

                    $query->where(
                        'jenis_peserta',
                        'siswa_smk'
                    );

                }
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | ALUMNI 2 TAHUN TERAKHIR
        |--------------------------------------------------------------------------
        */

        $recentAlumni = $tahunPerAlumni
            ->filter(fn ($tahun) => is_int($tahun) && $tahun >= now()->year - 1)
            ->count();


        /*
        |--------------------------------------------------------------------------
        | STATISTIK ALUMNI PER DIVISI
        |--------------------------------------------------------------------------
        */

        $alumniPerDivisi = Alumni::query()
            ->with([
                'division',
                'pendaftaran.division',
            ])
            ->get()
            ->groupBy(function ($alumni) {

                return $alumni->display_division
                    ?: 'Divisi Tidak Diketahui';

            })
            ->map(function ($items, $name) {

                return [

                    'name' => $name,

                    'total' => $items->count(),

                ];

            })
            ->sortByDesc('total')
            ->values();


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.alumni',
            [

                'alumnis' => $alumnis,

                'years' => $years,

                'totalAlumni' => $totalAlumni,

                'totalMahasiswa' => $totalMahasiswa,

                'totalSiswaSMK' => $totalSiswaSMK,

                'recentAlumni' => $recentAlumni,

                'alumniPerDivisi' => $alumniPerDivisi,

                'title' => 'Informasi Alumni',

                'pageTitle' => 'Informasi Alumni',

            ]
        );
    }


    /**
     * =====================================================
     * FORM TAMBAH ALUMNI
     * =====================================================
     */
    public function create(): View
    {
        // 1. Ambil data yang dibutuhkan
        $divisions         = Division::orderBy('name', 'asc')->get();

        // Pendaftaran berstatus Selesai yang belum menjadi alumni
        // (rancangan Gambar 7 & 36: alumni diambil dari pendaftaran selesai)
        $pendaftaranSelesai = Pendaftaran::with('user', 'division')
            ->where('status', 'selesai')
            ->whereDoesntHave('alumni')
            ->latest('updated_at')
            ->get();
    
        // 2. Return view dengan seluruh data yang dibutuhkan Blade
        return view(
            'admin.alumni-create',
            [
                'pendaftaranSelesai' => $pendaftaranSelesai,
                'divisions'         => $divisions,
                'title'             => 'Tambah Alumni',
                'pageTitle'         => 'Tambah Data Alumni',
            ]
        );
    }

    /**
     * =====================================================
     * SIMPAN DATA ALUMNI
     * =====================================================
     */


    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */
        $validated = $request->validate(
            [
                'nama' => [
                    'required_without:pendaftaran_id',
                    'nullable',
                    'string',
                    'max:200',
                ],
                
                'tahun_magang' => [
                    'required_without:pendaftaran_id',
                    'nullable',
                    'integer',
                    'min:2000',
                    'max:' . now()->year,
                ],

                'pendaftaran_id' => [
                    'nullable',
                    'integer',
                    \Illuminate\Validation\Rule::exists('pendaftarans', 'id')->where('status', 'selesai'),
                    \Illuminate\Validation\Rule::unique('alumnis', 'pendaftaran_id'),
                ],
                
                
                
                'division_id' => [
                    'nullable',
                    'integer',
                    'exists:divisions,id',
                ],
    
                'internship_activity' => [
                    'nullable',
                    'string',
                    'max:2000',
                ],
    
                'current_activity' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],
    
                'testimonial' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],
    
                'photo' => [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],
    
                'is_active' => [
                    'nullable',
                    'boolean',
                ],
            ],
            [
                'nama.required_without' => 'Pilih peserta dari pendaftaran selesai, atau isi nama alumni lama.',
                'pendaftaran_id.exists' => 'Pendaftaran yang dipilih belum berstatus Selesai.',
                ...self::pesanTahunMagang(),
                'nama.max' => 'Nama alumni maksimal 200 karakter.',
                'pendaftaran_id.unique' => 'ID Pendaftaran ini sudah terdaftar sebagai alumni.',
                'division_id.exists' => 'Divisi yang dipilih tidak valid.',
                'photo.image' => 'File foto harus berupa gambar.',
                'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
                'photo.max' => 'Ukuran foto maksimal 5 MB.',
            ]
        );
    
                /*
        |--------------------------------------------------------------------------
        | DIVISI OTOMATIS DARI PENDAFTARAN (PERBAIKAN)
        |--------------------------------------------------------------------------
        |
        | Jika alumni terhubung dengan data pendaftaran yang sudah memiliki
        | divisi, divisi diambil dari pendaftaran. Divisi manual hanya
        | dipakai untuk alumni lama tanpa data pendaftaran.
        |
        */

        /* Nama otomatis dari akun peserta bila dipilih dari pendaftaran */
        if (! empty($validated['pendaftaran_id']) && blank($validated['nama'] ?? null)) {
            $validated['nama'] = Pendaftaran::with('user')->find($validated['pendaftaran_id'])?->user?->name;
        }

        // tahun alumni dari pendaftaran mengikuti tanggal selesai magangnya
        if (! empty($validated['pendaftaran_id'])) {
            $validated['tahun_magang'] = null;
        }

        $validated['division_id'] = $this->divisiManualAlumni(
            $validated['pendaftaran_id'] ?? null,
            $validated['division_id'] ?? null
        );


        /*
        |--------------------------------------------------------------------------
        | UPLOAD FOTO
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request
                ->file('photo')
                ->store('alumni', 'public');
        }
    
        /*
        |--------------------------------------------------------------------------
        | STATUS AKTIF
        |--------------------------------------------------------------------------
        */
        $validated['is_active'] = $request->boolean('is_active');
    
        /*
        |--------------------------------------------------------------------------
        | SIMPAN ALUMNI
        |--------------------------------------------------------------------------
        */
        Alumni::create($validated);
    
        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */
        return redirect()
            ->route('admin.alumni.index')
            ->with('success', 'Data alumni berhasil ditambahkan.');
    }


    /**
     * =====================================================
     * FORM EDIT ALUMNI
     * =====================================================
     */
    public function edit(Alumni $alumni): View
    {
        /*
        |--------------------------------------------------------------------------
        | LOAD RELASI
        |--------------------------------------------------------------------------
        */

        $alumni->load(
            [

                'pendaftaran.user',

                'pendaftaran.division',

                'division',

            ]
        );


        /*
        |--------------------------------------------------------------------------
        | DAFTAR PENDAFTARAN
        |--------------------------------------------------------------------------
        |
        | Menampilkan:
        |
        | 1. Pendaftaran status selesai
        | 2. Belum memiliki alumni
        | 3. ATAU sedang digunakan alumni yang diedit
        |
        */

        $pendaftarans = Pendaftaran::query()
            ->with(
                [

                    'user',

                    'division',

                ]
            )
            ->where(
                'status',
                'selesai'
            )
            ->where(function ($query) use ($alumni) {

                $query
                    ->whereDoesntHave(
                        'alumni'
                    )
                    ->orWhere(
                        'id',
                        $alumni->pendaftaran_id
                    );

            })
            ->latest(
                'updated_at'
            )
            ->get();


        /*
        |--------------------------------------------------------------------------
        | DAFTAR DIVISI
        |--------------------------------------------------------------------------
        */

        $divisions = Division::query()
            ->orderBy(
                'name'
            )
            ->get();


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.alumni-edit',
            [

                'alumni' => $alumni,

                'pendaftarans' => $pendaftarans,

                'divisions' => $divisions,

                'title' => 'Edit Alumni',

                'pageTitle' => 'Edit Data Alumni',

            ]
        );
    }


    /**
     * =====================================================
     * UPDATE DATA ALUMNI
     * =====================================================
     */
     
    public function update(
        Request $request,
        Alumni $alumni
    ) {
        $manual = $alumni->isManual();
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate(
            [
                // alumni manual tidak punya pendaftaran: nama & tahun diisi sendiri
                'nama' => [
                    Rule::requiredIf($manual),
                    'nullable',
                    'string',
                    'max:200',
                ],

                'tahun_magang' => [
                    Rule::requiredIf($manual),
                    'nullable',
                    'integer',
                    'min:2000',
                    'max:' . now()->year,
                ],

                'pendaftaran_id' => [
                    Rule::requiredIf(! $manual),
                    'nullable',
                    'integer',
                    'exists:pendaftarans,id',
                    Rule::unique(
                        'alumnis',
                        'pendaftaran_id'
                    )->ignore(
                        $alumni->id
                    ),
                ],

                'division_id' => [
                    'nullable',
                    'integer',
                    'exists:divisions,id',
                ],

                'internship_activity' => [
                    'nullable',
                    'string',
                    'max:2000',
                ],

                'current_activity' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],

                'testimonial' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],

                'photo' => [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],

                'is_active' => [
                    'nullable',
                    'boolean',
                ],
            ],
            [
                'nama.required' => 'Nama alumni wajib diisi.',
                'nama.max' => 'Nama alumni maksimal 200 karakter.',
                ...self::pesanTahunMagang(),
                'pendaftaran_id.required' =>
                    'Peserta alumni wajib dipilih.',

                'pendaftaran_id.exists' =>
                    'Data pendaftaran tidak ditemukan.',

                'pendaftaran_id.unique' =>
                    'Peserta ini sudah terdaftar sebagai alumni.',

                'division_id.exists' =>
                    'Divisi yang dipilih tidak valid.',

                'photo.image' =>
                    'File foto harus berupa gambar.',

                'photo.mimes' =>
                    'Format foto harus JPG, JPEG, PNG, atau WEBP.',

                'photo.max' =>
                    'Ukuran foto maksimal 5 MB.',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | AMBIL NAMA USER DARI TABEL PENDAFTARANS & USERS
        |--------------------------------------------------------------------------
        */

        if ($manual) {
            $validated['pendaftaran_id'] = null;
        } else {
            $pendaftaran = Pendaftaran::with('user')->findOrFail($validated['pendaftaran_id']);
            $validated['nama'] = $pendaftaran->user?->name;
            $validated['tahun_magang'] = null;
        }

        $validated['division_id'] = $this->divisiManualAlumni(
            $validated['pendaftaran_id'] ?? null,
            $validated['division_id'] ?? null
        );


        /*
        |--------------------------------------------------------------------------
        | UPDATE FOTO
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('photo')) {

            /*
            |--------------------------------------------------------------
            | HAPUS FOTO LAMA
            |--------------------------------------------------------------
            */

            if (
                $alumni->photo
                &&
                Storage::disk('public')->exists(
                    $alumni->photo
                )
            ) {

                Storage::disk('public')->delete(
                    $alumni->photo
                );
            }


            /*
            |--------------------------------------------------------------
            | SIMPAN FOTO BARU
            |--------------------------------------------------------------
            */

            $validated['photo'] = $request
                ->file('photo')
                ->store(
                    'alumni',
                    'public'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | STATUS AKTIF
        |--------------------------------------------------------------------------
        */

        $validated['is_active'] = $request->boolean(
            'is_active'
        );


        /*
        |--------------------------------------------------------------------------
        | UPDATE DATA
        |--------------------------------------------------------------------------
        */

        $alumni->update(
            $validated
        );


        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'admin.alumni.index'
            )
            ->with(
                'success',
                'Data alumni berhasil diperbarui.'
            );
    }
    
    
    /**
     * =====================================================
     * HAPUS DATA ALUMNI
     * =====================================================
     */
    public function destroy(
        Alumni $alumni
    ) {
        /*
        |--------------------------------------------------------------------------
        | HAPUS FOTO
        |--------------------------------------------------------------------------
        */

        if (
            $alumni->photo
            &&
            Storage::disk('public')->exists(
                $alumni->photo
            )
        ) {

            Storage::disk('public')->delete(
                $alumni->photo
            );
        }


        /*
        |--------------------------------------------------------------------------
        | HAPUS DATA ALUMNI
        |--------------------------------------------------------------------------
        */

        $alumni->delete();


        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'admin.alumni.index'
            )
            ->with(
                'success',
                'Data alumni berhasil dihapus.'
            );
    }


    private static function pesanTahunMagang(): array
    {
        return [
            'tahun_magang.required' => 'Tahun magang wajib diisi untuk alumni manual.',
            'tahun_magang.required_without' => 'Tahun magang wajib diisi untuk alumni manual.',
            'tahun_magang.integer' => 'Tahun magang harus berupa angka, misalnya 2024.',
            'tahun_magang.min' => 'Tahun magang minimal 2000.',
            'tahun_magang.max' => 'Tahun magang tidak boleh melebihi tahun ini.',
        ];
    }

    /**
     * Divisi manual hanya disimpan bila alumni tidak memiliki
     * data pendaftaran yang sudah berisi divisi.
     */
    private function divisiManualAlumni(
        $pendaftaranId,
        $divisionId
    ): ?int {
        if ($pendaftaranId) {

            $divisiPendaftaran = Pendaftaran::query()
                ->whereKey($pendaftaranId)
                ->value('division_id');

            if ($divisiPendaftaran) {
                return null;
            }
        }

        return $divisionId ? (int) $divisionId : null;
    }
}
