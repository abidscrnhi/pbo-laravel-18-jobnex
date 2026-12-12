@extends('layouts.app')@section('title','Perusahaan')@section('content')
<div class="d-flex align-items-baseline justify-content-between mb-3">
  <h5 class="fw-bold mb-0">Perusahaan</h5><span class="text-muted small">{{ $companies->total() }} perusahaan</span>
</div>

<form class="card p-3 mb-3" method="POST" action="{{ route('admin.companies.store') }}">@csrf
  <div class="row g-2">
    <div class="col-md-4"><input name="name" class="form-control" placeholder="Nama perusahaan" required></div>
    <div class="col-md-2"><input name="industry" class="form-control" placeholder="Industri"></div>
    <div class="col-md-2"><input name="location" class="form-control" placeholder="Lokasi"></div>
    <div class="col-md-2"><input type="email" name="email" class="form-control" placeholder="Email"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i>Tambah</button></div>
  </div>
</form>

<div class="card p-0 overflow-hidden"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead><tr><th class="ps-3">Perusahaan</th><th>Industri</th><th>Lokasi</th><th>Lowongan</th><th>Lamaran</th><th class="pe-3 text-end">Aksi</th></tr></thead><tbody>
  @forelse($companies as $c)
    <tr><td class="ps-3"><span class="fw-medium">{{ $c->name }}</span>@if($c->email)<div class="small text-muted">{{ $c->email }}</div>@endif</td>
    <td class="text-muted">{{ $c->industry ?? '—' }}</td><td class="text-muted">{{ $c->location ?? '—' }}</td>
    <td>{{ $c->vacancies_count }}</td><td>{{ $c->applications_total ?? 0 }}</td>
    <td class="pe-3 text-end"><form class="d-inline-flex gap-1 align-items-center" method="POST" enctype="multipart/form-data" action="{{ route('admin.companies.logo',$c) }}">@csrf<input type="file" name="logo" accept="image/*" class="form-control form-control-sm" style="max-width:150px" required><button class="btn btn-sm btn-outline-primary" title="Upload logo"><i class="bi bi-image"></i></button></form> <form class="d-inline" method="POST" action="{{ route('admin.companies.destroy',$c) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-light border" title="Hapus" onclick="return confirm('Hapus perusahaan ini?')"><i class="bi bi-trash"></i></button></form></td></tr>
  @empty<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada perusahaan</td></tr>@endforelse
  </tbody></table></div>
  @if($companies->hasPages())<div class="px-3 py-2 border-top" style="border-color:#DCEFFA!important">{{ $companies->links() }}</div>@endif
</div>@endsection
