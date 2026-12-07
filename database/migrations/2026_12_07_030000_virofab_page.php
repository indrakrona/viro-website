<?php

use App\Support\ViroFabContent;
use Illuminate\Database\Migrations\Migration;

/** ViroFab page: luxury prefab building system copy, product lines, FAQs and the TenuNYamaN project. */
return new class extends Migration
{
    public function up(): void
    {
        ViroFabContent::apply();
    }

    public function down(): void {}
};
