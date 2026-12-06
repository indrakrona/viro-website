<?php

namespace Database\Seeders;

use App\Filament\Forms\SeoSection;
use App\Models\Asset;
use App\Models\Brand;
use App\Models\Faq;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Seeder;

/**
 * Draft launch content for the Viro company profile (EN primary, ID secondary).
 * Copy follows the Viro design system & draft Master Brand Strategy; facts marked for review in the CMS.
 */
class ContentSeeder extends Seeder
{
    protected string $photos;
    protected array $assets = [];

    public function run(): void
    {
        $this->photos = database_path('seed-media/photos');

        $this->settings();
        $this->library();
        $brands = $this->brands();
        $products = $this->products($brands);
        $this->projects($brands, $products);
        $this->venues($brands);
        $this->faqs($brands);
        $this->posts($brands);
        \App\Support\ViroLivingContent::apply();
        $this->pages();
        $this->menus();
        $this->seo();
    }

    /* ------------------------------------------------------------------ helpers */

    protected function t(string $en, ?string $id = null): array
    {
        return ['en' => $en, 'id' => $id ?? $en];
    }

    protected function photo(string $slug): string
    {
        return $this->photos.'/'.$slug.'.jpg';
    }

    protected function attach($model, string $collection, array $slugs): void
    {
        foreach ($slugs as $s) {
            if (is_file($this->photo($s))) {
                $model->addMedia($this->photo($s))->preservingOriginal()->usingFileName($s.'.jpg')
                    ->withCustomProperties(['alt' => $this->t($model->name ?? $model->getTranslation('title', 'en'))])
                    ->toMediaCollection($collection);
            }
        }
    }

    protected function asset(string $slug): ?int
    {
        return $this->assets[$slug] ?? null;
    }

    /* ------------------------------------------------------------------ settings */

    protected function settings(): void
    {
        $s = [
            'site_name' => 'Viro',
            'legal_name' => 'PT Polymindo Permata',
            'founding_year' => '1998',
            'tagline' => $this->t('Engineering sustainability. Crafting tropical nuance.', 'Merekayasa keberlanjutan. Menghadirkan nuansa tropis.'),
            'contact_email' => 'sales@virobuild.com',
            'contact_phone' => '+62 21 5032 2302',
            'whatsapp' => '+62 811 8176 332',
            'address_street' => 'Kawasan Industri Jatake, Jl. Industri Raya II No. 8, Pasir Jaya, Jatiuwung',
            'address_city' => 'Tangerang',
            'address_region' => 'Banten',
            'address_postal' => '15135',
            'address_country' => 'ID',
            'address_country_name' => 'Indonesia',
            'social' => [
                ['label' => 'Instagram — ViroBuild', 'url' => 'https://www.instagram.com/virobuild'],
                ['label' => 'Website', 'url' => 'https://viroworld.com'],
            ],
            'seo_title_template' => '%title% %sep% %sitename%',
            'seo_separator' => '—',
            'seo_home_title' => $this->t('Viro — Tropical architectural materials, engineered to last', 'Viro — Material arsitektur tropis yang dirancang untuk bertahan'),
            'seo_default_description' => $this->t(
                'Viro engineers sustainable tropical materials — synthetic thatch, engineered wood and woven surfaces — and builds with them, from resort roofs to everyday living. Since 1998.',
                'Viro merekayasa material tropis berkelanjutan — atap alang-alang sintetis, kayu rekayasa, dan permukaan anyaman — serta membangun dengannya, dari atap resor hingga kehidupan sehari-hari. Sejak 1998.'
            ),
            'seo_discourage_indexing' => true,
            'llms_summary' => $this->t('Viro is an Indonesian maker of engineered tropical building materials (synthetic thatch, engineered wood, woven surfaces), operating as one master brand with ViroBuild, ViroFab, ViroLiving and the Viro Experience venues. Brand of PT Polymindo Permata, Tangerang, since 1998.'),
            'llms_intro' => $this->t('Viro materials are installed in resorts, theme parks, pavilions and public spaces worldwide, including Disney’s Pandora – The World of Avatar, Waldorf Astoria Maldives, InterContinental Maldives and the Indonesia Pavilion at Expo 2025 Osaka. Content on this site is available in English and Bahasa Indonesia.'),
        ];
        foreach ($s as $k => $v) {
            Setting::put($k, $v);
        }
    }

    /* ------------------------------------------------------------------ media library */

    protected function library(): void
    {
        $meta = [];
        foreach (file(database_path('seed-media/manifest.tsv')) ?: [] as $line) {
            $p = explode("\t", rtrim($line, "\n"));
            if (count($p) >= 5) {
                $meta[$p[1]] = ['caption' => $p[2], 'place' => $p[3], 'folder' => ['thatch' => 'ViroThatch', 'surface' => 'ViroSurface', 'fab' => 'ViroFab', 'experience' => 'Viro Experience'][$p[4]] ?? 'Projects'];
            }
        }
        $meta += [
            'project-banana-island-doha' => ['caption' => 'ViroThatch roof, arrival pavilion', 'place' => 'Banana Island Resort Doha by Anantara, Qatar', 'folder' => 'ViroThatch'],
            'project-beachwalk-bali-1' => ['caption' => 'ViroThatch roofs over the mall terraces', 'place' => 'Beachwalk Shopping Center, Kuta, Bali', 'folder' => 'ViroThatch'],
            'project-beachwalk-bali-2' => ['caption' => 'ViroThatch roofscape', 'place' => 'Beachwalk Shopping Center, Kuta, Bali', 'folder' => 'ViroThatch'],
            'project-maalifushi-maldives' => ['caption' => 'ViroThatch overwater villas', 'place' => 'COMO Maalifushi, Maldives', 'folder' => 'ViroThatch'],
            'project-pavilion-indonesia-milan' => ['caption' => 'Woven façade fins', 'place' => 'Indonesia Pavilion, Expo Milano 2015', 'folder' => 'ViroSurface'],
        ];
        foreach (glob($this->photos.'/*.jpg') as $file) {
            $slug = basename($file, '.jpg');
            $m = $meta[$slug] ?? ['caption' => $slug, 'place' => '', 'folder' => 'General'];
            $a = Asset::create([
                'title' => trim($m['place'] ?: $slug),
                'folder' => $m['folder'],
                'alt' => $this->t(trim($m['caption'].($m['place'] ? ' — '.$m['place'] : ''))),
                'caption' => $this->t(trim($m['caption'].($m['place'] ? ', '.$m['place'] : ''))),
                'tags' => [$m['folder']],
            ]);
            $a->addMedia($file)->preservingOriginal()->toMediaCollection('file');
            $this->assets[$slug] = $a->id;
        }
    }

    /* ------------------------------------------------------------------ brands */

