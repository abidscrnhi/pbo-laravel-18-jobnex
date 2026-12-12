<?php
use App\Http\Controllers\{HomeController,AuthController,DashboardController,VacancyController,ApplicationController,SelectionController,ProfileController,AdminController,ReportController};
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/lowongan', [VacancyController::class,'index'])->name('vacancies.index');
Route::get('/lowongan/create', [VacancyController::class,'create'])->middleware(['auth','role:hrd'])->name('vacancies.create');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthController::class,'login']);
    Route::get('/register', [AuthController::class,'showRegister'])->name('register');
    Route::post('/register', [AuthController::class,'register']);
});
Route::post('/logout', [AuthController::class,'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
    Route::get('/profil', [ProfileController::class,'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class,'update'])->name('profile.update');
  Route::put('/profil/password', [ProfileController::class,'updatePassword'])->name('profile.password');
  Route::post('/profil/logo-perusahaan', [ProfileController::class,'uploadCompanyLogo'])->middleware('role:hrd')->name('company.logo.store');
    Route::get('/reports', [ReportController::class,'index'])->middleware('role:admin,hrd')->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class,'pdf'])->middleware('role:admin,hrd')->name('reports.pdf');
});

// Pelamar
Route::middleware(['auth','role:pelamar'])->group(function () {
    Route::post('/lowongan/{vacancy}/lamar', [ApplicationController::class,'store'])->name('applications.store');
    Route::get('/lamaran-saya', [ApplicationController::class,'myApplications'])->name('applicant.applications');
    Route::delete('/lamaran/{application}', [ApplicationController::class,'destroy'])->name('applications.destroy');
    Route::get('/cv/{cv}/unduh', [ProfileController::class,'downloadOwn'])->name('cv.download.own');
  Route::post('/cv', [ProfileController::class,'uploadCv'])->name('cv.store');
  Route::post('/profil/foto', [ProfileController::class,'uploadApplicantPhoto'])->name('applicant.photo.store');
    Route::delete('/cv/{cv}', [ProfileController::class,'deleteCv'])->name('cv.destroy');
});

Route::get('/lowongan/{vacancy}', [VacancyController::class,'show'])->name('vacancies.show');

// HRD / Perusahaan
Route::middleware(['auth','role:hrd'])->group(function () {
    Route::get('/perusahaan/lowongan-saya', [VacancyController::class,'myVacancies'])->name('company.vacancies');
    Route::post('/lowongan', [VacancyController::class,'store'])->name('vacancies.store');
    Route::get('/lowongan/{vacancy}/edit', [VacancyController::class,'edit'])->name('vacancies.edit');
    Route::put('/lowongan/{vacancy}', [VacancyController::class,'update'])->name('vacancies.update');
    Route::delete('/lowongan/{vacancy}', [VacancyController::class,'destroy'])->name('vacancies.destroy');
    Route::patch('/lowongan/{vacancy}/tutup', [VacancyController::class,'close'])->name('vacancies.close');
});
Route::middleware(['auth','role:admin,hrd'])->group(function () {
    Route::get('/pelamar', [ApplicationController::class,'applicants'])->name('applicants.index');
    Route::get('/pelamar/{application}', [ApplicationController::class,'show'])->name('applications.show');
    Route::get('/pelamar/{application}/cv/{cvId}', [ApplicationController::class,'downloadCv'])->name('cv.download');
    Route::get('/seleksi/{application}/administrasi', [SelectionController::class,'administrationForm'])->name('selection.administration');
    Route::post('/seleksi/{application}/administrasi', [SelectionController::class,'saveAdministration'])->name('selection.administration.store');
    Route::get('/seleksi/{application}/teknis', [SelectionController::class,'technicalForm'])->name('selection.technical');
    Route::post('/seleksi/{application}/teknis', [SelectionController::class,'saveTechnical'])->name('selection.technical.store');
    Route::get('/wawancara/{application}', [SelectionController::class,'interviewForm'])->name('interviews.form');
    Route::post('/wawancara/{application}', [SelectionController::class,'saveInterview'])->name('interviews.store');
    Route::post('/seleksi/{application}/hasil-akhir', [SelectionController::class,'finalize'])->name('selection.finalize');
});

// Admin
Route::middleware('auth')->group(function () {
    Route::get('/admin', fn() => redirect()->route('dashboard'))->name('admin.home');
});
Route::middleware(['auth','role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class,'index'])->name('admin.dashboard');
    Route::get('/admin/pengguna', [AdminController::class,'users'])->name('admin.users');
    Route::post('/admin/pengguna', [AdminController::class,'storeUser'])->name('admin.users.store');
    Route::put('/admin/pengguna/{user}/role', [AdminController::class,'updateUserRole'])->name('admin.users.role');
    Route::delete('/admin/pengguna/{user}', [AdminController::class,'destroyUser'])->name('admin.users.destroy');
    Route::get('/admin/perusahaan', [AdminController::class,'companies'])->name('admin.companies');
  Route::post('/admin/perusahaan', [AdminController::class,'storeCompany'])->name('admin.companies.store');
  Route::post('/admin/perusahaan/{company}/logo', [AdminController::class,'uploadCompanyLogo'])->name('admin.companies.logo');
    Route::delete('/admin/perusahaan/{company}', [AdminController::class,'destroyCompany'])->name('admin.companies.destroy');
    Route::get('/admin/lowongan', [AdminController::class,'vacancies'])->name('admin.vacancies');
    Route::get('/admin/database-cv', [AdminController::class,'cvs'])->name('admin.cvs');
});
