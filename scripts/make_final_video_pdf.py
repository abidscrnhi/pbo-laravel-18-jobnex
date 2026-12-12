from pathlib import Path
from reportlab.lib.pagesizes import A4
from reportlab.lib.units import mm
from reportlab.lib import colors
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.platypus import SimpleDocTemplate, Paragraph, Table, TableStyle, PageBreak, Spacer

OUT = Path(r'D:\download\JOBNEX_Script_Presentasi_PBO_Lengkap.pdf')
s = getSampleStyleSheet()
s.add(ParagraphStyle(name='Small', parent=s['BodyText'], fontSize=7.5, leading=9.5))
s.add(ParagraphStyle(name='Body2', parent=s['BodyText'], fontSize=9.5, leading=13, spaceAfter=5))
s.add(ParagraphStyle(name='HBlue', parent=s['Heading2'], textColor=colors.HexColor('#17506e'), spaceBefore=11, spaceAfter=5))
s.add(ParagraphStyle(name='TitleBlue', parent=s['Title'], textColor=colors.HexColor('#17506e'), fontSize=20))
P = lambda x, st='Body2': Paragraph(str(x).replace('\n','<br/>'), s[st])
IDENT = 'ZAINAL ABIDIN BASRI | NIM 2025606601018 | KELAS A | SEMESTER 3'
story = [P('JOBNEX — SCRIPT VIDEO PRESENTASI PBO × LARAVEL','TitleBlue'), P(IDENT), P('Sistem Rekrutmen Karyawan | Durasi target: 20 menit')]
def H(x): story.append(P(x,'HBlue'))
def B(x): story.append(P(x))
def T(headers, rows, widths):
    data=[[P(x,'Small') for x in headers]]+[[P(x,'Small') for x in r] for r in rows]
    story.append(Table(data,colWidths=widths,repeatRows=1,style=[('GRID',(0,0),(-1,-1),.35,colors.HexColor('#b9e2fa')),('BACKGROUND',(0,0),(-1,0),colors.HexColor('#eaf6fe')),('VALIGN',(0,0),(-1,-1),'TOP')]))

H('Petunjuk penggunaan')
B('Buka PDF ini saat merekam. Baca bagian NARASI secara natural, lakukan AKSI DI LAYAR, lalu tunjukkan SOURCE CODE. Jika angka baris berubah setelah source diedit, gunakan [PERLU DICEK] dan cocokkan ulang di VS Code. Jangan mengklaim GitHub, screenshot, atau YouTube sudah selesai sebelum benar-benar tersedia.')
H('WAKTU 00:00–02:00 — Pembukaan dan identitas')
B('<b>NARASI:</b> “Assalamu’alaikum warahmatullahi wabarakatuh. Perkenalkan, nama saya Zainal Abidin Basri, NIM 2025606601018, kelas A, semester 3. Untuk memenuhi tugas besar Praktikum Pemrograman Berorientasi Objek, saya membuat JOBNEX, singkatan dari Job Recruitment Next Generation. JOBNEX adalah sistem rekrutmen karyawan berbasis Laravel yang menghubungkan pelamar dengan perusahaan, mulai dari melihat lowongan sampai hasil akhir seleksi.”')
B('<b>AKSI DI LAYAR:</b> Aktifkan kamera/Picture-in-Picture. Tampilkan homepage JOBNEX, lalu buka VS Code sebentar pada folder project.')
B('<b>SOURCE CODE:</b> README.md:1-16 untuk nama aplikasi, identitas, tagline, dan teknologi. [PERLU DICEK] Nomor baris README bila berubah.')
B('<b>PENJELASAN:</b> Project ini bukan hanya CRUD. Logika seleksi dibuat menggunakan custom class pada Domain, Service, Interface, Trait, dan Exception.')
B('<b>TRANSISI:</b> “Setelah identitas dan judul project, saya jelaskan masalah, tujuan, role, dan fitur utama JOBNEX.”')

H('WAKTU 02:00–04:00 — Latar belakang, tujuan, fitur')
B('<b>NARASI:</b> “Masalah yang ingin diselesaikan adalah proses rekrutmen yang sering tersebar pada banyak media. Perusahaan membutuhkan tempat untuk mempublikasikan lowongan, melihat pelamar, menilai beberapa tahap seleksi, dan menghasilkan keputusan. Pelamar membutuhkan tempat untuk mencari pekerjaan, mengirim CV, melamar, dan melihat status. JOBNEX menyediakan tiga role: Admin, HRD atau perusahaan, dan Pelamar.”')
B('<b>AKSI DI LAYAR:</b> Tunjukkan search lowongan, filter lokasi dan tipe, kartu lowongan, logo perusahaan, detail lowongan, serta bagian pemberi kerja.')
B('<b>SOURCE CODE:</b> routes/web.php; resources/views/homepage/index.blade.php; resources/views/vacancies/index.blade.php; resources/views/vacancies/show.blade.php.')
B('<b>PENJELASAN:</b> Tamu dapat melihat lowongan. Login diperlukan untuk aksi yang mengubah data seperti melamar, membuat lowongan, seleksi, dan laporan. Fitur pembeda adalah alur seleksi bertahap dengan bobot otomatis.')
B('<b>TRANSISI:</b> “Setelah melihat fungsi publik, saya masuk sebagai pelamar dan menjalankan alur dari sisi pengguna.”')

H('WAKTU 04:00–07:00 — Demonstrasi Pelamar, HRD, Admin')
T(['Role','Aksi layar','Yang dijelaskan'],[
('Pelamar','Login pelamar@jobnex.test / password; Dashboard; Profil; upload foto dan CV; Cari Lowongan; Detail; Lamar; Lamaran Saya.','Foto dan CV disimpan ke storage serta profil. Application menyimpan user, vacancy, cover letter, status, dan applied_at. Pelamar tidak boleh melamar lowongan yang sama dua kali.'),
('HRD','Logout; login hrd@jobnex.test / password; Lowongan Saya; Tambah Lowongan; pilih template; Data Pelamar & Seleksi.','Template mengisi judul, lokasi, tipe, deskripsi, persyaratan, gaji, kuota, deadline. HRD hanya mengelola lowongan perusahaannya.'),
('Admin','Logout; login admin@jobnex.test / password; Pengguna; Perusahaan; Semua Lowongan; Database CV; Laporan.','Admin melihat cakupan data lebih luas dan dapat membantu mengelola perusahaan/logo serta laporan PDF.')],[25*mm,75*mm,80*mm])
B('<b>SOURCE CODE:</b> AuthController.php:9-28; RoleMiddleware.php:6-14; ApplicationController.php:11-65; ProfileController.php:48-56; VacancyController.php; AdminController.php; resources/views/applicant, company, admin.')
B('<b>PENJELASAN DI BALIK LAYAR:</b> Browser mengirim request ke route. Middleware memeriksa login dan role. Controller memvalidasi input lalu memanggil Model atau Service. Eloquent menyimpan data ke database. Blade menampilkan response dan alert.')
B('<b>TRANSISI:</b> “Setelah semua role diperkenalkan, saya fokus pada proses inti rekrutmen dan perhitungan nilai.”')

