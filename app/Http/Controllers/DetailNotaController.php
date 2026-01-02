<?php

namespace App\Http\Controllers;

use App\Models\DetailNota;
use App\Models\Nota;
use App\Models\SparepartDanJasa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailNotaController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Nota $nota)
    {
        $request->validate([
            'nomorbarangdanjasa' => 'required|string|exists:sparepartdanjasa,nomorbarangdanjasa',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($nota->isLocked()) {
             return redirect()->back()->with('error', 'Transaksi sudah dikunci/selesai. Tidak dapat menambah item.');
        }

        try {
            DB::beginTransaction();

            $sparepart = SparepartDanJasa::find($request->nomorbarangdanjasa);

            if ($sparepart->jenis !== 'Jasa' && $sparepart->stok < $request->quantity) {
                throw new \Exception('Stok tidak mencukupi.');
            }

            // Menambahkan atau memperbarui detail item
            $detail = $nota->detailNota()->where('nomorbarangdanjasa', $request->nomorbarangdanjasa)->first();

            if ($detail) {
                // Update quantity jika item sudah ada
                $detail->quantity += $request->quantity;
                $detail->subtotal = $sparepart->harga * $detail->quantity;
                $detail->save();
            } else {
                // Tambah item baru jika belum ada
                DetailNota::create([
                    'nowo' => $nota->nowo,
                    'nomorbarangdanjasa' => $request->nomorbarangdanjasa,
                    'quantity' => $request->quantity,
                    'subtotal' => $sparepart->harga * $request->quantity,
                ]);
            }

            // Kurangi stok
            if ($sparepart->jenis !== 'Jasa') {
                $sparepart->stok -= $request->quantity;
                $sparepart->save();
            }

            // Menghitung ulang total nota
            $nota->recalculateTotal();

            DB::commit();

            return redirect()->route('nota.show', $nota->nowo)->with('success', 'Item berhasil ditambahkan ke nota.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menambahkan item: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Nota $nota, $detailId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if ($nota->isLocked()) {
             return redirect()->route('nota.show', $nota->nowo)->with('error', 'Transaksi sudah dikunci/selesai. Tidak dapat mengubah item.');
        }

        try {
            $keys = explode('|', $detailId);
            $nomorbarangdanjasa = $keys[1];

            DB::beginTransaction();

            $detail = DetailNota::where('nowo', $nota->nowo)
                                ->where('nomorbarangdanjasa', $nomorbarangdanjasa)
                                ->firstOrFail();

            $sparepart = SparepartDanJasa::find($nomorbarangdanjasa);
            $oldQuantity = $detail->quantity;
            $newQuantity = $request->quantity;
            $quantityDiff = $newQuantity - $oldQuantity;

            if ($sparepart->jenis !== 'Jasa' && $sparepart->stok < $quantityDiff) {
                throw new \Exception('Stok tidak mencukupi untuk menambah jumlah item.');
            }

            $detail->quantity = $newQuantity;
            $detail->subtotal = $sparepart->harga * $newQuantity;
            $detail->save();

            // Sesuaikan stok
            if ($sparepart->jenis !== 'Jasa') {
                $sparepart->stok -= $quantityDiff;
                $sparepart->save();
            }

            $nota->recalculateTotal();

            DB::commit();

            return redirect()->route('nota.show', $nota->nowo)->with('success', 'Jumlah item berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('nota.show', $nota->nowo)->with('error', 'Gagal memperbarui item: ' . $e->getMessage());
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function destroy(Nota $nota, $detailId)
    {
        if ($nota->isLocked()) {
             return redirect()->route('nota.show', $nota->nowo)->with('error', 'Transaksi sudah dikunci/selesai. Tidak dapat menghapus item.');
        }
        try {
            // Pisahkan composite key
            $keys = explode('|', $detailId);
            if (count($keys) !== 2) {
                throw new \Exception('Format ID detail tidak valid.');
            }
            
            $nowo = $keys[0];
            $nomorbarangdanjasa = $keys[1];

            DB::beginTransaction();

            $detail = DetailNota::where('nowo', $nowo)
                                ->where('nomorbarangdanjasa', $nomorbarangdanjasa)
                                ->first();

            if (!$detail) {
                throw new \Exception('Item tidak ditemukan untuk dihapus.');
            }

            $sparepart = SparepartDanJasa::find($nomorbarangdanjasa);
            if ($sparepart && $sparepart->jenis !== 'Jasa') {
                $sparepart->stok += $detail->quantity;
                $sparepart->save();
            }

            // Hapus detail nota
            $detail->delete();

            // Hitung ulang total nota
            $nota->recalculateTotal();

            DB::commit();

            return redirect()->route('nota.show', $nota->nowo)->with('success', 'Item berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            $redirectRoute = $nota->nowo ? route('nota.show', $nota->nowo) : route('nota.index');
            return redirect($redirectRoute)->with('error', 'Gagal menghapus item: ' . $e->getMessage());
        }
    }
}