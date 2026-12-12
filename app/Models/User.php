<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use HasFactory, Notifiable;
    protected $fillable = ['name','email','password','role'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['password'=>'hashed']; }
    public function applicantProfile(){ return $this->hasOne(ApplicantProfile::class); }
    public function company(){ return $this->hasOne(Company::class); }
    public function cvs(){ return $this->hasMany(Cv::class); }
    public function applications(){ return $this->hasMany(Application::class); }
    public function isAdmin(){ return $this->role==='admin'; }
    public function isHrd(){ return $this->role==='hrd'; }
    public function isPelamar(){ return $this->role==='pelamar'; }
}
