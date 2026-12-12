@extends('layouts.app')@section('title','Database CV')@section('content')
<div class="d-flex align-items-baseline justify-content-between mb-3">
  <h5 class="fw-bold mb-0">Database CV</h5><span class="text-muted small">{{ $cvs->total() }} berkas</span>
</div>

<form class="row g-2 mb-3" method="GET">
  <div class="col-md-5"><input name="search" class="form-control" placeholder="Cari nama pelamar…" value="{{ request('search') }}"></div>
  <div class="col-md-2"><button class="btn btn-outline-primary w-100">Cari</button></div>
  @if(request('search'))<div class="col-md-1"><a class="btn btn-light border w-100" href="{{ route('admin.cvs') }}"><i class="bi bi-x-lg"></i></a></div>@endif
</form>

<div class="card p-0 overflow-hidden"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead><tr><th class="ps-3">Pelamar</th><th>File</th><th>Ukuran</th><th>Diunggah</th><th class="pe-3 text-end">Aksi</th></tr></thead><tbody>
  @forelse($cvs as $cv)
    <tr><td class="ps-3"><span class="fw-medium">{{ $cv->user->name }}</span><div class="small text-muted">{{ $cv->user->email }}</div></td>
    <td><i class="bi bi-file-earmark-pdf me-1" style="color:#17506e"></i>{{ $cv->file_name }}</td>
    <td class="text-muted small">{{ $cv->file_size ? round($cv->file_size/1024,1).' KB' : '—' }}</td>
    <td class="text-muted small">{{ $cv->created_at->format('d M Y') }}</td>
    <td class="pe-3 text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('cv.download.own',$cv) }}"><i class="bi bi-download me-1"></i>Unduh</a></td></tr>
  @empty<tr><td colspan="5" class="text-center text-muted py-4">Belum ada CV</td></tr>@endforelse
  </tbody></table></div>
  @if($cvs->hasPages())<div class="px-3 py-2 border-top" style="border-color:#DCEFFA!important">{{ $cvs->links() }}</div>@endif
</div>@endsection