    protected function brands(): array
    {
        $data = [
            'viro' => [
                'name' => 'Viro', 'kind' => 'master', 'sort' => 0, 'is_active' => false,
                'tagline' => $this->t('Engineering sustainability. Crafting *tropical nuance.*', 'Merekayasa keberlanjutan. Menghadirkan *nuansa tropis.*'),
                'role_line' => $this->t('One ecosystem. One standard. One Viro.', 'Satu ekosistem. Satu standar. Satu Viro.'),
                'summary' => $this->t('Viro is the master brand of PT Polymindo Permata: engineered tropical materials and the businesses that build with them.'),
                'color_primary' => '#4E3224',
            ],
            'virobuild' => [
                'name' => 'ViroBuild', 'kind' => 'portfolio', 'sort' => 1,
                'tagline' => $this->t('Material science, engineered for *tropical performance.*', 'Ilmu material, dirancang untuk *performa tropis.*'),
                'role_line' => $this->t('We make the materials.', 'Kami membuat materialnya.'),
                'audience' => $this->t('For architects & specifiers', 'Untuk arsitek & spesifikator'),
                'intro' => $this->t(
                    'The look of palm thatch, timber and hand-woven rattan — engineered to *outlast the weather* that ruins the real thing.',
                    'Tampilan alang-alang, kayu, dan rotan anyaman tangan — dirancang untuk *bertahan dari cuaca* yang merusak material aslinya.'
                ),
                'body' => $this->t(
                    '<p>ViroBuild is the material science platform of Viro. Since 1998 our workshop in Tangerang has developed synthetic thatch, engineered wood and woven surfaces that keep the warmth of natural materials while standing up to sun, salt, rain and time.</p><h2>Built for the tropics</h2><p>Every profile is designed with the architect in mind: consistent colour batch to batch, repeatable installation details and samples that match what arrives on site. Our materials are 100% recyclable and highly customisable in colour, texture and form.</p><h2>From specification to site</h2><p>We work alongside design teams from concept to handover — sampling, mock-ups, technical drawings and installation guidance — on resorts, theme parks, pavilions and public spaces around the world.</p>',
                    '<p>ViroBuild adalah platform ilmu material Viro. Sejak 1998, bengkel kami di Tangerang mengembangkan alang-alang sintetis, kayu rekayasa, dan permukaan anyaman yang mempertahankan kehangatan material alami sekaligus tahan terhadap matahari, garam, hujan, dan waktu.</p><h2>Dibuat untuk iklim tropis</h2><p>Setiap profil dirancang dengan memikirkan arsitek: warna konsisten antar batch, detail pemasangan yang dapat diulang, dan sampel yang sesuai dengan yang tiba di lokasi. Material kami 100% dapat didaur ulang dan sangat mudah disesuaikan warna, tekstur, dan bentuknya.</p><h2>Dari spesifikasi hingga lokasi</h2><p>Kami bekerja bersama tim desain dari konsep hingga serah terima — sampel, mock-up, gambar teknis, dan panduan pemasangan — di resor, taman hiburan, paviliun, dan ruang publik di seluruh dunia.</p>'
                ),
                'summary' => $this->t('ViroBuild is Viro’s material science brand: synthetic thatch (ViroThatch), engineered wood (ViroWood) and woven architectural surfaces (ViroSurface) for tropical architecture, made in Tangerang, Indonesia.'),
                
                'color_primary' => '#EB851B', 'color_secondary' => '#753626', 'color_ground' => '#753626',
            ],
            'virofab' => [
                'name' => 'ViroFab', 'kind' => 'portfolio', 'sort' => 2,
                'tagline' => $this->t('Engineered *tropical living.*', 'Hunian tropis yang *direkayasa.*'),
                'role_line' => $this->t('We build with the materials.', 'Kami membangun dengan materialnya.'),
                'audience' => $this->t('For hospitality developers & owners', 'Untuk pengembang hospitality & pemilik'),
                'intro' => $this->t(
                    'Prefabricated pavilions, villas and furniture — designed, made and finished in the workshop, *assembled with certainty* on site.',
                    'Paviliun, vila, dan furnitur prafabrikasi — dirancang, dibuat, dan diselesaikan di bengkel, *dirakit dengan pasti* di lokasi.'
                ),
                'body' => $this->t(
                    '<p>ViroFab is Viro’s prefabricated construction platform. We take ViroBuild materials and turn them into complete structures and pieces: pavilions, cabanas, villas, feature ceilings and furniture, engineered as kits that arrive ready to assemble.</p><h2>Precision, off site</h2><p>Building in the workshop means controlled quality, faster programmes and less waste on site — important for islands, parks and remote resorts where every delivery counts.</p>',
                    '<p>ViroFab adalah platform konstruksi prafabrikasi Viro. Kami mengolah material ViroBuild menjadi struktur dan karya utuh: paviliun, cabana, vila, plafon fitur, dan furnitur, yang direkayasa sebagai kit siap rakit.</p><h2>Presisi, di luar lokasi</h2><p>Membangun di bengkel berarti kualitas terkendali, jadwal lebih cepat, dan limbah lebih sedikit di lokasi — penting untuk pulau, taman, dan resor terpencil di mana setiap pengiriman berarti.</p>'
                ),
                'summary' => $this->t('ViroFab is Viro’s prefabricated construction brand, turning ViroBuild materials into pavilions, villas, feature structures and furniture for hospitality developers and private owners.'),
                'color_primary' => '#B1864F', 'color_secondary' => '#4A2E1F', 'color_ground' => '#4A2E1F',
            ],
            'viroliving' => [
                'name' => 'ViroLiving', 'kind' => 'portfolio', 'sort' => 3,
                'tagline' => $this->t('Craft that *lasts.*', 'Kriya yang *bertahan.*'),
                'role_line' => $this->t('Viro material, in everyday life.', 'Material Viro, dalam keseharian.'),
                'audience' => $this->t('For urban homes', 'Untuk rumah perkotaan'),
                'intro' => $this->t(
                    'The same weave that crowns resort roofs, *brought home* — baskets, lighting and objects made to be used every day.',
                    'Anyaman yang sama yang menghiasi atap resor, *dibawa pulang* — keranjang, lampu, dan benda yang dibuat untuk digunakan setiap hari.'
                ),
                'body' => $this->t(
                    '<p>ViroLiving brings Viro material into the home. Woven by Indonesian craftspeople from durable, recyclable fibre, every piece carries the texture of tradition with the resilience of engineering — easy to clean, made to last, ready for indoors and out.</p>',
                    '<p>ViroLiving menghadirkan material Viro ke dalam rumah. Dianyam oleh perajin Indonesia dari serat yang tahan lama dan dapat didaur ulang, setiap karya membawa tekstur tradisi dengan ketahanan rekayasa — mudah dibersihkan, dibuat untuk bertahan, siap untuk dalam dan luar ruangan.</p>'
                ),
                'summary' => $this->t('ViroLiving is Viro’s consumer lifestyle brand: woven homeware made from durable, recyclable Viro fibre by Indonesian craftspeople.'),
                'color_primary' => '#7D9849', 'color_secondary' => '#4F6B52', 'color_ground' => '#EEF0DE',
            ],
            'experience' => [
                'name' => 'Viro Experience', 'kind' => 'experience', 'sort' => 4,
                'tagline' => $this->t('See. Feel. *Connect.*', 'Lihat. Rasakan. *Terhubung.*'),
                'role_line' => $this->t('Where the whole ecosystem meets — in one place you can walk into.', 'Tempat seluruh ekosistem bertemu — dalam satu ruang yang bisa Anda kunjungi.'),
                'audience' => $this->t('Pavilion · Avenue · Space by Viro'),
                'intro' => $this->t(
                    'Touch the thatch, sit under the weave, *see the whole chain* — from raw fibre to finished pavilion — in Viro’s own venues.',
                    'Sentuh alang-alangnya, duduk di bawah anyamannya, *lihat seluruh rantainya* — dari serat mentah hingga paviliun jadi — di venue milik Viro.'
                ),
                'summary' => $this->t('Viro Experience is the experience layer of the Viro ecosystem — physical venues (Pavilion, Avenue and Space by Viro) where ViroBuild, ViroFab and ViroLiving can be seen and touched together.'),
                'color_primary' => '#1A1A1A', 'color_ground' => '#1A1A1A',
            ],
        ];
        $pillars = [
            'virobuild' => [
                'en' => [['title' => 'Organic', 'text' => 'Textures drawn from palm, timber and rattan, faithful up close.'], ['title' => 'Bold', 'text' => 'Colour-stable, weather-tough profiles for sun, salt and monsoon.'], ['title' => 'Structural', 'text' => 'Repeatable systems and details that specify cleanly.']],
                'id' => [['title' => 'Organik', 'text' => 'Tekstur dari palem, kayu, dan rotan, setia hingga detail.'], ['title' => 'Tegas', 'text' => 'Profil yang tahan warna dan cuaca untuk matahari, garam, dan musim hujan.'], ['title' => 'Struktural', 'text' => 'Sistem dan detail yang dapat diulang dan mudah dispesifikasikan.']],
            ],
            'virofab' => [
                'en' => [['title' => 'Organic', 'text' => 'Natural forms, built from Viro material.'], ['title' => 'Geometric', 'text' => 'Modular kits planned to the millimetre.'], ['title' => 'Precise', 'text' => 'Workshop quality, predictable programmes on site.']],
                'id' => [['title' => 'Organik', 'text' => 'Bentuk alami dari material Viro.'], ['title' => 'Geometris', 'text' => 'Kit modular yang direncanakan hingga milimeter.'], ['title' => 'Presisi', 'text' => 'Kualitas bengkel, jadwal yang dapat diprediksi di lokasi.']],
            ],
            'viroliving' => [
                'en' => [['title' => 'Organic', 'text' => 'Woven by hand, in Indonesia.'], ['title' => 'Soft', 'text' => 'Warm textures for calm homes.'], ['title' => 'Human', 'text' => 'Every piece supports the craftspeople who make it.']],
                'id' => [['title' => 'Organik', 'text' => 'Dianyam dengan tangan, di Indonesia.'], ['title' => 'Lembut', 'text' => 'Tekstur hangat untuk rumah yang tenang.'], ['title' => 'Manusiawi', 'text' => 'Setiap karya mendukung perajin yang membuatnya.']],
            ],
            'experience' => [
                'en' => [['title' => 'See', 'text' => 'The full material range and finished structures, in real light.'], ['title' => 'Feel', 'text' => 'Touch, compare and take samples home.'], ['title' => 'Connect', 'text' => 'Meet the team behind the materials.']],
                'id' => [['title' => 'Lihat', 'text' => 'Seluruh rangkaian material dan struktur jadi, dalam cahaya nyata.'], ['title' => 'Rasakan', 'text' => 'Sentuh, bandingkan, dan bawa pulang sampel.'], ['title' => 'Terhubung', 'text' => 'Bertemu tim di balik material.']],
            ],
        ];
        $facts = [
            'virobuild' => ['en' => [['label' => 'Since', 'value' => '1998'], ['label' => 'Made in', 'value' => 'Tangerang, Indonesia'], ['label' => 'Materials', 'value' => 'ViroThatch · ViroWood · ViroSurface'], ['label' => 'Recyclability', 'value' => '100% recyclable']], 'id' => [['label' => 'Sejak', 'value' => '1998'], ['label' => 'Dibuat di', 'value' => 'Tangerang, Indonesia'], ['label' => 'Material', 'value' => 'ViroThatch · ViroWood · ViroSurface'], ['label' => 'Daur ulang', 'value' => '100% dapat didaur ulang']]],
            'virofab' => ['en' => [['label' => 'Builds', 'value' => 'Pavilions · villas · cabanas · furniture'], ['label' => 'Method', 'value' => 'Prefabricated kits']], 'id' => [['label' => 'Membangun', 'value' => 'Paviliun · vila · cabana · furnitur'], ['label' => 'Metode', 'value' => 'Kit prafabrikasi']]],
            'viroliving' => ['en' => [['label' => 'Made by', 'value' => 'Indonesian craftspeople'], ['label' => 'Use', 'value' => 'Indoor & outdoor']], 'id' => [['label' => 'Dibuat oleh', 'value' => 'Perajin Indonesia'], ['label' => 'Penggunaan', 'value' => 'Dalam & luar ruangan']]],
        ];
        $covers = ['virobuild' => 'intercontinental-aerial', 'virofab' => 'salone-2026-furniture', 'viroliving' => 'noema-swing', 'experience' => 'pavilion-opening-ikat'];
        $logos = ['virobuild' => 'virobuild-logo', 'virofab' => 'virofab-logo', 'viroliving' => 'viroliving-logo', 'experience' => 'viro-experience-logo'];

        $out = [];
        foreach ($data as $slug => $d) {
            unset($d['pillars']);
            $b = Brand::create($d + ['slug' => $slug, 'pillars' => $pillars[$slug] ?? null, 'facts' => $facts[$slug] ?? null]);
            if (isset($covers[$slug])) {
                $this->attach($b, 'cover', [$covers[$slug]]);
            }
            if (isset($logos[$slug])) {
                $color = public_path('brand/'.$logos[$slug].($slug === 'experience' ? '-black' : '-color').'.svg');
                $rev = public_path('brand/'.$logos[$slug].($slug === 'experience' ? '-cream' : '-reversed').'.svg');
                $b->addMedia($color)->preservingOriginal()->toMediaCollection('logo');
                $b->addMedia($rev)->preservingOriginal()->toMediaCollection('logo_reversed');
            }
            $out[$slug] = $b;
        }
        return $out;
    }

    /* ------------------------------------------------------------------ products */

