<?php
namespace App\Exceptions;
use Exception;
/** Custom exception: nilai seleksi invalid, mis. di luar 0-100 (Materi J). */
class InvalidSelectionScoreException extends Exception {
    public function __construct(string $msg = "Nilai seleksi tidak valid. Nilai harus berada di antara 0 sampai 100.") { parent::__construct($msg); }
}
