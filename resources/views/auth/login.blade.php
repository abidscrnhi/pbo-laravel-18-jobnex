@extends('layouts.app')@section('title','Masuk')@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-md-5">
<div class="card p-4"><h3 class="fw-bold mb-1">Masuk ke JOBNEX</h3><p class="text-muted">Find Your Career, Build Your Future.</p>
<form method="POST" action="{{ route('login') }}">@csrf
<div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus></div>
<div class="mb-3"><label class="form-label">Kata Sandi</label><input type="password" name="password" id="password" class="form-control" required></div>
<button class="btn btn-primary w-100">Masuk</button></form>
<p class="text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
<div class="mt-4 border rounded p-3" style="border-color:#DCEFFA!important;background:#EAF6FE">
  <div class="small text-muted mb-2">Akun demo — klik untuk mengisi otomatis, lalu tekan Masuk:</div>
  <div class="d-flex flex-wrap gap-2">
    <button type="button" class="btn btn-sm btn-outline-primary demo-fill" data-email="admin@jobnex.test"><i class="bi bi-shield-lock me-1"></i>Admin</button>
    <button type="button" class="btn btn-sm btn-outline-primary demo-fill" data-email="hrd@jobnex.test"><i class="bi bi-building me-1"></i>HRD</button>
    <button type="button" class="btn btn-sm btn-outline-primary demo-fill" data-email="pelamar@jobnex.test"><i class="bi bi-person me-1"></i>Pelamar</button>
  </div>
  <div class="small text-muted mt-2">Password semua akun demo: <code>password</code></div>
</div>
</div></div></div></div>
@push('scripts')
<script>
document.querySelectorAll('.demo-fill').forEach(function(btn){
  btn.addEventListener('click', function(){
    document.getElementById('email').value = btn.dataset.email;
    document.getElementById('password').value = 'password';
  });
});
</script>
@endpush
@endsection
