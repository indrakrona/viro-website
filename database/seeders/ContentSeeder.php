<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Collection;
use App\Models\Faq;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Launch content for viroliving.com (EN primary, ID secondary): settings, collections, the catalogue
 * from the official Tokopedia / Shopee stores, pages built from the shared Viro block system, FAQs and menus.
 * Facts to confirm with Viro are flagged in the CMS (stock levels, bank details, policies).
 */
class ContentSeeder extends Seeder
{
    protected array $assets = [];

    public function run(): void
    {
        $this->settings();
        $this->library();
        $this->catalogue();
        $this->faqs();
        $this->pages();
        $this->menus();
    }

    protected function t(string $en, ?string $id = null): array
    {
        return ['en' => $en, 'id' => $id ?? $en];
    }

    protected function settings(): void
    {
        foreach ([
            'site_name' => 'ViroLiving',
            'legal_name' => 'PT Polymindo Permata',
            'tagline' => $this->t('Handcrafted for tropical homes.', 'Kriya tangan untuk rumah tropis.'),
            'whatsapp' => '+62 811 8127 462',
            'address_street' => 'ViroPavilion, Indonesia Design District PIK 2, Jl. MH. Thamrin 61, Blok Rasuna Said, Unit S11, Kosambi',
            'address_city' => 'Tangerang, Banten 15214',
            'address_region' => 'Banten',
            'address_postal' => '15214',
            'address_country' => 'ID',
            'address_country_name' => 'Indonesia',
            'opening_hours' => $this->t('Showroom open daily, 10.00–21.00', 'Showroom buka setiap hari, 10.00–21.00'),
            'social' => [
                ['label' => 'Instagram', 'url' => 'https://www.instagram.com/viroliving/'],
                ['label' => 'Tokopedia', 'url' => 'https://www.tokopedia.com/viroforms'],
                ['label' => 'Shopee', 'url' => 'https://shopee.co.id/viroliving'],
            ],
            'viro_url' => 'https://viroworld.com',
            'seo_title_template' => '%title% %sep% %sitename%',
            'seo_separator' => '—',
            'seo_home_title' => $this->t('ViroLiving — Handwoven baskets, bags & tableware from Indonesia', 'ViroLiving — Keranjang, tas & peralatan saji anyaman tangan dari Indonesia'),
            'seo_default_description' => $this->t(
                'Shop handwoven storage baskets, market totes, clutches and tableware by ViroLiving — made by Indonesian artisans from Viro’s food-safe, weatherproof and recyclable fibre. Delivery across Indonesia and worldwide.',
                'Belanja keranjang penyimpanan, tas pasar, clutch, dan peralatan saji anyaman tangan ViroLiving — dibuat perajin Indonesia dari serat Viro yang aman untuk makanan, tahan cuaca, dan dapat didaur ulang. Kirim ke seluruh Indonesia dan dunia.'
            ),
            'seo_discourage_indexing' => true,
            'llms_summary' => $this->t('ViroLiving is the homeware and accessories brand of Viro (PT Polymindo Permata, Indonesia): storage baskets, tableware, tote bags and clutches handwoven by Indonesian artisans from Viro’s own synthetic fibre (HDPE), food-contact safe, weatherproof and recyclable. Sold at viroliving.com, on Tokopedia and Shopee, and at the ViroPavilion showroom in PIK 2, Tangerang.'),
            'llms_intro' => $this->t('Prices are in Indonesian rupiah (IDR). ViroLiving delivers across Indonesia (free over Rp 500.000) and internationally.'),
            'free_shipping_threshold' => 500000, 'ship_jabodetabek' => 15000, 'ship_java' => 25000, 'ship_indonesia' => 45000, 'ship_international' => 350000,
            'bank_name' => 'BCA', 'bank_account_name' => 'PT Polymindo Permata',
        ] as $k => $v) {
            Setting::put($k, $v);
        }
    }

