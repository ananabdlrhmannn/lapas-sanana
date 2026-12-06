<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Laporan Kas Koperasi</title>
<style>
  body { font-family: "Bookman Old Style", Georgia, serif; font-size: 12px; margin: 24px; color: #000; }
  h1 { font-size: 16px; text-align: center; margin: 0; } h2 { font-size: 13px; text-align: center; margin: 4px 0 16px; font-weight: normal; }
  table { width: 100%; border-collapse: collapse; } th, td { border: 1px solid #000; padding: 4px 6px; } th { background: #eee; }
  .r { text-align: right; } .no-print { margin-bottom: 12px; } @media print { .no-print { display: none; } body { margin: 0; } }
  .sign { width: 260px; margin-left: auto; margin-top: 40px; text-align: center; }
</style></head>
<body>
  <div class="no-print"><button onclick="window.print()">Cetak</button></div>
  <h1>LAPORAN BUKU KAS KOPERASI<br>{{ strtoupper(setting('site_full_name')) }}</h1>
  <h2>Periode {{ tanggal_id($from) }} s.d. {{ tanggal_id($to) }}</h2>
  @php $saldo = $opening; $in = 0; $out = 0; @endphp
  <table>
    <thead><tr><th>No</th><th>Tanggal</th><th>Kategori</th><th>Uraian</th><th>Masuk</th><th>Keluar</th><th>Saldo</th></tr></thead>
    <tbody>
      <tr><td></td><td></td><td colspan="4"><em>Saldo awal</em></td><td class="r">{{ rupiah($opening, false) }}</td></tr>
      @foreach ($rows as $i => $r)
        @php $r->type === 'masuk' ? ($in += $r->amount) && ($saldo += $r->amount) : ($out += $r->amount) && ($saldo -= $r->amount); @endphp
        <tr><td>{{ $i + 1 }}</td><td>{{ $r->date->format('d/m/Y') }}</td><td>{{ $r->category }}</td><td>{{ $r->description }}</td>
          <td class="r">{{ $r->type === 'masuk' ? rupiah($r->amount, false) : '' }}</td><td class="r">{{ $r->type === 'keluar' ? rupiah($r->amount, false) : '' }}</td><td class="r">{{ rupiah($saldo, false) }}</td></tr>
      @endforeach
      <tr><th colspan="4" class="r">JUMLAH</th><th class="r">{{ rupiah($in, false) }}</th><th class="r">{{ rupiah($out, false) }}</th><th class="r">{{ rupiah($saldo, false) }}</th></tr>
    </tbody>
  </table>
  <div class="sign">Sanana, {{ tanggal_id(now()) }}<br>Bendahara Koperasi<br><br><br><br><u>{{ auth()->user()->name }}</u></div>
</body></html>
