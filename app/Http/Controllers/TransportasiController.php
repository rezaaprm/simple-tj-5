<?php
// app/Http/Controllers/TransportasiController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Route;
use App\Models\Trip;
use App\Models\Shape;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class TransportasiController extends Controller
{
    public function indeksPeta()
    {
        try {
            // AMBIL DARI CACHE (biar cepat) - tapi pakai LOGIKA ANDA yang akurat
            $routes = Cache::remember('routes_complete_akurat', 86400, function () {
                return $this->getRoutesDataAkurat(); // panggil method Anda
            });

            $totalHalte = array_sum(array_map(function ($r) {
                return count($r['stops']);
            }, $routes));

            return view('halaman-peta', compact('routes', 'totalHalte'));
        } catch (\Exception $e) {
            dd("Error: " . $e->getMessage());
        }
    }

    public function indeksPetaV2()
    {
        try {
            // PAKAI CACHE YANG SAMA (tidak bikin berat)
            $routes = Cache::remember('routes_complete_akurat', 86400, function () {
                return $this->getRoutesDataAkurat();
            });

            $totalHalte = array_sum(array_map(function ($r) {
                return count($r['stops']);
            }, $routes));

            return view('halaman-peta-2', compact('routes', 'totalHalte'));
        } catch (\Exception $e) {
            dd("Error: " . $e->getMessage());
        }
    }

    /**
     * METHOD ANDA - Lebih Akurat (tanpa sampling, urut rapi)
     */
    private function getRoutesDataAkurat()
    {
        $routesData = [];

        // 1. Ambil semua rute dan trips
        $allRoutes = Route::all();
        $trips = Trip::all();

        // 2. Mapping route + direction ke shape_id
        $routeToShape = [];
        foreach ($trips as $trip) {
            $key = $trip->route_id . '_' . ($trip->direction_id ?? '0');
            if ($trip->shape_id && !isset($routeToShape[$key])) {
                $routeToShape[$key] = $trip->shape_id;
            }
        }

        // 3. Ambil dan Urutkan SEMUA Shape Points (TANPA SAMPLING)
        $shapes = Shape::orderBy('shape_id')
            ->orderBy('shape_pt_sequence')
            ->get();

        $shapePoints = [];
        foreach ($shapes as $shape) {
            if ($shape->shape_pt_lat == 0 || $shape->shape_pt_lon == 0) continue;

            $shapePoints[$shape->shape_id][$shape->shape_pt_sequence] = [
                (float)$shape->shape_pt_lat,
                (float)$shape->shape_pt_lon
            ];
        }

        // 4. Proses Finalisasi Shape (Pastikan Urut dan Utuh)
        foreach ($shapePoints as $shapeId => $points) {
            ksort($shapePoints[$shapeId]); // URUTKAN BERDASARKAN SEQUENCE
            $shapePoints[$shapeId] = array_values($shapePoints[$shapeId]);
        }

        // 5. Ambil Stop Times (Urutan Halte)
        $stopTimes = DB::table('tb_stop_times')
            ->join('tb_stops', 'tb_stop_times.stop_id', '=', 'tb_stops.stop_id')
            ->select(
                'tb_stop_times.trip_id',
                'tb_stop_times.stop_sequence',
                'tb_stops.stop_id',
                'tb_stops.stop_name',
                'tb_stops.stop_lat',
                'tb_stops.stop_lon'
            )
            ->orderBy('tb_stop_times.trip_id')
            ->orderBy('tb_stop_times.stop_sequence')
            ->get();

        $tripToStops = [];
        foreach ($stopTimes as $st) {
            $tripToStops[$st->trip_id][] = [
                'id' => $st->stop_id,
                'name' => $st->stop_name,
                'lat' => (float)$st->stop_lat,
                'lng' => (float)$st->stop_lon,
            ];
        }

        // 6. Bangun Data Akhir
        foreach ($allRoutes as $route) {
            foreach (['0', '1'] as $dir) {
                $key = $route->route_id . '_' . $dir;
                $shapeId = $routeToShape[$key] ?? null;

                $tripForDirection = Trip::where('route_id', $route->route_id)
                    ->where('direction_id', $dir)
                    ->first();

                $stops = [];
                if ($tripForDirection && isset($tripToStops[$tripForDirection->trip_id])) {
                    $stops = $tripToStops[$tripForDirection->trip_id];
                }

                if ($shapeId && isset($shapePoints[$shapeId])) {
                    $routesData[] = [
                        'id' => $key,
                        'short_name' => $route->route_short_name,
                        'long_name' => $route->route_long_name . ($dir == '0' ? ' (A)' : ' (B)'),
                        'color' => $route->route_color ?: '#3498db',
                        'shape' => $shapePoints[$shapeId], // AKURAT, URUT, UTUH
                        'stops' => $stops
                    ];
                }
            }
        }

        return $routesData;
    }

    /**
     * METHOD UNTUK CLEAR CACHE (kalau ada update data)
     */
    public function clearCache()
    {
        Cache::forget('routes_complete_akurat');
        return redirect()->back()->with('success', 'Cache dibersihkan!');
    }

    public function getRoutesJson()
    {
        try {
            $routes = Cache::remember('routes_complete_akurat', 86400, function () {
                return $this->getRoutesDataAkurat();
            });

            return response()->json([
                'success' => true,
                'total' => count($routes),
                'data' => $routes
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // API untuk berbagai jenis data JSON
    public function getJsonHalte()
    {
        $routes = Cache::get('routes_complete_akurat');

        // Kumpulkan semua halte unik
        $allStops = [];
        $uniqueIds = [];

        foreach ($routes as $route) {
            foreach ($route['stops'] as $stop) {
                if (!in_array($stop['id'], $uniqueIds)) {
                    $uniqueIds[] = $stop['id'];
                    $allStops[] = [
                        'id' => $stop['id'],
                        'name' => $stop['name'],
                        'lat' => $stop['lat'],
                        'lng' => $stop['lng']
                    ];
                }
            }
        }

        return response()->json([
            'total' => count($allStops),
            'data' => $allStops
        ]);
    }

    public function getJsonShape()
    {
        $routes = Cache::get('routes_complete_akurat');

        $shapes = [];
        foreach ($routes as $route) {
            $shapes[] = [
                'id' => $route['id'],
                'koridor' => $route['short_name'],
                'arah' => $route['long_name'],
                'total_titik' => count($route['shape']),
                'shape' => $route['shape'] // ambil 100 titik pertama saja biar ringan
            ];
        }

        return response()->json([
            'total_koridor' => count($shapes),
            'data' => $shapes
        ]);
    }

    public function getJsonRute()
    {
        $routes = Cache::get('routes_complete_akurat');

        $rutes = [];
        foreach ($routes as $route) {
            $rutes[] = [
                'id' => $route['id'],
                'koridor' => $route['short_name'],
                'nama' => $route['long_name'],
                'warna' => $route['color'],
                'jumlah_halte' => count($route['stops']),
                'jumlah_titik' => count($route['shape'])
            ];
        }

        return response()->json([
            'total' => count($rutes),
            'data' => $rutes
        ]);
    }

    public function getJsonWarna()
    {
        $routes = Cache::get('routes_complete_akurat');

        $warna = [];
        foreach ($routes as $route) {
            $warna[] = [
                'id' => $route['id'],
                'koridor' => $route['short_name'],
                'nama' => $route['long_name'],
                'warna' => $route['color'],
                'warna_hex' => $route['color']
            ];
        }

        return response()->json([
            'total' => count($warna),
            'data' => $warna
        ]);
    }
}