    /** Lifestyle photos into the media library (used by page blocks and collection covers). */
    protected function library(): void
    {
        $meta = [
            'hero' => ['Woven totes, baskets and trays in a tropical living room', 'Tote, keranjang, dan nampan anyaman di ruang keluarga tropis'],
            'living' => ['Market totes, clutches and storage baskets on a grey sofa', 'Tas pasar, clutch, dan keranjang penyimpanan di sofa abu-abu'],
            'storage' => ['Storage baskets with folded towels and blankets', 'Keranjang penyimpanan berisi handuk dan selimut'],
            'fruit' => ['Woven fruit baskets on a kitchen table', 'Keranjang buah anyaman di meja dapur'],
            'life-showroom' => ['ViroLiving pieces styled in a living room', 'Produk ViroLiving di ruang keluarga'],
            'duo' => ['Woven crossbody bags hanging on a ladder', 'Tas selempang anyaman tergantung di tangga'],
            'laras-ivory' => ['Ivory woven flap bag on a wooden cabinet', 'Tas lipat anyaman gading di atas lemari kayu'],
            'laras-black' => ['Black woven handbag', 'Tas tangan anyaman hitam'],
            'sora-slate' => ['Grey woven shoulder bag', 'Tas bahu anyaman abu-abu'],
            'sora-tobacco' => ['Tobacco woven shoulder bag', 'Tas bahu anyaman tembakau'],
            'sleeve' => ['Black woven laptop sleeve', 'Sarung laptop anyaman hitam'],
            'sleeve-desk' => ['Woven laptop folio on a desk', 'Folio laptop anyaman di meja kerja'],
        ];
        foreach (glob(database_path('seed-media/photos/*.jpg')) as $file) {
            $slug = basename($file, '.jpg');
            [$en, $id] = $meta[$slug] ?? [Str::headline($slug), Str::headline($slug)];
            $a = Asset::create(['title' => $en, 'folder' => 'ViroLiving', 'alt' => $this->t($en, $id), 'caption' => $this->t($en, $id), 'tags' => ['ViroLiving']]);
            $a->addMedia($file)->preservingOriginal()->toMediaCollection('file');
            $this->assets[$slug] = $a->id;
        }
    }

    protected function catalogue(): void
    {
        $colls = [
            'storage' => ['Storage & Organizing', 'Penyimpanan & Penataan', 'Calm, tidy, *woven.*', 'Rapi, tenang, *teranyam.*', 'Baskets, boxes and organisers for every room — handwoven, wipe-clean and made to last.', 'Keranjang, kotak, dan organizer untuk setiap ruangan — dianyam tangan, mudah dibersihkan, dan tahan lama.', 'storage'],
            'tableware' => ['Tableware & Serveware', 'Peralatan Makan & Saji', 'Set the table, *the tropical way.*', 'Tata meja, *gaya tropis.*', 'Food covers, dishes, tiffins and hampers — food-contact safe and easy to clean.', 'Tudung saji, piring, rantang, dan hampers — aman untuk makanan dan mudah dibersihkan.', 'fruit'],
            'fashion' => ['Fashion & Accessories', 'Fesyen & Aksesori', 'Carry *the weave.*', 'Bawa *anyamannya.*', 'Totes, market baskets, clutches and binders — light, water-resistant and wipe-clean.', 'Tote, keranjang pasar, clutch, dan binder — ringan, tahan air, dan mudah dibersihkan.', 'duo'],
            'home' => ['Home Accents', 'Aksen Rumah', 'Small things, *beautifully made.*', 'Hal kecil, *dibuat indah.*', 'Planters, tissue covers and mats that bring texture to every corner.', 'Pot tanaman, kotak tisu, dan keset yang menghadirkan tekstur di setiap sudut.', 'life-showroom'],
        ];
        $ids = [];
        $sort = 0;
        foreach ($colls as $slug => [$en, $id, $tEn, $tId, $dEn, $dId, $photo]) {
            $c = Collection::create(['slug' => $slug, 'name' => $this->t($en, $id), 'tagline' => $this->t($tEn, $tId), 'description' => $this->t($dEn, $dId), 'sort' => $sort++,
                'summary' => $this->t("ViroLiving {$en}: ".rtrim($dEn, '.').', handwoven in Indonesia from Viro synthetic fibre.')]);
            $f = database_path("seed-media/photos/{$photo}.jpg");
            if (is_file($f)) {
                $c->addMedia($f)->preservingOriginal()->usingFileName("collection-{$slug}.jpg")->withCustomProperties(['alt' => $this->t($en, $id)])->toMediaCollection('cover');
            }
            $ids[$slug] = $c->id;
        }

        $sort = 0;
        foreach (require __DIR__.'/catalogue.php' as $row) {
            [$img, $slug, $coll, $en, $id, $tEn, $tId, $price, $colours, $badge, $featured, $stock] = $row;
            $extra = $row[12] ?? [];
            $sku = 'VL-'.strtoupper(substr($coll, 0, 3)).'-'.str_pad((string) (++$sort), 3, '0', STR_PAD_LEFT);
            $p = Product::create([
                'collection_id' => $ids[$coll], 'slug' => $slug, 'sku' => $sku,
                'name' => $this->t($en, $id), 'tagline' => $this->t($tEn, $tId),
                'description' => $this->t(
                    "<p>{$tEn}</p><p>Handwoven by Indonesian artisans from Viro’s own synthetic fibre: food-contact safe, water- and UV-resistant, and fully recyclable. Wipe clean and use it indoors or on a covered terrace for years.</p>",
                    "<p>{$tId}</p><p>Dianyam tangan oleh perajin Indonesia dari serat sintetis milik Viro: aman untuk makanan, tahan air dan UV, serta sepenuhnya dapat didaur ulang. Cukup dilap, dan gunakan di dalam ruangan atau teras beratap selama bertahun-tahun.</p>"
                ),
                'details' => ['en' => [['label' => 'Material', 'value' => 'Viro synthetic fibre (HDPE)'], ['label' => 'Made in', 'value' => 'Indonesia, by hand']], 'id' => [['label' => 'Material', 'value' => 'Serat sintetis Viro (HDPE)'], ['label' => 'Dibuat di', 'value' => 'Indonesia, buatan tangan']]],
                'summary' => $this->t("{$en} by ViroLiving: ".lcfirst(rtrim($tEn, '.'))." Handwoven in Indonesia from food-safe, recyclable Viro fibre. ".rupiah($price).'.'),
                'colours' => array_map(fn ($c) => ['name' => ['en' => $c[0], 'id' => $c[1]], 'hex' => $c[2]], $colours),
                'price' => $price, 'stock' => $stock, 'badge' => $badge, 'is_featured' => $featured, 'sort' => $sort,
                'weight_grams' => $coll === 'fashion' ? 450 : ($price > 400000 ? 2500 : 800),
                'marketplace_url' => 'https://www.tokopedia.com/viroforms',
            ]);
            $alt = $this->t($en.' — handwoven by ViroLiving', $id.' — anyaman tangan ViroLiving');
            $p->addMedia(database_path("seed-media/products/{$img}.jpg"))->preservingOriginal()->usingFileName("{$slug}.jpg")->withCustomProperties(['alt' => $alt])->toMediaCollection('cover');
            foreach ($extra as $x) {
                $p->addMedia(database_path("seed-media/products/{$x}.jpg"))->preservingOriginal()->usingFileName("{$slug}-2.jpg")->withCustomProperties(['alt' => $alt])->toMediaCollection('gallery');
            }
        }
    }

