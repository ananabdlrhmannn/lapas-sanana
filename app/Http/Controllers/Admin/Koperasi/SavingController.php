<?php

namespace App\Http\Controllers\Admin\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\Member;
use App\Models\Koperasi\Saving;
use App\Services\Koperasi\CashBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SavingController extends Controller
{
    public function store(Request $request, Member $member)
    {
        $request->merge(['amount' => parse_money($request->amount)]);
        $data = $request->validate([
            'date' => 'required|date',
            'type' => ['required', Rule::in(array_keys(Saving::TYPES))],
            'direction' => ['required', Rule::in(['setor', 'tarik'])],
            'amount' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ], [], ['amount' => 'nominal']);

        if ($data['direction'] === 'tarik' && $data['amount'] > $member->savingBalance($data['type'])) {
            return back()->withErrors(['amount' => 'Penarikan melebihi saldo '.Saving::TYPES[$data['type']].' ('.rupiah($member->savingBalance($data['type'])).').'])->withInput();
        }

        DB::transaction(function () use ($member, $data) {
            $saving = $member->savings()->create($data);
            $in = $data['direction'] === 'setor';
            CashBook::record($saving, $in ? 'masuk' : 'keluar', $data['amount'], $data['date'],
                $in ? 'Simpanan Anggota' : 'Penarikan Simpanan',
                ($in ? 'Setoran ' : 'Penarikan ').strtolower(Saving::TYPES[$data['type']]).' — '.$member->name.' ('.$member->member_no.')');
        });

        return back()->with('success', 'Transaksi simpanan dicatat dan masuk buku kas.');
    }

    public function destroy(Saving $saving)
    {
        DB::transaction(function () use ($saving) {
            CashBook::forget($saving);
            $saving->delete();
        });

        return back()->with('success', 'Transaksi simpanan dihapus.');
    }
}
