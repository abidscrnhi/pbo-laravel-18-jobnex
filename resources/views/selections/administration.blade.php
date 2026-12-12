@extends('layouts.app')@section('title','Seleksi Administrasi')@section('content')
<h2 class="fw-bold mb-1">Seleksi Administrasi</h2><p class="text-muted">{{ $application->user->name }} — {{ $application->jobVacancy->title }}</p>
<form class="card p-4" method="POST" action="{{ route('selection.administration.store',$application) }}">@csrf
@php $t=$application->administrativeTest; @endphp
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="cv_complete" value="1" id="cv" {{ $t?->cv_complete?'checked':'' }}><label class="form-check-label" for="cv">CV lengkap & terbaca</label></div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="education_verified" value="1" id="edu" {{ $t?->education_verified?'checked':'' }}><label class="form-check-label" for="edu">Pendidikan sesuai syarat</label></div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="meets_requirements" value="1" id="req" {{ $t?->meets_requirements?'checked':'' }}><label class="form-check-label" for="req">Memenuhi persyaratan administrasi lain</label></div>
<div class="mb-3"><label class="form-label">Catatan</label><textarea name="notes" class="form-control" rows="3">{{ old('notes',$t?->notes) }}</textarea></div>
<p class="small text-muted">Skor dihitung oleh <code>AdministrativeTest::evaluate()</code> (CV 40 + pendidikan 30 + syarat 30). Lulus bila ≥ 60.</p>
<button class="btn btn-primary">Simpan & Evaluasi</button> <a class="btn btn-outline-primary" href="{{ route('applications.show',$application) }}">Kembali</a></form>@endsection
