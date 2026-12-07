<?php

use App\Models\Page;
use App\Models\Project;
use Illuminate\Database\Migrations\Migration;

/** Home "Selected projects": add TenuNYamaN (ViroFab pilot, Jia Curated 2026) as the first project. */
return new class extends Migration
{
    public function up(): void
    {
        $p = Project::where('slug', 'tenunyaman-jia-curated-2026')->first();
        if (! $p) {
            return;
        }
        $p->update(['is_featured' => true, 'sort' => -1]);

        // If the home block lists projects by hand, put TenuNYamaN first there too
        if ($home = Page::where('slug', 'home')->first()) {
            foreach (['en', 'id'] as $l) {
                $blocks = $home->getTranslation('blocks', $l, false) ?: [];
                foreach ($blocks as &$b) {
                    if (($b['type'] ?? null) === 'projects' && ($b['data']['source'] ?? 'featured') === 'selected') {
                        $ids = array_values(array_diff(array_map('intval', (array) ($b['data']['projects'] ?? [])), [$p->id]));
                        $b['data']['projects'] = array_merge([$p->id], $ids);
                    }
                }
                unset($b);
                $home->setTranslation('blocks', $l, $blocks);
            }
            $home->save();
        }
    }

    public function down(): void {}
};
