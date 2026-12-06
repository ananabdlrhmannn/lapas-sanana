<?php

namespace App\Http\Controllers\Admin\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\Product;
use App\Models\Koperasi\Purchase;
use App\Services\Koperasi\CashBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.koperasi.products.index', [
            'products' => Product::query()
                ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
                ->when($request->low, fn ($q) => $q->whereColumn('stock', '<=', 'min_stock'))
                ->orderBy('name')->paginate(30)->withQueryString(),
            'purchases' => Purchase::with('product')->latest('date')->latest('id')->take(10)->get(),
            'stockValue' => (int) Product::selectRaw('COALESCE(SUM(stock * buy_price),0) as v')->where('stock', '>', 0)->value('v'),
        ]);
    }

    public function store(Request $request)
    {
        Product::create($this->validated($request) + ['stock' => 0]);

        return back()->with('success', 'Barang warung ditambahkan. Isi stok lewat "Belanja / Tambah Stok".');
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request));

        return back()->with('success', 'Barang diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'Barang dihapus.');
    }

    /** Belanja / tambah stok. */
    public function restock(Request $request)
    {
        $request->merge(['unit_cost' => parse_money($request->unit_cost)]);
        $data = $request->validate([
            'product_id' => 'required|exists:coop_products,id',
            'date' => 'required|date',
            'qty' => 'required|integer|min:1',
            'unit_cost' => 'required|integer|min:0',
            'supplier' => 'nullable|string|max:150',
        ], [], ['product_id' => 'barang', 'qty' => 'jumlah', 'unit_cost' => 'harga beli']);

        DB::transaction(function () use ($data, $request) {
            $purchase = Purchase::create($data + ['total' => $data['qty'] * $data['unit_cost']]);
            $product = $purchase->product;
            $product->increment('stock', $data['qty']);
            $product->update(['buy_price' => $data['unit_cost']]);
            if ($request->boolean('record_cash', true) && $purchase->total > 0) {
                CashBook::record($purchase, 'keluar', $purchase->total, $purchase->date, 'Belanja Warung',
                    'Belanja '.$product->name.' '.$data['qty'].' '.$product->unit.(! empty($data['supplier']) ? ' — '.$data['supplier'] : ''));
            }
        });

        return back()->with('success', 'Stok ditambahkan.');
    }

    public function destroyPurchase(Purchase $purchase)
    {
        DB::transaction(function () use ($purchase) {
            $purchase->product?->decrement('stock', $purchase->qty);
            CashBook::forget($purchase);
            $purchase->delete();
        });

        return back()->with('success', 'Catatan belanja dihapus dan stok dikurangi.');
    }

    private function validated(Request $request): array
    {
        $request->merge(['buy_price' => parse_money($request->buy_price), 'sell_price' => parse_money($request->sell_price)]);
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'unit' => 'required|string|max:20',
            'buy_price' => 'required|integer|min:0',
            'sell_price' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
        ], [], ['name' => 'nama barang', 'sell_price' => 'harga jual', 'buy_price' => 'harga beli']);
        $data['min_stock'] = $data['min_stock'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }
}
