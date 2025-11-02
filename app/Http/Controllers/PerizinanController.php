<?php

namespace App\Http\Controllers;

use App\Models\Perizinan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PerizinanController extends Controller
{
     public function publicIndex()
    {
        return view('user.perizinan');
    }

    public function publicShow(\App\Models\Perizinan $perizinan)
    {
        return view('perizinan.public_show', compact('perizinan'));
    }

    public function publicShow2(\App\Models\Perizinan $perizinan)
    {
        return view('perizinan.public_showdk', compact('perizinan'));
    }

    /**
     * Menampilkan daftar perizinan kategori 'SK PBPH'.
     */
    public function showSkPbph()
    {
        // ... (Tidak ada perubahan pada query, tetapi pastikan kolom yang ditampilkan di view sudah diubah)
        $perizinan = \App\Models\Perizinan::where('kategori', 'SK PBPH')
                                          ->latest()
                                          ->paginate(15);
        
        return view('user.sk_pbph', [
            'perizinan' => $perizinan,
            'judul' => 'Perizinan Kategori SK PBPH'
        ]);
    }

    /**
     * Menampilkan daftar perizinan kategori 'Dokumen Lingkungan'.
     */
    public function showDokumenLingkungan()
    {
        // ... (Tidak ada perubahan pada query, tetapi pastikan kolom yang ditampilkan di view sudah diubah)
        $perizinan = \App\Models\Perizinan::where('kategori', 'Dokumen Lingkungan')
                                          ->latest()
                                          ->paginate(15);

        return view('user.dokumen_lingkungan', [
            'perizinan' => $perizinan,
            'judul' => 'Perizinan Kategori Dokumen Lingkungan'
        ]);
    }
    public function index()
    {
        // Ambil semua data dari model Perizinan, urutkan dari yang terbaru dan gunakan paginasi
        $perizinan = Perizinan::latest()->paginate(10);
        return view('perizinan.index', compact('perizinan'));
    }

    /**
     * Menampilkan form untuk membuat perizinan baru. (CREATE form)
     */
    public function create()
    {
        return view('perizinan.create');
    }

    /**
     * Menyimpan data perizinan baru ke database. (STORE new data)
     */
    public function store(Request $request)
    {
        // Validasi diubah: Nomor Izin, Tanggal Berlaku, Tanggal Kadaluarsa dihapus
        $request->validate([
            'kategori' => 'required|string|max:255',
            // 'nomor_izin' => 'required|string|unique:perizinan,nomor_izin|max:255', // Dihapus
            // 'tanggal_berlaku' => 'nullable|date', // Dihapus
            // 'tanggal_kadaluarsa' => 'nullable|date|after_or_equal:tanggal_berlaku', // Dihapus
            'keterangan' => 'nullable|string',
            'dokumen' => 'required|file|mimes:pdf|max:6000', // Nama input form
        ]);

        // Ambil semua data kecuali file
        $data = $request->except('dokumen');
        
        // Hapus data yang tidak ada di form tetapi mungkin ada di request lama (optional, jika Anda yakin data lama tidak akan dikirim)
        // Jika kolom tersebut dihapus dari database, ini tidak diperlukan.
        unset($data['nomor_izin'], $data['tanggal_berlaku'], $data['tanggal_kadaluarsa']);

        // Handle file upload dan simpan path ke kolom 'file_path'
        if ($request->hasFile('dokumen')) {
            $folder = Str::slug($request->kategori); // Membuat nama folder yang aman dari kategori
            $data['file_path'] = $request->file('dokumen')->store("perizinan/{$folder}", 'public');
        }

        // Buat record baru di database
        Perizinan::create($data);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('perizinan.index')
                         ->with('success', 'Data perizinan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu perizinan. (SHOW detail)
     */
    public function show(Perizinan $perizinan)
    {
        // Route model binding akan otomatis mencari Perizinan berdasarkan ID
        return view('perizinan.show', compact('perizinan'));
    }

    /**
     * Menampilkan form untuk mengedit perizinan. (EDIT form)
     */
    public function edit(Perizinan $perizinan)
    {
        return view('perizinan.update', compact('perizinan'));
    }

    /**
     * Memperbarui data perizinan di database. (UPDATE data)
     */
    public function update(Request $request, Perizinan $perizinan)
    {
        // Validasi diubah: Nomor Izin, Tanggal Berlaku, Tanggal Kadaluarsa dihapus
        $request->validate([
            'kategori' => 'required|string|max:255',
            // 'nomor_izin' => 'required|string|max:255|unique:perizinan,nomor_izin,' . $perizinan->id, // Dihapus
            // 'tanggal_berlaku' => 'nullable|date', // Dihapus
            // 'tanggal_kadaluarsa' => 'nullable|date|after_or_equal:tanggal_berlaku', // Dihapus
            'keterangan' => 'nullable|string',
            'dokumen' => 'nullable|file|mimes:pdf|max:2048', // File tidak wajib saat update
        ]);

        $data = $request->except('dokumen');

        // Hapus data yang tidak ada di form (optional)
        unset($data['nomor_izin'], $data['tanggal_berlaku'], $data['tanggal_kadaluarsa']);

        if ($request->hasFile('dokumen')) {
            // Hapus file lama jika ada, menggunakan kolom 'file_path'
            if ($perizinan->file_path && Storage::disk('public')->exists($perizinan->file_path)) {
                Storage::disk('public')->delete($perizinan->file_path);
            }

            // Simpan file baru dan update path di 'file_path'
            $folder = Str::slug($request->kategori);
            $data['file_path'] = $request->file('dokumen')->store("perizinan/{$folder}", 'public');
        }

        // Update data yang ada
        $perizinan->update($data);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('perizinan.index')
                         ->with('success', 'Data perizinan berhasil diperbarui.');
    }

    /**
     * Menghapus data perizinan dari database. (DELETE)
     */
    public function destroy(Perizinan $perizinan)
    {
        // Hapus file dokumen dari storage menggunakan 'file_path'
        if ($perizinan->file_path && Storage::disk('public')->exists($perizinan->file_path)) {
            Storage::disk('public')->delete($perizinan->file_path);
        }

        $perizinan->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('perizinan.index')
                         ->with('success', 'Data perizinan berhasil dihapus.');
    }
}