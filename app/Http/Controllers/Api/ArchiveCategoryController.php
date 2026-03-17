<?php
// File: app/Http/Controllers/Api/ArchiveCategoryController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ArchiveCategory;
use App\Models\User;
use Illuminate\Http\Request;

class ArchiveCategoryController extends Controller
{
    // -----------------------------------------------
    // Helper: ambil user dari token
    // -----------------------------------------------
    private function getUserFromToken(Request $request): ?User
    {
        $header = $request->header('Authorization');
        if (!$header) return null;
        $token = str_replace('Bearer ', '', $header);
        return User::where('api_token', $token)->first();
    }

    // -----------------------------------------------
    // GET /api/archive/categories
    // Semua user (admin & user) bisa lihat daftar kategori
    // -----------------------------------------------
    public function index(Request $request)
    {
        $user = $this->getUserFromToken($request);
        if (!$user) {
            return response()->json(['errors' => ['auth' => 'Unauthorized']], 401);
        }

        $categories = ArchiveCategory::withCount('archives')
            ->orderBy('name')
            ->get()
            ->map(function ($cat) {
                return [
                    'id'            => $cat->id,
                    'name'          => $cat->name,
                    'slug'          => $cat->slug,
                    'description'   => $cat->description,
                    'color'         => $cat->color,
                    'archive_count' => $cat->archives_count,
                    'created_at'    => $cat->created_at,
                ];
            });

        return response()->json(['data' => $categories]);
    }

    // -----------------------------------------------
    // POST /api/archive/categories
    // Hanya ADMIN yang bisa buat kategori
    // -----------------------------------------------
    public function store(Request $request)
    {
        $user = $this->getUserFromToken($request);
        if (!$user) return response()->json(['errors' => ['auth' => 'Unauthorized']], 401);
        if (!$user->isAdmin()) return response()->json(['errors' => ['auth' => 'Hanya admin yang bisa membuat kategori']], 403);

        $request->validate([
            'name'        => 'required|string|max:100|unique:archive_categories,name',
            'description' => 'nullable|string|max:255',
            'color'       => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        $category = ArchiveCategory::create([
            'name'        => $request->name,
            'description' => $request->description,
            'color'       => $request->color ?? '#3B82F6',
            'created_by'  => $user->id,
        ]);

        return response()->json([
            'message' => 'Kategori berhasil dibuat',
            'data'    => $category,
        ], 201);
    }

    // -----------------------------------------------
    // PUT /api/archive/categories/{id}
    // Hanya ADMIN yang bisa edit kategori
    // -----------------------------------------------
    public function update(Request $request, int $id)
    {
        $user = $this->getUserFromToken($request);
        if (!$user) return response()->json(['errors' => ['auth' => 'Unauthorized']], 401);
        if (!$user->isAdmin()) return response()->json(['errors' => ['auth' => 'Hanya admin yang bisa mengedit kategori']], 403);

        $category = ArchiveCategory::find($id);
        if (!$category) return response()->json(['errors' => ['data' => 'Kategori tidak ditemukan']], 404);

        $request->validate([
            'name'        => 'sometimes|string|max:100|unique:archive_categories,name,' . $id,
            'description' => 'nullable|string|max:255',
            'color'       => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        $category->update($request->only(['name', 'description', 'color']));

        return response()->json([
            'message' => 'Kategori berhasil diupdate',
            'data'    => $category,
        ]);
    }

    // -----------------------------------------------
    // DELETE /api/archive/categories/{id}
    // Hanya ADMIN yang bisa hapus kategori
    // -----------------------------------------------
    public function destroy(Request $request, int $id)
    {
        $user = $this->getUserFromToken($request);
        if (!$user) return response()->json(['errors' => ['auth' => 'Unauthorized']], 401);
        if (!$user->isAdmin()) return response()->json(['errors' => ['auth' => 'Hanya admin yang bisa menghapus kategori']], 403);

        $category = ArchiveCategory::find($id);
        if (!$category) return response()->json(['errors' => ['data' => 'Kategori tidak ditemukan']], 404);

        // Arsip dalam kategori ini akan otomatis set category_id = null (nullOnDelete)
        $category->delete();

        return response()->json(['message' => 'Kategori berhasil dihapus']);
    }
}