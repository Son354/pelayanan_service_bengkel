<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute; // Tambahkan ini kembali

class DetailNota extends Model
{
    use HasFactory;

    protected $table = 'detailnota';
    
    // We define the composite primary key
    protected $primaryKey = ['nowo', 'nomorbarangdanjasa'];
    
    // Since the primary key is composite, we must disable incrementing.
    public $incrementing = false;
    
    // We also need to specify the key type if it's not an integer.
    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'nowo',
        'nomorbarangdanjasa',
        'quantity',
        'subtotal',
    ];

    /**
     * Create a composite key for routing purposes.
     * This is used by the view to generate the delete URL.
     */
    protected function id(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->nowo . '|' . $this->nomorbarangdanjasa,
        );
    }

    /**
     * Get the nota that owns the detail.
     */
    public function nota()
    {
        return $this->belongsTo(Nota::class, 'nowo', 'nowo');
    }

    /**
     * Set the keys for a save update query.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function setKeysForSaveQuery($query)
    {
        $keys = $this->getKeyName();
        if (!is_array($keys)) {
            return parent::setKeysForSaveQuery($query);
        }

        foreach ($keys as $keyName) {
            $query->where($keyName, '=', $this->getAttribute($keyName));
        }

        return $query;
    }

    /**
     * Get the sparepart or jasa for the detail.
     */
    public function sparepartDanJasa()
    {
        return $this->belongsTo(SparepartDanJasa::class, 'nomorbarangdanjasa', 'nomorbarangdanjasa');
    }
}