H('WAKTU 07:00–11:00 — Proses rekrutmen dan rumus')
B('<b>NARASI:</b> “Alur rekrutmen JOBNEX adalah Melamar, Seleksi Administrasi, Tes Teknis, Wawancara, lalu Hasil Akhir. Pada administrasi, HRD memeriksa CV, pendidikan, dan persyaratan lain. Pada tes teknis, HRD mengisi nilai kemampuan teknis dan kompetensi. Pada wawancara, sistem menyimpan jadwal, lokasi atau link, pewawancara, nilai teknis, nilai kompetensi, nilai wawancara, dan catatan.”')
B('<b>RUMUS:</b> Nilai Akhir = Administrasi × 20% + Tes Teknis × 40% + Wawancara × 40%. Pelamar lulus jika nilai minimal 60. Contoh: administrasi 100, teknis 85,6, wawancara 86,8. Hasil = 100×0,20 + 85,6×0,40 + 86,8×0,40 = 88,96. Grade ditentukan oleh ScoreFormatter.')
B('<b>AKSI DI LAYAR:</b> Login HRD; buka pelamar; isi administrasi; isi tes teknis; isi wawancara; klik Hitung Hasil Akhir. Tunjukkan hasil, grade, dan status.')
B('<b>SOURCE CODE:</b> app/Services/SelectionService.php:8-72; app/Domain/Selection/FinalScoreCalculator.php:9-35; app/Support/ScoreFormatter.php:4-6; resources/views/selections; resources/views/interviews.')
B('<b>PENJELASAN:</b> Sistem tidak memfinalisasi hasil bila ada tahap yang belum dinilai. Nilai di luar 0–100 ditolak. Aturan ini melindungi integritas proses seleksi.')
B('<b>TRANSISI:</b> “Setelah proses bisnis terlihat, saya jelaskan tabel database dan arsitektur yang menjalankan proses tersebut.”')

H('WAKTU 11:00–13:00 — Database, Eloquent, MVC, Service Layer')
T(['Tabel','Fungsi dan relasi'],[
('users','Akun dan role. HasOne ApplicantProfile, HasMany Applications, dapat memiliki Company.'),('applicant_profiles','Data profil pelamar, foto, pendidikan, keahlian, pengalaman.'),('companies','Identitas perusahaan, logo, industri, lokasi. HasMany JobVacancies.'),('job_vacancies','Lowongan, deskripsi, syarat, gaji, deadline, kuota, status.'),('cvs','File CV milik user pelamar.'),('applications','Penghubung pelamar dan lowongan; memiliki status dan cover letter.'),('administrative_tests','Checklist dan nilai administrasi satu lamaran.'),('technical_tests','Nilai teknis dan kompetensi satu lamaran.'),('interviews','Jadwal, pewawancara, nilai, catatan satu lamaran.'),('selection_results','Nilai akhir, grade, result, notes.'),('activity_logs','Riwayat aktivitas rekrutmen.')],[45*mm,135*mm])
B('<b>NARASI:</b> “Route menentukan URL dan middleware. Controller menerima request, validasi, dan response. Service menyimpan logika bisnis. Domain class menerapkan PBO. Model Eloquent mengakses tabel dan relasi. Blade View menampilkan hasil. Karena logika dipisah, perubahan rumus tidak perlu mengubah seluruh tampilan.”')
B('<b>SOURCE CODE:</b> app/Models/Company.php:5-10; app/Models/Application.php:5-16; database/migrations; routes/web.php; app/Services/RecruitmentService.php; SelectionService.php; ReportService.php.')
B('<b>TRANSISI:</b> “Berikutnya saya bedah 14 konsep PBO dan menunjukkan penerapannya pada source code.”')

H('WAKTU 13:00–17:00 — Penjelasan 14 materi PBO')
T(['No / konsep','File dan baris','Narasi yang dibaca'],[
('1–2 Class & Object',r'app\\Domain\\Applicant\\Applicant.php:4-19; app\\Domain\\Recruitment\\Recruitment.php:4-8; app\\Domain\\Recruitment\\VacancyManager.php:5-16; app\\Domain\\Selection\\SelectionManager.php:4-18; app\\Domain\\Report\\RecruitmentReport.php:5-15','Saya membuat lebih dari lima class domain sendiri. Class merepresentasikan pelamar, rekrutmen, lowongan, seleksi, dan laporan. Object dipakai oleh controller atau service.'),
('3 Property & Method',r'app\\Domain\\Applicant\\Applicant.php:5-19; app\\Domain\\Selection\\SelectionStage.php:10-35','Property menyimpan state seperti email, CV, applicantId, score, status. Method seperti setter, getter, evaluate, dan calculateScore menjalankan perilaku bisnis.'),
('4 Constructor & Destructor',r'app\\Services\\RecruitmentService.php:15-28','Constructor menerima companyId sebagai state wajib dan mencari perusahaan. Destructor mencatat akhir lifecycle object ke activity log.'),
('5 Encapsulation',r'app\\Domain\\Applicant\\Applicant.php:5-19; app\\Domain\\Selection\\SelectionStage.php:10-35','Property private/protected tidak diubah sembarangan. Setter memeriksa email dan skor sehingga aturan bisnis berada di dalam class.'),
('6 Inheritance',r'app\\Domain\\Selection\\SelectionStage.php:9; app\\Domain\\Selection\\AdministrativeTest.php:4; app\\Domain\\Selection\\TechnicalInterview.php:4; app\\Domain\\Selection\\InterviewStage.php:4','SelectionStage menjadi parent. AdministrativeTest, TechnicalInterview, dan InterviewStage adalah child yang mewarisi state dan method.'),
('7 Polymorphism',r'app\\Domain\\Selection\\AdministrativeTest.php:12-24; app\\Domain\\Selection\\TechnicalInterview.php:11-19; app\\Domain\\Selection\\InterviewStage.php:9-15','Method evaluasi yang sama memiliki implementasi berbeda. Administrasi mengecek checklist, teknis menghitung kompetensi, wawancara menghitung perilaku wawancara.'),
('8 Abstraction',r'app\\Domain\\Selection\\SelectionStage.php:9-36','SelectionStage adalah abstract class. Ia hanya menjadi kerangka dan tidak boleh dibuat sebagai object langsung.'),
('9 Interface',r'app\\Interfaces\\ScorableInterface.php:4-7; app\\Domain\\Selection\\SelectionStage.php:9; app\\Domain\\Selection\\FinalScoreCalculator.php:9','Interface menjadi kontrak calculateScore dan getGrade. Class yang implements wajib memenuhi kontrak tersebut.'),
('10 Static, Final, Trait',r'app\\Domain\\Selection\\FinalScoreCalculator.php:9,24-35; app\\Support\\ScoreFormatter.php:4-6; app\\Traits\\ActivityLogger.php:6-17','ScoreFormatter static dapat dipanggil tanpa object. FinalScoreCalculator/final method membatasi pewarisan. ActivityLogger adalah trait reusable.'),
('11 Exception Handling',r'app\\Exceptions\\ApplicantNotFoundException.php:5-6; app\\Exceptions\\InvalidSelectionScoreException.php:5-6; app\\Exceptions\\VacancyClosedException.php:5-6; app\\Http\\Controllers\\SelectionController.php:18-42','Custom exception memberi error bisnis yang jelas. try-catch mengubah error menjadi pesan aplikasi, bukan error teknis mentah.'),
('12 Relasi Object/DB',r'app\\Models\\Company.php:9-10; app\\Models\\Application.php:10-15; database\\migrations\\*.php','Relasi object di domain terhubung ke hasMany, belongsTo, hasOne Eloquent dan foreign key.'),
('13 MVC/Service Layer',r'routes\\web.php; app\\Http\\Controllers\\; app\\Services\\; resources\\views\\','Route → Controller → Service/Domain → Model → View. Controller tipis; logika seleksi berada di service.'),
('14 Testing/Publikasi',r'tests\\Unit\\PboSelectionTest.php:1-55; tests\\Feature\\JobnexFlowTest.php:1-124; README.md','Unit test membuktikan PBO; feature test membuktikan alur. Publikasi membutuhkan README, GitHub bertahap, screenshot, dan video.')],[28*mm,70*mm,82*mm])
B('<b>TRANSISI:</b> “Setelah source code dijelaskan, saya membuktikan bahwa fitur dan konsep tersebut diuji.”')

