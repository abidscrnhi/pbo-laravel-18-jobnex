@extends('layouts.app')@section('title','Dashboard')@section('content')
@php
  $user = auth()->user();
  $initials = collect(explode(' ', $user->name))->take(2)->map(fn($w) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($w,0,1)))->implode('');
  $processing = $myApplications->whereNotIn('status',['rejected','accepted'])->count();
@endphp

{{-- ===== HERO ala referensi: blok biru nama pelamar + animasi orang (seperti homepage) ===== --}}
<div class="applicant-hero">
  <svg class="hero-mini-person d-none d-sm-block" viewBox="0 0 220 300" aria-hidden="true">
    <path d="M62 18c28-10 62 4 66 34l4 62c1 16-8 24-20 26l-8-52c-22 14-48 12-62-6-12-16-8-52 20-64z" fill="#23405a"/>
    <ellipse cx="98" cy="74" rx="34" ry="40" fill="#f3c79e"/>
    <circle cx="86" cy="72" r="4" fill="#23405a"/><circle cx="112" cy="72" r="4" fill="#23405a"/>
    <path d="M88 92q10 8 20 0" stroke="#23405a" stroke-width="3" fill="none" stroke-linecap="round"/>
    <path d="M40 300c2-70 14-128 34-158 6-8 14-12 24-12s18 4 24 12c20 30 32 88 34 158z" fill="#ffffff" stroke="#DCEFFA" stroke-width="3"/>
    <path d="M98 130l-10 22 10 16 10-16z" fill="#EAF6FE" stroke="#B9E2FA"/>
    <g transform="rotate(-14 128 228)"><g class="mini-tablet"><rect x="100" y="192" width="58" height="74" rx="6" fill="#75C5F5" stroke="#17506e" stroke-width="3"/><rect x="108" y="202" width="42" height="46" rx="3" fill="#EAF6FE"/></g></g>
    <path d="M52 190c14 22 30 36 52 42" stroke="#f3c79e" stroke-width="13" fill="none" stroke-linecap="round"/>
    <path d="M168 216c-10 10-22 16-36 18" stroke="#f3c79e" stroke-width="13" fill="none" stroke-linecap="round"/>
  </svg>

  <div class="d-flex align-items-center gap-3 position-relative" style="z-index:2">
     @if($user->applicantProfile?->photo)
       <img class="hero-avatar" src="{{ asset('storage/'.$user->applicantProfile->photo) }}" alt="Foto profil {{ $user->name }}">
     @else
       <span class="hero-avatar">{{ $initials }}</span>
     @endif
    <div>
      <div class="small" style="color:rgba(255,255,255,.9)">Hi, Selamat datang kembali</div>
      <h5 class="fw-bold text-white mb-0">{{ $user->name }}</h5>
    </div>
  </div>

  {{-- statistik di dalam blok hero --}}
  <div class="row g-2 g-md-3 hero-stats-row position-relative mt-3" style="z-index:2">
    @foreach([[$myApplications->count(),'Lamaran','bi-file-earmark-text'],[$processing,'Diproses','bi-hourglass-split'],[$myApplications->where('status','accepted')->count(),'Diterima','bi-trophy']] as $s)
    <div class="col-4">
      <div class="card hero-stat-card px-2 px-md-3 py-2 d-flex flex-row align-items-center gap-2 gap-md-3" style="border-radius:16px">
        <span class="stat-icon d-none d-sm-flex"><i class="bi {{ $s[2] }}"></i></span>
        <span><span class="d-block fs-5 fw-bold lh-1 hero-stat-num">{{ $s[0] }}</span><span class="text-muted small hero-stat-label">{{ $s[1] }}</span></span>
      </div>
    </div>
    @endforeach
  </div>
</div>

@if($user->cvs->isEmpty())
<div class="alert d-flex align-items-center justify-content-between gap-3 py-2 px-3 mb-4 mx-2" style="background:#EAF6FE;border:1px solid #DCEFFA!important;color:#17506e;margin-top:18px">
  <span class="small"><i class="bi bi-file-earmark-person me-2"></i>CV belum diunggah</span>
  <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-primary rounded-pill px-3 flex-none">Upload CV</a>
</div>
@endif

