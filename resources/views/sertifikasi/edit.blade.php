<x-layouts.app>
    <x-slot name="title">
        Edit Sertifikasi
    </x-slot>

    <h1 class="h3 mb-4 text-gray-800">Edit Sertifikasi</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-warning text-dark">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-edit me-2"></i>Edit Sertifikasi: {{ $sertifikasi->judul }}
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('sertifikasi-manage.update', $sertifikasi->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul</label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $sertifikasi->judul) }}">
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="5">{{ old('deskripsi', $sertifikasi->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="gambar" class="form-label">Ganti Gambar (Opsional)</label>
                    <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar">
                    <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    
                    <div class="mt-3">
                        <p class="mb-1 text-muted small">Gambar Saat Ini:</p>
                        <img src="{{ asset('storage/sertifikasi/' . $sertifikasi->gambar) }}" width="200" class="img-thumbnail">
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('sertifikasi-manage.index') }}" class="btn btn-secondary me-2">
                        <i class="fas fa-times me-2"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-sync-alt me-2"></i>Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