H('WAKTU 17:00–19:00 — Testing dan hasil pengujian')
B('<b>NARASI:</b> “Testing menggunakan PHPUnit. PboSelectionTest menguji abstract class, polymorphism, inheritance interview, final score, custom exception, encapsulation, vacancy closed exception, static formatter, dan interface. JobnexFlowTest menguji homepage, register, dashboard, role authorization, login salah, CRUD lowongan, lamaran, upload CV, alur seleksi, validasi nilai, finalisasi, halaman admin, dan laporan PDF.”')
B('<b>AKSI DI LAYAR:</b> Buka terminal pada folder project, ketik <b>php artisan test</b>. Tunjukkan hasil PASS. Hasil terakhir yang terverifikasi: 24 tests passed dan 98 assertions. [PERLU DICEK] Jika source berubah setelah PDF dibuat, jalankan ulang dan baca angka terbaru.')
B('<b>SOURCE CODE:</b> tests/Unit/PboSelectionTest.php:1-55; tests/Feature/JobnexFlowTest.php:1-124; phpunit.xml.')
B('<b>PENJELASAN:</b> Unit test fokus pada object dan aturan PBO. Feature test fokus pada request lengkap dari pengguna sampai database dan response.')
B('<b>TRANSISI:</b> “Setelah test, saya jelaskan fitur pembeda, status GitHub, dan kesimpulan.”')

H('WAKTU 19:00–20:00 — Fitur unik, GitHub, penutup')
B('<b>NARASI:</b> “Fitur pembeda JOBNEX adalah seleksi bertahap yang terintegrasi dengan kalkulasi nilai akhir otomatis. Pelamar tidak hanya mengirim lamaran; ia dapat memantau status administrasi, teknis, wawancara, dan hasil. Perusahaan memiliki dashboard untuk mengelola seluruh proses.”')
B('<b>AKSI DI LAYAR:</b> Tunjukkan README, repository GitHub, dan git log. [PERLU DICEK] Pastikan URL repository benar dan commit bertahap nyata.')
B('<b>SOURCE CODE/GITHUB:</b> README.md; gunakan <b>git log --oneline --graph --all</b>, <b>git remote -v</b>, dan <b>git status</b>.')
B('<b>NARASI PENUTUP:</b> “Kesimpulannya, JOBNEX memenuhi kebutuhan sistem rekrutmen dengan autentikasi, role Admin, HRD, Pelamar, dashboard, CRUD, database relasional, validasi, pencarian, laporan, UI responsive, dan fitur seleksi berbobot. Penerapan PBO dilakukan dengan custom class, property, method, constructor, destructor, encapsulation, inheritance, polymorphism, abstraction, interface, static, final, trait, exception, service layer, testing, dan publikasi. Terima kasih. Wassalamu’alaikum warahmatullahi wabarakatuh.”')

story.append(PageBreak())
H('20 pertanyaan dosen dan jawaban natural')
questions=[('Mengapa memilih tema ini?','Karena proses rekrutmen memiliki alur bisnis jelas dan cocok untuk menunjukkan object, inheritance, scoring, exception, dan relasi database.'),('Apa fitur uniknya?','Seleksi bertahap administrasi, teknis, wawancara, lalu hasil berbobot otomatis.'),('Mengapa tidak hanya memakai Model?','Model fokus database. Domain class dan service memisahkan aturan bisnis agar lebih mudah diuji dan dikembangkan.'),('Apa fungsi abstract SelectionStage?','Menjadi kerangka umum semua tahap seleksi tanpa mengizinkan object parent dibuat langsung.'),('Mengapa interface diperlukan?','Agar semua object yang dapat dinilai memiliki kontrak method yang sama.'),('Apa contoh polymorphism?','Method evaluasi pada administrasi, teknis, dan wawancara memiliki nama/kontrak serupa tetapi kalkulasinya berbeda.'),('Di mana encapsulation?','Property private/protected dan setter pada Applicant serta SelectionStage.'),('Mengapa ada custom exception?','Agar pelanggaran aturan bisnis seperti nilai 150 atau lowongan tertutup punya pesan khusus.'),('Apa beda validation dan exception?','Validation memeriksa input request; exception menangani aturan bisnis saat proses berjalan.'),('Apa fungsi service?','Memusatkan proses bisnis agar controller tidak terlalu tebal.'),('Apa relasi utama?','Company hasMany JobVacancies, JobVacancy hasMany Applications, Application memiliki tahap seleksi.'),('Mengapa ada tiga role?','Kebutuhan akses berbeda: admin mengelola sistem, HRD merekrut, pelamar mendaftar.'),('Apa rumus akhir?','Administrasi 20%, teknis 40%, wawancara 40%, lulus minimal 60.'),('Bagaimana mencegah lamaran ganda?','Sistem memeriksa application user dan vacancy sebelum membuat lamaran baru.'),('Bagaimana keamanan role?','Middleware RoleMiddleware memeriksa role sebelum route dijalankan.'),('Bagaimana upload CV divalidasi?','Hanya PDF dan ukuran maksimal sesuai aturan aplikasi.'),('Apa isi laporan?','Rekap hasil seleksi dengan filter status, lowongan, tanggal, dan PDF.'),('Bagaimana testing dilakukan?','Unit test untuk PBO dan feature test untuk alur aplikasi.'),('Apa yang ada di GitHub?','Source code, README, riwayat commit, dokumentasi, screenshot, dan link video.'),('Apa yang dilakukan jika live challenge?','Saya pahami kebutuhan, ubah class/service terkait, buat atau update test, jalankan test, commit, lalu push.')]
T(['No','Pertanyaan','Jawaban'],[(str(i+1),q,a) for i,(q,a) in enumerate(questions)],[10*mm,58*mm,92*mm])

