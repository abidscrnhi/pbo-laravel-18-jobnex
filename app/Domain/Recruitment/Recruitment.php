<?php
namespace App\Domain\Recruitment;
/** Class & Object (A,B): merepresentasikan satu proses rekrutmen lowongan. */
class Recruitment {
    private string $position; private string $deadline; private string $status = 'open';
    public function __construct(string $position, string $deadline) { $this->position=$position; $this->deadline=$deadline; }
    public function getPosition(): string { return $this->position; }
    public function getDeadline(): string { return $this->deadline; }
    public function getStatus(): string { return $this->status; }
    public function close(): void { $this->status = 'closed'; }
    public function isOpen(): bool { return $this->status==='open' && strtotime($this->deadline) >= strtotime('today'); }
    public function daysRemaining(): int { return (int) floor((strtotime($this->deadline)-strtotime('today'))/86400); }
}
