<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ImageUploader;
use Illuminate\Http\Request;

/** Unggah gambar dari editor isi berita/halaman. */
class UploadController extends Controller
{
    public function image(Request $request)
    {
        $request->validate(['image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:5120']);
        $path = ImageUploader::store($request->file('image'), 'news/content', 1400);

        return response()->json(['url' => media_url($path)]);
    }
}
