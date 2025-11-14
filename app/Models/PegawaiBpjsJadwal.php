<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PegawaiBpjsJadwal extends Model
{
    use HasFactory;

    protected $table = 'tbpegawaibpjsjadwal';

    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'id',
        'kodedokter',
        'namadokter',
        'spesialisasi',
        'jampraktek',
    ];
}

