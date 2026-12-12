# JOBNEX — Job Recruitment Next Generation

Sistem informasi rekrutmen karyawan **full-stack** berbasis **Laravel 11.57.2 + PHP 8.2.12 + MySQL/MariaDB (XAMPP) + Bootstrap 5**, dibuat untuk memenuhi seluruh materi praktikum Pemrograman Berorientasi Objek (PBO). Referensi UI/UX: Karirhub Kemnaker (karirhub.kemnaker.go.id) — gaya bersih, kartu lowongan, pencarian, dan alur seleksi bertahap.

## Identitas Mahasiswa

| Keterangan | Data |
|---|---|
| Nama | ZAINAL ABIDIN BASRI |
| NIM | 2025606601018 |
| Kelas | A |
| Semester | 3 |
| Keperluan | Untuk memenuhi tugas PBO |

**Tagline:** *Find Your Career, Build Your Future.*
**Palet warna (hanya biru muda + putih):** Primary `#75C5F5`, Secondary `#B9E2FA`, Soft `#EAF6FE`, White `#FFFFFF`, Border `#DCEFFA`. Font: Plus Jakarta Sans + Inter.

## Versi & Teknologi

| Komponen | Versi |
|---|---|
| PHP | 8.2.12 (XAMPP) |
| Laravel | **11.57.2** (kompatibel PHP 8.2; dipilih karena Laravel 12+ membutuhkan PHP ≥ 8.2 dengan ecosystem lebih baru — 11.x stabil untuk XAMPP ini) |
| Database | MySQL/MariaDB 10.4 (XAMPP) — lihat catatan collation di bawah |
| Frontend | Bootstrap 5.3, Bootstrap Icons, Blade |
| PDF | barryvdh/laravel-dompdf ^3.1 |
| Test | PHPUnit (bawaan Laravel) — SQLite in-memory khusus pengujian |

> Catatan XAMPP: MariaDB 10.4 tidak mendukung collation `utf8mb4_0900_ai_ci` milik MySQL 8, sehingga `config/database.php` memakai `utf8mb4_unicode_ci`. Di MySQL 8 asli nilai default tetap bekerja.

## Akun Demo (setelah `db:seed`)

| Role | Email | Password |
|---|---|---|
| Admin | admin@jobnex.test | password |
| HRD TechNova | hrd@jobnex.test | password |
| Pelamar (Budi, sudah lolos seleksi) | pelamar@jobnex.test | password |
| Pelamar (Siti) | siti@jobnex.test | password |

## Cara Instalasi & Menjalankan (XAMPP)

```powershell
# 1. Nyalakan Apache & MySQL di XAMPP Control Panel, lalu buat database:
#    CREATE DATABASE jobnex CHARACTER SET utf8mb4;
# 2. Salin .env.example -> .env, sesuaikan DB_* (host 127.0.0.1, user root, password kosong)
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve          # http://127.0.0.1:8000
php artisan test           # 21 test harus lulus
```

Di XAMPP/Apache murni: arahkan DocumentRoot ke folder `public/`.

### File SQL Database (`database/jobnex.sql`)

Dump lengkap database `jobnex` (19 tabel + data demo, ~26 KB) sudah disertakan di [`database/jobnex.sql`](database/jobnex.sql) — hasil `mysqldump` dari MariaDB 10.4.32, dan sudah diverifikasi bisa diimpor ke database baru.

```powershell
# buat database tujuan (opsional bila beda nama), lalu impor:
& "D:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE jobnex CHARACTER SET utf8mb4;"
& "D:\xampp\mysql\bin\mysql.exe" -u root jobnex -e "source D:/xampp/htdocs/jobnex/database/jobnex.sql"
# atau lewat phpMyAdmin: tab Import -> pilih file database/jobnex.sql
```
Setelah impor, sesuaikan `DB_DATABASE` di `.env` bila nama database tujuan berbeda, lalu `php artisan serve`.

## Fitur Aplikasi

