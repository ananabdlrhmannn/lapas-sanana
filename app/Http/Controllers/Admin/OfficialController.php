<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Official;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OfficialController extends Controller
{
    public function index()
    {
        return view('admin.officials.index', [
            'officials' => Official::orderBy('level')->orderBy('sort_order')->orderBy('id')->get()->groupBy('level'),
        ]);
    }

    public function create()
    {
        return view('admin.officials.form', ['official' => new Official(['level' => 2, 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('photo')) {
            $data['photo'] = ImageUploader::store($request->file('photo'), 'pejabat', 600);
        }
        Official::create($data);

        return redirect()->route('admin.officials.index')->with('success', 'Pejabat ditambahkan.');
    }

    public function edit(Official $official)
    {
        return view('admin.officials.form', compact('official'));
    }

    public function update(Request $request, Official $official)
    {
        $data = $this->validated($request, $official);
        if ($request->hasFile('photo')) {
            ImageUploader::delete($official->photo);
            $data['photo'] = ImageUploader::store($request->file('photo'), 'pejabat', 600);
        } elseif ($request->boolean('remove_photo')) {
            ImageUploader::delete($official->photo);
            $data['photo'] = null;
        }
        $official->update($data);

        return redirect()->route('admin.officials.index')->with('success', 'Data pejabat diperbarui.');
    }

    public function destroy(Official $official)
    {
        ImageUploader::delete($official->photo);
        $official->delete();

        return back()->with('success', 'Pejabat dihapus.');
    }

    private function validated(Request $request, ?Official $official = null): array
    {
        // NIP boleh diketik dengan spasi (mis. 19780101 200501 1 001), disimpan angka saja.
        $request->merge(['nip' => preg_replace('/\D/', '', (string) $request->nip) ?: null]);

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'position' => 'required|string|max:150',
            'nip' => ['nullable', 'digits:18', Rule::unique('officials', 'nip')->ignore($official?->id)],
            'level' => ['required', Rule::in(array_keys(Official::LEVELS))],
            'sort_order' => 'nullable|integer|min:0',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'nip.digits' => 'NIP harus 18 digit angka.',
            'nip.unique' => 'NIP ini sudah terdaftar.',
        ], ['name' => 'nama', 'position' => 'jabatan', 'level' => 'tingkat', 'photo' => 'foto']);

        unset($data['photo']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