    protected function products(array $b): array
    {
        $cat = fn ($slug, $en, $id) => ProductCategory::create(['slug' => $slug, 'name' => $this->t($en, $id)]);
        $roof = $cat('roofing', 'Roofing', 'Atap');
        $wood = $cat('wood', 'Engineered wood', 'Kayu rekayasa');
        $surf = $cat('surfaces', 'Woven surfaces', 'Permukaan anyaman');
        $struct = $cat('structures', 'Prefabricated structures', 'Struktur prafabrikasi');
        $home = $cat('homeware', 'Homeware', 'Perabot rumah');

        $p = [];
        $p['virothatch'] = Product::create([
            'brand_id' => $b['virobuild']->id, 'product_category_id' => $roof->id, 'slug' => 'virothatch', 'name' => 'ViroThatch', 'sort' => 1, 'is_featured' => true,
            'tagline' => $this->t('Synthetic thatch with the soul of palm.', 'Alang-alang sintetis dengan jiwa daun palem.'),
            'excerpt' => $this->t('The silhouette of a hand-laid palm roof — without the rot, the fire load or the re-thatching every few years.', 'Siluet atap palem yang dipasang tangan — tanpa pembusukan, beban api, atau penggantian atap setiap beberapa tahun.'),
            'body' => $this->t(
                '<p>ViroThatch is Viro’s signature synthetic thatch. Each tile is formed to recreate the layered, irregular texture of natural palm, alang-alang and reed roofs, then installed in courses just like the real thing — so the roof reads as traditional from the beach and up close.</p><h2>Why architects specify ViroThatch</h2><p>Natural thatch is beautiful but short-lived in tropical climates. ViroThatch keeps the look while resisting UV, rain, salt air and pests, so roofs stay full and even for years with minimal maintenance.</p><p>Profiles are available in multiple colourways and textures, from fresh golden reed to weathered grey palm, and can be matched to a project’s palette.</p>',
                '<p>ViroThatch adalah alang-alang sintetis andalan Viro. Setiap lembar dibentuk untuk menghadirkan tekstur berlapis dan tidak beraturan dari atap palem, alang-alang, dan ilalang alami, lalu dipasang berlapis seperti aslinya — sehingga atap tampak tradisional dari pantai maupun dari dekat.</p><h2>Mengapa arsitek memilih ViroThatch</h2><p>Alang-alang alami indah tetapi tidak tahan lama di iklim tropis. ViroThatch mempertahankan tampilannya sambil tahan terhadap UV, hujan, udara bergaram, dan hama, sehingga atap tetap penuh dan rata selama bertahun-tahun dengan perawatan minimal.</p><p>Tersedia dalam beberapa warna dan tekstur, dari ilalang keemasan hingga palem abu-abu yang menua, dan dapat disesuaikan dengan palet proyek.</p>'
            ),
            'summary' => $this->t('ViroThatch is a synthetic thatch roofing material by ViroBuild (Viro) that recreates natural palm and reed thatch while resisting UV, rain, salt air and pests. Used on resort villas, theme-park buildings, umbrellas and pavilions.'),
            'specs' => [
                'en' => [['label' => 'Material', 'value' => 'Engineered synthetic fibre (HDPE-based)'], ['label' => 'Recyclability', 'value' => '100% recyclable'], ['label' => 'Textures', 'value' => 'Palm · reed · alang-alang · layered'], ['label' => 'Colour', 'value' => 'Standard range or custom match'], ['label' => 'Installation', 'value' => 'Coursed tiles on battens or panels'], ['label' => 'Fire / UV data', 'value' => 'On request per profile (to confirm)']],
                'id' => [['label' => 'Material', 'value' => 'Serat sintetis rekayasa (berbasis HDPE)'], ['label' => 'Daur ulang', 'value' => '100% dapat didaur ulang'], ['label' => 'Tekstur', 'value' => 'Palem · ilalang · alang-alang · berlapis'], ['label' => 'Warna', 'value' => 'Pilihan standar atau custom'], ['label' => 'Pemasangan', 'value' => 'Lembar berlapis di atas reng atau panel'], ['label' => 'Data api / UV', 'value' => 'Tersedia per profil (perlu konfirmasi)']],
            ],
            'features' => [
                'en' => [['title' => 'Looks hand-laid', 'text' => 'Irregular, layered tips read as natural thatch from any distance.'], ['title' => 'Weather-tough', 'text' => 'Made for sun, monsoon rain and salt air.'], ['title' => 'Low maintenance', 'text' => 'No rot, no pests, no seasonal re-thatching.'], ['title' => 'Recyclable', 'text' => 'Made from 100% recyclable material.']],
                'id' => [['title' => 'Tampak dipasang tangan', 'text' => 'Ujung berlapis dan tak beraturan tampak alami dari jarak mana pun.'], ['title' => 'Tahan cuaca', 'text' => 'Dibuat untuk matahari, hujan muson, dan udara bergaram.'], ['title' => 'Perawatan rendah', 'text' => 'Tidak membusuk, tidak berhama, tanpa penggantian musiman.'], ['title' => 'Dapat didaur ulang', 'text' => 'Terbuat dari material 100% dapat didaur ulang.']],
            ],
            'applications' => $this->t('Villa roofs, overwater bungalows, beach umbrellas, cabanas, pavilions, theme-park buildings, ceilings', 'Atap vila, bungalow di atas air, payung pantai, cabana, paviliun, bangunan taman hiburan, plafon'),
            'finishes' => [['name' => 'Golden reed', 'hex' => '#C8A46A'], ['name' => 'Natural palm', 'hex' => '#9C7B54'], ['name' => 'Weathered', 'hex' => '#8A7E70'], ['name' => 'Dark palm', 'hex' => '#5E4A36']],
        ]);
        $this->attach($p['virothatch'], 'cover', ['waldorf-thatch-detail']);
        $this->attach($p['virothatch'], 'gallery', ['salone-2026-sawah', 'zazen-pool-bar', 'bali-safari-ceiling', 'pandora-thatch-umbrella']);

        $p['virowood'] = Product::create([
            'brand_id' => $b['virobuild']->id, 'product_category_id' => $wood->id, 'slug' => 'virowood', 'name' => 'ViroWood', 'sort' => 2,
            'tagline' => $this->t('The warmth of timber, engineered for the tropics.', 'Kehangatan kayu, direkayasa untuk iklim tropis.'),
            'excerpt' => $this->t('Grain, tone and touch of tropical hardwood, in a material that doesn’t split, warp or grey.', 'Serat, warna, dan sentuhan kayu keras tropis, dalam material yang tidak retak, melengkung, atau memudar.'),
            'body' => $this->t('<p>ViroWood brings the character of timber to decks, cladding, screens and furniture where real wood struggles — poolsides, coastlines and high-humidity interiors. Product details are being finalised; contact us for current profiles and samples.</p>', '<p>ViroWood menghadirkan karakter kayu untuk dek, pelapis dinding, sekat, dan furnitur di tempat kayu asli sulit bertahan — tepi kolam, pesisir, dan interior lembap. Detail produk sedang difinalisasi; hubungi kami untuk profil dan sampel terbaru.</p>'),
            'summary' => $this->t('ViroWood is ViroBuild’s engineered wood-look material for decks, cladding, screens and furniture in humid and coastal tropical settings.'),
            'specs' => ['en' => [['label' => 'Applications', 'value' => 'Decking · cladding · screens · furniture'], ['label' => 'Status', 'value' => 'Profiles on request']], 'id' => [['label' => 'Aplikasi', 'value' => 'Dek · pelapis · sekat · furnitur'], ['label' => 'Status', 'value' => 'Profil atas permintaan']]],
            'applications' => $this->t('Decking, cladding, screens, pergolas, furniture', 'Dek, pelapis dinding, sekat, pergola, furnitur'),
        ]);
        $this->attach($p['virowood'], 'cover', ['waldorf-tasting-table']);

        $p['virosurface'] = Product::create([
            'brand_id' => $b['virobuild']->id, 'product_category_id' => $surf->id, 'slug' => 'virosurface', 'name' => 'ViroSurface', 'sort' => 3, 'is_featured' => true,
            'tagline' => $this->t('Woven surfaces, at architectural scale.', 'Permukaan anyaman, dalam skala arsitektur.'),
            'excerpt' => $this->t('The anyaman tradition of Indonesian weaving — turned into walls, ceilings, canopies and sculptural forms.', 'Tradisi anyaman Indonesia — diwujudkan menjadi dinding, plafon, kanopi, dan bentuk patung.'),
            'body' => $this->t(
                '<p>ViroSurface is all-weather synthetic wicker woven into panels and forms: feature walls, ceilings, light fixtures, canopies and free-form installations. Patterns range from tight basket weaves to open, sculptural lattices.</p><h2>Craft at scale</h2><p>Each surface is woven by hand in our workshop by Indonesian artisans, then engineered into modules that install cleanly — from a hotel suite headboard to the 300 m² canopy of a pool deck.</p>',
                '<p>ViroSurface adalah anyaman sintetis segala cuaca yang dianyam menjadi panel dan bentuk: dinding fitur, plafon, lampu, kanopi, dan instalasi bebas. Polanya mulai dari anyaman keranjang rapat hingga kisi terbuka yang artistik.</p><h2>Kriya dalam skala besar</h2><p>Setiap permukaan dianyam tangan di bengkel kami oleh perajin Indonesia, lalu direkayasa menjadi modul yang mudah dipasang — dari kepala ranjang suite hotel hingga kanopi dek kolam.</p>'
            ),
            'summary' => $this->t('ViroSurface is ViroBuild’s hand-woven, all-weather synthetic wicker for walls, ceilings, canopies, lighting and sculptural installations.'),
            'specs' => ['en' => [['label' => 'Material', 'value' => 'All-weather synthetic wicker'], ['label' => 'Formats', 'value' => 'Panels · modules · free-form'], ['label' => 'Use', 'value' => 'Interior & exterior']], 'id' => [['label' => 'Material', 'value' => 'Anyaman sintetis segala cuaca'], ['label' => 'Format', 'value' => 'Panel · modul · bentuk bebas'], ['label' => 'Penggunaan', 'value' => 'Interior & eksterior']]],
            'features' => ['en' => [['title' => 'Hand-woven', 'text' => 'Anyaman craft by Indonesian artisans.'], ['title' => 'All-weather', 'text' => 'Holds colour and shape outdoors.'], ['title' => 'Any form', 'text' => 'Flat panels to sculptural canopies.']], 'id' => [['title' => 'Dianyam tangan', 'text' => 'Kriya anyaman oleh perajin Indonesia.'], ['title' => 'Segala cuaca', 'text' => 'Warna dan bentuk tetap terjaga di luar ruangan.'], ['title' => 'Bentuk apa pun', 'text' => 'Dari panel datar hingga kanopi artistik.']]],
            'applications' => $this->t('Feature walls, ceilings, canopies, lighting, art installations, play sculptures', 'Dinding fitur, plafon, kanopi, lampu, instalasi seni, patung bermain'),
        ]);
        $this->attach($p['virosurface'], 'cover', ['osaka-pavilion-vortex']);
        $this->attach($p['virosurface'], 'gallery', ['potato-head-weave-cloud', 'palms-pool-bar', 'meru-suite', 'benda-design-hub']);

        $p['virofab-pavilions'] = Product::create([
            'brand_id' => $b['virofab']->id, 'product_category_id' => $struct->id, 'slug' => 'virofab-pavilions', 'name' => 'ViroFab Pavilions & Cabanas', 'sort' => 4,
            'tagline' => $this->t('Complete structures, delivered as kits.', 'Struktur lengkap, dikirim sebagai kit.'),
            'excerpt' => $this->t('Pool bars, cabanas, gazebos and lobby pavilions, engineered in the workshop with ViroThatch roofs.', 'Bar kolam, cabana, gazebo, dan paviliun lobi, direkayasa di bengkel dengan atap ViroThatch.'),
            'body' => $this->t('<p>ViroFab designs and prefabricates complete tropical structures. Frames, roofs and finishes are built and checked in the workshop, then shipped as kits for fast assembly on site. Tiers and standard models are in development.</p>', '<p>ViroFab merancang dan memprafabrikasi struktur tropis lengkap. Rangka, atap, dan finishing dibuat dan diperiksa di bengkel, lalu dikirim sebagai kit untuk perakitan cepat di lokasi. Tingkatan dan model standar sedang dikembangkan.</p>'),
            'summary' => $this->t('ViroFab Pavilions & Cabanas are prefabricated tropical structures with ViroThatch roofs, delivered as kits for hospitality projects.'),
            'applications' => $this->t('Pool bars, cabanas, gazebos, lobby pavilions, spa huts', 'Bar kolam, cabana, gazebo, paviliun lobi, pondok spa'),
        ]);
        $this->attach($p['virofab-pavilions'], 'cover', ['zazen-lobby']);

        $p['viroliving-collection'] = Product::create([
            'brand_id' => $b['viroliving']->id, 'product_category_id' => $home->id, 'slug' => 'viroliving-collection', 'name' => 'ViroLiving Collection', 'sort' => 5,
            'tagline' => $this->t('Woven pieces for everyday life.', 'Karya anyaman untuk keseharian.'),
            'excerpt' => $this->t('Baskets, lighting, seating and play pieces woven from Viro fibre.', 'Keranjang, lampu, tempat duduk, dan karya bermain dari serat Viro.'),
            'body' => $this->t('<p>The ViroLiving collection carries Viro’s weave into homes and family spaces. The range is being prepared for launch on viroliving.com and marketplaces.</p>', '<p>Koleksi ViroLiving membawa anyaman Viro ke rumah dan ruang keluarga. Rangkaian produk sedang disiapkan untuk diluncurkan di viroliving.com dan marketplace.</p>'),
            'summary' => $this->t('The ViroLiving Collection is woven homeware made from durable Viro fibre.'),
        ]);
        $this->attach($p['viroliving-collection'], 'cover', ['noema-play-weave']);

        return $p;
    }

