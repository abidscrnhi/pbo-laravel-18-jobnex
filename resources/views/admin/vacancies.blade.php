@extends('layouts.app')@section('title','Lowongan')@section('content')
<div class="d-flex align-items-baseline justify-content-between mb-3">
  <h5 class="fw-bold mb-0">Semua Lowongan</h5><span class="text-muted small">{{ $vacancies->total() }} lowongan</span>
</div>

<form class="row g-2 mb-3" method="GET">
  <div class="col-md-6"><input name="search" class="form-control" placeholder="Cari posisi…" value="{{ request('search') }}"></div>
  <div class="col-md-3"><select name="status" class="form-select"><option value="">Semua status</option>@foreach(['open','draft','closed'] as $s)<option {{ request('status')===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select></div>
  <div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div>
  @if(request('search')||request('status'))<div class="col-md-1"><a class="btn btn-light border w-100" href="{{ route('admin.vacancies') }}"><i class="bi bi-x-lg"></i></a></div>@endif
</form>

<div class="card p-0 overflow-hidden"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead><tr><th class="ps-3">Posisi</th><th>Perusahaan</th><th>Deadline</th><th>Status</th><th>Pelamar</th><th class="pe-3 text-end">Aksi</th></tr></thead><tbody>
  @forelse($vacancies as $v)
    <tr><td class="ps-3 fw-medium">{{ $v->title }}</td><td class="text-muted">{{ $v->company->name }}</td>
    <td class="text-muted small">{{ $v->deadline->format('d M Y') }}</td><td><span class="badge badge-soft">{{ $v->status }}</span></td><td>{{ $v->applications_count }}</td>
    <td class="pe-3 text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('vacancies.show',$v) }}">Lihat</a> <a class="btn btn-sm btn-light border" href="{{ route('vacancies.edit',$v) }}"><i class="bi bi-pencil"></i></a></td></tr>
  @empty<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada lowongan</td></tr>@endforelse
  </tbody></table></div>
  @if($vacancies->hasPages())<div class="px-3 py-2 border-top" style="border-color:#DCEFFA!important">{{ $vacancies->links() }}</div>@endif
</div>@endsection
