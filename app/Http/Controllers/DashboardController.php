<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pemilik;
use App\Models\Kendaraan;
use App\Models\Nota;
use App\Models\SparepartDanJasa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Hitung jumlah data untuk kartu dashboard
        $count_pemilik = Pemilik::count();
        $count_kendaraan = Kendaraan::count();
        $count_pegawai = Pegawai::count();
        $count_sparepartdanjasa = SparepartDanJasa::count();
        $count_nota = Nota::count();

        // Kirim data ke view
        return view('dashboard', compact(
            'count_pemilik', 
            'count_kendaraan', 
            'count_pegawai', 
            'count_sparepartdanjasa', 
            'count_nota'
        ));
    }
}