    protected function faqs(): void
    {
        $f = [
            ['How long does delivery take?', 'Berapa lama pengiriman?', 'Orders are packed within 1–2 working days. Jabodetabek usually arrives in 1–2 days, Java and Bali in 2–4 days, the rest of Indonesia in 3–7 days, and international orders in 7–14 days.', 'Pesanan dikemas dalam 1–2 hari kerja. Jabodetabek biasanya tiba dalam 1–2 hari, Jawa dan Bali 2–4 hari, wilayah lain di Indonesia 3–7 hari, dan pesanan internasional 7–14 hari.'],
            ['Is delivery free?', 'Apakah ongkir gratis?', 'Delivery is free anywhere in Indonesia on orders of Rp 500.000 or more. International delivery is a flat rate shown at checkout.', 'Gratis ongkir ke seluruh Indonesia untuk pesanan Rp 500.000 ke atas. Pengiriman internasional memakai tarif tetap yang ditampilkan saat checkout.'],
            ['How can I pay?', 'Bagaimana cara membayar?', 'By bank transfer, or confirm your order with our team on WhatsApp. QRIS, e-wallets, virtual accounts and cards are added when online payment is switched on.', 'Melalui transfer bank, atau konfirmasi pesanan dengan tim kami via WhatsApp. QRIS, e-wallet, virtual account, dan kartu tersedia saat pembayaran online diaktifkan.'],
            ['What is Viro fibre?', 'Apa itu serat Viro?', 'A synthetic fibre (HDPE) developed by Viro for its architectural thatch and weaves. It is food-contact safe, resists water and UV, keeps its colour and is fully recyclable.', 'Serat sintetis (HDPE) yang dikembangkan Viro untuk atap dan anyaman arsitekturnya. Aman untuk makanan, tahan air dan UV, warnanya awet, dan sepenuhnya dapat didaur ulang.'],
            ['How do I care for my piece?', 'Bagaimana merawat produk saya?', 'Wipe with a damp cloth, or rinse with mild soap and water and dry in the shade. No oiling or special treatment is needed.', 'Lap dengan kain lembap, atau bilas dengan sabun lembut dan air lalu keringkan di tempat teduh. Tidak perlu diminyaki atau perawatan khusus.'],
            ['Can I return an item?', 'Bisakah saya mengembalikan produk?', 'Yes — unused pieces can be returned within 14 days of delivery in Indonesia. Message us on WhatsApp with your order number to arrange it.', 'Bisa — produk yang belum dipakai dapat dikembalikan dalam 14 hari setelah diterima di Indonesia. Hubungi kami via WhatsApp dengan nomor pesanan Anda.'],
            ['Do you make corporate gifts and hampers?', 'Apakah melayani hadiah korporat dan hampers?', 'Yes. We make hampers and corporate gifts in custom colours and quantities. Tell us about your order through the contact page.', 'Ya. Kami membuat hampers dan hadiah korporat dengan warna dan jumlah khusus. Ceritakan kebutuhan Anda melalui halaman kontak.'],
        ];
        foreach ($f as $i => [$qEn, $qId, $aEn, $aId]) {
            Faq::create(['group' => 'general', 'question' => $this->t($qEn, $qId), 'answer' => $this->t($aEn, $aId), 'sort' => $i]);
        }
    }

