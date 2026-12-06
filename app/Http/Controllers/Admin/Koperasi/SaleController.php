<?php

namespace App\Http\Controllers\Admin\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\Member;
use App\Models\Koperasi\Product;
use App\Models\Koperasi\Sale;
use App\Services\Koperasi\CashBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->date('from') ?? now()->startOfMonth();
        $to = $request->date('to') ?? now();
        $base = Sale::whereBetween('date', [$from->toDateString(), $to->toDateString()]);

        $profit = (int) DB::table('coop_sale_items')->join('coop_sales', 'coop_sales.id', '=', 'coop_sale_items.sale_id')
            ->whereBetween('coop_sales.date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('COALESCE(SUM(coop_sale_items.subtotal - coop_sale_items.qty * coop_sale_items.buy_price),0) as p')->value('p');

        return view('admin.koperasi.sales.index', [
            'sales' => (clone $base)->with('member', 'user')->withCount('items')->latest('date')->latest('id')->paginate(25)->withQueryString(),
            'from' => $from, 'to' => $to,
            'total' => (int) (clone $base)->sum('total'),
            'profit' => $profit,
        ]);
    }

    public function create()
    {
        return view('admin.koperasi.sales.create', [
            'products' => Product::where('is_active', true)->orderBy('name')->get(['id', 'name', 'unit', 'sell_price', 'stock']),
            'members' => Member::where('status', 'aktif')->orderBy('name')->get(['id', 'name', 'member_no']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'member_id' => 'nullable|exists:coop_members,id',
            'customer' => 'nullable|string|max:150',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:coop_products,id',
            'items.*.qty' => 'required|integer|min:1',
        ], ['items.required' => 'Tambahkan minimal satu barang.'], ['items.*.qty' => 'jumlah']);

        $sale = DB::transaction(function () use ($data, $request) {
            $lines = collect($data['items'])->groupBy('product_id')->map(fn ($g) => $g->sum('qty'));
            $products = Product::whereIn('id', $lines->keys())->lockForUpdate()->get()->keyBy('id');

            foreach ($lines as $id => $qty) {
                if ($products[$id]->stock < $qty) {
                    throw ValidationException::withMessages(['items' => "Stok {$products[$id]->name} tidak cukup (sisa {$products[$id]->stock})."]);
                }
            }

            $sale = Sale::create([
                'invoice_no' => Sale::nextNumber(), 'date' => $data['date'], 'member_id' => $data['member_id'] ?? null,
                'customer' => $data['customer'] ?? null, 'total' => 0, 'user_id' => $request->user()->id,
            ]);
            $total = 0;
            foreach ($lines as $id => $qty) {
                $p = $products[$id];
                $subtotal = $p->sell_price * $qty;
                $sale->items()->create(['product_id' => $p->id, 'product_name' => $p->name, 'qty' => $qty, 'price' => $p->sell_price, 'buy_price' => $p->buy_price, 'subtotal' => $subtotal]);
                $p->decrement('stock', $qty);
                $total += $subtotal;
            }
            $sale->update(['total' => $total]);
            CashBook::record($sale, 'masuk', $total, $sale->date, 'Penjualan Warung', 'Penjualan warung '.$sale->invoice_no);

            return $sale;
        });

        return redirect()->route('admin.koperasi.sales.show', $sale)->with('success', 'Penjualan dicatat: '.rupiah($sale->total));
    }

    public function show(Sale $sale)
    {
        $sale->load('items', 'member', 'user');

        return view('admin.koperasi.sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            foreach ($sale->items as $item) {
                $item->product?->increment('stock', $item->qty);
            }
            CashBook::forget($sale);
            $sale->delete();
        });

        return redirect()->route('admin.koperasi.sales.index')->with('success', 'Penjualan dibatalkan, stok dikembalikan.');
    }
}
