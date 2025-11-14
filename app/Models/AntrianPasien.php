<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntrianPasien extends Model
{
    use HasFactory;

    // Note: Table name is dynamic (tbantrian_pasien_{kodepuskesmas})
    // Override this in your controller or use setTable() method
    protected $table = 'tbantrian_pasien';

    protected $primaryKey = 'IdAntrian';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'IdAntrian',
        'IdPasienOnline',
        'WaktuAntrian',
        'KodePuskesmas',
        'NomorAntrian',
        'NomorAntrianPoli',
        'PoliPertama',
        'StatusAntrian',
        'StatusBpjs',
        'nomorkartubpjs',
        'kodepolibpjs',
        'StatusDaftar',
    ];

    protected $casts = [
        'WaktuAntrian' => 'datetime',
    ];

    /**
     * Set dynamic table name based on puskesmas code
     */
    public function setTableForPuskesmas(string $kodePuskesmas): self
    {
        $this->table = "tbantrian_pasien_{$kodePuskesmas}";
        return $this;
    }
}

