<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class ApplicantProfile extends Model {
    use HasFactory;
    protected $fillable = ['user_id','photo','phone','address','education','skills','experience_years','summary'];
    
    public function user(){ return $this->belongsTo(User::class); }
}
