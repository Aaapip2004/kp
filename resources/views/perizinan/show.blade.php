<x-layouts.app>
    <x-slot:title>
        Detail Perizinan
    </x-slot:title>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="card shadow-sm">
                    <div class="card-header">
                        {{-- Judul diubah untuk menghilangkan Nomor Izin --}}
                        <h3>Detail Perizinan</h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p><strong>Kategori:</strong><br> {{ $perizinan->kategori }}</p>
                                {{-- Nomor Izin Dihapus --}}
                                {{-- <p><strong>Nomor Izin:</strong><br> {{ $perizinan->nomor_izin }}</p> --}}
                            </div>
                            <div class="col-md-6">
                                {{-- Tanggal Berlaku Dihapus --}}
                                {{-- <p><strong>Tanggal Berlaku:</strong><br> {{ $perizinan->tanggal_berlaku ? \Carbon\Carbon::parse($perizinan->tanggal_berlaku)->format('d F Y') : '-' }}</p> --}}
                                {{-- Tanggal Kadaluarsa Dihapus --}}
                                {{-- <p><strong>Tanggal Kadaluarsa:</strong><br> {{ $perizinan->tanggal_kadaluarsa ? \Carbon\Carbon::parse($perizinan->tanggal_kadaluarsa)->format('d F Y') : '-' }}</p> --}}
                            </div>
                            <div class="col-md-12">
                                <p><strong>Keterangan:</strong><br> {{ $perizinan->keterangan ?? '-' }}</p>
                            </div>
                        </div>
                        <hr>

                        <h4>Pratinjau Dokumen</h4>

                        {{-- Cek apakah file_path ada dan file benar-benar tersedia di storage --}}
                        @if($perizinan->file_path && Illuminate\Support\Facades\Storage::disk('public')->exists($perizinan->file_path))
                            <div class="border p-2 bg-light">
                                {{-- Sematkan PDF menggunakan iframe untuk pratinjau --}}
                                <iframe src="{{ asset('storage/' . $perizinan->file_path) }}" width="100%" height="700px" style="border: none;">
                                    Browser Anda tidak mendukung pratinjau PDF. Silakan unduh file untuk melihatnya.
                                    <a href="{{ asset('storage/' . $perizinan->file_path) }}">Unduh PDF</a>
                                </iframe>
                            </div>
                            <div class="mt-3">
                                 <a href="{{ asset('storage/' . $perizinan->file_path) }}" target="_blank" class="btn btn-primary">
                                    <i class="bi bi-box-arrow-up-right"></i> Buka di Tab Baru / Unduh
                                </a>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                Dokumen tidak ditemukan atau belum diunggah.
                            </div>
                        @endif
                    </div>
                    <div class="card-footer text-end">
                        <a href="{{ route('perizinan.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>