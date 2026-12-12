<?php
namespace App\Domain\Report;
use App\Support\ScoreFormatter;
/** Laporan rekrutmen (A,B): meringkas data aplikasi & hasil seleksi. */
class RecruitmentReport {
    private iterable $applications;
    public function __construct(iterable $applications) { $this->applications = $applications; }
    public function generateReport(): array {
        $total=0;$passed=0;$byStatus=[];
        foreach ($this->applications as $app) {
            $total++; $byStatus[$app->status]=($byStatus[$app->status]??0)+1;
            if (isset($app->selectionResult) && $app->selectionResult?->result==='passed') $passed++;
        }
        return ['total_applications'=>$total,'passed'=>$passed,'failed'=>$total-$passed,'by_status'=>$byStatus,'generated_at'=>now()->format('d M Y H:i'),'example_score_format'=>ScoreFormatter::format(85.5)];
    }
}
