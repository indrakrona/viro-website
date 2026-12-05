<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use App\Support\Seo\Seo;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function __construct(protected Seo $seo) {}

    public function index(Request $request)
    {
        $page = Page::where('slug', 'journal')->first();
        $cat = $request->query('category');
        $posts = Post::published()->with(['media', 'category'])
            ->when($cat, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $cat)))
            ->paginate(9)->withQueryString();
        $categories = PostCategory::has('posts')->get();
        $this->seo->for($page)->set(['title' => $page?->title ?: __('site.journal')])->crumb(__('site.journal'), localized_url('journal'));
        return view('site.journal.index', compact('page', 'posts', 'categories', 'cat'));
    }

    public function show(string $slug)
    {
        $post = Post::published()->where('slug', $slug)->with(['media', 'category', 'author', 'brand'])->firstOrFail();
        $this->seo->for($post)->set(['type' => 'article'])
            ->crumb(__('site.journal'), localized_url('journal'))
            ->crumb($post->title, $post->url());
        $more = Post::published()->where('id', '!=', $post->id)->with('media')->take(3)->get();
        return view('site.journal.show', compact('post', 'more'));
    }
}
