<x-layouts.app>
    <x-slot name="title">
        Edit Data Pustaka
    </x-slot>

    <div class="card shadow mb-4">
        <!-- Penyesuaian: Header Kartu diubah menjadi tema hijau (Success) -->
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-edit me-2"></i>Edit Data: {{ $library->title }}
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('libraries.update', $library) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                @include('libraries.form')
                
                <!-- Tombol Aksi yang Selaras -->
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('libraries.index') }}" class="btn btn-secondary me-2">
                        <i class="fas fa-times me-2"></i>Batal
                    </a>
                    <!-- Penyesuaian: Tombol Update diubah menjadi hijau (btn-success) -->
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-sync-alt me-2"></i>Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

