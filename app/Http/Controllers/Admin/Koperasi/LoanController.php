<?php

namespace App\Http\Controllers\Admin\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Koperasi\Loan;
use App\Models\Koperasi\LoanPayment;
use App\Models\Koperasi\Member;
use App\Services\Koperasi\CashBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $loans = Loan::with('member')->withSum('payments', 'amount')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->whereHas('member', fn ($m) => $m->where('name', 'like', "%{$s}%"))->orWhere('loan_no', 'like', "%{$s}%")))
            ->orderByRaw("CASE WHEN status = 'berjalan' THEN 0 ELSE 1 END")->orderByDesc('date')
            ->paginate(20)->withQueryString();

        $active = Loan::where('status', 'berjalan')->withSum('payments', 'amount')->get();

        return view('admin.koperasi.loans.index', [
            'loans' => $loans,
            'outstanding' => $active->sum(fn ($l) => $l->remaining),
            'activeCount' => $active->count(),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.koperasi.loans.form', [
            'members' => Member::where('status', 'aktif')->orderBy('name')->get(['id', 'name', 'member_no']),
            'selected' => $request->integer('member'),
            'loanNo' => Loan::nextNumber(),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['principal' => parse_money($request->principal)]);
        $data = $request->validate([
            'loan_no' => 'required|string|max:20|unique:coop_loans,loan_no',
            'member_id' => 'required|exists:coop_members,id',
            'date' => 'required|date',
            'principal' => 'required|integer|min:1000',
            'interest_rate' => 'required|numeric|min:0|max:10',
            'tenor_months' => 'required|integer|min:1|max:120',
            'purpose' => 'nullable|string|max:255',
        ], [], ['member_id' => 'anggota', 'principal' => 'pokok pinjaman', 'interest_rate' => 'bunga', 'tenor_months' => 'lama angsuran']);

        $data += Loan::calculate($data['principal'], (float) $data['interest_rate'], (int) $data['tenor_months']);

        $loan = DB::transaction(function () use ($data, $request) {
            $loan = Loan::create($data);
            if ($request->boolean('record_cash', true)) {
                CashBook::record($loan, 'keluar', $loan->principal, $loan->date, 'Pencairan Pinjaman',
                    'Pencairan pinjaman '.$loan->loan_no.' — '.$loan->member->name);
            }

            return $loan;
        });

        return redirect()->route('admin.koperasi.loans.show', $loan)->with('success', 'Pinjaman dicatat. Pencairan masuk buku kas (keluar).');
    }

    public function show(Loan $loan)
    {
        $loan->load('member', 'payments');
        $schedule = collect(range(1, $loan->tenor_months))->map(fn ($i) => [
            'no' => $i,
            'due' => $loan->date->copy()->addMonthsNoOverflow($i),
            'amount' => $i === $loan->tenor_months ? $loan->total - $loan->installment * ($loan->tenor_months - 1) : $loan->installment,
        ]);
        $paid = $loan->paid;
        $schedule = $schedule->map(function ($row) use (&$paid) {
            $row['paid'] = $paid >= $row['amount'];
            $paid -= $row['amount'];

            return $row;
        });

        return view('admin.koperasi.loans.show', compact('loan', 'schedule'));
    }

    public function destroy(Loan $loan)
    {
        DB::transaction(function () use ($loan) {
            foreach ($loan->payments as $p) {
                CashBook::forget($p);
            }
            CashBook::forget($loan);
            $loan->delete();
        });

        return redirect()->route('admin.koperasi.loans.index')->with('success', 'Pinjaman dan angsurannya dihapus (termasuk catatan kas).');
    }

    public function pay(Request $request, Loan $loan)
    {
        $request->merge(['amount' => parse_money($request->amount)]);
        $data = $request->validate([
            'date' => 'required|date',
            'amount' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ], [], ['amount' => 'nominal angsuran']);

        if ($data['amount'] > $loan->remaining) {
            return back()->withErrors(['amount' => 'Nominal melebihi sisa pinjaman ('.rupiah($loan->remaining).').'])->withInput();
        }

        DB::transaction(function () use ($loan, $data) {
            $payment = $loan->payments()->create($data);
            $no = $loan->payments()->count();
            CashBook::record($payment, 'masuk', $payment->amount, $payment->date, 'Angsuran Pinjaman',
                'Angsuran ke-'.$no.' '.$loan->loan_no.' — '.$loan->member->name);
            $loan->refreshStatus();
        });

        return back()->with('success', $loan->fresh()->status === 'lunas' ? 'Angsuran dicatat. Pinjaman LUNAS.' : 'Angsuran dicatat dan masuk buku kas.');
    }

    public function destroyPayment(LoanPayment $payment)
    {
        $loan = $payment->loan;
        DB::transaction(function () use ($payment, $loan) {
            CashBook::forget($payment);
            $payment->delete();
            $loan->refreshStatus();
        });

        return back()->with('success', 'Angsuran dihapus.');
    }
}
