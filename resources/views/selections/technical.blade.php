@extends('layouts.app')@section('title','Tes Teknis')@section('content')
<h2 class="fw-bold mb-1">Tes Teknis</h2><p class="text-muted">{{ $application->user->name }} — {{ $application->jobVacancy->title }}</p>
<form class="card p-4" method="POST" action="{{ route('selection.technical.store',$application) }}">@csrf
@php $t=$application->technicalTest; @endphp
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Nilai Kemampuan Teknis (0–100) *</label><input type="number" step="0.01" min="0" max="100" name="technical_score" class="form-control" value="{{ old('technical_score',$t?->technical_score) }}" required></div>
<div class="col-md-6"><label class="form-label">Nilai Kompetensi (0–100) *</label><input type="number" step="0.01" min="0" max="100" name="competency_score" class="form-control" value="{{ old('competency_score',$t?->competency_score) }}" required></div>
<div class="col-12"><label class="form-label">Catatan</label><textarea name="notes" class="form-control" rows="3">{{ old('notes',$t?->notes) }}</textarea></div></div>
<p class="small text-muted mt-3">Skor = teknis×60% + kompetensi×40% oleh <code>TechnicalInterview::evaluate()</code> (polymorphism).</p>
<button class="btn btn-primary">Simpan & Evaluasi</button> <a class="btn btn-outline-primary" href="{{ route('applications.show',$application) }}">Kembali</a></form>@endsection
