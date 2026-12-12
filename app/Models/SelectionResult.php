<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class SelectionResult extends Model {
    use HasFactory;
    protected $fillable = ['application_id','admin_score','technical_score','interview_score','final_score','grade','result','notes'];
    
    public function application(){ return $this->belongsTo(Application::class); }
}
