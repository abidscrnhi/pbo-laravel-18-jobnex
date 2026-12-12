<?php
namespace App\Domain\Applicant;
/** Class & Object + Encapsulation (A,B,D): data pelamar dengan property private, getter/setter tervalidasi. */
class Applicant {
    private string $name; private string $email; private ?string $cvPath = null; private string $education = '';
    public function __construct(string $name, string $email) {
        $this->setName($name); $this->setEmail($email);
    }
    public function setName(string $name): void { if (trim($name)==='') throw new \InvalidArgumentException('Nama wajib diisi.'); $this->name = trim($name); }
    public function setEmail(string $email): void { if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new \InvalidArgumentException('Format email tidak valid.'); $this->email = $email; }
    public function setCvPath(?string $path): void { $this->cvPath = $path; }
    public function setEducation(string $edu): void { $this->education = $edu; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getCvPath(): ?string { return $this->cvPath; }
    public function getEducation(): string { return $this->education; }
    public function hasCv(): bool { return !empty($this->cvPath); }
    public function isProfileComplete(): bool { return $this->hasCv() && $this->education !== ''; }
}
