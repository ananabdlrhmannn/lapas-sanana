<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function index()
    {
        return view('admin.pages.index', ['pages' => Page::orderBy('menu_group')->orderBy('sort_order')->get()->groupBy('menu_group')]);
    }

    public function create()
    {
        return view('admin.pages.form', ['page' => new Page(['is_published' => true, 'menu_group' => 'informasi-publik'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('attachment')) {
            $data['attachment'] = $this->storeAttachment($request);
        }
        Page::create($data);
        Cache::forget('nav_pages');

        return redirect()->route('admin.pages.index')->with('success', 'Halaman ditambahkan.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $this->validated($request, $page);
        if ($request->hasFile('attachment')) {
            $page->attachment && Storage::disk('public')->delete($page->attachment);
            $data['attachment'] = $this->storeAttachment($request);
        } elseif ($request->boolean('remove_attachment')) {
            $page->attachment && Storage::disk('public')->delete($page->attachment);
            $data['attachment'] = null;
        }
        $page->update($data);
        Cache::forget('nav_pages');

        return redirect()->route('admin.pages.index')->with('success', 'Halaman diperbarui.');
    }

    public function destroy(Page $page)
    {
        $page->attachment && Storage::disk('public')->delete($page->attachment);
        $page->delete();
        Cache::forget('nav_pages');

        return back()->with('success', 'Halaman dihapus.');
    }

    private function storeAttachment(Request $request): string
    {
        $file = $request->file('attachment');
        $ext = \App\Support\PrivateFile::safeExtension($file); // dari isi file, bukan nama file
        $name = (Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'dokumen').'-'.Str::random(6).'.'.$ext;

        return $file->storeAs('dokumen/'.now()->format('Y'), $name, 'public');
    }

    private function validated(Request $request, ?Page $page = null): array
    {
        $request->merge(['slug' => Str::slug($request->slug ?: $request->title)]);
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'slug' => ['required', 'max:200', Rule::unique('pages', 'slug')->ignore($page?->id)],
            'menu_group' => ['required', Rule::in(array_keys(Page::GROUPS))],
            'content' => 'nullable|string',
            'external_url' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:20480',
        ], [], ['title' => 'judul', 'attachment' => 'lampiran', 'external_url' => 'tautan eksternal']);
        unset($data['attachment']);
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
