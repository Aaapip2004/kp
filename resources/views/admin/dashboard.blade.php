<x-layouts.app>
    <div class="pt-0"> 
        <div class="container-fluid">
            
            <div class="card shadow-sm mb-4 bg-white rounded">
                <div class="card-body p-4 text-start"> 
                    <h3 class="card-title h5 text-dark fw-bold mb-2 text-start"> 
                        {{ __("Selamat datang, Admin!") }}
                    </h3>
                    <p class="card-text text-dark text-start mb-0">
                        Ini adalah ringkasan data dari sistem PT Samudera Rejeki Perkasa. Klik pada kartu untuk mengelola data.
                    </p>
                </div>
            </div>

            <div class="row">

                <div class="col-lg-3 col-md-6 mb-4">
                    <a href="{{ route('perizinan.index') }}" title="Kelola Perizinan" class="text-decoration-none d-block">
                        <div class="card shadow-sm h-100 summary-card border-success">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col me-2">
                                        <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                            Perizinan
                                        </div>
                                        <div class="h5 mb-0 fw-bold text-dark"> 
                                            {{ $perizinanCount }} Dokumen
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-journal-text fs-2 text-success opacity-75"></i> 
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <a href="{{ route('libraries.index') }}" title="Kelola Perpustakaan" class="text-decoration-none d-block">
                        <div class="card shadow-sm h-100 summary-card border-primary">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col me-2">
                                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                            Perpustakaan
                                        </div>
                                        <div class="h5 mb-0 fw-bold text-dark">
                                            {{ $libraryCount }} Data
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-book fs-2 text-primary opacity-75"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <a href="{{ route('regulasi-manage.index') }}" title="Kelola Regulasi" class="text-decoration-none d-block">
                        <div class="card shadow-sm h-100 summary-card border-warning">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col me-2">
                                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                            Regulasi
                                        </div>
                                        <div class="h5 mb-0 fw-bold text-dark">
                                            {{ $regulasiCount }} Dokumen
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-gavel fs-2 text-warning opacity-75"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <a href="{{ route('sertifikasi-manage.index') }}" title="Kelola Sertifikasi" class="text-decoration-none d-block">
                        <div class="card shadow-sm h-100 summary-card border-info">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col me-2">
                                        <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                            Sertifikasi
                                        </div>
                                        <div class="h5 mb-0 fw-bold text-dark">
                                            {{ $sertifikasiCount }} Sertifikat
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-patch-check fs-2 text-info opacity-75"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>