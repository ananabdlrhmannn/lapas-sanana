<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bmn\Asset;
use App\Models\Complaint;
use App\Models\Gallery;
use App\Models\Kepegawaian\Employee;
use App\Models\Koperasi\Cash;
use App\Models\Koperasi\Loan;
use App\Models\Koperasi\Member;
use App\Models\Koperasi\Product;
use App\Models\Koperasi\Sale;
use App\Models\News;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/** Dashboard menampilkan ringkasan sesuai peran pengguna yang login. */
class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();
        $data = [];

        if ($u->hasRole('editor')) {
            $months = collect(range(11, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
            $counts = News::where('published_at', '>=', $months->first())->get(['published_at'])
                ->groupBy(fn ($n) => $n->published_at->format('Y-m'))->map->count();
            $data['humas'] = [
                'news' => News::count(),
                'news_published' => News::where('is_published', true)->count(),
                'views' => (int) News::sum('views'),
                'galleries' => Gallery::count(),
                'chart' => [
                    'labels' => $months->map(fn (Carbon $m) => $m->locale('id')->translatedFormat('M Y'))->values(),
                    'data' => $months->map(fn (Carbon $m) => $counts[$m->format('Y-m')] ?? 0)->values(),
                ],
                'latest' => News::with('category')->latest('published_at')->take(5)->get(),
                'popular' => News::where('is_published', true)->orderByDesc('views')->take(5)->get(),
            ];
        }

        if ($u->hasRole('layanan')) {
            $data['layanan'] = [
                'complaints_new' => Complaint::where('status', 'baru')->count(),
                'visits_pending' => Visit::where('status', 'menunggu')->count(),
                'visits_today' => Visit::whereDate('visit_date', today())->count(),
                'complaints' => Complaint::latest()->take(5)->get(),
                'visits' => Visit::latest()->take(5)->get(),
            ];
        }

        if ($u->hasRole('keuangan')) {
            $month = [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()];
            $activeLoans = Loan::where('status', 'berjalan')->withSum('payments', 'amount')->get();
            $data['keuangan'] = [
                'balance' => Cash::balance(),
                'in' => (int) Cash::whereBetween('date', $month)->where('type', 'masuk')->sum('amount'),
                'out' => (int) Cash::whereBetween('date', $month)->where('type', 'keluar')->sum('amount'),
                'members' => Member::where('status', 'aktif')->count(),
                'outstanding' => $activeLoans->sum(fn ($l) => $l->remaining),
                'active_loans' => $activeLoans->count(),
                'sales_today' => (int) Sale::whereDate('date', today())->sum('total'),
                'low_stock' => Product::where('is_active', true)->whereColumn('stock', '<=', 'min_stock')->orderBy('stock')->take(6)->get(),
                'recent_cash' => Cash::latest('date')->latest('id')->take(6)->get(),
            ];
        }

        if ($u->hasRole('bmn')) {
            $live = Asset::where('status', '!=', 'Dihapus');
            $data['bmn'] = [
                'count' => (clone $live)->count(),
                'value' => (int) (clone $live)->selectRaw('COALESCE(SUM(value * quantity),0) as v')->value('v'),
                'conditions' => (clone $live)->select('condition', DB::raw('count(*) as c'))->groupBy('condition')->pluck('c', 'condition'),
                'categories' => (clone $live)->select('category', DB::raw('count(*) as c'))->groupBy('category')->orderByDesc('c')->take(6)->pluck('c', 'category'),
                'no_files' => (clone $live)->doesntHave('files')->count(),
                'recent' => Asset::latest()->take(5)->get(),
            ];
        }

        if ($u->hasRole('kepegawaian')) {
            $active = Employee::where('is_active', true);
            $all = (clone $active)->get();
            $data['kepegawaian'] = [
                'count' => $all->count(),
                'by_status' => $all->countBy('employment_status'),
                'by_gender' => $all->countBy('gender'),
                'promotions' => $all->filter(fn ($e) => $e->next_promotion && $e->next_promotion->between(now()->subMonths(6), now()->addMonths(6)))->sortBy('next_promotion')->take(8),
                'retirements' => $all->filter(fn ($e) => $e->retirement_date && $e->retirement_date->between(now()->subMonth(), now()->addYear()))->sortBy('retirement_date')->take(8),
                'incomplete' => (clone $active)->where(fn ($q) => $q->whereNull('birth_date')->orWhereNull('position'))->count(),
            ];
        }

        return view('admin.dashboard', $data);
    }
}
