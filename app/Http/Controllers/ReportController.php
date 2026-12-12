<?php
namespace App\Http\Controllers;
use App\Services\ReportService;
use App\Models\Application;
use Illuminate\Http\Request;
class ReportController extends Controller {
    public function __construct(private ReportService $service) {}
    private function query(Request $r) {
        $q = Application::query();
        $u = auth()->user();
        if ($u->isHrd()) { $ids=$u->company?->vacancies()->pluck('id')??[]; $q->whereIn('job_vacancy_id',$ids); }
        if ($st=$r->query('status')) $q->where('status',$st);
        if ($vid=$r->query('vacancy_id')) $q->where('job_vacancy_id',$vid);
        if ($f=$r->query('from')) $q->whereDate('created_at','>=',$f);
        if ($t=$r->query('to')) $q->whereDate('created_at','<=',$t);
        return $q;
    }
    public function index(Request $r) {
        $data = $this->service->summary($this->query($r));
        $data['vacancies'] = auth()->user()->isHrd() ? auth()->user()->company?->vacancies()->get() : \App\Models\JobVacancy::with('company')->get();
        return view('reports.index', $data);
    }
    public function pdf(Request $r) { return $this->service->downloadPdf($this->query($r)); }
}
