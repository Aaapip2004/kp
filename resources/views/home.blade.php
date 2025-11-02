<x-layouts.nav>
    <div class="p-5 text-white hero-section d-flex flex-column align-items-center justify-content-center"
         style="background-image: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), url('{{ asset('image/foto-1.png') }}'); background-size: cover; background-position: center; min-height: 100vh; background-attachment: fixed;">
        <div class="container text-center text-lg-start">
            <div class="row align-items-center">
                <div class="col-lg-10 col-md-10 col-12 mx-auto p-4">
                    <h1 class="display-3 fw-bolder mb-4 animate__animated animate__fadeInDown">
                        PT. Samudera Rejeki Perkasa: <span class="text-success">Jantung Kehutanan Lestari</span>
                    </h1>
                    <p class="lead mb-5" style="font-size: 1.25rem; line-height: 1.8; max-width: 850px; margin-left: auto; margin-right: auto;">
                        Selamat datang di pusat konservasi dan produksi kehutanan lestari. Sejak 2006, kami mengelola 87.543,48 hektar hutan Kalimantan Tengah dengan standar S-LK dan S-PHPL. Setiap langkah kami adalah kontribusi nyata bagi kelestarian bumi dan bangsa.
                    </p>
                    <div>
                        {{-- Link ke halaman 'Tentang Kami' --}}
                        <a href="{{ route('tentangkami') }}" class="btn btn-outline-light btn-lg rounded-pill px-5 fw-bold shadow-lg">
                            Tentang Kami <i class="bi bi-arrow-right-short"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-0 text-primary-emphasis">Visi dan Komitmen Kami</h2>
            <div class="section-title-divider"></div>
            <p class="fs-5 text-secondary mb-5 mx-auto" style="max-width: 900px;">
                Kami berkomitmen mengelola hutan secara lestari demi memenuhi kebutuhan saat ini tanpa mengorbankan masa depan. Melalui **praktik kehutanan yang bertanggung jawab**, kami membangun nilai ekonomi sambil menjaga keseimbangan ekosistem dan mendukung kesejahteraan masyarakat secara berkelanjutan.
            </p>

            {{-- Kartu Komitmen --}}
            <div class="row row-cols-1 row-cols-md-3 g-4 pt-4">
                <div class="col">
                    <div class="card h-100 p-4 shadow-sm border-0 tujuan-card card-link-home">
                        <div class="icon-circle icon-circle-green mx-auto mb-3">
                            <i class="bi bi-tree-fill fs-2 text-success"></i>
                        </div>
                        <h5 class="fw-bold">Keberlanjutan Lingkungan</h5>
                        <p class="text-muted small">Menjaga keanekaragaman hayati dan ekosistem vital. Kami memastikan **hutan tetap lestari**.</p>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 p-4 shadow-sm border-0 tujuan-card card-link-home">
                        <div class="icon-circle icon-circle-blue mx-auto mb-3">
                            <i class="bi bi-people-fill fs-2 text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Tanggung Jawab Sosial</h5>
                        <p class="text-muted small">Menciptakan **dampak positif** melalui kolaborasi erat dengan masyarakat lokal dan memberdayakan komunitas.</p>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 p-4 shadow-sm border-0 tujuan-card card-link-home">
                        <div class="icon-circle icon-circle-cyan mx-auto mb-3">
                            <i class="bi bi-graph-up-arrow fs-2 text-info"></i>
                        </div>
                        <h5 class="fw-bold">Pertumbuhan Ekonomi Lestari</h5>
                        <p class="text-muted small">Membangun **nilai ekonomi** yang kuat dan berkelanjutan, didorong oleh inovasi dan tata kelola transparan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Bagian Tampilan Cepat: Sertifikasi (Mengambil ide dari sertifikasi.blade.php) --}}
    <section class="featured-section py-5">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-0">Sertifikasi Kami</h2>
            <div class="section-title-divider"></div>
            <p class="text-center fs-5 text-secondary mb-5 mx-auto" style="max-width: 800px;">
                Komitmen kami terhadap kelestarian dibuktikan dengan pengakuan dan sertifikasi dari lembaga independen.
            </p>

            <div class="row g-4">
                {{-- Loop terbatas untuk 3 sertifikasi terbaru (asumsi $latestSertifikasis berisi data) --}}
                @forelse ($latestSertifikasis as $sertifikasi)
                    <div class="col-md-4 d-flex align-items-stretch">
                        {{-- Menggunakan card-link-home untuk efek hover --}}
                        <a href="{{ route('sertifikasi') }}" class="card h-100 shadow-sm card-link-home text-decoration-none text-dark border">
                            <img src="{{ asset('storage/sertifikasi/' . $sertifikasi->gambar) }}" class="card-img-top" alt="{{ $sertifikasi->judul }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title fw-bold">{{ $sertifikasi->judul }}</h5>
                                <p class="card-text text-muted small">{{ \Illuminate\Support\Str::limit($sertifikasi->deskripsi, 80) }}</p>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">Data sertifikasi terbaru belum tersedia.</div>
                    </div>
                @endforelse
            </div>

            {{-- Tombol untuk melihat semua sertifikasi --}}
            <div class="text-center mt-5">
                <a href="{{ route('sertifikasi') }}" class="btn btn-lg btn-outline-success rounded-pill px-5 fw-bold">
                    Lihat Semua Sertifikasi <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- 4. Bagian Tampilan Cepat: Regulasi (Mengambil ide dari public.blade.php) --}}
    <section class="py-5">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-0">Regulasi dan Kepatuhan</h2>
            <div class="section-title-divider"></div>
            <p class="text-center fs-5 text-secondary mb-5 mx-auto" style="max-width: 800px;">
                Transparansi dalam peraturan perusahaan dan kepatuhan terhadap hukum kehutanan Indonesia.
            </p>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    {{-- Loop terbatas untuk 3 regulasi terbaru (asumsi $latestRegulations berisi data) --}}
                    @forelse ($latestRegulations as $regulation)
                        <div class="card shadow-sm mb-3 regulation-home-card border-start border-5 border-success card-link-home">
                            <div class="card-body p-4 d-flex align-items-center">
                                {{-- Icon --}}
                                <div class="flex-shrink-0 text-center me-4 d-none d-sm-block">
                                    <i class="bi bi-file-earmark-pdf-fill text-success" style="font-size: 2.5rem;"></i>
                                </div>
                                {{-- Info --}}
                                <div class="flex-grow-1">
                                    <h5 class="card-title fw-bold mb-1">{{ $regulation->judul }}</h5>
                                    <p class="card-text text-muted mb-2 small">{{ \Illuminate\Support\Str::limit($regulation->deskripsi, 100) }}</p>
                                    <span class="badge bg-secondary fw-normal">
                                        <i class="bi bi-file-earmark-binary me-1"></i> {{ $regulation->ukuran_file }}
                                    </span>
                                </div>
                                {{-- Button --}}
                                <div class="flex-shrink-0 ms-auto">
                                    <a href="{{ route('regulasi.public') }}" class="btn btn-sm btn-outline-secondary">
                                        Lihat Detail <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-info text-center">Data regulasi terbaru belum tersedia.</div>
                    @endforelse
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('regulasi.public') }}" class="btn btn-lg btn-success rounded-pill px-5 fw-bold">
                    Lihat Semua Peraturan <i class="bi bi-book"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- 5. Bagian Tampilan Cepat: Library (Kegiatan) (Mengambil ide dari library.blade.php) --}}
    <section class="featured-section py-5">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-0">Kegiatan Terbaru Kami</h2>
            <div class="section-title-divider"></div>
            <p class="text-center fs-5 text-secondary mb-5 mx-auto" style="max-width: 800px;">
                Dokumentasi kegiatan pengelolaan hutan lestari, konservasi, dan pemberdayaan masyarakat.
            </p>

            <div class="row g-4">
                {{-- Loop terbatas untuk 3 artikel/kegiatan terbaru (asumsi $latestLibraries berisi data) --}}
                @forelse ($latestLibraries as $library)
                    <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                        {{-- Menggunakan card-link-home untuk efek hover --}}
                        <div class="card article-card w-100 shadow-sm card-link-home">
                            @if ($library->image)
                                <img src="{{ asset('storage/' . $library->image) }}" class="card-img-top" alt="Gambar untuk {{ $library->title }}" style="height: 200px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/600x400.png?text=No+Image" class="card-img-top" alt="Tidak ada gambar" style="height: 200px; object-fit: cover;">
                            @endif
                            
                            <div class="card-body p-4 d-flex flex-column">
                                <p class="small text-muted mb-2">{{ $library->created_at->format('d M Y') }}</p>
                                
                                @if ($library->category)
                                    <div class="mb-3">
                                        {{-- Class 'article-tag' perlu didefinisikan di CSS Anda --}}
                                        <span class="badge bg-info text-white fw-normal">{{ $library->category->name ?? 'Kegiatan' }}</span>
                                    </div>
                                @endif
                                
                                <h5 class="card-title fw-bold">{{ $library->title }}</h5>
                                
                                <p class="card-text text-muted small flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($library->description, 80) }}
                                </p>
                                
                                <a href="{{ route('libraries.show', $library) }}" class="read-more-link mt-auto align-self-start text-success fw-bold text-decoration-none">
                                    baca selengkapnya <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">Belum ada kegiatan terbaru yang tersedia.</div>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('library') }}" class="btn btn-lg btn-outline-dark rounded-pill px-5 fw-bold">
                    Kunjungi Pustaka Kami <i class="bi bi-images"></i>
                </a>
            </div>
        </div>
    </section>
</x-layouts.nav>