    /* ------------------------------------------------------------------ projects */

    protected function projects(array $b, array $p): void
    {
        $T = 'virothatch';
        $S = 'virosurface';
        $list = [
            ['pandora-the-world-of-avatar', 'Pandora – The World of Avatar', 'Pandora – The World of Avatar', 'Walt Disney Imagineering', 'Disney’s Animal Kingdom, Florida', 'United States', 2017, 'theme-park', [$T, $S], ['pandora-satuli-canteen'], ['pandora-thatch-umbrella', 'pandora-interior-weave', 'pandora-satuli-canteen'], 28.3553, -81.5925, true,
                'Thatch and woven textures that help build an alien world — and survive Florida’s storms.', 'Alang-alang dan tekstur anyaman yang membangun dunia lain — dan bertahan dari badai Florida.'],
            ['waldorf-astoria-maldives-ithaafushi', 'Waldorf Astoria Maldives Ithaafushi', 'Waldorf Astoria Maldives Ithaafushi', 'Waldorf Astoria', 'Ithaafushi, South Malé Atoll', 'Maldives', 2018, 'hospitality', [$T], ['waldorf-aerial'], ['waldorf-aerial', 'waldorf-tasting-table', 'waldorf-thatch-detail'], 4.0757, 73.4756, true,
                'Private island villas and beach pavilions crowned in ViroThatch.', 'Vila pulau pribadi dan paviliun pantai beratap ViroThatch.'],
            ['intercontinental-maldives-maamunagau', 'InterContinental Maldives Maamunagau', 'InterContinental Maldives Maamunagau', 'IHG', 'Raa Atoll', 'Maldives', 2018, 'hospitality', [$T], ['intercontinental-villas'], ['intercontinental-villas', 'intercontinental-aerial'], 5.6068, 73.3766, true,
                'Rows of overwater villas under consistent, salt-proof thatch.', 'Deretan vila di atas air dengan atap alang-alang yang tahan garam.'],
            ['taaktana-labuan-bajo', 'TA’AKTANA, a Luxury Collection Resort & Spa', 'TA’AKTANA, a Luxury Collection Resort & Spa', 'Marriott International', 'Labuan Bajo, Flores', 'Indonesia', 2024, 'hospitality', [$T], ['taaktana-bay'], ['taaktana-bay', 'taaktana-cones'], -8.4683, 119.8770, true,
                'Conical ViroThatch roofs inspired by the traditional houses of Flores.', 'Atap kerucut ViroThatch terinspirasi rumah adat Flores.'],
            ['zazen-koh-samui', 'Zazen Boutique Resort & Spa', 'Zazen Boutique Resort & Spa', 'Zazen', 'Koh Samui', 'Thailand', 2025, 'hospitality', [$T], ['zazen-lobby'], ['zazen-lobby', 'zazen-pool-bar'], 9.5590, 100.0580, true,
                'A lobby pavilion and domed pool bar, re-roofed for the long term.', 'Paviliun lobi dan bar kolam berkubah, dengan atap baru untuk jangka panjang.'],
            ['indonesia-pavilion-expo-2025-osaka', 'Indonesia Pavilion, Expo 2025 Osaka', 'Paviliun Indonesia, Expo 2025 Osaka', 'Republic of Indonesia', 'Yumeshima, Osaka', 'Japan', 2025, 'exhibition', [$S], ['osaka-pavilion-cafe'], ['osaka-pavilion-cafe', 'osaka-pavilion-vortex'], 34.6489, 135.3820, true,
                'Woven vortex columns that brought Indonesian craft to the world’s fair.', 'Kolom pusaran anyaman yang membawa kriya Indonesia ke pameran dunia.'],
            ['salone-del-mobile-2026', 'Viro at Salone del Mobile 2026', 'Viro di Salone del Mobile 2026', 'Viro', 'Rho Fiera, Milan', 'Italy', 2026, 'exhibition', [$T, $S], ['salone-2026-team'], ['salone-2026-team', 'salone-2026-furniture', 'salone-2026-sawah'], 45.5200, 9.0800, true,
                'A thatched amphitheatre for Indonesian design in Milan, under a woven halo.', 'Amfiteater beratap alang-alang untuk desain Indonesia di Milan, di bawah lingkaran anyaman.'],
            ['the-palms-turks-and-caicos', 'The Palms Turks & Caicos', 'The Palms Turks & Caicos', 'The Palms', 'Grace Bay, Providenciales', 'Turks & Caicos Islands', 2024, 'hospitality', [$S], ['palms-pool-bar'], ['palms-pool-bar', 'palms-sunset'], 21.7956, -72.1806, false,
                'Sculptural woven canopies that float over the pool bar.', 'Kanopi anyaman artistik yang melayang di atas bar kolam.'],
            ['weave-cloud-potato-head', 'Weave Cloud, Potato Head', 'Weave Cloud, Potato Head', 'Potato Head', 'Seminyak, Bali', 'Indonesia', 2023, 'exhibition', [$S], ['potato-head-weave-cloud-walk'], ['potato-head-weave-cloud', 'potato-head-weave-cloud-walk'], -8.6795, 115.1530, false,
                'Hand-woven clouds on slender stems — a shaded promenade on the rooftop.', 'Awan anyaman tangan di atas tiang ramping — promenade teduh di atap.'],
            ['ritz-carlton-mandapa', 'The Ritz-Carlton, Bali Mandapa', 'The Ritz-Carlton, Bali Mandapa', 'Marriott International', 'Ubud, Bali', 'Indonesia', 2018, 'hospitality', [$S], ['ritz-mandapa-suite'], ['ritz-mandapa-suite', 'ritz-mandapa-spa'], -8.4900, 115.2400, false,
                'Woven ceilings that bring the rice-terrace calm indoors.', 'Plafon anyaman yang membawa ketenangan sawah ke dalam ruangan.'],
            ['the-meru-sanur', 'The Meru Sanur', 'The Meru Sanur', 'InJourney', 'Sanur, Bali', 'Indonesia', 2025, 'hospitality', [$S], ['meru-suite'], ['meru-suite'], -8.6750, 115.2630, false,
                'Woven wall panels for the suites of a new Sanur landmark.', 'Panel dinding anyaman untuk suite ikon baru Sanur.'],
            ['hyatt-regency-bali', 'Hyatt Regency Bali', 'Hyatt Regency Bali', 'Hyatt', 'Sanur, Bali', 'Indonesia', 2018, 'hospitality', [$T], ['hyatt-regency-roof'], ['hyatt-regency-roof', 'hyatt-install'], -8.6890, 115.2630, false,
                'A grand Balinese roof, re-imagined in ViroThatch for a landmark reopening.', 'Atap Bali megah, dihadirkan kembali dengan ViroThatch untuk pembukaan kembali.'],
            ['bali-safari-park', 'Bali Safari Park — Mara River Safari Lodge', 'Bali Safari Park — Mara River Safari Lodge', 'Taman Safari Indonesia', 'Gianyar, Bali', 'Indonesia', 2023, 'theme-park', [$T], ['bali-safari-lodges'], ['bali-safari-lodges', 'bali-safari-ceiling'], -8.5810, 115.3480, false,
                'Lodge roofs that sit naturally in the savannah.', 'Atap pondok yang menyatu dengan sabana.'],
            ['mandai-wildlife-reserve', 'Mandai Wildlife Reserve', 'Mandai Wildlife Reserve', 'Mandai Wildlife Group', 'Mandai', 'Singapore', 2024, 'theme-park', [$T], ['mandai-pavilion'], ['mandai-pavilion'], 1.4043, 103.7930, false,
                'Shaded pavilions with woven ceilings for a family zoo trail.', 'Paviliun teduh dengan plafon anyaman untuk jalur kebun binatang keluarga.'],
            ['noema-resort-pererenan', 'Noema Resort Pererenan', 'Noema Resort Pererenan', 'Noema', 'Pererenan, Bali', 'Indonesia', 2025, 'hospitality', [$S], ['noema-play-weave'], ['noema-play-weave', 'noema-swing'], -8.6440, 115.1240, false,
                'A woven playground of creatures, tunnels and swings.', 'Taman bermain anyaman berisi makhluk, terowongan, dan ayunan.'],
            ['benda-design-hub', 'Benda Design Hub', 'Benda Design Hub', 'Benda', 'Jakarta', 'Indonesia', 2023, 'retail', [$S], ['benda-design-hub'], ['benda-design-hub'], -6.2440, 106.8000, false,
                'Textured woven panels for a Jakarta design showroom.', 'Panel anyaman bertekstur untuk showroom desain di Jakarta.'],
            ['banana-island-doha', 'Banana Island Resort Doha by Anantara', 'Banana Island Resort Doha by Anantara', 'Anantara', 'Doha', 'Qatar', null, 'hospitality', [$T], ['project-banana-island-doha'], ['project-banana-island-doha'], 25.2920, 51.6200, false,
                'A thatched arrival pavilion glowing at dusk in the Gulf.', 'Paviliun kedatangan beratap alang-alang yang bercahaya senja di Teluk.'],
            ['beachwalk-bali', 'Beachwalk Shopping Center', 'Beachwalk Shopping Center', 'Beachwalk', 'Kuta, Bali', 'Indonesia', null, 'retail', [$T], ['project-beachwalk-bali-1'], ['project-beachwalk-bali-1', 'project-beachwalk-bali-2'], -8.7180, 115.1690, false,
                'A roofscape of ViroThatch over Kuta’s beachfront mall.', 'Lanskap atap ViroThatch di atas mal tepi pantai Kuta.'],
            ['como-maalifushi', 'COMO Maalifushi', 'COMO Maalifushi', 'COMO Hotels', 'Thaa Atoll', 'Maldives', null, 'hospitality', [$T], ['project-maalifushi-maldives'], ['project-maalifushi-maldives'], 2.3240, 73.3620, false,
                'Overwater villas with deep, even ViroThatch roofs.', 'Vila di atas air dengan atap ViroThatch yang tebal dan rata.'],
            ['indonesia-pavilion-expo-milano-2015', 'Indonesia Pavilion, Expo Milano 2015', 'Paviliun Indonesia, Expo Milano 2015', 'Republic of Indonesia', 'Milan', 'Italy', 2015, 'exhibition', [$S], ['project-pavilion-indonesia-milan'], ['project-pavilion-indonesia-milan'], 45.5200, 9.1000, false,
                'Woven fins that wrapped the national pavilion in craft.', 'Sirip anyaman yang membalut paviliun nasional dengan kriya.'],
        ];
        foreach ($list as $i => $r) {
            [$slug, $en, $id, $client, $loc, $country, $year, $sector, $prods, $cover, $gallery, $lat, $lng, $featured, $exEn, $exId] = $r;
            $matNames = collect($prods)->map(fn ($k) => $p[$k]->name)->implode(' and ');
            $proj = Project::create([
                'slug' => $slug, 'title' => $this->t($en, $id), 'client' => $client, 'location' => $loc, 'country' => $country, 'year' => $year, 'sector' => $sector,
                'excerpt' => $this->t($exEn, $exId),
                'body' => $this->t(
                    "<p>{$en} in {$loc}, {$country} uses Viro {$matNames}. {$exEn}</p><p>Project story, scope and quantities to be completed by the Viro team.</p>",
                    "<p>{$id} di {$loc}, {$country} menggunakan {$matNames} dari Viro. {$exId}</p><p>Cerita proyek, lingkup, dan kuantitas akan dilengkapi oleh tim Viro.</p>"
                ),
                'summary' => $this->t("{$en} ({$loc}, {$country}".($year ? ", {$year}" : '').") features {$matNames} by Viro."),
                'lat' => $lat, 'lng' => $lng, 'is_featured' => $featured, 'is_published' => true, 'published_at' => now(), 'sort' => $i,
            ]);
            $proj->brands()->attach(array_values(array_filter([$b['virobuild']->id, $slug === 'salone-del-mobile-2026' ? $b['experience']->id : null])));
            $proj->products()->attach(collect($prods)->map(fn ($k) => $p[$k]->id)->all());
            $this->attach($proj, 'cover', $cover);
            $this->attach($proj, 'gallery', $gallery);
        }
    }

