<?php

namespace App\Http\Controllers\Admin\Bmn;

use App\Http\Controllers\Controller;
use App\Models\Bmn\Asset;
use App\Models\Bmn\AssetFile;
use App\Support\PrivateFile;

/**
 * Hasil scan QR Code BMN. Hanya bisa dibuka staf yang sudah login (peran apa saja);
 * pengunjung yang belum login diarahkan ke halaman login lalu kembali ke sini.
 */
class AssetScanController extends Controller
{
    public function show(string $token)
    {
        $asset = Asset::where('qr_token', $token)->with('images', 'documents')->firstOrFail();

        return view('admin.bmn.assets.scan', compact('asset'));
    }

    public function file(AssetFile $file)
    {
        return PrivateFile::response($file->path, request()->boolean('download') ? $file->title.'.'.pathinfo($file->path, PATHINFO_EXTENSION) : null);
    }
}
