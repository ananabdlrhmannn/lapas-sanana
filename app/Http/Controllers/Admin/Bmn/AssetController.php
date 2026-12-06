<?php

namespace App\Http\Controllers\Admin\Bmn;

use App\Http\Controllers\Controller;
use App\Models\Bmn\Asset;
use App\Models\Bmn\AssetFile;
use App\Support\PrivateFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    private function filtered(Request $request)
    {
        return Asset::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%")->orWhere('brand', 'like', "%{$s}%")->orWhere('holder', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->when($request->condition, fn ($q, $c) => $q->where('condition', $c))
            ->when($request->location, fn ($q, $l) => $q->where('location', $l))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s), fn ($q) => $q->where('status', '!=', 'Dihapus'));
    }

    public function index(Request $request)
    {
        $base = $this->filtered($request);

        return view('admin.bmn.assets.index', [
            'assets' => (clone $base)->with('coverImage')->withCount('files')->orderBy('code')->orderBy('nup')->paginate(25)->withQueryString(),
            'totalValue' => (int) (clone $base)->selectRaw('COALESCE(SUM(value * quantity),0) as v')->value('v'),
            'totalCount' => (clone $base)->count(),
            'byCondition' => (clone $base)->select('condition', DB::raw('count(*) as c'))->groupBy('condition')->pluck('c', 'condition'),
            'locations' => Asset::whereNotNull('location')->distinct()->orderBy('location')->pluck('location'),
        ]);
    }

    public function create()
    {
        return view('admin.bmn.assets.form', [
            'asset' => new Asset(['quantity' => 1, 'unit' => 'unit', 'condition' => 'Baik', 'status' => 'Aktif']),
            'locations' => Asset::whereNotNull('location')->distinct()->orderBy('location')->pluck('location'),
        ]);
    }

    public function store(Request $request)
    {
        $asset = Asset::create($this->validated($request));
        $this->storeFiles($request, $asset);

        return redirect()->route('admin.bmn.assets.show', $asset)->with('success', 'Aset ditambahkan. QR Code siap dicetak.');
    }

    public function show(Asset $asset)
    {
        $asset->load('images', 'documents');

        return view('admin.bmn.assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        return view('admin.bmn.assets.form', [
            'asset' => $asset,
            'locations' => Asset::whereNotNull('location')->distinct()->orderBy('location')->pluck('location'),
        ]);
    }

    public function update(Request $request, Asset $asset)
    {
        $asset->update($this->validated($request, $asset));
        $this->storeFiles($request, $asset);

        return redirect()->route('admin.bmn.assets.show', $asset)->with('success', 'Data aset diperbarui.');
    }

    public function destroy(Asset $asset)
    {
        foreach ($asset->files as $f) {
            PrivateFile::delete($f->path);
        }
        $asset->delete();

        return redirect()->route('admin.bmn.assets.index')->with('success', 'Aset dihapus permanen beserta file-filenya.');
    }

    public function upload(Request $request, Asset $asset)
    {
        $this->storeFiles($request, $asset, true);

        return back()->with('success', 'File ditambahkan.');
    }

    public function destroyFile(AssetFile $file)
    {
        PrivateFile::delete($file->path);
        $file->delete();

        return back()->with('success', 'File dihapus.');
    }

    /** Cetak label QR: satu aset (?id=) atau semua sesuai filter. */
    public function labels(Request $request)
    {
        $assets = $request->filled('ids')
            ? Asset::whereIn('id', (array) $request->ids)->orderBy('code')->get()
            : $this->filtered($request)->orderBy('code')->orderBy('nup')->limit(300)->get();

        return view('admin.bmn.assets.labels', compact('assets'));
    }

    public function export(Request $request)
    {
        $rows = $this->filtered($request)->orderBy('code')->orderBy('nup')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode Barang', 'NUP', 'Nama Barang', 'Kategori', 'Merek/Tipe', 'Tgl Perolehan', 'Nilai Satuan', 'Jumlah', 'Satuan', 'Nilai Total', 'Kondisi', 'Lokasi', 'Penanggung Jawab', 'Status', 'Keterangan'], ';');
            foreach ($rows as $a) {
                fputcsv($out, csv_safe([$a->code, $a->nup, $a->name, $a->category, $a->brand, $a->acquired_at?->format('d/m/Y'), $a->value, $a->quantity, $a->unit, $a->value * $a->quantity, $a->condition, $a->location, $a->holder, $a->status, $a->notes]), ';');
            }
            fclose($out);
        }, 'daftar-bmn-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function storeFiles(Request $request, Asset $asset, bool $required = false): void
    {
        $request->validate([
            'images' => ($required ? 'required_without:documents|' : 'nullable|').'array|max:20',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:8192',
            'documents' => ($required ? 'required_without:images|' : 'nullable|').'array|max:20',
            'documents.*' => 'file|mimes:pdf|max:20480',
        ], ['images.required_without' => 'Pilih minimal satu gambar atau PDF.'], ['images.*' => 'gambar', 'documents.*' => 'file PDF']);

        foreach ($request->file('images', []) as $img) {
            $stored = PrivateFile::storeImage($img, 'bmn/'.$asset->id);
            $asset->files()->create($stored + ['kind' => 'image', 'title' => pathinfo($img->getClientOriginalName(), PATHINFO_FILENAME)]);
        }
        foreach ($request->file('documents', []) as $doc) {
            $stored = PrivateFile::store($doc, 'bmn/'.$asset->id);
            $asset->files()->create($stored + ['kind' => 'document', 'title' => pathinfo($doc->getClientOriginalName(), PATHINFO_FILENAME)]);
        }
    }

    private function validated(Request $request, ?Asset $asset = null): array
    {
        $request->merge(['value' => parse_money($request->value)]);

        return $request->validate([
            'code' => 'required|string|max:30',
            'nup' => ['nullable', 'string', 'max:20', Rule::unique('assets')->where('code', $request->code)->ignore($asset?->id)],
            'name' => 'required|string|max:200',
            'category' => 'required|string|max:60',
            'brand' => 'nullable|string|max:150',
            'specification' => 'nullable|string|max:2000',
            'acquired_at' => 'nullable|date',
            'value' => 'nullable|integer|min:0',
            'quantity' => 'required|integer|min:1',
            'unit' => 'required|string|max:20',
            'condition' => ['required', Rule::in(Asset::CONDITIONS)],
            'location' => 'nullable|string|max:150',
            'holder' => 'nullable|string|max:150',
            'status' => ['required', Rule::in(Asset::STATUSES)],
            'notes' => 'nullable|string|max:2000',
        ], ['nup.unique' => 'Kombinasi kode barang dan NUP ini sudah terdaftar.'], [
            'code' => 'kode barang', 'name' => 'nama barang', 'category' => 'kategori', 'value' => 'nilai perolehan', 'quantity' => 'jumlah',
        ]) + ['value' => 0];
    }
}
