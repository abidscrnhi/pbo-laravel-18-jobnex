<?php
namespace App\Http\Controllers;
use App\Models\{Application,JobVacancy};
use App\Traits\ActivityLogger;
use App\Exceptions\{VacancyClosedException,ApplicantNotFoundException};
use App\Domain\Applicant\Applicant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class ApplicationController extends Controller {
    use ActivityLogger;
    /** Pelamar mengirim lamaran (try-catch custom exception) */
    public function store(Request $request, JobVacancy $vacancy) {
        try {
            if ($vacancy->status!=='open' || $vacancy->deadline->isPast()) throw new VacancyClosedException();
            $request->validate(['cover_letter'=>'nullable|string|max:2000']);
            $user = auth()->user();
            $domain = new Applicant($user->name, $user->email); // class PBO digunakan nyata
            $domain->setCvPath($user->cvs()->latest()->first()?->file_path);
            if (Application::where('user_id',$user->id)->where('job_vacancy_id',$vacancy->id)->exists())
                return back()->with('error','Anda sudah melamar lowongan ini.');
            $app = Application::create(['user_id'=>$user->id,'job_vacancy_id'=>$vacancy->id,'cover_letter'=>$request->cover_letter,'status'=>'applied','applied_at'=>now()]);
            $app->load('user');
            $this->logActivity('applied', $user->name.' melamar '.$vacancy->title, $app->id);
            return redirect()->route('applicant.applications')->with('success','Lamaran berhasil dikirim ke '.$vacancy->company->name.'.');
        } catch (VacancyClosedException $e) { return back()->with('error', $e->getMessage()); }
    }
    public function myApplications() {
        $applications = Application::with(['jobVacancy.company','selectionResult','administrativeTest','technicalTest','interview'])
            ->where('user_id', auth()->id())->latest()->paginate(10);
        return view('applicant.applications', compact('applications'));
    }
    /** HRD/Admin: daftar pelamar + search/filter/pagination */
    public function applicants(Request $request) {
        $user = auth()->user();
        $q = Application::with(['user.applicantProfile','user.cvs','jobVacancy.company','selectionResult']);
        if ($user->isHrd()) { $ids = $user->company?->vacancies()->pluck('id') ?? []; $q->whereIn('job_vacancy_id',$ids); }
        if ($s=$request->query('search')) $q->whereHas('user', fn($x)=>$x->where('name','like',"%$s%")->orWhere('email','like',"%$s%"));
        if ($st=$request->query('status')) $q->where('status',$st);
        if ($v=$request->query('vacancy_id')) $q->where('job_vacancy_id',$v);
        $applications = $q->latest()->paginate(12)->withQueryString();
        $vacancies = $user->isHrd() ? $user->company?->vacancies()->get() : JobVacancy::with('company')->get();
        return view('company.applicants', compact('applications','vacancies'));
    }
    public function show(Application $application) {
        try {
            $user = auth()->user();
            if (!$application->exists) throw new ApplicantNotFoundException();
            if ($user->isHrd()) abort_unless($application->jobVacancy->company_id === $user->company?->id, 403);
            if ($user->isPelamar()) abort_unless($application->user_id === $user->id, 403);
            $application->load(['user.applicantProfile','user.cvs','jobVacancy.company','administrativeTest','technicalTest','interview','selectionResult']);
            return view('company.applicant-detail', compact('application'));
        } catch (ApplicantNotFoundException $e) { return back()->with('error',$e->getMessage()); }
    }
    public function destroy(Application $application) {
        abort_unless($application->user_id===auth()->id() || auth()->user()->isAdmin(), 403);
        $this->logActivity('application_withdrawn','Lamaran dibatalkan', $application->id);
        $application->delete();
        return back()->with('success','Lamaran dibatalkan.');
    }
    /** Download CV oleh HRD/admin/pemilik */
    public function downloadCv(int $cvId) {
        $cv = \App\Models\Cv::findOrFail($cvId);
        $u = auth()->user();
        abort_unless($u->isAdmin() || $cv->user_id===$u->id || $u->isHrd(), 403);
        abort_unless(Storage::disk('public')->exists($cv->file_path), 404, 'File CV tidak ditemukan.');
        return Storage::disk('public')->download($cv->file_path, $cv->file_name);
    }
}
