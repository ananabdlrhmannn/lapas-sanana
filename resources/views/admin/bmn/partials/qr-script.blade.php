{{-- Render semua elemen [data-qr] menjadi QR Code (SVG) --}}
<script src="{{ asset('vendor/qrcode/qrcode.js') }}"></script>
<script>
  document.querySelectorAll('[data-qr]').forEach(el => {
    const qr = qrcode(0, 'M'); qr.addData(el.dataset.qr); qr.make();
    el.innerHTML = qr.createSvgTag({ cellSize: 4, margin: 0, scalable: true });
  });
</script>
