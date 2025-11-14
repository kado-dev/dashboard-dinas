<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AntrianSetting extends Model
{
    use HasFactory;

    protected $table = 'tbantrian_setting';

    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'id',
        'KodePuskesmas',
        'WaktuPelayananTutup',
    ];

    /**
     * Get the puskesmas that owns the antrian setting.
     */
    public function puskesmas(): BelongsTo
    {
        return $this->belongsTo(Puskesmas::class, 'KodePuskesmas', 'KodePuskesmas');
    }
}

