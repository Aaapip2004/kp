<?php

namespace App\Http\Controllers;

use App\Models\Sertifikasi;
use App\Models\Regulasi; 
use App\Models\Library;   
use Illuminate\Http\Request;

class HomeController extends Controller
{
  public function index()
  {
    // Ambil 3 data terbaru dari masing-masing model
    $latestSertifikasis = Sertifikasi::latest()->take(3)->get();
    $latestRegulations = Regulasi::latest()->take(3)->get();
    
    // PERBAIKAN: Menghapus ->with('category') karena relasi belum didefinisikan di Model Library.
    $latestLibraries = Library::latest()->take(3)->get(); 

    return view('home', compact('latestSertifikasis', 'latestRegulations', 'latestLibraries'));
  }
}