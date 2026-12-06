<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Visit;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function complaintForm()
    {
        return view('services.complaint', ['categories' => Complaint::CATEGORIES]);
    }

    public function complaintStore(Request $request)
    {
        if ($request->filled('website')) { // honeypot anti-spam
            return back();
        }
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'contact' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'message' => 'required|string|min:10|max:5000',
        ], [], ['name' => 'nama', 'contact' => 'kontak', 'category' => 'kategori', 'message' => 'isi pengaduan']);

        $complaint = Complaint::create($data + ['ip_address' => $request->ip()]);

        return redirect()->route('services.complaint')
            ->with('success', 'Pengaduan berhasil dikirim. Simpan nomor tiket Anda: '.$complaint->ticket);
    }

    public function complaintStatus(Request $request)
    {
        $complaint = null;
        if ($request->filled('tiket')) {
            $complaint = Complaint::where('ticket', strtoupper(trim($request->tiket)))->first();
        }

        return view('services.complaint-status', ['complaint' => $complaint, 'ticket' => $request->tiket]);
    }

    public function visitForm()
    {
        return view('services.visit', ['sessions' => Visit::SESSIONS]);
    }

    public function visitStore(Request $request)
    {
        if ($request->filled('website')) {
            return back();
        }
        $data = $request->validate([
            'visitor_name' => 'required|string|max:100',
            'nik' => ['required', 'regex:/^[0-9]{16}$/'],
            'phone' => ['required', 'regex:/^[0-9+\s-]{8,20}$/'],
            'email' => 'nullable|email|max:100',
            'prisoner_name' => 'required|string|max:100',
            'relationship' => 'required|string|max:100',
            'visit_date' => 'required|date|after_or_equal:today',
            'session' => 'nullable|in:'.implode(',', Visit::SESSIONS),
            'notes' => 'nullable|string|max:1000',
        ], ['nik.regex' => 'NIK harus 16 digit angka.', 'phone.regex' => 'Nomor HP tidak valid.'], [
            'visitor_name' => 'nama pengunjung', 'prisoner_name' => 'nama warga binaan',
            'relationship' => 'hubungan', 'visit_date' => 'tanggal kunjungan', 'phone' => 'nomor HP',
        ]);

        Visit::create($data);

        return redirect()->route('services.visit')->with('success', 'Pendaftaran kunjungan berhasil dikirim. Petugas akan menghubungi Anda melalui nomor HP yang didaftarkan.');
    }
}
