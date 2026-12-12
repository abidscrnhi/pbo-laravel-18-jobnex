<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class JobVacancy extends Model {
    use HasFactory;
    protected $fillable = ['company_id','title','description','requirements','location','job_type','salary_min','salary_max','deadline','status','quota'];
    protected $casts=['deadline'=>'date'];
    public function company(){ return $this->belongsTo(Company::class); }
        public function applications(){ return $this->hasMany(Application::class); }
        public function isOpen(){ return $this->status==='open' && $this->deadline->isFuture(); }
}
