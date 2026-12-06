<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Visit;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $months = collect(range(11, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $from = $months->first();
        $counts = News::where('published_at', '>=', $from)->get(['published_at'])
            ->groupBy(fn ($n) => $n->published_at->format('Y-m'))->map->count();

        return view('admin.dashboard', [
            'stats' => [
                'news' => News::count(),
                'news_published' => News::where('is_published', true)->count(),
                'views' => (int) News::sum('views'),
                'galleries' => Gallery::count(),
                'complaints_new' => Complaint::where('status', 'baru')->count(),
                'visits_pending' => Visit::where('status', 'menunggu')->count(),
            ],
            'chart' => [
                'labels' => $months->map(fn (Carbon $m) => $m->locale('id')->translatedFormat('M Y'))->values(),
                'data' => $months->map(fn (Carbon $m) => $counts[$m->format('Y-m')] ?? 0)->values(),
            ],
            'latestNews' => News::with('category')->latest('published_at')->take(6)->get(),
            'popularNews' => News::where('is_published', true)->orderByDesc('views')->take(5)->get(),
            'complaints' => Complaint::latest()->take(5)->get(),
            'visits' => Visit::latest()->take(5)->get(),
        ]);
    }
}
