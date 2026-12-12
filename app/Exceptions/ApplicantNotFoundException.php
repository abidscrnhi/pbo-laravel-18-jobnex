<?php
namespace App\Exceptions;
use Exception;
/** Custom exception: pelamar tidak ditemukan (Materi J). */
class ApplicantNotFoundException extends Exception {
    public function __construct(string $msg = "Pelamar tidak ditemukan. Periksa kembali data lamaran Anda.") { parent::__construct($msg); }
}
