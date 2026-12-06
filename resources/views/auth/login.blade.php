<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Login Admin | {{ setting('site_name') }}</title>
  <link rel="icon" href="{{ asset('assets/img/favicon.png') }}">
  <link href="{{ asset('vendor/fonts/fonts.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
  <style>
    body { font-family: "Titillium Web", sans-serif; min-height: 100vh; background: linear-gradient(135deg, #07213D 0%, #0d3a6b 100%); display: flex; align-items: center; }
    .login-card { max-width: 420px; width: 100%; border-radius: 16px; border: 0; box-shadow: 0 20px 60px rgba(0,0,0,.35); }
    .btn-accent { background: #07213D; color: #fff; } .btn-accent:hover { background: #0d3a6b; color: #EEBF63; }
  </style>
</head>
<body>
  <div class="container d-flex justify-content-center">
    <div class="card login-card p-4 p-md-5">
      <div class="text-center mb-4">
        <img src="{{ asset('assets/img/logo-kemenimipas.png') }}" alt="" height="64" class="me-1">
        <img src="{{ asset('assets/img/logo-ditjenpas.png') }}" alt="" height="64">
        <h1 class="h4 fw-bold mt-3 mb-0">Dashboard Admin</h1>
        <p class="text-muted mb-0">{{ setting('site_name') }}</p>
      </div>
      @if ($errors->any())<div class="alert alert-danger py-2">{{ $errors->first() }}</div>@endif
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control form-control-lg" value="{{ old('email') }}" required autofocus autocomplete="username"></div>
        <div class="mb-3"><label class="form-label">Kata Sandi</label><input type="password" name="password" class="form-control form-control-lg" required autocomplete="current-password"></div>
        <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div>
        <button type="submit" class="btn btn-accent btn-lg w-100"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</button>
      </form>
      <div class="text-center mt-4"><a href="{{ route('home') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke website</a></div>
    </div>
  </div>
</body>
</html>
