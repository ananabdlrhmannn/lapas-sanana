<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Official;
use App\Models\Page;

class PageController extends Controller
{
    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();
        if ($page->external_url) {
            return redirect()->away($page->external_url);
        }

        return view('pages.show', compact('page'));
    }

    public function gallery()
    {
        return view('pages.gallery', [
            'galleries' => Gallery::where('is_published', true)->orderBy('sort_order')->latest()->paginate(18),
        ]);
    }

    public function structure()
    {
        return view('pages.structure', [
            'levels' => Official::where('is_active', true)->orderBy('level')->orderBy('sort_order')->orderBy('id')->get()->groupBy('level'),
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
