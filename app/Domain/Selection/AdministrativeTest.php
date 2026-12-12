<?php
namespace App\Domain\Selection;
/** INHERITANCE + POLYMORPHISM (E,F): mengevaluasi kelengkapan CV, pendidikan & persyaratan. */
class AdministrativeTest extends SelectionStage {
    private bool $cvComplete;
    private bool $educationVerified;
    private bool $meetsRequirements;

    public function __construct(int $applicantId, bool $cvComplete, bool $educationVerified, bool $meetsRequirements) {
        parent::__construct($applicantId);
        $this->cvComplete = $cvComplete; $this->educationVerified = $educationVerified; $this->meetsRequirements = $meetsRequirements;
    }
    /** Overriding evaluate() - implementasi berbeda dari TechnicalInterview. */
    public function evaluate(): bool {
        $s = 0;
        if ($this->cvComplete) $s += 40;
        if ($this->educationVerified) $s += 30;
        if ($this->meetsRequirements) $s += 30;
        $this->setScore((float) $s);
        $this->setStatus($s >= 60 ? 'passed' : 'failed');
        return $this->status === 'passed';
    }
    public function isCvComplete(): bool { return $this->cvComplete; }
}
