<?php
namespace Database\Seeders;
use App\Models\{User,ApplicantProfile,Company,JobVacancy,Application,AdministrativeTest,TechnicalTest,Interview,SelectionResult,Cv};
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        $admin = User::create(['name'=>'Administrator JOBNEX','email'=>'admin@jobnex.test','password'=>Hash::make('password'),'role'=>'admin']);
        $hrd = User::create(['name'=>'HRD TechNova','email'=>'hrd@jobnex.test','password'=>Hash::make('password'),'role'=>'hrd']);
        $pelamar = User::create(['name'=>'Budi Santoso','email'=>'pelamar@jobnex.test','password'=>Hash::make('password'),'role'=>'pelamar']);
        $pelamar2 = User::create(['name'=>'Siti Rahma','email'=>'siti@jobnex.test','password'=>Hash::make('password'),'role'=>'pelamar']);
        $pdf = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 612 792]>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF";
        Storage::disk('public')->put('cvs/'.$pelamar->id.'/cv-budi-santoso.pdf', $pdf);
        Cv::create(['user_id'=>$pelamar->id,'file_name'=>'cv-budi-santoso.pdf','file_path'=>'cvs/'.$pelamar->id.'/cv-budi-santoso.pdf','file_size'=>strlen($pdf)]);
        ApplicantProfile::create(['user_id'=>$pelamar->id,'phone'=>'081200000001','address'=>'Jakarta','education'=>'S1 Teknik Informatika','skills'=>'PHP, Laravel, MySQL, JavaScript','experience_years'=>2,'summary'=>'Backend developer Laravel berpengalaman.']);
        ApplicantProfile::create(['user_id'=>$pelamar2->id,'phone'=>'081200000002','address'=>'Bandung','education'=>'S1 Sistem Informasi','skills'=>'UI/UX, Figma, HTML, CSS','experience_years'=>1,'summary'=>'Desainer UI/UX dan front-end.']);
        $company = Company::create(['user_id'=>$hrd->id,'name'=>'TechNova Indonesia','description'=>'Perusahaan teknologi yang membangun produk digital untuk UMKM di Indonesia.','industry'=>'Teknologi Informasi','location'=>'Jakarta','email'=>'hr@technova.test','phone'=>'021-555001','website'=>'https://technova.example']);
        $company2 = Company::create(['name'=>'DataBumi Solusi','description'=>'Konsultan data & cloud.','industry'=>'Konsultasi IT','location'=>'Surabaya','email'=>'hr@databumi.test']);
        $v1 = JobVacancy::create(['company_id'=>$company->id,'title'=>'Backend Developer Laravel','description'=>'Membangun dan memelihara API serta aplikasi web Laravel dengan arsitektur OOP yang bersih. Bekerja dalam tim agile bersama frontend dan QA.','requirements'=>"• S1 Teknik Informatika / Sistem Informasi\n• Pengalaman Laravel & MySQL\n• Memahami OOP, REST API, Git\n• CV PDF terbaru",'location'=>'Jakarta','job_type'=>'Full-time','salary_min'=>6000000,'salary_max'=>10000000,'deadline'=>now()->addDays(30),'status'=>'open','quota'=>2]);
        $v2 = JobVacancy::create(['company_id'=>$company->id,'title'=>'UI/UX Designer','description'=>'Merancang pengalaman pengguna untuk aplikasi mobile dan web, dari riset sampai prototipe Figma.','requirements'=>"• Portfolio UI/UX\n• Menguasai Figma\n• Memahami design system",'location'=>'Remote','job_type'=>'Remote','salary_min'=>5000000,'salary_max'=>8000000,'deadline'=>now()->addDays(21),'status'=>'open','quota'=>1]);
        JobVacancy::create(['company_id'=>$company2->id,'title'=>'Data Analyst Intern','description'=>'Membantu tim data membersihkan dan memvisualisasikan data bisnis.','requirements'=>"• SQL dasar\n• Excel / spreadsheet\n• Minat pada data",'location'=>'Surabaya','job_type'=>'Magang','salary_min'=>2000000,'salary_max'=>3000000,'deadline'=>now()->addDays(14),'status'=>'open','quota'=>3]);
        $app = Application::create(['user_id'=>$pelamar->id,'job_vacancy_id'=>$v1->id,'cover_letter'=>'Saya Budi Santoso, backend developer dengan pengalaman Laravel 2 tahun dan tertarik bergabung di TechNova.','status'=>'accepted','applied_at'=>now()->subDays(5)]);
        AdministrativeTest::create(['application_id'=>$app->id,'cv_complete'=>true,'education_verified'=>true,'meets_requirements'=>true,'score'=>100,'status'=>'passed','evaluated_by'=>$hrd->id]);
        TechnicalTest::create(['application_id'=>$app->id,'technical_score'=>88,'competency_score'=>82,'score'=>85.6,'status'=>'passed','evaluated_by'=>$hrd->id]);
        Interview::create(['application_id'=>$app->id,'schedule'=>now()->subDays(1),'location'=>'Kantor TechNova, Jakarta','interviewer'=>'HRD TechNova','technical_score'=>85,'competency_score'=>80,'interview_score'=>90,'score'=>86.8,'status'=>'passed','evaluated_by'=>$hrd->id]);
        // Nilai akhir: 100*0.2 + 85.6*0.4 + 86.8*0.4 = 88.96
        SelectionResult::create(['application_id'=>$app->id,'admin_score'=>100,'technical_score'=>85.6,'interview_score'=>86.8,'final_score'=>88.96,'grade'=>'A','result'=>'passed','notes'=>'Selamat, Anda lolos seleksi.']);
        Application::create(['user_id'=>$pelamar2->id,'job_vacancy_id'=>$v2->id,'cover_letter'=>'Saya tertarik pada posisi UI/UX Designer.','status'=>'applied','applied_at'=>now()->subDays(1)]);
        Application::create(['user_id'=>$pelamar->id,'job_vacancy_id'=>$v2->id,'cover_letter'=>'Lamaran kedua Budi.','status'=>'applied','applied_at'=>now()]);
    }
}
