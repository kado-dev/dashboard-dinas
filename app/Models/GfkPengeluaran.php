<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GfkPengeluaran extends Model
{
    use HasFactory;

    protected $table = 'tbgfkpengeluaran';

    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'id',
        'NoFaktur',
        'KodePenerima',
        'TanggalPengeluaran',
    ];

    protected $casts = [
        'TanggalPengeluaran' => 'date',
    ];

    /**
     * Get the puskesmas that receives the pengeluaran.
     */
    public function puskesmas(): BelongsTo
    {
        return $this->belongsTo(Puskesmas::class, 'KodePenerima', 'KodePuskesmas');
    }

    /**
     * Get the details for the pengeluaran.
     */
    public function details(): HasMany
    {
        return $this->hasMany(GfkPengeluaranDetail::class, 'NoFaktur', 'NoFaktur');
    }
}

