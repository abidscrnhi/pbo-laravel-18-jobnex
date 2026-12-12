<?php
namespace App\Support;
/** STATIC helper (Materi I): dapat dipanggil tanpa instansiasi objek. */
class ScoreFormatter {
    public static function format(float $score): string { return number_format($score,2,',','.') . ' / 100'; }
    public static function grade(float $score): string { return match(true){$score>=85=>'A',$score>=75=>'B',$score>=65=>'C',$score>=50=>'D',default=>'E'}; }
}
