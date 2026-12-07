<?php

namespace App\Console\Commands;

use App\Models\Asset;
use App\Support\ViroFabContent;
use Illuminate\Console\Command;

/** Imports the Jia Curated 2026 booth photos (Google Drive) and builds the ViroFab page with them. */
class ImportViroFab extends Command
{
    protected $signature = 'viro:import-virofab {--if-empty : Skip the download when ViroFab photos were already imported}';
    protected $description = 'Import ViroFab (TenuNYamaN, Jia Curated 2026) photos and refresh the ViroFab page';

    public function handle(): int
    {
        $have = Asset::where('folder', ViroFabContent::FOLDER)->count();
        if (! $this->option('if-empty') || $have < count(ViroFabContent::PHOTOS)) {
            $n = ViroFabContent::photos(fn ($m) => $this->line($m));
            $this->info("{$n} photos imported into Media → Library → ViroFab.");
        }
        ViroFabContent::apply(); // blocks + covers now that the photos exist
        return self::SUCCESS;
    }
}
