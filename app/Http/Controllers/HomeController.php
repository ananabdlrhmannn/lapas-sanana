<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\News;
use App\Models\Slider;
use App\Models\Video;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('is_active', true)->orderBy('sort_order')->latest()->take(8)->get();

        // Bila belum ada slider, tampilkan berita unggulan/terbaru sebagai carousel (seperti website Kanwil).
        $featured = $sliders->isEmpty()
            ? News::published()->whereNotNull('thumbnail')->orderByDesc('is_featured')->latestPublished()->take(5)->get()
            : collect();

        return view('home', [
            'sliders' => $sliders,
            'featured' => $featured,
            'news' => News::published()->with('category')->latestPublished()->take(6)->get(),
            'video' => Video::where('is_published', true)->latest()->first(),
            'galleries' => Gallery::where('is_published', true)->orderBy('sort_order')->latest()->take(9)->get(),
        ]);
    }
}
