<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collections', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->json('name');
            $t->json('tagline')->nullable();
            $t->json('description')->nullable();
            $t->json('summary')->nullable();
            $t->boolean('is_featured')->default(true);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('collection_id')->nullable()->constrained()->nullOnDelete();
            $t->string('slug')->unique();
            $t->json('name');
            $t->string('sku')->nullable()->unique();
            $t->json('tagline')->nullable();
            $t->json('description')->nullable();   // rich text
            $t->json('details')->nullable();       // [{label, value}] per locale
            $t->json('care')->nullable();
            $t->json('summary')->nullable();       // GEO entity summary
            $t->json('colours')->nullable();       // [{name, hex}]
            $t->unsignedBigInteger('price');       // IDR, whole rupiah
            $t->unsignedBigInteger('compare_at_price')->nullable();
            $t->unsignedInteger('stock')->default(0);
            $t->boolean('track_stock')->default(true);
            $t->unsignedInteger('weight_grams')->default(500);
            $t->string('badge')->nullable();       // new | bestseller | limited
            $t->string('marketplace_url')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('number')->unique();
            $t->string('status')->default('pending')->index();          // pending | paid | processing | shipped | completed | cancelled
            $t->string('payment_status')->default('unpaid')->index();   // unpaid | paid | refunded | failed
            $t->string('payment_method')->default('bank_transfer');     // bank_transfer | whatsapp | midtrans
            $t->string('payment_reference')->nullable();
            $t->string('customer_name');
            $t->string('customer_email');
            $t->string('customer_phone');
            $t->string('address');
            $t->string('city');
            $t->string('province')->nullable();
            $t->string('postal_code', 12)->nullable();
            $t->string('country', 2)->default('ID');
            $t->string('shipping_zone')->nullable();
            $t->text('notes')->nullable();
            $t->unsignedBigInteger('subtotal');
            $t->unsignedBigInteger('shipping')->default(0);
            $t->unsignedBigInteger('discount')->default(0);
            $t->unsignedBigInteger('total');
            $t->string('currency', 3)->default('IDR');
            $t->string('locale', 5)->default('en');
            $t->string('tracking_number')->nullable();
            $t->string('courier')->nullable();
            $t->text('admin_notes')->nullable();
            $t->string('token', 40)->unique();   // public link to the order page
            $t->timestamp('paid_at')->nullable();
            $t->timestamp('shipped_at')->nullable();
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('sku')->nullable();
            $t->string('colour')->nullable();
            $t->unsignedBigInteger('price');
            $t->unsignedInteger('quantity');
            $t->unsignedBigInteger('total');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['order_items', 'orders', 'products', 'collections'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
