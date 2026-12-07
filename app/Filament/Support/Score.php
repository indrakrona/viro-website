<?php

namespace App\Filament\Support;

class Score
{
    /** Coloured dot + number for the cached English SEO score. */
    public static function dot($record): string
    {
        $s = $record->seo?->scores['en']['seo'] ?? null;
        if ($s === null) return '<span style="opacity:.4">—</span>';
        $c = $s >= 70 ? '#16a34a' : ($s >= 40 ? '#f59e0b' : '#dc2626');
        return "<span style='display:inline-flex;align-items:center;gap:6px'><span style='width:10px;height:10px;border-radius:50%;background:{$c}'></span>{$s}</span>";
    }
}
