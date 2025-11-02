<x-layouts.nav>
    {{-- Hero Section disamakan dengan public.blade.php (mengganti warna/style jika perlu) --}}
    <div class="p-5 rounded-3 text-white hero-section d-flex flex-column align-items-center justify-content-center text-center"
         style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('{{ asset('image/foto-1.png') }}'); background-size: cover; background-position: center; min-height: 50vh;">
        <h1 class="display-4 fw-bold mt-5">SK PBPH</h1>
    </div>

    <div class="container my-5">
        <h1 class="text-center fw-bold mb-4">Daftar SK PBPH Perusahaan</h1>
        {{-- Menambahkan Paragraf Deskripsi agar mirip public.blade.php --}}
        <p class="text-center text-muted mb-5">"Transparansi Izin Pemanfaatan Hutan: Komitmen kami terhadap tata kelola hutan yang bertanggung jawab tercermin dalam setiap SK PBPH."</p>

        {{-- Search Bar Form --}}
        {{-- Mengubah kelas tombol dari btn-primary menjadi btn-success agar seragam --}}
        <div class="row justify-content-center mb-5">
            <div class="col-md-8">
                <form action="{{ route('public.sk_pbph') }}" method="GET" class="search-form">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-lg" placeholder="Cari SK PBPH disini..." name="search" value="{{ request('search') }}">
                        <button class="btn btn-success" type="submit">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Perizinan List (Regulation List Style) --}}
        <div class="row justify-content-center">
            <div class="col-md-10">
                @forelse ($perizinan as $item)
                    {{-- Menggunakan warna dan ikon seragam dengan public.blade.php (mengubah primary/blue menjadi success/green) --}}
                    <div class="card shadow-sm mb-3 regulation-card">
                        {{-- Menambahkan flex-column flex-md-row untuk responsivitas seperti public.blade.php --}}
                        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center gap-4">
                            {{-- Icon disamakan, menggunakan warna text-success --}}
                            <div class="flex-shrink-0 text-center d-none d-md-block">
                                <i class="bi bi-file-earmark-check-fill text-success" style="font-size: 3rem;"></i>
                            </div>
                            {{-- Info --}}
                            <div class="flex-grow-1">
                                <h5 class="card-title fw-bold mb-1">
                                    {{-- Mengubah teks tautan dari kategori menjadi NAMA PERUSAHAAN (Asumsi kategori berisi Nama Perusahaan atau sejenisnya) --}}
                                    <a href="{{ route('public.show', $item->id) }}" class="text-decoration-none text-dark">{{ $item->kategori }}</a>
                                </h5>
                                <p class="card-text text-muted mb-2 regulation-description">{{ Str::limit($item->keterangan, 150) }}</p>

                                {{-- Menambahkan Badge Placeholder atau Informasi Tambahan --}}
                                <span class="badge bg-secondary fw-normal me-2">
                                    <i class="bi bi-person-badge me-1"></i> Perusahaan
                                </span>
                                {{-- Tanggal Berlaku (Dipertahankan sebagai catatan jika ingin diaktifkan kembali) --}}
                                {{--
                                <span class="badge bg-secondary fw-normal me-2">
                                    <i class="bi bi-calendar-check me-1"></i> Berlaku: {{ $item->tanggal_berlaku ? \Carbon\Carbon::parse($item->tanggal_berlaku)->format('d F Y') : '-' }}
                                </span>
                                --}}
                            </div>
                            {{-- Button --}}
                            {{-- Mengubah warna tombol dari btn-primary menjadi btn-success agar seragam --}}
                            <div class="flex-shrink-0 ms-auto">
                                <a href="{{ route('public.show', $item->id) }}" class="btn btn-success px-4">
                                    <i class="bi bi-eye-fill me-1"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    {{-- Empty State disamakan --}}
                    <div class="text-center p-5 empty-state">
                        <i class="bi bi-folder-x" style="font-size: 4rem; color: #6c757d;"></i>
                        <p class="text-muted fs-4 mt-3">Saat ini belum ada dokumen SK PBPH yang tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Link Paginasi --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $perizinan->appends(request()->query())->links() }}
        </div>
    </div>
</x-layouts.nav>