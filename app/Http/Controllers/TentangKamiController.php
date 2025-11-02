<?php

namespace App\Http\Controllers;

use App\Models\VisiMisi;
use App\Models\Sejarah_Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TentangKamiController extends Controller
{
    public function index()
    {
        // Ambil data visi & misi (diasumsikan hanya ada satu baris)
        $visiMisi = VisiMisi::first();

        // Ambil semua data sejarah, diurutkan berdasarkan tahun
        $sejarahItems = Sejarah_Perusahaan::orderBy('tahun', 'asc')->get();

        // Kirim semua data ke view publik 'user.tentangkami'
        return view('user.tentangkami', compact('visiMisi', 'sejarahItems'));
    }
    
    public function edit()
    {
        $visiMisi = VisiMisi::firstOrCreate(
            [],
            [
                'visi' => 'Tuliskan visi perusahaan di sini.',
                'misi' => 'Tuliskan misi perusahaan di sini.',
                'url_gambar_struktur_organisasi' => ''
            ]
        );

        $sejarahItems = Sejarah_Perusahaan::orderBy('tahun', 'asc')->get();
        
        return view('tentangkami.edit', compact('visiMisi', 'sejarahItems'));
    }

    /**
     * Mengupdate data Visi & Misi, sekarang dengan file upload.
     */
    public function updateVisiMisi(Request $request)
    {
        $validatedData = $request->validate([
            'visi' => 'required|string',
            'misi' => 'required|string',
            'tujuan_pbph' => 'nullable|string',
            // Validasi untuk gambar: boleh kosong, tipe file harus gambar, maks 2MB
            'gambar_struktur_organisasi' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $visiMisi = VisiMisi::first();

        // Cek apakah ada file gambar baru yang di-upload
        if ($request->hasFile('gambar_struktur_organisasi')) {
            if ($visiMisi->url_gambar_struktur_organisasi && Storage::disk('public')->exists($visiMisi->url_gambar_struktur_organisasi)) {
                Storage::disk('public')->delete($visiMisi->url_gambar_struktur_organisasi);
            }

            // 2. Simpan gambar baru dan dapatkan path-nya
            $path = $request->file('gambar_struktur_organisasi')->store('struktur-organisasi', 'public');
            
            // 3. Simpan path baru ke dalam data yang akan diupdate
            $validatedData['url_gambar_struktur_organisasi'] = $path;
        }

        $visiMisi->update($validatedData);

        return back()->with('success_visimisi', 'Data Visi & Misi berhasil diperbarui!');
    }

    /**
     * Menyimpan data Sejarah Perusahaan baru.
     */
    public function storeSejarah(Request $request)
    {
        $validatedData = $request->validate([
            'tahun' => 'required|integer|digits:4',
            'judul_peristiwa' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        Sejarah_Perusahaan::create($validatedData);

        return back()->with('success_sejarah', 'Data sejarah berhasil ditambahkan!');
    }

    /**
     * Mengupdate data Sejarah Perusahaan yang ada.
     */
    public function updateSejarah(Request $request, Sejarah_Perusahaan $sejarah)
    {
        $validatedData = $request->validate([
            'tahun' => 'required|integer|digits:4',
            'judul_peristiwa' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $sejarah->update($validatedData);
        
        return back()->with('success_sejarah', 'Data sejarah berhasil diperbarui!');
    }

    /**
     * Menghapus data Sejarah Perusahaan.
     */
    public function destroySejarah(Sejarah_Perusahaan $sejarah)
    {
        $sejarah->delete();
        
        return back()->with('success_sejarah', 'Data sejarah berhasil dihapus.');
    }
}