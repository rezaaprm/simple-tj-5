<?php
// app/Console/Commands/CacheGtfsData.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\GtfsCacheService;

class CacheGtfsData extends Command
{
    protected $signature = 'gtfs:cache';
    protected $description = 'Cache data GTFS (tanpa sampling)';

    public function handle(GtfsCacheService $gtfsCache)
    {
        $this->info('🚀 Mulai caching data GTFS...');

        $gtfsCache->clearCache();
        $start = microtime(true);

        $data = $gtfsCache->getRoutesWithStopsAndShapes();

        $time = round(microtime(true) - $start, 2);

        $totalTitik = 0;
        foreach ($data as $r) {
            $totalTitik += count($r['shape']);
        }

        $this->info("✅ Selesai! " . count($data) . " rute");
        $this->info("📊 Total titik shape: " . number_format($totalTitik));
        $this->info("⏱️  Waktu: {$time} detik");
        $this->info("");
        $this->warn("⚠️  TANPA SAMPLING - Garis akan sangat detail!");
        $this->warn("⚠️  Performa mungkin lebih lambat, tapi akurat seperti Projek 3");
    }
}
