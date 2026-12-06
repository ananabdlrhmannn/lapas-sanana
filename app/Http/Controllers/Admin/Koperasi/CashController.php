<?php

namespace App\Http\Controllers\Admin\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\Cash;
use App\Support\PrivateFile;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class CashController extends Controller
{
    private function period(Request $request): array
    {
        $from = $request->date('from') ?? now()->startOfMonth();
        $to = $request->date('to') ?? now()->endOfMonth();

        return [Carbon::parse($from)->startOfDay(), Carbon::parse($to)->endOfDay()];
    }

    private function query(Request $request)
    {
        [$from, $to] = $this->period($request);

        return Cash::with('user')
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->when($request->q, fn ($q, $s) => $q->where('description', 'like', "%{$s}%"));
    }

    public function index(Request $request)
    {
        [$from, $to] = $this->period($request);
        $base = $this->query($request);

        return view('admin.koperasi.cash.index', [
            'rows' => (clone $base)->orderByDesc('date')->orderByDesc('id')->paginate(25)->withQueryString(),
            'from' => $from, 'to' => $to,
            'opening' => Cash::balance($from->copy()->subDay()->toDateString()),
            'in' => (int) (clone $base)->where('type', 'masuk')->sum('amount'),
            'out' => (int) (clone $base)->where('type', 'keluar')->sum('amount'),
            'balance' => Cash::balance(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('attachment')) {
            $data['attachment'] = PrivateFile::store($request->file('attachment'), 'koperasi/bukti')['path'];
        }
        Cash::create($data + ['user_id' => $request->user()->id]);

        return back()->with('success', 'Transaksi kas dicatat.');
    }

    public function update(Request $request, Cash $cash)
    {
        abort_if($cash->is_automatic, 422, 'Transaksi otomatis diubah dari menu asalnya (simpanan/pinjaman/warung).');
        $data = $this->validated($request);
        if ($request->hasFile('attachment')) {
            PrivateFile::delete($cash->attachment);
            $data['attachment'] = PrivateFile::store($request->file('attachment'), 'koperasi/bukti')['path'];
        }
        $cash->update($data);

        return back()->with('success', 'Transaksi kas diperbarui.');
    }

    public function destroy(Cash $cash)
    {
        abort_if($cash->is_automatic, 422, 'Transaksi otomatis dihapus dari menu asalnya (simpanan/pinjaman/warung).');
        PrivateFile::delete($cash->attachment);
        $cash->delete();

        return back()->with('success', 'Transaksi kas dihapus.');
    }

    public function attachment(Cash $cash)
    {
        return PrivateFile::response($cash->attachment);
    }

    public function report(Request $request)
    {
        [$from, $to] = $this->period($request);
        $rows = $this->query($request)->orderBy('date')->orderBy('id')->get();

        return view('admin.koperasi.cash.report', [
            'rows' => $rows, 'from' => $from, 'to' => $to,
            'opening' => Cash::balance($from->copy()->subDay()->toDateString()),
        ]);
    }

    public function export(Request $request)
    {
        [$from, $to] = $this->period($request);
        $rows = $this->query($request)->orderBy('date')->orderBy('id')->get();
        $saldo = Cash::balance($from->copy()->subDay()->toDateString());

        return response()->streamDownload(function () use ($rows, $saldo) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal', 'Kategori', 'Uraian', 'Masuk', 'Keluar', 'Saldo'], ';');
            fputcsv($out, ['', 'Saldo awal', '', '', '', $saldo], ';');
            foreach ($rows as $r) {
                $saldo += $r->type === 'masuk' ? $r->amount : -$r->amount;
                fputcsv($out, csv_safe([$r->date->format('d/m/Y'), $r->category, $r->description, $r->type === 'masuk' ? $r->amount : '', $r->type === 'keluar' ? $r->amount : '', $saldo]), ';');
            }
            fclose($out);
        }, 'kas-koperasi-'.$from->format('Ymd').'-'.$to->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validated(Request $request): array
    {
        $request->merge(['amount' => parse_money($request->amount)]);
        $data = $request->validate([
            'date' => 'required|date',
            'type' => ['required', Rule::in(['masuk', 'keluar'])],
            'category' => 'required|string|max:60',
            'description' => 'nullable|string|max:255',
            'amount' => 'required|integer|min:1',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ], [], ['date' => 'tanggal', 'type' => 'jenis', 'category' => 'kategori', 'amount' => 'nominal', 'attachment' => 'bukti']);
        unset($data['attachment']);

        return $data;
    }
}
