<?php

namespace App\Support\Seo;

use Illuminate\Support\Str;

/**
 * Yoast-style content analysis: SEO checks (keyphrase use, lengths, links, images)
 * and readability checks (Flesch, sentence/paragraph length, passive voice,
 * transition words, subheading distribution, repeated sentence starts).
 *
 * Every check returns ['id','status' => good|ok|bad,'text'].
 */
class SeoAnalyzer
{
    public const TRANSITIONS = [
        'en' => ['accordingly', 'additionally', 'afterward', 'also', 'although', 'as a result', 'because', 'besides', 'but', 'consequently', 'conversely', 'finally', 'first', 'for example', 'for instance', 'furthermore', 'hence', 'however', 'in addition', 'in contrast', 'in fact', 'in short', 'indeed', 'instead', 'likewise', 'meanwhile', 'moreover', 'nevertheless', 'next', 'nonetheless', 'otherwise', 'second', 'similarly', 'since', 'so', 'specifically', 'still', 'subsequently', 'then', 'therefore', 'thus', 'ultimately', 'whereas', 'while', 'yet', 'above all', 'in particular', 'that is why', 'to sum up'],
        'id' => ['selain itu', 'namun', 'oleh karena itu', 'karena', 'sehingga', 'misalnya', 'contohnya', 'akhirnya', 'pertama', 'kedua', 'ketiga', 'kemudian', 'lalu', 'bahkan', 'tetapi', 'sedangkan', 'meskipun', 'walaupun', 'dengan demikian', 'jadi', 'singkatnya', 'sebaliknya', 'juga', 'di samping itu', 'sebagai contoh', 'oleh sebab itu', 'maka', 'selanjutnya', 'sementara itu', 'pada akhirnya', 'dengan kata lain', 'terutama', 'khususnya'],
    ];

    public function __construct(
        public string $title = '',
        public string $description = '',
        public string $slug = '',
        public string $keyphrase = '',
        public string $html = '',
        public string $locale = 'en',
        public bool $cornerstone = false,
        public array $otherKeyphrases = [],
        public ?string $coverAlt = null,
        public string $siteHost = '',
    ) {}

    public static function make(...$args): static
    {
        return new static(...$args);
    }

    /** @return array{seo:array, readability:array, seo_score:int, readability_score:int} */
    public function run(): array
    {
        $seo = $this->seoChecks();
        $read = $this->readabilityChecks();

        return [
            'seo' => $seo,
            'readability' => $read,
            'seo_score' => $this->score($seo),
            'readability_score' => $this->score($read),
        ];
    }

    public static function rating(int $score): string
    {
        return $score >= 70 ? 'good' : ($score >= 40 ? 'ok' : 'bad');
    }

    protected function score(array $checks): int
    {
        if (! $checks) {
            return 0;
        }
        $pts = ['good' => 9, 'ok' => 6, 'bad' => 3, 'na' => 0];
        $max = count(array_filter($checks, fn ($c) => $c['status'] !== 'na')) * 9;
        $got = array_sum(array_map(fn ($c) => $pts[$c['status']] ?? 0, $checks));
        return $max ? (int) round($got / $max * 100) : 0;
    }

    /* ------------------------------------------------------------------ text helpers */

    protected function text(): string
    {
        $t = preg_replace('/<(br|\/p|\/h[1-6]|\/li|\/div)>/i', "$0\n", $this->html);
        return trim(html_entity_decode(strip_tags($t), ENT_QUOTES | ENT_HTML5));
    }

    protected function words(string $s): array
    {
        preg_match_all('/[\p{L}\p{N}\'’-]+/u', mb_strtolower($s), $m);
        return $m[0];
    }

    protected function sentences(string $s): array
    {
        $parts = preg_split('/(?<=[.!?…])\s+|\n+/u', $s);
        return array_values(array_filter(array_map('trim', $parts), fn ($x) => count($this->words($x)) > 0));
    }

    protected function paragraphs(): array
    {
        preg_match_all('/<p[^>]*>(.*?)<\/p>/is', $this->html, $m);
        $ps = array_map(fn ($p) => trim(strip_tags($p)), $m[1]);
        if (! $ps) {
            $ps = preg_split('/\n{2,}/', $this->text());
        }
        return array_values(array_filter($ps, fn ($p) => $p !== ''));
    }

