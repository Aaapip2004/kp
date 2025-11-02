<x-layouts.nav>
 <link rel="stylesheet" href="{{ asset('css/libraryshow.css') }}">
    <x-slot name="title">
        Library Show
    </x-slot>   
    <div class="container py-4 mt-5"> 
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <div class="card p-4 shadow-sm">
                    <div class="card-body">
                        {{-- Judul Pustaka --}}
                        <h1 class="display-5 fw-bold mb-3">{{ $library->title }}</h1>

                        {{-- Meta Data: Pengupload dan Tanggal --}}
                        <div class="text-muted mb-4 pb-3 border-bottom">
                            Diupload oleh <strong>{{ $library->user->name }}</strong> 
                            <span class="mx-2">|</span> 
                            Pada tanggal {{ $library->created_at->format('d F Y') }}
                        </div>

                        {{-- Gambar Utama --}}
                        @if ($library->image)
                            <div class="text-center mb-4">
                                <img src="{{ asset('storage/' . $library->image) }}" class="img-fluid rounded" alt="Gambar untuk {{ $library->title }}" style="max-height: 500px;">
                            </div>
                        @endif

                        {{-- Deskripsi Lengkap --}}
                        <div class="fs-5" style="line-height: 1.8;">
                            {!! nl2br(e($library->description)) !!}
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="mt-5 pt-4 border-top">
                            {{-- Tombol ini akan selalu tampil untuk semua pengunjung --}}
                            <a href="{{ route('library') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-layouts.nav>