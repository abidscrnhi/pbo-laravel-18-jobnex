<?php
namespace App\Services;
use App\Domain\Selection\{AdministrativeTest,TechnicalInterview,InterviewStage,SelectionManager,FinalScoreCalculator};
use App\Traits\ActivityLogger;
use App\Exceptions\{ApplicantNotFoundException,InvalidSelectionScoreException};
use App\Models\{Application,AdministrativeTest as AdminTestModel,TechnicalTest,Interview,SelectionResult};
/** Service Layer (Materi L): logika bisnis seleksi, TIDAK diletakkan di controller. */
class SelectionService {
    use ActivityLogger;

    public function evaluateAdministration(Application $app, array $data): AdminTestModel {
        $stage = new AdministrativeTest($app->id, (bool)($data['cv_complete']??false), (bool)($data['education_verified']??false), (bool)($data['meets_requirements']??false));
        $passed = $stage->evaluate(); // polymorphism
        $model = AdminTestModel::updateOrCreate(['application_id'=>$app->id], [
            'cv_complete'=>$data['cv_complete']??false,'education_verified'=>$data['education_verified']??false,
            'meets_requirements'=>$data['meets_requirements']??false,'score'=>$stage->getScore(),
            'status'=>$stage->getStatus(),'notes'=>$data['notes']??null,'evaluated_by'=>auth()->id()]);
        $app->update(['status'=>$passed?'technical':'rejected']);
        $this->logActivity('admin_evaluated',"Seleksi administrasi {$app->user->name}: skor {$stage->getScore()} ({$stage->getStatus()})",$app->id);
        return $model;
    }
    public function evaluateTechnical(Application $app, array $data): TechnicalTest {
        if (($data['technical_score']??0)<0 || ($data['technical_score']??0)>100 || ($data['competency_score']??0)<0 || ($data['competency_score']??0)>100)
            throw new InvalidSelectionScoreException("Skor tes teknis harus 0-100.");
        $stage = new TechnicalInterview($app->id, (float)$data['technical_score'], (float)$data['competency_score']);
        $stage->evaluate();
        $model = TechnicalTest::updateOrCreate(['application_id'=>$app->id], [
            'technical_score'=>$data['technical_score'],'competency_score'=>$data['competency_score'],
            'score'=>$stage->getScore(),'status'=>$stage->getStatus(),'notes'=>$data['notes']??null,'evaluated_by'=>auth()->id()]);
        $app->update(['status'=>$stage->getStatus()==='passed'?'interview':'rejected']);
        $this->logActivity('technical_evaluated',"Tes teknis {$app->user->name}: skor {$stage->getScore()} ({$stage->getStatus()})",$app->id);
        return $model;
    }
    public function evaluateInterview(Application $app, array $data): Interview {
        $stage = new InterviewStage($app->id, (float)($data['technical_score']??0), (float)($data['competency_score']??0), (float)$data['interview_score']);
        $stage->evaluate();
        $model = Interview::updateOrCreate(['application_id'=>$app->id], [
            'schedule'=>$data['schedule']??now(),'location'=>$data['location']??null,'interviewer'=>$data['interviewer']??null,
            'technical_score'=>$data['technical_score']??null,'competency_score'=>$data['competency_score']??null,
            'interview_score'=>$data['interview_score'],'score'=>$stage->getScore(),'status'=>$stage->getStatus(),
            'notes'=>$data['notes']??null,'evaluated_by'=>auth()->id()]);
        $this->logActivity('interview_evaluated',"Wawancara {$app->user->name}: skor {$stage->getScore()} ({$stage->getStatus()})",$app->id);
        return $model;
    }
    /** Demonstrasi polymorphic loop SelectionManager atas ketiga tahap. */
    public function evaluateAllStages(Application $app): array {
        $m = new SelectionManager();
        $m->addStage(new AdministrativeTest($app->id, true, true, true));
        $m->addStage(new TechnicalInterview($app->id, 80, 80));
        $m->addStage(new InterviewStage($app->id, 80, 80, 80));
        return $m->evaluateAll();
    }
    public function finalizeResult(Application $app): SelectionResult {
        try {
            $admin = $app->administrativeTest; $tech = $app->technicalTest; $interview = $app->interview;
            if (!$admin || !$tech || !$interview) throw new \RuntimeException('Semua tahap seleksi (administrasi, tes teknis, wawancara) harus dinilai sebelum hasil akhir ditentukan.');
            $calc = new FinalScoreCalculator((float)$admin->score,(float)$tech->score,(float)$interview->score, config('jobnex.weights'));
            $final = $calc->calculateScore(); $passed = $calc->isPassed();
            $result = SelectionResult::updateOrCreate(['application_id'=>$app->id], [
                'admin_score'=>$admin->score,'technical_score'=>$tech->score,'interview_score'=>$interview->score,
                'final_score'=>$final,'grade'=>$calc->getGrade(),'result'=>$passed?'passed':'failed','notes'=>$passed?'Selamat, Anda lolos seleksi.':'Belum lolos seleksi. Mohon coba kembali.']);
            $app->update(['status'=>$passed?'accepted':'rejected']);
            $this->logActivity('final_result',"Hasil akhir {$app->user->name}: {$final} ({$result->result})",$app->id);
            return $result;
        } catch (InvalidSelectionScoreException $e) { throw $e; }
    }
    public function findApplicant(int $applicationId): Application {
        $app = Application::with(['user','jobVacancy.company'])->find($applicationId);
        if (!$app) throw new ApplicantNotFoundException();
        return $app;
    }
}
