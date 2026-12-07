<?php

namespace App\Support;

use App\Models\Asset;
use App\Models\Brand;
use App\Models\Faq;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;
use Illuminate\Support\Facades\Schema;

/**
 * ViroFab = Viro's luxury prefab (modular) building system, launched at ARCH:ID 2026 with the TenuNYamaN
 * pilot (a Virocroft bungalow designed with Grain & Green) and shown again at Jia Curated 2026, Sanur, Bali.
 * Sources: @viro.fab, investortrust.id (13 Aug 2026), indonesiadesign.com (Apr 2026), kontan.co.id, medcom.id.
 *
 * apply()  — copy, product lines, FAQs, the TenuNYamaN project and page blocks. Idempotent; runs on every deploy.
 * photos() — imports the Jia Curated 2026 booth photos (Google Drive, Krona documentation) into Media → "ViroFab".
 */
class ViroFabContent
{
    public const WHATSAPP = 'https://wa.me/628118176332';

    public const FOLDER = 'ViroFab';

    /** Google Drive file ids from "Event / Photo / Day 1 / Booth" (Jia Curated 2026), with alt text. */
    public const PHOTOS = [
        'night-canopy' => ['10GO727xFfU09tFoZBFNyrFtGezHH57p4', 'DSC00345', 'TenuNYamaN by ViroFab at night, woven canopy lit at Jia Curated 2026', 'TenuNYamaN karya ViroFab di malam hari, kanopi anyaman menyala di Jia Curated 2026'],
        'day-exterior' => ['1t6iZUZ4Ugw0NWyyRtvu7qZpz3saE6UJe', 'DSC00004', 'TenuNYamaN, a ViroFab Virocroft bungalow with woven canopy, Pengembak Beach, Sanur', 'TenuNYamaN, bungalow Virocroft ViroFab dengan kanopi anyaman, Pantai Pengembak, Sanur'],
        'night-arrival' => ['11aKDkUI_rWrLjE1A2NM7txbE2XwcM5ze', 'DSC00364', 'Guests arriving at TenuNYamaN in the evening', 'Tamu tiba di TenuNYamaN pada malam hari'],
        'pantry' => ['1T1tax8DNwGgmZ1VA6KUM-WpaDYu9X1FI', 'DSC00038', 'Living area and pantry inside TenuNYamaN', 'Ruang keluarga dan pantry di dalam TenuNYamaN'],
        'bedroom' => ['19DYBikgwh-yQS73VrD_5elGpPGkpZ7Kd', 'DSC00213', 'Bedroom with woven feature wall, TenuNYamaN', 'Kamar tidur dengan dinding anyaman, TenuNYamaN'],
        'canopy-window' => ['1NHoQxj3Vb2NDjWRBuLUcLSvKckoLwC7L', 'DSC00361', 'Woven canopy wrapping the upper floor at night', 'Kanopi anyaman membungkus lantai atas di malam hari'],
        'deck' => ['1VcS6eVB4_b2pbDCb1IpPWtQpswikmfi6', 'DSC00011', 'Outdoor deck and lounge under the thatched roof', 'Dek dan lounge luar ruang di bawah atap ilalang'],
        'canopy-tall' => ['1VKJmRYkVfN2KohA1Ao_xqKsRHE-YlOUQ', 'DSC00366', 'The sculptural woven canopy, lit from below', 'Kanopi anyaman berbentuk patung, disinari dari bawah'],
        'coffee-bar' => ['13yR4SuXw8YiRc0Cc4FsI_F9yU99oma3Z', 'DSC00042', 'Built-in coffee and wine station, factory-finished joinery', 'Stasiun kopi dan wine tanam, joinery selesai di pabrik'],
        'canopy-detail' => ['1-GPeJYRQigUKAVsfbh9mQ_dVpAQnJm1S', 'DSC00098', 'Close-up of the woven canopy meeting the thatch', 'Detail kanopi anyaman bertemu atap ilalang'],
        'night-lounge' => ['1HPoNVTVDIBSAE8nFNwUb2QmgMGYSjcmR', 'DSC00362', 'Evening lounge at TenuNYamaN during Jia Curated 2026', 'Lounge malam di TenuNYamaN saat Jia Curated 2026'],
        'woven-wall' => ['1VSJiKQwb_OynU28UgejEe08K9muZHNSK', 'DSC00217', 'Woven wall art detail in the bedroom', 'Detail seni dinding anyaman di kamar tidur'],
        'canopy-sky' => ['1RE3klroKpSzBMcVQAHquMzdJkvaVZa_i', 'DSC00350', 'Woven canopy against the night sky', 'Kanopi anyaman berlatar langit malam'],
        'bar' => ['1V8pfRhwXkhR7ZocPZjmt4xneJDIdZww-', 'DSC00027', 'Pantry joinery with woven ceiling', 'Joinery pantry dengan plafon anyaman'],
        'dining' => ['1KO0WrE5zPaYlF9zB7_HpT1hMSrID4HV0', 'DSC00018', 'Dining table beside the woven canopy', 'Meja makan di samping kanopi anyaman'],
    ];