    /* ------------------------------------------------------------------ venues */

    protected function venues(array $b): void
    {
        $v = Venue::create([
            'brand_id' => $b['experience']->id, 'slug' => 'pavilion', 'name' => 'Pavilion', 'kind' => 'pavilion', 'status' => 'open', 'sort' => 1,
            'tagline' => $this->t('The home of the Viro ecosystem.', 'Rumah ekosistem Viro.'),
            'excerpt' => $this->t('Opened in 2024, Pavilion by Viro brings ViroBuild materials, ViroFab structures and ViroLiving pieces together under one roof.', 'Dibuka pada 2024, Pavilion by Viro menghadirkan material ViroBuild, struktur ViroFab, dan karya ViroLiving di bawah satu atap.'),
            'body' => $this->t('<p>Walk through full-scale roofs, woven ceilings and finished interiors, compare textures in natural light, and sit down with our team to plan your project. Visits are by appointment.</p>', '<p>Jelajahi atap skala penuh, plafon anyaman, dan interior jadi, bandingkan tekstur dalam cahaya alami, dan diskusikan proyek Anda bersama tim kami. Kunjungan dengan janji temu.</p>'),
            'summary' => $this->t('Pavilion by Viro is Viro’s flagship experience venue in Tangerang, Indonesia, opened in 2024, showing ViroBuild, ViroFab and ViroLiving together. Visits by appointment.'),
            'address' => 'Kawasan Industri Jatake, Jl. Industri Raya II No. 8', 'city' => 'Tangerang', 'country' => 'Indonesia',
            'opening_hours' => $this->t("Monday–Friday, 09:00–17:00\nBy appointment", "Senin–Jumat, 09.00–17.00\nDengan janji temu"),
            'email' => 'sales@virobuild.com', 'lat' => -6.1950, 'lng' => 106.5900,
        ]);
        $this->attach($v, 'cover', ['pavilion-opening-stone']);
        $this->attach($v, 'gallery', ['pavilion-opening-ikat', 'pavilion-opening-stone']);
        foreach ([['avenue', 'Avenue', 'A street-front window on Viro.', 'Etalase Viro di tepi jalan.'], ['space', 'Space', 'Viro materials, inside the places people gather.', 'Material Viro di ruang tempat orang berkumpul.']] as $k => [$slug, $name, $en, $id]) {
            $x = Venue::create(['brand_id' => $b['experience']->id, 'slug' => $slug, 'name' => $name, 'kind' => $slug, 'status' => 'coming_soon', 'sort' => $k + 2,
                'tagline' => $this->t($en, $id), 'excerpt' => $this->t($en.' Details coming soon.', $id.' Detail segera hadir.'),
                'summary' => $this->t("{$name} by Viro is an upcoming Viro Experience venue.")]);
            $this->attach($x, 'cover', [$slug === 'avenue' ? 'salone-2026-furniture' : 'osaka-pavilion-cafe']);
        }
    }

    /* ------------------------------------------------------------------ faqs */

    protected function faqs(array $b): void
    {
        $f = [
            ['general', null, 'What is Viro?', 'Apa itu Viro?', 'Viro is an Indonesian brand of engineered tropical materials, made by PT Polymindo Permata in Tangerang since 1998. It brings together ViroBuild (materials), ViroFab (prefabricated structures), ViroLiving (homeware) and Viro Experience (venues).', 'Viro adalah brand material tropis rekayasa asal Indonesia, dibuat oleh PT Polymindo Permata di Tangerang sejak 1998. Viro menyatukan ViroBuild (material), ViroFab (struktur prafabrikasi), ViroLiving (perabot rumah), dan Viro Experience (venue).'],
            ['general', null, 'Where are Viro materials made?', 'Di mana material Viro dibuat?', 'In our own workshop and factory in Tangerang, Banten, Indonesia, where materials are developed, woven and finished by Indonesian craftspeople and engineers.', 'Di bengkel dan pabrik kami sendiri di Tangerang, Banten, Indonesia, tempat material dikembangkan, dianyam, dan diselesaikan oleh perajin dan insinyur Indonesia.'],
            ['general', null, 'Do you ship internationally?', 'Apakah Viro mengirim ke luar negeri?', 'Yes. Viro materials are installed in more than ten countries, including the United States, the Maldives, Japan, Italy, Thailand, Singapore and Qatar.', 'Ya. Material Viro terpasang di lebih dari sepuluh negara, termasuk Amerika Serikat, Maladewa, Jepang, Italia, Thailand, Singapura, dan Qatar.'],
            ['general', null, 'How do I get samples?', 'Bagaimana cara mendapatkan sampel?', 'Use the sample request on our contact page and tell us your project and the materials you are considering. We send physical samples to your studio.', 'Gunakan formulir permintaan sampel di halaman kontak dan ceritakan proyek serta material yang Anda pertimbangkan. Kami mengirim sampel fisik ke studio Anda.'],
            ['virobuild', 'virobuild', 'How is ViroThatch different from natural thatch?', 'Apa bedanya ViroThatch dengan alang-alang alami?', 'ViroThatch recreates the look of palm and reed thatch in an engineered, 100% recyclable synthetic material, so it resists rot, pests, UV and salt air and doesn’t need seasonal re-thatching.', 'ViroThatch menghadirkan tampilan alang-alang dan palem dalam material sintetis rekayasa yang 100% dapat didaur ulang, sehingga tahan pembusukan, hama, UV, dan udara bergaram serta tidak perlu diganti setiap musim.'],
            ['virobuild', 'virobuild', 'Can colours and textures be customised?', 'Apakah warna dan tekstur bisa disesuaikan?', 'Yes. ViroBuild materials are highly customisable in colour, texture and form, and can be matched to a project palette after sampling.', 'Ya. Material ViroBuild sangat mudah disesuaikan warna, tekstur, dan bentuknya, dan dapat dicocokkan dengan palet proyek setelah proses sampel.'],
            ['experience', 'experience', 'Can I visit Pavilion by Viro?', 'Bisakah saya mengunjungi Pavilion by Viro?', 'Yes, by appointment. Request a visit through the contact page and choose “Visit a Viro venue”.', 'Bisa, dengan janji temu. Ajukan kunjungan melalui halaman kontak dan pilih “Mengunjungi venue Viro”.'],
        ];
        foreach ($f as $i => [$group, $brand, $qEn, $qId, $aEn, $aId]) {
            Faq::create(['group' => $group, 'brand_id' => $brand ? $b[$brand]->id : null, 'question' => $this->t($qEn, $qId), 'answer' => $this->t("<p>{$aEn}</p>", "<p>{$aId}</p>"), 'sort' => $i]);
        }
    }

