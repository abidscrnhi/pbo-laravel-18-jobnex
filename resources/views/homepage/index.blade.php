@extends('layouts.app')
@section('title','Beranda')
@section('content')
{{-- ===== HERO ala Karirhub: headline tengah, ilustrasi kiri-kanan di atas blob biru, search bar lebar ===== --}}
<section class="position-relative overflow-hidden bg-white">
  {{-- blob biru dekoratif --}}
  <div class="hero-blob hero-blob-l1"></div>
  <div class="hero-blob hero-blob-l2"></div>
  <div class="hero-blob hero-blob-r1"></div>
  <div class="hero-blob hero-blob-r2"></div>

  {{-- ilustrasi orang kiri: perempuan dengan tablet --}}
  <svg class="hero-person hero-person-l hero-person-btn d-none d-lg-block" id="personL" data-bubble="bubbleL" viewBox="0 0 220 300" tabindex="0" role="button" aria-label="Klik untuk pesan dari pencari kerja">
    <path d="M62 18c28-10 62 4 66 34l4 62c1 16-8 24-20 26l-8-52c-22 14-48 12-62-6-12-16-8-52 20-64z" fill="#23405a"/>
    <ellipse cx="98" cy="74" rx="34" ry="40" fill="#f3c79e"/>
    <circle cx="86" cy="72" r="4" fill="#23405a"/><circle cx="112" cy="72" r="4" fill="#23405a"/>
    <path d="M88 92q10 8 20 0" stroke="#23405a" stroke-width="3" fill="none" stroke-linecap="round"/>
    <path d="M40 300c2-70 14-128 34-158 6-8 14-12 24-12s18 4 24 12c20 30 32 88 34 158z" fill="#ffffff" stroke="#DCEFFA" stroke-width="3"/>
    <path d="M98 130l-10 22 10 16 10-16z" fill="#EAF6FE" stroke="#B9E2FA"/>
    <g transform="rotate(-14 128 228)"><g class="person-tablet"><rect x="100" y="192" width="58" height="74" rx="6" fill="#75C5F5" stroke="#17506e" stroke-width="3"/><rect x="108" y="202" width="42" height="46" rx="3" fill="#EAF6FE"/></g></g>
    <path d="M52 190c14 22 30 36 52 42" stroke="#f3c79e" stroke-width="13" fill="none" stroke-linecap="round"/>
    <path d="M168 216c-10 10-22 16-36 18" stroke="#f3c79e" stroke-width="13" fill="none" stroke-linecap="round"/>
  </svg>

  {{-- ilustrasi orang kanan: laki-laki --}}
  <svg class="hero-person hero-person-r hero-person-btn d-none d-lg-block" id="personR" data-bubble="bubbleR" viewBox="0 0 220 300" tabindex="0" role="button" aria-label="Klik untuk pesan dari HRD">
    <path d="M66 44c6-20 26-30 46-28 22 2 38 16 40 36-14-14-28-20-46-18-16 2-30 4-40 10z" fill="#23405a"/>
    <ellipse cx="110" cy="76" rx="36" ry="42" fill="#f3c79e"/>
    <circle cx="98" cy="74" r="4" fill="#23405a"/><circle cx="124" cy="74" r="4" fill="#23405a"/>
    <path d="M98 94q12 10 24 0" stroke="#23405a" stroke-width="3" fill="none" stroke-linecap="round"/>
    <path d="M96 116l14 20 14-20" fill="#EAF6FE" stroke="#B9E2FA"/>
    <path d="M48 300c2-66 14-124 34-156 6-10 16-15 28-15s22 5 28 15c20 32 32 90 34 156z" fill="#ffffff" stroke="#DCEFFA" stroke-width="3"/>
    <path class="person-wave-r" d="M58 180c10 26 26 44 44 52" stroke="#f3c79e" stroke-width="13" fill="none" stroke-linecap="round"/>
  </svg>

  <span class="person-hint person-hint-l d-none d-lg-inline-flex" data-hint="bubbleL">Klik saya!</span>
  <span class="person-hint person-hint-r d-none d-lg-inline-flex" data-hint="bubbleR">Klik saya!</span>

  <div class="person-bubble person-bubble-l" id="bubbleL" role="dialog" aria-label="Pesan pencari kerja">
    <button type="button" class="bubble-close" aria-label="Tutup">&times;</button>
    <strong class="d-block mb-1" style="color:#17506e">Halo, pencari kerja!</strong>
    <p class="small text-muted mb-2">Sudah siap melamar? Lengkapi profil, unggah CV PDF, lalu pantau seleksimu di JOBNEX.</p>
    <a href="{{ route('vacancies.index') }}" class="btn btn-primary btn-sm rounded-pill px-3">Lihat Lowongan</a>
  </div>

  <div class="person-bubble person-bubble-r" id="bubbleR" role="dialog" aria-label="Pesan HRD">
    <button type="button" class="bubble-close" aria-label="Tutup">&times;</button>
    <strong class="d-block mb-1" style="color:#17506e">Halo, dari HRD!</strong>
    <p class="small text-muted mb-2">Butuh kandidat terbaik? Publikasikan lowongan dan kelola seleksi dalam satu dashboard.</p>
    <a href="{{ route('register') }}" class="btn btn-primary btn-sm rounded-pill px-3">Daftar sebagai HRD</a>
  </div>

  <div class="container position-relative text-center" style="z-index:2;padding-top:4.4rem;padding-bottom:2.6rem">
    <span class="badge rounded-pill px-3 py-2 mb-4" style="background:#EAF6FE;color:#3d9bd8;border:1px solid #DCEFFA;font-weight:600">JOBNEX &mdash; Find Your Career, Build Your Future</span>
    <h1 class="fw-bold text-dark mx-auto" style="font-size:clamp(2rem,4.6vw,3.4rem);line-height:1.15;max-width:760px">Dapatkan pekerjaan dari<br>seluruh dunia</h1>

    {{-- search bar lebar ala referensi --}}
    <form method="GET" action="{{ route('vacancies.index') }}" class="hero-search bg-white mx-auto mt-5 mb-3">
      <div class="d-flex align-items-center flex-grow-1 px-3">
        <i class="bi bi-search fs-5 text-dark me-2"></i>
        <input name="search" class="form-control border-0 shadow-none py-3" placeholder="Cari pekerjaan yang kamu inginkan" value="{{ request('search') }}">
      </div>
      <div class="hero-div d-none d-md-block"></div>
      <div class="d-flex align-items-center px-3 hero-select-wrap">
        <i class="bi bi-geo-alt-fill fs-5 text-dark me-2"></i>
        <select name="location" class="form-select border-0 shadow-none py-3" style="min-width:150px">
          <option value="">Dalam Negeri</option>
          @foreach($locations as $l)<option {{ request('location')===$l?'selected':'' }} value="{{ $l }}">{{ $l }}</option>@endforeach
        </select>
      </div>
      <div class="hero-div d-none d-md-block"></div>
      <div class="d-flex align-items-center px-3 hero-select-wrap">
        <select name="job_type" class="form-select border-0 shadow-none py-3" style="min-width:140px" aria-label="Tipe pekerjaan">
          <option value="">Pilih tipe</option>
          @foreach($types as $t)<option {{ request('job_type')===$t?'selected':'' }} value="{{ $t }}">{{ $t }}</option>@endforeach
        </select>
      </div>
      <button class="btn btn-primary hero-search-btn" type="submit">Cari Lowongan</button>
    </form>
  </div>
