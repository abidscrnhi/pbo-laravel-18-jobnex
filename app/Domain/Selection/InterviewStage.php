<?php
namespace App\Domain\Selection;
/** Child class ketiga: evaluasi wawancara HRD (inheritance dari SelectionStage). */
class InterviewStage extends TechnicalInterview {
    private float $communicationScore;
    public function __construct(int $applicantId, float $technicalSkill, float $competency, float $communicationScore) {
        parent::__construct($applicantId, $technicalSkill, $competency);
        $this->communicationScore = $communicationScore;
    }
    public function evaluate(): bool {
        $base = parent::evaluate();
        $final = round(($this->getScore() * 0.7) + ($this->communicationScore * 0.3), 2);
        $this->setScore($final);
        $this->setStatus($final >= 60 ? 'passed' : 'failed');
        return $base && $this->getStatus() === 'passed';
    }
}
