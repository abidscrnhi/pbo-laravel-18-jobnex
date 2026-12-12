@extends('layouts.app')@section('title','Lamaran Saya')@section('content')
<h2 class="fw-bold mb-3">Lamaran Saya</h2>
<div class="row g-3">@forelse($applications as $a)
<div class="col-md-6"><div class="card p-3 h-100"><strong>{{ $a->jobVacancy->title }}</strong>
<div class="text-muted small">{{ $a->jobVacancy->company->name }} · Melamar {{ $a->created_at->format('d M Y') }}</div>
<span class="badge badge-soft mt-2 align-self-start">{{ $a->status }}</span>
<div class="small mt-2">
@if($a->administrativeTest)Administrasi: {{ $a->administrativeTest->score }} ({{ $a->administrativeTest->status }})<br>@endif
@if($a->technicalTest)Tes Teknis: {{ $a->technicalTest->score }} ({{ $a->technicalTest->status }})<br>@endif
@if($a->interview)Wawancara: {{ $a->interview->score }} · {{ $a->interview->schedule?->format('d M Y H:i') ?? '' }}<br>@endif
@if($a->selectionResult)<strong>Hasil Akhir: {{ $a->selectionResult->final_score }} ({{ $a->selectionResult->grade }}) — {{ $a->selectionResult->result }}</strong><div class="text-muted">{{ $a->selectionResult->notes }}</div>@endif
</div>
<form class="mt-auto pt-2" method="POST" action="{{ route('applications.destroy',$a) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-light border" onclick="return confirm('Batalkan lamaran ini?')">Batalkan Lamaran</button></form>
</div></div>
@empty<p class="text-muted">Belum ada lamaran. <a href="{{ route('vacancies.index') }}">Cari lowongan sekarang</a>.</p>@endforelse</div>
<div class="mt-4">{{ $applications->links() }}</div>@endsection
