<?php

namespace App\Http\Controllers;

use App\Models\Library;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; 

class LibraryController extends Controller
{
    /**
     * Menampilkan daftar data di halaman publik dengan fitur pencarian.
     */
    public function pindex(Request $request)
    {
        $query = Library::latest();

        if ($request->has('search') && $request->input('search') != '') {
            $search = $request->input('search');
            
            // Mencari di kolom 'title' atau 'description'
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Eksekusi query dengan paginasi dan tambahkan query string ke link paginasi
        $libraries = $query->paginate(10)->withQueryString();

        return view('user.library', compact('libraries'));
    }

    /**
     * Menampilkan daftar data di halaman manajemen (admin/pengguna terautentikasi).
     */
    public function index()
    {
        // Ambil semua data, urutkan dari yang terbaru, dan gunakan pagination
        $libraries = Library::latest()->paginate(10);
        return view('libraries.index', compact('libraries'));
    }

    /**
     * Menampilkan form untuk membuat data baru.
     */
    public function create()
    {
        return view('libraries.create', ['library' => new Library()]);
    }

    /**
     * Menyimpan data baru ke database.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4048', // Maks 4MB
        ]);

        $validatedData['user_id'] = Auth::id();

        if ($request->hasFile('image')) {
            // Simpan gambar ke direktori storage/app/public/library_images
            $path = $request->file('image')->store('library_images', 'public');
            $validatedData['image'] = $path;
        }

        Library::create($validatedData);

        return redirect()->route('libraries.index')
                         ->with('success', 'Data baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu data (Publik).
     */
    public function show(Library $library)
    {
        return view('libraries.show', compact('library'));
    }

    /**
     * Menampilkan form untuk mengedit data.
     */
    public function edit(Library $library)
    {
        return view('libraries.edit', compact('library'));
    }

    /**
     * Memperbarui data di database.
     */
    public function update(Request $request, Library $library)
    {
        // Validasi data
        $validatedData = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4048',
        ]);
        
        $validatedData['user_id'] = Auth::id();

        // Handle Image Upload saat update
        if ($request->hasFile('image')) {
            // Hapus gambar lama (jika ada)
            if ($library->image) {
                Storage::disk('public')->delete($library->image);
            }
            // Simpan gambar baru
            $path = $request->file('image')->store('library_images', 'public');
            $validatedData['image'] = $path;
        } else {
             // Jika tidak ada file baru diupload, pertahankan gambar lama
             $validatedData['image'] = $library->image;
        }

        $library->update($validatedData);

        return redirect()->route('libraries.index')
                         ->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Menghapus data dari database.
     */
    public function destroy(Library $library)
    {
        // Hapus file gambar terkait sebelum menghapus record database
        if ($library->image) {
            Storage::disk('public')->delete($library->image);
        }
        
        $library->delete();

        return redirect()->route('libraries.index')
                         ->with('success', 'Data berhasil dihapus.');
    }
}