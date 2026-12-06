<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $complaints = Complaint::query()
            ->when($request->status, fn ($w, $s) => $w->where('status', $s))
            ->when($request->q, fn ($w, $q) => $w->where(fn ($x) => $x->where('name', 'like', "%{$q}%")->orWhere('ticket', 'like', "%{$q}%")->orWhere('message', 'like', "%{$q}%")))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.complaints.index', compact('complaints'));
    }

    public function show(Complaint $complaint)
    {
        return view('admin.complaints.show', compact('complaint'));
    }

    public function update(Request $request, Complaint $complaint)
    {
        $complaint->update($request->validate([
            'status' => ['required', Rule::in(array_keys(Complaint::STATUSES))],
            'admin_note' => 'nullable|string|max:3000',
        ]));

        return back()->with('success', 'Status pengaduan diperbarui.');
    }

    public function destroy(Complaint $complaint)
    {
        $complaint->delete();

        return redirect()->route('admin.complaints.index')->with('success', 'Pengaduan dihapus.');
    }
}
