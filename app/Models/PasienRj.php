<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasienRj extends Model
{
    use HasFactory;

    // Note: Table name is dynamic (tbpasienrj_{bulan} or tbpasienrj_{namapuskesmas})
    // Override this in your controller or use setTable() method
    protected $table = 'tbpasienrj';

    protected $primaryKey = 'IdPasienrj';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'IdPasienrj',
        'IdPasien',
        'TanggalRegistrasi',
        'KodePuskesmas',
        'KodePoli',
        'NamaPoli',
        'NoAsuransi',
        'NamaPasien',
        'TanggalLahir',
        'JenisKelamin',
        'Alamat',
        'Keluhan',
        'Diagnosa',
        'Tindakan',
        'StatusPulang',
    ];

    protected $casts = [
        'TanggalRegistrasi' => 'date',
        'TanggalLahir' => 'date',
    ];

    /**
     * Set dynamic table name based on month
     */
    public function setTableForMonth(string $month): self
    {
        $this->table = "tbpasienrj_{$month}";
        return $this;
    }

    /**
     * Set dynamic table name based on puskesmas name
     */
    public function setTableForPuskesmas(string $namaPuskesmas): self
    {
        $tableName = 'tbpasienrj_' . str_replace(' ', '', $namaPuskesmas);
        $this->table = $tableName;
        return $this;
    }
}

