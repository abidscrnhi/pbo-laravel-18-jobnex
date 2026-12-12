<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Interview extends Model {
    use HasFactory;
    protected $fillable = ['application_id','schedule','location','interviewer','technical_score','competency_score','interview_score','score','status','notes','evaluated_by'];
    protected $casts=['schedule'=>'datetime'];
    public function application(){ return $this->belongsTo(Application::class); }
}
