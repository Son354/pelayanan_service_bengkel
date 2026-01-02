<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;

    protected $table = 'kendaraan';
    protected $primaryKey = 'nopol';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    // ... existing code ...
    protected $fillable = [
        'nopol',
        'merk',
        'tipe',
        'unit',
        'tahun',
        'idpemilik',
    ];

    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class, 'idpemilik', 'idpemilik');
    }
}