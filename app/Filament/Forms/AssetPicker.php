<?php

namespace App\Filament\Forms;

use App\Models\Asset;
use Filament\Forms\Components\Select;

/** Select an image/video from the Media Library, with thumbnails. */
class AssetPicker
{
    public static function make(string $name, string $label = 'Image', bool $multiple = false): Select
    {
        $label_html = function (Asset $a): string {
            $m = $a->getFirstMedia('file');
            $thumb = $m && str_starts_with((string) $m->mime_type, 'image/')
                ? ($m->hasGeneratedConversion('thumb') ? $m->getUrl('thumb') : $m->getUrl())
                : null;
            $img = $thumb ? "<img src='{$thumb}' style='width:56px;height:42px;object-fit:cover;border-radius:4px;flex:0 0 auto'>" : "<span style='width:56px;height:42px;border-radius:4px;background:#e7d7c1;display:grid;place-items:center;font-size:10px;flex:0 0 auto'>".e(strtoupper(pathinfo((string) $m?->file_name, PATHINFO_EXTENSION) ?: 'FILE')).'</span>';
            return "<span style='display:flex;gap:10px;align-items:center'>{$img}<span><b>".e($a->title)."</b><br><small style='opacity:.6'>".e($a->folder).'</small></span></span>';
        };

        return Select::make($name)->label($label)->multiple($multiple)->searchable()->allowHtml()->preload(false)
            ->getSearchResultsUsing(fn (string $search) => Asset::with('media')->where('title', 'like', "%{$search}%")->orWhere('folder', 'like', "%{$search}%")->latest()->limit(40)->get()->mapWithKeys(fn ($a) => [$a->id => $label_html($a)])->all())
            ->options(fn () => Asset::with('media')->latest()->limit(60)->get()->mapWithKeys(fn ($a) => [$a->id => $label_html($a)])->all())
            ->getOptionLabelUsing(fn ($value) => ($a = Asset::with('media')->find($value)) ? $label_html($a) : null)
            ->getOptionLabelsUsing(fn (array $values) => Asset::with('media')->whereIn('id', $values)->get()->mapWithKeys(fn ($a) => [$a->id => $label_html($a)])->all())
            ->helperText('Choose from the Media Library. Upload new files under Media → Library.');
    }
}
