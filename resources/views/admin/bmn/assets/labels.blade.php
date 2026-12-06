<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Label QR BMN</title>
<style>
  * { box-sizing: border-box; } body { font-family: Arial, sans-serif; margin: 16px; color: #000; }
  .bar { margin-bottom: 12px; display: flex; gap: 8px; align-items: center; font-size: 14px; }
  .grid { display: grid; grid-template-columns: repeat(auto-fill, 6.5cm); gap: 4mm; }
  .label { width: 6.5cm; height: 3.2cm; border: 1px dashed #999; padding: 2mm; display: flex; gap: 2mm; page-break-inside: avoid; }
  .qr { width: 2.7cm; height: 2.7cm; flex-shrink: 0; } .qr svg { width: 100%; height: 100%; }
  .info { font-size: 8pt; line-height: 1.25; overflow: hidden; }
  .info .org { font-weight: bold; font-size: 7pt; border-bottom: 1px solid #000; margin-bottom: 1mm; padding-bottom: .5mm; }
  .info .code { font-weight: bold; font-size: 9pt; } .info .name { font-weight: bold; }
  @media print { .bar { display: none; } body { margin: 0; } .label { border-color: #ccc; } }
</style></head>
<body>
  <div class="bar"><button onclick="window.print()">Cetak</button> <span>{{ $assets->count() }} label · ukuran 6,5 × 3,2 cm</span></div>
  <div class="grid">
    @forelse ($assets as $a)
      <div class="label">
        <div class="qr" data-qr="{{ $a->scan_url }}"></div>
        <div class="info">
          <div class="org">BMN · {{ strtoupper(setting('site_name')) }}</div>
          <div class="code">{{ $a->code }}</div>
          <div>NUP: {{ $a->nup ?: '-' }}</div>
          <div class="name">{{ \Illuminate\Support\Str::limit($a->name, 48) }}</div>
          <div>{{ $a->acquired_at?->format('Y') }} {{ $a->location ? '· '.\Illuminate\Support\Str::limit($a->location, 22) : '' }}</div>
        </div>
      </div>
    @empty
      <p>Tidak ada aset.</p>
    @endforelse
  </div>
  @include('admin.bmn.partials.qr-script')
</body></html>
