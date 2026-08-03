<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use App\Models\APBDesa;
use App\Models\RealisasiAPB;
use App\Models\RPJMDES;
use App\Models\RKPD;
use App\Models\Transparansi;
use App\Models\ProgramMasukDesa;
use App\Models\Pembagunan;

class ClearPublikasiCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:clear-publikasi';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear all publikasi cache';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $models = [
            APBDesa::class,
            RealisasiAPB::class,
            RPJMDES::class,
            RKPD::class,
            Transparansi::class,
            ProgramMasukDesa::class,
            Pembagunan::class,
        ];

        foreach ($models as $model) {
            $model::clearAllCache();
            $this->info("Cleared cache for " . class_basename($model));
        }

        // Clear stats cache
        Cache::forget('publikasi_stats');
        $this->info("Cleared publikasi stats cache");

        $this->info('All publikasi cache cleared successfully!');
        
        return Command::SUCCESS;
    }
}
