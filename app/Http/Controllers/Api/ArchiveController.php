<?php
// File: app/Http/Controllers/Api/ArchiveController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArchiveController extends Controller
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

    // Helper: format data arsip untuk response
    private function formatArchive(Archive $archive): array
    {
        return [
            'id'               => $archive->id,
            'title'            => $archive->title,
            'description'      => $archive->description,
            'type'             => $archive->type,
            'letter_type'      => $archive->letter_type,
            'reference_number' => $archive->reference_number,
            'document_date'    => $archive->document_date?->format('Y-m-d'),
            'sender'           => $archive->sender,
            'recipient'        => $archive->recipient,
            'tags'             => $archive->tags_array,
            'visibility'       => $archive->visibility,
            'file_name'        => $archive->file_name,
            'file_type'        => $archive->file_type,
            'file_size'        => $archive->file_size_human,
            'file_url'         => $archive->file_url,
            'category'         => $archive->category ? [
                'id'    => $archive->category->id,
                'name'  => $archive->category->name,
                'color' => $archive->category->color,
            ] : null,
            'uploaded_by'      => $archive->uploader ? [
                'id'   => $archive->uploader->id,
                'name' => $archive->uploader->name,
            ] : null,
            'created_at'       => $archive->created_at,
            'updated_at'       => $archive->updated_at,
        ];
    }

    // -----------------------------------------------
    // GET /api/archives
    // Daftar arsip dengan search & filter
    // Admin: lihat semua termasuk admin_only
    // User : hanya lihat visibility = public
    // -----------------------------------------------
    public function index(Request $request)
    {
        $user = $this->getUserFromToken($request);
        if (!$user) return response()->json(['errors' => ['auth' => 'Unauthorized']], 401);

        $query = Archive::with(['category', 'uploader']);

        // Batasan visibilitas untuk user biasa
        if (!$user->isAdmin()) {
            $query->visibleToUser();
        }

        // Filter: pencarian keyword
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter: berdasarkan tipe (document, letter_in, letter_out, image, other)
        if ($request->filled('type')) {
            $query->ofType($request->type);
        }

        // Filter: berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->inCategory((int) $request->category_id);
        }

        // Filter: berdasarkan tanggal dokumen
        if ($request->filled('date_from')) {
            $query->whereDate('document_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('document_date', '<=', $request->date_to);
        }

        // Filter: surat masuk / keluar
        if ($request->filled('letter_type')) {
            $query->where('letter_type', $request->letter_type);
        }

        // Sorting
        $sortBy    = in_array($request->sort_by, ['title', 'created_at', 'document_date']) ? $request->sort_by : 'created_at';
        $sortOrder = $request->sort_order === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = min((int) ($request->per_page ?? 15), 100);
        $paginated = $query->paginate($perPage);

        return response()->json([
            'data'  => collect($paginated->items())->map(fn($a) => $this->formatArchive($a)),
            'meta'  => [
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'per_page'     => $paginated->perPage(),
                'total'        => $paginated->total(),
            ],
        ]);
    }

    // -----------------------------------------------
    // GET /api/archives/{id}
    // Detail satu arsip
    // -----------------------------------------------
    public function show(Request $request, int $id)
    {
        $user = $this->getUserFromToken($request);
        if (!$user) return response()->json(['errors' => ['auth' => 'Unauthorized']], 401);

        $archive = Archive::with(['category', 'uploader'])->find($id);
        if (!$archive) return response()->json(['errors' => ['data' => 'Arsip tidak ditemukan']], 404);

        // User biasa tidak bisa lihat arsip admin_only
        if (!$user->isAdmin() && $archive->visibility === 'admin_only') {
            return response()->json(['errors' => ['auth' => 'Anda tidak punya akses ke arsip ini']], 403);
        }

        return response()->json(['data' => $this->formatArchive($archive)]);
    }

    // -----------------------------------------------
    // POST /api/archives
    // Upload arsip baru (Admin & User bisa upload)
    // Hanya Admin yang bisa set visibility = admin_only
    // -----------------------------------------------
    public function store(Request $request)
    {
        $user = $this->getUserFromToken($request);
        if (!$user) return response()->json(['errors' => ['auth' => 'Unauthorized']], 401);

        $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string|max:1000',
            'type'             => 'required|in:document,letter_in,letter_out,image,other',
            'letter_type'      => 'nullable|in:masuk,keluar',
            'reference_number' => 'nullable|string|max:100|unique:archives,reference_number',
            'document_date'    => 'nullable|date',
            'sender'           => 'nullable|string|max:255',
            'recipient'        => 'nullable|string|max:255',
            'tags'             => 'nullable|string|max:255',
            'category_id'      => 'nullable|exists:archive_categories,id',
            'visibility'       => 'nullable|in:public,admin_only',
            'file'             => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp,gif|max:10240', // max 10MB
        ]);

        $data = [
            'title'            => $request->title,
            'description'      => $request->description,
            'type'             => $request->type,
            'letter_type'      => $request->letter_type,
            'reference_number' => $request->reference_number,
            'document_date'    => $request->document_date,
            'sender'           => $request->sender,
            'recipient'        => $request->recipient,
            'tags'             => $request->tags,
            'category_id'      => $request->category_id,
            'uploaded_by'      => $user->id,
            // User biasa tidak bisa buat admin_only
            'visibility'       => ($user->isAdmin() && $request->visibility === 'admin_only')
                                    ? 'admin_only'
                                    : 'public',
        ];

        // Proses upload file jika ada
        if ($request->hasFile('file')) {
            $file       = $request->file('file');
            $path       = $file->store('archives', 'public');
            $data['file_path']  = $path;
            $data['file_name']  = $file->getClientOriginalName();
            $data['file_type']  = $file->getMimeType();
            $data['file_size']  = $file->getSize();
        }

        $archive = Archive::create($data);
        $archive->load(['category', 'uploader']);

        return response()->json([
            'message' => 'Arsip berhasil ditambahkan',
            'data'    => $this->formatArchive($archive),
        ], 201);
    }

    // -----------------------------------------------
    // POST /api/archives/{id} (dengan _method=PUT)
    // Update arsip
    // Admin: bisa edit semua arsip
    // User : hanya bisa edit arsip milik sendiri
    // -----------------------------------------------
    public function update(Request $request, int $id)
    {
        $user = $this->getUserFromToken($request);
        if (!$user) return response()->json(['errors' => ['auth' => 'Unauthorized']], 401);

        $archive = Archive::find($id);
        if (!$archive) return response()->json(['errors' => ['data' => 'Arsip tidak ditemukan']], 404);

        // User biasa hanya bisa edit arsip miliknya sendiri
        if (!$user->isAdmin() && $archive->uploaded_by !== $user->id) {
            return response()->json(['errors' => ['auth' => 'Anda hanya bisa mengedit arsip milik sendiri']], 403);
        }

        $request->validate([
            'title'            => 'sometimes|string|max:255',
            'description'      => 'nullable|string|max:1000',
            'type'             => 'sometimes|in:document,letter_in,letter_out,image,other',
            'letter_type'      => 'nullable|in:masuk,keluar',
            'reference_number' => 'nullable|string|max:100|unique:archives,reference_number,' . $id,
            'document_date'    => 'nullable|date',
            'sender'           => 'nullable|string|max:255',
            'recipient'        => 'nullable|string|max:255',
            'tags'             => 'nullable|string|max:255',
            'category_id'      => 'nullable|exists:archive_categories,id',
            'visibility'       => 'nullable|in:public,admin_only',
            'file'             => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp,gif|max:10240',
        ]);

        $data = $request->only([
            'title', 'description', 'type', 'letter_type',
            'reference_number', 'document_date', 'sender',
            'recipient', 'tags', 'category_id',
        ]);

        // Hanya admin yang bisa ubah visibility
        if ($user->isAdmin() && $request->filled('visibility')) {
            $data['visibility'] = $request->visibility;
        }

        // Jika ada file baru, hapus file lama dan simpan yang baru
        if ($request->hasFile('file')) {
            if ($archive->file_path && Storage::disk('public')->exists($archive->file_path)) {
                Storage::disk('public')->delete($archive->file_path);
            }
            $file              = $request->file('file');
            $path              = $file->store('archives', 'public');
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = $file->getMimeType();
            $data['file_size'] = $file->getSize();
        }

        $archive->update($data);
        $archive->load(['category', 'uploader']);

        return response()->json([
            'message' => 'Arsip berhasil diupdate',
            'data'    => $this->formatArchive($archive),
        ]);
    }

    // -----------------------------------------------
    // DELETE /api/archives/{id}
    // Admin: bisa hapus semua arsip
    // User : hanya bisa hapus arsip milik sendiri
    // -----------------------------------------------
    public function destroy(Request $request, int $id)
    {
        $user = $this->getUserFromToken($request);
        if (!$user) return response()->json(['errors' => ['auth' => 'Unauthorized']], 401);

        $archive = Archive::find($id);
        if (!$archive) return response()->json(['errors' => ['data' => 'Arsip tidak ditemukan']], 404);

        if (!$user->isAdmin() && $archive->uploaded_by !== $user->id) {
            return response()->json(['errors' => ['auth' => 'Anda hanya bisa menghapus arsip milik sendiri']], 403);
        }

        // Hapus file dari storage jika ada
        if ($archive->file_path && Storage::disk('public')->exists($archive->file_path)) {
            Storage::disk('public')->delete($archive->file_path);
        }

        $archive->delete();

        return response()->json(['message' => 'Arsip berhasil dihapus']);
    }

    // -----------------------------------------------
    // GET /api/archives/{id}/download
    // Download file arsip
    // -----------------------------------------------
    public function download(Request $request, int $id)
    {
        $user = $this->getUserFromToken($request);
        if (!$user) return response()->json(['errors' => ['auth' => 'Unauthorized']], 401);

        $archive = Archive::find($id);
        if (!$archive) return response()->json(['errors' => ['data' => 'Arsip tidak ditemukan']], 404);

        // Cek akses
        if (!$user->isAdmin() && $archive->visibility === 'admin_only') {
            return response()->json(['errors' => ['auth' => 'Anda tidak punya akses ke file ini']], 403);
        }

        if (!$archive->file_path || !Storage::disk('public')->exists($archive->file_path)) {
            return response()->json(['errors' => ['file' => 'File tidak ditemukan di server']], 404);
        }

        return Storage::disk('public')->download(
            $archive->file_path,
            $archive->file_name ?? basename($archive->file_path)
        );
    }
}