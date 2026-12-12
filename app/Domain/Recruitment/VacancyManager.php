<?php
namespace App\Domain\Recruitment;
use App\Exceptions\VacancyClosedException;
/** Mengelola koleksi Recruitment (A,B) + exception handling (J). */
class VacancyManager {
    /** @var Recruitment[] */ private array $vacancies = [];
    public function addVacancy(Recruitment $r): void { $this->vacancies[] = $r; }
    public function getVacancies(): array { return $this->vacancies; }
    public function openVacancies(): array { return array_values(array_filter($this->vacancies, fn($r)=>$r->isOpen())); }
    public function applyTo(Recruitment $r): bool { if (!$r->isOpen()) throw new VacancyClosedException(); return true; }
}
