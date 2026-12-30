<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Kurir;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KurirApiController extends Controller
{
    public function index(): JsonResponse
    {
        $kurir = Kurir::query()
            ->with('kendaraan:id,plat_nomor,jenis')
            ->orderByDesc('id')
            ->get()
            ->map(static function (Kurir $item): array {
                return [
                    'id' => $item->id,
                    'nama' => $item->nama,
                    'no_hp' => $item->no_hp,
                    'kendaraan_id' => $item->kendaraan_id,
                    'kendaraan' => $item->kendaraan,
                ];
            });

        return response()->json(['success' => true, 'data' => $kurir], 200);
    }

    public function pilihanKendaraan(): JsonResponse
    {
        $kendaraan = Kendaraan::query()
            ->orderBy('plat_nomor')
            ->get(['id', 'plat_nomor', 'jenis', 'status']);

        return response()->json(['success' => true, 'data' => $kendaraan], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:30',
            'kendaraan_id' => 'required|integer|exists:kendaraan,id',
        ], [
            'nama.required' => 'Nama kurir wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'kendaraan_id.required' => 'Kendaraan wajib dipilih.',
            'kendaraan_id.exists' => 'Kendaraan yang dipilih tidak ditemukan.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Periksa kembali isian formulir Anda.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $kurir = Kurir::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kurir berhasil ditambahkan.',
            'data' => ['id' => $kurir->id],
        ], 201);
    }
}
