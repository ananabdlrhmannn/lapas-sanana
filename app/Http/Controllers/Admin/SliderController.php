<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Slider;
use App\Support\ImageUploader;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index()
    {
        return view('admin.sliders.index', [
            'sliders' => Slider::orderBy('sort_order')->latest()->get(),
            'recentNews' => News::whereNotNull('thumbnail')->latest('published_at')->take(15)->get(['id', 'title']),
        ]);
    }

    public function create()
    {
        return view('admin.sliders.form', ['slider' => new Slider(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['image'] = ImageUploader::store($request->file('image'), 'sliders', 1920);
        Slider::create($data);

        return redirect()->route('admin.sliders.index')->with('success', 'Slide ditambahkan.');
    }

    /** Buat slide langsung dari berita yang sudah ada (judul, ringkasan, gambar, tautan). */
    public function fromNews(Request $request)
    {
        $news = News::findOrFail($request->validate(['news_id' => 'required|exists:news,id'])['news_id']);
        abort_unless($news->thumbnail, 422, 'Berita belum memiliki gambar.');
        Slider::create([
            'title' => $news->title,
            'caption' => $news->summary,
            'image' => $news->thumbnail,
            'link' => route('news.show', $news->slug, false),
            'sort_order' => 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Slide dibuat dari berita.');
    }

    public function edit(Slider $slider)
    {
        return view('admin.sliders.form', compact('slider'));
    }

    public function update(Request $request, Slider $slider)
    {
        $data = $this->validated($request, false);
        if ($request->hasFile('image')) {
            $this->deleteIfUnused($slider->image, $slider->id);
            $data['image'] = ImageUploader::store($request->file('image'), 'sliders', 1920);
        }
        $slider->update($data);

        return redirect()->route('admin.sliders.index')->with('success', 'Slide diperbarui.');
    }

    public function destroy(Slider $slider)
    {
        $this->deleteIfUnused($slider->image, $slider->id);
        $slider->delete();

        return back()->with('success', 'Slide dihapus.');
    }

    private function deleteIfUnused(?string $path, int $sliderId): void
    {
        // Jangan hapus gambar yang juga dipakai sebagai gambar berita.
        if ($path && ! News::where('thumbnail', $path)->exists() && ! Slider::where('image', $path)->where('id', '!=', $sliderId)->exists()) {
            ImageUploader::delete($path);
        }
    }

    private function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'caption' => 'nullable|string|max:400',
            'link' => ['nullable', 'string', 'max:255', 'regex:#^(/(?!/)|https?://)#i'],
            'sort_order' => 'nullable|integer|min:0',
            'image' => ($creating ? 'required' : 'nullable').'|image|mimes:jpg,jpeg,png,webp|max:6144',
        ], ['link.regex' => 'Tautan harus diawali / atau http(s)://'], ['title' => 'judul', 'image' => 'gambar']);
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
