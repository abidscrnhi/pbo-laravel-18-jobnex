<!DOCTYPE html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','JOBNEX') — JOBNEX</title>
<link rel="icon" type="image/png" href="{{ asset('images/jobnex-logo.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/jobnex-logo.png') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--primary:#75C5F5;--secondary:#B9E2FA;--soft:#EAF6FE;--border:#DCEFFA;--ink:#17506e}
body{font-family:'Inter','Plus Jakarta Sans',sans-serif;background:#fff;color:#2b3a44}
h1,h2,h3,h4,.navbar-brand{font-family:'Plus Jakarta Sans',sans-serif}
.btn-primary{background:var(--primary);border-color:var(--primary);color:#083a55;font-weight:600}
.btn-primary:hover,.btn-primary:focus{background:var(--secondary);border-color:var(--secondary);color:#083a55}
.btn-outline-primary{border-color:var(--primary);color:#17506e}.btn-outline-primary:hover{background:var(--soft);color:#17506e;border-color:var(--primary)}
.card{border:1px solid var(--border);border-radius:16px;box-shadow:0 4px 20px rgba(117,197,245,.12)}
.badge-soft{background:var(--soft);color:var(--ink);border:1px solid var(--border);font-weight:600}
.navbar{background:#fff;border-bottom:1px solid var(--border)}
.nav-link{color:#3d5a6b}.nav-link:hover{color:#17506e}
.sidebar{background:#fff;border-right:1px solid var(--border);min-height:calc(100vh - 57px)}
.sidebar .nav-link{border-radius:10px;padding:.6rem .9rem}
.sidebar .nav-link.active{background:var(--soft);color:var(--ink);font-weight:700;border:1px solid var(--border)}
.sidebar .nav-link:hover{background:var(--soft)}
.form-control,.form-select{border-color:var(--border);border-radius:10px}
.form-control:focus,.form-select:focus{border-color:var(--primary);box-shadow:0 0 0 .2rem rgba(117,197,245,.25)}
.hero{background:linear-gradient(180deg,#EAF6FE,#fff)}
.progress-bar{background:var(--primary)}
.table th{background:var(--soft)}
a{color:#17506e}
.footer-link:hover{color:#17506e!important;text-decoration:underline!important}
@media(max-width:767.98px){.with-taskbar{padding-bottom:92px}}
.mobile-taskbar{position:fixed;left:12px;right:12px;bottom:12px;z-index:1040;background:#fff;border:1px solid #DCEFFA;border-radius:22px;box-shadow:0 12px 30px rgba(23,80,110,.16);display:flex;justify-content:space-around;padding:.45rem .3rem}
.taskbar-item{display:flex;flex-direction:column;align-items:center;gap:2px;color:#6b7f8c;text-decoration:none;font-size:.66rem;font-weight:600;flex:1}
.taskbar-item .bi{font-size:1.25rem;width:46px;height:29px;display:flex;align-items:center;justify-content:center;border-radius:999px;transition:all .2s ease}
.taskbar-item.active{color:#17506e}
.taskbar-item.active .bi{background:#EAF6FE;border:1px solid #DCEFFA}
.nav-bell{position:relative;width:40px;height:40px;border-radius:50%;background:#fff;border:1px solid #DCEFFA;color:#17506e;display:flex;align-items:center;justify-content:center;font-size:1.05rem;text-decoration:none;box-shadow:0 4px 12px rgba(23,80,110,.10);flex:none}
.nav-bell:hover{color:#17506e;background:#EAF6FE}
.nav-bell-dot{position:absolute;top:8px;right:10px;width:9px;height:9px;border-radius:50%;background:#17506e;border:2px solid #fff}
</style>
@stack('styles')
</head><body class="d-flex flex-column min-vh-100 {{ (auth()->check() && auth()->user()->isPelamar() && request()->routeIs('dashboard','applicant.*','profile.*','vacancies.*')) ? 'with-taskbar' : '' }}">
@php $isPelamarArea = auth()->check() && auth()->user()->isPelamar() && request()->routeIs('dashboard','applicant.*','profile.*','vacancies.*'); $bellCount = $isPelamarArea ? auth()->user()->applications()->whereNotIn('status',['rejected','accepted'])->count() : 0; @endphp
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container-fluid px-4">
    <a class="navbar-brand d-flex flex-column lh-1 me-4" href="{{ url('/') }}" style="line-height:1">
      <span class="fw-bold fs-3 text-dark">JOB<span style="color:#17506e">NEX</span></span>
      <small class="text-muted" style="font-size:.55rem;letter-spacing:.02em">Find Your Career</small>
    </a>
    @if($isPelamarArea)
    <a href="{{ route('applicant.applications') }}" class="nav-bell d-lg-none ms-auto me-2" aria-label="Notifikasi lamaran"><i class="bi bi-bell"></i>@if($bellCount)<span class="nav-bell-dot"></span>@endif</a>
    @endif
    @unless($isPelamarArea)<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>@endunless
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto gap-lg-2">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark" href="{{ route('vacancies.index') }}" data-bs-toggle="dropdown">Lowongan Pekerjaan</a>
          <ul class="dropdown-menu border-0 shadow-sm" style="border:1px solid #DCEFFA!important">
            <li><a class="dropdown-item" href="{{ route('vacancies.index') }}">Semua Lowongan</a></li>
            <li><a class="dropdown-item" href="{{ route('vacancies.index', ['job_type'=>'Full-time']) }}">Full-time</a></li>
            <li><a class="dropdown-item" href="{{ route('vacancies.index', ['job_type'=>'Remote']) }}">Remote</a></li>
            <li><a class="dropdown-item" href="{{ route('vacancies.index', ['job_type'=>'Magang']) }}">Magang</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link text-dark" href="{{ url('/#perusahaan') }}">Pemberi Kerja</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="{{ url('/#jobfair') }}">Jobfair</a></li>
        @auth<li class="nav-item"><a class="nav-link text-dark" href="{{ route('dashboard') }}">Dashboard</a></li>@endauth
      </ul>
      @guest
        <a class="btn px-4 fw-bold text-dark" style="border:1.5px solid #2b3a44;border-radius:10px;background:#fff" href="{{ route('login') }}">Masuk</a>
        <a class="btn btn-primary px-4 ms-2" href="{{ route('register') }}">Daftar</a>
      @else
        @if($isPelamarArea)
        <a href="{{ route('applicant.applications') }}" class="nav-bell d-none d-lg-flex me-3" aria-label="Notifikasi lamaran"><i class="bi bi-bell"></i>@if($bellCount)<span class="nav-bell-dot"></span>@endif</a>
        @else
        <span class="navbar-text me-3">{{ auth()->user()->name }} <span class="badge badge-soft">{{ strtoupper(auth()->user()->role) }}</span></span>
        @endif
        <form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf<button class="btn btn-outline-primary btn-sm"><i class="bi bi-box-arrow-right"></i> Keluar</button></form>
      @endguest
    </div>
  </div>
</nav>

@if(auth()->check() && request()->routeIs('dashboard','admin.*','company.*','applicant.*','applicants.*','selection.*','interviews.*','reports.*','profile.*','vacancies.create','vacancies.edit'))
<div class="container-fluid flex-grow-1"><div class="row">
  <aside class="col-md-3 col-lg-2 sidebar py-3 {{ auth()->user()->isPelamar() ? 'd-none d-md-block' : '' }}">
    <nav class="nav flex-column gap-1">
      <a class="nav-link {{ request()->routeIs('dashboard')?'active':'' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
      @if(auth()->user()->isAdmin())
        <a class="nav-link {{ request()->routeIs('admin.users')?'active':'' }}" href="{{ route('admin.users') }}"><i class="bi bi-people me-2"></i>Kelola Pengguna</a>
        <a class="nav-link {{ request()->routeIs('admin.companies')?'active':'' }}" href="{{ route('admin.companies') }}"><i class="bi bi-building me-2"></i>Perusahaan</a>
        <a class="nav-link {{ request()->routeIs('admin.vacancies')?'active':'' }}" href="{{ route('admin.vacancies') }}"><i class="bi bi-briefcase me-2"></i>Semua Lowongan</a>
        <a class="nav-link {{ request()->routeIs('admin.cvs')?'active':'' }}" href="{{ route('admin.cvs') }}"><i class="bi bi-file-earmark-person me-2"></i>Database CV</a>
        <a class="nav-link {{ request()->routeIs('applicants.*')?'active':'' }}" href="{{ route('applicants.index') }}"><i class="bi bi-person-check me-2"></i>Semua Pelamar</a>
        <a class="nav-link {{ request()->routeIs('reports.*')?'active':'' }}" href="{{ route('reports.index') }}"><i class="bi bi-bar-chart me-2"></i>Laporan</a>
      @elseif(auth()->user()->isHrd())
        <a class="nav-link {{ request()->routeIs('company.vacancies','vacancies.create','vacancies.edit')?'active':'' }}" href="{{ route('company.vacancies') }}"><i class="bi bi-briefcase me-2"></i>Lowongan Saya</a>
        <a class="nav-link {{ request()->routeIs('applicants.*','applications.show','selection.*','interviews.*')?'active':'' }}" href="{{ route('applicants.index') }}"><i class="bi bi-person-check me-2"></i>Data Pelamar & Seleksi</a>
        <a class="nav-link {{ request()->routeIs('reports.*')?'active':'' }}" href="{{ route('reports.index') }}"><i class="bi bi-bar-chart me-2"></i>Laporan</a>
      @else
        <a class="nav-link {{ request()->routeIs('applicant.applications')?'active':'' }}" href="{{ route('applicant.applications') }}"><i class="bi bi-file-earmark-text me-2"></i>Lamaran Saya</a>
        <a class="nav-link {{ request()->routeIs('vacancies.index')?'active':'' }}" href="{{ route('vacancies.index') }}"><i class="bi bi-search me-2"></i>Cari Lowongan</a>
      @endif
      <a class="nav-link {{ request()->routeIs('profile.*')?'active':'' }}" href="{{ route('profile.edit') }}"><i class="bi bi-gear me-2"></i>Pengaturan Profil</a>
    </nav>
  </aside>
  <main class="col-md-9 col-lg-10 py-4 px-4">
    @include('layouts.alerts') @yield('content')
  </main>
</div></div>
@else
<main class="flex-grow-1">@include('layouts.alerts')@yield('content')</main>
@endif

@if(auth()->check() && auth()->user()->isPelamar() && request()->routeIs('dashboard','applicant.*','profile.*','vacancies.*'))
<nav class="mobile-taskbar d-md-none" aria-label="Navigasi pelamar">
  <a class="taskbar-item {{ request()->routeIs('dashboard')?'active':'' }}" href="{{ route('dashboard') }}"><i class="bi bi-house"></i>Beranda</a>
  <a class="taskbar-item {{ request()->routeIs('vacancies.*')?'active':'' }}" href="{{ route('vacancies.index') }}"><i class="bi bi-briefcase"></i>Lowongan</a>
  <a class="taskbar-item {{ request()->routeIs('applicant.*')?'active':'' }}" href="{{ route('applicant.applications') }}"><i class="bi bi-file-earmark-text"></i>Lamaran</a>
  <a class="taskbar-item {{ request()->routeIs('profile.*')?'active':'' }}" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i>Profil</a>
  <form method="POST" action="{{ route('logout') }}" class="taskbar-item m-0">@csrf<button type="submit" class="taskbar-item border-0 bg-transparent p-0"><i class="bi bi-box-arrow-right"></i>Keluar</button></form>
</nav>
@endif

<footer class="mt-auto border-top" style="border-color:#DCEFFA!important;background:#EAF6FE">
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-md-5 col-lg-4">
        <a class="d-inline-flex flex-column text-decoration-none lh-1 mb-2" href="{{ url('/') }}">
          <span class="fw-bold fs-3 text-dark">JOB<span style="color:#17506e">NEX</span></span>
          <small class="text-muted" style="font-size:.55rem">Find Your Career</small>
        </a>
        <p class="text-muted small mb-3" style="max-width:320px">Find Your Career, Build Your Future. Sistem rekrutmen untuk pelamar dan perusahaan.</p>
        <div class="d-flex gap-2">
          @foreach(['bi-instagram','bi-linkedin','bi-youtube','bi-twitter-x'] as $icon)
          <a href="{{ url('/') }}" aria-label="media sosial" class="d-flex align-items-center justify-content-center text-decoration-none" style="width:36px;height:36px;border-radius:10px;background:#fff;border:1px solid #DCEFFA;color:#17506e"><i class="bi {{ $icon }}"></i></a>
          @endforeach
        </div>
      </div>
      <div class="col-6 col-md-2 col-lg-2">
        <h6 class="fw-bold mb-3">Menu</h6>
        <ul class="list-unstyled d-grid gap-2 small">
          <li><a class="text-decoration-none text-muted footer-link" href="{{ url('/') }}">Beranda</a></li>
          <li><a class="text-decoration-none text-muted footer-link" href="{{ route('vacancies.index') }}">Lowongan Pekerjaan</a></li>
          <li><a class="text-decoration-none text-muted footer-link" href="{{ url('/#jobfair') }}">Jobfair</a></li>
          <li><a class="text-decoration-none text-muted footer-link" href="{{ url('/#perusahaan') }}">Pemberi Kerja</a></li>
        </ul>
      </div>
      <div class="col-6 col-md-2 col-lg-2">
        <h6 class="fw-bold mb-3">Akun</h6>
        <ul class="list-unstyled d-grid gap-2 small">
          @guest
          <li><a class="text-decoration-none text-muted footer-link" href="{{ route('login') }}">Masuk</a></li>
          <li><a class="text-decoration-none text-muted footer-link" href="{{ route('register') }}">Daftar</a></li>
          @else
          <li><a class="text-decoration-none text-muted footer-link" href="{{ route('dashboard') }}">Dashboard</a></li>
          <li><a class="text-decoration-none text-muted footer-link" href="{{ route('profile.edit') }}">Profil</a></li>
          @if(auth()->user()->isPelamar())<li><a class="text-decoration-none text-muted footer-link" href="{{ route('applicant.applications') }}">Lamaran Saya</a></li>@endif
          @if(auth()->user()->isHrd())<li><a class="text-decoration-none text-muted footer-link" href="{{ route('company.vacancies') }}">Lowongan Saya</a></li>@endif
          @if(auth()->user()->isAdmin())<li><a class="text-decoration-none text-muted footer-link" href="{{ route('admin.users') }}">Kelola Pengguna</a></li>@endif
          @endguest
        </ul>
      </div>
      <div class="col-md-3 col-lg-4">
        <h6 class="fw-bold mb-3">Kontak</h6>
        <ul class="list-unstyled d-grid gap-2 small text-muted">
          <li><i class="bi bi-envelope me-2" style="color:#17506e"></i>halo@jobnex.test</li>
          <li><i class="bi bi-telephone me-2" style="color:#17506e"></i>(021) 555-0100</li>
          <li><i class="bi bi-geo-alt me-2" style="color:#17506e"></i>Jakarta, Indonesia</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="border-top" style="border-color:#DCEFFA!important">
    <div class="container py-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
      <span>&copy; {{ date('Y') }} JOBNEX. Find Your Career, Build Your Future.</span>
      <span class="d-flex align-items-center gap-3"><span>Laravel &bull; PHP OOP &bull; MySQL &bull; Bootstrap 5</span>
      <a href="#top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false" class="text-decoration-none fw-semibold" style="color:#17506e">Ke atas <i class="bi bi-arrow-up"></i></a></span>
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body></html>
