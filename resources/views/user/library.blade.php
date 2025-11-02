@php
use Illuminate\Support\Str;
@endphp
<x-layouts.nav>
<link rel="stylesheet" href="{{ asset('css/library.css') }}">
    <x-slot name="title">
        Library
    </x-slot>
    {{-- Bagian Hero Section dan Search Bar tidak berubah --}}
    <div class="p-5 rounded-3 text-white hero-section d-flex flex-column align-items-center justify-content-center text-center"
          style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('{{ asset('image/foto-1.png') }}'); background-size: cover; background-position: center; min-height: 50vh;">
        <h1 class="display-4 fw-bold mt-5">Galeri</h1>
    </div>
    <div class="container my-5">
        <h1 class="text-center fw-bold mb-4">Kegiatan Kami</h1>
        <p class="text-center text-muted mb-5">"Dokumentasi visual dari berbagai aktivitas tim kami, mulai dari operasional harian hingga sesi kolaborasi."</p>
        <div class="row justify-content-center mb-5">
            <div class="col-md-8">
                <form action="{{ route('library') }}" method="GET" class="search-form">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-lg" placeholder="Cari disini..." name="search" value="{{ request('search') }}">
                        <button class="btn btn-success" type="submit">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
<div class="row g-4">
    @forelse ($libraries as $library)
        <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
            {{-- Class "article-card" digunakan untuk styling khusus --}}
            <div class="card article-card w-100">
                
                <a href="{{ route('libraries.show', $library) }}" class="text-decoration-none">
                    @if ($library->image)
                        <img src="{{ asset('storage/' . $library->image) }}" class="card-img-top" alt="Gambar untuk {{ $library->title }}">
                    @else
                        <img src="https://via.placeholder.com/600x400.png?text=No+Image" class="card-img-top" alt="Tidak ada gambar">
                    @endif
                </a>
                
                <div class="card-body p-4 d-flex flex-column">
                    {{-- TANGGAL - DITAMBAH ICON KALENDER --}}
                    <p class="article-meta mb-2">
                        <i class="bi bi-calendar-event me-1"></i> {{ $library->created_at->format('d M Y') }}
                    </p>
                    
                    {{-- BAGIAN BARU: TAG KATEGORI --}}
                    @if ($library->category)
                        <div class="mb-3">
                            <span class="article-tag">{{ $library->category->name ?? 'Kategori' }}</span>
                        </div>
                    @endif
                    
                    {{-- JUDUL --}}
                    <h5 class="card-title fw-bold flex-grow-1">
                        <a href="{{ route('libraries.show', $library) }}" class="text-dark text-decoration-none">{{ $library->title }}</a>
                    </h5>
                    
                    {{-- DESKRIPSI SINGKAT DIHAPUS DARI SINI --}}
                    {{-- <p class="card-text-summary text-muted flex-grow-1"> --}}
                    {{--     {{ Str::limit($library->description, 120) }} --}}
                    {{-- </p> --}}
                    
                    {{-- LINK BACA SELENGKAPNYA --}}
                    <a href="{{ route('libraries.show', $library) }}" class="read-more-link mt-auto align-self-start">lihat selengkapnya</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                Belum ada data yang tersedia di pustaka.
            </div>
        </div>
    @endforelse
</div>

{{-- Link untuk Paginasi --}}
<div class="d-flex justify-content-center mt-5">
    {{ $libraries->links() }}
</div>
</x-layouts.nav>