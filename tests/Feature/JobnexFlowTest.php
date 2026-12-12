<?php
namespace Tests\Feature;
use App\Models\{User,Company,JobVacancy,Application,ApplicantProfile};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{Hash,Storage};
use Tests\TestCase;
class JobnexFlowTest extends TestCase {
    use RefreshDatabase;
    private function hrdWithCompany(): array {
        $hrd = User::factory()->hrd()->create(['password'=>Hash::make('password')]);
        $company = Company::create(['user_id'=>$hrd->id,'name'=>'TestCo','email'=>'hr@test.id']);
        return [$hrd,$company];
    }
    public function test_guest_can_view_home_and_vacancies(): void {
        JobVacancy::factory()->create(['title'=>'Laravel Dev']);
        $this->get('/')->assertOk()->assertSee('JOBNEX');
        $this->get('/lowongan')->assertOk()->assertSee('Laravel Dev');
        $this->get('/lowongan?search=Laravel')->assertOk();
    }
    public function test_register_pelamar_and_login_redirect(): void {
        $this->post('/register',['name'=>'Ani','email'=>'ani@test.id','password'=>'password','password_confirmation'=>'password','role'=>'pelamar'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticated(); $this->assertDatabaseHas('users',['email'=>'ani@test.id','role'=>'pelamar']);
        $this->assertDatabaseHas('applicant_profiles',['user_id'=>auth()->id()]);
    }
    public function test_pelamar_dashboard_hero_and_mobile_taskbar(): void {
        $pelamar = User::factory()->create(['name'=>'Budi Santoso']);
        $this->actingAs($pelamar)->get('/dashboard')
            ->assertOk()->assertSee('applicant-hero')->assertSee('mobile-taskbar')->assertSee('Aksi Cepat')
            ->assertSee('nav-bell d-lg-none')->assertDontSee('hero-bell')->assertSee('hero-stats-row');
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/dashboard')->assertDontSee('<nav class="mobile-taskbar', false)
            ->assertDontSee('nav-bell d-lg-none', false);
    }
    public function test_admin_login_redirects_to_admin_dashboard(): void {
        User::factory()->admin()->create(['email'=>'admin@jobnex.test','password'=>Hash::make('password')]);
        $this->post('/login',['email'=>'admin@jobnex.test','password'=>'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->get('/admin/dashboard')->assertOk()->assertSee('Dashboard Admin');
    }
    public function test_wrong_login_fails(): void {
        User::factory()->create(['email'=>'x@test.id','password'=>Hash::make('password')]);
        $this->post('/login',['email'=>'x@test.id','password'=>'salah'])->assertSessionHas('error');
        $this->assertGuest();
    }
    public function test_role_authorization_hrd_cannot_access_admin(): void {
        [$hrd] = $this->hrdWithCompany();
        $pelamar = User::factory()->create();
        $this->actingAs($pelamar)->get('/admin/pengguna')->assertForbidden();
        $this->actingAs($hrd)->get('/admin/pengguna')->assertForbidden();
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/admin/pengguna')->assertOk();
    }
    public function test_hrd_crud_vacancy(): void {
        [$hrd,$company] = $this->hrdWithCompany();
        $payload = ['title'=>'Backend Dev','description'=>'d','requirements'=>'r','location'=>'Jakarta','job_type'=>'Full-time','salary_min'=>1000,'salary_max'=>2000,'deadline'=>now()->addDays(7)->format('Y-m-d'),'status'=>'open','quota'=>1];
        $this->actingAs($hrd)->post('/lowongan',$payload)->assertRedirect(route('company.vacancies'));
        $this->assertDatabaseHas('job_vacancies',['title'=>'Backend Dev','company_id'=>$company->id]);
        $v = JobVacancy::first();
        $this->actingAs($hrd)->put('/lowongan/'.$v->id, array_merge($payload,['title'=>'Backend Dev 2']))->assertRedirect();
        $this->assertDatabaseHas('job_vacancies',['title'=>'Backend Dev 2']);
        $this->actingAs($hrd)->patch('/lowongan/'.$v->id.'/tutup')->assertRedirect();
        $this->assertEquals('closed', $v->fresh()->status);
        // pelamar tidak boleh membuat lowongan
        $this->actingAs(User::factory()->create())->post('/lowongan',$payload)->assertForbidden();
    }
    public function test_pelamar_apply_once_and_closed_rejected(): void {
        [$hrd,$company] = $this->hrdWithCompany();
        $v = JobVacancy::factory()->create(['company_id'=>$company->id,'status'=>'open','deadline'=>now()->addDays(5)]);
        $closed = JobVacancy::factory()->create(['company_id'=>$company->id,'status'=>'closed']);
        $pelamar = User::factory()->create();
        $this->actingAs($pelamar)->post('/lowongan/'.$v->id.'/lamar',['cover_letter'=>'halo'])->assertRedirect(route('applicant.applications'));
        $this->assertDatabaseHas('applications',['user_id'=>$pelamar->id,'job_vacancy_id'=>$v->id]);
        $this->actingAs($pelamar)->post('/lowongan/'.$v->id.'/lamar',[])->assertSessionHas('error'); // duplikat
        $this->actingAs($pelamar)->post('/lowongan/'.$closed->id.'/lamar',[])->assertSessionHas('error');
    }
    public function test_upload_cv_pdf_only(): void {
        Storage::fake('public');
        $pelamar = User::factory()->create();
        $this->actingAs($pelamar)->post('/cv',['cv'=>UploadedFile::fake()->create('cv.pdf',100,'application/pdf')])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('cvs',['user_id'=>$pelamar->id]);
        $this->actingAs($pelamar)->post('/cv',['cv'=>UploadedFile::fake()->create('cv.txt',10,'text/plain')])
            ->assertSessionHasErrors('cv');
    }
    public function test_full_selection_flow_and_final_score(): void {
        [$hrd,$company] = $this->hrdWithCompany();
        $v = JobVacancy::factory()->create(['company_id'=>$company->id,'status'=>'open','deadline'=>now()->addDays(5)]);
        $pelamar = User::factory()->create();
        $app = Application::create(['user_id'=>$pelamar->id,'job_vacancy_id'=>$v->id,'status'=>'applied']);
        $this->actingAs($hrd)->post('/seleksi/'.$app->id.'/administrasi',['cv_complete'=>'1','education_verified'=>'1','meets_requirements'=>'1'])->assertRedirect();
        $this->assertEquals(100.0,(float)$app->administrativeTest->score); $this->assertEquals('technical',$app->fresh()->status);
        $this->actingAs($hrd)->post('/seleksi/'.$app->id.'/teknis',['technical_score'=>80,'competency_score'=>80])->assertRedirect();
        $this->assertEquals('interview',$app->fresh()->status);
        $this->actingAs($hrd)->post('/wawancara/'.$app->id,['schedule'=>now()->format('Y-m-d H:i'),'location'=>'Online','interviewer'=>'HRD','technical_score'=>90,'competency_score'=>80,'interview_score'=>85])->assertRedirect();
        $this->actingAs($hrd)->post('/seleksi/'.$app->id.'/hasil-akhir')->assertSessionHas('success');
        $r = $app->fresh()->selectionResult; $this->assertNotNull($r);
        // admin 100*.2=20 ; technical (80*.6+80*.4)=80*.4=32 ; interview stage=(86*.7+85*.3)=85.7*.4=34.28 => 86.28
        $this->assertEquals(86.28,(float)$r->final_score); $this->assertEquals('passed',$r->result);
        // nilai invalid ditolak validasi
        $this->actingAs($hrd)->post('/seleksi/'.$app->id.'/teknis',['technical_score'=>150,'competency_score'=>80])->assertSessionHasErrors('technical_score');
    }
    public function test_finalize_requires_all_stages(): void {
        [$hrd,$company] = $this->hrdWithCompany();
        $v = JobVacancy::factory()->create(['company_id'=>$company->id]);
        $app = Application::create(['user_id'=>User::factory()->create()->id,'job_vacancy_id'=>$v->id,'status'=>'applied']);
        $this->actingAs($hrd)->post('/seleksi/'.$app->id.'/hasil-akhir')->assertSessionHas('error');
    }
    public function test_admin_pages_render(): void {
        $this->get('/admin')->assertRedirect(route('login')); // guest diarahkan ke login
        $admin = User::factory()->admin()->create();
        Company::create(['name'=>'PT Contoh']);
        foreach(['/dashboard','/admin/dashboard','/admin/pengguna','/admin/perusahaan','/admin/lowongan','/admin/database-cv'] as $url){
            $this->actingAs($admin)->get($url)->assertOk();
        }
        $this->actingAs($admin)->get('/admin')->assertRedirect(route('dashboard'));
    }
    public function test_report_pdf_for_hrd(): void {
        [$hrd,$company] = $this->hrdWithCompany();
        $this->actingAs($hrd)->get('/reports/pdf')->assertOk()->assertHeader('content-type','application/pdf');
    }
}
