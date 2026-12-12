@extends('layouts.app')@section('title','Data Pelamar')@section('content')
<h2 class="fw-bold mb-3">Data Pelamar</h2>
<form class="card p-3 mb-3" method="GET"><div class="row g-2">
<div class="col-md-4"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama / email pelamar…"></div>
<div class="col-md-3"><select name="status" class="form-select"><option value="">Semua Status</option>@foreach(['applied','technical','interview','accepted','rejected'] as $st)<option {{ request('status')===$st?'selected':'' }} value="{{ $st }}">{{ $st }}</option>@endforeach</select></div>
<div class="col-md-3"><select name="vacancy_id" class="form-select"><option value="">Semua Lowongan</option>@foreach($vacancies as $v)<option value="{{ $v->id }}" {{ request('vacancy_id')==$v->id?'selected':'' }}>{{ $v->title }} — {{ $v->company->name ?? '' }}</option>@endforeach</select></div>
<div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div></div></form>
<div class="card p-3"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Pelamar</th><th>Pendidikan</th><th>Lowongan</th><th>Status</th><th>Nilai Akhir</th><th>Aksi</th></tr></thead><tbody>
@forelse($applications as $a)<tr><td><strong>{{ $a->user->name }}</strong><div class="small text-muted">{{ $a->user->email }}</div></td>
<td>{{ $a->user->applicantProfile?->education ?? '-' }}@if($a->user->cvs->count())<div class="small"><a href="{{ route('cv.download',[$a,$a->user->cvs->first()->id]) }}">CV (PDF)</a></div>@endif</td>
<td>{{ $a->jobVacancy->title }}<div class="small text-muted">{{ $a->jobVacancy->company->name }}</div></td>
<td><span class="badge badge-soft">{{ $a->status }}</span></td>
<td>{{ $a->selectionResult?->final_score ?? '-' }}</td>
<td><a class="btn btn-sm btn-outline-primary" href="{{ route('applications.show',$a) }}">Detail & Seleksi</a></td></tr>
@empty<tr><td colspan="6" class="text-muted">Tidak ada pelamar sesuai filter.</td></tr>@endforelse</tbody></table></div>
<div class="mt-3">{{ $applications->links() }}</div></div>@endsection
