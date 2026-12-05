<?php

namespace App\Support;

/** Helpers for Filament Builder block data used by pages and brands. */
class Blocks
{
    /** Flatten blocks into rough HTML so SEO/readability checks can read them. */
    public static function toHtml(mixed $blocks): string
    {
        if (! is_array($blocks)) {
            return '';
        }
        $html = '';
        foreach ($blocks as $b) {
            $d = $b['data'] ?? [];
            foreach (['eyebrow'] as $k) {
                // eyebrows are decorative; skip
            }
            if (! empty($d['heading'])) {
                $html .= '<h2>'.e(strip_tags((string) $d['heading'])).'</h2>';
            }
            if (! empty($d['title']) && ($b['type'] ?? '') !== 'hero') {
                $html .= '<h2>'.e(strip_tags((string) $d['title'])).'</h2>';
            }
            foreach (['subtitle', 'text', 'quote', 'lead'] as $k) {
                if (! empty($d[$k]) && is_string($d[$k])) {
                    $html .= '<p>'.e(strip_tags($d[$k])).'</p>';
                }
            }
            if (! empty($d['body']) && is_string($d['body'])) {
                $html .= $d['body'];
            }
            foreach (['items', 'panels', 'steps'] as $k) {
                foreach ((array) ($d[$k] ?? []) as $it) {
                    if (! is_array($it)) {
                        continue;
                    }
                    if (! empty($it['title'])) {
                        $html .= '<h3>'.e($it['title']).'</h3>';
                    }
                    foreach (['text', 'label', 'caption'] as $kk) {
                        if (! empty($it[$kk]) && is_string($it[$kk])) {
                            $html .= '<p>'.e($it[$kk]).'</p>';
                        }
                    }
                }
            }
        }
        return $html;
    }

    public static function types(): array
    {
        return [
            'hero' => 'Hero (parallax)',
            'statement' => 'Statement',
            'text' => 'Rich text',
            'image_text' => 'Image + text',
            'stats' => 'Numbers',
            'ecosystem' => 'Brand ecosystem',
            'value_chain' => 'Value chain',
            'projects' => 'Projects showcase',
            'products' => 'Products',
            'gallery' => 'Gallery',
            'horizontal' => 'Horizontal scroll story',
            'video' => 'Video',
            'quote' => 'Quote',
            'timeline' => 'Timeline',
            'weave' => 'Weave band',
            'facts' => 'Key facts (GEO)',
            'faq' => 'FAQ',
            'venues' => 'Venues',
            'logos' => 'Logos',
            'journal' => 'Latest journal',
            'cta' => 'Call to action',
        ];
    }
}
