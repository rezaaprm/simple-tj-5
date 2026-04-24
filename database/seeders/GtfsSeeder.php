<?php
// database/seeders/GtfsSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use Illuminate\Support\Facades\Cache;

class GtfsSeeder extends Seeder
{
    public function run()
    {
        DB::connection()->disableQueryLog();

        $this->command->info('Mulai import data GTFS...');

        $this->importRute();
        $this->importHalte();
        $this->importTrips();        // PENTING: trip_id, route_id, shape_id, direction_id
        $this->importStopTimes();     // PENTING: urutan halte per trip
        $this->importShapes();

        $this->command->info('Import selesai!');

        // Clear cache
        Cache::forget('routes_complete_v2');
    }

    private function importRute()
    {
        $this->command->info('Import tb_routes...');
        $path = public_path('gtfs/transjakarta/routes.txt');
        if (!file_exists($path)) return;

        $csv = Reader::createFromPath($path, 'r');
        $csv->setHeaderOffset(0);

        $data = [];
        foreach ($csv as $index => $record) {
            $data[] = [
                'route_id' => $record['route_id'],
                'route_short_name' => $record['route_short_name'],
                'route_long_name' => $record['route_long_name'],
                'route_color' => $record['route_color'] ? '#' . $record['route_color'] : '#3498db',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($index % 100 == 0) {
                DB::table('tb_routes')->insertOrIgnore($data);
                $data = [];
            }
        }
        if (!empty($data)) DB::table('tb_routes')->insertOrIgnore($data);
    }

    private function importHalte()
    {
        $this->command->info('Import tb_stops...');
        $path = public_path('gtfs/transjakarta/stops.txt');
        if (!file_exists($path)) return;

        $csv = Reader::createFromPath($path, 'r');
        $csv->setHeaderOffset(0);

        $data = [];
        foreach ($csv as $index => $record) {
            $data[] = [
                'stop_id' => $record['stop_id'],
                'stop_name' => $record['stop_name'],
                'stop_lat' => $record['stop_lat'],
                'stop_lon' => $record['stop_lon'],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($index % 500 == 0) {
                DB::table('tb_stops')->insertOrIgnore($data);
                $data = [];
            }
        }
        if (!empty($data)) DB::table('tb_stops')->insertOrIgnore($data);
    }

    private function importTrips()
    {
        $this->command->info('Import tb_trips...');
        $path = public_path('gtfs/transjakarta/trips.txt');
        if (!file_exists($path)) return;

        $csv = Reader::createFromPath($path, 'r');
        $csv->setHeaderOffset(0);

        $data = [];
        foreach ($csv as $index => $record) {
            $data[] = [
                'trip_id' => $record['trip_id'],
                'route_id' => $record['route_id'],
                'service_id' => $record['service_id'] ?? '',
                'trip_headsign' => $record['trip_headsign'] ?? '',
                'direction_id' => $record['direction_id'] ?? 0, // PENTING!
                'shape_id' => $record['shape_id'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($index % 100 == 0) {
                DB::table('tb_trips')->insertOrIgnore($data);
                $data = [];
            }
        }
        if (!empty($data)) DB::table('tb_trips')->insertOrIgnore($data);
    }

    private function importStopTimes()
    {
        $this->command->info('Import tb_stop_times...');
        $path = public_path('gtfs/transjakarta/stop_times.txt');
        if (!file_exists($path)) return;

        $csv = Reader::createFromPath($path, 'r');
        $csv->setHeaderOffset(0);

        $data = [];
        foreach ($csv as $index => $record) {
            $data[] = [
                'trip_id' => $record['trip_id'],
                'stop_id' => $record['stop_id'],
                'stop_sequence' => $record['stop_sequence'],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($index % 2000 == 0) {
                DB::table('tb_stop_times')->insertOrIgnore($data);
                $data = [];
                $this->command->info("  ... sudah {$index} baris");
            }
        }
        if (!empty($data)) DB::table('tb_stop_times')->insertOrIgnore($data);
    }

    private function importShapes()
    {
        $this->command->info('Import tb_shapes...');
        $path = public_path('gtfs/transjakarta/shapes.txt');
        if (!file_exists($path)) return;

        $csv = Reader::createFromPath($path, 'r');
        $csv->setHeaderOffset(0);

        $data = [];
        foreach ($csv as $index => $record) {
            $data[] = [
                'shape_id' => $record['shape_id'],
                'shape_pt_lat' => $record['shape_pt_lat'],
                'shape_pt_lon' => $record['shape_pt_lon'],
                'shape_pt_sequence' => $record['shape_pt_sequence'],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($index % 1000 == 0) {
                DB::table('tb_shapes')->insertOrIgnore($data);
                $data = [];
                $this->command->info("  ... sudah {$index} baris");
            }
        }
        if (!empty($data)) DB::table('tb_shapes')->insertOrIgnore($data);
    }
}
