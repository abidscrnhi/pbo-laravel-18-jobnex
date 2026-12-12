<?php
namespace App\Services;
use App\Traits\ActivityLogger;
use App\Domain\Recruitment\Recruitment;
use App\Models\{Company,JobVacancy};
use Illuminate\Support\Facades\Log;
/**
 * CONSTRUCTOR & DESTRUCTOR (Materi C).
 * __construct($companyId) mewajibkan identitas perusahaan.
 * __destruct() dipanggil otomatis saat objek tidak lagi direferensikan / request selesai,
 * sebagai demonstrasi akhir siklus hidup objek.
 */
class RecruitmentService {
    use ActivityLogger;
    private int $companyId;
    private ?Company $company = null;

    public function __construct(int $companyId) {
        $this->companyId = $companyId;
        $this->company = Company::findOrFail($companyId);
        Log::info("[JOBNEX] RecruitmentService dibuat untuk perusahaan #{$companyId} ({$this->company->name})");
    }
    public function __destruct() {
        Log::info("[JOBNEX] RecruitmentService untuk perusahaan #{$this->companyId} dimusnahkan (akhir siklus hidup objek).");
    }
    public function getCompany(): ?Company { return $this->company; }
    public function companyVacancies() { return $this->company->vacancies()->latest()->get(); }
    public function createVacancy(array $data): JobVacancy {
        $v = $this->company->vacancies()->create($data);
        $this->logActivity('vacancy_created', "Lowongan '{$v->title}' dibuat oleh {$this->company->name}");
        return $v;
    }
    public function recruitmentInfo(JobVacancy $v): Recruitment { return new Recruitment($v->title, $v->deadline->format('Y-m-d')); }
}
