@extends('layouts.app')@section('title','Admin')@section('content')
<div class="d-flex align-items-baseline justify-content-between mb-4">
  <h5 class="fw-bold mb-0">Dashboard Admin</h5>
  <span class="text-muted small">{{ now()->format('d M Y') }}</span>
</div>

<div class="row g-3 mb-4">
  @foreach([[$totalUsers,'Pengguna','bi-people'],[$totalCompanies,'Perusahaan','bi-building'],[$totalVacancies,'Lowongan','bi-briefcase'],[$totalApplications,'Lamaran','bi-file-earmark-text']] as $s)
  <div class="col-6 col-lg-3">
    <div class="card px-3 py-3 d-flex flex-row align-items-center gap-3">
      <span class="stat-icon"><i class="bi {{ $s[2] }}"></i></span>
      <span><span class="d-block fs-5 fw-bold lh-1">{{ $s[0] }}</span><span class="text-muted small">{{ $s[1] }}</span></span>
    </div>
  </div>
  @endforeach
</div>

<div class="card p-0 overflow-hidden">
  <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center" style="border-color:#DCEFFA!important;background:#EAF6FE">
    <span class="fw-semibold small">Lamaran Terbaru</span>
    <a href="{{ route('applicants.index') }}" class="small text-decoration-none">Lihat semua</a>
  </div>
  <div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th class="ps-3">Pelamar</th><th>Lowongan</th><th>Status</th><th class="pe-3">Waktu</th></tr></thead>
    <tbody>
    @forelse($recentApplications as $a)
      <tr><td class="ps-3">{{ $a->user->name }}</td><td>{{ $a->jobVacancy->title }}</td>
      <td><span class="badge badge-soft">{{ $a->status }}</span></td>
      <td class="pe-3 text-muted small">{{ $a->created_at->format('d M Y') }}</td></tr>
    @empty<tr><td colspan="4" class="text-center text-muted py-4">Belum ada lamaran</td></tr>@endforelse
    </tbody></table></div>
</div>

<style>.stat-icon{width:42px;height:42px;border-radius:12px;background:#EAF6FE;border:1px solid #DCEFFA;display:flex;align-items:center;justify-content:center;color:#17506e;font-size:1.1rem;flex:none}</style>
@endsection