- **Publik:** homepage (pencarian + statistik + lowongan terbaru + alur seleksi), daftar lowongan dengan search/filter (lokasi, tipe, perusahaan) + pagination, detail lowongan.
- **Auth & 3 role** (Admin, HRD/Perusahaan, Pelamar) dengan middleware `role:` — akses halaman role lain = 403. Register pelamar otomatis membuat profil; register HRD otomatis membuat perusahaan.
- **Pelamar:** lengkapi profil, upload CV PDF (maks 2 MB), melamar (sekali per lowongan), memantau status & nilai tiap tahap, melihat jadwal wawancara & hasil akhir, membatalkan lamaran.
- **HRD:** CRUD lowongan (buat/edit/tutup/hapus), data pelamar + filter, seleksi administrasi, tes teknis, penjadwalan + penilaian wawancara, hitung hasil akhir.
- **Admin:** CRUD pengguna & perusahaan, semua lowongan, semua pelamar, database CV.
- **Laporan:** ringkasan + tabel hasil seleksi, filter status/lowongan/tanggal, **cetak PDF** (Dompdf).
- Seluruh fitur terhubung ke MySQL lewat Eloquent (bukan mockup).

## Screenshot Tampilan Aplikasi

Screenshot berikut diambil otomatis dari aplikasi JOBNEX yang berjalan di `http://127.0.0.1:8000` menggunakan akun demo pada `database/seeders/DatabaseSeeder.php`.

### Homepage

![Homepage JOBNEX](docs/screenshots/homepage.png)

### Dashboard Admin

![Dashboard Admin](docs/screenshots/dashboard-admin.png)

### Dashboard HRD

![Dashboard HRD](docs/screenshots/dashboard-hrd.png)

### Dashboard Pelamar

![Dashboard Pelamar](docs/screenshots/dashboard-pelamar.png)

### Halaman Lowongan

![Halaman Lowongan](docs/screenshots/halaman-lowongan-jobnex.png)

> Screenshot laporan PDF belum tersedia pada pengambilan otomatis ini. Tambahkan `docs/screenshots/laporan-seleksi.png` setelah halaman laporan dibuka dan diambil screenshot dari browser.

## Video Demonstrasi

Tonton video demonstrasi JOBNEX di YouTube:

