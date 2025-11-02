<x-layouts.app>
    <x-slot:title>
        Tambah Data Perizinan
    </x-slot:title>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h4>Tambah Data Perizinan Baru</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('perizinan.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                                    <option value="" disabled selected>-- Pilih Kategori --</option>
                                    <option value="SK PBPH" {{ old('kategori') == 'SK PBPH' ? 'selected' : '' }}>SK PBPH</option>
                                    <option value="Dokumen Lingkungan" {{ old('kategori') == 'Dokumen Lingkungan' ? 'selected' : '' }}>Dokumen Lingkungan</option>
                                </select>
                                @error('kategori')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Nomor Izin Dihapus --}}
                            {{--
                            <div class="mb-3">
                                <label for="nomor_izin" class="form-label">Nomor Izin <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nomor_izin') is-invalid @enderror" id="nomor_izin" name="nomor_izin" value="{{ old('nomor_izin') }}" required>
                                @error('nomor_izin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            --}}

                            {{-- Tanggal Berlaku & Kadaluarsa Dihapus --}}
                            {{--
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_berlaku" class="form-label">Tanggal Berlaku</label>
                                    <input type="date" class="form-control @error('tanggal_berlaku') is-invalid @enderror" id="tanggal_berlaku" name="tanggal_berlaku" value="{{ old('tanggal_berlaku') }}">
                                    @error('tanggal_berlaku')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_kadaluarsa" class="form-label">Tanggal Kadaluarsa</label>
                                    <input type="date" class="form-control @error('tanggal_kadaluarsa') is-invalid @enderror" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa') }}">
                                    @error('tanggal_kadaluarsa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            --}}

                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="dokumen" class="form-label">Upload Dokumen (PDF) <span class="text-danger">*</span></label>
                                <input class="form-control @error('dokumen') is-invalid @enderror" type="file" id="dokumen" name="dokumen" accept=".pdf" required>
                                <small class="form-text text-muted">File yang diizinkan: .pdf (Maksimal 2MB)</small>
                                @error('dokumen')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('perizinan.index') }}" class="btn btn-secondary me-2">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>