<x-layouts.app>
    <x-slot name="title">
        Tambah Regulasi Baru
    </x-slot>

    <h1 class="h3 mb-4 text-gray-800">Tambah Regulasi Baru</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-plus-circle me-2"></i>Formulir Tambah Regulasi
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('regulasi-manage.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Regulasi</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" required>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="file_regulasi" class="form-label">Upload File (PDF, DOC, DOCX)</label>
                    <input type="file" class="form-control" id="file_regulasi" name="file_regulasi" required>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('regulasi-manage.index') }}" class="btn btn-secondary me-2">
                        <i class="fas fa-times me-2"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
