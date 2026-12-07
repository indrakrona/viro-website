<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class SiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?int $navigationSort = 1;
    protected static ?string $title = 'Site settings';
    protected static string $view = 'filament.pages.site-settings';

    public ?array $data = [];

    public const KEYS = [
        'site_name', 'legal_name', 'tagline', 'founding_year',
        'contact_email', 'contact_phone', 'whatsapp', 'address_street', 'address_city', 'address_region', 'address_postal', 'address_country', 'address_country_name',
        'social',
        'seo_title_template', 'seo_separator', 'seo_home_title', 'seo_default_description', 'seo_default_og_image', 'seo_discourage_indexing',
        'google_site_verification', 'bing_site_verification', 'twitter_handle', 'robots_txt',
        'llms_summary', 'llms_intro',
        'ga4_id', 'head_scripts', 'body_scripts', 'notification_email',
        'free_shipping_threshold', 'ship_jabodetabek', 'ship_java', 'ship_indonesia', 'ship_international', 'bank_name', 'bank_account_name', 'bank_account_number', 'order_email', 'opening_hours', 'viro_url',
    ];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'editor']) ?? false;
    }

    public function mount(): void
    {
        $vals = [];
        foreach (self::KEYS as $k) {
            $vals[$k] = Setting::get($k);
        }
        $vals['seo_discourage_indexing'] = (bool) ($vals['seo_discourage_indexing'] ?? true);
        $this->form->fill($vals);
    }

    public function form(Form $form): Form
    {
        $both = fn (string $key, string $label, string $type = 'text', ?string $help = null) => Forms\Components\Grid::make(2)->schema([
            ($type === 'textarea' ? Forms\Components\Textarea::make("$key.en")->rows(3) : Forms\Components\TextInput::make("$key.en"))->label("$label (EN)")->helperText($help),
            ($type === 'textarea' ? Forms\Components\Textarea::make("$key.id")->rows(3) : Forms\Components\TextInput::make("$key.id"))->label("$label (ID)"),
        ]);

        return $form->statePath('data')->schema([
            Forms\Components\Tabs::make()->persistTabInQueryString()->tabs([
                Forms\Components\Tabs\Tab::make('Shop')->icon('heroicon-o-shopping-bag')->schema([
                    Forms\Components\Section::make('Delivery (IDR)')->columns(3)->schema([
                        Forms\Components\TextInput::make('free_shipping_threshold')->label('Free delivery in Indonesia from')->numeric()->prefix('Rp')->default(500000),
                        Forms\Components\TextInput::make('ship_jabodetabek')->label('Jabodetabek')->numeric()->prefix('Rp')->default(15000),
                        Forms\Components\TextInput::make('ship_java')->label('Java & Bali')->numeric()->prefix('Rp')->default(25000),
                        Forms\Components\TextInput::make('ship_indonesia')->label('Rest of Indonesia')->numeric()->prefix('Rp')->default(45000),
                        Forms\Components\TextInput::make('ship_international')->label('International (flat)')->numeric()->prefix('Rp')->default(350000),
                    ]),
                    Forms\Components\Section::make('Bank transfer')->columns(3)->schema([
                        Forms\Components\TextInput::make('bank_name')->placeholder('BCA'),
                        Forms\Components\TextInput::make('bank_account_name')->placeholder('PT Polymindo Permata'),
                        Forms\Components\TextInput::make('bank_account_number'),
                    ]),
                    Forms\Components\Section::make('Orders')->columns(2)->schema([
                        Forms\Components\TextInput::make('order_email')->email()->helperText('Receives a copy of every new order.'),
                        Forms\Components\TextInput::make('viro_url')->label('Viro website')->url()->placeholder('https://viroworld.com'),
                        Forms\Components\Placeholder::make('midtrans')->label('Online payments (Midtrans)')->content(fn () => \App\Support\Shop\Midtrans::enabled() ? 'Connected — QRIS, e-wallets, virtual accounts and cards are offered at checkout.' : 'Not connected. Add MIDTRANS_SERVER_KEY and MIDTRANS_CLIENT_KEY to the server environment to offer QRIS, e-wallets and cards.'),
                    ]),
                ]),
                Forms\Components\Tabs\Tab::make('Company')->icon('heroicon-o-building-office')->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('site_name')->default('Viro')->required(),
                        Forms\Components\TextInput::make('legal_name')->placeholder('PT Polymindo Permata'),
                        Forms\Components\TextInput::make('founding_year'),
                    ]),
                    $both('tagline', 'Master tagline'),
                ]),
                Forms\Components\Tabs\Tab::make('Contact')->icon('heroicon-o-phone')->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('contact_email')->email(),
                        Forms\Components\TextInput::make('contact_phone'),
                        Forms\Components\TextInput::make('whatsapp'),
                        Forms\Components\TextInput::make('opening_hours.en')->label('Showroom hours (EN)'),
                        Forms\Components\TextInput::make('opening_hours.id')->label('Showroom hours (ID)'),
                    ]),
                    Forms\Components\TextInput::make('address_street'),
                    Forms\Components\Grid::make(4)->schema([
                        Forms\Components\TextInput::make('address_city'), Forms\Components\TextInput::make('address_region'),
                        Forms\Components\TextInput::make('address_postal'), Forms\Components\TextInput::make('address_country')->placeholder('ID')->maxLength(2),
                    ]),
                    Forms\Components\TextInput::make('address_country_name')->placeholder('Indonesia'),
                    Forms\Components\TextInput::make('notification_email')->email()->label('Send new enquiries to')->helperText('Leave empty for now — enquiries are stored in the CMS. Email delivery is switched on once this and the mail server are set.'),
                ]),
                Forms\Components\Tabs\Tab::make('Social')->icon('heroicon-o-share')->schema([
                    Forms\Components\Repeater::make('social')->schema([Forms\Components\TextInput::make('label')->placeholder('Instagram'), Forms\Components\TextInput::make('url')->url()])->columns(2)->reorderable()
                        ->helperText('Also used as “sameAs” links in the Organization schema, which helps search engines and AI assistants connect your profiles.'),
                ]),
                Forms\Components\Tabs\Tab::make('SEO')->icon('heroicon-o-magnifying-glass')->schema([
                    Forms\Components\Toggle::make('seo_discourage_indexing')->label('Discourage search engines from indexing this site')->helperText('Keep ON while on staging. Adds noindex to every page and blocks robots.txt. Turn OFF at launch.')->onColor('danger'),
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('seo_title_template')->default('%title% %sep% %sitename%')->helperText('Variables: %title% %sep% %sitename% %year%'),
                        Forms\Components\TextInput::make('seo_separator')->default('—'),
                    ]),
                    $both('seo_home_title', 'Home page title'),
                    $both('seo_default_description', 'Default meta description', 'textarea'),
                    Forms\Components\FileUpload::make('seo_default_og_image')->label('Default social image (1200×630)')->image()->directory('seo')->disk('public'),
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('google_site_verification')->label('Google Search Console code'),
                        Forms\Components\TextInput::make('bing_site_verification')->label('Bing Webmaster code'),
                        Forms\Components\TextInput::make('twitter_handle')->placeholder('@viroworld'),
                    ]),
                    Forms\Components\Textarea::make('robots_txt')->label('Extra robots.txt rules')->rows(4)->helperText('Appended when indexing is allowed. The sitemap line is added automatically.'),
                    Forms\Components\Placeholder::make('links')->label('Endpoints')->content(new \Illuminate\Support\HtmlString('<a class="underline" href="'.url('sitemap.xml').'" target="_blank">sitemap.xml</a> · <a class="underline" href="'.url('robots.txt').'" target="_blank">robots.txt</a> · <a class="underline" href="'.url('llms.txt').'" target="_blank">llms.txt</a> · <a class="underline" href="'.url('llms-full.txt').'" target="_blank">llms-full.txt</a>')),
                ]),
                Forms\Components\Tabs\Tab::make('AI search (GEO)')->icon('heroicon-o-sparkles')->schema([
                    Forms\Components\Placeholder::make('geo_note')->hiddenLabel()->content('Generative engines (ChatGPT, Gemini, Perplexity, Google AI Overviews) favour clear, factual, well-structured content. These texts feed llms.txt; entity summaries, key facts and FAQs on each item feed schema.org data and “At a glance” panels.'),
                    $both('llms_summary', 'One-line summary for llms.txt', 'textarea', 'Who Viro is, in one or two factual sentences.'),
                    $both('llms_intro', 'Context paragraph for llms.txt', 'textarea'),
                ]),
                Forms\Components\Tabs\Tab::make('Tracking & scripts')->icon('heroicon-o-code-bracket')->schema([
                    Forms\Components\TextInput::make('ga4_id')->label('Google Analytics 4 measurement ID')->placeholder('G-XXXXXXX'),
                    Forms\Components\Textarea::make('head_scripts')->rows(4)->label('Extra <head> code'),
                    Forms\Components\Textarea::make('body_scripts')->rows(4)->label('Code before </body>'),
                ]),
            ]),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [Action::make('save')->label('Save settings')->action('save')->keyBindings(['mod+s'])];
    }

    public function save(): void
    {
        $data = $this->form->getState();
        foreach (self::KEYS as $k) {
            if (array_key_exists($k, $data)) {
                Setting::put($k, $data[$k]);
            }
        }
        Notification::make()->title('Settings saved')->success()->send();
    }
}
