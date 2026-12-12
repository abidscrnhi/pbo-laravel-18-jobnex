<?php
namespace App\Http\Controllers;
use App\Models\{JobVacancy,Company};
use App\Services\RecruitmentService;
use App\Exceptions\VacancyClosedException;
use App\Traits\ActivityLogger;
use Illuminate\Http\Request;
class VacancyController extends Controller {
    use ActivityLogger;
    /** Publik: daftar lowongan + search + filter + pagination */
    public function index(Request $request) {
        $q = JobVacancy::with('company')->where('status','open');
        if ($s=$request->query('search')) $q->where(fn($x)=>$x->where('title','like',"%$s%")->orWhere('description','like',"%$s%"));
        if ($loc=$request->query('location')) $q->where('location','like',"%$loc%");
        if ($type=$request->query('job_type')) $q->where('job_type',$type);
        if ($cid=$request->query('company_id')) $q->where('company_id',$cid);
        return view('vacancies.index', ['vacancies'=>$q->latest()->paginate(9)->withQueryString(),
            'companies'=>Company::all(), 'types'=>JobVacancy::select('job_type')->distinct()->pluck('job_type'),
            'locations'=>JobVacancy::select('location')->distinct()->pluck('location')]);
    }
    public function show(JobVacancy $vacancy) { $vacancy->load('company'); return view('vacancies.show', compact('vacancy')); }

    private function authorizeCompany(JobVacancy $v): void {
        $u = auth()->user();
        if ($u->isAdmin()) return;
        abort_unless($u->isHrd() && $u->company && $v->company_id === $u->company->id, 403, 'Anda tidak berhak mengelola lowongan ini.');
    }
    public function myVacancies() {
        $company = auth()->user()->company;
        $vacancies = $company ? $company->vacancies()->withCount('applications')->latest()->paginate(10) : collect();
        return view('company.vacancies', compact('vacancies','company'));
    }
    public function create() { return view('company.vacancy-form', ['vacancy'=>new JobVacancy]); }
    public function store(Request $request) {
        $data = $this->validateVacancy($request);
        $company = auth()->user()->company ?? abort(403,'Lengkapi profil perusahaan terlebih dahulu.');
        $service = new RecruitmentService($company->id); // Constructor wajib companyId (PBO C)
        $service->createVacancy($data);
        return redirect()->route('company.vacancies')->with('success','Lowongan berhasil dibuat.');
    }
    public function edit(JobVacancy $vacancy) { $this->authorizeCompany($vacancy); return view('company.vacancy-form', compact('vacancy')); }
    public function update(Request $request, JobVacancy $vacancy) {
        $this->authorizeCompany($vacancy);
        $data = $this->validateVacancy($request);
        $service = new RecruitmentService($vacancy->company_id);
        $vacancy->update($data);
        $this->logActivity('vacancy_updated',"Lowongan '{$vacancy->title}' diperbarui");
        return redirect()->route('company.vacancies')->with('success','Lowongan berhasil diperbarui.');
    }
    public function destroy(JobVacancy $vacancy) {
        $this->authorizeCompany($vacancy);
        $this->logActivity('vacancy_deleted',"Lowongan '{$vacancy->title}' dihapus");
        $vacancy->delete();
        return back()->with('success','Lowongan dihapus.');
    }
    public function close(JobVacancy $vacancy) {
        $this->authorizeCompany($vacancy);
        try {
            if ($vacancy->status==='closed') throw new VacancyClosedException('Lowongan ini sudah ditutup.');
            $vacancy->update(['status'=>'closed']);
            $this->logActivity('vacancy_closed',"Lowongan '{$vacancy->title}' ditutup");
            return back()->with('success','Lowongan ditutup.');
        } catch (VacancyClosedException $e) { return back()->with('error', $e->getMessage()); }
    }
    private function validateVacancy(Request $r): array {
        return $r->validate([
            'title'=>'required|string|max:255','description'=>'required|string','requirements'=>'required|string',
            'location'=>'required|string|max:255','job_type'=>'required|string|max:100',
            'salary_min'=>'nullable|integer|min:0','salary_max'=>'nullable|integer|min:0|gte:salary_min',
            'deadline'=>'required|date','status'=>'required|in:open,closed,draft','quota'=>'required|integer|min:1',
        ]);
    }
}