[![Video Demonstrasi JOBNEX](https://img.youtube.com/vi/EHGwhKVUPP0/maxresdefault.jpg)](https://youtu.be/EHGwhKVUPP0)

Link langsung: https://youtu.be/EHGwhKVUPP0

### Alur & Rumus Seleksi

Melamar → Administrasi (HRD) → Tes Teknis → Wawancara → Hasil Akhir.

```
NilaiAkhir = Administrasi×20% + Tes Teknis×40% + Wawancara×40%   (lulus ≥ 60)
```
Bobot & threshold dapat dikonfigurasi di `config/jobnex.php`. Sistem menolak hasil akhir bila ada tahap yang belum dinilai.

## Pemetaan Materi PBO (bukti file & penggunaan nyata)

| Materi | File | Cara digunakan |
|---|---|---|
| A–B Class, Property, Method (≥5 class) | `app/Domain/Applicant/Applicant.php`, `app/Domain/Recruitment/{Recruitment,VacancyManager}.php`, `app/Domain/Selection/SelectionManager.php`, `app/Domain/Report/RecruitmentReport.php` | Dipakai di `ApplicationController`, `ReportService`, dan seluruh alur seleksi |
| C Constructor & Destructor | `app/Services/RecruitmentService.php` — `__construct(int $companyId)` wajib, `__destruct()` mencatat akhir siklus hidup objek ke log | Dibuat pada create/update/tutup lowongan (`VacancyController`) |
| D Encapsulation | Semua property Domain `private`/`protected` + getter/setter tervalidasi (email, skor 0–100) | `Applicant::setEmail`, `SelectionStage::setScore` |
| E Inheritance | `app/Domain/Selection/SelectionStage.php` (abstract) → `AdministrativeTest`, `TechnicalInterview`, `InterviewStage` | Ketiganya dipakai `SelectionService` |
| F Polymorphism | `evaluate()` dioverride berbeda di tiap child; `SelectionManager::evaluateAll()` memanggilnya lewat tipe parent | `SelectionService::evaluateAllStages()` |
| G Abstraction | `SelectionStage`: protected `$applicantId/$score/$status`, abstract `evaluate()`, `getScore()/getStatus()`; tidak bisa diinstansiasi (dibuktikan reflection test) | Basis semua tahap |
| H Interface | `app/Interfaces/ScorableInterface.php` (`calculateScore()`, `getGrade()`) | Diimplementasikan `SelectionStage` & `FinalScoreCalculator` |
| I Trait, Static, Final | `app/Traits/ActivityLogger.php`; `FinalScoreCalculator::calculate()` + `App\Support\ScoreFormatter` (static); `FinalScoreCalculator` adalah **final class** + `final` method `passThreshold()` | Trait di controller/service; static di kalkulasi & laporan |
| J Exception | `app/Exceptions/{ApplicantNotFoundException,InvalidSelectionScoreException,VacancyClosedException}.php` + try-catch | Lamaran, penilaian, penutupan lowongan, hasil akhir |
| K Relasi DB | 11 migration, 9 model, FK cascade | User–ApplicantProfile (1-1), Company–JobVacancy (1-N), JobVacancy–Application (1-N), Application–SelectionResult/AdministrativeTest/TechnicalTest/Interview (1-1), Cv, ActivityLog |
| L MVC Laravel | Model / Blade View / Controller tipis / Service (`RecruitmentService`, `SelectionService`, `ReportService`) / Domain / Interfaces / Traits / Exceptions / Middleware role | Logika bisnis di Service, bukan controller |

## Struktur Folder

```
app/
  Domain/{Applicant,Recruitment,Selection,Report}/   Interfaces/ScorableInterface.php
  Services/{RecruitmentService,SelectionService,ReportService}.php
  Traits/ActivityLogger.php   Exceptions/ (3 custom)   Support/ScoreFormatter.php
  Models/ (9 model)           Http/{Controllers,Middleware/RoleMiddleware.php}
resources/views/{layouts,homepage,auth,admin,company,applicant,vacancies,selections,interviews,reports}/
database/{migrations,seeders/DatabaseSeeder.php,factories/}
tests/{Unit/PboSelectionTest.php, Feature/{JobnexFlowTest.php,ExampleTest.php}}
config/jobnex.php            (bobot 20/40/40 + threshold 60)
```

## Pengujian

```powershell
php artisan test     # 21 passed (74 assertions): unit PBO (abstraction, polymorphism,
                     #  final/static, encapsulation, exception, interface) + feature
                     #  (auth, role authorization, CRUD lowongan, lamar, upload CV,
                     #  alur seleksi penuh, validasi nilai, laporan PDF)
```
Pengujian memakai SQLite in-memory (`phpunit.xml`); aplikasi runtime memakai MySQL.

## Rencana Commit GitHub Bertahap (belum dieksekusi — menunggu izin)

Repo lokal sudah di-`git init`. Commit bertahap yang disarankan:

1. `chore: scaffold Laravel 11 + konfigurasi database XAMPP`
2. `feat(db): migration, model, factory & seeder 9 tabel`
3. `feat(pbo-a): domain classes Applicant, Recruitment, VacancyManager`
4. `feat(pbo-gh): SelectionStage abstract + AdministrativeTest & TechnicalInterview (inheritance/polymorphism)`
5. `feat(pbo-i): FinalScoreCalculator final + static helper + ScorableInterface`
6. `feat(pbo-cj): RecruitmentService constructor/destructor, ActivityLogger trait, custom exceptions`
7. `feat(auth): login/register/logout + role middleware + dashboard 3 role`
8. `feat(vacancy): CRUD lowongan + pencarian/filter/pagination`
9. `feat(application): lamar, upload CV PDF, data pelamar`
10. `feat(selection): administrasi, tes teknis, wawancara, hasil akhir berbobot`
11. `feat(report): laporan + cetak PDF Dompdf`
12. `test: unit PBO & feature flow` → `docs: README + panduan demo`

Lalu: `git remote add origin <repo-github>` → push branch `main`.

## Panduan Demo (untuk presentasi)

1. Buka `/` → cari lowongan "Laravel" → detail → (sebagai tamu) klik Masuk.
2. Login `pelamar@jobnex.test` → Dashboard: lihat lamaran Budi yang sudah **accepted**, nilai akhir **88,96 (A)**. Coba lamar lowongan UI/UX dari lamaran yang ada (sudah ada) — muncul pesan sudah melamar.
3. Logout → login `hrd@jobnex.test` → Dashboard HRD → Data Pelamar → buka pelamar Siti → **1. Seleksi Administrasi** (centang semua = 100) → kembali → **2. Tes Teknis** (80/80) → **3. Wawancara** (isi jadwal) → **Hitung Hasil Akhir** → nilai tampil.
4. Masukkan nilai tes teknis 150 → ditolak validasi. Coba hitung hasil akhir sebelum tahap lengkap (pelamar baru) → pesan error yang jelas.
5. Laporan → filter → **Cetak/Unduh PDF**.
6. Login `admin@jobnex.test` → Kelola Pengguna/Perusahaan/Database CV.
7. Tunjukkan kode PBO: `SelectionStage` (abstract), dua child dengan `evaluate()` berbeda, `FinalScoreCalculator` (final), `RecruitmentService` (constructor/destructor), trait & custom exception. Jalankan `php artisan test`.
