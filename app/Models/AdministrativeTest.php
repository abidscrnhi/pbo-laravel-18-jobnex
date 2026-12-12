<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class AdministrativeTest extends Model {
    use HasFactory;
    protected $fillable = ['application_id','cv_complete','education_verified','meets_requirements','score','status','notes','evaluated_by'];
    protected $casts=['cv_complete'=>'boolean','education_verified'=>'boolean','meets_requirements'=>'boolean'];
    public function application(){ return $this->belongsTo(Application::class); }
}
