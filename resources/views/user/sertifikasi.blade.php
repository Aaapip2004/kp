<x-layouts.nav>
<div class="p-5 rounded-3 text-white hero-section d-flex flex-column align-items-center justify-content-center text-center"
     style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('{{ asset('image/foto-1.png') }}'); background-size: cover; background-position: center; min-height: 50vh;">
     <h1 class="display-4 fw-bold mt-5">Sertifikasi Perusahaan</h1>
</div>   
<div class="container py-5 custom-font">
    <section id="penjelasan-sertifikasi" class="mb-5">
        <h1 class="text-center fw-bold mb-4">Standar Legalitas & Kelestarian Kami </h1>
        <p class="text-center text-muted mb-5">Sebagai Pemegang Perizinan Berusaha Pemanfaatan Hutan (PBPH) di Murung Raya, Kalimantan Tengah, PT Samudera Rejeki Perkasa berkomitmen pada pengelolaan hutan yang bertanggung jawab. Kami memegang sertifikasi kunci yang menjamin Legalitas dan Kelestarian seluruh operasional kami.</p>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card h-100 shadow-lg border-success card-hover-effect">
                    <div class="card-header bg-success-subtle text-dark border-success">
                        <h3 class="h6 mb-0" id="phl-heading">Pengelolaan Hutan Produksi Lestari (PHPL)</h3>
                    </div>
                    <div class="card-body" aria-labelledby="phl-heading">
                        <p class="card-text small text-dark">
                            Sertifikasi ini menilai kinerja kami dalam aspek produksi, ekologi, dan sosial. PHPL memastikan bahwa pemanfaatan hutan dilakukan secara lestari dan berkelanjutan, melalui audit ketat oleh Lembaga Penilai dan Verifikasi Independen (LPVI).
                        </p>
                        <span class="badge rounded-pill bg-success text-white mt-2">Jaminan Kelestarian</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-5">
                <div class="card h-100 shadow-lg border-primary card-hover-effect">
                    <div class="card-header bg-primary-subtle text-dark border-primary">
                        <h3 class="h6 mb-0" id="svlk-heading">Verifikasi Legalitas Kayu (VLK)</h3>
                    </div>
                    <div class="card-body" aria-labelledby="svlk-heading">
                        <p class="card-text small text-dark">
                            VLK menjamin bahwa produk utama kami, yaitu Kayu Bulat, serta seluruh proses operasionalnya, berasal dari sumber yang 100% legal dan sah. Ini adalah kunci untuk akses pasar domestik dan internasional.
                        </p>
                        <span class="badge rounded-pill bg-primary text-white mt-2">Jaminan Legalitas Produk</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <hr>

    <section id="dokumen-sertifikasi">
        <h2 class="text-center mb-5 text-dark fw-bold">Dokumen Sertifikasi Perusahaan </h2>

        <div class="row g-4">
            @forelse ($sertifikasis as $sertifikasi)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-lg card-custom border border-success-subtle card-hover-effect" aria-labelledby="sertifikat-{{ $sertifikasi->id }}">
                        <a href="#modal-sertifikasi-{{ $sertifikasi->id }}" data-bs-toggle="modal" aria-label="Lihat detail dan gambar sertifikasi {{ $sertifikasi->judul }}" role="button">
                            <img src="{{ asset('storage/sertifikasi/' . $sertifikasi->gambar) }}" class="card-img-top" alt="Thumbnail sertifikasi {{ $sertifikasi->judul }}" style="height: 200px; object-fit: cover;">
                        </a>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-dark" id="sertifikat-{{ $sertifikasi->id }}">{{ $sertifikasi->judul }}</h5>
                            <p class="card-text text-dark flex-grow-1">{{ Str::limit($sertifikasi->deskripsi, 100) }}</p>
                            <small class="text-muted mt-2">Diunggah pada: {{ $sertifikasi->created_at->format('d M Y') }}</small>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modal-sertifikasi-{{ $sertifikasi->id }}" tabindex="-1" aria-labelledby="modalLabel-{{ $sertifikasi->id }}" aria-hidden="true" aria-modal="true" role="dialog">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title text-dark" id="modalLabel-{{ $sertifikasi->id }}">{{ $sertifikasi->judul }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="{{ asset('storage/sertifikasi/' . $sertifikasi->gambar) }}" class="img-fluid border rounded shadow-lg" alt="Gambar penuh sertifikasi {{ $sertifikasi->judul }}">
                                <p class="mt-3 text-muted">{{ $sertifikasi->deskripsi }}</p> </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                {{-- <a href="{{ asset('storage/sertifikasi/' . $sertifikasi->gambar) }}" class="btn btn-primary" download>Unduh</a> --}}
                            </div>
                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center" role="alert">
                        Saat ini belum ada data sertifikasi yang tersedia.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $sertifikasis->links() }}
        </div>
    </section>
</div>
</x-layouts.nav>