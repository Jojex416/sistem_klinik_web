<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::latest()->paginate(10);
        return view('obat.index', compact('obats'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_obat'    => 'required|unique:obats',
            'nama_obat'    => 'required|string|max:100',
            'kategori'     => 'required|string',
            'satuan'       => 'required|string',
            'stok'         => 'required|integer|min:0',
            'harga_beli'   => 'required|numeric',
            'harga_jual'   => 'required|numeric',
            'expired_date' => 'nullable|date',
        ]);

        Obat::create($request->all());
        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan!');
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $request->validate([
            'nama_obat'    => 'required|string|max:100',
            'kategori'     => 'required|string',
            'satuan'       => 'required|string',
            'stok'         => 'required|integer|min:0',
            'harga_beli'   => 'required|numeric',
            'harga_jual'   => 'required|numeric',
            'expired_date' => 'nullable|date',
        ]);

        $obat->update($request->all());
        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil diupdate!');
    }

    public function destroy(Obat $obat)
    {
        $obat->delete();
        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus!');
    }
}