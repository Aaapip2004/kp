<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Library;
use App\Models\Perizinan;
use App\Models\Sertifikasi;
use App\Models\Regulasi;

class AdminController extends Controller
{
    /**
     * Tampilkan dashboard admin.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Menghitung jumlah total data dari setiap model
        $libraryCount = Library::count();
        $perizinanCount = Perizinan::count();
        $sertifikasiCount = Sertifikasi::count();
        $regulasiCount = Regulasi::count();

        // Mengirim data ke view 'dashboard'
        return view('admin.dashboard', compact(
            'libraryCount',
            'perizinanCount',
            'sertifikasiCount',
            'regulasiCount'
        ));
    }
}