    protected static function t(string $en, string $id): array
    {
        return ['en' => $en, 'id' => $id];
    }

    /** Asset id of an imported photo, or null when photos have not been imported yet. */
    public static function photo(string $key): ?int
    {
        $id = self::PHOTOS[$key][0] ?? null;
        if (! $id || ! Schema::hasTable('assets')) {
            return null;
        }
        return Asset::where('folder', self::FOLDER)->whereJsonContains('tags', 'gdrive:'.$id)->value('id');
    }

    public static function photos(?callable $log = null): int
    {
        $n = 0;
        foreach (self::PHOTOS as $key => [$driveId, $file, $en, $id]) {
            if (self::photo($key)) {
                continue;
            }
            $a = null;
            foreach (["https://drive.usercontent.google.com/download?id={$driveId}&export=download&confirm=t", "https://drive.google.com/uc?export=download&id={$driveId}"] as $url) {
                try {
                    $a = RemoteAsset::import($url, self::FOLDER, 'ViroFab — '.$en, self::t($en, $id), 'Jia Curated 2026 · Krona', $file.'.jpg', 2560);
                } catch (\Throwable $e) {
                    $log && $log("  ! {$file}: ".$e->getMessage());
                }
                if ($a) {
                    break;
                }
            }
            if ($a) {
                $a->tags = array_values(array_unique(array_merge((array) $a->tags, ['gdrive:'.$driveId, 'TenuNYamaN', 'Jia Curated 2026'])));
                $a->save();
                $n++;
                $log && $log("  + {$file} {$key}");
            } else {
                $log && $log("  ! {$file} could not be downloaded");
            }
        }
        return $n;
    }

    /** Copies an imported photo into a model's media collection (cover / gallery). */
    protected static function attach($model, string $collection, array $keys, bool $clear = true): void
    {
        $paths = [];
        foreach ($keys as $k) {
            $aid = self::photo($k);
            $m = $aid ? Asset::find($aid)?->getFirstMedia('file') : null;
            if ($m && is_file($m->getPath())) {
                $paths[$k] = $m->getPath();
            }
        }
        if (! $paths) {
            return;
        }
        if ($clear) {
            $model->clearMediaCollection($collection);
        }
        foreach ($paths as $k => $p) {
            $model->addMedia($p)->preservingOriginal()
                ->withCustomProperties(['alt' => self::t(self::PHOTOS[$k][2], self::PHOTOS[$k][3])])
                ->toMediaCollection($collection);
        }
    }

    public static function applyMedia(): void
    {
        if (! self::photo('night-canopy')) {
            return;
        }
        $b = Brand::where('slug', 'virofab')->first();
        if ($b && $b->getFirstMedia('cover')?->getCustomProperty('virofab') !== 2) {
            self::attach($b, 'cover', ['night-canopy']);
            $b->getFirstMedia('cover')?->setCustomProperty('virofab', 2)->save();
            $b->clearMediaCollection('gallery'); // the photo story lives in the page blocks (gallery block after TenuNYamaN)
        }
        $covers = ['virofab-virocroft' => 'day-exterior', 'virofab-viroalta' => 'canopy-window', 'virofab-virolux' => 'night-canopy'];
        foreach ($covers as $slug => $key) {
            $p = Product::where('slug', $slug)->first();
            if ($p && ! $p->getFirstMedia('cover')) {
                self::attach($p, 'cover', [$key]);
            }
        }
        if (($p = Product::where('slug', 'virofab-virocroft')->first()) && $p->getMedia('gallery')->isEmpty()) {
            self::attach($p, 'gallery', ['night-canopy', 'pantry', 'bedroom', 'deck', 'coffee-bar', 'canopy-detail'], false);
        }
        $proj = Project::where('slug', 'tenunyaman-jia-curated-2026')->first();
        if ($proj && ! $proj->getFirstMedia('cover')) {
            self::attach($proj, 'cover', ['day-exterior']);
            self::attach($proj, 'gallery', ['night-canopy', 'night-arrival', 'pantry', 'bedroom', 'deck', 'canopy-tall', 'coffee-bar', 'woven-wall', 'night-lounge', 'canopy-detail', 'bar', 'dining'], false);
        }
    }

