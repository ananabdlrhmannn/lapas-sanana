<?php

namespace App\Http\Controllers\Admin\Kepegawaian;

use App\Http\Controllers\Controller;
use App\Models\Kepegawaian\Employee;
use App\Models\Kepegawaian\EmployeeDocument;
use App\Support\PrivateFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    private function filtered(Request $request)
    {
        return Employee::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('nip', 'like', '%'.preg_replace('/\D/', '', $s).'%')->orWhere('position', 'like', "%{$s}%")))
            ->when($request->status, fn ($q, $s) => $q->where('employment_status', $s))
            ->when($request->unit, fn ($q, $u) => $q->where('unit', $u))
            ->when($request->grade, fn ($q, $g) => $q->where('grade', $g))
            ->when($request->aktif !== '0', fn ($q) => $q->where('is_active', true), fn ($q) => $q->where('is_active', false));
    }

    public function index(Request $request)
    {
        $base = $this->filtered($request);
        $active = Employee::where('is_active', true);

        return view('admin.kepegawaian.employees.index', [
            'employees' => (clone $base)->withCount('documents')->orderByRaw('grade IS NULL')->orderByDesc('grade')->orderBy('name')->paginate(25)->withQueryString(),
            'byStatus' => (clone $active)->select('employment_status', DB::raw('count(*) as c'))->groupBy('employment_status')->pluck('c', 'employment_status'),
            'byGender' => (clone $active)->select('gender', DB::raw('count(*) as c'))->groupBy('gender')->pluck('c', 'gender'),
            'units' => Employee::whereNotNull('unit')->distinct()->orderBy('unit')->pluck('unit')->merge(Employee::UNITS)->unique()->sort()->values(),
        ]);
    }

    public function create()
    {
        return view('admin.kepegawaian.employees.form', ['employee' => new Employee(['employment_status' => 'PNS', 'is_active' => true, 'retirement_age' => 58])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('photo')) {
            $data['photo'] = PrivateFile::storeImage($request->file('photo'), 'kepegawaian/foto', 600)['path'];
        }
        $employee = Employee::create($data);

        return redirect()->route('admin.kepegawaian.employees.show', $employee)->with('success', 'Data pegawai ditambahkan.');
    }

    public function show(Employee $employee)
    {
        $employee->load('documents');

        return view('admin.kepegawaian.employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        return view('admin.kepegawaian.employees.form', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $this->validated($request, $employee);
        if ($request->hasFile('photo')) {
            PrivateFile::delete($employee->photo);
            $data['photo'] = PrivateFile::storeImage($request->file('photo'), 'kepegawaian/foto', 600)['path'];
        } elseif ($request->boolean('remove_photo')) {
            PrivateFile::delete($employee->photo);
            $data['photo'] = null;
        }
        $employee->update($data);

        return redirect()->route('admin.kepegawaian.employees.show', $employee)->with('success', 'Data pegawai diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        foreach ($employee->documents as $d) {
            PrivateFile::delete($d->path);
        }
        PrivateFile::delete($employee->photo);
        $employee->delete();

        return redirect()->route('admin.kepegawaian.employees.index')->with('success', 'Data pegawai dihapus.');
    }

    public function photo(Employee $employee)
    {
        return PrivateFile::response($employee->photo);
    }

    public function storeDocument(Request $request, Employee $employee)
    {
        $request->validate([
            'type' => ['required', Rule::in(Employee::DOCUMENT_TYPES)],
            'title' => 'nullable|string|max:150',
            'files' => 'required|array|max:10',
            'files.*' => 'file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [], ['type' => 'jenis dokumen', 'files' => 'file', 'files.*' => 'file']);

        foreach ($request->file('files') as $file) {
            $stored = PrivateFile::store($file, 'kepegawaian/dokumen/'.$employee->id);
            $employee->documents()->create($stored + [
                'type' => $request->type,
                'title' => $request->title ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            ]);
        }

        return back()->with('success', 'Dokumen diunggah.');
    }

    public function document(EmployeeDocument $document)
    {
        $name = $document->employee->name.' - '.$document->type.' - '.$document->title.'.'.pathinfo($document->path, PATHINFO_EXTENSION);

        return PrivateFile::response($document->path, request()->boolean('download') ? $name : null);
    }

    public function destroyDocument(EmployeeDocument $document)
    {
        PrivateFile::delete($document->path);
        $document->delete();

        return back()->with('success', 'Dokumen dihapus.');
    }

    public function export(Request $request)
    {
        $rows = $this->filtered($request)->orderBy('name')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['NIP', 'Nama', 'L/P', 'Tempat Lahir', 'Tanggal Lahir', 'Status', 'Pangkat', 'Golongan', 'TMT Pangkat', 'Jabatan', 'TMT Jabatan', 'Bagian', 'Pendidikan', 'No HP', 'Email', 'Perkiraan Pensiun'], ';');
            foreach ($rows as $e) {
                fputcsv($out, csv_safe(["'".$e->nip, $e->name, $e->gender, $e->birth_place, $e->birth_date?->format('d/m/Y'), $e->employment_status, $e->rank, $e->grade, $e->rank_tmt?->format('d/m/Y'), $e->position, $e->position_tmt?->format('d/m/Y'), $e->unit, $e->education, $e->phone, $e->email, $e->retirement_date?->format('d/m/Y')]), ';');
            }
            fclose($out);
        }, 'data-pegawai-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validated(Request $request, ?Employee $employee = null): array
    {
        $request->merge(['nip' => preg_replace('/\D/', '', (string) $request->nip) ?: null]);
        $data = $request->validate([
            'nip' => ['nullable', 'digits:18', Rule::unique('employees', 'nip')->ignore($employee?->id)],
            'name' => 'required|string|max:150',
            'gender' => ['nullable', Rule::in(['L', 'P'])],
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date|before:today',
            'employment_status' => ['required', Rule::in(Employee::STATUSES)],
            'rank' => 'nullable|string|max:60',
            'grade' => ['nullable', Rule::in(array_keys(Employee::GRADES))],
            'rank_tmt' => 'nullable|date',
            'position' => 'nullable|string|max:150',
            'position_tmt' => 'nullable|date',
            'unit' => 'nullable|string|max:100',
            'education' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'address' => 'nullable|string|max:500',
            'retirement_age' => 'nullable|integer|min:50|max:70',
            'notes' => 'nullable|string|max:2000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], ['nip.digits' => 'NIP harus 18 digit angka.', 'nip.unique' => 'NIP ini sudah terdaftar.'], [
            'name' => 'nama', 'employment_status' => 'status kepegawaian', 'grade' => 'golongan', 'birth_date' => 'tanggal lahir',
        ]);
        unset($data['photo']);
        $data['rank'] = ($data['rank'] ?? null) ?: (Employee::GRADES[$data['grade'] ?? ''] ?? null);
        $data['retirement_age'] = $data['retirement_age'] ?? 58;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
