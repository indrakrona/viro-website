<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('group')->default('general')->index();
            $t->string('key')->unique();
            $t->json('value')->nullable();
            $t->timestamps();
        });

        Schema::create('brands', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('name');
            $t->string('kind')->default('portfolio'); // master | portfolio | experience
            $t->json('tagline')->nullable();
            $t->json('role_line')->nullable();       // "We make the materials."
            $t->json('intro')->nullable();
            $t->json('body')->nullable();
            $t->json('summary')->nullable();          // GEO entity summary
            $t->json('facts')->nullable();            // [{label,value}] translatable via locale keys
            $t->json('pillars')->nullable();          // [{title,text}]
            $t->json('audience')->nullable();
            $t->string('color_primary', 9)->nullable();
            $t->string('color_secondary', 9)->nullable();
            $t->string('color_accent', 9)->nullable();
            $t->string('color_ground', 9)->nullable();
            $t->string('heading_font')->nullable();
            $t->string('website_url')->nullable();
            $t->json('social')->nullable();
            $t->string('video_url')->nullable();
            $t->json('blocks')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('product_categories', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->json('name');
            $t->json('description')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('product_category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('slug')->unique();
            $t->string('name');
            $t->string('sku')->nullable();
            $t->json('tagline')->nullable();
            $t->json('excerpt')->nullable();
            $t->json('body')->nullable();
            $t->json('summary')->nullable();
            $t->json('specs')->nullable();          // [{label:{en,id}, value}]
            $t->json('features')->nullable();       // [{title:{}, text:{}}]
            $t->json('applications')->nullable();   // translatable list
            $t->json('finishes')->nullable();       // [{name, hex}]
            $t->string('video_url')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('projects', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->json('title');
            $t->string('client')->nullable();
            $t->string('location')->nullable();
            $t->string('country')->nullable();
            $t->string('region')->nullable();
            $t->unsignedSmallInteger('year')->nullable();
            $t->string('sector')->nullable();       // hospitality, theme-park, retail, public, residential, exhibition
            $t->json('excerpt')->nullable();
            $t->json('body')->nullable();
            $t->json('summary')->nullable();
            $t->json('facts')->nullable();
            $t->string('architect')->nullable();
            $t->string('photo_credit')->nullable();
            $t->string('video_url')->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_published')->default(true);
            $t->timestamp('published_at')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('brand_project', function (Blueprint $t) {
            $t->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->primary(['brand_id', 'project_id']);
        });

        Schema::create('product_project', function (Blueprint $t) {
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->primary(['product_id', 'project_id']);
        });

        Schema::create('venues', function (Blueprint $t) {
            $t->id();
            $t->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $t->string('slug')->unique();
            $t->string('name');
            $t->string('kind')->nullable();          // pavilion, avenue, space, vending
            $t->json('tagline')->nullable();
            $t->json('excerpt')->nullable();
            $t->json('body')->nullable();
            $t->json('summary')->nullable();
            $t->string('address')->nullable();
            $t->string('city')->nullable();
            $t->string('country')->nullable();
            $t->json('opening_hours')->nullable();
            $t->string('phone')->nullable();
            $t->string('email')->nullable();
            $t->string('map_url')->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->string('status')->default('open');   // open | coming_soon | temporary
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('parent_id')->nullable()->constrained('pages')->nullOnDelete();
            $t->string('slug')->unique();
            $t->json('title');
            $t->string('template')->default('default');
            $t->json('intro')->nullable();
            $t->json('blocks')->nullable();
            $t->json('summary')->nullable();
            $t->boolean('is_published')->default(true);
            $t->timestamp('published_at')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('post_categories', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->json('name');
            $t->timestamps();
        });

        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('post_category_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('slug')->unique();
            $t->json('title');
            $t->json('excerpt')->nullable();
            $t->json('body')->nullable();
            $t->json('summary')->nullable();
            $t->json('tags')->nullable();
            $t->unsignedSmallInteger('reading_minutes')->nullable();
            $t->string('status')->default('draft');  // draft | scheduled | published
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });

        Schema::create('faqs', function (Blueprint $t) {
            $t->id();
            $t->string('group')->default('general')->index();
            $t->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $t->json('question');
            $t->json('answer');
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('menus', function (Blueprint $t) {
            $t->id();
            $t->string('location')->unique();  // header, footer, footer_legal
            $t->string('name');
            $t->json('items')->nullable();
            $t->timestamps();
        });

        Schema::create('assets', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('folder')->default('General')->index();
            $t->json('alt')->nullable();
            $t->json('caption')->nullable();
            $t->string('credit')->nullable();
            $t->json('tags')->nullable();
            $t->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $t) {
            $t->id();
            $t->string('type')->default('contact')->index(); // contact | sample | project | partnership | venue
            $t->string('name');
            $t->string('email');
            $t->string('phone')->nullable();
            $t->string('company')->nullable();
            $t->string('role')->nullable();
            $t->string('country')->nullable();
            $t->string('brand_interest')->nullable();
            $t->json('products')->nullable();
            $t->string('project_stage')->nullable();
            $t->string('timeline')->nullable();
            $t->text('message')->nullable();
            $t->text('address')->nullable();
            $t->string('locale', 5)->default('en');
            $t->string('source_url')->nullable();
            $t->json('utm')->nullable();
            $t->string('ip', 45)->nullable();
            $t->string('user_agent')->nullable();
            $t->string('status')->default('new')->index(); // new | in_progress | won | closed | spam
            $t->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $t->text('notes')->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });

        Schema::create('subscribers', function (Blueprint $t) {
            $t->id();
            $t->string('email')->unique();
            $t->string('locale', 5)->default('en');
            $t->json('interests')->nullable();
            $t->timestamps();
        });

        Schema::create('seo_meta', function (Blueprint $t) {
            $t->id();
            $t->morphs('seoable');
            $t->json('title')->nullable();
            $t->json('description')->nullable();
            $t->json('focus_keyphrase')->nullable();
            $t->json('related_keyphrases')->nullable();
            $t->json('og_title')->nullable();
            $t->json('og_description')->nullable();
            $t->string('canonical_url')->nullable();
            $t->boolean('noindex')->default(false);
            $t->boolean('nofollow')->default(false);
            $t->string('schema_type')->nullable();
            $t->json('schema_override')->nullable();
            $t->boolean('is_cornerstone')->default(false);
            $t->json('breadcrumb_title')->nullable();
            $t->json('scores')->nullable(); // cached {en:{seo,readability}, id:{...}}
            $t->timestamps();
        });

        Schema::create('redirects', function (Blueprint $t) {
            $t->id();
            $t->string('from_path')->unique();
            $t->string('to_url');
            $t->unsignedSmallInteger('status_code')->default(301);
            $t->boolean('is_regex')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('hits')->default(0);
            $t->timestamp('last_hit_at')->nullable();
            $t->string('note')->nullable();
            $t->timestamps();
        });

        Schema::create('not_found_logs', function (Blueprint $t) {
            $t->id();
            $t->string('path')->unique();
            $t->string('referer')->nullable();
            $t->unsignedInteger('hits')->default(1);
            $t->boolean('is_resolved')->default(false);
            $t->timestamp('last_seen_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['not_found_logs', 'redirects', 'seo_meta', 'subscribers', 'inquiries', 'assets', 'menus', 'faqs', 'posts', 'post_categories', 'pages', 'venues', 'product_project', 'brand_project', 'projects', 'products', 'product_categories', 'brands', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
