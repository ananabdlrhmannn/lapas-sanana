{{-- Editor teks kaya (Summernote) dengan unggah gambar ke server --}}
@push('head')
  <link href="{{ asset('vendor/summernote/summernote-bs5.min.css') }}" rel="stylesheet">
@endpush
@push('scripts')
  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/summernote/summernote-bs5.min.js') }}"></script>
  <script>
    $(function () {
      const token = document.querySelector('meta[name="csrf-token"]').content;
      $('.rich-editor').summernote({
        height: 420,
        placeholder: 'Tulis isi di sini...',
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'italic', 'underline', 'clear']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview']],
        ],
        callbacks: {
          onImageUpload: function (files) {
            for (const file of files) {
              const data = new FormData(); data.append('image', file);
              fetch(@json(route('admin.upload.image')), { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, body: data })
                .then(r => r.ok ? r.json() : r.json().then(j => Promise.reject(j)))
                .then(j => $('.rich-editor').summernote('insertImage', j.url))
                .catch(err => alert((err && err.message) || 'Gagal mengunggah gambar.'));
            }
          }
        }
      });
    });
  </script>
@endpush
