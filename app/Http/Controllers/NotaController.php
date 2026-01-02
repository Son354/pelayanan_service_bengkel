<?php

namespace App\Http\Controllers;

use App\Models\Nota;
use App\Models\Kendaraan;
use App\Models\Pegawai;
use App\Models\DetailNota;
use App\Models\SparepartDanJasa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class NotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notas = Nota::with(['kendaraan', 'pegawai'])->latest('nowo')->paginate(10);
        return view('nota.index', compact('notas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kendaraans = Kendaraan::with('pemilik')->get();
        $pegawais = Pegawai::whereIn('jabatan', ['Mekanik', 'Admin'])->get();
        $keluhanOptions = [
            'Service Rutin',
            'Ganti Oli',
            'Mesin Overheat',
            'Bunyi Aneh pada Mesin',
            'Rem Tidak Pakem',
            'AC Tidak Dingin',
            'Masalah Kelistrikan',
            'Suspensi Tidak Nyaman',
            'Performa Mesin Menurun',
            'Asap Knalpot Tidak Normal',
        ];
        $peronOptions = [
            'Peron 1',
            'Peron 2',
            'Peron 3',
        ];
        return view('nota.create', compact('kendaraans', 'pegawais', 'keluhanOptions', 'peronOptions'));
    }

    /**
     * Store a newly created resource in storage.
     */
      public function store(Request $request)
    {
        $request->validate([
            'nopol' => 'required|string|exists:kendaraan,nopol',
            'idpegawai' => 'required|string|exists:pegawai,idpegawai',
            'keluhan' => 'required|string',
            'subtotalsparepart' => 'nullable|numeric',
            'subtotalservice' => 'nullable|numeric',
        ]);

        try {
            DB::beginTransaction();

            // Generate nowo with format NW-XXXX
            $latestNota = Nota::where('nowo', 'like', 'NW-%')->orderBy(DB::raw('CAST(SUBSTRING(nowo, 4) AS UNSIGNED)'), 'desc')->first();
            $newCounter = 1;
            if ($latestNota) {
                $lastCounter = (int) substr($latestNota->nowo, 3);
                $newCounter = $lastCounter + 1;
            }
            $nowo = "NW-" . $newCounter;

            $nota = new Nota;
            $nota->nowo = $nowo;
            $nota->tanggalinput = Carbon::now();
            $nota->keluhan = $request->keluhan;
            $nota->peron = $request->peron;
            $nota->standar_pengerjaan = $request->standar_pengerjaan;
            $nota->nopol = $request->nopol;
            $nota->idpegawai = $request->idpegawai;
            $nota->idadmin = $request->idpegawai;
            $nota->subtotalsparepart = $request->subtotalsparepart ?? 0;
            $nota->subtotalservice = $request->subtotalservice ?? 0;
            $nota->total = ($request->subtotalsparepart ?? 0) + ($request->subtotalservice ?? 0);
            $nota->save();

            DB::commit();

            return redirect()->route('nota.show', $nota->nowo)->with('success', 'Nota berhasil dibuat. Silakan tambahkan item.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membuat nota: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Nota $nota)
    {
        // Eager load relationships for efficiency
        $nota->load('kendaraan.pemilik', 'pegawai', 'detailNota.sparepartDanJasa');
        $spareparts = SparepartDanJasa::all();

        return view('nota.show', compact('nota', 'spareparts'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Nota $nota)
    {
        if ($nota->isLocked()) {
             return redirect()->route('nota.show', $nota->nowo)->with('error', 'Transaksi sudah dikunci/selesai. Informasi nota tidak dapat diubah.');
        }

        $kendaraans = Kendaraan::with('pemilik')->get();
        $pegawais = Pegawai::whereIn('jabatan', ['Mekanik', 'Admin'])->get();
        $keluhanOptions = [
            'Service Rutin',
            'Ganti Oli',
            'Mesin Overheat',
            'Bunyi Aneh pada Mesin',
            'Rem Tidak Pakem',
            'AC Tidak Dingin',
            'Masalah Kelistrikan',
            'Suspensi Tidak Nyaman',
            'Performa Mesin Menurun',
            'Asap Knalpot Tidak Normal',
        ];
        $peronOptions = [
            'Peron 1',
            'Peron 2',
            'Peron 3',
        ];
        return view('nota.edit', compact('nota', 'kendaraans', 'pegawais', 'keluhanOptions', 'peronOptions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Nota $nota)
    {
        if ($nota->isLocked()) {
             return redirect()->route('nota.show', $nota->nowo)->with('error', 'Transaksi sudah dikunci/selesai. Informasi nota tidak dapat diubah.');
        }

        $request->validate([
            'nopol' => 'required|string|exists:kendaraan,nopol',
            'idpegawai' => 'required|string|exists:pegawai,idpegawai',
            'keluhan' => 'required|string',
            'subtotalsparepart' => 'nullable|numeric',
            'subtotalservice' => 'nullable|numeric',
        ]);

        try {
            DB::beginTransaction();

            $nota->update([
                'keluhan' => $request->keluhan,
                'peron' => $request->peron,
                'standar_pengerjaan' => $request->standar_pengerjaan,
                'nopol' => $request->nopol,
                'idpegawai' => $request->idpegawai,
                'subtotalsparepart' => $request->subtotalsparepart ?? 0,
                'subtotalservice' => $request->subtotalservice ?? 0,
            ]);

            // Recalculate total
            $nota->recalculateTotal();

            DB::commit();

            return redirect()->route('nota.show', $nota->nowo)->with('success', 'Nota berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui nota: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Nota $nota)
    {
        if ($nota->isLocked()) {
             return redirect()->route('nota.index')->with('error', 'Transaksi sudah dikunci/selesai. Nota tidak dapat dihapus.');
        }

        try {
            DB::beginTransaction();
            // Delete related details first
            $nota->detailNota()->delete();
            $nota->delete();
            DB::commit();
            return redirect()->route('nota.index')->with('success', 'Nota berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('nota.index')->with('error', 'Gagal menghapus nota: ' . $e->getMessage());
        }
    }

    /**
     * Print the specified resource.
     */
    public function print(Nota $nota)
    {
        $nota->load('kendaraan.pemilik', 'pegawai', 'detailNota.sparepartDanJasa');
        $admin = \App\Models\Pegawai::where('jabatan', 'Admin')->first();
        return view('nota.print', compact('nota', 'admin'));
    }

    /**
     * Update the status of the nota.
     */
    public function updateStatus(Request $request, Nota $nota)
    {
        $request->validate([
            'status' => 'required|in:Baru,Selesai',
        ]);

        if ($request->status === 'Baru' && !auth()->user()->hasRole('admin')) {
            return redirect()->back()->with('error', 'Hanya Admin yang dapat membuka kunci nota.');
        }

        $nota->status = $request->status;
        $nota->save();

        return redirect()->back()->with('success', 'Status nota berhasil diperbarui.');
    }
}