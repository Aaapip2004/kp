<x-layouts.nav>
<div class="p-5 rounded-3 text-white hero-section d-flex flex-column align-items-center justify-content-center text-center"
     style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('{{ asset('image/foto-1.png') }}'); background-size: cover; background-position: center; min-height: 50vh;">
     <h1 class="display-4 fw-bold mt-5">Regulasi</h1>
</div>
     <div class="container my-5">
         <h1 class="text-center fw-bold mb-4">Daftar Peraturan</h1>
         <p class="text-center text-muted mb-5">"Komitmen kami terhadap hutan lestari tercermin dalam setiap Peraturan. Transparansi regulasi adalah prioritas!"</p>
         <div class="row justify-content-center mb-5">
             <div class="col-md-8">
                 <!-- Form diubah untuk AJAX -->
                 <form id="search-form" class="search-form"> 
                     <div class="input-group">
                         <input type="text" class="form-control form-control-lg" placeholder="Cari peraturan disini..." name="search" id="search-input" value="{{ request('search') }}">
                         <button class="btn btn-success" type="submit">
                             <i class="bi bi-search me-1"></i> Cari
                         </button>
                     </div>
                     <!-- Spinner untuk loading AJAX -->
                     <div id="loading-spinner" class="text-center mt-3 d-none">
                         <div class="spinner-border text-success" role="status">
                             <span class="visually-hidden">Loading...</span>
                         </div>
                     </div>
                 </form>
             </div>
         </div>
         <div class="row justify-content-center">
             <!-- ID untuk wadah hasil regulasi (Wajib untuk AJAX parsing) -->
             <div class="col-md-10" id="regulations-list">
                 @forelse ($regulations as $regulation)
                     <div class="card shadow-sm mb-3 regulation-card"> 
                         <!-- flex-column flex-md-row untuk responsivitas -->
                         <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center gap-4">
                             <div class="flex-shrink-0 text-center d-none d-md-block">
                                 <i class="bi bi-file-earmark-pdf-fill text-success" style="font-size: 3rem;"></i>
                             </div>
                             <div class="flex-grow-1">
                                 <h5 class="card-title fw-bold mb-1">{{ $regulation->judul }}</h5>
                                 <p class="card-text text-muted mb-2 regulation-description">{{ $regulation->deskripsi }}</p>
                                 <span class="badge bg-secondary fw-normal">
                                     <i class="bi bi-file-earmark-binary me-1"></i> {{ $regulation->ukuran_file }}
                                 </span>
                             </div>
                             <div class="flex-shrink-0 ms-auto">
                                 <a href="{{ asset('storage/regulasi/' . $regulation->lokasi_file) }}" target="_blank" class="btn btn-success px-4">
                                     <i class="bi bi-eye-fill me-1"></i> Preview
                                 </a>
                             </div>
                         </div>
                     </div>
                 @empty
                     <div class="text-center p-5 empty-state">
                         <i class="bi bi-folder-x" style="font-size: 4rem; color: #6c757d;"></i>
                         <p class="text-muted fs-4 mt-3">Peraturan yang Anda cari tidak ditemukan.</p>
                     </div>
                 @endforelse
             </div>
         </div>
         <!-- ID untuk wadah pagination (Wajib untuk AJAX parsing) -->
         <div class="d-flex justify-content-center mt-5" id="pagination-links">
             {{ $regulations->appends(request()->query())->links() }}
         </div>
     </div>
</x-layouts.nav>

@push('scripts')
<script>
// Fungsi yang akan dijalankan setelah jQuery benar-benar siap.
function initializeLiveSearch() {
    // KODE INI AKAN DIJALANKAN HANYA SETELAH DOM SIAP
    
    // URL endpoint untuk pencarian
    const searchUrl = '{{ route('regulasi.public') }}'; 
    
    // Timer untuk menunda pencarian (debounce)
    let searchTimer = null;
    
    // Fungsi utama untuk memuat hasil via AJAX
    function loadRegulations(query, pageUrl = null) {
        const url = pageUrl ? pageUrl : searchUrl;
        
        // Data yang dikirim: termasuk query pencarian
        const dataToSend = { search: query };

        // Tampilkan spinner loading
        $('#loading-spinner').removeClass('d-none');
        
        // Bersihkan hasil lama saat melakukan pencarian baru
        if (!pageUrl) {
             $('#regulations-list').empty();
             $('#pagination-links').empty();
        }
        
        $.ajax({
            url: url,
            method: 'GET',
            data: dataToSend, 
            dataType: 'html', 
            success: function(data) {
                // Sembunyikan spinner
                $('#loading-spinner').addClass('d-none');

                // Langkah 1: Gunakan div temporer untuk parsing yang lebih andal
                const $html = $('<div>').html(data); 
                
                // Langkah 2: Ambil konten dari div dengan ID
                const regulationsList = $html.find('#regulations-list').html();
                const paginationLinks = $html.find('#pagination-links').html();
                
                // Langkah 3: Perbarui konten
                $('#regulations-list').html(regulationsList);
                $('#pagination-links').html(paginationLinks);
                
                // Pasang kembali event listener untuk tombol pagination yang baru dimuat
                setupPaginationHandlers();
            },
            error: function(xhr) {
                // Sembunyikan spinner
                $('#loading-spinner').addClass('d-none');
                
                // PERBAIKAN PENTING: Jika terjadi error (4xx atau 5xx), lakukan refresh penuh 
                // untuk mengatasi masalah server-side atau route yang tidak terdaftar
                if (xhr.status >= 400) {
                     alert("Terjadi kesalahan server/routing (" + xhr.status + "). Halaman akan dimuat ulang.");
                     window.location.reload();
                } else {
                    $('#regulations-list').html('<div class="text-center p-5 empty-state"><i class="bi bi-exclamation-triangle" style="font-size: 4rem; color: #dc3545;"></i><p class="text-muted fs-4 mt-3">Terjadi kesalahan saat memuat data.</p></div>');
                    $('#pagination-links').empty();
                }
            }
        });
    }

    // 1. Live Search Handler (Debounced Keyup)
    $('#search-input').on('keyup', function() {
        clearTimeout(searchTimer);
        const query = $(this).val();

        // Tunda pencarian selama 300ms
        searchTimer = setTimeout(function() {
            loadRegulations(query);
            
            // Update URL di browser
            const newUrl = query ? searchUrl + '?search=' + encodeURIComponent(query) : searchUrl;
            history.pushState(null, '', newUrl);
        }, 300);
    });
    
    // 2. Pagination Handler (Delegated Clicks)
    function setupPaginationHandlers() {
        // Gunakan .off('click') sebelum .on('click') untuk mencegah binding ganda saat AJAX
        $('#pagination-links a.page-link').off('click').on('click', function(e) { 
            e.preventDefault(); 
            let pageUrl = $(this).attr('href');
            const currentQuery = $('#search-input').val();
            
            loadRegulations(currentQuery, pageUrl);
            
            // Gulir ke atas
            $('html, body').animate({
                scrollTop: $("#regulations-list").offset().top - 100 
            }, 500);
            
            // Update URL di browser
            history.pushState(null, '', pageUrl);
        });
    }
    
    // Panggil handler di awal
    setupPaginationHandlers();

    // 3. Form Submit Handler (mencegah reload)
    $('#search-form').on('submit', function(e) {
        e.preventDefault();
        loadRegulations($('#search-input').val());
        const query = $('#search-input').val();
        const newUrl = query ? searchUrl + '?search=' + encodeURIComponent(query) : searchUrl;
        history.pushState(null, '', newUrl);
    });
}

$(document).ready(initializeLiveSearch);

</script>
@endpush
