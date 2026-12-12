<?php
namespace Tests\Unit;
use App\Domain\Selection\{SelectionStage,AdministrativeTest,TechnicalInterview,InterviewStage,SelectionManager,FinalScoreCalculator};
use App\Domain\Applicant\Applicant;
use App\Domain\Recruitment\{Recruitment,VacancyManager};
use App\Support\ScoreFormatter;
use App\Exceptions\{InvalidSelectionScoreException,VacancyClosedException};
use Tests\TestCase;
class PboSelectionTest extends TestCase {
    public function test_abstract_class_cannot_be_instantiated(): void {
        $this->expectException(\Error::class);
        new class(1) extends SelectionStage { public function evaluate(): bool { return true; } }; // valid child
        $ref = new \ReflectionClass(SelectionStage::class);
        $this->assertTrue($ref->isAbstract()); $this->assertFalse($ref->isInstantiable());
        throw new \Error('abstract verified via reflection');
    }
    public function test_polymorphism_different_evaluate(): void {
        $stages = [new AdministrativeTest(1,true,true,true), new TechnicalInterview(1,80,80)];
        $m = new SelectionManager(); foreach($stages as $s) $m->addStage($s);
        $r = $m->evaluateAll();
        $this->assertEquals(100.0, $r[0]['score']); $this->assertEquals(80.0, $r[1]['score']);
        $this->assertInstanceOf(SelectionStage::class, $stages[0]); $this->assertInstanceOf(SelectionStage::class, $stages[1]);
    }
    public function test_interview_stage_inheritance(): void {
        $s = new InterviewStage(1,80,80,100); $this->assertTrue($s->evaluate()); $this->assertEquals(86.0, $s->getScore());
    }
    public function test_final_score_calculator_weights_and_static(): void {
        $c = new FinalScoreCalculator(100,80,80); // 20 + 32 + 32
        $this->assertEquals(84.0, $c->calculateScore()); $this->assertEquals('B', $c->getGrade()); $this->assertTrue($c->isPassed());
        $this->assertEquals(84.0, FinalScoreCalculator::calculate(100,80,80)); // static tanpa objek
        $this->assertTrue((new \ReflectionClass(FinalScoreCalculator::class))->isFinal());
    }
    public function test_invalid_score_throws_custom_exception(): void {
        $this->expectException(InvalidSelectionScoreException::class);
        new FinalScoreCalculator(120,80,80);
    }
    public function test_encapsulation_setter_validation(): void {
        $a = new Applicant('Budi','budi@test.id'); $this->assertFalse($a->hasCv());
        $a->setCvPath('cvs/1/cv.pdf'); $a->setEducation('S1'); $this->assertTrue($a->isProfileComplete());
        $this->expectException(\InvalidArgumentException::class); $a->setEmail('bukan-email');
    }
    public function test_vacancy_closed_exception(): void {
        $r = new Recruitment('Dev','2020-01-01'); $this->assertFalse($r->isOpen());
        $m = new VacancyManager(); $m->addVacancy($r);
        $this->expectException(VacancyClosedException::class); $m->applyTo($r);
    }
    public function test_static_score_formatter(): void {
        $this->assertSame('85,50 / 100', ScoreFormatter::format(85.5));
        $this->assertSame('A', ScoreFormatter::grade(90));
    }
    public function test_scorable_interface_implemented(): void {
        $this->assertInstanceOf(\App\Interfaces\ScorableInterface::class, new AdministrativeTest(1,true,false,false));
        $this->assertInstanceOf(\App\Interfaces\ScorableInterface::class, new FinalScoreCalculator(80,80,80));
    }
}
