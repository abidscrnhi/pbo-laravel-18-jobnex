@extends('layouts.app')@section('title','Dashboard HRD')@section('content')
<h2 class="fw-bold mb-1">Dashboard HRD</h2><p class="text-muted">{{ $company?->name ?? 'Lengkapi profil perusahaan Anda' }}</p>
@if(!$company)<div class="alert" style="background:#EAF6FE;border:1px solid #DCEFFA">Profil perusahaan belum dibuat. <a href="{{ route('profile.edit') }}">Lengkapi sekarang</a></div>@endif
<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card p-3 text-center"><div class="fs-3 fw-bold">{{ $totalVacancies }}</div><div class="text-muted">Lowongan Saya</div></div></div>
<div class="col-md-4"><div class="card p-3 text-center"><div class="fs-3 fw-bold">{{ $totalApplicants }}</div><div class="text-muted">Total Pelamar</div></div></div>
<div class="col-md-4"><div class="card p-3 text-center"><div class="fs-3 fw-bold">{{ $pending }}</div><div class="text-muted">Menunggu Seleksi Admin</div></div></div></div>
<div class="d-flex gap-2 mb-4"><a class="btn btn-primary" href="{{ route('vacancies.create') }}"><i class="bi bi-plus-lg me-1"></i>Tambah Lowongan</a><a class="btn btn-outline-primary" href="{{ route('applicants.index') }}">Lihat Pelamar</a></div>
<div class="card p-3"><h5 class="fw-bold">Pelamar Terbaru</h5><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Pelamar</th><th>Lowongan</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($recent as $a)<tr><td>{{ $a->user->name }}</td><td>{{ $a->jobVacancy->title }}</td><td><span class="badge badge-soft">{{ $a->status }}</span></td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('applications.show',$a) }}">Proses Seleksi</a></td></tr>@empty<tr><td colspan="4" class="text-muted">Belum ada pelamar.</td></tr>@endforelse
</tbody></table></div></div>@endsection
