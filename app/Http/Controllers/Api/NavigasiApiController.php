<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\NavigasiService;
use Illuminate\Http\Request;

class NavigasiApiController extends Controller
{
    protected $navigasi;

    public function __construct(NavigasiService $navigasi)
    {
        $this->navigasi = $navigasi;
    }

    public function cariRute(Request $request)
    {
        // Validasi input
        $awal = $request->query('dari');
        $tujuan = $request->query('ke');

        // Panggil Service Dijkstra yang tadi kita buat
        $hasil = $this->navigasi->cariRuteTercepat($awal, $tujuan);

        return response()->json([
            'status' => 'success',
            'data' => $hasil
        ]);
    }
}
