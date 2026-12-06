@extends('admin.layout')
@section('title', 'Pinjaman '.$loan->loan_no)
@section('content')
<div class="page-heading">
  <div><h1>Pinjaman {{ $loan->loan_no }}</h1><div class="text-muted"><a href="{{ route('admin.koperasi.members.show', $loan->member) }}">{{ $loan->member->name }}</a> · <span class="badge text-bg-{{ $loan->status === 'lunas' ? 'success' : 'warning' }}">{{ ucfirst($loan->status) }}</span></div></div>
  <div class="d-flex gap-2"><a href="{{ route('admin.koperasi.loans.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a><button onclick="window.print()" class="btn btn-light"><i class="bi bi-printer"></i> Cetak</button></div>
</div>
<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">Pokok</div><div class="fs-5 fw-bold">{{ rupiah($loan->principal) }}</div><div class="small text-muted">Bunga {{ rtrim(rtrim(number_format($loan->interest_rate, 2, ',', ''), '0'), ',') }}%/bln · {{ $loan->tenor_months }} bln</div></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">Angsuran / bulan</div><div class="fs-5 fw-bold">{{ rupiah($loan->installment) }}</div><div class="small text-muted">Total {{ rupiah($loan->total) }}</div></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">Sudah dibayar</div><div class="fs-5 fw-bold text-success">{{ rupiah($loan->paid) }}</div><div class="small text-muted">{{ $loan->payments->count() }} kali</div></div></div></div>
  <div class="col-md-3"><div class="card bg-navy text-white"><div class="card-body"><div class="small opacity-75">Sisa</div><div class="fs-5 fw-bold">{{ rupiah($loan->remaining) }}</div></div></div></div>
</div>
<div class="row g-4">
  <div class="col-xl-6"><div class="card"><div class="card-header">Jadwal Angsuran</div>
    <div class="table-responsive" style="max-height:480px"><table class="table table-sm mb-0">
      <thead><tr><th>Ke</th><th>Jatuh Tempo</th><th class="text-end">Angsuran</th><th>Status</th></tr></thead>
      <tbody>@foreach ($schedule as $s)<tr class="{{ ! $s['paid'] && $s['due']->isPast() ? 'table-danger' : '' }}"><td>{{ $s['no'] }}</td><td>{{ tanggal_id($s['due'], 'd M Y') }}</td><td class="text-end">{{ rupiah($s['amount'], false) }}</td><td>@if ($s['paid'])<span class="badge text-bg-success">Lunas</span>@elseif ($s['due']->isPast())<span class="badge text-bg-danger">Lewat</span>@else<span class="badge text-bg-light">Belum</span>@endif</td></tr>@endforeach</tbody>
    </table></div>
  </div></div>
  <div class="col-xl-6">
    @if ($loan->status === 'berjalan')
    <div class="card mb-4"><div class="card-header">Bayar Angsuran</div><div class="card-body">
      <form method="POST" action="{{ route('admin.koperasi.loans.pay', $loan) }}" class="row g-2">@csrf
        <div class="col-md-5"><input type="date" name="date" class="form-control" value="{{ now()->toDateString() }}" required></div>
        <div class="col-md-7"><input type="text" name="amount" class="form-control money" value="{{ min($loan->installment, $loan->remaining) }}" required inputmode="numeric"></div>
        <div class="col-12"><input type="text" name="notes" class="form-control" placeholder="Keterangan (opsional)" maxlength="255"></div>
        <div class="col-12"><button class="btn btn-accent w-100"><i class="bi bi-cash"></i> Catat Angsuran</button></div>
      </form>
    </div></div>
    @endif
    <div class="card"><div class="card-header">Riwayat Pembayaran</div>
      <div class="table-responsive"><table class="table mb-0">
        <tbody>
        @forelse ($loan->payments as $i => $p)
          <tr><td>{{ $i + 1 }}</td><td class="small">{{ $p->date->format('d/m/Y') }}</td><td class="small">{{ $p->notes }}</td><td class="text-end">{{ rupiah($p->amount, false) }}</td>
            <td class="text-end"><form action="{{ route('admin.koperasi.loans.payments.destroy', $p) }}" method="POST" data-confirm="Hapus angsuran ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td></tr>
        @empty
          <tr><td class="text-muted text-center py-4">Belum ada pembayaran.</td></tr>
        @endforelse
        </tbody>
      </table></div>
    </div>
    @if ($loan->purpose)<p class="small text-muted mt-3">Keperluan: {{ $loan->purpose }}</p>@endif
    <form method="POST" action="{{ route('admin.koperasi.loans.destroy', $loan) }}" class="mt-3" data-confirm="Hapus pinjaman ini beserta semua angsuran dan catatan kasnya?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus Pinjaman</button></form>
  </div>
</div>
@endsection
