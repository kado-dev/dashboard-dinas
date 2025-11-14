<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApiKey extends Model
{
    use HasFactory;

    protected $table = 'tbapikey';

    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'id',
        'Username',
        'Password',
        'keys',
        'Approve',
        'level',
        'KodePuskesmas',
    ];

    protected $hidden = [
        'Password',
    ];

    protected $casts = [
        'Approve' => 'string',
        'level' => 'integer',
    ];

    /**
     * Get the puskesmas that owns the API key.
     */
    public function puskesmas(): BelongsTo
    {
        return $this->belongsTo(Puskesmas::class, 'KodePuskesmas', 'KodePuskesmas');
    }

    /**
     * Get the tokens for the API key.
     */
    public function tokens(): HasMany
    {
        return $this->hasMany(ApiToken::class, 'id', 'id');
    }
}

