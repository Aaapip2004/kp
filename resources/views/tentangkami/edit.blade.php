<x-layouts.app>
    <x-slot name="title">
        Edit Halaman Tentang Kami
    </x-slot>
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-success text-white">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-image me-2"></i>Kelola Struktur Organisasi
                        </h6>
                    </div>
                    <div class="card-body">
                        @if (session('success_visimisi'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success_visimisi') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Terdapat Kesalahan!</h5>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- Menggunakan form yang sama untuk update VisiMisi karena di dalamnya ada logika gambar --}}
                        <form action="{{ route('tentangkami.visimisi.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            {{-- Menyimpan data visi, misi, dan tujuan yang sudah ada sebagai hidden input agar tidak hilang --}}
                            <input type="hidden" name="visi" value="{{ old('visi', $visiMisi->visi) }}">
                            <input type="hidden" name="misi" value="{{ old('misi', $visiMisi->misi) }}">
                            <input type="hidden" name="tujuan_pbph" value="{{ old('tujuan_pbph', $visiMisi->tujuan_pbph) }}">


                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="gambar_struktur_organisasi" class="form-label">Upload Gambar Struktur Organisasi</label>
                                        <input type="file" name="gambar_struktur_organisasi" id="gambar_struktur_organisasi" class="form-control" required>
                                        <small class="form-text text-muted">Hanya terima file gambar (jpeg, png, jpg, gif, svg). Max: 2MB</small>
                                    </div>
                                </div>
                                @if ($visiMisi->url_gambar_struktur_organisasi)
                                    <div class="col-md-6">
                                        <div class="mb-3 text-center">
                                            <label class="form-label d-block">Gambar Saat Ini:</label>
                                            <img src="{{ asset('storage/' . $visiMisi->url_gambar_struktur_organisasi) }}" alt="Struktur Organisasi" class="img-thumbnail" style="max-height: 200px; max-width: 100%;">
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <button type="submit" class="btn btn-success mt-3">
                                <i class="fas fa-save me-2"></i>Simpan Gambar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
</x-layouts.app>