{{-- ===== Quick Actions ===== --}}
<h6 class="fw-bold mb-2 mt-4">Aksi Cepat</h6>
<div class="row g-3 mb-4">
  @foreach([
    ['bi-file-earmark-person','Upload CV','profile.edit'],
    ['bi-briefcase','Cari Lowongan','vacancies.index'],
    ['bi-file-earmark-text','Lamaran Saya','applicant.applications'],
    ['bi-gear','Profil','profile.edit'],
  ] as $qa)
  <div class="col-6">
    <a href="{{ route($qa[2]) }}" class="quick-tile">
      <span class="quick-icon"><i class="bi {{ $qa[0] }}"></i></span>
      <span class="quick-name">{{ $qa[1] }}</span>
    </a>
  </div>
  @endforeach
</div>

{{-- ===== Lamaran Terakhir ===== --}}
<div class="d-flex align-items-center justify-content-between mb-2">
  <h6 class="fw-bold mb-0">Lamaran Terakhir</h6>
  @if($myApplications->isNotEmpty())<a href="{{ route('applicant.applications') }}" class="small text-decoration-none">Lihat semua</a>@endif
</div>
<div class="card p-0 overflow-hidden mb-4">
  @forelse($myApplications->take(4) as $a)
  @php
    $labels = ['applied'=>'Menunggu Administrasi','technical'=>'Tes Teknis','interview'=>'Wawancara','accepted'=>'Diterima','rejected'=>'Tidak Lolos'];
    $done = [true, (bool)$a->administrativeTest, (bool)$a->technicalTest, (bool)$a->interview, (bool)$a->selectionResult];
  @endphp
  <div class="d-flex align-items-center gap-3 px-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#DCEFFA!important">
    <div class="flex-grow-1" style="min-width:0">
      <div class="fw-semibold text-truncate">{{ $a->jobVacancy->title }}</div>
      <div class="text-muted small text-truncate">{{ $a->jobVacancy->company->name }}</div>
      @if($a->interview && $a->interview->schedule)
      <div class="small mt-1" style="color:#17506e"><i class="bi bi-calendar-event me-1"></i>{{ $a->interview->schedule->format('d M Y, H:i') }}</div>
      @endif
    </div>
    <div class="d-none d-md-flex align-items-center gap-1 flex-none" aria-label="Progres seleksi">
      @foreach($done as $idx => $isDone)
        <span class="step-dot {{ $isDone ? 'done' : '' }}">@if($isDone)<i class="bi bi-check"></i>@else{{ $idx+1 }}@endif</span>
        @if(!$loop->last)<span class="step-line {{ $done[$loop->index+1] ? 'done' : '' }}"></span>@endif
      @endforeach
    </div>
    <div class="text-end flex-none">
      <span class="badge badge-soft">{{ $labels[$a->status] ?? $a->status }}</span>
      @if($a->selectionResult)<div class="small mt-1"><strong>{{ $a->selectionResult->final_score }}</strong> <span class="text-muted">({{ $a->selectionResult->grade }})</span></div>@endif
    </div>
  </div>
  @empty
  <div class="text-center py-5 px-3">
    <i class="bi bi-file-earmark-text fs-2" style="color:#B9E2FA"></i>
    <p class="text-muted small mt-2 mb-3">Belum ada lamaran</p>
    <a href="{{ route('vacancies.index') }}" class="btn btn-primary btn-sm rounded-pill px-3">Cari Lowongan</a>
  </div>
  @endforelse
</div>

{{-- ===== Rekomendasi: kartu geser horizontal (seperti Select Farm) ===== --}}
<div class="d-flex align-items-center justify-content-between mb-2">
  <h6 class="fw-bold mb-0">Rekomendasi</h6>
  <a href="{{ route('vacancies.index') }}" class="small text-decoration-none">Semua lowongan</a>
