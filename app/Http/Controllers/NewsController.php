<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->filled('kategori') ? Category::where('slug', $request->kategori)->first() : null;
        $q = trim((string) $request->get('q'));

        $news = News::published()->with('category')
            ->when($category, fn ($w) => $w->where('category_id', $category->id))
            ->when($q !== '', fn ($w) => $w->where(fn ($s) => $s->where('title', 'like', "%{$q}%")->orWhere('content', 'like', "%{$q}%")))
            ->latestPublished()
            ->paginate(9)->withQueryString();

        return view('news.index', [
            'news' => $news,
            'category' => $category,
            'q' => $q,
            'categories' => Category::withCount(['news' => fn ($w) => $w->published()])->orderBy('name')->get(),
        ]);
    }

    public function show(string $slug)
    {
        $news = News::published()->with('category')->where('slug', $slug)->firstOrFail();

        // Hitung kunjungan sekali per sesi.
        $key = 'viewed_news_'.$news->id;
        if (! session()->has($key)) {
            $news->increment('views');
            session()->put($key, true);
        }

        return view('news.show', [
            'news' => $news,
            'latest' => News::published()->where('id', '!=', $news->id)->latestPublished()->take(5)->get(),
            'related' => News::published()->where('id', '!=', $news->id)
                ->when($news->category_id, fn ($w) => $w->where('category_id', $news->category_id))
                ->latestPublished()->take(3)->get(),
            'categories' => Category::withCount(['news' => fn ($w) => $w->published()])->orderBy('name')->get(),
        ]);
    }
}
