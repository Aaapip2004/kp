<x-layouts.nav>
    <div class="p-5 rounded-3 text-white hero-section d-flex flex-column align-items-center justify-content-center text-center"
        style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('{{ asset('image/foto-1.png') }}'); background-size: cover; background-position: center; min-height: 50vh;">
        <h1 class="display-4 fw-bold mt-5">Dokumen Lingkungan</h1>
    </div>

    <div class="container my-5">
        <h1 class="text-center fw-bold mb-4">Dokumen Lingkungan</h1>
        <div class="row justify-content-center">
            <div class="col-md-10">
                @forelse ($perizinan as $item)
                    <p class="card-text text-muted mb-2 regulation-description">
                        
                    </p>
                    
                            
                            {{-- Button Section --}}
                            <div class="flex-shrink-0 mt-3 mt-md-0 ms-md-auto">
                                <a href="{{ route('showdk', $item->id) }}" class="btn btn-success px-4 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-eye-fill me-2"></i> Lihat Detail
                                </a>
                            </div>
                    {{-- END: Modified Card Style --}}
                @empty
                    <div class="text-center p-5 empty-state">
                        <i class="bi bi-folder-x" style="font-size: 4rem; color: #6c757d;"></i>
                        <p class="text-muted fs-4 mt-3">Saat ini belum ada Dokumen Lingkungan yang tersedia.</p>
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