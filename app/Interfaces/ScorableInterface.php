<?php
namespace App\Interfaces;
/** Kontrak penilaian (Interface - Materi H). Semua class penilai wajib menghitung skor & grade. */
interface ScorableInterface {
    public function calculateScore(): float;
    public function getGrade(): string;
}
