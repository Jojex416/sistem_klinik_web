<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Obat;
use App\Models\User;
use App\Models\Resep;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPasien  = Pasien::count();
        $totalObat    = Obat::count();
        $totalUser    = User::count();
        $stokMenipis  = Obat::where('stok', '<=', 10)->count();
        $resepMenunggu = Resep::where('status', 'menunggu')->count();

        return view('dashboard', compact(
            'totalPasien', 'totalObat', 'totalUser',
            'stokMenipis', 'resepMenunggu'
        ));
    }
}