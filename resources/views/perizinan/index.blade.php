<x-layouts.app>
    <x-slot:title>
        Daftar Perizinan
    </x-slot:title>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <h2>Daftar Perizinan</h2>
                <p>Data yang tersimpan di dalam sistem.</p>

                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Data Perizinan</span>
                        <a href="{{ route('perizinan.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Tambah Data Baru
                        </a>
                    </div>
                    <div class="card-body">
                        {{-- Pesan Sukses --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th scope="col">No.</th>
                                        <th scope="col">Kategori</th>
                                        {{-- Nomor Izin Dihapus --}}
                                        {{-- <th scope="col">Nomor Izin</th> --}}
                                        {{-- Tanggal Berlaku Dihapus --}}
                                        {{-- <th scope="col">Tanggal Berlaku</th> --}}
                                        {{-- Tanggal Kadaluarsa Dihapus --}}
                                        {{-- <th scope="col">Tanggal Kadaluarsa</th> --}}
                                        <th scope="col" style="width: 15%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($perizinan as $item)
                                        <tr>
                                            <td>{{ $loop->iteration + $perizinan->firstItem() - 1 }}</td>
                                            <td>{{ $item->kategori }}</td>
                                            {{-- Nomor Izin Dihapus --}}
                                            {{-- <td>{{ $item->nomor_izin }}</td> --}}
                                            {{-- Tanggal Berlaku Dihapus --}}
                                            {{-- <td>{{ $item->tanggal_berlaku ? \Carbon\Carbon::parse($item->tanggal_berlaku)->format('d F Y') : '-' }}</td> --}}
                                            {{-- Tanggal Kadaluarsa Dihapus --}}
                                            {{-- <td>{{ $item->tanggal_kadaluarsa ? \Carbon\Carbon::parse($item->tanggal_kadaluarsa)->format('d F Y') : '-' }}</td> --}}
                                            <td class="text-center">
                                                <form onsubmit="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini?');" action="{{ route('perizinan.destroy', $item->id) }}" method="POST">
                                                    <a href="{{ route('perizinan.show', $item->id) }}" class="btn btn-info btn-sm">Lihat</a>

                                                    <a href="{{ route('perizinan.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center"> {{-- colspan disesuaikan dari 6 menjadi 3 (No., Kategori, Aksi) --}}
                                                <div class="alert alert-warning my-2">
                                                    Data perizinan belum tersedia.
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Link Paginasi --}}
                        <div class="d-flex justify-content-center">
                            {{ $perizinan->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>