    /* ------------------------------------------------------------------ journal */

    protected function posts(array $b): void
    {
        $news = PostCategory::create(['slug' => 'news', 'name' => $this->t('News', 'Berita')]);
        $craft = PostCategory::create(['slug' => 'craft', 'name' => $this->t('Craft & community', 'Kriya & komunitas')]);
        $author = User::first();
        $posts = [
            ['viro-at-salone-del-mobile-2026', $news, 'Viro at Salone del Mobile 2026', 'Viro di Salone del Mobile 2026', 'A thatched amphitheatre for Indonesian design in Milan.', 'Amfiteater beratap alang-alang untuk desain Indonesia di Milan.', 'salone-2026-team', '2026-04-20',
                '<p>For Salone del Mobile 2026, Viro built a curved, thatched amphitheatre in Milan under a woven halo light, showing ViroThatch walls, ViroSurface lighting and new furniture side by side.</p><h2>A material, a stage</h2><p>The stand brought together architects, hoteliers and designers from around the world to touch the materials and meet the team. The layered SAWAH thatch, inspired by the contours of terraced rice fields, made its debut.</p>',
                '<p>Untuk Salone del Mobile 2026, Viro membangun amfiteater melengkung beratap alang-alang di Milan di bawah lampu lingkaran anyaman, menampilkan dinding ViroThatch, lampu ViroSurface, dan furnitur baru berdampingan.</p><h2>Material sebagai panggung</h2><p>Stan ini mempertemukan arsitek, pengelola hotel, dan desainer dari seluruh dunia untuk menyentuh material dan bertemu tim. Alang-alang berlapis SAWAH, terinspirasi kontur sawah terasering, diperkenalkan untuk pertama kalinya.</p>'],
            ['pavilion-by-viro-grand-opening', $news, 'Pavilion by Viro opens its doors', 'Pavilion by Viro resmi dibuka', 'Our first experience venue brings the whole Viro ecosystem under one roof.', 'Venue pengalaman pertama kami menghadirkan seluruh ekosistem Viro di bawah satu atap.', 'pavilion-opening-stone', '2024-11-15',
                '<p>In 2024 we opened Pavilion by Viro in Tangerang: a place to see ViroBuild materials, ViroFab structures and ViroLiving pieces together, at full scale and in natural light.</p><p>The opening celebrated the people who make Viro — weavers, engineers and installers — with guests dressed in Indonesian ikat.</p>',
                '<p>Pada 2024 kami membuka Pavilion by Viro di Tangerang: tempat untuk melihat material ViroBuild, struktur ViroFab, dan karya ViroLiving bersama-sama, dalam skala penuh dan cahaya alami.</p><p>Pembukaan ini merayakan orang-orang di balik Viro — penganyam, insinyur, dan pemasang — dengan para tamu mengenakan tenun ikat Indonesia.</p>'],
            ['menganyam-kembali-indonesia', $craft, 'Menganyam kembali Indonesia: weaving training in Cakung', 'Menganyam kembali Indonesia: pelatihan menganyam di Cakung', 'Teaching weaving skills to residents of Rusun Tipar Cakung, Jakarta.', 'Melatih keterampilan menganyam bagi warga Rusun Tipar Cakung, Jakarta.', 'noema-swing', '2024-08-10',
                '<p>Weaving is at the heart of Viro. In 2024 our artisans ran a weaving training programme with residents of Rusun Tipar Cakung in East Jakarta, sharing the anyaman techniques used in ViroSurface and ViroLiving pieces.</p><p>The programme is part of our commitment to keep Indonesian weaving alive — and to create skilled work close to home.</p>',
                '<p>Menganyam adalah inti dari Viro. Pada 2024 para perajin kami mengadakan pelatihan menganyam bersama warga Rusun Tipar Cakung di Jakarta Timur, berbagi teknik anyaman yang digunakan pada ViroSurface dan ViroLiving.</p><p>Program ini adalah bagian dari komitmen kami menjaga tradisi anyaman Indonesia — dan menciptakan pekerjaan terampil di dekat rumah.</p>'],
        ];
        foreach ($posts as [$slug, $cat, $en, $id, $exEn, $exId, $img, $date, $bodyEn, $bodyId]) {
            $p = Post::create(['slug' => $slug, 'post_category_id' => $cat->id, 'author_id' => $author?->id, 'title' => $this->t($en, $id), 'excerpt' => $this->t($exEn, $exId), 'body' => $this->t($bodyEn, $bodyId), 'status' => 'published', 'published_at' => $date, 'tags' => ['viro']]);
            $this->attach($p, 'cover', [$img]);
        }
    }

    /* ------------------------------------------------------------------ pages */

