<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparepartDanJasa extends Model
{
    use HasFactory;

    protected $table = 'sparepartdanjasa';
    protected $primaryKey = 'nomorbarangdanjasa';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'nomorbarangdanjasa',
        'namabarangdanjasa',
        'jenis',
        'harga',
        'stok',
    ];
}