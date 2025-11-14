<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Puskesmas extends Model
{
    use HasFactory;

    protected $table = 'tbpuskesmas';

    protected $primaryKey = 'KodePuskesmas';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'KodePuskesmas',
        'NamaPuskesmas',
    ];

    /**
     * Get the API keys for the puskesmas.
     */
    public function apiKeys(): HasMany
    {
        return $this->hasMany(ApiKey::class, 'KodePuskesmas', 'KodePuskesmas');
    }

    /**
     * Get the antrian pelayanan for the puskesmas.
     */
    public function antrianPelayanan(): HasMany
    {
        return $this->hasMany(AntrianPelayanan::class, 'KodePuskesmas', 'KodePuskesmas');
    }

    /**
     * Get the antrian settings for the puskesmas.
     */
    public function antrianSettings(): HasMany
    {
        return $this->hasMany(AntrianSetting::class, 'KodePuskesmas', 'KodePuskesmas');
    }
}