</div>
<div class="reco-scroll pb-2 mb-2">
  @forelse($recommendations as $v)
  <div class="reco-card card p-0 overflow-hidden">
    <div class="reco-head">
      <span class="reco-badge"><i class="bi bi-briefcase me-1"></i>{{ $v->job_type }}</span>
      @php $t = \Illuminate\Support\Str::lower($v->title); $cat = \Illuminate\Support\Str::contains($t,['data','analyst','analis']) ? 'data' : (\Illuminate\Support\Str::contains($t,['ui','ux','design','desain','grafis']) ? 'design' : (\Illuminate\Support\Str::contains($t,['laravel','backend','developer','program','software','frontend','fullstack','web']) ? 'code' : 'job')); @endphp
       <span class="reco-art">
       @if($v->company->logo)
         <img src="{{ asset('storage/'.$v->company->logo) }}" alt="Logo {{ $v->company->name }}" class="company-reco-logo">
       @elseif($cat==='data')
        <svg viewBox="0 0 72 72" class="w-100 h-100" aria-hidden="true"><rect x="6" y="10" width="60" height="52" rx="10" fill="#FFFFFF" stroke="#B9E2FA" stroke-width="2"/><line x1="14" y1="54" x2="60" y2="54" stroke="#DCEFFA" stroke-width="3" stroke-linecap="round"/><rect x="16" y="36" width="8" height="18" rx="2" fill="#B9E2FA"/><rect x="29" y="28" width="8" height="26" rx="2" fill="#75C5F5"/><rect x="42" y="20" width="8" height="34" rx="2" fill="#17506e"/><polyline points="16,32 29,25 42,29 56,16" fill="none" stroke="#17506e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="56" cy="16" r="3" fill="#75C5F5"/></svg>
      @elseif($cat==='design')
        <svg viewBox="0 0 72 72" class="w-100 h-100" aria-hidden="true"><rect x="6" y="10" width="60" height="52" rx="10" fill="#FFFFFF" stroke="#B9E2FA" stroke-width="2"/><path d="M36 14 L50 40 L36 33 L22 40 Z" fill="#75C5F5" stroke="#17506e" stroke-width="2" stroke-linejoin="round"/><circle cx="36" cy="30" r="3.5" fill="#FFFFFF" stroke="#17506e" stroke-width="2"/><line x1="36" y1="33" x2="36" y2="50" stroke="#17506e" stroke-width="2.5" stroke-linecap="round"/><circle cx="18" cy="54" r="5" fill="#B9E2FA"/><circle cx="30" cy="54" r="5" fill="#EAF6FE" stroke="#B9E2FA"/><circle cx="54" cy="54" r="5" fill="#17506e"/></svg>
      @elseif($cat==='code')
        <svg viewBox="0 0 72 72" class="w-100 h-100" aria-hidden="true"><rect x="6" y="10" width="60" height="52" rx="10" fill="#FFFFFF" stroke="#B9E2FA" stroke-width="2"/><line x1="6" y1="24" x2="66" y2="24" stroke="#DCEFFA" stroke-width="2"/><circle cx="15" cy="17" r="2.6" fill="#75C5F5"/><circle cx="23" cy="17" r="2.6" fill="#B9E2FA"/><circle cx="31" cy="17" r="2.6" fill="#17506e"/><text x="36" y="47" text-anchor="middle" font-family="monospace" font-size="19" font-weight="700" fill="#17506e">&lt;/&gt;</text></svg>
      @else
        <svg viewBox="0 0 72 72" class="w-100 h-100" aria-hidden="true"><rect x="26" y="14" width="20" height="13" rx="4" fill="none" stroke="#17506e" stroke-width="2.5"/><rect x="10" y="26" width="52" height="36" rx="9" fill="#75C5F5" stroke="#17506e" stroke-width="2"/><rect x="10" y="41" width="52" height="6" fill="#FFFFFF" opacity=".7"/><rect x="31" y="38" width="10" height="12" rx="3" fill="#FFFFFF" stroke="#17506e" stroke-width="2"/></svg>
      @endif
      </span>
    </div>
    <div class="p-3">
      <div class="fw-semibold">{{ $v->title }}</div>
      <div class="text-muted small mt-1"><i class="bi bi-building me-1"></i>{{ $v->company->name }}</div>
      <div class="text-muted small"><i class="bi bi-geo-alt me-1"></i>{{ $v->location }} · <i class="bi bi-calendar-event me-1"></i>{{ $v->deadline->format('d M Y') }}</div>
      <a href="{{ route('vacancies.show',$v) }}" class="btn btn-primary btn-sm rounded-pill px-3 mt-3">Detail <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
  </div>
  @empty<p class="text-muted small">Belum ada lowongan saat ini.</p>@endforelse
</div>