H('5 simulasi Live Challenge')
T(['Challenge','Yang diketik/dibuka','Jawaban dan bukti'],[('Tambah PsychologicalTest','Buat child SelectionStage; override evaluate; daftar di SelectionService; test.','Jelaskan inheritance/polymorphism; php artisan test; commit/push.'),('Ubah bobot','Edit config/jobnex.php; cek total bobot 100%; update test.','Jelaskan single source of truth; test nilai akhir.'),('Exception baru','Buat app/Exceptions/InterviewNotScheduledException.php; throw/catch.','Uji wawancara tanpa jadwal; alert tampil.'),('Pindah logika','Pindahkan kalkulasi dari controller ke SelectionService.','Controller tipis; feature test tetap PASS.'),('Relasi baru','Migration, model relation, migrate, gunakan Eloquent, test.','Tunjukkan FK dan hasil query.')],[42*mm,70*mm,48*mm])
B('Perintah setelah challenge: <b>php artisan optimize:clear</b>; <b>php artisan test</b>; <b>git diff</b>; <b>git add .</b>; <b>git commit -m "fix: implement live challenge requirement"</b>; <b>git push origin main</b>.')

H('Checklist sebelum dikumpulkan')
B('Nyalakan XAMPP; cek .env; jalankan php artisan serve; php artisan migrate:status; php artisan test; uji tiga role; uji CRUD; uji upload CV/logo/foto; uji seleksi dan PDF; lengkapi README dengan identitas, teknologi, fitur, PBO, instalasi, database, screenshot, GitHub, dan YouTube; pastikan .env tidak diunggah; cek git status bersih; pastikan video 15–20 menit menampilkan wajah.')
story.append(PageBreak())
H('Pembagian pekerjaan: VS Code, Terminal, Browser, GitHub')
B('<b>Catatan penting:</b> kode PBO tidak diketik di terminal. Kode dibuka dan dijelaskan melalui VS Code. Terminal hanya digunakan untuk menjalankan Laravel, testing, migration, dan perintah Git. Repository, commit, dan push dilakukan oleh mahasiswa melalui akun GitHub sendiri. Saya tidak melakukan commit atau push otomatis.')
T(['Tempat','Yang dilakukan','Contoh'],[
('VS Code','Membuka dan menjelaskan source code; membuat README; menambahkan screenshot.','Explorer → app → Domain → Selection → SelectionStage.php; tekan Ctrl+G lalu nomor baris.'),
('Terminal VS Code','Menjalankan server, test, route, migration, cache, Git.','php artisan serve; php artisan test; git status.'),
('Browser website','Menguji login, role, lowongan, lamaran, seleksi, laporan.','http://127.0.0.1:8000'),
('Browser GitHub','Membuat repository, melihat commit, README, dan source code.','https://github.com'),
('XAMPP/phpMyAdmin','Menyalakan Apache/MySQL dan memeriksa database.','http://localhost/phpmyadmin')],[35*mm,95*mm,50*mm])
H('Cara menemukan baris kode PBO di VS Code')
B('Setelah ini buka folder project JOBNEX di VS Code. Setelah itu buka file pada tabel. Kemudian tekan Ctrl+G, masukkan nomor baris, dan tekan Enter. Jangan mengetik kode tersebut di terminal; cukup buka dan jelaskan kepada dosen.')
T(['Materi','Folder → file','Baris aktual','Yang dijelaskan'],[
('Class/Object','app/Domain/Applicant/Applicant.php','4–19','Applicant adalah object domain pelamar.'),('Class/Object','app/Domain/Recruitment/Recruitment.php','4–8','Recruitment mewakili proses lowongan.'),('Class/Object','app/Domain/Recruitment/VacancyManager.php','5–16','Mengelola kumpulan Recruitment.'),('Class/Object','app/Domain/Selection/SelectionManager.php','4–18','Mengelola tahap seleksi.'),('Class/Object','app/Domain/Report/RecruitmentReport.php','5–15','Merepresentasikan laporan.'),('Property/Method','Applicant.php; SelectionStage.php','Applicant 5–19; SelectionStage 10–35','Property menyimpan state; method menjalankan perilaku.'),('Constructor/Destructor','app/Services/RecruitmentService.php','15–28','Constructor menerima companyId; destructor mencatat lifecycle.'),('Encapsulation','Applicant.php; SelectionStage.php','Applicant 5–19; SelectionStage 10–35','private/protected dan setter validasi.'),('Inheritance','app/Domain/Selection/SelectionStage.php','9','Parent abstract.'),('Inheritance','AdministrativeTest.php; TechnicalInterview.php; InterviewStage.php','4; 4; 4','Child menggunakan extends.'),('Polymorphism','AdministrativeTest.php; TechnicalInterview.php; InterviewStage.php','12–24; 11–19; 9–15','Evaluasi berbeda tiap child.'),('Abstraction','SelectionStage.php','9–36','Tidak dapat diinstansiasi langsung.'),('Interface','app/Interfaces/ScorableInterface.php','4–7','Kontrak calculateScore/getGrade.'),('Static/Final/Trait','FinalScoreCalculator.php; ScoreFormatter.php; ActivityLogger.php','9,24–35; 4–6; 6–17','Static, final, reusable trait.'),('Exception','app/Exceptions/*.php; SelectionController.php','Exception 5–6; Controller 18–42','Custom error dan try-catch.'),('Service','app/Services/SelectionService.php','8–72','Logika seleksi terpusat.'),('Testing','tests/Unit/PboSelectionTest.php; tests/Feature/JobnexFlowTest.php','1–55; 1–124','Bukti konsep dan alur fitur.')],[27*mm,72*mm,35*mm,46*mm])
H('Yang diketik di Terminal VS Code')
B('Buka VS Code → Terminal → New Terminal. Pastikan lokasi terminal adalah D:\\xampp\\htdocs\\jobnex. Ketik perintah berikut satu per satu:')
T(['Perintah','Kapan digunakan','Hasil'],[
('cd D:\\xampp\\htdocs\\jobnex','Sebelum semua perintah project','Masuk folder JOBNEX.'),('php artisan serve','Menjalankan website','URL 127.0.0.1:8000.'),('php artisan test','Menguji aplikasi','Test PASS.'),('php artisan route:list','Melihat route/middleware','Daftar route.'),('php artisan migrate:status','Memeriksa migration','Status Ran.'),('php artisan optimize:clear','Setelah edit config/view/route','Cache bersih.'),('git status','Sebelum commit','Daftar perubahan.'),('git diff','Memeriksa isi perubahan','Diff dapat dijelaskan.')],[65*mm,70*mm,45*mm])
H('Yang dilakukan melalui browser GitHub')
B('Setelah ini buka https://github.com. Setelah itu login. Klik New Repository. Isi nama pbo-laravel-01-jobnex atau nomor sesuai pembagian dosen. Isi description JOBNEX - Sistem Informasi Rekrutmen Karyawan Berbasis Laravel. Pilih Public jika dosen mengizinkan. Jangan mencentang Add README bila README lokal sudah dibuat. Klik Create Repository.')
H('Upload project melalui Terminal — dilakukan oleh mahasiswa')
T(['Urutan','Ketik di Terminal VS Code','Keterangan'],[
('1','git init','Inisialisasi lokal.'),('2','git branch -M main','Branch utama.'),('3','git status','Pastikan .env, vendor, node_modules tidak ikut.'),('4','git add .','Masuk staging.'),('5','git commit -m "chore: initialize JOBNEX Laravel project"','Commit pertama.'),('6','git remote add origin https://github.com/USERNAME/pbo-laravel-01-jobnex.git','Ganti USERNAME.'),('7','git push -u origin main','Upload ke GitHub.')],[18*mm,110*mm,52*mm])
H('README.md — dibuat melalui VS Code, bukan terminal')
B('Klik kanan folder utama JOBNEX pada Explorer VS Code → New File → README.md. Isi nama/deskripsi, identitas, teknologi, fitur, pemetaan 14 PBO beserta file/baris, instalasi database, screenshot, link YouTube, dan link repository. Setelah disimpan, baru gunakan Terminal untuk git add, commit, dan push.')
H('Commit bertahap yang jujur')
B('Setelah pekerjaan nyata selesai, jalankan: git status → git diff → git add . → git commit -m "pesan" → git push origin main. Jangan membuat riwayat palsu untuk pekerjaan yang tidak dilakukan pada waktu tersebut. Jika project sudah banyak selesai, gunakan commit lanjutan yang benar-benar menggambarkan perubahan baru.')
T(['Progres','Pesan commit','Bukti sebelum commit'],[
('Database','feat(db): add migrations models seeders','Tabel, model, seeder, relasi.'),('Class/Object','feat(pbo): add custom domain classes','Minimal lima class.'),('Encapsulation','feat(pbo): implement encapsulation','private/protected, getter/setter.'),('Inheritance','feat(pbo): implement inheritance polymorphism','Parent, child, override.'),('Interface','feat(pbo): add ScorableInterface','implements dan method.'),('Exception','feat(pbo): add custom exceptions','throw/catch.'),('Service','refactor: implement service layer','Selection/Recruitment/Report service.'),('Testing','test: add unit and feature tests','php artisan test PASS.'),('Dokumentasi','docs: complete project README','Screenshot, identitas, link.')],[35*mm,85*mm,60*mm])
H('Cara mengecek hasil GitHub')
B('Ketik git log --oneline untuk melihat commit. Ketik git status untuk melihat perubahan lokal. Jika muncul “nothing to commit, working tree clean”, berarti tidak ada perubahan yang belum di-commit. Buka halaman repository GitHub untuk memastikan source code dan README tampil. Saya tidak menjalankan git commit atau git push tanpa perintah dan akses dari mahasiswa.')
story.append(PageBreak())
H('PANDUAN GITHUB LENGKAP — DARI NOL SAMPAI BERHASIL')
B('<b>Penting:</b> Bab ini bukan narasi teori. Ikuti langkahnya satu per satu. Repository dibuat melalui browser GitHub. Project di-upload melalui Terminal VS Code. README dan screenshot dibuat melalui VS Code. Saya tidak menjalankan commit atau push otomatis.')
H('A. Membuat repository melalui browser GitHub')
T(['Langkah','Yang dilakukan','Hasil yang harus terlihat'],[
('1','Buka https://github.com melalui browser.','Halaman GitHub terbuka.'),
('2','Klik Sign in/Login, masukkan akun GitHub, lalu selesaikan verifikasi bila diminta.','Username GitHub terlihat di halaman.'),
('3','Klik tombol + di kanan atas, lalu pilih New repository.','Form Create a new repository terbuka.'),
('4','Isi Repository name: pbo-laravel-01-jobnex. Ganti angka 01 sesuai nomor dari dosen.','Nama repository sesuai project.'),
('5','Isi Description: JOBNEX - Sistem Informasi Rekrutmen Karyawan Berbasis Laravel.','Deskripsi tersimpan.'),
('6','Pilih Public hanya jika diizinkan dosen. Jika tidak, pilih Private.','Visibility sesuai instruksi dosen.'),
('7','Jangan centang Add a README file karena README lokal akan dibuat di VS Code. Jangan menambahkan license atau .gitignore baru jika belum diperlukan.','Repository kosong siap menerima project lokal.'),
('8','Klik Create repository.','Halaman repository baru terbuka dan menampilkan URL seperti https://github.com/USERNAME/pbo-laravel-01-jobnex.git.'),
('9','Salin URL repository tersebut. Ganti USERNAME pada contoh perintah dengan username GitHub sendiri.','URL siap dipakai pada git remote add origin.')],[20*mm,105*mm,55*mm])
H('B. Membuka project dan Terminal VS Code')
B('1. Buka VS Code. 2. Pilih File → Open Folder. 3. Pilih D:\\xampp\\htdocs\\jobnex. 4. Pilih menu Terminal → New Terminal. 5. Semua perintah Git berikut diketik di terminal VS Code, bukan di browser dan bukan di file PHP.')
T(['Urutan','Ketik persis di Terminal VS Code','Makna dan hasil'],[
('1','cd D:\\xampp\\htdocs\\jobnex','Masuk ke root project JOBNEX. Jika terminal sudah berada di folder ini, tidak perlu diulang.'),
('2','git init','Membuat repository Git lokal. Muncul pesan Initialized empty Git repository atau repository sudah ada.'),
('3','git branch -M main','Mengubah nama branch utama menjadi main.'),
('4','git status','Memeriksa file yang akan masuk commit. Baca hasilnya sebelum lanjut.'),
('5','git check-ignore -v .env vendor node_modules','Memastikan file rahasia/dependency diabaikan oleh .gitignore. Jika .env tidak terdeteksi, jangan upload; periksa .gitignore dahulu.'),
('6','git add .','Memasukkan file project ke staging.'),
('7','git status','Pastikan .env, vendor/, node_modules/, password, API key tidak berada pada Changes to be committed.'),
('8','git commit -m "chore: initialize JOBNEX Laravel project"','Membuat commit awal lokal. Muncul commit hash.'),
('9','git remote add origin https://github.com/USERNAME/pbo-laravel-01-jobnex.git','Menghubungkan repository lokal ke GitHub. Ganti USERNAME.'),
('10','git remote -v','Memastikan URL origin benar untuk fetch dan push.'),
('11','git push -u origin main','Mengirim branch main ke GitHub. Jika diminta login, selesaikan login browser/token GitHub.'),
('12','git status','Cek akhir. Setelah berhasil biasanya muncul Your branch is up to date with origin/main.')],[20*mm,105*mm,55*mm])
H('C. Jika git remote sudah ada')
B('Jika muncul error remote origin already exists, jangan menjalankan git remote add origin lagi. Ketik <b>git remote -v</b>. Jika URL salah, ketik <b>git remote set-url origin https://github.com/USERNAME/pbo-laravel-01-jobnex.git</b>, lalu ulangi <b>git push -u origin main</b>.')
H('D. Membuat README.md melalui VS Code — bukan Terminal')
B('1. Pada Explorer VS Code, klik kanan folder root JOBNEX. 2. Pilih New File. 3. Ketik README.md. 4. Tekan Enter. 5. Isi README dengan judul JOBNEX, deskripsi, identitas mahasiswa, teknologi aktual, fitur, tabel 14 PBO dengan path lengkap dan nomor baris, instalasi, database, testing, screenshot, link GitHub, dan link YouTube. 6. Tekan Ctrl+S. 7. Baru kembali ke Terminal untuk upload README.')
T(['Isi README wajib','Contoh isi yang harus ditulis'],[
('Identitas','ZAINAL ABIDIN BASRI; NIM 2025606601018; Kelas A; Semester 3.'),
('Teknologi','PHP 8.2.12; Laravel 11.57.2; MySQL/MariaDB XAMPP; Bootstrap 5; Blade; Eloquent.'),
('Fitur','Login/logout; Admin, HRD, Pelamar; dashboard; lowongan; pelamar; CV/foto; lamaran; seleksi; wawancara; hasil; filter; laporan PDF.'),
('PBO','Path lengkap app\\Domain\\..., app\\Services\\..., app\\Interfaces\\..., app\\Traits\\..., app\\Exceptions\\..., tests\\... serta baris aktual.'),
('Instalasi','git clone, cd, composer install, copy .env.example .env, php artisan key:generate, migrate --seed, storage:link, serve, test.'),
('Link','Link repository GitHub dan link video YouTube setelah benar-benar tersedia. Jangan membiarkan placeholder.')],[45*mm,135*mm])
H('E. Menambahkan screenshot melalui VS Code/File Explorer')
B('Buat folder root project\\docs\\screenshots jika belum ada. Simpan screenshot nyata dengan nama dashboard-admin.png, dashboard-hrd.png, dashboard-pelamar.png, halaman-lowongan.png, dan laporan-seleksi.png. Di README tulis, misalnya: ![Dashboard Admin](docs/screenshots/dashboard-admin.png). Screenshot harus berasal dari website JOBNEX yang berjalan, bukan gambar contoh internet.')
H('F. Meng-upload README dan screenshot')
T(['Urutan','Ketik di Terminal VS Code','Hasil'],[
('1','git status','README dan docs/screenshots terlihat sebagai untracked/modified.'),
('2','git add README.md docs/screenshots','Hanya dokumentasi dan screenshot masuk staging.'),
('3','git status','Pastikan file yang dipilih benar.'),
('4','git commit -m "docs: complete project README and screenshots"','Commit dokumentasi dibuat.'),
('5','git push origin main','Dokumentasi dikirim ke GitHub.'),
('6','Refresh halaman GitHub','README dan folder screenshot terlihat.')],[20*mm,105*mm,55*mm])
H('G. Commit bertahap yang jujur')
B('Commit historis tidak boleh dibuat-buat. Jika project sudah selesai, mulai dari kondisi sekarang dan commit setiap perubahan nyata berikutnya. Setiap commit memakai pola: git status → git diff → git add . → git commit -m "pesan sesuai perubahan" → git push origin main.')
T(['Progres nyata','Perintah commit','Bukti sebelum commit'],[
('Database','git commit -m "feat: add database relationships"','Migration/model/relasi benar-benar berubah.'),
('Class/Object','git commit -m "feat: implement custom domain classes"','Domain class benar-benar dibuat/diubah.'),
('Encapsulation','git commit -m "feat: implement encapsulation"','private/protected/getter/setter berubah.'),
('Inheritance','git commit -m "feat: implement inheritance and polymorphism"','extends/override berubah.'),
('Interface','git commit -m "feat: add scorable interface"','Interface/implements berubah.'),
('Exception','git commit -m "feat: add custom exceptions"','Custom exception berubah.'),
('Service Layer','git commit -m "refactor: implement service layer"','Logika dipindahkan ke service.'),
('Testing','git commit -m "test: add unit and feature tests"','Test ditambah dan PASS.'),
('Dokumentasi','git commit -m "docs: complete project README"','README/screenshot/link berubah.')],[38*mm,85*mm,67*mm])
H('H. Mengecek apakah upload berhasil')
B('Di Terminal ketik <b>git log --oneline --graph --all</b> untuk melihat riwayat commit. Ketik <b>git branch -vv</b> untuk melihat branch terhubung origin/main. Ketik <b>git status</b>. Pesan “nothing to commit, working tree clean” berarti tidak ada perubahan lokal yang belum di-commit. Buka GitHub, refresh, klik tab Code, pastikan README, app, database, resources, routes, tests, dan commit terlihat.')
H('I. Error umum dan solusi')
T(['Pesan/error','Penyebab','Solusi'],[
('Author identity unknown','Nama/email Git belum diatur.','Ketik git config --global user.name "Nama Anda" lalu git config --global user.email "email-github@example.com"; ulangi commit.'),
('remote origin already exists','Remote sudah pernah dibuat.','Ketik git remote -v; jika salah, git remote set-url origin URL_REPOSITORY.'),
('src refspec main does not match','Belum ada commit atau branch bukan main.','Ketik git status; buat git add .; git commit; git branch -M main; ulangi push.'),
('rejected non-fast-forward','Repository GitHub sudah memiliki file/commit.','Jangan force push. Cek isi GitHub; gunakan git pull --rebase origin main setelah memastikan tidak ada konflik.'),
('git is not recognized','Git belum terpasang/Path belum aktif.','Pasang Git for Windows, tutup-buka VS Code, lalu cek git --version.'),
('.env ikut staged','File rahasia tidak di-ignore.','Hentikan upload; ketik git restore --staged .env; tambahkan .env ke .gitignore; cek git status.')],[42*mm,60*mm,88*mm])

