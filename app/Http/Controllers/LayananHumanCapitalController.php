<?php

namespace App\Http\Controllers;

use App\Models\LayananHumanCapital;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class LayananHumanCapitalController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN PUBLIK
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $layanans = LayananHumanCapital::all();
        $projects = Project::latest()->get();

        return view('welcome', compact('layanans', 'projects'));
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL LAYANAN PUBLIK
    |--------------------------------------------------------------------------
    */

    public function show(string $slug)
    {
        $layanan = LayananHumanCapital::where('slug', $slug)->firstOrFail();
        $layananLain = LayananHumanCapital::where('id', '!=', $layanan->id)->get();

        return view('detail', compact('layanan', 'layananLain'));
    }


    /*
    |--------------------------------------------------------------------------
    | DAFTAR LAYANAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function adminIndex()
    {
        $layanans = LayananHumanCapital::latest()->paginate(10);

        return view('admin.layanan.index', compact('layanans'));
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH LAYANAN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.layanan.create');
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN LAYANAN BARU
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'slug' => 'nullable|string|max:255|unique:layanan_human_capitals,slug',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'target_pengguna' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        // Membuat slug otomatis jika kosong
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['nama_layanan']);

            $originalSlug = $validated['slug'];
            $counter = 1;

            while (
                LayananHumanCapital::where('slug', $validated['slug'])->exists()
            ) {
                $validated['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        // Upload gambar
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('layanan', 'public');
        }

        LayananHumanCapital::create($validated);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT LAYANAN
    |--------------------------------------------------------------------------
    */

    public function edit(LayananHumanCapital $layanan)
    {
        return view('admin.layanan.edit', compact('layanan'));
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE LAYANAN
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, LayananHumanCapital $layanan)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('layanan_human_capitals', 'slug')
                    ->ignore($layanan->id),
            ],
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'target_pengguna' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        // Membuat slug otomatis jika kosong
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['nama_layanan']);

            $originalSlug = $validated['slug'];
            $counter = 1;

            while (
                LayananHumanCapital::where('slug', $validated['slug'])
                    ->where('id', '!=', $layanan->id)
                    ->exists()
            ) {
                $validated['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        // Jika upload gambar baru, hapus gambar lama
        if ($request->hasFile('gambar')) {

            if ($layanan->gambar) {
                Storage::disk('public')->delete($layanan->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('layanan', 'public');

        } elseif ($request->boolean('hapus_gambar')) {

            // Hapus gambar jika checkbox dicentang
            if ($layanan->gambar) {
                Storage::disk('public')->delete($layanan->gambar);
            }

            $validated['gambar'] = null;
        }

        $layanan->update($validated);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS LAYANAN
    |--------------------------------------------------------------------------
    */

    public function destroy(LayananHumanCapital $layanan)
    {
        // Hapus file gambar
        if ($layanan->gambar) {
            Storage::disk('public')->delete($layanan->gambar);
        }

        // Hapus data layanan
        $layanan->delete();

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }


    /*
    |--------------------------------------------------------------------------
    | CETAK LAPORAN PDF
    |--------------------------------------------------------------------------
    */

    public function cetakPdf()
    {
        $layanans = LayananHumanCapital::orderBy(
            'nama_layanan',
            'asc'
        )->get();

        $pdf = Pdf::loadView('admin.layanan.pdf', [
            'layanans' => $layanans,
            'tanggal' => now()->translatedFormat('d F Y'),
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-layanan-human-capital.pdf'
        );
    }

}
