<x-layouts.app>
    <x-slot name="title">
        Manajemen Sertifikasi
    </x-slot>

    <h1 class="h3 mb-4 text-gray-800">Manajemen Sertifikasi</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <!-- Header Kartu dengan Tema Hijau -->
        <div class="card-header py-3 d-flex justify-content-between align-items-center bg-success text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-certificate me-2"></i>Daftar Sertifikasi
            </h6>
            <a href="{{ route('sertifikasi-manage.create') }}" class="btn btn-outline-light fw-bold">
                <i class="fas fa-plus me-2"></i> Tambah Sertifikasi
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="width: 15%;">Gambar</th>
                            <th scope="col">Judul</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col" class="text-center" style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sertifikasis as $sertifikasi)
                            <tr>
                                <td class="text-center">
                                    <img src="{{ asset('storage/sertifikasi/' . $sertifikasi->gambar) }}" class="rounded" style="width: 100px; height: auto; object-fit: cover;">
                                </td>
                                <td>{{ $sertifikasi->judul }}</td>
                                <td>{{ Str::limit($sertifikasi->deskripsi, 100) }}</td>
                                <td class="text-center">
                                    <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('sertifikasi-manage.destroy', $sertifikasi->id) }}" method="POST">
                                        <a href="{{ route('sertifikasi-manage.edit', $sertifikasi->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash me-1"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <p class="mb-1"><i class="fas fa-info-circle fa-2x text-secondary"></i></p>
                                    <p class="mb-0 fw-bold">Belum ada data sertifikasi.</p>
                                    <small>Silakan klik tombol "Tambah Sertifikasi" untuk memulai.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
             @if ($sertifikasis->hasPages())
                <div class="mt-3 d-flex justify-content-end">
                    {{ $sertifikasis->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
