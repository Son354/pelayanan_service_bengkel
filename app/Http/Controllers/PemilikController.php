<?php

namespace App\Http\Controllers;

use App\Models\Pemilik;
use Illuminate\Http\Request;

class PemilikController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pemiliks = Pemilik::all();
        return view('pemilik.index', compact('pemiliks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pemilik.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namapemilik' => 'required|string|max:50',
            'alamatpemilik' => 'required|string',
            'nohp' => 'nullable|string|max:20',
        ]);

        // Generate new ID
        $latestPemilik = Pemilik::orderBy('idpemilik', 'desc')->first();
        $newId = 'PML-001';
        if ($latestPemilik) {
            $lastId = (int) substr($latestPemilik->idpemilik, 4);
            $newId = 'PML-' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
        }

        Pemilik::create([
            'idpemilik' => $newId,
            'nama' => $request->namapemilik,
            'alamat' => $request->alamatpemilik,
            'nohp' => $request->nohp,
        ]);

        return redirect()->route('pemilik.index')
            ->with('success', 'Pemilik created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pemilik $pemilik)
    {
        return view('pemilik.show', compact('pemilik'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pemilik $pemilik)
    {
        return view('pemilik.edit', compact('pemilik'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pemilik $pemilik)
    {
        $request->validate([
            'namapemilik' => 'required|string|max:50',
            'alamatpemilik' => 'required|string',
            'nohp' => 'nullable|string|max:20',
        ]);

        $pemilik->update([
            'nama' => $request->namapemilik,
            'alamat' => $request->alamatpemilik,
            'nohp' => $request->nohp,
        ]);

        return redirect()->route('pemilik.index')
            ->with('success', 'Pemilik updated successfully');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pemilik $pemilik)
    {
        $pemilik->delete();

        return redirect()->route('pemilik.index')
            ->with('success', 'Pemilik deleted successfully');
    }
}