<x-layouts.app>
    <x-slot name="title">
        Daftar Pustaka
    </x-slot>

    @include('libraries.messages')

    <div class="card shadow mb-4">
        <!-- Header Kartu dengan Tema Hijau -->
        <div class="card-header py-3 d-flex justify-content-between align-items-center bg-success text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-book-open me-2"></i>Daftar Pustaka
            </h6>
            <a href="{{ route('libraries.create') }}" class="btn btn-outline-light fw-bold">
                <i class="fas fa-plus me-2"></i> Tambah Data Baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="width: 5%;">No.</th>
                            <th scope="col">Judul</th>
                            <th scope="col">Diupload Oleh</th>
                            <th scope="col">Waktu Upload</th>
                            <th scope="col" class="text-center" style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($libraries as $library)
                            <tr>
                                <th scope="row">{{ $loop->iteration + $libraries->firstItem() - 1 }}</th>
                                <td>{{ $library->title }}</td>
                                <td>{{ $library->user->name }}</td>
                                <td>{{ $library->created_at->format('d M Y, H:i') }}</td>
                                <td class="text-center">
                                    <!-- PERBAIKAN: Menambahkan teks pada tombol agar terlihat jelas -->
                                    <a href="{{ route('libraries.edit', $library) }}" class="btn btn-sm btn-warning px-2">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>
                                    <form action="{{ route('libraries.destroy', $library) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger px-2">
                                            <i class="fas fa-trash me-1"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <!-- Pesan Saat Tabel Kosong -->
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <p class="mb-1"><i class="fas fa-info-circle fa-2x text-secondary"></i></p>
                                    <p class="mb-0 fw-bold">Belum ada data pustaka.</p>
                                    <small>Silakan klik tombol "Tambah Data Baru" untuk memulai.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Paginasi -->
            @if ($libraries->hasPages())
                <div class="mt-3">
                    {{ $libraries->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>

