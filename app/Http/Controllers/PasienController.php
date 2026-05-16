<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = Pasien::latest()->paginate(10);
        return view('pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('pasien.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_rm'          => 'required|unique:pasiens',
            'nama'           => 'required|string|max:100',
            'jenis_kelamin'  => 'required|in:L,P',
            'tanggal_lahir'  => 'required|date',
            'alamat'         => 'nullable|string',
            'telepon'        => 'nullable|string|max:15',
            'jenis_penyakit' => 'nullable|string|max:100',
            'keluhan'        => 'nullable|string',
        ]);

        Pasien::create($request->all());
        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan!');
    }

    public function edit(Pasien $pasien)
    {
        return view('pasien.edit', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nama'           => 'required|string|max:100',
            'jenis_kelamin'  => 'required|in:L,P',
            'tanggal_lahir'  => 'required|date',
            'alamat'         => 'nullable|string',
            'telepon'        => 'nullable|string|max:15',
            'jenis_penyakit' => 'nullable|string|max:100',
            'keluhan'        => 'nullable|string',
        ]);

        $pasien->update($request->all());
        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil diupdate!');
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus!');
    }
}