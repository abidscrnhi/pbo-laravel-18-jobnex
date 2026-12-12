@extends('layouts.app')@section('title','Pengguna')@section('content')
<div class="d-flex align-items-baseline justify-content-between mb-3">
  <h5 class="fw-bold mb-0">Pengguna</h5><span class="text-muted small">{{ $users->total() }} akun</span>
</div>

<form class="card p-3 mb-3" method="POST" action="{{ route('admin.users.store') }}">@csrf
  <div class="row g-2">
    <div class="col-md-3"><input name="name" class="form-control" placeholder="Nama" required></div>
    <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
    <div class="col-md-2"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
    <div class="col-md-2"><select name="role" class="form-select"><option value="pelamar">Pelamar</option><option value="hrd">HRD</option><option value="admin">Admin</option></select></div>
    <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i>Tambah</button></div>
  </div>
</form>

<form class="row g-2 mb-3" method="GET">
  <div class="col-md-6"><input name="search" class="form-control" placeholder="Cari nama / email…" value="{{ request('search') }}"></div>
  <div class="col-md-3"><select name="role" class="form-select"><option value="">Semua role</option>@foreach(['admin','hrd','pelamar'] as $r)<option {{ request('role')===$r?'selected':'' }}>{{ $r }}</option>@endforeach</select></div>
  <div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div>
  @if(request('search')||request('role'))<div class="col-md-1"><a class="btn btn-light border w-100" href="{{ route('admin.users') }}"><i class="bi bi-x-lg"></i></a></div>@endif
</form>

<div class="card p-0 overflow-hidden"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead><tr><th class="ps-3">Nama</th><th>Email</th><th>Role</th><th>Bergabung</th><th class="pe-3 text-end">Aksi</th></tr></thead><tbody>
  @forelse($users as $u)
    <tr><td class="ps-3 fw-medium">{{ $u->name }}</td><td class="text-muted">{{ $u->email }}</td>
    <td><span class="badge badge-soft">{{ $u->role }}</span></td><td class="text-muted small">{{ $u->created_at->format('d M Y') }}</td>
    <td class="pe-3 text-end text-nowrap">
      <form class="d-inline" method="POST" action="{{ route('admin.users.role',$u) }}">@csrf @method('PUT')
        <select name="role" onchange="this.form.submit()" class="form-select form-select-sm d-inline w-auto">@foreach(['pelamar','hrd','admin'] as $r)<option {{ $u->role===$r?'selected':'' }}>{{ $r }}</option>@endforeach</select></form>
      <form class="d-inline" method="POST" action="{{ route('admin.users.destroy',$u) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-light border ms-1" title="Hapus" onclick="return confirm('Hapus pengguna ini?')"><i class="bi bi-trash"></i></button></form>
    </td></tr>
  @empty<tr><td colspan="5" class="text-center text-muted py-4">Tidak ada pengguna</td></tr>@endforelse
  </tbody></table></div>
  @if($users->hasPages())<div class="px-3 py-2 border-top" style="border-color:#DCEFFA!important">{{ $users->links() }}</div>@endif
</div>@endsection
