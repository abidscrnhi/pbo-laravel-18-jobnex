@extends('layouts.app')@section('title','Daftar')@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-md-6">
<div class="card p-4"><h3 class="fw-bold mb-1">Daftar JOBNEX</h3><p class="text-muted">Buat akun sebagai Pelamar atau HRD/Perusahaan.</p>
<form method="POST" action="{{ route('register') }}">@csrf
<div class="mb-3"><label class="form-label">Nama Lengkap / Perusahaan</label><input name="name" class="form-control" value="{{ old('name') }}" required></div>
<div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
<div class="mb-3"><label class="form-label">Daftar Sebagai</label>
<select name="role" class="form-select"><option value="pelamar">Pelamar</option><option value="hrd" {{ old('role')==='hrd'?'selected':'' }}>HRD / Perusahaan</option></select></div>
<div class="mb-3"><label class="form-label">Kata Sandi</label><input type="password" name="password" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Konfirmasi Kata Sandi</label><input type="password" name="password_confirmation" class="form-control" required></div>
<button class="btn btn-primary w-100">Buat Akun</button></form>
<p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div></div></div></div>@endsection
