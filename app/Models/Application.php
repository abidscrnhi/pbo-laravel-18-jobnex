<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Application extends Model {
    use HasFactory;
    protected $fillable = ['user_id','job_vacancy_id','cover_letter','status','applied_at'];
    protected $casts=['applied_at'=>'datetime'];
    public function user(){ return $this->belongsTo(User::class); }
        public function jobVacancy(){ return $this->belongsTo(JobVacancy::class); }
        public function administrativeTest(){ return $this->hasOne(AdministrativeTest::class); }
        public function technicalTest(){ return $this->hasOne(TechnicalTest::class); }
        public function interview(){ return $this->hasOne(Interview::class); }
        public function selectionResult(){ return $this->hasOne(SelectionResult::class); }
        public function activityLogs(){ return $this->hasMany(ActivityLog::class); }
}
