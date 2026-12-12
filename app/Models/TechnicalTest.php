<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class TechnicalTest extends Model {
    use HasFactory;
    protected $fillable = ['application_id','technical_score','competency_score','score','status','notes','evaluated_by'];
    
    public function application(){ return $this->belongsTo(Application::class); }
}
