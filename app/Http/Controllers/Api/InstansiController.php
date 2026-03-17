<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Instansi;
use App\Models\Archive;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstansiController extends Controller
{
    // Helper ambil user dari token
    private function getUserFromToken(Request $request): ?User
    {
        $header = $request->header('Authorization', '');
        $token  = str_replace('Bearer ', '', $header);
        return User::where('api_token', $token)->first();
    }

    // GET /api/instansis - ambil semua instansi (public, untuk dropdown register)
    public function index()
    {
        $instansis = Instansi::where('is_active', true)
            ->select('id', 'name', 'code', 'address', 'phone', 'email', 'logo')
            ->get()
            ->map(function ($i) {
                return [
                    'id'       => $i->id,
                    'name'     => $i->name,
                    'code'     => $i->code,
                    'address'  => $i->address,
                    'phone'    => $i->phone,
                    'email'    => $i->email,
                    'logo_url' => $i->logo_url,
                ];
            });

        return response()->json(['data' => $instansis]);
    }

    // GET /api/instansis/all - semua instansi termasuk nonaktif (super admin)
    public function all(Request $request)
    {
        $user = $this->getUserFromToken($request);
        if (!$user || !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $instansis = Instansi::withCount('users')->get()->map(function ($i) {
            return [
                'id'          => $i->id,
                'name'        => $i->name,
                'code'        => $i->code,
                'address'     => $i->address,
                'phone'       => $i->phone,
                'email'       => $i->email,
                'logo_url'    => $i->logo_url,
                'is_active'   => $i->is_active,
                'users_count' => $i->users_count,
                'created_at'  => $i->created_at,
            ];
        });

        return response()->json(['data' => $instansis]);
    }

    // POST /api/instansis - buat instansi baru (super admin)
    public function store(Request $request)
    {
        $user = $this->getUserFromToken($request);
        if (!$user || !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'code'    => 'required|string|max:50|unique:instansis,code',
            'address' => 'nullable|string',
            'phone'   => 'nullable|string|max:30',
            'email'   => 'nullable|email',
            'logo'    => 'nullable|image|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('instansi-logos', 'public');
        }

        $instansi = Instansi::create([
            'name'      => $validated['name'],
            'code'      => strtoupper($validated['code']),
            'address'   => $validated['address'] ?? null,
            'phone'     => $validated['phone'] ?? null,
            'email'     => $validated['email'] ?? null,
            'logo'      => $logoPath,
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'Instansi berhasil dibuat',
            'data'    => $instansi,
        ], 201);
    }

    // POST /api/instansis/{id} - update instansi (super admin)
    public function update(Request $request, $id)
    {
        $user = $this->getUserFromToken($request);
        if (!$user || !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $instansi = Instansi::findOrFail($id);

        $validated = $request->validate([
            'name'      => 'sometimes|string|max:255',
            'code'      => 'sometimes|string|max:50|unique:instansis,code,' . $id,
            'address'   => 'nullable|string',
            'phone'     => 'nullable|string|max:30',
            'email'     => 'nullable|email',
            'logo'      => 'nullable|image|max:2048',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($request->hasFile('logo')) {
            if ($instansi->logo) Storage::disk('public')->delete($instansi->logo);
            $validated['logo'] = $request->file('logo')->store('instansi-logos', 'public');
        }

        if (isset($validated['code'])) {
            $validated['code'] = strtoupper($validated['code']);
        }

        $instansi->update($validated);

        return response()->json([
            'message' => 'Instansi berhasil diupdate',
            'data'    => $instansi,
        ]);
    }

    // DELETE /api/instansis/{id} - hapus instansi (super admin)
    public function destroy(Request $request, $id)
    {
        $user = $this->getUserFromToken($request);
        if (!$user || !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $instansi = Instansi::findOrFail($id);

        if ($instansi->users()->count() > 0) {
            return response()->json([
                'message' => 'Instansi tidak bisa dihapus karena masih ada user terdaftar',
            ], 422);
        }

        if ($instansi->logo) Storage::disk('public')->delete($instansi->logo);
        $instansi->delete();

        return response()->json(['message' => 'Instansi berhasil dihapus']);
    }

    // POST /api/instansis/kirim-surat - kirim surat ke instansi lain
    public function kirimSurat(Request $request)
    {
        $user = $this->getUserFromToken($request);
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'instansi_tujuan_id' => 'required|exists:instansis,id',
            'title'              => 'required|string|max:255',
            'reference_number'   => 'nullable|string|max:100',
            'document_date'      => 'nullable|date',
            'description'        => 'nullable|string',
            'file'               => 'required|file|max:10240',
        ]);

        $instansiTujuan = Instansi::findOrFail($validated['instansi_tujuan_id']);
        $instansiAsal   = $user->instansi;

        // Simpan file
        $filePath = $request->file('file')->store('archives', 'public');
        $file     = $request->file('file');

        // Buat arsip surat keluar di instansi pengirim
        Archive::create([
            'user_id'          => $user->id,
            'instansi_id'      => $user->instansi_id,
            'title'            => $validated['title'],
            'type'             => 'letter_out',
            'reference_number' => $validated['reference_number'] ?? null,
            'document_date'    => $validated['document_date'] ?? now()->toDateString(),
            'description'      => $validated['description'] ?? null,
            'sender'           => $instansiAsal?->name ?? $user->name,
            'recipient'        => $instansiTujuan->name,
            'file_path'        => $filePath,
            'visibility'       => 'public',
        ]);

        // Cari admin dari instansi tujuan
        $adminTujuan = User::where('instansi_id', $instansiTujuan->id)
            ->where('role', 'admin')
            ->first();

        // Buat arsip surat masuk di instansi penerima
        Archive::create([
            'user_id'          => $adminTujuan?->id ?? $user->id,
            'instansi_id'      => $instansiTujuan->id,
            'title'            => $validated['title'],
            'type'             => 'letter_in',
            'reference_number' => $validated['reference_number'] ?? null,
            'document_date'    => $validated['document_date'] ?? now()->toDateString(),
            'description'      => $validated['description'] ?? null,
            'sender'           => $instansiAsal?->name ?? $user->name,
            'recipient'        => $instansiTujuan->name,
            'file_path'        => $filePath,
            'visibility'       => 'public',
        ]);

        return response()->json([
            'message' => 'Surat berhasil dikirim ke ' . $instansiTujuan->name,
        ]);
    }
}