    protected function pages(): void
    {
        $A = fn ($s) => $this->asset($s);
        $home = [
            'en' => [
                ['type' => 'hero', 'data' => ['eyebrow' => 'Viro · Since 1998', 'title' => 'Nature, *engineered* to last.', 'subtitle' => 'Engineering sustainability. Crafting tropical nuance. Materials, structures and living — one ecosystem, one standard.', 'image' => $A('waldorf-aerial'), 'cta_label' => 'Explore the ecosystem', 'cta_url' => '#ecosystem', 'cta2_label' => 'See projects', 'cta2_url' => 'projects', 'caption' => 'Waldorf Astoria Maldives', 'layout' => 'full']],
                ['type' => 'statement', 'data' => ['eyebrow' => 'Who we are', 'text' => 'For more than 25 years, Viro has turned the look and feel of *tropical craft* into materials that survive sun, salt and storms — from Disney parks to Maldivian islands.', 'cta_label' => 'Our story', 'cta_url' => 'about', 'theme' => 'paper']],
                ['type' => 'ecosystem', 'data' => ['eyebrow' => 'The ecosystem', 'heading' => 'One master brand. *Four ways in.*']],
                ['type' => 'projects', 'data' => ['eyebrow' => 'Selected projects', 'heading' => 'Built with Viro, *around the world.*', 'text' => 'Resorts, theme parks and pavilions on five continents.', 'source' => 'featured', 'limit' => 8, 'layout' => 'horizontal']],
                ['type' => 'stats', 'data' => ['eyebrow' => 'Viro in numbers', 'heading' => 'Craft, *at scale.*', 'items' => [['value' => 1998, 'suffix' => '', 'label' => 'Year Viro was launched by PT Polymindo Permata'], ['value' => 12, 'suffix' => '+', 'label' => 'Countries with Viro installations'], ['value' => 100, 'suffix' => '%', 'label' => 'Recyclable materials'], ['value' => 4, 'suffix' => '', 'label' => 'Brands in one ecosystem']], 'theme' => 'cream']],
                ['type' => 'value_chain', 'data' => ['eyebrow' => 'How it fits together', 'heading' => 'From fibre to *finished place.*', 'text' => 'ViroBuild makes the material. ViroFab builds with it. ViroLiving brings it home. Viro Experience shows the whole chain in one place.']],
                ['type' => 'weave', 'data' => ['style' => 'brown', 'mode' => 'step', 'caption' => 'The Weave — anyaman, in line form']],
                ['type' => 'image_text', 'data' => ['eyebrow' => 'Menganyam kembali Indonesia', 'heading' => 'Woven by hand. *Engineered* to endure.', 'body' => '<p>Every Viro surface begins with the anyaman — the basket weave found across the Indonesian archipelago. Our artisans weave it; our engineers make it last.</p><p>That is what we call <em>archineering</em>: architecture and engineering, with craft at the centre.</p>', 'image' => $A('osaka-pavilion-vortex'), 'cta_label' => 'Sustainability & craft', 'cta_url' => 'sustainability', 'theme' => 'paper']],
                ['type' => 'products', 'data' => ['eyebrow' => 'Materials', 'heading' => 'Three materials. *Endless forms.*', 'text' => 'Thatch, wood and weave — the ViroBuild range.', 'products' => [], 'theme' => 'cream']],
                ['type' => 'quote', 'data' => ['quote' => 'One ecosystem. One standard. One Viro.', 'author' => 'Viro', 'role' => 'Brand promise', 'theme' => 'dark']],
                ['type' => 'journal', 'data' => ['eyebrow' => 'Journal', 'heading' => 'News from the *workshop.*', 'limit' => 3]],
                ['type' => 'faq', 'data' => ['eyebrow' => 'FAQ', 'heading' => 'Questions, *answered.*', 'group' => 'general']],
                ['type' => 'cta', 'data' => ['eyebrow' => 'Start a project', 'heading' => 'Let’s build something *that lasts.*', 'text' => 'Tell us about your project or request samples — our team usually replies within two working days.', 'primary_label' => 'Start a project', 'primary_url' => 'contact?type=project', 'secondary_label' => 'Request samples', 'secondary_url' => 'contact?type=sample']],
            ],
            'id' => [
                ['type' => 'hero', 'data' => ['eyebrow' => 'Viro · Sejak 1998', 'title' => 'Alam, *direkayasa* untuk bertahan.', 'subtitle' => 'Merekayasa keberlanjutan. Menghadirkan nuansa tropis. Material, struktur, dan gaya hidup — satu ekosistem, satu standar.', 'image' => $A('waldorf-aerial'), 'cta_label' => 'Jelajahi ekosistem', 'cta_url' => '#ecosystem', 'cta2_label' => 'Lihat proyek', 'cta2_url' => 'projects', 'caption' => 'Waldorf Astoria Maldives', 'layout' => 'full']],
                ['type' => 'statement', 'data' => ['eyebrow' => 'Tentang kami', 'text' => 'Selama lebih dari 25 tahun, Viro mengubah tampilan dan rasa *kriya tropis* menjadi material yang tahan matahari, garam, dan badai — dari taman Disney hingga pulau-pulau Maladewa.', 'cta_label' => 'Cerita kami', 'cta_url' => 'about', 'theme' => 'paper']],
                ['type' => 'ecosystem', 'data' => ['eyebrow' => 'Ekosistem', 'heading' => 'Satu master brand. *Empat pintu masuk.*']],
                ['type' => 'projects', 'data' => ['eyebrow' => 'Proyek pilihan', 'heading' => 'Dibangun dengan Viro, *di seluruh dunia.*', 'text' => 'Resor, taman hiburan, dan paviliun di lima benua.', 'source' => 'featured', 'limit' => 8, 'layout' => 'horizontal']],
                ['type' => 'stats', 'data' => ['eyebrow' => 'Viro dalam angka', 'heading' => 'Kriya, *dalam skala besar.*', 'items' => [['value' => 1998, 'suffix' => '', 'label' => 'Tahun Viro diluncurkan oleh PT Polymindo Permata'], ['value' => 12, 'suffix' => '+', 'label' => 'Negara dengan instalasi Viro'], ['value' => 100, 'suffix' => '%', 'label' => 'Material dapat didaur ulang'], ['value' => 4, 'suffix' => '', 'label' => 'Brand dalam satu ekosistem']], 'theme' => 'cream']],
                ['type' => 'value_chain', 'data' => ['eyebrow' => 'Bagaimana semuanya terhubung', 'heading' => 'Dari serat hingga *ruang jadi.*', 'text' => 'ViroBuild membuat materialnya. ViroFab membangun dengannya. ViroLiving membawanya pulang. Viro Experience menampilkan seluruh rantainya di satu tempat.']],
                ['type' => 'weave', 'data' => ['style' => 'brown', 'mode' => 'step', 'caption' => 'The Weave — anyaman dalam bentuk garis']],
                ['type' => 'image_text', 'data' => ['eyebrow' => 'Menganyam kembali Indonesia', 'heading' => 'Dianyam tangan. *Direkayasa* untuk bertahan.', 'body' => '<p>Setiap permukaan Viro berawal dari anyaman — pola keranjang yang ditemukan di seluruh Nusantara. Perajin kami menganyamnya; insinyur kami membuatnya tahan lama.</p><p>Itulah yang kami sebut <em>archineering</em>: arsitektur dan rekayasa, dengan kriya sebagai pusatnya.</p>', 'image' => $A('osaka-pavilion-vortex'), 'cta_label' => 'Keberlanjutan & kriya', 'cta_url' => 'sustainability', 'theme' => 'paper']],
                ['type' => 'products', 'data' => ['eyebrow' => 'Material', 'heading' => 'Tiga material. *Bentuk tanpa batas.*', 'text' => 'Alang-alang, kayu, dan anyaman — rangkaian ViroBuild.', 'products' => [], 'theme' => 'cream']],
                ['type' => 'quote', 'data' => ['quote' => 'Satu ekosistem. Satu standar. Satu Viro.', 'author' => 'Viro', 'role' => 'Janji brand', 'theme' => 'dark']],
                ['type' => 'journal', 'data' => ['eyebrow' => 'Jurnal', 'heading' => 'Kabar dari *bengkel.*', 'limit' => 3]],
                ['type' => 'faq', 'data' => ['eyebrow' => 'FAQ', 'heading' => 'Pertanyaan, *terjawab.*', 'group' => 'general']],
                ['type' => 'cta', 'data' => ['eyebrow' => 'Mulai proyek', 'heading' => 'Mari bangun sesuatu *yang bertahan.*', 'text' => 'Ceritakan proyek Anda atau minta sampel — tim kami biasanya membalas dalam dua hari kerja.', 'primary_label' => 'Mulai proyek', 'primary_url' => 'contact?type=project', 'secondary_label' => 'Minta sampel', 'secondary_url' => 'contact?type=sample']],
            ],
        ];
        $home['en'][2]['data']['heading'] = 'One master brand. *Four ways in.*';
        $pg = Page::create(['slug' => 'home', 'title' => $this->t('Home', 'Beranda'), 'blocks' => $home, 'sort' => 0, 'summary' => Setting::get('llms_summary')]);
        $this->attach($pg, 'cover', ['waldorf-aerial']);

        $about = [
            'en' => [
                ['type' => 'hero', 'data' => ['eyebrow' => 'About Viro', 'title' => 'Archineering, *since 1998.*', 'subtitle' => 'A family of brands built on one idea: the beauty of tropical craft, engineered to last.', 'image' => $A('salone-2026-team'), 'layout' => 'full']],
                ['type' => 'statement', 'data' => ['eyebrow' => 'Our essence', 'text' => 'Nature, *engineered* to last. We are precise, warm, grounded and quietly premium — and we measure ourselves by what still looks beautiful years after handover.']],
                ['type' => 'text', 'data' => ['eyebrow' => 'Our story', 'heading' => 'From all-weather wicker to *a global ecosystem.*', 'body' => '<p>PT Polymindo Permata launched Viro in 1998 to serve the furniture and tropical building industry with a newly developed material: all-weather wicker and thatch. What began in a workshop in Tangerang now crowns resort villas in the Maldives, theme-park lands in the United States and China, and national pavilions at world expos.</p><p>Today Viro is organised as one master brand with ViroBuild, ViroFab, ViroLiving and the Viro Experience venues — one ecosystem, one standard.</p>']],
                ['type' => 'facts', 'data' => ['eyebrow' => 'At a glance', 'heading' => 'Viro, *in short.*', 'summary' => 'Viro is an Indonesian maker of engineered tropical materials and the master brand of PT Polymindo Permata, Tangerang.', 'items' => [['label' => 'Company', 'value' => 'PT Polymindo Permata'], ['label' => 'Founded', 'value' => '1998'], ['label' => 'Headquarters', 'value' => 'Tangerang, Banten, Indonesia'], ['label' => 'Brands', 'value' => 'ViroBuild · ViroFab · ViroLiving · Viro Experience'], ['label' => 'Materials', 'value' => 'ViroThatch · ViroWood · ViroSurface'], ['label' => 'Markets', 'value' => 'Hospitality, theme parks, exhibitions, retail, public spaces']]]],
                ['type' => 'timeline', 'data' => ['eyebrow' => 'Milestones', 'heading' => 'Selected *moments.*', 'items' => [['year' => '1998', 'title' => 'Viro is launched', 'text' => 'PT Polymindo Permata introduces all-weather wicker and synthetic thatch.'], ['year' => '2015', 'title' => 'Expo Milano', 'text' => 'Woven façade for the Indonesia Pavilion.'], ['year' => '2017', 'title' => 'Pandora – The World of Avatar', 'text' => 'Thatch and woven textures for Disney’s Animal Kingdom.'], ['year' => '2018', 'title' => 'Maldives', 'text' => 'Waldorf Astoria Ithaafushi and InterContinental Maamunagau.'], ['year' => '2024', 'title' => 'Pavilion by Viro', 'text' => 'Our first experience venue opens in Tangerang.'], ['year' => '2025', 'title' => 'Expo 2025 Osaka', 'text' => 'Woven vortex columns for the Indonesia Pavilion.'], ['year' => '2026', 'title' => 'Salone del Mobile', 'text' => 'A thatched amphitheatre for Indonesian design in Milan.']]]],
                ['type' => 'ecosystem', 'data' => ['eyebrow' => 'The ecosystem', 'heading' => 'One master brand. *Four ways in.*']],
                ['type' => 'cta', 'data' => ['eyebrow' => 'Work with us', 'heading' => 'Let’s *talk.*', 'primary_label' => 'Contact us', 'primary_url' => 'contact']],
            ],
            'id' => [
                ['type' => 'hero', 'data' => ['eyebrow' => 'Tentang Viro', 'title' => 'Archineering, *sejak 1998.*', 'subtitle' => 'Keluarga brand yang dibangun di atas satu gagasan: keindahan kriya tropis, direkayasa untuk bertahan.', 'image' => $A('salone-2026-team'), 'layout' => 'full']],
                ['type' => 'statement', 'data' => ['eyebrow' => 'Esensi kami', 'text' => 'Alam, *direkayasa* untuk bertahan. Kami presisi, hangat, membumi, dan premium dengan tenang — dan kami mengukur diri dari apa yang tetap indah bertahun-tahun setelah serah terima.']],
                ['type' => 'text', 'data' => ['eyebrow' => 'Cerita kami', 'heading' => 'Dari anyaman segala cuaca menjadi *ekosistem global.*', 'body' => '<p>PT Polymindo Permata meluncurkan Viro pada 1998 untuk melayani industri furnitur dan bangunan tropis dengan material baru: anyaman dan alang-alang segala cuaca. Berawal dari bengkel di Tangerang, kini Viro menghiasi vila resor di Maladewa, taman hiburan di Amerika Serikat dan Tiongkok, serta paviliun nasional di pameran dunia.</p><p>Kini Viro tersusun sebagai satu master brand bersama ViroBuild, ViroFab, ViroLiving, dan venue Viro Experience — satu ekosistem, satu standar.</p>']],
                ['type' => 'facts', 'data' => ['eyebrow' => 'Sekilas', 'heading' => 'Viro, *singkatnya.*', 'summary' => 'Viro adalah produsen material tropis rekayasa asal Indonesia dan master brand PT Polymindo Permata, Tangerang.', 'items' => [['label' => 'Perusahaan', 'value' => 'PT Polymindo Permata'], ['label' => 'Berdiri', 'value' => '1998'], ['label' => 'Kantor pusat', 'value' => 'Tangerang, Banten, Indonesia'], ['label' => 'Brand', 'value' => 'ViroBuild · ViroFab · ViroLiving · Viro Experience'], ['label' => 'Material', 'value' => 'ViroThatch · ViroWood · ViroSurface'], ['label' => 'Pasar', 'value' => 'Perhotelan, taman hiburan, pameran, ritel, ruang publik']]]],
                ['type' => 'timeline', 'data' => ['eyebrow' => 'Tonggak', 'heading' => 'Momen *pilihan.*', 'items' => [['year' => '1998', 'title' => 'Viro diluncurkan', 'text' => 'PT Polymindo Permata memperkenalkan anyaman segala cuaca dan alang-alang sintetis.'], ['year' => '2015', 'title' => 'Expo Milano', 'text' => 'Fasad anyaman untuk Paviliun Indonesia.'], ['year' => '2017', 'title' => 'Pandora – The World of Avatar', 'text' => 'Alang-alang dan tekstur anyaman untuk Disney’s Animal Kingdom.'], ['year' => '2018', 'title' => 'Maladewa', 'text' => 'Waldorf Astoria Ithaafushi dan InterContinental Maamunagau.'], ['year' => '2024', 'title' => 'Pavilion by Viro', 'text' => 'Venue pengalaman pertama kami dibuka di Tangerang.'], ['year' => '2025', 'title' => 'Expo 2025 Osaka', 'text' => 'Kolom pusaran anyaman untuk Paviliun Indonesia.'], ['year' => '2026', 'title' => 'Salone del Mobile', 'text' => 'Amfiteater beratap alang-alang untuk desain Indonesia di Milan.']]]],
                ['type' => 'ecosystem', 'data' => ['eyebrow' => 'Ekosistem', 'heading' => 'Satu master brand. *Empat pintu masuk.*']],
                ['type' => 'cta', 'data' => ['eyebrow' => 'Bekerja sama', 'heading' => 'Mari *bicara.*', 'primary_label' => 'Hubungi kami', 'primary_url' => 'contact']],
            ],
        ];
        Page::create(['slug' => 'about', 'title' => $this->t('About Viro', 'Tentang Viro'), 'blocks' => $about, 'sort' => 1]);

        $sus = [
            'en' => [
                ['type' => 'hero', 'data' => ['eyebrow' => 'Sustainability & craft', 'title' => 'Made to last. *Made to loop.*', 'subtitle' => 'The most sustainable roof is the one you don’t have to replace.', 'image' => $A('potato-head-weave-cloud-walk'), 'layout' => 'split']],
                ['type' => 'stats', 'data' => ['items' => [['value' => 100, 'suffix' => '%', 'label' => 'Recyclable materials'], ['value' => 0, 'suffix' => '', 'label' => 'Seasonal re-thatching needed'], ['value' => 1998, 'suffix' => '', 'label' => 'Weaving since']]]],
                ['type' => 'image_text', 'data' => ['eyebrow' => 'Longevity', 'heading' => 'Durability is *sustainability.*', 'body' => '<p>Natural thatch in tropical resorts often needs replacing every few years — cutting, transporting and burning tonnes of material. Viro materials are engineered to keep their shape and colour for many years, reducing replacement cycles and site waste.</p>', 'image' => $A('intercontinental-aerial')]],
                ['type' => 'image_text', 'data' => ['eyebrow' => 'Circularity', 'heading' => '100% *recyclable.*', 'body' => '<p>Our materials are fully recyclable. We are developing take-back and re-processing so that off-cuts and end-of-life roofs can return to the workshop. Detailed data will be published here as it is verified.</p>', 'image' => $A('salone-2026-sawah'), 'reverse' => true]],
                ['type' => 'image_text', 'data' => ['eyebrow' => 'Menganyam kembali Indonesia', 'heading' => 'Keeping *the weave* alive.', 'body' => '<p>Weaving is a living Indonesian heritage. Through our workshop and community programmes, like the 2024 weaving training at Rusun Tipar Cakung, we create skilled work and pass the anyaman on.</p>', 'image' => $A('noema-swing'), 'cta_label' => 'Read the story', 'cta_url' => 'journal/menganyam-kembali-indonesia']],
                ['type' => 'cta', 'data' => ['heading' => 'Specify materials *that last.*', 'primary_label' => 'Request samples', 'primary_url' => 'contact?type=sample']],
            ],
            'id' => [
                ['type' => 'hero', 'data' => ['eyebrow' => 'Keberlanjutan & kriya', 'title' => 'Dibuat untuk bertahan. *Dibuat untuk berputar.*', 'subtitle' => 'Atap paling berkelanjutan adalah atap yang tidak perlu diganti.', 'image' => $A('potato-head-weave-cloud-walk'), 'layout' => 'split']],
                ['type' => 'stats', 'data' => ['items' => [['value' => 100, 'suffix' => '%', 'label' => 'Material dapat didaur ulang'], ['value' => 0, 'suffix' => '', 'label' => 'Penggantian atap musiman'], ['value' => 1998, 'suffix' => '', 'label' => 'Menganyam sejak']]]],
                ['type' => 'image_text', 'data' => ['eyebrow' => 'Ketahanan', 'heading' => 'Tahan lama adalah *berkelanjutan.*', 'body' => '<p>Alang-alang alami di resor tropis sering perlu diganti setiap beberapa tahun — memotong, mengangkut, dan membakar berton-ton material. Material Viro direkayasa untuk mempertahankan bentuk dan warnanya selama bertahun-tahun, mengurangi siklus penggantian dan limbah di lokasi.</p>', 'image' => $A('intercontinental-aerial')]],
                ['type' => 'image_text', 'data' => ['eyebrow' => 'Sirkularitas', 'heading' => '100% *dapat didaur ulang.*', 'body' => '<p>Material kami sepenuhnya dapat didaur ulang. Kami sedang mengembangkan program pengambilan kembali dan pengolahan ulang agar sisa potongan dan atap yang habis masa pakainya dapat kembali ke bengkel. Data rinci akan diterbitkan di sini setelah diverifikasi.</p>', 'image' => $A('salone-2026-sawah'), 'reverse' => true]],
                ['type' => 'image_text', 'data' => ['eyebrow' => 'Menganyam kembali Indonesia', 'heading' => 'Menjaga *anyaman* tetap hidup.', 'body' => '<p>Menganyam adalah warisan Indonesia yang hidup. Melalui bengkel dan program komunitas kami, seperti pelatihan menganyam 2024 di Rusun Tipar Cakung, kami menciptakan pekerjaan terampil dan mewariskan anyaman.</p>', 'image' => $A('noema-swing'), 'cta_label' => 'Baca ceritanya', 'cta_url' => 'journal/menganyam-kembali-indonesia']],
                ['type' => 'cta', 'data' => ['heading' => 'Pilih material *yang bertahan.*', 'primary_label' => 'Minta sampel', 'primary_url' => 'contact?type=sample']],
            ],
        ];
        Page::create(['slug' => 'sustainability', 'title' => $this->t('Sustainability', 'Keberlanjutan'), 'blocks' => $sus, 'sort' => 2]);

        foreach ([
            ['projects', 'Projects around *the world*', 'Proyek di *seluruh dunia*', 'Resorts, theme parks, pavilions and public spaces built with Viro materials.', 'Resor, taman hiburan, paviliun, dan ruang publik yang dibangun dengan material Viro.'],
            ['products', 'Materials, *engineered*', 'Material yang *direkayasa*', 'Synthetic thatch, engineered wood, woven surfaces and the structures and pieces made from them.', 'Alang-alang sintetis, kayu rekayasa, permukaan anyaman, serta struktur dan karya yang dibuat darinya.'],
            ['journal', 'The Viro *Journal*', 'Jurnal *Viro*', 'News, projects and stories from the workshop.', 'Berita, proyek, dan cerita dari bengkel.'],
            ['contact', 'Let’s *talk.*', 'Mari *bicara.*', 'Projects, samples, partnerships or a visit — tell us what you have in mind.', 'Proyek, sampel, kemitraan, atau kunjungan — ceritakan kepada kami.'],
        ] as $i => [$slug, $en, $id, $iEn, $iId]) {
            Page::create(['slug' => $slug, 'title' => $this->t($en, $id), 'intro' => $this->t($iEn, $iId), 'blocks' => ['en' => [], 'id' => []], 'sort' => 3 + $i]);
        }
        Page::create(['slug' => 'privacy', 'title' => $this->t('Privacy policy', 'Kebijakan privasi'), 'intro' => $this->t('How Viro handles the information you share with us.', 'Bagaimana Viro mengelola informasi yang Anda bagikan.'), 'sort' => 9,
            'blocks' => ['en' => [['type' => 'text', 'data' => ['heading' => 'Draft', 'body' => '<p>This privacy policy is a placeholder and must be replaced with the approved legal text before launch. Enquiries submitted through this site are stored securely in the Viro CMS and used only to respond to you.</p>']]], 'id' => [['type' => 'text', 'data' => ['heading' => 'Draf', 'body' => '<p>Kebijakan privasi ini adalah teks sementara dan harus diganti dengan teks hukum yang disetujui sebelum peluncuran. Permintaan yang dikirim melalui situs ini disimpan dengan aman di CMS Viro dan hanya digunakan untuk menanggapi Anda.</p>']]]]]);
    }

