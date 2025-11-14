<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KartuKeluarga extends Model
{
    use HasFactory;

    // Note: Table name is dynamic (tbkk_{namapuskesmas})
    // Override this in your controller or use setTable() method
    protected $table = 'tbkk';

    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'id',
        'NoIndex',
        'NoKK',
        'NamaKepalaKeluarga',
        'Alamat',
        'RT',
        'RW',
        'Kelurahan',
        'Kecamatan',
        'Kota',
        'Provinsi',
        'KodePos',
    ];

    /**
     * Set dynamic table name based on puskesmas name
     */
    public function setTableForPuskesmas(string $namaPuskesmas): self
    {
        $tableName = 'tbkk_' . str_replace(' ', '', $namaPuskesmas);
        $this->table = $tableName;
        return $this;
    }
}

