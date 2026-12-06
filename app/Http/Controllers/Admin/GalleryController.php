<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Support\ImageUploader;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        return view('admin.galleries.index', ['galleries' => Gallery::orderBy('sort_order')->latest()->paginate(24)]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:200',
            'description' => 'nullable|string|max:500',
            'images' => 'required|array|max:20',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:6144',
        ], [], ['images' => 'foto', 'images.*' => 'foto']);

        foreach ($request->file('images') as $i => $file) {
            Gallery::create([
                'title' => $request->title ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'description' => $request->description,
                'image' => ImageUploader::store($file, 'galleries'),
                'is_published' => true,
                'user_id' => $request->user()->id,
            ]);
        }

        return back()->with('success', count($request->file('images')).' foto ditambahkan ke galeri.');
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
        ]);
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $gallery->update($data);

        return back()->with('success', 'Foto diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        ImageUploader::delete($gallery->image);
        $gallery->delete();

        return back()->with('success', 'Foto dihapus.');
    }
}
