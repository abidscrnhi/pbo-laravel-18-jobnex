@extends('layouts.app')@section('title','Pengaturan Profil')@section('content')
<h2 class="fw-bold mb-3">Pengaturan Profil</h2>
<div class="row g-4"><div class="col-lg-7">
<form class="card p-4 mb-3" method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
 <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name',$user->name) }}" required></div>
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" value="{{ $user->email }}" disabled></div>
 @if($user->isPelamar())
 <div class="row g-3">
<div class="col-md-6"><label class="form-label">No. HP</label><input name="phone" class="form-control" value="{{ old('phone',$profile?->phone) }}"></div>
<div class="col-md-6"><label class="form-label">Pendidikan Terakhir</label><input name="education" class="form-control" value="{{ old('education',$profile?->education) }}" placeholder="cth: S1 Teknik Informatika"></div>
<div class="col-md-6"><label class="form-label">Pengalaman (tahun)</label><input type="number" name="experience_years" min="0" class="form-control" value="{{ old('experience_years',$profile?->experience_years??0) }}"></div>
<div class="col-12"><label class="form-label">Alamat</label><textarea name="address" class="form-control" rows="2">{{ old('address',$profile?->address) }}</textarea></div>
<div class="col-12"><label class="form-label">Keahlian (pisahkan koma)</label><textarea name="skills" class="form-control" rows="2">{{ old('skills',$profile?->skills) }}</textarea></div>
<div class="col-12"><label class="form-label">Ringkasan Diri</label><textarea name="summary" class="form-control" rows="3">{{ old('summary',$profile?->summary) }}</textarea></div>
</div>
@elseif($user->isHrd() && $company)
<p class="small text-muted">Nama pengguna di atas juga dipakai sebagai nama perusahaan. Field perusahaan:</p>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Industri</label><input name="industry" class="form-control" value="{{ old('industry',$company->industry) }}"></div>
<div class="col-md-6"><label class="form-label">Lokasi</label><input name="location" class="form-control" value="{{ old('location',$company->location) }}"></div>
<div class="col-md-6"><label class="form-label">Email Perusahaan</label><input name="email" type="email" class="form-control" value="{{ old('email',$company->email) }}"></div>
<div class="col-md-6"><label class="form-label">Telepon</label><input name="phone" class="form-control" value="{{ old('phone',$company->phone) }}"></div>
<div class="col-12"><label class="form-label">Website</label><input name="website" class="form-control" value="{{ old('website',$company->website) }}"></div>
<div class="col-12"><label class="form-label">Deskripsi Perusahaan</label><textarea name="description" class="form-control" rows="3">{{ old('description',$company->description) }}</textarea></div>
</div>
@endif
<button class="btn btn-primary mt-3">Simpan Profil</button></form>

 @if($user->isPelamar())<div class="card p-4 mb-3"><h5 class="fw-bold">Foto Profil</h5>@if($profile?->photo)<img src="{{ asset('storage/'.$profile->photo) }}" alt="Foto {{ $user->name }}" class="mb-3" style="width:110px;height:130px;object-fit:contain;background:transparent">@endif<form method="POST" enctype="multipart/form-data" action="{{ route('applicant.photo.store') }}">@csrf<input type="file" name="photo" accept="image/*" class="form-control mb-3" required><button class="btn btn-primary">Unggah Foto</button></form></div>@endif
 <form class="card p-4" method="POST" action="{{ route('profile.password') }}">@csrf @method('PUT')
<h5 class="fw-bold">Ganti Kata Sandi</h5>
<div class="mb-3"><label class="form-label">Kata Sandi Saat Ini</label><input type="password" name="current_password" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Kata Sandi Baru</label><input type="password" name="password" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Konfirmasi</label><input type="password" name="password_confirmation" class="form-control" required></div>
<button class="btn btn-outline-primary">Perbarui Kata Sandi</button></form>
</div>

<div class="col-lg-5">
@if($user->isPelamar())
<div class="card p-4"><h5 class="fw-bold">Upload CV (PDF)</h5><p class="text-muted small">Maksimal 2 MB. Wajib PDF untuk melamar secara lengkap.</p>
<form method="POST" enctype="multipart/form-data" action="{{ route('cv.store') }}">@csrf
<input type="file" name="cv" accept="application/pdf" class="form-control mb-3" required>
<button class="btn btn-primary w-100">Unggah CV</button></form>
<hr><strong class="small">CV Saya</strong>
@forelse($cvs as $cv)<div class="d-flex justify-content-between align-items-center mt-2 small"><span><i class="bi bi-file-earmark-pdf me-1"></i>{{ $cv->file_name }}</span>
<span><a class="btn btn-sm btn-outline-primary" href="{{ route('cv.download.own',$cv) }}">Unduh</a>
<form class="d-inline" method="POST" action="{{ route('cv.destroy',$cv) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-light border">Hapus</button></form></span></div>
@empty<p class="text-muted small mb-0">Belum ada CV terunggah.</p>@endforelse
</div>
@endif
 @if($user->isHrd() && $company)<div class="card p-4"><h5 class="fw-bold">Logo Perusahaan</h5><p class="text-muted small">JPG, PNG, WebP. Maksimal 2 MB.</p>@if($company->logo)<img src="{{ asset('storage/'.$company->logo) }}" alt="Logo {{ $company->name }}" class="rounded border p-2 mb-3" style="width:96px;height:96px;object-fit:contain">@endif<form method="POST" enctype="multipart/form-data" action="{{ route('company.logo.store') }}">@csrf<input type="file" name="logo" accept="image/*" class="form-control mb-3" required><button class="btn btn-primary">Unggah Logo</button></form></div>@endif
 @if($user->isPelamar())<p class="small text-muted mt-3">File tersimpan di <code>storage/app/public/cvs</code>.</p>@endif
</div></div>@endsection
