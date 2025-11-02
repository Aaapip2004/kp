<?php

namespace App\Http\Controllers;

use App\Models\Sertifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // Import Facade File

class SertifikasiController extends Controller
{
    /**
     * Menampilkan daftar semua sertifikasi. (Read)
     */
    public function index()
    {
        $sertifikasis = Sertifikasi::latest()->paginate(10);
        return view('sertifikasi.index', compact('sertifikasis'));
    }

    public function publicIndex()
    {
        // Ambil data sertifikasi, urutkan dari yang terbaru, dan gunakan paginasi
        $sertifikasis = Sertifikasi::latest()->paginate(9); // Angka 9 cocok untuk grid 3 kolom
        
        // Kirim data ke view publik
        return view('user.sertifikasi', compact('sertifikasis'));
    }

    /**
     * Menampilkan form untuk membuat sertifikasi baru. (Create)
     */
    public function create()
    {
        return view('sertifikasi.create');
    }

    /**
     * Menyimpan sertifikasi baru ke database. (Create)
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|mimes:jpeg,png,jpg,gif,svg,pdf|max:2048',
        ]);

        // 2. Proses upload gambar ke public/storage/sertifikasi
        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            // Membuat nama file yang unik untuk menghindari konflik
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            // Pindahkan file ke direktori tujuan
            $image->move(public_path('storage/sertifikasi'), $imageName);
            // Simpan nama file ke dalam data yang akan divalidasi
            $validatedData['gambar'] = $imageName;
        }

        // 3. Simpan data ke database
        Sertifikasi::create($validatedData);

        // 4. Redirect dengan pesan sukses
        return redirect()->route('sertifikasi-manage.index')
                         ->with('success', 'Sertifikasi berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu sertifikasi. (Read)
     */
    public function show(Sertifikasi $sertifikasi)
    {
        return view('sertifikasi.show', compact('sertifikasi'));
    }

    /**
     * Menampilkan form untuk mengedit sertifikasi. (Update)
     */
    public function edit(Sertifikasi $sertifikasi_manage)
    {
        return view('sertifikasi.edit', ['sertifikasi' => $sertifikasi_manage]);
    }

    /**
     * Memperbarui sertifikasi di database. (Update)
     */
    public function update(Request $request, Sertifikasi $sertifikasi_manage)
    {
        // 1. Validasi input
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|mimes:jpeg,png,jpg,gif,svg,pdf|max:2048',
        ]);

        // 2. Cek apakah ada gambar baru yang di-upload
        if ($request->hasFile('gambar')) {
            // Path gambar lama
            $oldImagePath = public_path('storage/sertifikasi/' . $sertifikasi_manage->gambar);
            
            // Hapus gambar lama jika ada
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }

            // Upload gambar baru
            $image = $request->file('gambar');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage/sertifikasi'), $imageName);
            $validatedData['gambar'] = $imageName;
        }

        // 3. Update data di database
        $sertifikasi_manage->update($validatedData);

        // 4. Redirect dengan pesan sukses
        return redirect()->route('sertifikasi-manage.index')
                         ->with('success', 'Sertifikasi berhasil diperbarui.');
    }

    /**
     * Menghapus sertifikasi dari database. (Delete)
     */
    public function destroy(Sertifikasi $sertifikasi_manage)
    {
        // 1. Path ke gambar
        $imagePath = public_path('storage/sertifikasi/' . $sertifikasi_manage->gambar);

        // Hapus gambar dari storage jika file ada
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }
        
        // 2. Hapus data dari database
        $sertifikasi_manage->delete();

        // 3. Redirect dengan pesan sukses
        return redirect()->route('sertifikasi-manage.index')
                         ->with('success', 'Sertifikasi berhasil dihapus.');
    }
}