story.append(PageBreak())
H('Pemetaan PBO — lokasi lengkap dari folder project JOBNEX')
B('Semua lokasi di bawah dimulai dari root project: D:\\xampp\\htdocs\\jobnex. Jadi, misalnya app\\Domain\\Applicant\\Applicant.php berarti buka Explorer VS Code → app → Domain → Applicant → Applicant.php. Nomor baris mengikuti source saat PDF dibuat; tekan Ctrl+G untuk menuju baris dan gunakan [PERLU DICEK] jika file sudah berubah.')
T(['No','Konsep','Path lengkap dari root project','Baris','Yang dicari/dijelaskan'],[
('1','Class & Object',r'app\\Domain\\Applicant\\Applicant.php', '4–19','class Applicant, property, constructor, setter/getter.'),
('1','Class & Object',r'app\\Domain\\Recruitment\\Recruitment.php', '4–8','class Recruitment sebagai proses rekrutmen.'),
('1','Class & Object',r'app\\Domain\\Recruitment\\VacancyManager.php', '5–16','class pengelola kumpulan lowongan.'),
('1','Class & Object',r'app\\Domain\\Selection\\SelectionManager.php', '4–18','class pengelola tahap seleksi.'),
('1','Class & Object',r'app\\Domain\\Report\\RecruitmentReport.php', '5–15','class laporan rekrutmen.'),
('2','Property & Method',r'app\\Domain\\Applicant\\Applicant.php', '5–19','property email/name/CV dan method setter/getter.'),
('2','Property & Method',r'app\\Domain\\Selection\\SelectionStage.php', '10–35','property stage/score dan method evaluasi.'),
('3','Constructor & Destructor',r'app\\Services\\RecruitmentService.php', '15–28','constructor menerima companyId; destructor lifecycle.'),
('4','Encapsulation',r'app\\Domain\\Applicant\\Applicant.php', '5–19','private property dan validasi setter.'),
('4','Encapsulation',r'app\\Domain\\Selection\\SelectionStage.php', '10–35','protected/private state serta aturan skor.'),
('5','Inheritance',r'app\\Domain\\Selection\\SelectionStage.php', '9','abstract parent.'),
('5','Inheritance',r'app\\Domain\\Selection\\AdministrativeTest.php', '4','extends SelectionStage.'),
('5','Inheritance',r'app\\Domain\\Selection\\TechnicalInterview.php', '4','extends SelectionStage.'),
('5','Inheritance',r'app\\Domain\\Selection\\InterviewStage.php', '4','extends SelectionStage.'),
('6','Polymorphism',r'app\\Domain\\Selection\\AdministrativeTest.php', '12–24','implementasi evaluasi administrasi.'),
('6','Polymorphism',r'app\\Domain\\Selection\\TechnicalInterview.php', '11–19','implementasi evaluasi teknis.'),
('6','Polymorphism',r'app\\Domain\\Selection\\InterviewStage.php', '9–15','implementasi evaluasi wawancara.'),
('7','Abstraction',r'app\\Domain\\Selection\\SelectionStage.php', '9–36','abstract class dan method wajib.'),
('8','Interface',r'app\\Interfaces\\ScorableInterface.php', '4–7','kontrak calculateScore/getGrade.'),
('8','Interface',r'app\\Domain\\Selection\\SelectionStage.php', '9','implements interface.'),
('9','Static/Final',r'app\\Domain\\Selection\\FinalScoreCalculator.php', '9, 24–35','final class/method, static kalkulasi/bobot.'),
('9','Static',r'app\\Support\\ScoreFormatter.php', '4–6','static format nilai/grade.'),
('9','Trait',r'app\\Traits\\ActivityLogger.php', '6–17','trait reusable untuk activity log.'),
('10','Exception',r'app\\Exceptions\\ApplicantNotFoundException.php', '5–6','exception pelamar tidak ditemukan.'),
('10','Exception',r'app\\Exceptions\\InvalidSelectionScoreException.php', '5–6','exception skor tidak valid.'),
('10','Exception',r'app\\Exceptions\\VacancyClosedException.php', '5–6','exception lowongan tertutup.'),
('10','try/catch',r'app\\Http\\Controllers\\SelectionController.php', '18–42','menangani exception dan menampilkan pesan.'),
('11','Relasi Object/DB',r'app\\Models\\Company.php', '9–10','hasMany/relasi perusahaan.'),
('11','Relasi Object/DB',r'app\\Models\\Application.php', '10–15','belongsTo/hasOne lamaran.'),
('11','Migration',r'database\\migrations\\*.php', '[PERLU DICEK]','foreign key dan struktur tabel.'),
('12','MVC/Service',r'routes\\web.php', '[PERLU DICEK]','URL dan middleware.'),
('12','MVC/Service',r'app\\Http\\Controllers\\', '[PERLU DICEK]','request, validasi, response.'),
('12','MVC/Service',r'app\\Services\\SelectionService.php', '8–72','logika seleksi terpusat.'),
('12','MVC/Service',r'app\\Services\\RecruitmentService.php', '15–28','logika recruitment service.'),
('12','View',r'resources\\views\\', '[PERLU DICEK]','tampilan Blade.'),
('13','Unit Testing',r'tests\\Unit\\PboSelectionTest.php', '1–55','uji konsep PBO.'),
('13','Feature Testing',r'tests\\Feature\\JobnexFlowTest.php', '1–124','uji alur website.'),
('14','Publikasi',r'README.md', '1–[PERLU DICEK]','identitas, instalasi, fitur, PBO, link.'),
('14','Publikasi',r'docs\\screenshots\\', '[PERLU DIBUAT]','folder screenshot jika belum ada.'),
('14','Publikasi','GitHub/YouTube','[PERLU DICEK]','repository dan video nyata.')],[12*mm,30*mm,75*mm,23*mm,40*mm])
H('Panduan GitHub lengkap — dilakukan sendiri langkah demi langkah')
B('Bagian ini dibagi jelas: langkah 1–2 dilakukan melalui browser/Terminal; README dibuat melalui VS Code; commit dan push diketik di Terminal VS Code. Saya tidak membuat repository, commit, atau push otomatis.')
T(['Tahap','Tempat','Langkah','Hasil yang harus terlihat'],[
('1. Buat repository','Browser','Buka https://github.com → Login → New Repository → Name: pbo-laravel-01-jobnex → Description: JOBNEX - Sistem Informasi Rekrutmen Karyawan Berbasis Laravel → pilih Public bila diizinkan → jangan centang Add README → Create Repository.','Halaman repository kosong terbuka; URL terlihat.'),
('2. Buka terminal','VS Code','Buka folder D:\\xampp\\htdocs\\jobnex → Terminal → New Terminal.','Prompt terminal berada di folder project.'),
('3. Inisialisasi','Terminal','Ketik satu per satu: cd D:\\xampp\\htdocs\\jobnex lalu git init lalu git branch -M main.','Repository lokal aktif dan branch main.'),
('4. Cek keamanan','Terminal','Ketik git status. Pastikan .env, vendor/, node_modules/, password, dan API key tidak staged. Jika .env muncul, jangan lanjut; cek .gitignore.','File rahasia tidak masuk upload.'),
('5. Commit awal','Terminal','Ketik git add . lalu git commit -m "chore: initialize JOBNEX Laravel project".','Muncul commit hash dan summary perubahan.'),
('6. Hubungkan','Terminal','Ketik git remote add origin https://github.com/USERNAME/pbo-laravel-01-jobnex.git. Ganti USERNAME dengan username GitHub.','git remote -v menampilkan URL benar.'),
('7. Upload','Terminal','Ketik git push -u origin main. Jika diminta login, selesaikan autentikasi GitHub.','Refresh GitHub; source code terlihat.'),
('8. README','VS Code','Explorer → klik kanan root project → New File → README.md → isi dokumentasi → Save. Ini bukan perintah terminal.','README tampil di VS Code dan GitHub setelah push.'),
('9. Screenshot','VS Code/File Explorer','Buat docs\\screenshots\\ jika belum ada; simpan dashboard-admin.png, dashboard-hrd.png, dashboard-pelamar.png, halaman-lowongan.png, laporan-seleksi.png.','File gambar berada pada path yang disebut.'),
('10. Update docs','Terminal','Ketik git status → git add README.md docs/screenshots → git commit -m "docs: complete project README and screenshots" → git push.','README dan screenshot muncul GitHub.')],[28*mm,25*mm,92*mm,45*mm])
H('Isi README.md yang harus dibuat di VS Code')
B('Tulis bagian berikut: JOBNEX dan deskripsi; identitas ZAINAL ABIDIN BASRI, NIM 2025606601018, Kelas A, Semester 3; teknologi aktual; fitur login/logout, tiga role, dashboard, lowongan, pelamar, foto/CV, lamaran, seleksi, wawancara, hasil, search/filter, PDF; tabel implementasi 14 PBO dengan path lengkap dan baris; instalasi; database jobnex; screenshot; link YouTube; link GitHub. Jangan biarkan placeholder [Versi PHP], [Tambahkan link], atau Semester 3 tertulis sebagai 33.')
H('Instalasi ulang dari GitHub — perintah dan maknanya')
T(['Urutan','Ketik di Terminal','Makna / langkah berikutnya'],[
('1','git clone https://github.com/USERNAME/pbo-laravel-01-jobnex.git','Download project; ganti USERNAME.'),('2','cd pbo-laravel-01-jobnex','Masuk folder hasil clone.'),('3','composer install','Pasang dependency PHP.'),('4','copy .env.example .env','Buat konfigurasi lokal Windows.'),('5','php artisan key:generate','Buat APP_KEY.'),('6','Buat database jobnex di phpMyAdmin','Database harus aktif di MySQL XAMPP.'),('7','Edit .env','Isi DB_DATABASE=jobnex, DB_USERNAME, DB_PASSWORD sesuai XAMPP.'),('8','php artisan migrate --seed','Buat tabel dan data awal.'),('9','php artisan storage:link','Aktifkan akses file upload.'),('10','php artisan serve','Buka URL yang ditampilkan.'),('11','php artisan test','Pastikan test PASS.')],[35*mm,80*mm,75*mm])
H('Commit bertahap tanpa memalsukan riwayat')
B('Dosen dapat melihat riwayat nyata. Jika project sudah selesai dan belum pernah di-commit bertahap, jangan membuat commit seolah-olah berasal dari masa lalu. Mulai dari kondisi sekarang: dokumentasikan progres nyata, lalu commit setiap perubahan berikutnya. Pola aman setiap kali ada perubahan: git status → git diff → git add . → git commit -m "pesan sesuai perubahan" → git push origin main.')
T(['Progres nyata','Perintah commit contoh','Sebelum commit harus ada'],[
('Database','git commit -m "feat: add database relationships"','Migration/model/relasi baru.'),('PBO class','git commit -m "feat: implement custom domain classes"','Class baru atau perubahan nyata.'),('Encapsulation','git commit -m "feat: implement encapsulation"','private/protected/setter baru.'),('Inheritance','git commit -m "feat: implement inheritance and polymorphism"','extends/override baru.'),('Interface','git commit -m "feat: add scorable interface"','Interface/implements baru.'),('Exception','git commit -m "feat: add custom exceptions"','Exception baru.'),('Service','git commit -m "refactor: implement service layer"','Logika dipindah ke service.'),('Testing','git commit -m "test: add unit and feature tests"','Test baru dan hasil PASS.'),('Dokumentasi','git commit -m "docs: complete project README"','README/screenshot/link baru.')],[35*mm,85*mm,70*mm])
H('Cek hasil akhir')
B('Ketik git log --oneline untuk melihat commit. Ketik git status untuk melihat perubahan. Jika tampil “nothing to commit, working tree clean”, tidak ada perubahan lokal yang belum di-commit. Refresh repository GitHub. Pastikan source, README, screenshot, branch main, dan commit terlihat. Jangan upload .env, vendor/, node_modules/, password, atau API key.')
SimpleDocTemplate(str(OUT), pagesize=A4, rightMargin=14*mm, leftMargin=14*mm, topMargin=14*mm, bottomMargin=14*mm).build(story)
print(OUT)