    protected function pages(): void
    {
        $A = fn ($s) => $this->assets[$s] ?? null;
        $home = [
            'en' => [
                ['type' => 'hero', 'data' => ['eyebrow' => 'ViroLiving · Handwoven in Indonesia', 'title' => 'Handcrafted for *tropical* homes.', 'subtitle' => 'Baskets, tableware and bags woven by Indonesian artisans from Viro’s own fibre — made to be used every day, indoors and out, for years.', 'image' => $A('hero'), 'cta_label' => 'Shop the collection', 'cta_url' => 'shop', 'cta2_label' => 'Our craft', 'cta2_url' => 'our-craft', 'caption' => 'Woven by hand', 'layout' => 'full']],
                ['type' => 'statement', 'data' => ['eyebrow' => 'Woven, not mass-made', 'text' => 'Every ViroLiving piece is woven *by hand* from the same tough, recyclable fibre that crowns Viro’s resort roofs — so it looks like craft and lives like it was engineered.', 'cta_label' => 'How we make it', 'cta_url' => 'our-craft', 'theme' => 'paper']],
                ['type' => 'collections', 'data' => ['eyebrow' => 'Shop by collection', 'heading' => 'Four ways to bring *the weave* home.', 'text' => 'From storage to the dining table, the commute and every corner in between.']],
                ['type' => 'products', 'data' => ['eyebrow' => 'Loved now', 'heading' => 'Bestsellers & *new pieces.*', 'source' => 'featured', 'limit' => 8, 'layout' => 'grid', 'theme' => 'cream']],
                ['type' => 'horizontal', 'data' => ['eyebrow' => 'From fibre to home', 'heading' => 'How a ViroLiving piece *is made.*', 'text' => 'Four steps, many hands, one material that lasts.', 'panels' => [
                    ['image' => $A('storage'), 'title' => 'The fibre', 'text' => 'Viro synthetic fibre — food-safe, weatherproof, recyclable.'],
                    ['image' => $A('living'), 'title' => 'The weave', 'text' => 'Artisans weave each piece by hand, row by row.'],
                    ['image' => $A('fruit'), 'title' => 'The finish', 'text' => 'Edges, handles and labels checked one by one.'],
                    ['image' => $A('life-showroom'), 'title' => 'Your home', 'text' => 'Wipe clean, use indoors or out, keep for years.'],
                ]]],
                ['type' => 'image_text', 'data' => ['eyebrow' => 'Viro fibre', 'heading' => 'Looks like rattan. *Lives* like it was engineered.', 'body' => '<p>ViroLiving is part of Viro, the Indonesian maker of engineered tropical materials since 1998. Our fibre is the same one used on resort roofs in the Maldives — so a basket or a tote shrugs off water, sun and everyday knocks.</p><ul><li>Food-contact safe</li><li>Water- and UV-resistant, keeps its colour</li><li>Wipe clean, no oiling</li><li>Fully recyclable</li></ul>', 'image' => $A('storage'), 'cta_label' => 'Shop storage', 'cta_url' => 'shop/storage', 'theme' => 'paper']],
                ['type' => 'products', 'data' => ['eyebrow' => 'Carry the weave', 'heading' => 'Totes, clutches & *market baskets.*', 'source' => 'collection', 'collection' => Collection::where('slug', 'fashion')->value('id'), 'limit' => 8, 'layout' => 'rail', 'cta_label' => 'Shop fashion', 'cta_url' => 'shop/fashion']],
                ['type' => 'trust', 'data' => []],
                ['type' => 'quote', 'data' => ['quote' => 'Woven by hand. Made to last. For tropical homes.', 'author' => 'ViroLiving', 'role' => 'A Viro brand', 'theme' => 'dark']],
                ['type' => 'faq', 'data' => ['eyebrow' => 'Good to know', 'heading' => 'Questions, *answered.*', 'group' => 'general']],
                ['type' => 'cta', 'data' => ['eyebrow' => 'Visit the showroom', 'heading' => 'See and touch it *in PIK 2.*', 'text' => 'The whole ViroLiving collection is on show at ViroPavilion, Indonesia Design District PIK 2 — open daily, 10.00–21.00.', 'primary_label' => 'Plan a visit', 'primary_url' => 'showroom', 'secondary_label' => 'Shop online', 'secondary_url' => 'shop']],
            ],
            'id' => [
                ['type' => 'hero', 'data' => ['eyebrow' => 'ViroLiving · Dianyam di Indonesia', 'title' => 'Kriya tangan untuk rumah *tropis.*', 'subtitle' => 'Keranjang, peralatan saji, dan tas yang dianyam perajin Indonesia dari serat milik Viro — untuk dipakai setiap hari, di dalam dan luar ruangan, bertahun-tahun.', 'image' => $A('hero'), 'cta_label' => 'Belanja koleksi', 'cta_url' => 'shop', 'cta2_label' => 'Kriya kami', 'cta2_url' => 'our-craft', 'caption' => 'Dianyam tangan', 'layout' => 'full']],
                ['type' => 'statement', 'data' => ['eyebrow' => 'Dianyam, bukan diproduksi massal', 'text' => 'Setiap karya ViroLiving dianyam *dengan tangan* dari serat yang sama kuatnya dengan atap resor Viro — tampak seperti kriya, tangguh seperti hasil rekayasa.', 'cta_label' => 'Cara kami membuatnya', 'cta_url' => 'our-craft', 'theme' => 'paper']],
                ['type' => 'collections', 'data' => ['eyebrow' => 'Belanja per koleksi', 'heading' => 'Empat cara membawa *anyaman* pulang.', 'text' => 'Dari penyimpanan hingga meja makan, perjalanan, dan setiap sudut rumah.']],
                ['type' => 'products', 'data' => ['eyebrow' => 'Favorit saat ini', 'heading' => 'Terlaris & *karya baru.*', 'source' => 'featured', 'limit' => 8, 'layout' => 'grid', 'theme' => 'cream']],
                ['type' => 'horizontal', 'data' => ['eyebrow' => 'Dari serat ke rumah', 'heading' => 'Bagaimana karya ViroLiving *dibuat.*', 'text' => 'Empat langkah, banyak tangan, satu material yang awet.', 'panels' => [
                    ['image' => $A('storage'), 'title' => 'Seratnya', 'text' => 'Serat sintetis Viro — aman untuk makanan, tahan cuaca, dapat didaur ulang.'],
                    ['image' => $A('living'), 'title' => 'Anyamannya', 'text' => 'Perajin menganyam setiap karya dengan tangan, baris demi baris.'],
                    ['image' => $A('fruit'), 'title' => 'Finishing', 'text' => 'Tepi, gagang, dan label diperiksa satu per satu.'],
                    ['image' => $A('life-showroom'), 'title' => 'Rumah Anda', 'text' => 'Cukup dilap, pakai di dalam atau luar, awet bertahun-tahun.'],
                ]]],
                ['type' => 'image_text', 'data' => ['eyebrow' => 'Serat Viro', 'heading' => 'Tampak seperti rotan. *Tangguh* seperti hasil rekayasa.', 'body' => '<p>ViroLiving adalah bagian dari Viro, produsen material tropis rekayasa asal Indonesia sejak 1998. Seratnya sama dengan yang dipakai di atap resor di Maladewa — jadi keranjang atau tote tahan air, matahari, dan benturan sehari-hari.</p><ul><li>Aman untuk makanan</li><li>Tahan air dan UV, warna awet</li><li>Cukup dilap, tanpa diminyaki</li><li>Sepenuhnya dapat didaur ulang</li></ul>', 'image' => $A('storage'), 'cta_label' => 'Belanja penyimpanan', 'cta_url' => 'shop/storage', 'theme' => 'paper']],
                ['type' => 'products', 'data' => ['eyebrow' => 'Bawa anyamannya', 'heading' => 'Tote, clutch & *keranjang pasar.*', 'source' => 'collection', 'collection' => Collection::where('slug', 'fashion')->value('id'), 'limit' => 8, 'layout' => 'rail', 'cta_label' => 'Belanja fesyen', 'cta_url' => 'shop/fashion']],
                ['type' => 'trust', 'data' => []],
                ['type' => 'quote', 'data' => ['quote' => 'Dianyam tangan. Dibuat untuk bertahan. Untuk rumah tropis.', 'author' => 'ViroLiving', 'role' => 'Brand dari Viro', 'theme' => 'dark']],
                ['type' => 'faq', 'data' => ['eyebrow' => 'Perlu diketahui', 'heading' => 'Pertanyaan, *terjawab.*', 'group' => 'general']],
                ['type' => 'cta', 'data' => ['eyebrow' => 'Kunjungi showroom', 'heading' => 'Lihat dan sentuh langsung *di PIK 2.*', 'text' => 'Seluruh koleksi ViroLiving dipajang di ViroPavilion, Indonesia Design District PIK 2 — buka setiap hari, 10.00–21.00.', 'primary_label' => 'Rencanakan kunjungan', 'primary_url' => 'showroom', 'secondary_label' => 'Belanja online', 'secondary_url' => 'shop']],
            ],
        ];
        $pg = Page::create(['slug' => 'home', 'title' => $this->t('Home', 'Beranda'), 'blocks' => $home, 'sort' => 0, 'summary' => Setting::get('llms_summary')]);

        $craft = [
            'en' => [
                ['type' => 'hero', 'data' => ['eyebrow' => 'Our craft', 'title' => 'Many hands. *One weave.*', 'subtitle' => 'ViroLiving brings Viro’s engineered fibre into the home, woven by artisan communities across Indonesia.', 'image' => $A('living'), 'layout' => 'split']],
                ['type' => 'statement', 'data' => ['eyebrow' => 'Menganyam kembali Indonesia', 'text' => 'The *anyaman* — the basket weave found across the archipelago — is a living heritage. We keep it alive by giving it a material that lasts.']],
                ['type' => 'pillars', 'data' => ['eyebrow' => 'What makes it different', 'heading' => 'Stylish, durable, *sustainable.*', 'items' => [
                    ['title' => 'Handcrafted', 'text' => 'Woven by Indonesian artisans and communities, piece by piece.'],
                    ['title' => 'Durable', 'text' => 'Weather-resistant fibre for indoors and covered outdoors.'],
                    ['title' => 'Food-safe', 'text' => 'Viro fibre is food-contact safe — ready for bread, fruit and snacks.'],
                    ['title' => 'Easy care', 'text' => 'Wipe clean or rinse; no oiling, no mould, no fraying.'],
                    ['title' => 'Recyclable', 'text' => 'HDPE fibre that can be recycled at the end of its long life.'],
                    ['title' => 'A Viro brand', 'text' => 'Backed by Viro’s 25+ years of engineering tropical materials.'],
                ]]],
                ['type' => 'image_text', 'data' => ['eyebrow' => 'The material', 'heading' => 'Engineered for *resort roofs.*', 'body' => '<p>Viro developed its synthetic fibre in 1998 for thatched roofs and woven façades that have to survive sun, salt and storms. ViroLiving uses that same fibre for everyday things — so they keep their shape and colour.</p>', 'image' => $A('storage'), 'reverse' => true]],
                ['type' => 'gallery', 'data' => ['eyebrow' => 'In the home', 'heading' => 'Lived *with.*', 'images' => array_values(array_filter([$A('hero'), $A('living'), $A('fruit'), $A('duo'), $A('life-showroom'), $A('laras-ivory')]))]],
                ['type' => 'cta', 'data' => ['heading' => 'Find your *piece.*', 'primary_label' => 'Shop all', 'primary_url' => 'shop', 'secondary_label' => 'Visit the showroom', 'secondary_url' => 'showroom']],
            ],
            'id' => [
                ['type' => 'hero', 'data' => ['eyebrow' => 'Kriya kami', 'title' => 'Banyak tangan. *Satu anyaman.*', 'subtitle' => 'ViroLiving menghadirkan serat rekayasa Viro ke dalam rumah, dianyam oleh komunitas perajin di seluruh Indonesia.', 'image' => $A('living'), 'layout' => 'split']],
                ['type' => 'statement', 'data' => ['eyebrow' => 'Menganyam kembali Indonesia', 'text' => '*Anyaman* — pola keranjang yang ditemukan di seluruh Nusantara — adalah warisan yang hidup. Kami menjaganya dengan material yang awet.']],
                ['type' => 'pillars', 'data' => ['eyebrow' => 'Yang membedakan', 'heading' => 'Stylish, tahan lama, *berkelanjutan.*', 'items' => [
                    ['title' => 'Buatan tangan', 'text' => 'Dianyam perajin dan komunitas Indonesia, satu per satu.'],
                    ['title' => 'Tahan lama', 'text' => 'Serat tahan cuaca untuk dalam ruangan dan luar ruangan beratap.'],
                    ['title' => 'Aman untuk makanan', 'text' => 'Serat Viro aman bersentuhan dengan makanan — siap untuk roti, buah, dan camilan.'],
                    ['title' => 'Mudah dirawat', 'text' => 'Cukup dilap atau dibilas; tanpa minyak, tanpa jamur, tidak berserabut.'],
                    ['title' => 'Dapat didaur ulang', 'text' => 'Serat HDPE yang dapat didaur ulang di akhir masa pakainya yang panjang.'],
                    ['title' => 'Brand dari Viro', 'text' => 'Didukung pengalaman Viro lebih dari 25 tahun merekayasa material tropis.'],
                ]]],
                ['type' => 'image_text', 'data' => ['eyebrow' => 'Materialnya', 'heading' => 'Direkayasa untuk *atap resor.*', 'body' => '<p>Viro mengembangkan serat sintetisnya pada 1998 untuk atap alang-alang dan fasad anyaman yang harus tahan matahari, garam, dan badai. ViroLiving memakai serat yang sama untuk barang sehari-hari — sehingga bentuk dan warnanya tetap terjaga.</p>', 'image' => $A('storage'), 'reverse' => true]],
                ['type' => 'gallery', 'data' => ['eyebrow' => 'Di rumah', 'heading' => 'Hidup *bersama.*', 'images' => array_values(array_filter([$A('hero'), $A('living'), $A('fruit'), $A('duo'), $A('life-showroom'), $A('laras-ivory')]))]],
                ['type' => 'cta', 'data' => ['heading' => 'Temukan *karya Anda.*', 'primary_label' => 'Semua produk', 'primary_url' => 'shop', 'secondary_label' => 'Kunjungi showroom', 'secondary_url' => 'showroom']],
            ],
        ];
        Page::create(['slug' => 'our-craft', 'title' => $this->t('Our craft', 'Kriya kami'), 'blocks' => $craft, 'sort' => 1]);

        $showroom = [
            'en' => [
                ['type' => 'hero', 'data' => ['eyebrow' => 'Showroom', 'title' => 'ViroPavilion, *PIK 2.*', 'subtitle' => 'See, touch and take home the whole ViroLiving collection at Indonesia Design District.', 'image' => $A('life-showroom'), 'layout' => 'full', 'cta_label' => 'Get directions', 'cta_url' => 'https://www.google.com/maps/search/?api=1&query=Indonesia+Design+District+PIK+2']],
                ['type' => 'facts', 'data' => ['eyebrow' => 'Visit', 'heading' => 'Plan *your visit.*', 'summary' => 'The ViroLiving collection is on show at the ViroPavilion showroom in Indonesia Design District, PIK 2, Tangerang.', 'items' => [['label' => 'Address', 'value' => 'Jl. MH. Thamrin 61, Blok Rasuna Said, Unit S11, Kosambi, Tangerang, Banten 15214'], ['label' => 'Opening hours', 'value' => 'Daily, 10.00–21.00'], ['label' => 'WhatsApp', 'value' => '+62 811 8127 462']]]],
                ['type' => 'cta', 'data' => ['heading' => 'Can’t make it? *Shop online.*', 'primary_label' => 'Shop all', 'primary_url' => 'shop']],
            ],
            'id' => [
                ['type' => 'hero', 'data' => ['eyebrow' => 'Showroom', 'title' => 'ViroPavilion, *PIK 2.*', 'subtitle' => 'Lihat, sentuh, dan bawa pulang seluruh koleksi ViroLiving di Indonesia Design District.', 'image' => $A('life-showroom'), 'layout' => 'full', 'cta_label' => 'Petunjuk arah', 'cta_url' => 'https://www.google.com/maps/search/?api=1&query=Indonesia+Design+District+PIK+2']],
                ['type' => 'facts', 'data' => ['eyebrow' => 'Kunjungi', 'heading' => 'Rencanakan *kunjungan Anda.*', 'summary' => 'Koleksi ViroLiving dipajang di showroom ViroPavilion, Indonesia Design District, PIK 2, Tangerang.', 'items' => [['label' => 'Alamat', 'value' => 'Jl. MH. Thamrin 61, Blok Rasuna Said, Unit S11, Kosambi, Tangerang, Banten 15214'], ['label' => 'Jam buka', 'value' => 'Setiap hari, 10.00–21.00'], ['label' => 'WhatsApp', 'value' => '+62 811 8127 462']]]],
                ['type' => 'cta', 'data' => ['heading' => 'Tidak sempat datang? *Belanja online.*', 'primary_label' => 'Semua produk', 'primary_url' => 'shop']],
            ],
        ];
        Page::create(['slug' => 'showroom', 'title' => $this->t('Showroom', 'Showroom'), 'blocks' => $showroom, 'sort' => 2]);

        $ship = ['en' => [
            ['type' => 'text', 'data' => ['heading' => 'Delivery', 'body' => '<p>Orders are packed within 1–2 working days and sent with trusted couriers. Delivery is free anywhere in Indonesia on orders of Rp 500.000 or more.</p><ul><li>Jabodetabek: 1–2 days</li><li>Java & Bali: 2–4 days</li><li>Rest of Indonesia: 3–7 days</li><li>International: 7–14 days, flat rate shown at checkout</li></ul>']],
            ['type' => 'text', 'data' => ['heading' => 'Returns', 'body' => '<p>Unused pieces can be returned within 14 days of delivery in Indonesia. Message us on WhatsApp with your order number and we will arrange the pick-up or tell you where to send it. Refunds are made to your original payment method within 7 working days of receiving the item.</p><p><em>Draft — to be confirmed by ViroLiving before launch.</em></p>']],
            ['type' => 'faq', 'data' => ['heading' => 'Questions', 'group' => 'general']],
        ], 'id' => [
            ['type' => 'text', 'data' => ['heading' => 'Pengiriman', 'body' => '<p>Pesanan dikemas dalam 1–2 hari kerja dan dikirim dengan kurir tepercaya. Gratis ongkir ke seluruh Indonesia untuk pesanan Rp 500.000 ke atas.</p><ul><li>Jabodetabek: 1–2 hari</li><li>Jawa & Bali: 2–4 hari</li><li>Luar Jawa & Bali: 3–7 hari</li><li>Internasional: 7–14 hari, tarif tetap ditampilkan saat checkout</li></ul>']],
            ['type' => 'text', 'data' => ['heading' => 'Retur', 'body' => '<p>Produk yang belum dipakai dapat dikembalikan dalam 14 hari setelah diterima di Indonesia. Hubungi kami via WhatsApp dengan nomor pesanan Anda dan kami akan mengatur penjemputan atau alamat pengiriman. Pengembalian dana dilakukan ke metode pembayaran awal dalam 7 hari kerja setelah barang kami terima.</p><p><em>Draf — akan dikonfirmasi ViroLiving sebelum peluncuran.</em></p>']],
            ['type' => 'faq', 'data' => ['heading' => 'Pertanyaan', 'group' => 'general']],
        ]];
        Page::create(['slug' => 'shipping-returns', 'title' => $this->t('Shipping & *returns*', 'Pengiriman & *retur*'), 'intro' => $this->t('Delivery across Indonesia and worldwide, and easy returns.', 'Pengiriman ke seluruh Indonesia dan dunia, serta retur yang mudah.'), 'blocks' => $ship, 'sort' => 3]);

        Page::create(['slug' => 'journal', 'title' => $this->t('The ViroLiving *Journal*', 'Jurnal *ViroLiving*'), 'intro' => $this->t('Care tips, new collections and stories from the weavers.', 'Tips perawatan, koleksi baru, dan cerita dari para penganyam.'), 'blocks' => ['en' => [], 'id' => []], 'sort' => 4]);
        Page::create(['slug' => 'contact', 'title' => $this->t('We’re here *to help.*', 'Kami siap *membantu.*'), 'intro' => $this->t('Order questions, corporate gifts, wholesale or a custom piece — we are happy to help.', 'Pertanyaan pesanan, hampers korporat, pembelian grosir atau pesanan khusus — kami siap membantu.'), 'blocks' => ['en' => [], 'id' => []], 'sort' => 5]);
        Page::create(['slug' => 'privacy', 'title' => $this->t('Privacy policy', 'Kebijakan privasi'), 'intro' => $this->t('How ViroLiving handles your information.', 'Bagaimana ViroLiving mengelola informasi Anda.'), 'sort' => 9,
            'blocks' => ['en' => [['type' => 'text', 'data' => ['heading' => 'Draft', 'body' => '<p>This privacy policy is a placeholder and must be replaced with the approved legal text before launch. Order and contact details are stored securely in the ViroLiving CMS and used only to fulfil your order and answer you.</p>']]], 'id' => [['type' => 'text', 'data' => ['heading' => 'Draf', 'body' => '<p>Kebijakan privasi ini adalah teks sementara dan harus diganti dengan teks hukum yang disetujui sebelum peluncuran. Data pesanan dan kontak disimpan dengan aman di CMS ViroLiving dan hanya digunakan untuk memproses pesanan dan menjawab Anda.</p>']]]]]);
    }