    protected function contains(string $haystack, string $needle): bool
    {
        if ($needle === '') {
            return false;
        }
        $h = ' '.implode(' ', $this->words($haystack)).' ';
        $n = implode(' ', $this->words($needle));
        if ($n === '') {
            return false;
        }
        if (str_contains($h, ' '.$n.' ')) {
            return true;
        }
        // all keyphrase words present (any order) counts as a partial match
        return collect($this->words($needle))->every(fn ($w) => str_contains($h, ' '.$w.' ') || str_contains($h, ' '.Str::singular($w).' '));
    }

    protected function countPhrase(string $text, string $phrase): int
    {
        $h = ' '.implode(' ', $this->words($text)).' ';
        $n = implode(' ', $this->words($phrase));
        return $n === '' ? 0 : substr_count($h, ' '.$n.' ');
    }

    /* ------------------------------------------------------------------ SEO */

    protected function seoChecks(): array
    {
        $c = [];
        $kp = trim($this->keyphrase);
        $text = $this->text();
        $wordCount = count($this->words($text));

        // Keyphrase set
        if ($kp === '') {
            $c[] = $this->r('keyphrase', 'bad', __('seo.kp_missing'));
        } else {
            // Title
            $inTitle = $this->contains($this->title, $kp);
            $atStart = str_starts_with(mb_strtolower($this->title), mb_strtolower($kp));
            $c[] = $this->r('kp_title', $inTitle ? ($atStart ? 'good' : 'ok') : 'bad',
                $inTitle ? ($atStart ? __('seo.kp_title_start') : __('seo.kp_title_some')) : __('seo.kp_title_none'));

            // Meta description
            $inDesc = $this->contains($this->description, $kp);
            $c[] = $this->r('kp_desc', $inDesc ? 'good' : 'bad', $inDesc ? __('seo.kp_desc_yes') : __('seo.kp_desc_no'));

            // Slug
            $slugWords = str_replace('-', ' ', $this->slug);
            $inSlug = $this->contains($slugWords, $kp);
            $c[] = $this->r('kp_slug', $inSlug ? 'good' : 'ok', $inSlug ? __('seo.kp_slug_yes') : __('seo.kp_slug_no'));

            // Introduction
            $first = $this->paragraphs()[0] ?? '';
            $inIntro = $this->contains($first, $kp);
            $c[] = $this->r('kp_intro', $inIntro ? 'good' : 'bad', $inIntro ? __('seo.kp_intro_yes') : __('seo.kp_intro_no'));

            // Density
            $hits = $this->countPhrase($text, $kp);
            $kpLen = max(1, count($this->words($kp)));
            $density = $wordCount ? ($hits * $kpLen) / $wordCount * 100 : 0;
            if ($wordCount < 100) {
                $c[] = $this->r('kp_density', 'na', __('seo.kp_density_short'));
            } elseif ($density < 0.5) {
                $c[] = $this->r('kp_density', 'bad', __('seo.kp_density_low', ['n' => $hits, 'd' => round($density, 1)]));
            } elseif ($density > 3) {
                $c[] = $this->r('kp_density', 'bad', __('seo.kp_density_high', ['n' => $hits, 'd' => round($density, 1)]));
            } else {
                $c[] = $this->r('kp_density', 'good', __('seo.kp_density_good', ['n' => $hits, 'd' => round($density, 1)]));
            }

            // Subheadings
            preg_match_all('/<h[2-4][^>]*>(.*?)<\/h[2-4]>/is', $this->html, $hm);
            $hs = $hm[1];
            if (! $hs) {
                $c[] = $this->r('kp_subheadings', 'na', __('seo.kp_sub_none'));
            } else {
                $with = count(array_filter($hs, fn ($h) => $this->contains(strip_tags($h), $kp)));
                $ratio = $with / count($hs);
                $c[] = $this->r('kp_subheadings', $with === 0 ? 'bad' : ($ratio > .75 ? 'ok' : 'good'),
                    __('seo.kp_sub_ratio', ['a' => $with, 'b' => count($hs)]));
            }

            // Image alt
            preg_match_all('/<img[^>]*>/i', $this->html, $im);
            $alts = array_map(fn ($tag) => preg_match('/alt="([^"]*)"/i', $tag, $a) ? $a[1] : '', $im[0]);
            if ($this->coverAlt !== null) {
                $alts[] = $this->coverAlt;
            }
            if (! $alts) {
                $c[] = $this->r('kp_images', 'bad', __('seo.img_none'));
            } else {
                $withKp = count(array_filter($alts, fn ($a) => $this->contains($a, $kp)));
                $empty = count(array_filter($alts, fn ($a) => trim($a) === ''));
                $c[] = $this->r('kp_images', $empty ? 'bad' : ($withKp ? 'good' : 'ok'),
                    $empty ? __('seo.img_alt_missing', ['n' => $empty]) : ($withKp ? __('seo.img_alt_kp') : __('seo.img_alt_nokp')));
            }

            // Previously used
            $dup = in_array(mb_strtolower($kp), array_map('mb_strtolower', $this->otherKeyphrases), true);
            $c[] = $this->r('kp_unique', $dup ? 'bad' : 'good', $dup ? __('seo.kp_used') : __('seo.kp_unique'));
        }

        // Title width (approximation: ~ 9.2px per char on Google desktop, 580px limit)
        $tl = mb_strlen($this->title);
        $c[] = $this->r('title_length', $tl === 0 ? 'bad' : ($tl < 30 ? 'ok' : ($tl <= 60 ? 'good' : 'bad')),
            $tl === 0 ? __('seo.title_empty') : ($tl < 30 ? __('seo.title_short', ['n' => $tl]) : ($tl <= 60 ? __('seo.title_good', ['n' => $tl]) : __('seo.title_long', ['n' => $tl]))));

        // Meta description length
        $dl = mb_strlen($this->description);
        $c[] = $this->r('desc_length', $dl === 0 ? 'bad' : ($dl < 120 ? 'ok' : ($dl <= 156 ? 'good' : 'ok')),
            $dl === 0 ? __('seo.desc_empty') : ($dl < 120 ? __('seo.desc_short', ['n' => $dl]) : ($dl <= 156 ? __('seo.desc_good', ['n' => $dl]) : __('seo.desc_long', ['n' => $dl]))));

        // Text length
        $min = $this->cornerstone ? 900 : 300;
        $c[] = $this->r('text_length', $wordCount >= $min ? 'good' : ($wordCount >= $min * .66 ? 'ok' : 'bad'),
            __('seo.text_length', ['n' => $wordCount, 'min' => $min]));

        // Links
        preg_match_all('/<a[^>]+href="([^"]+)"/i', $this->html, $lm);
        $internal = $outbound = 0;
        foreach ($lm[1] as $href) {
            $host = parse_url($href, PHP_URL_HOST);
            if (! $host || ($this->siteHost && str_ends_with($host, $this->siteHost))) {
                $internal++;
            } else {
                $outbound++;
            }
        }
        $c[] = $this->r('internal_links', $internal ? 'good' : 'ok', $internal ? __('seo.internal_yes', ['n' => $internal]) : __('seo.internal_no'));
        $c[] = $this->r('outbound_links', $outbound ? 'good' : 'ok', $outbound ? __('seo.outbound_yes', ['n' => $outbound]) : __('seo.outbound_no'));

        // Single H1
        $h1 = preg_match_all('/<h1[\s>]/i', $this->html);
        $c[] = $this->r('single_h1', $h1 ? 'bad' : 'good', $h1 ? __('seo.h1_extra') : __('seo.h1_ok'));

        return $c;
    }

