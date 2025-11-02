<x-layouts.app>
    <x-slot name="title">
        Edit Regulasi
    </x-slot>

    <h1 class="h3 mb-4 text-gray-800">Edit Regulasi</h1>

    <div class="card shadow mb-4">
        {{-- Diubah menjadi tema hijau (success) agar seragam --}}
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-edit me-2"></i>Edit Regulasi: {{ $regulasi->judul }}
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('regulasi-manage.update', $regulasi) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Regulasi</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $regulasi->judul) }}" required>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $regulasi->deskripsi) }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="file_regulasi" class="form-label">Ganti File (Opsional)</label>
                    <p class="text-muted small mb-1">File saat ini: <a href="{{ asset('storage/' . $regulasi->lokasi_file) }}" target="_blank">{{ $regulasi->nama_file_asli }}</a></p>
                    <input type="file" class="form-control" id="file_regulasi" name="file_regulasi">
                    <div class="form-text">Biarkan kosong jika tidak ingin mengganti file.</div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('regulasi-manage.index') }}" class="btn btn-secondary me-2">
                        <i class="fas fa-times me-2"></i>Batal
                    </a>
                    {{-- Tombol diubah menjadi hijau (success) agar seragam --}}
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-sync-alt me-2"></i>Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

