<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AntrianPelayanan extends Model
{
    use HasFactory;

    protected $table = 'tbantrian_pelayanan';

    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'id',
        'KodePuskesmas',
        'Pelayanan',
        'KodePelayanan',
        'Jumlah',
        'KuotaOnline',
    ];

    protected $casts = [
        'Jumlah' => 'integer',
        'KuotaOnline' => 'integer',
    ];

    /**
     * Get the puskesmas that owns the antrian pelayanan.
     */
    public function puskesmas(): BelongsTo
    {
        return $this->belongsTo(Puskesmas::class, 'KodePuskesmas', 'KodePuskesmas');
    }
}

