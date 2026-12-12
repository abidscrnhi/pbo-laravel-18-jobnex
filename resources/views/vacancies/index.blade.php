@extends('layouts.app')@section('title','Lowongan')@section('content')
<div class="container py-5">
<h1 class="fw-bold mb-4">Daftar Lowongan <span class="badge badge-soft">{{ $vacancies->total() }} pekerjaan</span></h1>
<form class="card p-3 mb-4" method="GET"><div class="row g-2">
<div class="col-md-4"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari judul / deskripsi…"></div>
<div class="col-md-3"><select name="location" class="form-select"><option value="">Semua Lokasi</option>@foreach($locations as $l)<option {{ request('location')===$l?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
<div class="col-md-2"><select name="job_type" class="form-select"><option value="">Semua Tipe</option>@foreach($types as $t)<option {{ request('job_type')===$t?'selected':'' }}>{{ $t }}</option>@endforeach</select></div>
<div class="col-md-3"><select name="company_id" class="form-select"><option value="">Semua Perusahaan</option>@foreach($companies as $c)<option value="{{ $c->id }}" {{ request('company_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select></div>
<div class="col-12"><button class="btn btn-primary"><i class="bi bi-search me-1"></i>Filter</button> <a class="btn btn-outline-primary" href="{{ route('vacancies.index') }}">Reset</a></div>
</div></form>
<div class="row g-4">@forelse($vacancies as $v)
<div class="col-md-6 col-lg-4"><div class="card h-100 p-3">
<div class="d-flex justify-content-between"><span class="badge badge-soft">{{ $v->job_type }}</span><span class="text-muted small">s/d {{ $v->deadline->format('d M Y') }}</span></div>
 <div class="d-flex align-items-center gap-2 mt-3"><div class="rounded border d-flex align-items-center justify-content-center flex-shrink-0" style="width:42px;height:42px">@if($v->company->logo)<img src="{{ asset('storage/'.$v->company->logo) }}" alt="Logo {{ $v->company->name }}" style="width:100%;height:100%;object-fit:contain">@else<i class="bi bi-building text-primary fs-4"></i>@endif</div><div><h5 class="mb-0 fw-bold">{{ $v->title }}</h5><p class="text-muted mb-0">{{ $v->company->name }}</p></div></div>
<p class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $v->location }}</p>
<p class="small">{{ \Illuminate\Support\Str::limit($v->description,130) }}</p>
<a href="{{ route('vacancies.show',$v) }}" class="btn btn-primary mt-auto">Detail</a></div></div>
@empty<p class="text-muted">Tidak ada lowongan sesuai filter.</p>@endforelse</div>
<div class="mt-4">{{ $vacancies->links() }}</div></div>@endsection
