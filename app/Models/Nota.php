<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Nota extends Model
{
    use HasFactory;

    protected $table = 'nota';
    protected $primaryKey = 'nowo';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'nowo',
        'tanggalinput',
        'keluhan',
        'peron',
        'standar_pengerjaan',
        'nopol',
        'idpegawai',
        'idadmin',
        'subtotalsparepart',
        'subtotalservice',
        'total',
        'status',
    ];

    /**
     * Check if nota is locked (Selesai).
     */
    public function isLocked()
    {
        return $this->status === 'Selesai';
    }

    /**
     * Get the kendaraan for the nota.
     */
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'nopol', 'nopol');
    }

    /**
     * Get the pegawai for the nota.
     */
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'idpegawai', 'idpegawai');
    }

    /**
     * Get the detail nota for the nota.
     */
    public function detailNota()
    {
        return $this->hasMany(DetailNota::class, 'nowo', 'nowo');
    }

    /**
     * Recalculate and update the total for the nota.
     */
     public function recalculateTotal()
{
    $detailTotal = $this->detailNota()->sum('subtotal');
    $this->total = $detailTotal + $this->subtotalsparepart + $this->subtotalservice;
    $this->save();
}
}