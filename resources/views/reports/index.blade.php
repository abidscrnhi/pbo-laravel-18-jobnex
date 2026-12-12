@extends('layouts.app')@section('title','Laporan')@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="fw-bold mb-0">Laporan Rekrutmen</h2>
<a class="btn btn-primary" href="{{ route('reports.pdf', request()->query()) }}"><i class="bi bi-file-earmark-pdf me-1"></i>Cetak / Unduh PDF</a></div>
<form class="card p-3 mb-3" method="GET"><div class="row g-2">
<div class="col-md-3"><label class="form-label small">Status</label><select name="status" class="form-select"><option value="">Semua</option>@foreach(['applied','technical','interview','accepted','rejected'] as $s)<option {{ request('status')===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label small">Lowongan</label><select name="vacancy_id" class="form-select"><option value="">Semua</option>@foreach($vacancies as $v)<option value="{{ $v->id }}" {{ request('vacancy_id')==$v->id?'selected':'' }}>{{ $v->title }}</option>@endforeach</select></div>
<div class="col-md-2"><label class="form-label small">Dari</label><input type="date" name="from" class="form-control" value="{{ request('from') }}"></div>
<div class="col-md-2"><label class="form-label small">Sampai</label><input type="date" name="to" class="form-control" value="{{ request('to') }}"></div>
<div class="col-md-2 d-flex align-items-end"><button class="btn btn-outline-primary w-100">Terapkan</button></div></div></form>

<div class="row g-3 mb-3"><div class="col-md-4"><div class="card p-3 text-center"><div class="fs-4 fw-bold">{{ $report['total_applications'] }}</div><div class="text-muted">Total Lamaran</div></div></div>
<div class="col-md-4"><div class="card p-3 text-center"><div class="fs-4 fw-bold">{{ $report['passed'] }}</div><div class="text-muted">Lolos Hasil Akhir</div></div></div>
<div class="col-md-4"><div class="card p-3 text-center"><div class="fs-4 fw-bold">{{ $report['failed'] }}</div><div class="text-muted">Belum / Tidak Lolos</div></div></div></div>

<div class="card p-3"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>#</th><th>Pelamar</th><th>Lowongan</th><th>Status</th><th>Admin</th><th>Teknis</th><th>Wawancara</th><th>Nilai Akhir</th><th>Grade</th><th>Hasil</th></tr></thead><tbody>
@forelse($applications as $a)<tr><td>{{ $loop->iteration }}</td><td>{{ $a->user->name }}</td><td>{{ $a->jobVacancy->title }}</td><td><span class="badge badge-soft">{{ $a->status }}</span></td>
<td>{{ $a->selectionResult?->admin_score ?? '-' }}</td><td>{{ $a->selectionResult?->technical_score ?? '-' }}</td><td>{{ $a->selectionResult?->interview_score ?? '-' }}</td>
<td><strong>{{ $a->selectionResult?->final_score ?? '-' }}</strong></td><td>{{ $a->selectionResult?->grade ?? '-' }}</td><td>{{ $a->selectionResult?->result ?? '-' }}</td></tr>
@empty<tr><td colspan="10" class="text-muted">Data kosong untuk filter ini.</td></tr>@endforelse</tbody></table></div>
<p class="small text-muted mt-3 mb-0">Dibuat {{ $report['generated_at'] }} · Bobot Admin 20% / Teknis 40% / Wawancara 40%</p></div>@endsection
