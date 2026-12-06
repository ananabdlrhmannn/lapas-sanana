<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class VideoController extends Controller
{
    public function index()
    {
        return view('admin.videos.index', ['videos' => Video::latest()->get()]);
    }

    public function store(Request $request)
    {
        Video::create($this->validated($request));

        return back()->with('success', 'Video ditambahkan. Video terbaru yang aktif tampil di beranda.');
    }

    public function update(Request $request, Video $video)
    {
        $video->update($this->validated($request));

        return back()->with('success', 'Video diperbarui.');
    }

    public function destroy(Video $video)
    {
        $video->delete();

        return back()->with('success', 'Video dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'url' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ], [], ['title' => 'judul', 'url' => 'link YouTube']);
        $id = Video::parseYoutubeId($data['url']);
        if (! $id) {
            throw ValidationException::withMessages(['url' => 'Link YouTube tidak dikenali.']);
        }

        return ['title' => $data['title'], 'youtube_id' => $id, 'description' => $data['description'] ?? null, 'is_published' => $request->boolean('is_published', true)];
    }
}
