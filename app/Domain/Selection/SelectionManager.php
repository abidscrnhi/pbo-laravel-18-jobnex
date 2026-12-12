<?php
namespace App\Domain\Selection;
/** POLYMORPHISM dalam aksi: memanggil evaluate() lewat tipe parent SelectionStage. */
class SelectionManager {
    /** @var SelectionStage[] */
    private array $stages = [];
    public function addStage(SelectionStage $stage): void { $this->stages[] = $stage; }
    /** Objek parent memanggil implementasi child secara polymorphic. */
    public function evaluateAll(): array {
        $results = [];
        foreach ($this->stages as $stage) {
            $passed = $stage->evaluate();
            $results[] = ['stage'=>basename(str_replace('\\','/',get_class($stage))), 'score'=>$stage->getScore(), 'status'=>$stage->getStatus(), 'grade'=>$stage->getGrade(), 'passed'=>$passed];
        }
        return $results;
    }
    public function evaluateApplicant(SelectionStage $stage): bool { return $stage->evaluate(); }
}