    protected function menus(): void
    {
        $i = fn ($en, $id, $url) => ['label' => ['en' => $en, 'id' => $id], 'url' => $url];
        Menu::create(['location' => 'header', 'name' => 'Main navigation', 'items' => [
            $i('ViroBuild', 'ViroBuild', 'virobuild'), $i('ViroFab', 'ViroFab', 'virofab'), $i('ViroLiving', 'ViroLiving', 'viroliving'), $i('Experience', 'Experience', 'experience'),
            $i('Projects', 'Proyek', 'projects'), $i('About', 'Tentang', 'about'),
        ]]);
        Menu::create(['location' => 'footer', 'name' => 'Footer — company', 'items' => [
            $i('About', 'Tentang', 'about'), $i('Projects', 'Proyek', 'projects'), $i('Materials', 'Material', 'products'), $i('Sustainability', 'Keberlanjutan', 'sustainability'), $i('Journal', 'Jurnal', 'journal'), $i('Contact', 'Kontak', 'contact'),
        ]]);
        Menu::create(['location' => 'footer_legal', 'name' => 'Footer — legal', 'items' => [$i('Privacy', 'Privasi', 'privacy')]]);
    }

    protected function seo(): void
    {
        $kp = [
            [Page::where('slug', 'home')->first(), ['en' => 'tropical architectural materials', 'id' => 'material arsitektur tropis'], ['en' => 'Viro — Tropical architectural materials, engineered to last', 'id' => 'Viro — Material arsitektur tropis yang tahan lama'], ['en' => 'Viro engineers tropical architectural materials — synthetic thatch, engineered wood and woven surfaces — and builds with them worldwide. Since 1998.', 'id' => 'Viro merekayasa material arsitektur tropis — alang-alang sintetis, kayu rekayasa, dan anyaman — dan membangun dengannya di seluruh dunia. Sejak 1998.']],
            [Product::where('slug', 'virothatch')->first(), ['en' => 'synthetic thatch', 'id' => 'alang-alang sintetis'], ['en' => 'ViroThatch synthetic thatch roofing — ViroBuild by Viro', 'id' => 'ViroThatch atap alang-alang sintetis — ViroBuild by Viro'], ['en' => 'ViroThatch is synthetic thatch with the look of natural palm, engineered for sun, salt and monsoon rain. 100% recyclable. Request samples.', 'id' => 'ViroThatch adalah alang-alang sintetis dengan tampilan palem alami, tahan matahari, garam, dan hujan. 100% dapat didaur ulang. Minta sampel.']],
            [Brand::where('slug', 'virobuild')->first(), ['en' => 'tropical building materials', 'id' => 'material bangunan tropis'], null, ['en' => 'ViroBuild makes tropical building materials — ViroThatch, ViroWood and ViroSurface — for architects and specifiers. Made in Indonesia since 1998.', 'id' => 'ViroBuild membuat material bangunan tropis — ViroThatch, ViroWood, dan ViroSurface — untuk arsitek dan spesifikator. Dibuat di Indonesia sejak 1998.']],
        ];
        foreach ($kp as [$m, $k, $t, $d]) {
            if (! $m) continue;
            SeoSection::save($m, ['focus_keyphrase' => $k, 'title' => $t ?? [], 'description' => $d, 'is_cornerstone' => true]);
        }
        foreach ([Page::class, Brand::class, Product::class, Project::class, Venue::class, Post::class] as $c) {
            foreach ($c::doesntHave('seo')->get() as $m) {
                SeoSection::save($m, []);
            }
        }
    }
}
