<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GfkStok extends Model
{
    use HasFactory;

    protected $table = 'tbgfkstok';

    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'id',
        'KodeBarang',
        'NamaBarang',
        'NoBatch',
        'Satuan',
        'Expire',
        'SumberAnggaran',
        'TahunAnggaran',
        'HargaBeli',
        'IdProgram',
        'NamaProgram',
    ];

    protected $casts = [
        'Expire' => 'date',
        'TahunAnggaran' => 'integer',
        'HargaBeli' => 'decimal:2',
    ];

    /**
     * Get the pengeluaran details for the stok.
     */
    public function pengeluaranDetails(): HasMany
    {
        return $this->hasMany(GfkPengeluaranDetail::class, 'KodeBarang', 'KodeBarang');
    }
}

