<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    /**
     * Menampilkan daftar semua dokumen, dengan filter kategori.
     */
    public function index(Request $request)
    {
        $category = $request->input('category');
        
        $query = Document::latest();

        if ($category) {
            $query->where('category', $category);
        }

        $documents = $query->get();
        
        return view('documents.index', compact('documents'));
    }

    /**
     * Menampilkan daftar dokumen publik (tanpa login) dengan kategori.
     */
    public function publicIndex(Request $request)
    {
        $category = $request->input('category');

        $query = Document::latest();

        if ($category) {
            $query->where('category', $category);
        }

        $documents = $query->get();
        return view('documents.public_documents', compact('documents'));
    }

    /**
     * Menampilkan formulir untuk mengunggah dokumen baru.
     */
    public function create()
    {
        return view('documents.create');
    }

    /**
     * Menyimpan dokumen yang diunggah ke storage dan database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'document' => 'required|mimes:pdf,docx,doc,xlsx,xls|max:10240',
            'category' => 'required|in:PLH,VLHH',
        ], [
            'document.required' => 'Dokumen harus diunggah.',
            'document.mimes' => 'Format dokumen harus PDF, DOCX, DOC, XLSX, atau XLS.',
            'document.max' => 'Ukuran dokumen tidak boleh lebih dari 10 MB.',
            'category.required' => 'Kategori harus dipilih.',
        ]);

        $file = $request->file('document');
        $path = $file->store('documents', 'public');
        $originalName = $file->getClientOriginalName();

        Document::create([
            'file_path' => $path,
            'file_name' => $originalName,
            'user_id' => Auth::id(),
            'category' => $request->category,
        ]);

        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil diunggah!');
    }

    /**
     * Menampilkan detail dokumen.
     */
    public function show(Document $document)
    {
        return view('documents.show', compact('document'));
    }

    /**
     * Mengunduh dokumen.
     */
    public function download(Document $document)
    {
        if (Storage::disk('public')->exists($document->file_path)) {
            return response()->download(storage_path('app/public/' . $document->file_path), $document->file_name);
        }

        return redirect()->back()->with('error', 'Dokumen tidak ditemukan.');
    }

    /**
     * Menampilkan formulir untuk mengedit dokumen.
     */
    public function edit(Document $document)
    {
        return view('documents.edit', compact('document'));
    }

    /**
     * Memperbarui dokumen yang sudah ada.
     */
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'document' => 'required|mimes:pdf,docx,doc,xlsx,xls|max:10240',
            'category' => 'required|in:PLH,VLHH',
        ], [
            'document.required' => 'Dokumen baru harus diunggah untuk memperbarui.',
            'document.mimes' => 'Format dokumen harus PDF, DOCX, DOC, XLSX, atau XLS.',
            'document.max' => 'Ukuran dokumen tidak boleh lebih dari 10 MB.',
            'category.required' => 'Kategori harus dipilih.',
        ]);

        // Hapus file lama jika ada
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        // Simpan file baru
        $file = $request->file('document');
        $path = $file->store('documents', 'public');
        $originalName = $file->getClientOriginalName();

        // Perbarui data dokumen di database
        $document->update([
            'file_path' => $path,
            'file_name' => $originalName,
            'category' => $request->category,
        ]);

        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil diperbarui!');
    }

    /**
     * Menghapus dokumen dari storage dan database.
     */
    public function destroy(Document $document)
    {
        // Hapus file dari storage terlebih dahulu
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        // Hapus data dokumen dari database
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil dihapus!');
    }
}