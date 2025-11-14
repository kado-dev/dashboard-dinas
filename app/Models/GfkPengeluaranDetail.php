<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GfkPengeluaranDetail extends Model
{
    use HasFactory;

    protected $table = 'tbgfkpengeluarandetail';

    protected $primaryKey = 'Id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'Id',
        'IdDistribusi',
        'NoFaktur',
        'KodeBarang',
        'NoBatch',
        'NoFakturTerima',
        'Jumlah',
        'Harga',
        'StatusValidasi',
    ];

    protected $casts = [
        'Jumlah' => 'integer',
        'Harga' => 'decimal:2',
    ];

    /**
     * Get the pengeluaran that owns the detail.
     */
    public function pengeluaran(): BelongsTo
    {
        return $this->belongsTo(GfkPengeluaran::class, 'NoFaktur', 'NoFaktur');
    }

    /**
     * Get the stok for the detail.
     */
    public function stok(): BelongsTo
    {
        return $this->belongsTo(GfkStok::class, 'KodeBarang', 'KodeBarang');
    }
}

