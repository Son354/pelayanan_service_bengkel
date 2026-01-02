<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pegawais = Pegawai::orderBy('idpegawai', 'desc')->paginate(10);
        return view('pegawai.index', compact('pegawais'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pegawai.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namapegawai' => 'required|string|max:255',
            'jabatan' => 'required|string|max:100',
            'nohp' => 'required|string|max:15',
        ]);

        try {
            DB::beginTransaction();

            // Generate ID Pegawai baru
            $lastPegawai = Pegawai::orderBy('idpegawai', 'desc')->first();
            $lastIdNumber = $lastPegawai ? intval(substr($lastPegawai->idpegawai, 2)) : 0;
            $newIdPegawai = 'P-' . str_pad($lastIdNumber + 1, 4, '0', STR_PAD_LEFT);

            Pegawai::create([
                'idpegawai' => $newIdPegawai,
                'namapegawai' => $request->namapegawai,
                'jabatan' => $request->jabatan,
                'nohp' => $request->nohp,
            ]);

            DB::commit();

            return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menambahkan pegawai: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pegawai $pegawai)
    {
        return view('pegawai.show', compact('pegawai'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pegawai $pegawai)
    {
        return view('pegawai.edit', compact('pegawai'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'namapegawai' => 'required|string|max:255',
            'jabatan' => 'required|string|max:100',
            'nohp' => 'required|string|max:15',
        ]);

        try {
            $pegawai->update($request->only(['namapegawai', 'jabatan', 'nohp']));
            return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui data pegawai: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pegawai $pegawai)
    {
        try {
            $pegawai->delete();
            return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('pegawai.index')->with('error', 'Gagal menghapus pegawai: ' . $e->getMessage());
        }
    }
}