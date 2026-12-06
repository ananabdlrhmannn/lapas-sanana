<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use App\Services\VisitPdfGenerator;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VisitController extends Controller
{
    public function index(Request $request)
    {
        $visits = Visit::query()
            ->when($request->status, fn ($w, $s) => $w->where('status', $s))
            ->when($request->date, fn ($w, $d) => $w->whereDate('visit_date', $d))
            ->when($request->q, fn ($w, $q) => $w->where(fn ($x) => $x->where('visitor_name', 'like', "%{$q}%")->orWhere('prisoner_name', 'like', "%{$q}%")))
            ->orderByDesc('visit_date')->latest()->paginate(15)->withQueryString();

        return view('admin.visits.index', compact('visits'));
    }

    public function show(Visit $visit)
    {
        return view('admin.visits.show', compact('visit'));
    }

    public function update(Request $request, Visit $visit)
    {
        $visit->update($request->validate([
            'status' => ['required', Rule::in(array_keys(Visit::STATUSES))],
            'admin_note' => 'nullable|string|max:2000',
        ]));

        return back()->with('success', 'Status kunjungan diperbarui.');
    }

    public function pdf(Visit $visit, VisitPdfGenerator $pdf)
    {
        return response($pdf->generate($visit), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$pdf->filename($visit).'"',
        ]);
    }

    public function destroy(Visit $visit)
    {
        $visit->delete();

        return redirect()->route('admin.visits.index')->with('success', 'Data kunjungan dihapus.');
    }
}
