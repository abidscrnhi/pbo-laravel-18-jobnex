<?php
namespace App\Domain\Selection;
use App\Interfaces\ScorableInterface;
use App\Exceptions\InvalidSelectionScoreException;
/**
 * FINAL class (Materi I): aturan bobot nilai akhir TIDAK boleh dioverride/diubah child.
 * Mengimplementasikan ScorableInterface. Bobot dapat dikonfigurasi lewat config/jobnex.php.
 */
final class FinalScoreCalculator implements ScorableInterface {
    private float $adminScore; private float $technicalScore; private float $interviewScore;
    private array $weights;

    public function __construct(float $adminScore, float $technicalScore, float $interviewScore, array $weights = []) {
        foreach ([$adminScore,$technicalScore,$interviewScore] as $s) {
            if ($s < 0 || $s > 100) throw new InvalidSelectionScoreException();
        }
        $this->adminScore = $adminScore; $this->technicalScore = $technicalScore; $this->interviewScore = $interviewScore;
        $this->weights = array_merge(['admin'=>0.20,'technical'=>0.40,'interview'=>0.40], $weights);
    }
    public function calculateScore(): float {
        return round($this->adminScore*$this->weights['admin'] + $this->technicalScore*$this->weights['technical'] + $this->interviewScore*$this->weights['interview'], 2);
    }
    /** STATIC helper: dipanggil tanpa membuat objek (Materi I). */
    public static function calculate(float $a, float $t, float $i, array $w = []): float {
        return (new self($a,$t,$i,$w))->calculateScore();
    }
    public static function gradeFor(float $score): string {
        return match(true) { $score>=85=>'A', $score>=75=>'B', $score>=65=>'C', $score>=50=>'D', default=>'E' };
    }
    public function getGrade(): string { return self::gradeFor($this->calculateScore()); }
    public function isPassed(float $threshold = 60): bool { return $this->calculateScore() >= $threshold; }
    /** final method: tidak boleh dioverride meski class ini final sudah menjamin. */
    final public function passThreshold(): float { return (float) config('jobnex.pass_threshold', 60); }
}
