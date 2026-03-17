<?php
// File: app/Models/Archive.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'type',
        'letter_type',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'reference_number',
        'document_date',
        'sender',
        'recipient',
        'tags',
        'category_id',
        'uploaded_by',
        'visibility',
    ];

    protected $casts = [
        'document_date' => 'date',
    ];

    // -----------------------------------------------
    // Relasi
    // -----------------------------------------------

    // Arsip milik satu kategori
    public function category()
    {
        return $this->belongsTo(ArchiveCategory::class, 'category_id');
    }

    // Arsip diupload oleh satu user
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // -----------------------------------------------
    // Accessors
    // -----------------------------------------------

    // Ukuran file dalam format manusia, misal "2.5 MB"
    public function getFileSizeHumanAttribute(): string
    {
        if (!$this->file_size) return '-';
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $i = 0;
        while ($size >= 1024 && $i < 3) {
            $size /= 1024;
            $i++;
        }
        return round($size, 2) . ' ' . $units[$i];
    }

    // URL download file
    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path
            ? asset('storage/' . $this->file_path)
            : null;
    }

    // Tags sebagai array
    public function getTagsArrayAttribute(): array
    {
        return $this->tags
            ? array_map('trim', explode(',', $this->tags))
            : [];
    }

    // -----------------------------------------------
    // Scopes (untuk pencarian & filter)
    // -----------------------------------------------

    // Filter hanya arsip yang boleh dilihat user biasa
    public function scopeVisibleToUser($query)
    {
        return $query->where('visibility', 'public');
    }

    // Pencarian berdasarkan keyword
    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhere('description', 'like', "%{$keyword}%")
              ->orWhere('reference_number', 'like', "%{$keyword}%")
              ->orWhere('sender', 'like', "%{$keyword}%")
              ->orWhere('recipient', 'like', "%{$keyword}%")
              ->orWhere('tags', 'like', "%{$keyword}%");
        });
    }

    // Filter berdasarkan tipe
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // Filter berdasarkan kategori
    public function scopeInCategory($query, int $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }
}