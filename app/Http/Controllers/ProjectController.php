<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Page;
use App\Models\Project;
use App\Support\Seo\Seo;

class ProjectController extends Controller
{
    public function __construct(protected Seo $seo) {}

    public function index()
    {
        $projects = Project::published()->with(['media', 'brands', 'products'])->get();
        $page = Page::where('slug', 'projects')->first();
        $this->seo->for($page)->set(['title' => $page?->title ?: __('site.projects')])->crumb(__('site.projects'), localized_url('projects'));
        $sectors = $projects->pluck('sector')->filter()->unique()->values();
        $countries = $projects->pluck('country')->filter()->unique()->count();
        $brands = Brand::active()->where('kind', '!=', 'master')->get();
        return view('site.projects.index', compact('projects', 'page', 'sectors', 'countries', 'brands'));
    }

    public function show(string $slug)
    {
        $project = Project::published()->where('slug', $slug)->with(['media', 'brands', 'products.media'])->firstOrFail();
        $this->seo->for($project)->set(['type' => 'article'])
            ->crumb(__('site.projects'), localized_url('projects'))
            ->crumb($project->seo->breadcrumb_title ?: $project->title, $project->url());
        $all = Project::published()->get(['id', 'slug', 'title', 'sort', 'year']);
        $i = $all->search(fn ($p) => $p->id === $project->id);
        $next = $all[($i + 1) % max(1, $all->count())] ?? null;
        $prev = $all[($i - 1 + $all->count()) % max(1, $all->count())] ?? null;
        $related = Project::published()->where('id', '!=', $project->id)
            ->where(fn ($q) => $q->where('sector', $project->sector)->orWhere('country', $project->country))
            ->with('media')->take(3)->get();
        return view('site.projects.show', compact('project', 'next', 'prev', 'related'));
    }
}
