<?php
namespace App\Http\Controllers;
use App\Models\Application;
use App\Services\SelectionService;
use App\Exceptions\{InvalidSelectionScoreException,ApplicantNotFoundException};
use Illuminate\Http\Request;
/** Controller tipis: logika di SelectionService (MVC bersih, Materi L). */
class SelectionController extends Controller {
    public function __construct(private SelectionService $service) {}
    private function guard(Application $app): void {
        $u = auth()->user();
        if ($u->isHrd()) abort_unless($app->jobVacancy->company_id === $u->company?->id, 403);
    }
    public function administrationForm(Application $application) { $this->guard($application); return view('selections.administration', ['application'=>$application->load(['user','jobVacancy.company','administrativeTest'])]); }
    public function saveAdministration(Request $request, Application $application) {
        $this->guard($application);
        $data = $request->validate(['cv_complete'=>'nullable|boolean','education_verified'=>'nullable|boolean','meets_requirements'=>'nullable|boolean','notes'=>'nullable|string|max:1000']);
        try { $this->service->evaluateAdministration($application, $data); }
        catch (InvalidSelectionScoreException $e) { return back()->with('error',$e->getMessage()); }
        return redirect()->route('applications.show',$application)->with('success','Seleksi administrasi disimpan. Status: '.$application->fresh()->status);
    }
    public function technicalForm(Application $application) { $this->guard($application); return view('selections.technical', ['application'=>$application->load(['user','jobVacancy.company','technicalTest'])]); }
    public function saveTechnical(Request $request, Application $application) {
        $this->guard($application);
        $data = $request->validate(['technical_score'=>'required|numeric|min:0|max:100','competency_score'=>'required|numeric|min:0|max:100','notes'=>'nullable|string|max:1000']);
        try { $this->service->evaluateTechnical($application, $data); }
        catch (InvalidSelectionScoreException $e) { return back()->with('error',$e->getMessage())->withInput(); }
        return redirect()->route('applications.show',$application)->with('success','Nilai tes teknis disimpan.');
    }
    public function interviewForm(Application $application) { $this->guard($application); return view('interviews.form', ['application'=>$application->load(['user','jobVacancy.company','interview'])]); }
    public function saveInterview(Request $request, Application $application) {
        $this->guard($application);
        $data = $request->validate(['schedule'=>'nullable|date','location'=>'nullable|string|max:255','interviewer'=>'nullable|string|max:255',
            'technical_score'=>'required|numeric|min:0|max:100','competency_score'=>'required|numeric|min:0|max:100','interview_score'=>'required|numeric|min:0|max:100','notes'=>'nullable|string|max:1000']);
        try { $this->service->evaluateInterview($application, $data); }
        catch (InvalidSelectionScoreException $e) { return back()->with('error',$e->getMessage())->withInput(); }
        return redirect()->route('applications.show',$application)->with('success','Wawancara disimpan.');
    }
    public function finalize(Request $request, Application $application) {
        $this->guard($application);
        try { $r = $this->service->finalizeResult($application); }
        catch (\Throwable $e) { return back()->with('error',$e->getMessage()); }
        return back()->with('success',"Hasil akhir: {$r->final_score} ({$r->grade}) - {$r->result}");
    }
}
