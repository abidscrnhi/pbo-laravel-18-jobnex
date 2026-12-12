<?php
namespace App\Services;
use App\Domain\Report\RecruitmentReport;
use App\Models\Application;
use Barryvdh\DomPDF\Facade\Pdf;
/** Service laporan + cetak PDF (Materi wajib). */
class ReportService {
    public function summary($query = null): array {
        $apps = ($query ?? Application::query())->with(['user','jobVacancy.company','selectionResult'])->get();
        return ['report'=>(new RecruitmentReport($apps))->generateReport(),'applications'=>$apps];
    }
    public function downloadPdf($query = null) {
        $data = $this->summary($query);
        return Pdf::loadView('reports.pdf', $data)->setPaper('a4','landscape')->download('laporan-rekrutmen-jobnex.pdf');
    }
}
