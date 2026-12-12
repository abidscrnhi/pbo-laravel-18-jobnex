@extends('layouts.app')@section('title','Detail Pelamar')@section('content')
<a href="{{ route('applicants.index') }}" class="btn btn-outline-primary btn-sm mb-3"><i class="bi bi-arrow-left me-1"></i>Kembali ke Data Pelamar</a>
<div class="row g-4"><div class="col-lg-8">
<div class="card p-4 mb-3"><h4 class="fw-bold">{{ $application->user->name }}</h4>
<p class="text-muted mb-1">{{ $application->user->email }} @if($application->user->applicantProfile?->phone)· {{ $application->user->applicantProfile->phone }}@endif</p>
<p class="mb-1"><strong>Lowongan:</strong> {{ $application->jobVacancy->title }} — {{ $application->jobVacancy->company->name }}</p>
<p class="mb-1"><strong>Status seleksi:</strong> <span class="badge badge-soft">{{ $application->status }}</span> · Melamar {{ $application->created_at->format('d M Y H:i') }}</p>
@if($application->user->applicantProfile)<p class="mb-1"><strong>Pendidikan:</strong> {{ $application->user->applicantProfile->education ?? '-' }} · Pengalaman {{ $application->user->applicantProfile->experience_years }} tahun</p>
<p class="mb-1"><strong>Keahlian:</strong> {{ $application->user->applicantProfile->skills ?? '-' }}</p><p class="mb-0">{{ $application->user->applicantProfile->summary }}</p>@endif
@if($application->cover_letter)<hr><strong>Surat Lamaran</strong><p class="mb-0" style="white-space:pre-line">{{ $application->cover_letter }}</p>@endif
<hr><strong>CV Terunggah</strong>
@forelse($application->user->cvs as $cv)<div class="mt-2"><a href="{{ route('cv.download',[$application,$cv->id]) }}"><i class="bi bi-file-earmark-pdf me-1"></i>{{ $cv->file_name }}</a></div>@empty<p class="text-muted mb-0">Belum ada CV.</p>@endforelse
</div>

<div class="card p-4">
<h5 class="fw-bold">Proses Seleksi</h5>
<p class="small text-muted">Bobot: Administrasi 20% · Tes Teknis 40% · Wawancara 40% (dapat dikonfigurasi di <code>config/jobnex.php</code>). Implementasi PBO: AdministrativeTest, TechnicalInterview, InterviewStage extends SelectionStage (polymorphism).</p>
@php $stageBox = function($title,$model,$cols='') { echo '<div class="border rounded p-3 mb-3" style="border-color:#DCEFFA!important;background:#EAF6FE"><strong>'.$title.'</strong>'; if($model){ echo '<div class="mt-1">Skor: <strong>'.$model->score.'</strong> · Status: '.$model->status.($model->notes?'<div class="small text-muted">'.$model->notes.'</div>':'').'</div>'; } else { echo '<div class="text-muted small">Belum dinilai.</div>'; } echo '</div>'; }; @endphp
{!! $stageBox('1. Seleksi Administrasi (20%)', $application->administrativeTest) !!}
{!! $stageBox('2. Tes Teknis (40%)', $application->technicalTest) !!}
{!! $stageBox('3. Wawancara (40%)', $application->interview) !!}
@if($application->selectionResult)
<div class="border rounded p-3" style="border-color:#75C5F5!important;background:#EAF6FE"><strong>Hasil Akhir</strong>
<div class="mt-1">Admin {{ $application->selectionResult->admin_score }} · Teknis {{ $application->selectionResult->technical_score }} · Wawancara {{ $application->selectionResult->interview_score }}</div>
<div class="fs-5">Nilai Akhir: <strong>{{ $application->selectionResult->final_score }} ({{ $application->selectionResult->grade }})</strong> — {{ $application->selectionResult->result }}</div>
<p class="text-muted mb-0">{{ $application->selectionResult->notes }}</p></div>
@endif
</div></div>

<aside class="col-lg-4"><div class="card p-3 sticky-top" style="top:80px"><h6 class="fw-bold">Aksi HRD</h6>
<div class="d-grid gap-2">
<a class="btn btn-primary" href="{{ route('selection.administration',$application) }}">1. Seleksi Administrasi</a>
<a class="btn btn-outline-primary" href="{{ route('selection.technical',$application) }}">2. Tes Teknis</a>
<a class="btn btn-outline-primary" href="{{ route('interviews.form',$application) }}">3. Wawancara</a>
<form method="POST" action="{{ route('selection.finalize',$application) }}">@csrf
<button class="btn w-100" style="background:#B9E2FA;border-color:#B9E2FA;color:#083a55;font-weight:700" onclick="return confirm('Hitung hasil akhir sekarang?')">Hitung Hasil Akhir</button></form>
</div><p class="small text-muted mt-3 mb-0">Urutan alur: administrasi → tes teknis → wawancara → hasil akhir. Sistem menolak hasil akhir bila tahap belum lengkap.</p>
</div></aside></div>@endsection
