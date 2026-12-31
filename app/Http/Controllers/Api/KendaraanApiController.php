<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KendaraanApiController extends Controller
{
    public function index(): JsonResponse
    {
        $kendaraan = Kendaraan::query()
            ->orderByDesc('id')
            ->get(['id', 'plat_nomor', 'jenis', 'kapasitas_kg', 'status']);

        return response()->json(['success' => true, 'data' => $kendaraan], 200);
    }

    public function tersedia(): JsonResponse
    {
        $kendaraan = Kendaraan::query()
            ->where('status', 'tersedia')
            ->orderBy('plat_nomor')
            ->get(['id', 'plat_nomor', 'jenis', 'kapasitas_kg', 'status']);

        return response()->json(['success' => true, 'data' => $kendaraan], 200);
    }

    public function pilihan(): JsonResponse
    {
        $kendaraan = Kendaraan::query()
            ->orderBy('plat_nomor')
            ->get(['id', 'plat_nomor', 'jenis', 'status']);

        return response()->json(['success' => true, 'data' => $kendaraan], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'plat_nomor' => 'required|string|max:255|unique:kendaraan,plat_nomor',
            'jenis' => 'required|string|max:255',
            'kapasitas_kg' => 'required|integer',
        ], [
            'plat_nomor.required' => 'Plat nomor wajib diisi.',
            'plat_nomor.unique' => 'Plat nomor sudah terdaftar.',
            'jenis.required' => 'Jenis kendaraan wajib diisi.',
            'kapasitas_kg.required' => 'Kapasitas kendaraan wajib diisi.',
            'kapasitas_kg.integer' => 'Kapasitas harus berupa bilangan bulat.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Periksa kembali isian formulir Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $kendaraan = Kendaraan::create([
            'plat_nomor' => $validated['plat_nomor'],
            'jenis' => $validated['jenis'],
            'kapasitas_kg' => $validated['kapasitas_kg'],
            'status' => 'tersedia',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil ditambahkan.',
            'data' => ['id' => $kendaraan->id],
        ], 201);
    }
    
public function update(Request $request, int $id): JsonResponse
    {
        $kendaraan = Kendaraan::find($id);
        if (!$kendaraan) {
            return response()->json(['success' => false, 'message' => 'Kendaraan tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'plat_nomor' => 'required|string|max:255|unique:kendaraan,plat_nomor,' . $id,
            'jenis' => 'required|string|max:255',
            'kapasitas_kg' => 'required|integer|min:1',
            'status' => 'required|in:tersedia,dipakai,perawatan',
        ], [
            'plat_nomor.required' => 'Plat nomor wajib diisi.',
            'plat_nomor.unique' => 'Plat nomor sudah terdaftar.',
            'jenis.required' => 'Jenis kendaraan wajib diisi.',
            'kapasitas_kg.required' => 'Kapasitas kendaraan wajib diisi.',
            'kapasitas_kg.integer' => 'Kapasitas harus berupa bilangan bulat.',
            'status.in' => 'Status tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Periksa kembali isian formulir Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $kendaraan->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil diperbarui.',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $kendaraan = Kendaraan::find($id);
        if (!$kendaraan) {
            return response()->json(['success' => false, 'message' => 'Kendaraan tidak ditemukan.'], 404);
        }

        $kendaraan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil dihapus.',
        ]);
    }
}