</section>

<style>
.hero-blob{position:absolute;border-radius:50%}
.hero-blob-l1{width:340px;height:340px;background:#75C5F5;left:-70px;bottom:-175px}
.hero-blob-l2{width:180px;height:180px;background:#B9E2FA;left:190px;bottom:-95px}
.hero-blob-r1{width:300px;height:300px;background:#75C5F5;right:-120px;top:120px}
.hero-blob-r2{width:200px;height:200px;background:#B9E2FA;right:210px;top:170px;border-radius:42% 58% 55% 45%}
.hero-person{position:absolute;bottom:-28px;height:338px;z-index:1}
.hero-person-l{left:12px;animation:personFloat 3.6s ease-in-out infinite}
.hero-person-r{right:12px;animation:personFloat 4.4s ease-in-out .7s infinite}
.hero-person-btn{cursor:pointer;outline:none}
.hero-person-btn:hover,.hero-person-btn:focus-visible{filter:drop-shadow(0 10px 14px rgba(23,80,110,.28))}
.hero-person.pop{animation:personPop .45s ease}
@keyframes personFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-13px)}}
@keyframes personPop{0%{scale:1}40%{scale:1.06}100%{scale:1}}
.person-tablet{transform-box:fill-box;transform-origin:center;animation:tabletTilt 3s ease-in-out infinite}
@keyframes tabletTilt{0%,100%{transform:rotate(-3deg)}50%{transform:rotate(4deg) translateY(-3px)}}
.person-wave-r{transform-box:fill-box;transform-origin:0% 8%;animation:waveArm 1.7s ease-in-out infinite alternate}
@keyframes waveArm{from{transform:rotate(-7deg)}to{transform:rotate(13deg)}}
.person-hint{position:absolute;z-index:6;bottom:304px;background:#75C5F5;color:#083a55;font-size:.72rem;font-weight:800;border-radius:999px;padding:.28rem .7rem;box-shadow:0 6px 14px rgba(23,80,110,.18);animation:hintBounce 1.6s ease-in-out infinite;transition:opacity .25s ease}
.person-hint-l{left:64px}
.person-hint-r{right:64px}
.person-hint.gone{opacity:0;pointer-events:none}
@keyframes hintBounce{0%,100%{transform:translateY(0)}50%{transform:translateY(-7px)}}
.person-bubble{position:absolute;z-index:7;width:238px;background:#fff;border:1px solid #DCEFFA;border-radius:18px;box-shadow:0 16px 36px rgba(23,80,110,.16);padding:.95rem 1rem .9rem;opacity:0;pointer-events:none;transform:translateY(10px) scale(.94);transform-origin:bottom center;transition:opacity .22s ease,transform .25s cubic-bezier(.22,1.4,.36,1)}
.person-bubble.show{opacity:1;pointer-events:auto;transform:translateY(0) scale(1)}
.person-bubble-l{left:118px;bottom:220px}
.person-bubble-r{right:118px;bottom:220px}
.person-bubble::after{content:"";position:absolute;bottom:-8px;width:15px;height:15px;background:#fff;border-right:1px solid #DCEFFA;border-bottom:1px solid #DCEFFA;transform:rotate(45deg)}
.person-bubble-l::after{left:34px}
.person-bubble-r::after{right:34px}
.bubble-close{position:absolute;top:.25rem;right:.55rem;border:0;background:transparent;font-size:1.15rem;line-height:1;color:#17506e}
@media(prefers-reduced-motion:reduce){.hero-person-l,.hero-person-r,.person-tablet,.person-wave-r,.person-hint{animation:none!important}}
.hero-search{display:flex;align-items:stretch;gap:0;max-width:980px;border:1px solid #DCEFFA;border-radius:14px;box-shadow:0 10px 34px rgba(23,80,110,.10);padding:8px;position:relative;z-index:3;text-align:left}
.hero-div{width:1px;background:#DCEFFA;margin:8px 2px}
.hero-search-btn{border-radius:9px;padding:.7rem 1.6rem;font-weight:700;white-space:nowrap}
.hero-search .form-select{background-color:transparent}
@media(max-width:767px){
  .hero-search{flex-direction:column}
  .hero-search-btn{width:100%;margin-top:6px}
  .hero-select-wrap{border-top:1px solid #DCEFFA}
}
</style>

<section class="container py-5" id="lowongan">
  <div class="d-flex justify-content-between align-items-center mb-4"><h2 class="fw-bold mb-0">Lowongan Terbaru</h2><a href="{{ route('vacancies.index') }}" class="btn btn-outline-primary">Lihat Semua <i class="bi bi-arrow-right"></i></a></div>
  <div class="row g-4">
    @forelse($vacancies as $v)
    <div class="col-md-6 col-lg-4"><div class="card h-100 p-3">
      <div class="d-flex justify-content-between"><span class="badge badge-soft">{{ $v->job_type }}</span><span class="badge badge-soft">s/d {{ $v->deadline->format('d M Y') }}</span></div>
      <h5 class="mt-3 fw-bold">{{ $v->title }}</h5>
       <p class="text-muted mb-1">@if($v->company->logo)<img src="{{ asset('storage/'.$v->company->logo) }}" alt="Logo {{ $v->company->name }}" style="width:24px;height:24px;object-fit:contain" class="rounded border me-1">@else<i class="bi bi-building me-1"></i>@endif{{ $v->company->name }}</p>
      <p class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $v->location }} @if($v->salary_min)· Rp{{ number_format($v->salary_min) }} – Rp{{ number_format($v->salary_max) }} @endif</p>
      <a href="{{ route('vacancies.show',$v) }}" class="btn btn-primary mt-auto">Detail & Lamar</a>
    </div></div>
    @empty<p class="text-muted">Belum ada lowongan. Jalankan seeder untuk data contoh.</p>@endforelse
  </div>
</section>

<section class="py-5 position-relative overflow-hidden" style="background:#EAF6FE" id="jobfair">
  <div class="jf-blob jf-blob-1"></div><div class="jf-blob jf-blob-2"></div><div class="jf-blob jf-blob-3"></div>
  <div class="container text-center position-relative">
    <span class="badge badge-soft rounded-pill px-3 py-2 mb-3"><i class="bi bi-megaphone me-1"></i>JOBFAIR JOBNEX</span>
    <h2 class="fw-bold">Ikuti Job Fair &amp; Rekrutmen Terbuka</h2>
    <p class="text-muted mx-auto" style="max-width:640px">Temukan perusahaan yang sedang membuka banyak posisi. Buat profil, unggah CV PDF, lalu lamar dalam beberapa klik dan pantau tahap seleksinya.</p>

    <div class="d-flex justify-content-center gap-2 gap-md-3 my-4" aria-label="Hitung mundur job fair">
      @foreach([['jf-d','Hari'],['jf-h','Jam'],['jf-m','Menit'],['jf-s','Detik']] as $u)
      <div class="jf-count"><span id="{{ $u[0] }}" class="d-block fs-4 fw-bold" style="color:#17506e">00</span><small class="text-muted">{{ $u[1] }}</small></div>
      @endforeach
    </div>

    <a href="{{ route('vacancies.index') }}" class="btn btn-primary btn-lg px-4 rounded-pill jf-btn ripple-host">Lihat Lowongan Jobfair <i class="bi bi-arrow-right ms-1"></i></a>
  </div>
</section>

<section class="py-5" style="background:#EAF6FE" id="alur"><div class="container">
  <div class="text-center mb-4">
    <span class="badge badge-soft rounded-pill px-3 py-2 mb-2">KLIK UNTUK MELIHAT DETAIL</span>
    <h2 class="fw-bold mb-0">Alur Seleksi JOBNEX</h2>
  </div>

  {{-- progress track --}}
  <div class="stepper-progress mx-auto mb-4" style="max-width:920px">
    <div class="stepper-track"><div class="stepper-fill" id="stepperFill"></div></div>
  </div>

  <div class="row g-3 text-center justify-content-center" id="stepCards" role="tablist" aria-label="Tahap seleksi">
  @foreach([
    ['bi-send','Melamar','Isi profil, <b>upload CV PDF</b>, lalu kirim lamaran ke lowongan pilihanmu.','Pelamar membuat akun, melengkapi profil (pendidikan & keahlian), mengunggah CV PDF, dan mengirim lamaran. Lamaran tercatat di database dan masuk ke antrean HRD.'],
    ['bi-clipboard-check','Administrasi','HRD memeriksa kelengkapan berkas (<b>20%</b>).','HRD memeriksa CV, pendidikan, dan persyaratan. Sistem (class AdministrativeTest) menghitung skor: CV 40 + pendidikan 30 + persyaratan 30. Lolos bila skor ≥ 60.'],
    ['bi-laptop','Tes Teknis','Uji kemampuan &amp; kompetensi (<b>40%</b>).','Pelamar yang lolos administrasi mengikuti tes teknis. HRD memberi nilai kemampuan teknis dan kompetensi; TechnicalInterview menghitung skor gabungan (60% teknis + 40% kompetensi).'],
    ['bi-camera-video','Wawancara','Wawancara HRD &amp; teknis (<b>40%</b>).','HRD menjadwalkan wawancara (tanggal, lokasi, pewawancara tampil di dashboard pelamar) lalu memberi nilai. InterviewStage menggabungkan nilai teknis, kompetensi, dan wawancara.'],
    ['bi-trophy','Hasil Akhir','Nilai akhir dihitung <b>otomatis</b> &amp; ditampilkan.','FinalScoreCalculator menghitung: Administrasi × 20% + Tes Teknis × 40% + Wawancara × 40%. Hasil dan grade tampil di dashboard pelamar.'],
  ] as $i => $step)
  <div class="col-6 col-lg-2 stepper-col">
    <button type="button" role="tab" aria-selected="false" data-step="{{ $i }}" class="step-card ripple-host {{ $i===0?'active':'' }}">
      <span class="step-num">{{ $i+1 }}</span>
      <span class="step-icon"><i class="bi {{ $step[0] }}"></i></span>
      <span class="step-title">{{ $step[1] }}</span>
      <span class="step-desc">{!! $step[2] !!}</span>
    </button>
  </div>
  @endforeach
  </div>

  {{-- panel detail tahap aktif --}}
  <div class="step-panel mx-auto mt-4" id="stepPanel" style="max-width:920px">
    <div class="d-flex align-items-start gap-3">
      <span class="step-icon step-icon-lg flex-none"><i class="bi bi-send" id="panelIcon"></i></span>
      <div class="flex-grow-1 text-start">
        <h5 class="fw-bold mb-1" id="panelTitle">Tahap 1 — Melamar</h5>
        <p class="text-muted mb-0" id="panelText">Pelamar membuat akun, melengkapi profil (pendidikan &amp; keahlian), mengunggah CV PDF, dan mengirim lamaran. Lamaran tercatat di database dan masuk ke antrean HRD.</p>
      </div>
      <div class="d-flex gap-2 flex-none d-none d-sm-flex">
        <button type="button" class="btn btn-outline-primary rounded-circle stepper-nav" id="stepPrev" aria-label="Tahap sebelumnya"><i class="bi bi-chevron-left"></i></button>
        <button type="button" class="btn btn-outline-primary rounded-circle stepper-nav" id="stepNext" aria-label="Tahap berikutnya"><i class="bi bi-chevron-right"></i></button>
      </div>
    </div>
    <div class="progress mt-3" style="height:6px;background:#DCEFFA"><div class="progress-bar" id="stepProgress" style="width:20%"></div></div>
  </div>
</div></section>

<section class="container py-5" id="perusahaan">
  <div class="perusahaan-card p-4 p-md-5">
    <div class="row align-items-center g-4 position-relative">
      <div class="col-lg-8">
        <span class="badge badge-soft rounded-pill px-3 py-2 mb-3">UNTUK PERUSAHAAN</span>
        <h2 class="fw-bold">Sebagai perusahaan, kelola rekrutmen dalam satu dashboard</h2>
        <div class="d-flex flex-wrap gap-2 mt-3">
          @foreach(['Publikasikan lowongan','Seleksi administrasi','Nilai tes teknis','Jadwalkan wawancara','Hasil akhir otomatis'] as $chk)
          <span class="jf-chip"><i class="bi bi-check-circle-fill me-1"></i>{{ $chk }}</span>
          @endforeach
        </div>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 rounded-pill jf-btn ripple-host">Daftar sebagai Perusahaan <i class="bi bi-arrow-right ms-1"></i></a>
      </div>
    </div>
  </div>
</section>

<style>
.jf-blob{position:absolute;border-radius:50%;pointer-events:none}
.jf-blob-1{width:220px;height:220px;background:#B9E2FA;left:-70px;top:-80px}
.jf-blob-2{width:150px;height:150px;background:#75C5F5;right:6%;top:-50px;opacity:.55}
.jf-blob-3{width:260px;height:260px;background:#fff;right:-110px;bottom:-150px;opacity:.55}
.jf-count{width:76px;padding:.65rem 0;border-radius:16px;background:#fff;border:1px solid #DCEFFA;box-shadow:0 6px 18px rgba(23,80,110,.08)}
.jf-btn{position:relative;overflow:hidden;transition:transform .18s ease,box-shadow .18s ease}
.jf-btn:hover{transform:translateY(-2px);box-shadow:0 10px 22px rgba(23,80,110,.18)}
.jf-btn:active{transform:translateY(0) scale(.97)}
.jf-chip{display:inline-flex;align-items:center;background:#fff;border:1px solid #DCEFFA;border-radius:999px;padding:.38rem .8rem;font-size:.85rem;color:#17506e;font-weight:600}
.stepper-progress{position:relative;height:8px}
.stepper-track{height:8px;border-radius:999px;background:#DCEFFA;overflow:hidden}
.stepper-fill{height:100%;width:20%;border-radius:999px;background:#75C5F5;transition:width .55s cubic-bezier(.22,1,.36,1)}
.step-card{position:relative;overflow:hidden;width:100%;height:100%;background:#fff;border:2px solid #DCEFFA;border-radius:20px;padding:1.35rem .8rem 1.1rem;cursor:pointer;transition:transform .22s ease,border-color .22s ease,box-shadow .22s ease;display:flex;flex-direction:column;align-items:center;gap:.35rem}
.step-card:hover{transform:translateY(-5px);border-color:#B9E2FA;box-shadow:0 14px 28px rgba(23,80,110,.12)}
.step-card:active{transform:translateY(-2px) scale(.97)}
.step-card.active{border-color:#75C5F5;box-shadow:0 14px 28px rgba(117,197,245,.35);transform:translateY(-6px)}
.step-num{position:absolute;top:.55rem;right:.7rem;width:24px;height:24px;border-radius:50%;background:#EAF6FE;border:1px solid #DCEFFA;color:#17506e;font-size:.75rem;font-weight:800;display:flex;align-items:center;justify-content:center;transition:all .22s ease}
.step-card.active .step-num{background:#75C5F5;color:#083a55;border-color:#75C5F5;transform:scale(1.15)}
.step-icon{width:54px;height:54px;border-radius:50%;background:#EAF6FE;border:1px solid #DCEFFA;color:#17506e;font-size:1.45rem;display:flex;align-items:center;justify-content:center;transition:all .25s ease}
.step-icon-lg{width:58px;height:58px;font-size:1.55rem;background:#75C5F5;border-color:#75C5F5;color:#083a55}
.step-card.active .step-icon{background:#75C5F5;border-color:#75C5F5;color:#083a55;transform:scale(1.1) rotate(-4deg)}
.step-title{font-weight:700;color:#2b3a44}
.step-desc{font-size:.82rem;color:#6b7f8c;line-height:1.35}
.stepper-col{position:relative}
@media(min-width:992px){.stepper-col:not(:last-child)::after{content:"";position:absolute;top:44%;right:-14px;width:14px;height:14px;border-top:3px solid #B9E2FA;border-right:3px solid #B9E2FA;transform:rotate(45deg);z-index:2}}
.step-panel{background:#fff;border:1px solid #DCEFFA;border-radius:20px;padding:1.4rem 1.5rem;box-shadow:0 10px 26px rgba(23,80,110,.08);transition:opacity .18s ease,transform .18s ease}
.step-panel.swapping{opacity:0;transform:translateY(6px)}
.stepper-nav{width:40px;height:40px;padding:0;display:flex;align-items:center;justify-content:center}
.stepper-nav:active{transform:scale(.92)}
.perusahaan-card{position:relative;overflow:hidden;background:#EAF6FE;border:1px solid #DCEFFA;border-radius:26px;box-shadow:0 12px 30px rgba(23,80,110,.08)}
.perusahaan-card::before{content:"";position:absolute;width:280px;height:280px;border-radius:50%;background:#B9E2FA;right:-90px;top:-130px;opacity:.6}
.perusahaan-card::after{content:"";position:absolute;width:170px;height:170px;border-radius:50%;background:#75C5F5;right:22%;bottom:-110px;opacity:.45}
.ripple-host{position:relative;overflow:hidden}
.ripple{position:absolute;border-radius:50%;background:rgba(255,255,255,.65);border:1px solid rgba(185,226,250,.9);transform:scale(0);animation:ripple .55s ease-out forwards;pointer-events:none}
@keyframes ripple{to{transform:scale(4);opacity:0}}
.step-card .ripple{background:rgba(185,226,250,.55)}
</style>
@endsection

@push('scripts')
<script>
(function(){
  // ---- Countdown jobfair: ke akhir bulan ini, diperbarui tiap detik ----
  var target = new Date(); target.setDate(1); target.setMonth(target.getMonth()+1); target.setHours(23,59,59,0);
  function pad(n){ return String(n).padStart(2,'0'); }
  function tick(){
    var diff = Math.max(0, target - new Date());
    var d = Math.floor(diff/86400000), h = Math.floor(diff/3600000)%24, m = Math.floor(diff/60000)%60, s = Math.floor(diff/1000)%60;
    var set = function(id,v){ var el=document.getElementById(id); if(el) el.textContent = pad(v); };
    set('jf-d',d); set('jf-h',h); set('jf-m',m); set('jf-s',s);
  }
  tick(); setInterval(tick,1000);

  // ---- Ripple effect pada elemen .ripple-host saat diklik ----
  document.querySelectorAll('.ripple-host').forEach(function(el){
    el.addEventListener('click', function(e){
      var rect = el.getBoundingClientRect(), size = Math.max(rect.width, rect.height);
      var rip = document.createElement('span'); rip.className = 'ripple';
      rip.style.width = rip.style.height = size + 'px';
      rip.style.left = (e.clientX - rect.left - size/2) + 'px';
      rip.style.top  = (e.clientY - rect.top  - size/2) + 'px';
      el.appendChild(rip); setTimeout(function(){ rip.remove(); }, 600);
    });
  });

  // ---- Stepper Alur Seleksi: klik kartu / tombol panah / autoplay ----
  var cards = Array.prototype.slice.call(document.querySelectorAll('.step-card'));
  if(!cards.length) return;
  var fill = document.getElementById('stepperFill'), bar = document.getElementById('stepProgress'),
      panel = document.getElementById('stepPanel'), pIcon = document.getElementById('panelIcon'),
      pTitle = document.getElementById('panelTitle'), pText = document.getElementById('panelText');
  var detail = [
    ['bi-send','Tahap 1 — Melamar','Pelamar membuat akun, melengkapi profil (pendidikan & keahlian), mengunggah CV PDF, dan mengirim lamaran. Lamaran tercatat di database dan masuk ke antrean HRD.'],
    ['bi-clipboard-check','Tahap 2 — Seleksi Administrasi (20%)','HRD memeriksa kelengkapan CV, pendidikan, dan persyaratan. Class AdministrativeTest menghitung skor: CV 40 + pendidikan 30 + persyaratan 30. Lolos bila skor minimal 60.'],
    ['bi-laptop','Tahap 3 — Tes Teknis (40%)','Pelamar yang lolos administrasi mengikuti tes teknis. HRD memberi nilai kemampuan teknis dan kompetensi; TechnicalInterview menghitung skor gabungan (teknis 60% + kompetensi 40%).'],
    ['bi-camera-video','Tahap 4 — Wawancara (40%)','HRD menjadwalkan wawancara — tanggal dan lokasi tampil di dashboard pelamar — lalu memberi nilai. InterviewStage menggabungkan nilai teknis, kompetensi, dan wawancara.'],
    ['bi-trophy','Tahap 5 — Hasil Akhir','FinalScoreCalculator menghitung nilai akhir: Administrasi × 20% + Tes Teknis × 40% + Wawancara × 40%. Hasil, grade, dan status lolos tampil di dashboard pelamar.']
  ];
  var current = 0, timer = null;
  function activate(i, user){
    current = (i + cards.length) % cards.length;
    cards.forEach(function(c,idx){
      c.classList.toggle('active', idx===current);
      c.setAttribute('aria-selected', idx===current ? 'true' : 'false');
    });
    var pct = ((current+1)/cards.length)*100;
    fill.style.width = pct + '%'; bar.style.width = pct + '%';
    panel.classList.add('swapping');
    setTimeout(function(){
      pIcon.className = 'bi ' + detail[current][0];
      pTitle.textContent = detail[current][1];
      pText.textContent = detail[current][2];
      panel.classList.remove('swapping');
    }, 180);
    if(user) stopAuto();
  }
  function stopAuto(){ if(timer){ clearInterval(timer); timer = null; } }
  cards.forEach(function(c,idx){ c.addEventListener('click', function(){ activate(idx, true); }); });
  document.getElementById('stepNext').addEventListener('click', function(){ activate(current+1, true); });
  document.getElementById('stepPrev').addEventListener('click', function(){ activate(current-1, true); });
  activate(0, false);
  timer = setInterval(function(){ activate(current+1, false); }, 4000); // autoplay berhenti setelah user klik
})();
</script>
@endpush

@push('scripts')
<script>
(function(){
  // ---- Orang animasi hero: klik/Enter membuka balon pesan, klik lagi menutup ----
  var timers = {};
  function hideBubble(el){ el.classList.remove('show'); clearTimeout(timers[el.id]); }
  function showBubble(el, person){
    document.querySelectorAll('.person-bubble').forEach(function(b){ if(b!==el) hideBubble(b); });
    el.classList.add('show');
    var hint = document.querySelector('[data-hint="'+el.id+'"]'); if(hint) hint.classList.add('gone');
    person.classList.remove('pop'); void person.offsetWidth; person.classList.add('pop');
    setTimeout(function(){ person.classList.remove('pop'); }, 500);
    clearTimeout(timers[el.id]);
    timers[el.id] = setTimeout(function(){ hideBubble(el); }, 6000); // otomatis tertutup 6 detik
  }
  document.querySelectorAll('.hero-person-btn').forEach(function(person){
    var bubble = document.getElementById(person.dataset.bubble);
    if(!bubble) return;
    function toggle(){
      if(bubble.classList.contains('show')) hideBubble(bubble); else showBubble(bubble, person);
    }
    person.addEventListener('click', toggle);
    person.addEventListener('keydown', function(e){ if(e.key==='Enter' || e.key===' '){ e.preventDefault(); toggle(); } });
  });
  document.querySelectorAll('.bubble-close').forEach(function(btn){
    btn.addEventListener('click', function(){ hideBubble(btn.closest('.person-bubble')); });
  });
  document.addEventListener('click', function(e){
    if(!e.target.closest('.person-bubble') && !e.target.closest('.hero-person-btn')){
      document.querySelectorAll('.person-bubble.show').forEach(hideBubble);
    }
  });
})();
</script>
@endpush
