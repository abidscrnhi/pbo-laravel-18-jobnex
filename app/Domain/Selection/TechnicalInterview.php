<?php
namespace App\Domain\Selection;
/** INHERITANCE + POLYMORPHISM (E,F): mengevaluasi kemampuan teknis & kompetensi. */
class TechnicalInterview extends SelectionStage {
    private float $technicalSkill;
    private float $competency;

    public function __construct(int $applicantId, float $technicalSkill, float $competency) {
        parent::__construct($applicantId);
        $this->setScore($technicalSkill); // validasi via setter parent
        $this->technicalSkill = $technicalSkill; $this->competency = $competency;
    }
    public function evaluate(): bool {
        if ($this->competency < 0 || $this->competency > 100) { $this->setStatus('failed'); return false; }
        $this->setScore(round(($this->technicalSkill * 0.6) + ($this->competency * 0.4), 2));
        $this->setStatus($this->score >= 60 ? 'passed' : 'failed');
        return $this->status === 'passed';
    }
}
