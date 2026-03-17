<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instansi extends Model
{
    protected $fillable = [
        'name',
        'code',
        'address',
        'phone',
        'email',
        'logo',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relasi ke users
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // URL logo
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo
            ? url('storage/' . $this->logo)
            : null;
    }
}