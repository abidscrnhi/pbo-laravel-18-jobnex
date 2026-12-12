@extends('layouts.app')@section('title',$vacancy->title)@section('content')
<div class="container py-5"><div class="row g-4">
<div class="col-lg-8"><span class="badge badge-soft">{{ $vacancy->job_type }}</span>
<h1 class="fw-bold mt-2">{{ $vacancy->title }}</h1>
<p class="text-muted"><i class="bi bi-building me-1"></i>{{ $vacancy->company->name }} · <i class="bi bi-geo-alt me-1"></i>{{ $vacancy->location }} · Kuota {{ $vacancy->quota }} orang</p>
<div class="card p-4 mb-3"><h5 class="fw-bold">Deskripsi Pekerjaan</h5><p style="white-space:pre-line">{{ $vacancy->description }}</p></div>
<div class="card p-4"><h5 class="fw-bold">Persyaratan</h5><p style="white-space:pre-line">{{ $vacancy->requirements }}</p></div>
@if($vacancy->company->description)<div class="card p-4 mt-3"><h5 class="fw-bold">Tentang Perusahaan</h5><p>{{ $vacancy->company->description }}</p><p class="text-muted mb-0">{{ $vacancy->company->industry }} · {{ $vacancy->company->location }}</p></div>@endif
</div>
<aside class="col-lg-4"><div class="card p-4 sticky-top" style="top:80px">
<h6 class="fw-bold">Info Lowongan</h6>
<ul class="list-unstyled text-muted">
<li class="mb-2"><i class="bi bi-calendar-event me-2"></i>Batas lamaran: <strong class="text-dark">{{ $vacancy->deadline->format('d M Y') }}</strong></li>
<li class="mb-2"><i class="bi bi-cash me-2"></i>Gaji: {{ $vacancy->salary_min ? 'Rp'.number_format($vacancy->salary_min).' – Rp'.number_format($vacancy->salary_max) : '-' }}</li>
<li class="mb-2"><i class="bi bi-flag me-2"></i>Status: <span class="badge badge-soft">{{ $vacancy->status }}</span></li></ul>
@auth
  @if(auth()->user()->isPelamar())
    @if($vacancy->isOpen())
    <form method="POST" action="{{ route('applications.store',$vacancy) }}">@csrf
      <label class="form-label">Surat Lamaran (opsional)</label>
      <textarea name="cover_letter" rows="4" class="form-control mb-3" placeholder="Perkenalkan diri Anda secara singkat…">{{ old('cover_letter') }}</textarea>
      <button class="btn btn-primary w-100"><i class="bi bi-send me-1"></i>Kirim Lamaran</button>
    </form>
    @else<p class="text-muted">Lowongan sudah ditutup.</p>@endif
  @else<p class="text-muted">Anda masuk sebagai {{ strtoupper(auth()->user()->role) }}. Gunakan akun Pelamar untuk melamar.</p>@endif
@else
<a href="{{ route('login') }}" class="btn btn-primary w-100">Masuk untuk Melamar</a>
<p class="text-muted small mt-2 text-center">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai Pelamar</a></p>
@endauth
</div></aside></div></div>@endsection
