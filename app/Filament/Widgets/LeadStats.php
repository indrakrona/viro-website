<?php

namespace App\Filament\Widgets;

use App\Models\Asset;
use App\Models\Inquiry;
use App\Models\NotFoundLog;
use App\Models\Project;
use App\Models\Subscriber;
use Filament\Widgets\StatsOverviewWidget as Base;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LeadStats extends Base
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $trend = collect(range(13, 0))->map(fn ($d) => Inquiry::whereDate('created_at', now()->subDays($d))->count())->all();
        $missingAlt = Asset::where(fn ($w) => $w->whereNull('alt')->orWhere('alt', '{}'))->count();
        return [
            Stat::make('New enquiries', Inquiry::where('status', 'new')->count())->description(Inquiry::where('created_at', '>=', now()->startOfMonth())->count().' this month')->chart($trend)->color('warning')->url(url('admin/inquiries')),
            Stat::make('Sample requests (30 days)', Inquiry::where('type', 'sample')->where('created_at', '>=', now()->subDays(30))->count())->color('success'),
            Stat::make('Projects published', Project::where('is_published', true)->count())->description(Project::distinct('country')->count('country').' countries'),
            Stat::make('Newsletter subscribers', Subscriber::count()),
            Stat::make('Images missing alt text', $missingAlt)->color($missingAlt ? 'danger' : 'success')->url(url('admin/assets')),
            Stat::make('Unresolved 404s', NotFoundLog::where('is_resolved', false)->count())->color('gray')->url(url('admin/not-found-logs')),
        ];
    }
}
