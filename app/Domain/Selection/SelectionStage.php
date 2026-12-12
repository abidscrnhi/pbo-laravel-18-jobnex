<?php
namespace App\Domain\Selection;
use App\Interfaces\ScorableInterface;
use App\Exceptions\InvalidSelectionScoreException;
/**
 * ABSTRACTION (Materi G): abstract class - TIDAK bisa diinstansiasi langsung.
 * Protected property + abstract evaluate() yang wajib dioverride child (Polymorphism).
 */
abstract class SelectionStage implements ScorableInterface {
    protected int $applicantId;
    protected float $score = 0.0;
    protected string $status = 'pending';

    public function __construct(int $applicantId) { $this->applicantId = $applicantId; }

    abstract public function evaluate(): bool; // wajib di-override child

    public function getApplicantId(): int { return $this->applicantId; }
    public function getScore(): float { return $this->score; }
    public function getStatus(): string { return $this->status; }
    public function calculateScore(): float { return $this->score; }

    /** Encapsulation: setter memvalidasi nilai 0-100. */
    public function setScore(float $score): void {
        if ($score < 0 || $score > 100) throw new InvalidSelectionScoreException("Nilai $score tidak valid. Harus 0-100.");
        $this->score = $score;
    }
    protected function setStatus(string $status): void { $this->status = $status; }

    public function getGrade(): string {
        return match(true) {
            $this->score >= 85 => 'A', $this->score >= 75 => 'B',
            $this->score >= 65 => 'C', $this->score >= 50 => 'D', default => 'E',
        };
    }
}
