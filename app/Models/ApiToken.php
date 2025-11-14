<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiToken extends Model
{
    use HasFactory;

    protected $table = 'tbtoken';

    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'id',
        'token',
        'expire',
    ];

    protected $casts = [
        'expire' => 'datetime',
    ];

    /**
     * Get the API key that owns the token.
     */
    public function apiKey(): BelongsTo
    {
        return $this->belongsTo(ApiKey::class, 'id', 'id');
    }

    /**
     * Scope a query to only include valid tokens.
     */
    public function scopeValid($query)
    {
        return $query->where('expire', '>=', now());
    }
}

