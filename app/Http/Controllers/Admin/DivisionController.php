<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DivisionController extends Controller
{
    /**
     * =====================================================
     * DAFTAR DIVISI
     * =====================================================
     */
    public function index(): View
    {
        $divisions = Division::query()
            ->orderBy('name')
            ->get();

        return view('admin.divisi', [
            'user' => auth()->user(),
            'divisions' => $divisions,
        ]);
    }


    /**
     * =====================================================
     * SIMPAN DIVISI BARU
     * =====================================================
     */
    public function store(Request $request): RedirectResponse
    {
        /*
         * =================================================
         * VALIDASI
         * =================================================
         */
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:divisions,name',
            ],

            'category' => [
                'nullable',
                'string',
                'max:100',
            ],

            'hero_description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'program_description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'duties' => [
                'nullable',
                'string',
            ],

            'qualification' => [
                'nullable',
                'string',
            ],

            'requirements' => [
                'nullable',
                'string',
            ],

            'benefits' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            // Perbaikan no. 5 & 6
            'jurusan_terkait' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'kuota_penuh' => [
                'nullable',
                'boolean',
            ],

            /*
             * =================================================
             * FOTO DIVISI
             * =================================================
             */
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'name.required' =>
                'Nama divisi wajib diisi.',

            'name.unique' =>
                'Nama divisi sudah digunakan.',

            'name.max' =>
                'Nama divisi maksimal 255 karakter.',

            'category.max' =>
                'Kategori maksimal 100 karakter.',

            'hero_description.max' =>
                'Deskripsi singkat maksimal 2000 karakter.',

            'program_description.max' =>
                'Deskripsi program maksimal 5000 karakter.',

            'image.image' =>
                'File yang dipilih harus berupa gambar.',

            'image.mimes' =>
                'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',

            'image.max' =>
                'Ukuran foto maksimal 2 MB.',
        ]);


        /*
         * =================================================
         * UBAH TEXTAREA MENJADI ARRAY
         * =================================================
         *
         * Setiap baris textarea akan menjadi
         * satu item di dalam JSON.
         */
        $duties = $this->convertToArray(
            $validated['duties'] ?? null
        );

        $qualification = $this->convertToArray(
            $validated['qualification'] ?? null
        );

        $requirements = $this->convertToArray(
            $validated['requirements'] ?? null
        );

        $benefits = $this->convertToArray(
            $validated['benefits'] ?? null
        );


        /*
         * =================================================
         * BUAT SLUG UNIK
         * =================================================
         */
        $slug = $this->generateUniqueSlug(
            $validated['name']
        );


        /*
         * =================================================
         * UPLOAD FOTO
         * =================================================
         *
         * File disimpan ke:
         *
         * storage/app/public/divisions
         *
         * Database menyimpan path:
         *
         * divisions/nama-file.jpg
         */
        $imagePath = null;

        if ($request->hasFile('image')) {

            $imagePath = $request
                ->file('image')
                ->store('divisions', 'public');
        }


        /*
         * =================================================
         * SIMPAN DIVISI
         * =================================================
         *
         * PENTING:
         *
         * Nama kolom database adalah "image",
         * bukan "image_path".
         */
        Division::create([
            'name' =>
                $validated['name'],

            'slug' =>
                $slug,

            'category' =>
                $validated['category'] ?? null,

            'hero_description' =>
                $validated['hero_description'] ?? null,

            'program_description' =>
                $validated['program_description'] ?? null,

            'duties' =>
                $duties,

            'qualification' =>
                $qualification,

            'requirements' =>
                $requirements,

            'benefits' =>
                $benefits,

            'is_active' =>
                $request->boolean('is_active'),

            'jurusan_terkait' =>
                $this->parseJurusan(
                    $validated['jurusan_terkait'] ?? null
                ),

            'kuota_penuh' =>
                $request->boolean('kuota_penuh'),

            /*
             * FOTO
             */
            'image' =>
                $imagePath,
        ]);


        /*
         * =================================================
         * REDIRECT
         * =================================================
         */
        return redirect()
            ->route('admin.divisi')
            ->with(
                'success',
                'Divisi berhasil ditambahkan.'
            );
    }


    /**
     * =====================================================
     * UPDATE DIVISI
     * =====================================================
     */
    public function update(
        Request $request,
        Division $division
    ): RedirectResponse {

        /*
         * =================================================
         * VALIDASI
         * =================================================
         */
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:divisions,name,' . $division->id,
            ],

            'category' => [
                'nullable',
                'string',
                'max:100',
            ],

            'hero_description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'program_description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'duties' => [
                'nullable',
                'string',
            ],

            'qualification' => [
                'nullable',
                'string',
            ],

            'requirements' => [
                'nullable',
                'string',
            ],

            'benefits' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            // Perbaikan no. 5 & 6
            'jurusan_terkait' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'kuota_penuh' => [
                'nullable',
                'boolean',
            ],

            /*
             * =================================================
             * FOTO BARU
             * =================================================
             */
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'name.required' =>
                'Nama divisi wajib diisi.',

            'name.unique' =>
                'Nama divisi sudah digunakan.',

            'name.max' =>
                'Nama divisi maksimal 255 karakter.',

            'category.max' =>
                'Kategori maksimal 100 karakter.',

            'hero_description.max' =>
                'Deskripsi singkat maksimal 2000 karakter.',

            'program_description.max' =>
                'Deskripsi program maksimal 5000 karakter.',

            'image.image' =>
                'File yang dipilih harus berupa gambar.',

            'image.mimes' =>
                'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',

            'image.max' =>
                'Ukuran foto maksimal 2 MB.',
        ]);


        /*
         * =================================================
         * FOTO LAMA
         * =================================================
         *
         * Jika tidak ada foto baru:
         * foto lama tetap digunakan.
         *
         * Jika ada foto baru:
         * foto lama dihapus kemudian foto baru disimpan.
         */
        $imagePath = $division->image;


        /*
         * =================================================
         * UPLOAD FOTO BARU
         * =================================================
         */
        if ($request->hasFile('image')) {

            /*
             * ---------------------------------------------
             * HAPUS FOTO LAMA
             * ---------------------------------------------
             */
            if (
                $division->image &&
                Storage::disk('public')->exists(
                    $division->image
                )
            ) {
                Storage::disk('public')->delete(
                    $division->image
                );
            }


            /*
             * ---------------------------------------------
             * SIMPAN FOTO BARU
             * ---------------------------------------------
             */
            $imagePath = $request
                ->file('image')
                ->store('divisions', 'public');
        }


        /*
         * =================================================
         * UPDATE DATA DIVISI
         * =================================================
         */
        $division->update([
            'name' =>
                $validated['name'],

            'slug' =>
                $this->generateUniqueSlug(
                    $validated['name'],
                    $division->id
                ),

            'category' =>
                $validated['category'] ?? null,

            'hero_description' =>
                $validated['hero_description'] ?? null,

            'program_description' =>
                $validated['program_description'] ?? null,

            'duties' =>
                $this->convertToArray(
                    $validated['duties'] ?? null
                ),

            'qualification' =>
                $this->convertToArray(
                    $validated['qualification'] ?? null
                ),

            'requirements' =>
                $this->convertToArray(
                    $validated['requirements'] ?? null
                ),

            'benefits' =>
                $this->convertToArray(
                    $validated['benefits'] ?? null
                ),

            'is_active' =>
                $request->boolean('is_active'),

            'jurusan_terkait' =>
                $this->parseJurusan(
                    $validated['jurusan_terkait'] ?? null
                ),

            'kuota_penuh' =>
                $request->boolean('kuota_penuh'),

            /*
             * FOTO
             */
            'image' =>
                $imagePath,
        ]);


        /*
         * =================================================
         * REDIRECT
         * =================================================
         */
        return redirect()
            ->route('admin.divisi')
            ->with(
                'success',
                'Divisi berhasil diperbarui.'
            );
    }


    /**
     * =====================================================
     * AKTIF / NONAKTIF DIVISI
     * =====================================================
     */
    public function toggleStatus(
        Division $division
    ): RedirectResponse {

        /*
         * Balik status aktif.
         */
        $division->update([
            'is_active' =>
                ! $division->is_active,
        ]);


        /*
         * Tentukan pesan status.
         */
        $status = $division->is_active
            ? 'diaktifkan'
            : 'dinonaktifkan';


        /*
         * Redirect kembali ke halaman divisi.
         */
        return redirect()
            ->route('admin.divisi')
            ->with(
                'success',
                "Divisi {$division->name} berhasil {$status}."
            );
    }


    /**
     * =====================================================
     * HAPUS DIVISI
     * =====================================================
     */
    public function destroy(
        Division $division
    ): RedirectResponse {

        /*
         * =================================================
         * CEK PENDAFTARAN
         * =================================================
         *
         * Divisi yang sudah pernah dipilih peserta
         * tidak boleh dihapus agar riwayat pendaftaran
         * tetap aman.
         */
        if ($division->pendaftarans()->exists()) {

            return redirect()
                ->route('admin.divisi')
                ->with(
                    'error',
                    'Divisi tidak dapat dihapus karena sudah memiliki data pendaftaran. Silakan nonaktifkan divisi.'
                );
        }


        /*
         * =================================================
         * HAPUS FOTO DIVISI
         * =================================================
         */
        if (
            $division->image &&
            Storage::disk('public')->exists(
                $division->image
            )
        ) {
            Storage::disk('public')->delete(
                $division->image
            );
        }


        /*
         * =================================================
         * HAPUS DATA DIVISI
         * =================================================
         */
        $division->delete();


        /*
         * =================================================
         * REDIRECT
         * =================================================
         */
        return redirect()
            ->route('admin.divisi')
            ->with(
                'success',
                'Divisi berhasil dihapus.'
            );
    }


    /**
     * =====================================================
     * HELPER ARRAY
     * =====================================================
     *
     * Mengubah isi textarea menjadi array.
     *
     * Contoh input:
     *
     * Mengelola jaringan
     * Membuat dokumentasi
     * Melakukan monitoring
     *
     * Menjadi:
     *
     * [
     *     "Mengelola jaringan",
     *     "Membuat dokumentasi",
     *     "Melakukan monitoring"
     * ]
     */
    private function convertToArray(
        ?string $value
    ): array {

        /*
         * Jika kosong, kembalikan array kosong.
         */
        if (! $value) {
            return [];
        }


        /*
         * Pecah berdasarkan baris baru.
         */
        return collect(
            preg_split(
                '/\r\n|\r|\n/',
                $value
            )
        )
            ->map(function ($item) {

                /*
                 * Hapus bullet seperti:
                 *
                 * • item
                 * - item
                 * * item
                 * 1. item
                 * 1) item
                 */
                return trim(
                    preg_replace(
                        '/^[•\-\*\d\.\)]+\s*/',
                        '',
                        $item
                    )
                );

            })
            ->filter()
            ->values()
            ->toArray();
    }


    /**
     * =====================================================
     * HELPER SLUG
     * =====================================================
     *
     * Membuat slug berdasarkan nama divisi.
     *
     * Contoh:
     *
     * Teknologi Informasi
     *
     * menjadi:
     *
     * teknologi-informasi
     *
     * Jika sudah ada:
     *
     * teknologi-informasi-1
     * teknologi-informasi-2
     * dst.
     */
    private function generateUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {

        /*
         * Buat slug dasar.
         */
        $baseSlug = Str::slug($name);

        $slug = $baseSlug;

        $counter = 1;


        /*
         * Cek apakah slug sudah digunakan.
         */
        while (
            Division::query()
                ->where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) =>
                        $query->where(
                            'id',
                            '!=',
                            $ignoreId
                        )
                )
                ->exists()
        ) {

            $slug =
                $baseSlug .
                '-' .
                $counter;

            $counter++;
        }


        return $slug;
    }


    /*
    |--------------------------------------------------------------------------
    | TANDAI KUOTA PENUH / TERSEDIA (PERBAIKAN NO. 5)
    |--------------------------------------------------------------------------
    |
    | Divisi yang ditandai penuh tidak menerima penempatan otomatis
    | dari sistem.
    |
    */

    public function toggleKuota(
        Division $division
    ): RedirectResponse {
        $division->update([
            'kuota_penuh' => !$division->kuota_penuh,
        ]);

        return redirect()
            ->route('admin.divisi')
            ->with(
                'success',
                'Divisi ' . $division->name . ' sekarang ditandai ' .
                ($division->kuota_penuh ? '"Kuota Penuh".' : '"Kuota Tersedia".')
            );
    }


    /**
     * Jurusan boleh ditulis per baris atau dipisah koma.
     */
    private function parseJurusan(?string $value): array
    {
        if (!$value) {
            return [];
        }

        return collect(preg_split('/[\r\n,;]+/', $value))
            ->map(fn ($item) => trim(preg_replace('/^[•\-\*]+\s*/u', '', $item)))
            ->filter()
            ->unique(fn ($item) => mb_strtolower($item))
            ->values()
            ->all();
    }
}
