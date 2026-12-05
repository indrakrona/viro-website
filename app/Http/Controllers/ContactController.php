<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Inquiry;
use App\Models\Page;
use App\Models\Product;
use App\Models\Subscriber;
use App\Support\Seo\Seo;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(protected Seo $seo) {}

    public function show(Request $request)
    {
        $page = Page::where('slug', 'contact')->first();
        $this->seo->for($page)->set(['title' => $page?->title ?: __('site.contact')])->crumb(__('site.contact'), localized_url('contact'));
        $products = Product::active()->get(['id', 'name']);
        $brands = Brand::active()->get(['id', 'name', 'slug']);
        $type = in_array($request->query('type'), array_keys(Inquiry::types())) ? $request->query('type') : 'project';
        return view('site.contact', compact('page', 'products', 'brands', 'type'));
    }

    public function store(Request $request)
    {
        // Honeypot: bots fill the hidden "website" field
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true]);
        }
        $data = $request->validate([
            'type' => 'required|in:'.implode(',', array_keys(Inquiry::types())),
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'phone' => 'nullable|string|max:40',
            'company' => 'nullable|string|max:160',
            'role' => 'nullable|string|max:120',
            'country' => 'nullable|string|max:80',
            'brand_interest' => 'nullable|string|max:60',
            'products' => 'nullable|array',
            'products.*' => 'string|max:80',
            'project_stage' => 'nullable|string|max:40',
            'timeline' => 'nullable|string|max:80',
            'address' => 'nullable|string|max:600',
            'message' => 'nullable|string|max:5000',
            'consent' => 'accepted',
            'locale' => 'nullable|in:en,id',
            'source_url' => 'nullable|string|max:255',
        ]);
        unset($data['consent']);
        $utm = collect($request->only(['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content']))->filter()->all();
        $inquiry = Inquiry::create($data + [
            'utm' => $utm ?: null,
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 250),
            'locale' => $data['locale'] ?? 'en',
        ]);
        // Email notification is configured later (recipient to be decided) — stored in the CMS for now.
        return $request->wantsJson()
            ? response()->json(['ok' => true, 'id' => $inquiry->id, 'name' => strtok($inquiry->name, ' ')])
            : back()->with('inquiry_sent', strtok($inquiry->name, ' '));
    }

    public function subscribe(Request $request)
    {
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true]);
        }
        $data = $request->validate(['email' => 'required|email|max:160', 'locale' => 'nullable|in:en,id']);
        Subscriber::firstOrCreate(['email' => mb_strtolower($data['email'])], ['locale' => $data['locale'] ?? 'en']);
        return $request->wantsJson() ? response()->json(['ok' => true]) : back()->with('subscribed', true);
    }
}