    public static function apply(): void
    {
        if (! Schema::hasTable('brands') || ! Schema::hasColumn('brands', 'cta_url')) {
            return;
        }
        $b = Brand::where('slug', 'virofab')->first();
        if (! $b) {
            return;
        }
        $t = fn ($en, $id) => self::t($en, $id);

        // Tagline, role line and pillars stay as in the approved brand identity.
        $b->fill([
            'website_url' => 'https://www.viroworld.com/',
            'audience' => $t('Luxury villas · boutique resorts · island developments', 'Vila mewah · resor butik · pengembangan pulau'),
            'intro' => $t(
                'A luxury prefab building system by Viro. Up to 90% of every building is made in our factory, then *assembled on site in days,* not seasons.',
                'Sistem bangunan prefab mewah dari Viro. Hingga 90% setiap bangunan dibuat di pabrik kami, lalu *dirakit di lokasi dalam hitungan hari,* bukan musim.'
            ),
            'body' => $t(
                '<p>ViroFab turns more than 25 years of Viro material expertise into a complete prefabricated building system for the tropics. Panels, walls, joinery and woven elements are engineered and made in a controlled factory, so quality is consistent, budgets are known early and the time on site is short.</p>'
                .'<h2>Prefab, without one-size-fits-all</h2><p>ViroFab works by mass customisation: layout, materials and details change from project to project while the system underneath stays proven. Your architect keeps authorship of the design; Viro acts as development partner and engineering translator, from first sketch to handover.</p>'
                .'<h2>Built for hard-to-reach places</h2><p>Because most of the work happens off site, ViroFab suits locations where conventional building is slow and uncertain: beachfronts, islands and remote destinations such as Labuan Bajo, Sumba and Lombok.</p>'
                .'<h2>Support after handover</h2><p>Every unit comes with a two-year warranty on manufacturing and structure, with extended cover of up to ten years available through a service contract.</p>',
                '<p>ViroFab mengubah lebih dari 25 tahun keahlian material Viro menjadi sistem bangunan prefabrikasi yang lengkap untuk iklim tropis. Panel, dinding, joinery, dan elemen anyaman direkayasa dan dibuat di pabrik yang terkendali, sehingga kualitas konsisten, anggaran diketahui sejak awal, dan waktu di lokasi singkat.</p>'
                .'<h2>Prefab, tanpa satu ukuran untuk semua</h2><p>ViroFab bekerja dengan kustomisasi massal: tata ruang, material, dan detail berubah dari proyek ke proyek, sementara sistem di baliknya tetap teruji. Arsitek Anda tetap memegang desain; Viro berperan sebagai mitra pengembangan dan penerjemah teknik, dari sketsa pertama hingga serah terima.</p>'
                .'<h2>Untuk lokasi yang sulit dijangkau</h2><p>Karena sebagian besar pekerjaan dilakukan di luar lokasi, ViroFab cocok untuk tempat di mana pembangunan konvensional lambat dan tidak pasti: tepi pantai, pulau, dan destinasi terpencil seperti Labuan Bajo, Sumba, dan Lombok.</p>'
                .'<h2>Dukungan setelah serah terima</h2><p>Setiap unit bergaransi dua tahun untuk manufaktur dan struktur, dengan perpanjangan hingga sepuluh tahun melalui kontrak layanan.</p>'
            ),
            'summary' => $t(
                'ViroFab is Viro’s luxury prefabricated building system for tropical hospitality and residences. 70–90% of production is completed in the factory; product lines are Virocroft (bungalows, up to 2 storeys), Viroalta (2-storey villas, 300–500 m²) and Virolux (residences up to 4 storeys, 500 m²+). Launched at ARCH:ID 2026 with the TenuNYamaN pilot and shown at Jia Curated 2026 in Sanur, Bali. Two-year warranty, extendable to ten years.',
                'ViroFab adalah sistem bangunan prefabrikasi mewah dari Viro untuk hospitality dan hunian tropis. 70–90% produksi diselesaikan di pabrik; lini produknya Virocroft (bungalow, hingga 2 lantai), Viroalta (vila 2 lantai, 300–500 m²), dan Virolux (hunian hingga 4 lantai, 500 m²+). Diluncurkan di ARCH:ID 2026 dengan proyek percontohan TenuNYamaN dan ditampilkan di Jia Curated 2026, Sanur, Bali. Garansi dua tahun, dapat diperpanjang hingga sepuluh tahun.'
            ),
            'facts' => [
                'en' => [['label' => 'What', 'value' => 'Luxury prefab building system'], ['label' => 'Made in factory', 'value' => '70–90% of production'], ['label' => 'Product lines', 'value' => 'Virocroft · Viroalta · Virolux'], ['label' => 'For', 'value' => 'Villas, boutique resorts, wellness retreats, island & beachfront projects'], ['label' => 'Warranty', 'value' => '2 years standard, up to 10 years'], ['label' => 'By', 'value' => 'PT Polymindo Permata (Viro), since 1998']],
                'id' => [['label' => 'Apa', 'value' => 'Sistem bangunan prefab mewah'], ['label' => 'Dibuat di pabrik', 'value' => '70–90% produksi'], ['label' => 'Lini produk', 'value' => 'Virocroft · Viroalta · Virolux'], ['label' => 'Untuk', 'value' => 'Vila, resor butik, wellness retreat, proyek pulau & tepi pantai'], ['label' => 'Garansi', 'value' => '2 tahun standar, hingga 10 tahun'], ['label' => 'Oleh', 'value' => 'PT Polymindo Permata (Viro), sejak 1998']],
            ],
            'social' => [
                ['label' => 'Instagram', 'url' => 'https://www.instagram.com/viro.fab/'],
                ['label' => 'WhatsApp', 'url' => self::WHATSAPP],
            ],
            'products_heading' => $t('Three classes, *one system.*', 'Tiga kelas, *satu sistem.*'),
            'cta_heading' => $t('Build with *certainty.*', 'Membangun dengan *kepastian.*'),
            'cta_text' => $t('Tell us about your site and programme. We’ll come back with a ViroFab approach, an early budget and a realistic timeline.', 'Ceritakan lokasi dan program Anda. Kami akan kembali dengan pendekatan ViroFab, anggaran awal, dan jadwal yang realistis.'),
            'cta_label' => $t('Start a ViroFab project', 'Mulai proyek ViroFab'),
            'cta_url' => 'contact?type=project',
            'cta2_label' => $t('Chat on WhatsApp', 'Chat via WhatsApp'),
            'cta2_url' => self::WHATSAPP,
        ]);

        $b->setTranslations('blocks', self::blocks());
        $b->save();

        // Product lines (replace the old "Pavilions & Cabanas" kit)
        Product::where('slug', 'virofab-pavilions')->update(['is_active' => false]);
        $cat = ProductCategory::firstOrCreate(['slug' => 'structures'], ['name' => $t('Prefabricated structures', 'Struktur prafabrikasi')]);
        $lines = [
            ['virofab-virocroft', 'Virocroft', 'Bungalow class', 'Kelas bungalow',
                'Bungalows of around 200 m², up to two storeys. The first ViroFab line, proven by the TenuNYamaN pilot.',
                'Bungalow sekitar 200 m², hingga dua lantai. Lini ViroFab pertama, dibuktikan lewat proyek percontohan TenuNYamaN.',
                [['Class', 'Kelas', 'Bungalow', 'Bungalow'], ['Size', 'Luas', 'around 200 m²', 'sekitar 200 m²'], ['Storeys', 'Lantai', 'Up to 2', 'Hingga 2'], ['Pilot', 'Percontohan', 'TenuNYamaN (ARCH:ID & Jia Curated 2026)', 'TenuNYamaN (ARCH:ID & Jia Curated 2026)'], ['Warranty', 'Garansi', '2 years, extendable to 10', '2 tahun, dapat diperpanjang hingga 10']],
                'Boutique resort keys, beach villas, wellness retreats, guest houses', 'Kamar resor butik, vila pantai, wellness retreat, rumah tamu'],
            ['virofab-viroalta', 'Viroalta', 'Villa class', 'Kelas vila',
                'Two-storey villas of 300–500 m² for private owners and premium hospitality.',
                'Vila dua lantai seluas 300–500 m² untuk pemilik pribadi dan hospitality premium.',
                [['Class', 'Kelas', 'Villa', 'Vila'], ['Size', 'Luas', '300–500 m²', '300–500 m²'], ['Storeys', 'Lantai', '2', '2'], ['Status', 'Status', 'Introduced 2026, Bali', 'Diperkenalkan 2026, Bali'], ['Warranty', 'Garansi', '2 years, extendable to 10', '2 tahun, dapat diperpanjang hingga 10']],
                'Private villas, resort villas, premium residential', 'Vila pribadi, vila resor, hunian premium'],
            ['virofab-virolux', 'Virolux', 'Luxury residence class', 'Kelas hunian mewah',
                'Luxury residences of more than 500 m², up to four storeys.',
                'Hunian mewah lebih dari 500 m², hingga empat lantai.',
                [['Class', 'Kelas', 'Luxury residence', 'Hunian mewah'], ['Size', 'Luas', '500 m² and above', '500 m² ke atas'], ['Storeys', 'Lantai', 'Up to 4', 'Hingga 4'], ['Status', 'Status', 'In development', 'Dalam pengembangan'], ['Warranty', 'Garansi', '2 years, extendable to 10', '2 tahun, dapat diperpanjang hingga 10']],
                'Flagship residences, estates, island developments', 'Hunian unggulan, estate, pengembangan pulau'],
        ];
        foreach ($lines as $i => [$slug, $name, $classEn, $classId, $exEn, $exId, $specs, $appEn, $appId]) {
            $p = Product::firstOrNew(['slug' => $slug]);
            $p->fill([
                'brand_id' => $b->id, 'product_category_id' => $cat->id, 'name' => $name, 'sort' => 20 + $i, 'is_active' => true,
                'tagline' => $t($classEn, $classId),
                'excerpt' => $t($exEn, $exId),
                'body' => $t(
                    "<p>{$exEn}</p><p>Like every ViroFab building, {$name} is engineered and largely made in Viro’s factory, 70–90% of production, then assembled on site. Layout, materials and finishes are customised with your architect.</p>",
                    "<p>{$exId}</p><p>Seperti setiap bangunan ViroFab, {$name} direkayasa dan sebagian besar dibuat di pabrik Viro, 70–90% produksi, lalu dirakit di lokasi. Tata ruang, material, dan finishing disesuaikan bersama arsitek Anda.</p>"
                ),
                'summary' => $t("{$name} is the ".strtolower($classEn)." of ViroFab, Viro’s luxury prefab building system. {$exEn}", "{$name} adalah ".strtolower($classId)." dari ViroFab, sistem bangunan prefab mewah Viro. {$exId}"),
                'applications' => $t($appEn, $appId),
                'specs' => [
                    'en' => array_map(fn ($s) => ['label' => $s[0], 'value' => $s[2]], $specs),
                    'id' => array_map(fn ($s) => ['label' => $s[1], 'value' => $s[3]], $specs),
                ],
            ])->save();
        }

        // FAQs (also feed FAQPage structured data)
        if (Schema::hasTable('faqs')) {
            $faqs = [
                ['What is ViroFab?', 'Apa itu ViroFab?',
                    '<p>ViroFab is a luxury prefabricated building system by Viro (PT Polymindo Permata). Buildings are engineered and largely made in a factory, then assembled on site, for villas, boutique resorts and premium residences in the tropics.</p>',
                    '<p>ViroFab adalah sistem bangunan prefabrikasi mewah dari Viro (PT Polymindo Permata). Bangunan direkayasa dan sebagian besar dibuat di pabrik, lalu dirakit di lokasi, untuk vila, resor butik, dan hunian premium di daerah tropis.</p>'],
                ['How much is built in the factory, and how fast is it on site?', 'Berapa banyak yang dibuat di pabrik, dan seberapa cepat di lokasi?',
                    '<p>70–90% of production is completed in the factory. At Jia Curated 2026, the TenuNYamaN unit was assembled on site in just over a week.</p>',
                    '<p>70–90% produksi diselesaikan di pabrik. Di Jia Curated 2026, unit TenuNYamaN dirakit di lokasi dalam waktu sedikit lebih dari satu minggu.</p>'],
                ['Can we work with our own architect?', 'Bisakah kami bekerja dengan arsitek sendiri?',
                    '<p>Yes. ViroFab uses mass customisation: layout, materials and details are adapted to each project, and the architect keeps authorship. Viro works as development partner and engineering translator.</p>',
                    '<p>Bisa. ViroFab menggunakan kustomisasi massal: tata ruang, material, dan detail disesuaikan untuk setiap proyek, dan arsitek tetap memegang desain. Viro berperan sebagai mitra pengembangan dan penerjemah teknik.</p>'],
                ['Where can ViroFab be built?', 'Di mana ViroFab dapat dibangun?',
                    '<p>Across tropical locations: luxury villas, boutique resorts, wellness retreats, island developments and beachfront hospitality, including remote destinations such as Labuan Bajo, Sumba and Lombok.</p>',
                    '<p>Di berbagai lokasi tropis: vila mewah, resor butik, wellness retreat, pengembangan pulau, dan hospitality tepi pantai, termasuk destinasi terpencil seperti Labuan Bajo, Sumba, dan Lombok.</p>'],
                ['What warranty comes with a ViroFab building?', 'Garansi apa yang didapat bangunan ViroFab?',
                    '<p>A standard two-year warranty covering manufacturing and structure. Extended cover of up to ten years is available through a service contract, with after-sales support.</p>',
                    '<p>Garansi standar dua tahun untuk manufaktur dan struktur. Perpanjangan hingga sepuluh tahun tersedia melalui kontrak layanan, dengan dukungan purnajual.</p>'],
            ];
            Faq::where('brand_id', $b->id)->where('sort', '<', 100)->delete();
            foreach ($faqs as $i => [$qEn, $qId, $aEn, $aId]) {
                Faq::create(['brand_id' => $b->id, 'question' => $t($qEn, $qId), 'answer' => $t($aEn, $aId), 'sort' => $i + 1, 'is_active' => true]);
            }
        }

        // The TenuNYamaN pilot as a project
        if (Schema::hasTable('projects')) {
            $proj = Project::firstOrNew(['slug' => 'tenunyaman-jia-curated-2026']);
            $proj->fill([
                'title' => $t('TenuNYamaN at Jia Curated 2026', 'TenuNYamaN di Jia Curated 2026'),
                'client' => 'ViroFab pilot · design by Grain & Green',
                'location' => 'Pengembak Beach, Sanur, Bali',
                'country' => 'Indonesia',
                'year' => 2026,
                'sector' => 'exhibition',
                'excerpt' => $t(
                    'The first ViroFab building, a Virocroft bungalow with a sculptural woven canopy, assembled on the beach in Sanur for Jia Curated 2026.',
                    'Bangunan ViroFab pertama, bungalow Virocroft dengan kanopi anyaman berbentuk patung, dirakit di pantai Sanur untuk Jia Curated 2026.'
                ),
                'body' => $t(
                    '<p>TenuNYamaN is the pilot of ViroFab and the first unit of its Virocroft line: a bungalow of around 200 m² designed for up to two storeys, with a bedroom and en-suite bathroom, an inner courtyard for light and air, and a living area that opens to a pantry and an outdoor deck. It was designed with Jakarta studio Grain & Green (principal Jeffrey Budiman, architect in charge Fei Effendy).</p>'
                    .'<h2>From ARCH:ID to the beach</h2><p>TenuNYamaN was launched at ARCH:ID 2026 at ICE BSD City (23–26 April 2026), then rebuilt for Jia Curated 2026 at Pengembak Beach, Sanur (13–17 August 2026), where the festival’s theme was Nature Weave. Its panels, walls and woven elements were made in the factory; assembly on site took just over a week.</p>'
                    .'<h2>Made with partners</h2><p>The interior and services were completed with partners including Häfele, Kohler, Aica, Indospace, Tritunggal Prima, Hubu and Otazen.</p>',
                    '<p>TenuNYamaN adalah proyek percontohan ViroFab dan unit pertama lini Virocroft: bungalow sekitar 200 m² yang dirancang hingga dua lantai, dengan kamar tidur dan kamar mandi dalam, inner courtyard untuk cahaya dan udara, serta ruang keluarga yang terhubung ke pantry dan dek luar. Dirancang bersama studio Jakarta Grain & Green (prinsipal Jeffrey Budiman, arsitek penanggung jawab Fei Effendy).</p>'
                    .'<h2>Dari ARCH:ID ke tepi pantai</h2><p>TenuNYamaN diluncurkan di ARCH:ID 2026 di ICE BSD City (23–26 April 2026), lalu dibangun kembali untuk Jia Curated 2026 di Pantai Pengembak, Sanur (13–17 Agustus 2026) dengan tema festival Nature Weave. Panel, dinding, dan elemen anyamannya dibuat di pabrik; perakitan di lokasi memakan waktu sedikit lebih dari satu minggu.</p>'
                    .'<h2>Bersama para mitra</h2><p>Interior dan utilitasnya diselesaikan bersama mitra antara lain Häfele, Kohler, Aica, Indospace, Tritunggal Prima, Hubu, dan Otazen.</p>'
                ),
                'summary' => $t(
                    'TenuNYamaN (2026) is the ViroFab pilot: a Virocroft prefab bungalow designed with Grain & Green, launched at ARCH:ID 2026 and assembled at Jia Curated 2026, Pengembak Beach, Sanur, Bali, in just over a week.',
                    'TenuNYamaN (2026) adalah proyek percontohan ViroFab: bungalow prefab Virocroft yang dirancang bersama Grain & Green, diluncurkan di ARCH:ID 2026 dan dirakit di Jia Curated 2026, Pantai Pengembak, Sanur, Bali, dalam sedikit lebih dari satu minggu.'
                ),
                'facts' => [
                    'en' => [['label' => 'System', 'value' => 'ViroFab · Virocroft'], ['label' => 'Size', 'value' => 'around 200 m², up to 2 storeys'], ['label' => 'Design', 'value' => 'Grain & Green'], ['label' => 'On-site assembly', 'value' => 'Just over a week'], ['label' => 'Shown at', 'value' => 'ARCH:ID 2026 · Jia Curated 2026']],
                    'id' => [['label' => 'Sistem', 'value' => 'ViroFab · Virocroft'], ['label' => 'Luas', 'value' => 'sekitar 200 m², hingga 2 lantai'], ['label' => 'Desain', 'value' => 'Grain & Green'], ['label' => 'Perakitan di lokasi', 'value' => 'Sedikit lebih dari satu minggu'], ['label' => 'Ditampilkan di', 'value' => 'ARCH:ID 2026 · Jia Curated 2026']],
                ],
                'lat' => -8.7036, 'lng' => 115.2627,
                'is_published' => true, 'published_at' => $proj->published_at ?? now(), 'sort' => $proj->sort ?? 0,
            ]);
            if (! $proj->exists) {
                $proj->is_featured = false;
            }
            $proj->save();
            $proj->brands()->syncWithoutDetaching([$b->id]);
            if ($vc = Product::where('slug', 'virofab-virocroft')->first()) {
                $proj->products()->syncWithoutDetaching([$vc->id]);
            }
        }

        self::applyMedia();
    }

