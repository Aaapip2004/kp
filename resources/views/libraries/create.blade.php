<x-layouts.app>
    <x-slot name="title">
        Tambah Data Pustaka Baru
    </x-slot>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-plus-circle me-2"></i>Tambah Data Pustaka Baru
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('libraries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-4">
                    {{-- Pastikan file ini ada: resources/views/libraries/form.blade.php --}}
                    @include('libraries.form')
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('libraries.index') }}" class="btn btn-secondary me-2">
                        <i class="fas fa-arrow-alt-circle-left me-2"></i>Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>