<style>
.applicant-hero{position:relative;overflow:hidden;background:linear-gradient(120deg,#75C5F5 0%,#B9E2FA 100%);border-radius:26px;padding:1.45rem 1.4rem 1.25rem;margin-top:22px}
.applicant-hero::before{content:"";position:absolute;width:230px;height:230px;border-radius:50%;background:rgba(255,255,255,.35);right:-60px;bottom:-110px}
.hero-avatar{width:86px;height:110px;border-radius:0;background:transparent;color:#17506e;font-weight:800;font-size:1.2rem;display:flex;align-items:flex-end;justify-content:center;border:0;flex:none;object-fit:contain;mix-blend-mode:multiply}
.hero-mini-person{position:absolute;right:56px;top:8px;height:132px;z-index:1;animation:miniFloat 3.6s ease-in-out infinite;pointer-events:none}
@media(max-width:767px){.hero-mini-person{right:10px;top:10px;height:108px}}
@keyframes miniFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-9px)}}
.mini-tablet{transform-box:fill-box;transform-origin:center;animation:miniTilt 3s ease-in-out infinite}
@keyframes miniTilt{0%,100%{transform:rotate(-3deg)}50%{transform:rotate(4deg) translateY(-3px)}}
.stat-icon{width:42px;height:42px;border-radius:12px;background:#EAF6FE;border:1px solid #DCEFFA;align-items:center;justify-content:center;color:#17506e;font-size:1.1rem;flex:none}
@media(max-width:575.98px){
  .applicant-hero{padding:.9rem .7rem .8rem;border-radius:20px}
  .hero-avatar{width:42px;height:42px;font-size:.95rem}
  .hero-stats-row{--bs-gutter-x:.35rem;--bs-gutter-y:.35rem}
  .hero-stat-card{padding:.2rem .38rem!important;gap:.3rem!important}
  .hero-stat-num{font-size:.9rem!important}
  .hero-stat-label{font-size:.6rem!important;line-height:1.1}
  .stat-icon{width:28px;height:28px;border-radius:9px;font-size:.85rem}
}
@media(max-width:767.98px){
  .hero-stat-card{padding:.16rem .34rem!important;justify-content:center;text-align:center}
  .hero-stat-num{font-size:.92rem!important;text-align:center}
  .hero-stat-label{font-size:.62rem!important;text-align:center}
  .stat-icon{width:28px;height:28px;border-radius:9px;font-size:.85rem}
}
.quick-tile{display:flex;flex-direction:column;align-items:center;gap:.55rem;text-align:center;height:100%;background:#fff;border:1px solid #DCEFFA;border-radius:18px;padding:1.05rem .5rem;text-decoration:none;box-shadow:0 6px 18px rgba(23,80,110,.06);transition:background .18s ease,transform .15s ease,box-shadow .18s ease}
.quick-tile:hover{background:#EAF6FE;transform:translateY(-3px);box-shadow:0 12px 24px rgba(23,80,110,.12)}
.quick-tile:active{transform:scale(.97)}
.quick-tile:focus-visible{outline:2px solid #75C5F5;outline-offset:2px}
.quick-icon{width:48px;height:48px;border-radius:50%;background:#EAF6FE;border:1px solid #DCEFFA;color:#17506e;font-size:1.25rem;display:flex;align-items:center;justify-content:center;flex:none;transition:background .2s ease,color .2s ease,border-color .2s ease}
.quick-tile:hover .quick-icon{background:#75C5F5;color:#083a55;border-color:#75C5F5}
.quick-name{font-weight:600;font-size:.9rem;color:#2b3a44;line-height:1.2}
@media(max-width:575.98px){.quick-icon{width:42px;height:42px;font-size:1.1rem}.quick-name{font-size:.84rem}.quick-tile{padding:.85rem .4rem}}
.step-dot{width:24px;height:24px;border-radius:50%;background:#fff;border:1.5px solid #B9E2FA;color:#6b7f8c;font-size:.7rem;font-weight:700;display:inline-flex;align-items:center;justify-content:center}
.step-dot.done{background:#75C5F5;border-color:#75C5F5;color:#083a55}
.step-line{width:16px;height:2px;background:#DCEFFA;display:inline-block}
.step-line.done{background:#75C5F5}
.reco-scroll{display:flex;gap:1rem;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:.4rem;scrollbar-width:thin}
.reco-card{flex:0 0 262px;scroll-snap-align:start}
.reco-head{position:relative;height:92px;background:linear-gradient(120deg,#EAF6FE,#B9E2FA);display:flex;align-items:center;justify-content:center}
.reco-art{width:72px;height:72px;display:block;filter:drop-shadow(0 8px 14px rgba(23,80,110,.14))}.company-reco-logo{width:72px;height:72px;object-fit:contain;border-radius:12px;background:#fff;padding:5px}
.reco-badge{position:absolute;top:.6rem;right:.6rem;background:#fff;border:1px solid #DCEFFA;color:#17506e;border-radius:999px;padding:.18rem .6rem;font-size:.72rem;font-weight:700}
@media(prefers-reduced-motion:reduce){.hero-mini-person,.mini-tablet{animation:none!important}}
</style>
@endsection
