<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class NavigasiService
{
    /**
     * Hitung jarak antara dua koordinat (Rumus Haversine)
     */
    public function hitungJarak($lat1, $lon1, $lat2, $lon2) // [cite: 181]
    {
        $earthRadius = 6371000; // dalam meter [cite: 182]

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2); // [cite: 185]

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a)); // [cite: 186]

        return $earthRadius * $c; // [cite: 187]
    }

    /**
     * Logika Inti Dijkstra untuk mencari rute
     */
    public function cariRuteTercepat($stopIdAwal, $stopIdTujuan)
    {
        // Ambil semua koneksi halte dari database
        // Di sini kita akan memproses graf seperti pada Projek 3 [cite: 275]
        $graf = $this->bangunGrafNavigasi();

        $jarak = [];
        $sebelumnya = [];
        $antrian = new \SplPriorityQueue();

        foreach ($graf as $node => $koneksi) {
            $jarak[$node] = INF;
            $sebelumnya[$node] = null;
        }

        $jarak[$stopIdAwal] = 0;
        $antrian->insert($stopIdAwal, 0);

        while (!$antrian->isEmpty()) {
            $sekarang = $antrian->extract();

            if ($sekarang === $stopIdTujuan) break;

            if (isset($graf[$sekarang])) {
                foreach ($graf[$sekarang] as $tetangga) {
                    $alt = $jarak[$sekarang] + $tetangga['bobot'];

                    if ($alt < $jarak[$tetangga['id']]) {
                        $jarak[$tetangga['id']] = $alt;
                        $sebelumnya[$tetangga['id']] = $sekarang;
                        $antrian->insert($tetangga['id'], -$alt);
                    }
                }
            }
        }

        return $this->susunJalur($sebelumnya, $stopIdTujuan);
    }

    private function bangunGrafNavigasi()
    {
        $graf = [];

        // Ambil semua halte dan koordinatnya untuk perhitungan bobot jarak
        $semuaHalte = DB::table('tb_stops')->select('stop_id', 'stop_lat', 'stop_lon')->get();
        $koordinat = $semuaHalte->pluck('stop_lat', 'stop_id')->mapWithKeys(function ($lat, $id) use ($semuaHalte) {
            $lon = $semuaHalte->where('stop_id', $id)->first()->stop_lon;
            return [$id => ['lat' => $lat, 'lon' => $lon]];
        });

        // Query untuk mendapatkan pasangan halte yang berurutan dalam satu trip
        $koneksiHalte = DB::table('tb_stop_times as st1')
            ->join('tb_stop_times as st2', function ($join) {
                $join->on('st1.trip_id', '=', 'st2.trip_id')
                    ->on(DB::raw('st1.stop_sequence + 1'), '=', 'st2.stop_sequence');
            })
            ->select('st1.stop_id as awal', 'st2.stop_id as tujuan')
            ->distinct()
            ->get();

        foreach ($koneksiHalte as $kon) {
            if (!isset($koordinat[$kon->awal]) || !isset($koordinat[$kon->tujuan])) continue;

            // Hitung bobot (jarak antar halte dalam meter) [cite: 181]
            $bobot = $this->hitungJarak(
                $koordinat[$kon->awal]['lat'],
                $koordinat[$kon->awal]['lon'],
                $koordinat[$kon->tujuan]['lat'],
                $koordinat[$kon->tujuan]['lon']
            );

            $graf[$kon->awal][] = [
                'id' => $kon->tujuan,
                'bobot' => $bobot
            ];
        }

        return $graf;
    }

    private function susunJalur($sebelumnya, $tujuan)
    {
        $jalur = [];
        $u = $tujuan;
        while ($u !== null) {
            array_unshift($jalur, $u);
            $u = $sebelumnya[$u];
        }
        return $jalur;
    }
}