    /** Page blocks shown after the brand body (EN / ID). */
    public static function blocks(): array
    {
        $proj = 'projects/tenunyaman-jia-curated-2026';
        $build = fn (string $l) => [
            ['type' => 'stats', 'data' => [
                'theme' => 'dark',
                'eyebrow' => $l === 'id' ? 'Dalam angka' : 'By the numbers',
                'heading' => $l === 'id' ? 'Lebih banyak di pabrik, *lebih sedikit kejutan.*' : 'More in the factory, *fewer surprises.*',
                'text' => $l === 'id' ? 'Memindahkan pekerjaan ke lingkungan terkendali membuat kualitas, biaya, dan waktu dapat direncanakan sejak awal.' : 'Moving the work into a controlled environment makes quality, cost and time something you can plan from day one.',
                'items' => [
                    ['value' => 90, 'suffix' => '%', 'label' => $l === 'id' ? 'Hingga 90% produksi selesai di pabrik (70–90%)' : 'Up to 90% of production finished in the factory (70–90%)'],
                    ['value' => 200, 'suffix' => 'm²', 'label' => $l === 'id' ? 'Bungalow Virocroft TenuNYamaN, dirakit di Sanur dalam sedikit lebih dari seminggu' : 'Virocroft bungalow TenuNYamaN, assembled in Sanur in just over a week'],
                    ['value' => 10, 'suffix' => $l === 'id' ? ' thn' : ' yrs', 'label' => $l === 'id' ? 'Garansi diperpanjang hingga 10 tahun (2 tahun standar)' : 'Extended warranty of up to 10 years (2 years standard)'],
                    ['value' => 1998, 'label' => $l === 'id' ? 'Keahlian material Viro sejak' : 'Viro material expertise since'],
                ],
            ]],
            ['type' => 'pillars', 'data' => [
                'eyebrow' => $l === 'id' ? 'Enam kualitas inti' : 'Six core qualities',
                'heading' => $l === 'id' ? 'Apa yang membuat prefab *terasa mewah.*' : 'What makes prefab *feel like luxury.*',
                'items' => $l === 'id' ? [
                    ['title' => 'Tahan tropis', 'text' => 'Dibangun untuk matahari, garam, hujan, dan kelembapan, dengan material Viro yang teruji.'],
                    ['title' => 'Minim perawatan', 'text' => 'Detail dan material yang dipilih agar perawatan jangka panjang lebih ringan.'],
                    ['title' => 'Anggaran terukur', 'text' => 'Perencanaan biaya di tahap awal, karena produksi direncanakan di pabrik.'],
                    ['title' => 'Ruang yang lentur', 'text' => 'Tata ruang yang mengalir antara privat dan sosial, dalam dan luar.'],
                    ['title' => 'Jadwal presisi', 'text' => 'Fabrikasi berjalan sejajar dengan pekerjaan lokasi; perakitan dalam hitungan hari.'],
                    ['title' => 'Desain yang disesuaikan', 'text' => 'Kustomisasi massal: tata ruang, material, dan detail mengikuti visi Anda.'],
                ] : [
                    ['title' => 'Tropical durability', 'text' => 'Built for sun, salt, rain and humidity, with proven Viro materials.'],
                    ['title' => 'Less maintenance', 'text' => 'Details and materials chosen to keep long-term upkeep light.'],
                    ['title' => 'Calculated budget', 'text' => 'Cost planning at an early stage, because production is planned in the factory.'],
                    ['title' => 'Spatial fluidity', 'text' => 'Layouts that flow between private and social, inside and out.'],
                    ['title' => 'Precise timeline', 'text' => 'Fabrication runs alongside site work; assembly takes days.'],
                    ['title' => 'Customisable design', 'text' => 'Mass customisation: layout, materials and details follow your vision.'],
                ],
            ]],
            ['type' => 'image_text', 'data' => [
                'theme' => 'cream',
                'image' => self::photo('day-exterior'),
                'image_alt' => $l === 'id' ? self::PHOTOS['day-exterior'][3] : self::PHOTOS['day-exterior'][2],
                'eyebrow' => 'TenuNYamaN · Jia Curated 2026',
                'heading' => $l === 'id' ? 'Dirakit di pantai, *dalam seminggu lebih sedikit.*' : 'Assembled on the beach in *just over a week.*',
                'body' => $l === 'id'
                    ? '<p>TenuNYamaN adalah bangunan ViroFab pertama: bungalow Virocroft sekitar 200 m² yang dirancang bersama Grain & Green, dengan kanopi anyaman yang membungkus lantai atasnya.</p><p>Setelah diluncurkan di ARCH:ID 2026, unit ini dibangun kembali untuk Jia Curated 2026 di Pantai Pengembak, Sanur, 13–17 Agustus, dengan tema Nature Weave. Panel, dinding, dan elemen anyaman tiba dari pabrik; perakitannya selesai dalam sedikit lebih dari satu minggu.</p>'
                    : '<p>TenuNYamaN is the first ViroFab building: a Virocroft bungalow of around 200 m² designed with Grain & Green, wrapped by a woven canopy around its upper floor.</p><p>After its launch at ARCH:ID 2026, the unit was rebuilt for Jia Curated 2026 at Pengembak Beach, Sanur, 13–17 August, under the theme Nature Weave. Panels, walls and woven elements arrived from the factory; assembly was done in just over a week.</p>',
                'cta_label' => $l === 'id' ? 'Lihat proyeknya' : 'See the project',
                'cta_url' => $proj,
            ]],
            ['type' => 'gallery', 'data' => [
                'eyebrow' => $l === 'id' ? 'Di dalam TenuNYamaN' : 'Inside TenuNYamaN',
                'heading' => $l === 'id' ? 'Siang dan malam di *Pantai Pengembak.*' : 'Day and night on *Pengembak Beach.*',
                'images' => array_values(array_filter(array_map(fn ($k) => self::photo($k), ['night-arrival', 'pantry', 'bedroom', 'canopy-window', 'deck', 'coffee-bar', 'canopy-tall', 'woven-wall', 'night-lounge']))),
            ]],
            ['type' => 'timeline', 'data' => [
                'eyebrow' => $l === 'id' ? 'Cara kerjanya' : 'How it comes together',
                'heading' => $l === 'id' ? 'Dari sketsa ke serah terima, *dalam satu sistem.*' : 'From sketch to handover, *in one system.*',
                'items' => $l === 'id' ? [
                    ['year' => '01', 'title' => 'Desain', 'text' => 'Arsitek Anda merancang; kami menyesuaikannya dengan sistem ViroFab dan memberi anggaran awal.'],
                    ['year' => '02', 'title' => 'Rekayasa', 'text' => 'Struktur, panel, utilitas, dan detail anyaman direkayasa dan diperiksa sebelum produksi.'],
                    ['year' => '03', 'title' => 'Fabrikasi', 'text' => '70–90% bangunan dibuat di pabrik, sementara lokasi disiapkan secara paralel.'],
                    ['year' => '04', 'title' => 'Pengiriman & perakitan', 'text' => 'Elemen tiba siap pasang dan dirakit di lokasi dalam hitungan hari.'],
                    ['year' => '05', 'title' => 'Dukungan', 'text' => 'Garansi dua tahun, dapat diperpanjang hingga sepuluh tahun, dengan layanan purnajual.'],
                ] : [
                    ['year' => '01', 'title' => 'Design', 'text' => 'Your architect designs; we fit it to the ViroFab system and give an early budget.'],
                    ['year' => '02', 'title' => 'Engineer', 'text' => 'Structure, panels, services and woven details are engineered and checked before production.'],
                    ['year' => '03', 'title' => 'Fabricate', 'text' => '70–90% of the building is made in the factory while the site is prepared in parallel.'],
                    ['year' => '04', 'title' => 'Deliver & assemble', 'text' => 'Elements arrive ready to install and are assembled on site in days.'],
                    ['year' => '05', 'title' => 'Support', 'text' => 'Two-year warranty, extendable to ten years, with after-sales service.'],
                ],
            ]],
            ['type' => 'quote', 'data' => [
                'theme' => 'dark',
                'quote' => $l === 'id' ? 'ViroFab adalah langkah logis berikutnya bagi kami.' : 'ViroFab is the logical next step for us.',
                'author' => 'Johan Yang',
                'role' => $l === 'id' ? 'Executive Vice President, PT Polymindo Permata' : 'Executive Vice President, PT Polymindo Permata',
            ]],
        ];
        return ['en' => $build('en'), 'id' => $build('id')];
    }
}
