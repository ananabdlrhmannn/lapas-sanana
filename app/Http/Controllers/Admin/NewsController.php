<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\News;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $news = News::with('category', 'user')
            ->when($request->q, fn ($w, $q) => $w->where('title', 'like', "%{$q}%"))
            ->when($request->category, fn ($w, $c) => $w->where('category_id', $c))
            ->when($request->status === 'draft', fn ($w) => $w->where('is_published', false))
            ->when($request->status === 'publish', fn ($w) => $w->where('is_published', true))
            ->when($request->status === 'imported', fn ($w) => $w->whereNotNull('legacy_source'))
            ->orderByDesc('published_at')->orderByDesc('id')
            ->paginate(15)->withQueryString();

        return view('admin.news.index', ['news' => $news, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.news.form', ['news' => new News(['is_published' => true, 'published_at' => now()]), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = News::uniqueSlug(($data['slug'] ?? null) ?: $data['title']);
        $data['user_id'] = $request->user()->id;
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = ImageUploader::store($request->file('thumbnail'), 'news');
        }
        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news)
    {
        return view('admin.news.form', ['news' => $news, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, News $news)
    {
        $data = $this->validated($request, $news);
        $data['slug'] = ! empty($data['slug']) && $data['slug'] !== $news->slug ? News::uniqueSlug($data['slug'], $news->id) : $news->slug;
        if ($request->hasFile('thumbnail')) {
            ImageUploader::delete($news->thumbnail);
            $data['thumbnail'] = ImageUploader::store($request->file('thumbnail'), 'news');
        } elseif ($request->boolean('remove_thumbnail')) {
            ImageUploader::delete($news->thumbnail);
            $data['thumbnail'] = null;
        }
        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        ImageUploader::delete($news->thumbnail);
        $news->delete();

        return back()->with('success', 'Berita dihapus.');
    }

    private function validated(Request $request, ?News $news = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:250',
            'slug' => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9-]+$/', Rule::unique('news', 'slug')->ignore($news?->id)],
            'category_id' => 'nullable|exists:categories,id',
            'new_category' => 'nullable|string|max:60',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'published_at' => 'nullable|date',
        ], ['slug.regex' => 'Slug hanya boleh huruf kecil, angka, dan tanda minus.'], [
            'title' => 'judul', 'content' => 'isi berita', 'thumbnail' => 'gambar utama',
        ]);

        if (! empty($data['new_category'])) {
            $data['category_id'] = Category::findOrCreateByName($data['new_category'])->id;
        }
        unset($data['new_category'], $data['thumbnail']);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['published_at'] = $data['published_at'] ?? now();

        return $data;
    }
}
