<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use App\Models\ResepObat;
use App\Models\Pasien;
use App\Models\Obat;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'dokter') {
            $reseps = Resep::with(['pasien', 'dokter'])
                ->where('dokter_id', $user->id)
                ->latest()->paginate(10);
        } elseif ($user->role === 'apoteker') {
            $reseps = Resep::with(['pasien', 'dokter'])
                ->whereIn('status', ['menunggu', 'diproses'])
                ->latest()->paginate(10);
        } else {
            $reseps = Resep::with(['pasien', 'dokter'])
                ->latest()->paginate(10);
        }

        return view('resep.index', compact('reseps'));
    }

    public function create()
    {
        $pasiens = Pasien::orderBy('nama')->get();
        $obats   = Obat::where('stok', '>', 0)->orderBy('nama_obat')->get();
        return view('resep.create', compact('pasiens', 'obats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'tanggal'   => 'required|date',
            'diagnosa'  => 'required|string',
            'catatan'   => 'nullable|string',
            'obat_id'   => 'required|array|min:1',
            'obat_id.*' => 'exists:obats,id',
            'jumlah.*'  => 'required|integer|min:1',
            'aturan_pakai.*' => 'required|string',
        ]);

        $resep = Resep::create([
            'pasien_id' => $request->pasien_id,
            'dokter_id' => auth()->id(),
            'tanggal'   => $request->tanggal,
            'diagnosa'  => $request->diagnosa,
            'catatan'   => $request->catatan,
            'status'    => 'menunggu',
        ]);

        foreach ($request->obat_id as $i => $obatId) {
            ResepObat::create([
                'resep_id'    => $resep->id,
                'obat_id'     => $obatId,
                'jumlah'      => $request->jumlah[$i],
                'aturan_pakai'=> $request->aturan_pakai[$i],
            ]);
        }

        return redirect()->route('resep.index')
            ->with('success', 'Resep berhasil dibuat!');
    }

    public function show(Resep $resep)
    {
        $resep->load(['pasien', 'dokter', 'obats.obat']);
        return view('resep.show', compact('resep'));
    }

    public function selesai(Resep $resep)
    {
        foreach ($resep->obats as $item) {
            $obat = $item->obat;
            if ($obat->stok < $item->jumlah) {
                return redirect()->back()
                    ->with('error', 'Stok obat ' . $obat->nama_obat . ' tidak mencukupi!');
            }
            $obat->decrement('stok', $item->jumlah);
        }

        $resep->update(['status' => 'selesai']);
        return redirect()->route('resep.index')
            ->with('success', 'Resep selesai diproses, stok obat sudah dikurangi!');
    }

    public function destroy(Resep $resep)
    {
        $resep->delete();
        return redirect()->route('resep.index')
            ->with('success', 'Resep berhasil dihapus!');
    }
}