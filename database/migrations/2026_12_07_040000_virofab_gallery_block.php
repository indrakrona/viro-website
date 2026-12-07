<?php

use App\Support\ViroFabContent;
use Illuminate\Database\Migrations\Migration;

/** ViroFab page: photo story moves into a gallery block after the TenuNYamaN section. */
return new class extends Migration
{
    public function up(): void
    {
        ViroFabContent::apply();
    }

    public function down(): void {}
};
