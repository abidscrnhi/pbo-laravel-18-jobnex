@extends('layouts.app')@section('title','Lowongan Saya')@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="fw-bold mb-0">Lowongan Saya</h2><a class="btn btn-primary" href="{{ route('vacancies.create') }}"><i class="bi bi-plus-lg me-1"></i>Tambah Lowongan</a></div>
@if(!$company)<div class="alert" style="background:#EAF6FE;border:1px solid #DCEFFA">Lengkapi profil perusahaan di <a href="{{ route('profile.edit') }}">Pengaturan Profil</a>.</div>@endif
<div class="card p-3"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Posisi</th><th>Lokasi</th><th>Deadline</th><th>Status</th><th>Pelamar</th><th>Aksi</th></tr></thead><tbody>
@forelse($vacancies as $v)<tr><td><strong>{{ $v->title }}</strong></td><td>{{ $v->location }}</td><td>{{ $v->deadline->format('d M Y') }}</td><td><span class="badge badge-soft">{{ $v->status }}</span></td><td>{{ $v->applications_count }}</td>
<td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('vacancies.show',$v) }}">Lihat</a> <a class="btn btn-sm btn-outline-primary" href="{{ route('vacancies.edit',$v) }}">Edit</a>
<form class="d-inline" method="POST" action="{{ route('vacancies.close',$v) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-primary" onclick="return confirm('Tutup lowongan ini?')">Tutup</button></form>
<form class="d-inline" method="POST" action="{{ route('vacancies.destroy',$v) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-light border" onclick="return confirm('Hapus lowongan?')">Hapus</button></form></td></tr>
@empty<tr><td colspan="6" class="text-muted">Belum ada lowongan.</td></tr>@endforelse</tbody></table></div>
<div class="mt-3">{{ $vacancies instanceof \Illuminate\Contracts\Pagination\Paginator ? $vacancies->links() : '' }}</div></div>@endsection
