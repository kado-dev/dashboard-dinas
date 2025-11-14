<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;

    // Note: Table name is dynamic (tbpasien_{namapuskesmas})
    // Override this in your controller or use setTable() method
    protected $table = 'tbpasien';

    protected $primaryKey = 'IdPasien';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'IdPasien',
        'TanggalDaftar',
        'NoIndex',
        'NoCM',
        'Nik',
        'NoRM',
        'NamaPasien',
        'StatusKeluarga',
        'TanggalLahir',
        'JenisKelamin',
        'Agama',
        'StatusNikah',
        'Pendidikan',
        'Pekerjaan',
        'Asuransi',
        'StatusAsuransi',
        'NoAsuransi',
        'kdprovider',
        'Telpon',
        'StatusRetensi',
    ];

    protected $casts = [
        'TanggalDaftar' => 'date',
        'TanggalLahir' => 'date',
    ];

    /**
     * Set dynamic table name based on puskesmas name
     */
    public function setTableForPuskesmas(string $namaPuskesmas): self
    {
        $tableName = 'tbpasien_' . str_replace(' ', '', $namaPuskesmas);
        $this->table = $tableName;
        return $this;
    }
}

