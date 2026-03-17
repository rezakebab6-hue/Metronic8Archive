<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ArchiveCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'color',
        'created_by',
    ];

    // Auto-generate slug dari name
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    // Relasi: kategori punya banyak arsip
    public function archives()
    {
        return $this->hasMany(Archive::class, 'category_id');
    }

    // Relasi: siapa yang membuat kategori ini
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Accessor: jumlah arsip dalam kategori ini
    public function getArchiveCountAttribute(): int
    {
        return $this->archives()->count();
    }
}