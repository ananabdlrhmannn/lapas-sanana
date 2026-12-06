<?php

namespace App\Http\Controllers\Admin\Koperasi;

use App\Http\Controllers\Controller;
use App\Models\Kepegawaian\Employee;
use App\Models\Koperasi\Member;
use App\Models\Koperasi\Saving;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('member_no', 'like', "%{$s}%")->orWhere('nip', 'like', "%{$s}%")))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->withSum(['savings as setor_sum' => fn ($q) => $q->where('direction', 'setor')], 'amount')
            ->withSum(['savings as tarik_sum' => fn ($q) => $q->where('direction', 'tarik')], 'amount')
            ->withCount(['loans as active_loans' => fn ($q) => $q->where('status', 'berjalan')])
            ->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.koperasi.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.koperasi.members.form', [
            'member' => new Member(['member_no' => Member::nextNumber(), 'joined_at' => now(), 'status' => 'aktif']),
            'employees' => Employee::where('is_active', true)->orderBy('name')->get(['id', 'name', 'nip', 'phone']),
        ]);
    }

    public function store(Request $request)
    {
        $member = Member::create($this->validated($request));

        return redirect()->route('admin.koperasi.members.show', $member)->with('success', 'Anggota ditambahkan.');
    }

    public function show(Member $member)
    {
        $member->load(['savings', 'loans' => fn ($q) => $q->withSum('payments', 'amount')]);
        $balances = collect(Saving::TYPES)->mapWithKeys(fn ($label, $type) => [$type => $member->savingBalance($type)]);

        return view('admin.koperasi.members.show', compact('member', 'balances'));
    }

    public function edit(Member $member)
    {
        return view('admin.koperasi.members.form', [
            'member' => $member,
            'employees' => Employee::where('is_active', true)->orderBy('name')->get(['id', 'name', 'nip', 'phone']),
        ]);
    }

    public function update(Request $request, Member $member)
    {
        $member->update($this->validated($request, $member));

        return redirect()->route('admin.koperasi.members.show', $member)->with('success', 'Data anggota diperbarui.');
    }

    public function destroy(Member $member)
    {
        DB::transaction(function () use ($member) {
            foreach ($member->savings as $s) {
                \App\Services\Koperasi\CashBook::forget($s);
            }
            foreach ($member->loans as $loan) {
                \App\Services\Koperasi\CashBook::forget($loan);
                foreach ($loan->payments as $p) {
                    \App\Services\Koperasi\CashBook::forget($p);
                }
            }
            $member->delete();
        });

        return redirect()->route('admin.koperasi.members.index')->with('success', 'Anggota beserta simpanan & pinjamannya dihapus.');
    }

    private function validated(Request $request, ?Member $member = null): array
    {
        $request->merge(['nip' => preg_replace('/\D/', '', (string) $request->nip) ?: null]);

        return $request->validate([
            'member_no' => ['required', 'string', 'max:20', Rule::unique('coop_members', 'member_no')->ignore($member?->id)],
            'employee_id' => 'nullable|exists:employees,id',
            'name' => 'required|string|max:150',
            'nip' => 'nullable|digits:18',
            'phone' => 'nullable|string|max:30',
            'joined_at' => 'nullable|date',
            'status' => ['required', Rule::in(['aktif', 'keluar'])],
            'notes' => 'nullable|string|max:1000',
        ], ['nip.digits' => 'NIP harus 18 digit angka.'], ['member_no' => 'nomor anggota', 'name' => 'nama']);
    }
}
