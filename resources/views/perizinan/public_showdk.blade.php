<x-layouts.nav>
    <x-slot:title>
        Detail: {{ $perizinan->nomor_izin }}
    </x-slot:title>

    {{-- Diberi padding top (pt-4) pada container --}}
    <div class="container pt-4 mb-5">
        
        {{-- Logika Judul Dokumen (Penting: Kembalikan logika ini) --}}
        @php
            // Logika untuk mengambil nama file dari path.
            $pathParts = explode('/', $perizinan->file_path ?? 'Dokumen Tidak Ditemukan');
            $fileName = end($pathParts);
            if ($fileName === 'Dokumen Tidak Ditemukan') {
                $fileName = 'Uraian Dokumen'; // Fallback jika path tidak ada
            }
        @endphp

        {{-- Menghapus blok sticky-top yang kosong --}}
        
        {{-- Judul Dokumen (Tidak perlu pt-3 karena sudah ada pt-4 pada container) --}}
        <h4 class="mb-3">{{ $fileName }}</h4>
        
        <hr>

        <div class="mb-4">
        <div class="card shadow-sm mb-5"> 
            
            {{-- Gabungkan Tampilan Pratinjau, Kembali, dan Unduh di Card Header --}}
            <div class="card-header d-flex justify-content-between align-items-center">
                
                {{-- Judul Tampilan Pratinjau (kiri) --}}
                <h5 class="mb-0">Tampilan Pratinjau</h5>
                
                {{-- Kumpulan Tombol (kanan) --}}
                <div>
                    {{-- Tombol Kembali ke Perizinan --}}
                    <a href="{{ route('public.dokumen_lingkungan', $perizinan->kategori) }}" class="btn btn-secondary btn-sm me-2">
                        <i class="bi bi-arrow-left"></i> Kembali ke Perizinan 
                    </a>
                </div>
            </div>
            
            <div class="card-body p-0">
                @if($perizinan->file_path && Illuminate\Support\Facades\Storage::disk('public')->exists($perizinan->file_path))
                    <iframe 
                        src="{{ asset('storage/' . $perizinan->file_path) }}" 
                        width="100%" 
                        height="800px" 
                        style="border: none;"
                        title="Pratinjau Dokumen {{ $perizinan->nomor_izin }}"
                    >
                        <p class="p-3 text-center">
                            Browser Anda tidak mendukung pratinjau PDF. Silakan 
                            <a href="{{ asset('storage/' . $perizinan->file_path) }}" class="btn btn-sm btn-primary">unduh file</a> 
                            untuk melihatnya.
                        </p>
                    </iframe>
                @else
                    <div class="alert alert-danger m-3 text-center">
                        Dokumen **{{ $perizinan->nomor_izin }}** tidak ditemukan.
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.nav>