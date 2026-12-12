<?php
namespace App\Exceptions;
use Exception;
/** Custom exception: lowongan sudah ditutup / melewati deadline (Materi J). */
class VacancyClosedException extends Exception {
    public function __construct(string $msg = "Lowongan ini sudah ditutup atau melewati batas waktu. Anda tidak dapat melamar.") { parent::__construct($msg); }
}
