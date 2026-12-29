<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PesananApiController extends Controller
{
    /**
     * Penyimpanan demo berbasis file JSON agar data yang ditambahkan Petugas
     * tetap terlihat saat berganti login ke Pemimpin (tanpa perlu migrate tabel baru).
     *
     * Saat tabel MySQL pesanan sudah siap, cukup ganti helper loadData/saveData
     * di bawah ini dengan query Eloquent / DB::table('pesanan').
     */
    private function filePath(): string
    {
        return storage_path('app/sipanen_demo_pesanan.json');
    }

    private function seedData(): array
    {
        return [
            [
                'id'            => 1,
                'nama_penerima' => 'Koperasi Tani Makmur',
                'komoditas'     => 'Beras Pandan Wangi',
                'jumlah_kg'     => 250,
                'tanggal_kirim' => date('Y-m-d'),
                'catatan'       => 'Pengiriman pagi lewat gudang utama.',
                'dibuat_oleh'   => 'Petugas Lapangan',
            ],
            [
                'id'            => 2,
                'nama_penerima' => 'Pasar Induk Caringin',
                'komoditas'     => 'Gabah Kering Giling',
                'jumlah_kg'     => 400,
                'tanggal_kirim' => date('Y-m-d', strtotime('+1 day')),
                'catatan'       => 'Kemasan karung 50 kg.',
                'dibuat_oleh'   => 'Petugas Lapangan',
            ],
            [
                'id'            => 3,
                'nama_penerima' => 'Toko Pangan Sejahtera',
                'komoditas'     => 'Beras IR64',
                'jumlah_kg'     => 150,
                'tanggal_kirim' => date('Y-m-d', strtotime('+2 days')),
                'catatan'       => 'Konfirmasi 1 jam sebelum tiba.',
                'dibuat_oleh'   => 'Petugas Lapangan',
            ],
        ];
    }

    private function loadData(): array
    {
        $path = $this->filePath();

        if (!file_exists($path)) {
            $seed = $this->seedData();
            $this->saveData($seed);
            return $seed;
        }

        $raw = @file_get_contents($path);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;

        if (!is_array($decoded)) {
            return [];
        }

        return array_values($decoded);
    }

    private function saveData(array $items): void
    {
        $path = $this->filePath();
        $dir = dirname($path);

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents(
            $path,
            json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );
    }

    /**
     * GET /api/ringkasan
     * Statistik distribusi untuk halaman Beranda (Petugas & Pemimpin).
     */
    public function ringkasan(): JsonResponse
    {
        $items = $this->loadData();
        $totalPesanan = count($items);
        $totalKg = 0.0;
        $mitra = [];

        foreach ($items as $item) {
            $totalKg += (float) ($item['jumlah_kg'] ?? 0);
            $nama = strtolower(trim((string) ($item['nama_penerima'] ?? '')));
            if ($nama !== '') {
                $mitra[$nama] = true;
            }
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'total_pesanan' => $totalPesanan,
                'total_kg'      => round($totalKg, 2),
                'total_mitra'   => count($mitra),
                'peran'         => session('sipanen_user.peran', 'petugas'),
            ],
        ], 200);
    }

    /**
     * GET /api/pesanan
     * Daftar pesanan distribusi terbaru (diurutkan dari ID terbesar).
     */
    public function index(): JsonResponse
    {
        $items = $this->loadData();
        usort($items, fn (array $a, array $b) => ((int) ($b['id'] ?? 0)) <=> ((int) ($a['id'] ?? 0)));

        return response()->json([
            'success' => true,
            'data'    => $items,
        ], 200);
    }

    /**
     * POST /api/pesanan
     * Khusus Petugas: tambah pesanan distribusi baru via Axios.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nama_penerima' => 'required|string|max:120',
            'komoditas'     => 'required|string|max:80',
            'jumlah_kg'     => 'required|numeric|min:1|max:1000000',
            'tanggal_kirim' => 'required|date',
            'catatan'       => 'nullable|string|max:500',
        ], [
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'nama_penerima.max'      => 'Nama penerima maksimal 120 karakter.',
            'komoditas.required'     => 'Komoditas wajib diisi.',
            'komoditas.max'          => 'Komoditas maksimal 80 karakter.',
            'jumlah_kg.required'     => 'Jumlah (kg) wajib diisi.',
            'jumlah_kg.numeric'      => 'Jumlah (kg) harus berupa angka.',
            'jumlah_kg.min'          => 'Jumlah minimal 1 kg.',
            'tanggal_kirim.required' => 'Tanggal kirim wajib diisi.',
            'tanggal_kirim.date'     => 'Format tanggal kirim tidak valid.',
            'catatan.max'            => 'Catatan maksimal 500 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Periksa kembali isian formulir Anda.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $items = $this->loadData();
        $maxId = 0;

        foreach ($items as $item) {
            $id = (int) ($item['id'] ?? 0);
            if ($id > $maxId) {
                $maxId = $id;
            }
        }

        $baru = [
            'id'            => $maxId + 1,
            'nama_penerima' => trim((string) $validated['nama_penerima']),
            'komoditas'     => trim((string) $validated['komoditas']),
            'jumlah_kg'     => (float) $validated['jumlah_kg'],
            'tanggal_kirim' => (string) $validated['tanggal_kirim'],
            'catatan'       => trim((string) ($validated['catatan'] ?? '')),
            'dibuat_oleh'   => (string) session('sipanen_user.nama', 'Petugas'),
        ];

        $items[] = $baru;
        $this->saveData($items);

        return response()->json([
            'success' => true,
            'message' => "Pesanan {$baru['komoditas']} ({$baru['jumlah_kg']} kg) untuk {$baru['nama_penerima']} berhasil disimpan lewat API.",
            'data'    => $baru,
        ], 201);
    }

    /**
     * DELETE /api/pesanan/{id}
     * Khusus Petugas: hapus pesanan distribusi berdasarkan ID via Axios.
     */
    public function destroy(int $id): JsonResponse
    {
        $items = $this->loadData();
        $filtered = [];
        $found = false;

        foreach ($items as $item) {
            if ((int) ($item['id'] ?? 0) === $id) {
                $found = true;
                continue;
            }
            $filtered[] = $item;
        }

        if (!$found) {
            return response()->json([
                'success' => false,
                'message' => 'Data pesanan tidak ditemukan.',
            ], 404);
        }

        $this->saveData($filtered);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dihapus.',
        ], 200);
    }
}
