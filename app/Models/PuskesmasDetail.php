<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PuskesmasDetail extends Model
{
    use HasFactory;

    protected $table = 'tbpuskesmasdetail';

    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'id',
        'KodePuskesmas',
        'Username',
        'Password',
        'ConsId',
        'SecretKey',
        'UserKey',
    ];

    protected $hidden = [
        'Password',
        'SecretKey',
        'UserKey',
    ];

    /**
     * Get the puskesmas that owns the detail.
     */
    public function puskesmas(): BelongsTo
    {
        return $this->belongsTo(Puskesmas::class, 'KodePuskesmas', 'KodePuskesmas');
    }
}

