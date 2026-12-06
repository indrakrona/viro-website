<?php

namespace App\Support;

use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Venue;
use Illuminate\Support\Facades\Schema;

/**
 * ViroLiving = Viro's handcraft retail brand: woven homeware and accessories made from Viro's own
 * synthetic fibre, sold on viroliving.com (plus Shopee / Tokopedia). The website sends shoppers there.
 * Idempotent: safe to run on every deploy.
 */
class ViroLivingContent
{
    public const SHOP = 'https://viroliving.com/';

    protected static function t(string $en, string $id): array
    {
        return ['en' => $en, 'id' => $id];
    }

    public static function apply(): void
    {
        if (! Schema::hasTable('brands') || ! Schema::hasColumn('brands', 'shop_url')) {
            return;
        }
        $b = Brand::where('slug', 'viroliving')->first();
        if (! $b) {
            return;
        }
        $t = fn ($en, $id) => self::t($en, $id);

        $b->fill([
            'shop_url' => self::SHOP,
            'website_url' => self::SHOP,
            'tagline' => $t('Handcrafted for *tropical homes.*', 'Kriya tangan untuk *rumah tropis.*'),
            'role_line' => $t('Woven by artisans, from Viro’s own synthetic fibre.', 'Dianyam perajin, dari serat sintetis milik Viro.'),
            'audience' => $t('Shop at viroliving.com', 'Belanja di viroliving.com'),
            'intro' => $t(
                'Baskets, tableware and accessories *woven by hand* from the same durable, recyclable fibre that crowns Viro’s resort roofs.',
                'Keranjang, peralatan saji, dan aksesori *dianyam tangan* dari serat tahan lama dan dapat didaur ulang yang sama dengan atap resor Viro.'
            ),
            'body' => $t(
                '<p>ViroLiving is Viro’s home and lifestyle label. Every piece is handcrafted by Indonesian artisans and communities using Viro’s own synthetic fibre — long-lasting, weather-resistant, non-toxic and fully recyclable, so it works indoors and out.</p><h2>Stylish, durable, sustainable</h2><p>The collection covers storage and organising, tableware and serveware, and fashion and accessories: modern tropical designs made to be used every day and to last.</p><h2>Where to buy</h2><p>Shop the full collection at <a href="https://viroliving.com/" target="_blank" rel="noopener">viroliving.com</a>, on Shopee and Tokopedia, or visit the ViroPavilion showroom at Indonesia Design District, PIK 2.</p>',
                '<p>ViroLiving adalah label rumah dan gaya hidup Viro. Setiap karya dibuat tangan oleh perajin dan komunitas Indonesia menggunakan serat sintetis milik Viro — tahan lama, tahan cuaca, tidak beracun, dan sepenuhnya dapat didaur ulang, sehingga cocok untuk dalam dan luar ruangan.</p><h2>Stylish, tahan lama, berkelanjutan</h2><p>Koleksinya meliputi penyimpanan dan penataan, peralatan makan dan saji, serta fesyen dan aksesori: desain tropis modern untuk dipakai setiap hari dan bertahan lama.</p><h2>Tempat membeli</h2><p>Belanja koleksi lengkap di <a href="https://viroliving.com/" target="_blank" rel="noopener">viroliving.com</a>, di Shopee dan Tokopedia, atau kunjungi showroom ViroPavilion di Indonesia Design District, PIK 2.</p>'
            ),
            'summary' => $t(
                'ViroLiving is Viro’s handcraft home and lifestyle brand: storage, tableware and fashion accessories handwoven by Indonesian artisans from Viro’s durable, recyclable synthetic fibre, sold at viroliving.com, Shopee and Tokopedia.',
                'ViroLiving adalah brand kriya rumah dan gaya hidup Viro: penyimpanan, peralatan saji, dan aksesori fesyen yang dianyam perajin Indonesia dari serat sintetis Viro yang tahan lama dan dapat didaur ulang, dijual di viroliving.com, Shopee, dan Tokopedia.'
            ),
            'pillars' => [
                'en' => [['title' => 'Handcrafted', 'text' => 'Woven by Indonesian artisans and communities.'], ['title' => 'Durable', 'text' => 'Weather-resistant fibre for indoors and out.'], ['title' => 'Sustainable', 'text' => 'Non-toxic and fully recyclable.']],
                'id' => [['title' => 'Buatan tangan', 'text' => 'Dianyam oleh perajin dan komunitas Indonesia.'], ['title' => 'Tahan lama', 'text' => 'Serat tahan cuaca untuk dalam dan luar ruangan.'], ['title' => 'Berkelanjutan', 'text' => 'Tidak beracun dan sepenuhnya dapat didaur ulang.']],
            ],
            'facts' => [
                'en' => [['label' => 'Shop', 'value' => 'viroliving.com · Shopee · Tokopedia'], ['label' => 'Showroom', 'value' => 'ViroPavilion, IDD PIK 2'], ['label' => 'Made by', 'value' => 'Indonesian artisans'], ['label' => 'Material', 'value' => 'Viro synthetic fibre, fully recyclable']],
                'id' => [['label' => 'Belanja', 'value' => 'viroliving.com · Shopee · Tokopedia'], ['label' => 'Showroom', 'value' => 'ViroPavilion, IDD PIK 2'], ['label' => 'Dibuat oleh', 'value' => 'Perajin Indonesia'], ['label' => 'Material', 'value' => 'Serat sintetis Viro, dapat didaur ulang']],
            ],
            'social' => [
                ['label' => 'Instagram', 'url' => 'https://www.instagram.com/viroliving/'],
                ['label' => 'Shopee', 'url' => 'https://shopee.co.id/viroliving'],
                ['label' => 'Tokopedia', 'url' => 'https://www.tokopedia.com/viroforms'],
            ],
            'products_heading' => $t('Shop the *collection.*', 'Belanja *koleksinya.*'),
            'cta_heading' => $t('Bring the weave *home.*', 'Bawa anyamannya *pulang.*'),
            'cta_text' => $t('Shop the full ViroLiving collection online, or see and touch it at the ViroPavilion showroom in PIK 2.', 'Belanja koleksi lengkap ViroLiving secara online, atau lihat dan sentuh langsung di showroom ViroPavilion, PIK 2.'),
            'cta_label' => $t('Shop at viroliving.com', 'Belanja di viroliving.com'),
            'cta_url' => self::SHOP,
            'cta2_label' => $t('Visit the showroom', 'Kunjungi showroom'),
            'cta2_url' => 'experience/pavilion',
        ])->save();

        // Products = the three collections on viroliving.com, each linking out to the shop
        $cat = ProductCategory::firstOrCreate(['slug' => 'homeware'], ['name' => $t('Homeware', 'Perabot rumah')]);
        Product::where('slug', 'viroliving-collection')->delete();
        $collections = [
            ['viroliving-storage', 'Storage & Organizing', 'Penyimpanan & Penataan', 'Woven baskets, boxes and organisers for a calm, tidy home.', 'Keranjang, kotak, dan organizer anyaman untuk rumah yang rapi dan tenang.', 'Baskets, boxes, laundry hampers, organisers'],
            ['viroliving-tableware', 'Tableware & Serveware', 'Peralatan Makan & Saji', 'Placemats, trays and serving pieces with a tropical, handwoven touch.', 'Alas piring, nampan, dan perlengkapan saji dengan sentuhan anyaman tropis.', 'Placemats, trays, bread baskets, coasters'],
            ['viroliving-fashion', 'Fashion & Accessories', 'Fesyen & Aksesori', 'Handwoven bags and accessories made to be carried every day.', 'Tas dan aksesori anyaman tangan untuk dipakai setiap hari.', 'Bags, totes, pouches, accessories'],
        ];
        foreach ($collections as $i => [$slug, $en, $id, $exEn, $exId, $apps]) {
            $p = Product::firstOrNew(['slug' => $slug]);
            $p->fill([
                'brand_id' => $b->id, 'product_category_id' => $cat->id, 'name' => 'ViroLiving '.$en, 'sort' => 10 + $i, 'is_active' => true,
                'shop_url' => self::SHOP,
                'tagline' => $t($exEn, $exId),
                'excerpt' => $t($exEn.' Handcrafted from Viro’s own synthetic fibre.', $exId.' Dibuat tangan dari serat sintetis milik Viro.'),
                'body' => $t(
                    "<p>The {$en} collection is woven by Indonesian artisans from Viro’s durable, weather-resistant and fully recyclable synthetic fibre — easy to clean and made for everyday use, indoors and out.</p><p>Browse current designs, colours and prices at <a href=\"https://viroliving.com/\" target=\"_blank\" rel=\"noopener\">viroliving.com</a>.</p>",
                    "<p>Koleksi {$id} dianyam oleh perajin Indonesia dari serat sintetis Viro yang tahan lama, tahan cuaca, dan sepenuhnya dapat didaur ulang — mudah dibersihkan dan dibuat untuk dipakai setiap hari, di dalam maupun luar ruangan.</p><p>Lihat desain, warna, dan harga terbaru di <a href=\"https://viroliving.com/\" target=\"_blank\" rel=\"noopener\">viroliving.com</a>.</p>"
                ),
                'summary' => $t("ViroLiving {$en} is a collection of handwoven products made from Viro synthetic fibre, sold at viroliving.com.", "ViroLiving {$id} adalah koleksi produk anyaman tangan dari serat sintetis Viro, dijual di viroliving.com."),
                'applications' => $t($apps, $apps),
                'specs' => [
                    'en' => [['label' => 'Material', 'value' => 'Viro synthetic fibre'], ['label' => 'Made by', 'value' => 'Indonesian artisans'], ['label' => 'Use', 'value' => 'Indoor & outdoor'], ['label' => 'Care', 'value' => 'Wipe clean'], ['label' => 'Recyclability', 'value' => 'Fully recyclable']],
                    'id' => [['label' => 'Material', 'value' => 'Serat sintetis Viro'], ['label' => 'Dibuat oleh', 'value' => 'Perajin Indonesia'], ['label' => 'Penggunaan', 'value' => 'Dalam & luar ruangan'], ['label' => 'Perawatan', 'value' => 'Cukup dilap'], ['label' => 'Daur ulang', 'value' => 'Sepenuhnya dapat didaur ulang']],
                ],
            ])->save();
        }

        // ViroPavilion showroom (per viroliving.com)
        if ($v = Venue::where('slug', 'pavilion')->first()) {
            $v->fill([
                'address' => 'Indonesia Design District (IDD) PIK 2, Jl. MH. Thamrin 61, Blok Rasuna Said, Unit S11, Kosambi',
                'city' => 'Tangerang, Banten 15214',
                'country' => 'Indonesia',
                'opening_hours' => $t("Daily, 10:00–21:00", "Setiap hari, 10.00–21.00"),
                'phone' => '+62 811 8127 462',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query='.urlencode('Indonesia Design District PIK 2'),
                'lat' => -6.0590, 'lng' => 106.6890,
                'summary' => $t(
                    'Pavilion by Viro (ViroPavilion) is Viro’s showroom at Indonesia Design District, PIK 2, Tangerang, showing ViroBuild materials, ViroFab structures and the ViroLiving handcraft collection. Open daily 10:00–21:00.',
                    'Pavilion by Viro (ViroPavilion) adalah showroom Viro di Indonesia Design District, PIK 2, Tangerang, menampilkan material ViroBuild, struktur ViroFab, dan koleksi kriya ViroLiving. Buka setiap hari 10.00–21.00.'
                ),
                'body' => $t(
                    '<p>Walk through full-scale roofs, woven ceilings and finished interiors, compare textures in natural light, shop the ViroLiving handcraft collection and sit down with our team to plan your project.</p>',
                    '<p>Jelajahi atap skala penuh, plafon anyaman, dan interior jadi, bandingkan tekstur dalam cahaya alami, belanja koleksi kriya ViroLiving, dan diskusikan proyek Anda bersama tim kami.</p>'
                ),
            ])->save();
        }
    }
}
