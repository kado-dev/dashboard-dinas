<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasienOnline extends Model
{
    use HasFactory;

    // Note: Table name is dynamic (tbpasienonline_{kodepuskesmas})
    // Override this in your controller or use setTable() method
    protected $table = 'tbpasienonline';

    protected $primaryKey = 'IdPasienOnline';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'IdPasienOnline',
        'IdPasien',
        'Nik',
        'NamaPasien',
        'JenisKelamin',
        'TanggalLahir',
        'NoAsuransi',
        'keluhan',
        'KodeDokter',
        'JamPraktek',
        'NoRM',
        'NoHp',
        'PoliPertama',
        'Asuransi',
        'KodePuskesmas',
        'NomorAntrian',
        'NomorAntrianPoli',
        'WaktuDaftar',
        'StatusDaftar',
        'Approve',
    ];

    protected $casts = [
        'TanggalLahir' => 'date',
        'WaktuDaftar' => 'datetime',
    ];

    /**
     * Set dynamic table name based on puskesmas code
     */
    public function setTableForPuskesmas(string $kodePuskesmas): self
    {
        $this->table = "tbpasienonline_{$kodePuskesmas}";
        return $this;
    }
}

