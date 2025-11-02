<x-layouts.app>
    <x-slot name="title">
        Manajemen Regulasi
    </x-slot>

    <h1 class="h3 mb-4 text-gray-800">Manajemen Regulasi</h1>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <!-- Header Kartu dengan Tema Hijau -->
        <div class="card-header py-3 d-flex justify-content-between align-items-center bg-success text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-gavel me-2"></i>Daftar Regulasi
            </h6>
            <a href="{{ route('regulasi-manage.create') }}" class="btn btn-outline-light fw-bold">
                <i class="fas fa-plus me-2"></i> Tambah Regulasi
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="width: 5%;">No.</th>
                            <th scope="col">Judul Peraturan</th>
                            <th scope="col">Ukuran File</th>
                            <th scope="col">Tanggal Upload</th>
                            <th scope="col" class="text-center" style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($regulations as $regulation)
                            <tr>
                                <th scope="row">{{ $loop->iteration + $regulations->firstItem() - 1 }}</th>
                                <td>{{ $regulation->judul }}</td>
                                <td>{{ $regulation->ukuran_file }}</td>
                                <td>{{ $regulation->created_at->format('d M Y, H:i') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('regulasi-manage.edit', $regulation) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>
                                    <form action="{{ route('regulasi-manage.destroy', $regulation) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
                                <td colspan="5" class="text-center text-muted py-4">
                                    <p class="mb-1"><i class="fas fa-info-circle fa-2x text-secondary"></i></p>
                                    <p class="mb-0 fw-bold">Belum ada data regulasi.</p>
                                    <small>Silakan klik tombol "Tambah Regulasi" untuk memulai.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if ($regulations->hasPages())
                <div class="mt-3 d-flex justify-content-end">
                    {{ $regulations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
