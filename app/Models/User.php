<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'api_token',
        'role',
        'phone',
        'avatar',
        'bio',
        'job_title',
        'company',
        'instansi_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    // User pertama yang register dianggap super admin
    public function isSuperAdmin(): bool
    {
        return $this->role === 'admin' && $this->id === 1;
    }

    // Relasi ke instansi
    public function instansi(): BelongsTo
    {
        return $this->belongsTo(Instansi::class);
    }
}