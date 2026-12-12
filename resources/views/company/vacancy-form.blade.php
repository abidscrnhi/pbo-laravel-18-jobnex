@extends('layouts.app')@section('title', $vacancy->exists?'Edit Lowongan':'Tambah Lowongan')@section('content')
<h2 class="fw-bold mb-3">{{ $vacancy->exists?'Edit Lowongan':'Tambah Lowongan' }}</h2>
<form class="card p-4" method="POST" action="{{ $vacancy->exists?route('vacancies.update',$vacancy):route('vacancies.store') }}">@csrf @if($vacancy->exists)@method('PUT')@endif
<div class="row g-3">
<div class="col-12"><label class="form-label">Template Lowongan</label><select id="vacancyTemplate" class="form-select"><option value="">Pilih template untuk mengisi otomatis...</option><option value="backend">Backend Developer</option><option value="frontend">Frontend Developer</option><option value="uiux">UI/UX Designer</option><option value="data">Data Analyst</option><option value="marketing">Digital Marketing Specialist</option></select><div class="form-text">Pilih template, lalu sesuaikan sebelum menyimpan.</div></div>
<div class="col-md-6"><label class="form-label">Judul Posisi *</label><input name="title" class="form-control" value="{{ old('title',$vacancy->title) }}" required></div>
<div class="col-md-3"><label class="form-label">Lokasi *</label><input name="location" class="form-control" value="{{ old('location',$vacancy->location) }}" required></div>
<div class="col-md-3"><label class="form-label">Tipe *</label><select name="job_type" class="form-select">@foreach(['Full-time','Part-time','Magang','Kontrak','Remote'] as $t)<option {{ old('job_type',$vacancy->job_type)===$t?'selected':'' }}>{{ $t }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Deskripsi *</label><textarea name="description" rows="5" class="form-control" required>{{ old('description',$vacancy->description) }}</textarea></div>
<div class="col-12"><label class="form-label">Persyaratan *</label><textarea name="requirements" rows="5" class="form-control" required>{{ old('requirements',$vacancy->requirements) }}</textarea></div>
<div class="col-md-3"><label class="form-label">Gaji Min (Rp)</label><input type="number" name="salary_min" class="form-control" value="{{ old('salary_min',$vacancy->salary_min) }}"></div>
<div class="col-md-3"><label class="form-label">Gaji Max (Rp)</label><input type="number" name="salary_max" class="form-control" value="{{ old('salary_max',$vacancy->salary_max) }}"></div>
<div class="col-md-3"><label class="form-label">Deadline *</label><input type="date" name="deadline" class="form-control" value="{{ old('deadline', $vacancy->deadline?->format('Y-m-d')) }}" required></div>
<div class="col-md-3"><label class="form-label">Kuota</label><input type="number" name="quota" min="1" class="form-control" value="{{ old('quota',$vacancy->quota??1) }}"></div>
<div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['open','draft','closed'] as $s)<option {{ old('status',$vacancy->status??'open')===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select></div>
</div><button class="btn btn-primary mt-4">Simpan Lowongan</button> <a href="{{ route('company.vacancies') }}" class="btn btn-outline-primary mt-4">Batal</a></form>
<script>
const vacancyTemplates = {
  backend: {title:'Backend Developer', location:'Jakarta', job_type:'Full-time', description:'Membangun dan memelihara API serta aplikasi web Laravel dengan arsitektur OOP yang bersih.', requirements:'S1 Informatika atau bidang terkait\nMenguasai PHP, Laravel, MySQL, REST API, dan Git\nMemahami konsep OOP', salary_min:6000000, salary_max:10000000, quota:2},
  frontend: {title:'Frontend Developer', location:'Jakarta', job_type:'Full-time', description:'Mengembangkan antarmuka web yang responsif, cepat, dan mudah digunakan.', requirements:'Menguasai HTML, CSS, JavaScript, dan Bootstrap\nMemahami responsive design\nMampu menggunakan Git', salary_min:5500000, salary_max:9000000, quota:2},
  uiux: {title:'UI/UX Designer', location:'Remote', job_type:'Remote', description:'Merancang pengalaman pengguna untuk aplikasi web dan mobile dari riset sampai prototipe.', requirements:'Menguasai Figma dan design system\nMemiliki portfolio UI/UX\nMemahami user research', salary_min:5000000, salary_max:8000000, quota:1},
  data: {title:'Data Analyst', location:'Surabaya', job_type:'Full-time', description:'Mengolah dan memvisualisasikan data untuk membantu pengambilan keputusan bisnis.', requirements:'Menguasai SQL dan spreadsheet\nMemahami dasar statistik\nMampu membuat dashboard data', salary_min:5000000, salary_max:8500000, quota:2},
  marketing: {title:'Digital Marketing Specialist', location:'Bandung', job_type:'Full-time', description:'Merancang dan menjalankan strategi pemasaran digital untuk meningkatkan jangkauan dan konversi.', requirements:'Memahami SEO dan social media marketing\nMampu membaca analitik kampanye\nKomunikatif dan kreatif', salary_min:4500000, salary_max:7500000, quota:2}
};
document.getElementById('vacancyTemplate').addEventListener('change', function () {
  const data = vacancyTemplates[this.value]; if (!data) return;
  Object.entries(data).forEach(([name, value]) => { const field = document.querySelector(`[name="${name}"]`); if (field) field.value = value; });
  const deadline = document.querySelector('[name="deadline"]');
  if (deadline) { const date = new Date(); date.setDate(date.getDate() + 30); deadline.value = date.toISOString().slice(0, 10); }
});
</script>
@endsection
