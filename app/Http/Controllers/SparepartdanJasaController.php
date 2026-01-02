<?php

namespace App\Http\Controllers;

use App\Models\SparepartDanJasa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SparepartDanJasaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = SparepartDanJasa::orderBy('nomorbarangdanjasa')->paginate(10);
        return view('sparepartdanjasa.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('sparepartdanjasa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomorbarangdanjasa' => 'required|string|max:15|unique:sparepartdanjasa,nomorbarangdanjasa',
            'namabarangdanjasa' => 'required|string|max:50',
            'jenis' => 'nullable|string|max:50',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
        ]);

        SparepartDanJasa::create($request->all());

        return redirect()->route('sparepartdanjasa.index')
            ->with('success', 'Data sparepart dan jasa berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SparepartDanJasa $sparepartdanjasa)
    {
        return view('sparepartdanjasa.edit', compact('sparepartdanjasa'));
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, SparepartDanJasa $sparepartdanjasa)
    {
        $request->validate([
            'namabarangdanjasa' => 'required|string|max:50',
            'jenis' => 'nullable|string|max:50',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
        ]);

        $sparepartdanjasa->update($request->all());

        return redirect()->route('sparepartdanjasa.index')
            ->with('success', 'Data sparepart dan jasa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SparepartDanJasa $sparepartdanjasa)
    {
        try {
            $sparepartdanjasa->delete();
            return redirect()->route('sparepartdanjasa.index')
                             ->with('success', 'Sparepart/Jasa berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('sparepartdanjasa.index')
                             ->with('error', 'Gagal menghapus data karena masih digunakan di tabel lain.');
        }
    }
}