    /* ------------------------------------------------------------------ Readability */

    protected function readabilityChecks(): array
    {
        $c = [];
        $text = $this->text();
        $sentences = $this->sentences($text);
        $words = $this->words($text);
        $n = count($sentences);

        if (count($words) < 50) {
            return [$this->r('read_short', 'na', __('seo.read_short'))];
        }

        // Flesch reading ease (English formula; Indonesian text gets the sentence-based checks only)
        if ($this->locale === 'en') {
            $syll = array_sum(array_map([$this, 'syllables'], $words));
            $fre = 206.835 - 1.015 * (count($words) / max(1, $n)) - 84.6 * ($syll / max(1, count($words)));
            $fre = round($fre, 1);
            $c[] = $this->r('flesch', $fre >= 60 ? 'good' : ($fre >= 30 ? 'ok' : 'bad'), __('seo.flesch', ['n' => $fre]));
        }

        // Sentence length
        $long = count(array_filter($sentences, fn ($s) => count($this->words($s)) > 20));
        $pct = $n ? round($long / $n * 100) : 0;
        $c[] = $this->r('sentence_length', $pct <= 25 ? 'good' : ($pct <= 30 ? 'ok' : 'bad'), __('seo.sentence_length', ['n' => $pct]));

        // Paragraph length
        $longP = count(array_filter($this->paragraphs(), fn ($p) => count($this->words($p)) > 150));
        $c[] = $this->r('paragraph_length', $longP ? 'bad' : 'good', $longP ? __('seo.paragraph_long', ['n' => $longP]) : __('seo.paragraph_ok'));

        // Subheading distribution
        $sections = preg_split('/<h[2-4][^>]*>.*?<\/h[2-4]>/is', $this->html);
        $tooLong = count(array_filter($sections, fn ($s) => count($this->words(strip_tags($s))) > 300));
        $c[] = $this->r('subheading_dist', $tooLong ? 'bad' : 'good', $tooLong ? __('seo.subheading_bad', ['n' => $tooLong]) : __('seo.subheading_ok'));

        // Passive voice
        $passive = 0;
        foreach ($sentences as $s) {
            if ($this->locale === 'en' && preg_match('/\b(am|is|are|was|were|be|been|being|get|gets|got)\s+(\w+\s+)?\w+(ed|en)\b/i', $s)) {
                $passive++;
            } elseif ($this->locale === 'id' && preg_match('/\bdi(?!a\b|sini\b|sana\b|mana\b)[a-z]{3,}\b/i', $s)) {
                $passive++;
            }
        }
        $pp = $n ? round($passive / $n * 100) : 0;
        $c[] = $this->r('passive', $pp <= 10 ? 'good' : ($pp <= 15 ? 'ok' : 'bad'), __('seo.passive', ['n' => $pp]));

        // Transition words
        $list = self::TRANSITIONS[$this->locale] ?? self::TRANSITIONS['en'];
        $withT = count(array_filter($sentences, function ($s) use ($list) {
            $l = ' '.mb_strtolower($s).' ';
            foreach ($list as $w) {
                if (str_contains($l, ' '.$w.' ') || str_contains($l, ' '.$w.',')) {
                    return true;
                }
            }
            return false;
        }));
        $tp = $n ? round($withT / $n * 100) : 0;
        $c[] = $this->r('transitions', $tp >= 30 ? 'good' : ($tp >= 20 ? 'ok' : 'bad'), __('seo.transitions', ['n' => $tp]));

        // Consecutive sentences starting with the same word
        $run = 1;
        $maxRun = 1;
        $prev = null;
        foreach ($sentences as $s) {
            $first = $this->words($s)[0] ?? '';
            $run = ($first !== '' && $first === $prev) ? $run + 1 : 1;
            $maxRun = max($maxRun, $run);
            $prev = $first;
        }
        $c[] = $this->r('sentence_starts', $maxRun >= 3 ? 'bad' : 'good', $maxRun >= 3 ? __('seo.starts_bad', ['n' => $maxRun]) : __('seo.starts_ok'));

        return $c;
    }

    protected function syllables(string $w): int
    {
        $w = preg_replace('/[^a-z]/', '', strtolower($w));
        if ($w === '') {
            return 0;
        }
        if (strlen($w) <= 3) {
            return 1;
        }
        $w = preg_replace('/(?:[^laeiouy]es|ed|[^laeiouy]e)$/', '', $w);
        $w = preg_replace('/^y/', '', $w);
        preg_match_all('/[aeiouy]{1,2}/', $w, $m);
        return max(1, count($m[0]));
    }

    protected function r(string $id, string $status, string $text): array
    {
        return compact('id', 'status', 'text');
    }
}
