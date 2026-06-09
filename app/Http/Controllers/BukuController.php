<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;
class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua data buku dari database
        $bukus = Buku::latest()->get();

        // Statistik untuk card
        $totalBuku    = Buku::count();
        $bukuTersedia = Buku::where('stok', '>', 0)->count();
        $bukuHabis    = Buku::where('stok', 0)->count();

        // Daftar kategori & tahun untuk dropdown filter
        $kategoris    = Buku::distinct()->orderBy('kategori')->pluck('kategori');
        $tahuns        = Buku::distinct()->orderByDesc('tahun_terbit')->pluck('tahun_terbit');

        // Return view dengan data
        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'kategoris',
            'tahuns'
        ));
    }

    /**
     * Search & Filter Advanced untuk buku.
     * Route: GET /buku/search
     */
    public function search(Request $request)
    {
        $query = Buku::query();

        // ── Filter keyword: cari di judul, pengarang, penerbit ──
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('judul',     'LIKE', "%{$keyword}%")
                    ->orWhere('pengarang', 'LIKE', "%{$keyword}%")
                    ->orWhere('penerbit',  'LIKE', "%{$keyword}%");
            });
        }

        // ── Filter kategori ──
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // ── Filter tahun terbit ──
        if ($request->filled('tahun')) {
            $query->where('tahun_terbit', $request->tahun);
        }

        // ── Filter ketersediaan ──
        if ($request->filled('ketersediaan')) {
            if ($request->ketersediaan === 'tersedia') {
                $query->where('stok', '>', 0);
            } elseif ($request->ketersediaan === 'habis') {
                $query->where('stok', 0);
            }
        }

        $bukus = $query->latest()->get();

        // Statistik hasil pencarian
        $totalBuku    = $bukus->count();
        $bukuTersedia = $bukus->where('stok', '>', 0)->count();
        $bukuHabis    = $bukus->where('stok', 0)->count();

        // Daftar kategori & tahun untuk dropdown filter
        $kategoris = Buku::distinct()->orderBy('kategori')->pluck('kategori');
        $tahuns    = Buku::distinct()->orderByDesc('tahun_terbit')->pluck('tahun_terbit');

        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'kategoris',
            'tahuns'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Akan diimplementasi di pertemuan 12
        return view('buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBukuRequest $request)
    {
        try {
            //Create buku baru dengan data yang sudah divalidasi
            Buku::create($request->validated());

            //Redirect ke halaman index dengan pesan sukses
            return redirect()->route('buku.index')
                ->with('success', 'Buku berhasil ditambahkan!');
        } catch (\Exception $e) {
            //Redirect kembali dengan pesan error jika terjadi kesalahan
            return redirect()->back()
                ->withInput()
                ->with('Error', 'Gagal menambahkan buku: ' . $e->getMessage());
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Find buku by ID, throw 404 if not found
        $buku = Buku::findOrFail($id);

        // Return view detail buku
        return view('buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Akan diimplementasi di pertemuan 12
        try {
            $buku = Buku::findOrFail($id);
            return view('buku.edit', compact('buku'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Buku tidak ditemukan.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBukuRequest $request, string $id)
    {
        // Akan diimplementasi di pertemuan 12
        try {
            $buku = Buku::findOrFail($id);

            // Update buku dengan data yang sudah divalidasi
            $buku->update($request->validated());

            // Redirect dengan pesan sukses
            return redirect()->route('buku.show', $buku->id)
                ->with('success', 'Buku berhasil diperbarui!');

        } catch (\Exception $e) {
            // Redirect kembali dengan pesan error jika terjadi kesalahan
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui buku: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $buku = Buku::findOrFail($id);
            $judulBuku = $buku->judul;
            $buku->delete();

            // Redirect dengan pesan sukses
            return redirect()->route('buku.index')
                ->with('success', "Buku '{$judulBuku}' berhasil dihapus!");

        } catch (\Exception $e) {
            // Redirect kembali dengan pesan error jika terjadi kesalahan
            return redirect()->back()
                ->with('error', 'Gagal menghapus buku: ' . $e->getMessage());
        }
    }

    /**
     * Bulk delete buku berdasarkan ID yang dipilih.
     * Route: POST /buku/bulk-delete
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->buku_ids;

        if (empty($ids)) {
            return redirect()->route('buku.index')
                ->with('error', 'Tidak ada buku yang dipilih untuk dihapus.');
        }

        $jumlah = count($ids);
        Buku::whereIn('id', $ids)->delete();

        return redirect()->route('buku.index')
            ->with('success', $jumlah . ' buku berhasil dihapus!');
    }

    /**
     * Export semua data buku ke file CSV.
     * Route: GET /buku/export
     */
    public function export()
    {
        $bukus = Buku::all();

        $filename = 'buku_' . date('Y-m-d_His') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($bukus) {
            $file = fopen('php://output', 'w');

            // Header CSV
            fputcsv($file, [
                'Kode Buku', 'Judul', 'Kategori', 'Pengarang',
                'Penerbit', 'Tahun', 'ISBN', 'Harga', 'Stok',
            ]);

            // Data rows
            foreach ($bukus as $buku) {
                fputcsv($file, [
                    $buku->kode_buku,
                    $buku->judul,
                    $buku->kategori,
                    $buku->pengarang,
                    $buku->penerbit,
                    $buku->tahun_terbit,
                    $buku->isbn,
                    $buku->harga,
                    $buku->stok,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Filter buku berdasarkan kategori.
     */
    public function filterKategori($kategori)
    {
        $bukus = Buku::where('kategori', $kategori)->latest()->get();

        $totalBuku = $bukus->count();
        $bukuTersedia = $bukus->where('stok', '>', 0)->count();
        $bukuHabis = $bukus->where('stok', 0)->count();

        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'kategori'
        ));
    }
}
