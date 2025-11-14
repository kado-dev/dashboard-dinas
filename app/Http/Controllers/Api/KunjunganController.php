<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PasienRj;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class KunjunganController extends Controller
{
    /**
     * Get jumlah kunjungan berdasarkan parameter
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'table_suffix' => 'required|string', // bulan atau nama puskesmas
            'tahun' => 'nullable|integer|min:2000|max:2100',
            'bulan' => 'nullable|integer|min:1|max:12',
            'tanggal' => 'nullable|date',
            'kode_puskesmas' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'metadata' => [
                    'code' => 400,
                    'message' => 'Validation Error',
                    'errors' => $validator->errors()
                ]
            ], 400);
        }

        try {
            $tableSuffix = $request->input('table_suffix');
            $tahun = $request->input('tahun', date('Y'));
            $bulan = $request->input('bulan');
            $tanggal = $request->input('tanggal');
            $kodePuskesmas = $request->input('kode_puskesmas');

            // Set dynamic table name
            $pasienRj = new PasienRj();
            $pasienRj->setTable("tbpasienrj_{$tableSuffix}");

            // Build query
            $query = $pasienRj->newQuery();

            // Filter by kode puskesmas if provided
            if ($kodePuskesmas) {
                $query->where('KodePuskesmas', $kodePuskesmas);
            }

            // Get kunjungan hari ini
            $kunjunganHari = (clone $query)
                ->whereDate('TanggalRegistrasi', $tanggal ?? now()->toDateString())
                ->count();

            // Get kunjungan bulan
            $kunjunganBulan = null;
            if ($bulan) {
                $kunjunganBulan = (clone $query)
                    ->whereYear('TanggalRegistrasi', $tahun)
                    ->whereMonth('TanggalRegistrasi', $bulan)
                    ->count();
            }

            // Get kunjungan tahun
            $kunjunganTahun = (clone $query)
                ->whereYear('TanggalRegistrasi', $tahun)
                ->count();

            return response()->json([
                'response' => [
                    'kunjungan_hari' => $kunjunganHari,
                    'kunjungan_bulan' => $kunjunganBulan,
                    'kunjungan_tahun' => $kunjunganTahun,
                    'tanggal' => $tanggal ?? now()->toDateString(),
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'table_suffix' => $tableSuffix,
                ],
                'metadata' => [
                    'code' => 200,
                    'message' => 'Berhasil',
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'metadata' => [
                    'code' => 500,
                    'message' => 'Internal Server Error',
                    'error' => $e->getMessage()
                ]
            ], 500);
        }
    }

    /**
     * Get jumlah kunjungan hari ini
     * 
     * @param Request $request
     * @param string $tableSuffix
     * @return \Illuminate\Http\JsonResponse
     */
    public function hariIni(Request $request, $tableSuffix)
    {
        try {
            $kodePuskesmas = $request->input('kode_puskesmas');

            $pasienRj = new PasienRj();
            $pasienRj->setTable("tbpasienrj_{$tableSuffix}");

            $query = $pasienRj->newQuery();
            
            if ($kodePuskesmas) {
                $query->where('KodePuskesmas', $kodePuskesmas);
            }

            $jumlah = $query->whereDate('TanggalRegistrasi', now()->toDateString())
                ->count();

            return response()->json([
                'response' => [
                    'kunjungan_hari' => $jumlah,
                    'tanggal' => now()->toDateString(),
                ],
                'metadata' => [
                    'code' => 200,
                    'message' => 'Berhasil',
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'metadata' => [
                    'code' => 500,
                    'message' => 'Internal Server Error',
                    'error' => $e->getMessage()
                ]
            ], 500);
        }
    }

    /**
     * Get jumlah kunjungan per bulan
     * 
     * @param Request $request
     * @param string $tableSuffix
     * @param int $tahun
     * @param int $bulan
     * @return \Illuminate\Http\JsonResponse
     */
    public function bulan(Request $request, $tableSuffix, $tahun, $bulan)
    {
        $validator = Validator::make([
            'tahun' => $tahun,
            'bulan' => $bulan,
        ], [
            'tahun' => 'required|integer|min:2000|max:2100',
            'bulan' => 'required|integer|min:1|max:12',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'metadata' => [
                    'code' => 400,
                    'message' => 'Validation Error',
                    'errors' => $validator->errors()
                ]
            ], 400);
        }

        try {
            $kodePuskesmas = $request->input('kode_puskesmas');

            $pasienRj = new PasienRj();
            $pasienRj->setTable("tbpasienrj_{$tableSuffix}");

            $query = $pasienRj->newQuery();
            
            if ($kodePuskesmas) {
                $query->where('KodePuskesmas', $kodePuskesmas);
            }

            $jumlah = $query->whereYear('TanggalRegistrasi', $tahun)
                ->whereMonth('TanggalRegistrasi', $bulan)
                ->count();

            return response()->json([
                'response' => [
                    'kunjungan_bulan' => $jumlah,
                    'tahun' => $tahun,
                    'bulan' => $bulan,
                ],
                'metadata' => [
                    'code' => 200,
                    'message' => 'Berhasil',
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'metadata' => [
                    'code' => 500,
                    'message' => 'Internal Server Error',
                    'error' => $e->getMessage()
                ]
            ], 500);
        }
    }

    /**
     * Get jumlah kunjungan per tahun
     * 
     * @param Request $request
     * @param string $tableSuffix
     * @param int $tahun
     * @return \Illuminate\Http\JsonResponse
     */
    public function tahun(Request $request, $tableSuffix, $tahun)
    {
        $validator = Validator::make([
            'tahun' => $tahun,
        ], [
            'tahun' => 'required|integer|min:2000|max:2100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'metadata' => [
                    'code' => 400,
                    'message' => 'Validation Error',
                    'errors' => $validator->errors()
                ]
            ], 400);
        }

        try {
            $kodePuskesmas = $request->input('kode_puskesmas');

            $pasienRj = new PasienRj();
            $pasienRj->setTable("tbpasienrj_{$tableSuffix}");

            $query = $pasienRj->newQuery();
            
            if ($kodePuskesmas) {
                $query->where('KodePuskesmas', $kodePuskesmas);
            }

            $jumlah = $query->whereYear('TanggalRegistrasi', $tahun)
                ->count();

            return response()->json([
                'response' => [
                    'kunjungan_tahun' => $jumlah,
                    'tahun' => $tahun,
                ],
                'metadata' => [
                    'code' => 200,
                    'message' => 'Berhasil',
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'metadata' => [
                    'code' => 500,
                    'message' => 'Internal Server Error',
                    'error' => $e->getMessage()
                ]
            ], 500);
        }
    }

    /**
     * Get detail kunjungan dengan pagination
     * 
     * @param Request $request
     * @param string $tableSuffix
     * @return \Illuminate\Http\JsonResponse
     */
    public function detail(Request $request, $tableSuffix)
    {
        $validator = Validator::make($request->all(), [
            'tahun' => 'nullable|integer|min:2000|max:2100',
            'bulan' => 'nullable|integer|min:1|max:12',
            'tanggal' => 'nullable|date',
            'kode_puskesmas' => 'nullable|string',
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'metadata' => [
                    'code' => 400,
                    'message' => 'Validation Error',
                    'errors' => $validator->errors()
                ]
            ], 400);
        }

        try {
            $tahun = $request->input('tahun');
            $bulan = $request->input('bulan');
            $tanggal = $request->input('tanggal');
            $kodePuskesmas = $request->input('kode_puskesmas');
            $perPage = $request->input('per_page', 15);
            $page = $request->input('page', 1);

            $pasienRj = new PasienRj();
            $pasienRj->setTable("tbpasienrj_{$tableSuffix}");

            $query = $pasienRj->newQuery();

            if ($kodePuskesmas) {
                $query->where('KodePuskesmas', $kodePuskesmas);
            }

            if ($tanggal) {
                $query->whereDate('TanggalRegistrasi', $tanggal);
            } elseif ($bulan && $tahun) {
                $query->whereYear('TanggalRegistrasi', $tahun)
                    ->whereMonth('TanggalRegistrasi', $bulan);
            } elseif ($tahun) {
                $query->whereYear('TanggalRegistrasi', $tahun);
            }

            $kunjungan = $query->orderBy('TanggalRegistrasi', 'desc')
                ->paginate($perPage, ['*'], 'page', $page);

            return response()->json([
                'response' => [
                    'data' => $kunjungan->items(),
                    'pagination' => [
                        'current_page' => $kunjungan->currentPage(),
                        'per_page' => $kunjungan->perPage(),
                        'total' => $kunjungan->total(),
                        'last_page' => $kunjungan->lastPage(),
                    ]
                ],
                'metadata' => [
                    'code' => 200,
                    'message' => 'Berhasil',
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'metadata' => [
                    'code' => 500,
                    'message' => 'Internal Server Error',
                    'error' => $e->getMessage()
                ]
            ], 500);
        }
    }
}

