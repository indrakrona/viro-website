<x-filament-panels::page>
    @php
        $rows = $this->getRows();
        $dot = fn ($s) => $s === null ? '#d1d5db' : ($s >= 70 ? '#16a34a' : ($s >= 40 ? '#f59e0b' : '#dc2626'));
        $avg = fn ($k, $l) => ($c = collect($rows)->pluck("scores.$l.$k")->filter(fn ($v) => $v !== null))->count() ? (int) round($c->avg()) : null;
        $missing = collect($rows)->filter(fn ($r) => ! $r['kp'][0])->count();
    @endphp
    <div class="grid gap-4 md:grid-cols-4">
        @foreach ([['SEO · EN', $avg('seo', 'en')], ['Readability · EN', $avg('readability', 'en')], ['SEO · ID', $avg('seo', 'id')], ['Missing EN keyphrase', $missing]] as [$label, $v])
            <x-filament::section>
                <div class="text-sm text-gray-500">{{ $label }}</div>
                <div class="text-3xl font-bold" style="color: {{ str_starts_with($label, 'Missing') ? ($v ? '#dc2626' : '#16a34a') : $dot($v) }}">{{ $v ?? '—' }}</div>
            </x-filament::section>
        @endforeach
    </div>
    <x-filament::section>
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-gray-500 border-b">
                <th class="py-2 pr-4">Type</th><th class="pr-4">Title</th><th class="pr-4">Focus keyphrase (EN / ID)</th><th class="pr-4">SEO title</th><th class="pr-4">Meta desc.</th><th class="pr-4">SEO EN</th><th class="pr-4">Read. EN</th><th class="pr-4">SEO ID</th><th></th>
            </tr></thead>
            <tbody>
            @foreach ($rows as $r)
                <tr class="border-b border-gray-100">
                    <td class="py-2 pr-4"><x-filament::badge color="gray">{{ $r['type'] }}</x-filament::badge></td>
                    <td class="pr-4 font-medium">{{ $r['title'] }} @if($r['cornerstone'])<span title="Cornerstone">★</span>@endif @if($r['noindex'])<x-filament::badge color="danger">noindex</x-filament::badge>@endif</td>
                    <td class="pr-4">{{ $r['kp'][0] ?: '—' }} <span class="text-gray-400">/ {{ $r['kp'][1] ?: '—' }}</span></td>
                    <td class="pr-4">{!! ($r['title_set'][0] ? '✓' : '<span class="text-gray-400">auto</span>').' / '.($r['title_set'][1] ? '✓' : '<span class="text-gray-400">auto</span>') !!}</td>
                    <td class="pr-4">{!! ($r['desc_set'][0] ? '✓' : '<span class="text-red-500">✕</span>').' / '.($r['desc_set'][1] ? '✓' : '<span class="text-red-500">✕</span>') !!}</td>
                    @foreach ([['en', 'seo'], ['en', 'readability'], ['id', 'seo']] as [$l, $k])
                        @php $s = $r['scores'][$l][$k] ?? null; @endphp
                        <td class="pr-4"><span style="display:inline-flex;align-items:center;gap:6px"><span style="width:10px;height:10px;border-radius:50%;background:{{ $dot($s) }}"></span>{{ $s ?? '—' }}</span></td>
                    @endforeach
                    <td class="whitespace-nowrap"><a class="text-primary-600 underline" href="{{ $r['edit'] }}">Edit</a> @if($r['view'])· <a class="underline" target="_blank" href="{{ $r['view'] }}">View</a>@endif</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </x-filament::section>
</x-filament-panels::page>
