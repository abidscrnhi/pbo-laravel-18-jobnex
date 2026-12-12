@extends('layouts.app')@section('title','Wawancara')@section('content')
<h2 class="fw-bold mb-1">Wawancara & Penjadwalan</h2><p class="text-muted">{{ $application->user->name }} — {{ $application->jobVacancy->title }}</p>
<form class="card p-4" method="POST" action="{{ route('interviews.store',$application) }}">@csrf
@php $t=$application->interview; @endphp
<div class="row g-3">
<div class="col-md-4"><label class="form-label">Jadwal</label><input type="datetime-local" name="schedule" class="form-control" value="{{ old('schedule', $t?->schedule?->format('Y-m-d\TH:i')) }}"></div>
<div class="col-md-4"><label class="form-label">Lokasi / Link</label><input name="location" class="form-control" value="{{ old('location',$t?->location) }}"></div>
<div class="col-md-4"><label class="form-label">Pewawancara</label><input name="interviewer" class="form-control" value="{{ old('interviewer',$t?->interviewer) }}"></div>
<div class="col-md-4"><label class="form-label">Nilai Teknis (0–100) *</label><input type="number" step="0.01" min="0" max="100" name="technical_score" class="form-control" value="{{ old('technical_score',$t?->technical_score) }}" required></div>
<div class="col-md-4"><label class="form-label">Nilai Kompetensi (0–100) *</label><input type="number" step="0.01" min="0" max="100" name="competency_score" class="form-control" value="{{ old('competency_score',$t?->competency_score) }}" required></div>
<div class="col-md-4"><label class="form-label">Nilai Wawancara (0–100) *</label><input type="number" step="0.01" min="0" max="100" name="interview_score" class="form-control" value="{{ old('interview_score',$t?->interview_score) }}" required></div>
<div class="col-12"><label class="form-label">Catatan</label><textarea name="notes" class="form-control" rows="3">{{ old('notes',$t?->notes) }}</textarea></div></div>
<p class="small text-muted mt-3">Jadwal wawancara akan tampil di dashboard pelamar. Skor dihitung <code>InterviewStage</code>.</p>
<button class="btn btn-primary">Simpan Wawancara</button> <a class="btn btn-outline-primary" href="{{ route('applications.show',$application) }}">Kembali</a></form>@endsection
