<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('brands', function (Blueprint $t) {
            $t->string('shop_url')->nullable()->after('website_url');
            $t->json('cta_heading')->nullable();
            $t->json('cta_text')->nullable();
            $t->json('cta_label')->nullable();
            $t->string('cta_url')->nullable();
            $t->json('cta2_label')->nullable();
            $t->string('cta2_url')->nullable();
            $t->json('products_heading')->nullable();
        });
        Schema::table('products', function (Blueprint $t) {
            $t->string('shop_url')->nullable()->after('video_url');
        });
        // Existing installs: bring ViroLiving in line with viroliving.com (no-op on an empty DB; the seeder calls it too)
        \App\Support\ViroLivingContent::apply();
    }

    public function down(): void
    {
        Schema::table('brands', fn (Blueprint $t) => $t->dropColumn(['shop_url', 'cta_heading', 'cta_text', 'cta_label', 'cta_url', 'cta2_label', 'cta2_url', 'products_heading']));
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn('shop_url'));
    }
};
