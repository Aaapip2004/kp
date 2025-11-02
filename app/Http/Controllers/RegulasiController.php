<?php

namespace App\Http\Controllers;

use App\Models\Regulasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RegulasiController extends Controller
{
    /**
     * Menampilkan daftar regulasi untuk HALAMAN PUBLIK (Mendukung Live Search/AJAX).
     */
    public function publicIndex(Request $request)
    {
        $query = Regulasi::query();
        
        if ($request->has('search')) {
            $search = $request->input('search');
            // Menggunakan where dan orWhere untuk mencari di judul dan deskripsi
            $query->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%');
        }
        
        // PERBAIKAN PENTING: Mengganti latest() dengan orderBy('judul', 'asc') untuk pengurutan abjad
        $regulations = $query->orderBy('judul', 'asc')->paginate(10)->withQueryString(); 
        
        // Pastikan path view ini sudah benar
        return view('regulasi.public', compact('regulations'));
    }

    /**
     * Menampilkan daftar regulasi untuk HALAMAN ADMIN.
     */
    public function index()
    {
        $regulations = Regulasi::latest()->paginate(10);
        // DIUBAH: Path view disesuaikan
        return view('regulasi.index', compact('regulations'));
    }

    /**
     * Menampilkan form untuk membuat regulasi baru.
     */
    public function create()
    {
        // DIUBAH: Path view disesuaikan
        return view('regulasi.create');
    }

    /**
     * Menyimpan regulasi baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_regulasi' => 'required|file|mimes:pdf,doc,docx|max:20480',
        ]);

        $file = $request->file('file_regulasi');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        
        $file->storeAs('regulasi', $namaFile, 'public');

        Regulasi::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi_file' => $namaFile,
            'ukuran_file' => round($file->getSize() / 1024, 2) . ' KB',
        ]);

        return redirect()->route('regulasi-manage.index')->with('success', 'Regulasi berhasil ditambahkan.');
    }

    public function edit(Regulasi $regulasi_manage)
    {
        return view('regulasi.edit', ['regulasi' => $regulasi_manage]);
    }
    
    /**
     * Memperbarui data regulasi di database.
     */
    public function update(Request $request, Regulasi $regulasi_manage)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_regulasi' => 'nullable|file|mimes:pdf,doc,docx|max:20480',
        ]);

        $namaFile = $regulasi_manage->lokasi_file;
        $ukuranFile = $regulasi_manage->ukuran_file;

        if ($request->hasFile('file_regulasi')) {
            // Hapus file lama dari disk 'public'
            if ($namaFile) {
                Storage::disk('public')->delete('regulasi/' . $namaFile);
            }

            // Simpan file baru ke disk 'public'
            $file = $request->file('file_regulasi');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('regulasi', $namaFile, 'public');
            $ukuranFile = round($file->getSize() / 1024, 2) . ' KB';
        }

        $regulasi_manage->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi_file' => $namaFile,
            'ukuran_file' => $ukuranFile,
        ]);

        return redirect()->route('regulasi-manage.index')->with('success', 'Regulasi berhasil diperbarui.');
    }

    public function destroy(Regulasi $regulasi_manage)
    {
        // PERBAIKAN: Pastikan untuk menghapus dari disk 'public'.
        if ($regulasi_manage->lokasi_file) {
            Storage::disk('public')->delete('regulasi/' . $regulasi_manage->lokasi_file);
        }

        $regulasi_manage->delete();

        return redirect()->route('regulasi-manage.index')->with('success', 'Regulasi berhasil dihapus.');
    }

    public function download(Regulasi $regulation)
    {
        $filePath = $regulation->lokasi_file;
        $fullPathPrefix = 'public/regulasi/';
        $fullPath = $fullPathPrefix . $filePath;

        // 1. Cek apakah nama file ada di database dan file-nya ada di storage.
        if (!$filePath || !Storage::exists($fullPath)) {
            // Jika tidak ada, kembalikan ke halaman sebelumnya dengan pesan error.
            return redirect()->back()->with('error', 'Dokumen tidak ditemukan atau telah dihapus.');
        }

        // 2. Jika file ada, mulai proses unduh.
        // Nama file saat diunduh akan diambil dari judul + ekstensinya.
        $originalFileName = $regulation->judul . '.' . pathinfo($filePath, PATHINFO_EXTENSION);

        return Storage::download($fullPath, $originalFileName);
    }
}