    protected function menus(): void
    {
        $i = fn ($en, $id, $url) => ['label' => ['en' => $en, 'id' => $id], 'url' => $url];
        Menu::create(['location' => 'header', 'name' => 'Main navigation', 'items' => [
            $i('Shop all', 'Semua', 'shop'), $i('Storage', 'Penyimpanan', 'shop/storage'), $i('Tableware', 'Peralatan saji', 'shop/tableware'), $i('Bags & accessories', 'Tas & aksesori', 'shop/fashion'), $i('Home accents', 'Aksen rumah', 'shop/home'), $i('Our craft', 'Kriya kami', 'our-craft'),
        ]]);
        Menu::create(['location' => 'footer', 'name' => 'Footer — ViroLiving', 'items' => [
            $i('Our craft', 'Kriya kami', 'our-craft'), $i('Showroom', 'Showroom', 'showroom'), $i('Shipping & returns', 'Pengiriman & retur', 'shipping-returns'), $i('Journal', 'Jurnal', 'journal'), $i('Contact', 'Kontak', 'contact'),
        ]]);
        Menu::create(['location' => 'footer_legal', 'name' => 'Footer — legal', 'items' => [$i('Privacy', 'Privasi', 'privacy'), $i('Shipping & returns', 'Pengiriman & retur', 'shipping-returns')]]);
    }
}
