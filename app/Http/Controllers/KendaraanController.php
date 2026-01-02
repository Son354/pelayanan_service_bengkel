<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pemilik;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kendaraans = Kendaraan::with('pemilik')->get();
        return view('kendaraan.index', compact('kendaraans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pemiliks = Pemilik::all();
        return view('kendaraan.create', compact('pemiliks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nopol' => 'required|string|max:10|unique:kendaraan,nopol',
            'merk' => 'required|string|max:50',
            'tipe' => 'required|string|max:50',
            'unit' => 'required|string|max:50',
            'tahun' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'idpemilik' => 'required|exists:pemilik,idpemilik',
        ]);

        Kendaraan::create($request->all());

        return redirect()->route('kendaraan.index')
            ->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kendaraan $kendaraan)
    {
        return view('kendaraan.show', compact('kendaraan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kendaraan $kendaraan)
    {
        $pemiliks = Pemilik::all();
        return view('kendaraan.edit', compact('kendaraan', 'pemiliks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kendaraan $kendaraan)
    {
        $request->validate([
            'merk' => 'required|string|max:50',
            'tipe' => 'required|string|max:50',
            'unit' => 'required|string|max:50',
            'tahun' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'idpemilik' => 'required|exists:pemilik,idpemilik',
        ]);

        $kendaraan->update($request->all());

        return redirect()->route('kendaraan.index')
            ->with('success', 'Kendaraan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kendaraan $kendaraan)
    {
        $kendaraan->delete();

        return redirect()->route('kendaraan.index')
            ->with('success', 'Kendaraan berhasil dihapus.');
    }
}