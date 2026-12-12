<?php
namespace App\Http\Controllers;
use App\Models\{User,Company,JobVacancy,Application,Cv};
use App\Traits\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash,Storage};
class AdminController extends Controller {
    use ActivityLogger;
    public function users(Request $r) {
        $q=User::query();
        if($s=$r->query('search')) $q->where(fn($x)=>$x->where('name','like',"%$s%")->orWhere('email','like',"%$s%"));
        if($role=$r->query('role')) $q->where('role',$role);
        return view('admin.users',['users'=>$q->latest()->paginate(12)->withQueryString()]);
    }
    public function storeUser(Request $r){ $d=$r->validate(['name'=>'required|max:255','email'=>'required|email|unique:users,email','password'=>'required|min:8','role'=>'required|in:admin,hrd,pelamar']); $d['password']=Hash::make($d['password']); User::create($d); $this->logActivity('user_created','Admin membuat pengguna '.$d['email']); return back()->with('success','Pengguna dibuat.'); }
    public function updateUserRole(Request $r, User $user){ $d=$r->validate(['role'=>'required|in:admin,hrd,pelamar']); $user->update($d); return back()->with('success','Role diperbarui.'); }
    public function destroyUser(User $user){ abort_if($user->id===auth()->id(),422,'Tidak dapat menghapus akun sendiri.'); $user->delete(); return back()->with('success','Pengguna dihapus.'); }
    public function companies(Request $r){ $q=Company::withCount('vacancies')->addSelect(['applications_total'=>Application::selectRaw('COUNT(*)')->join('job_vacancies','job_vacancies.id','=','applications.job_vacancy_id')->whereColumn('job_vacancies.company_id','companies.id')]); if($s=$r->query('search')) $q->where('name','like',"%$s%"); return view('admin.companies',['companies'=>$q->latest()->paginate(12)->withQueryString()]); }
    public function storeCompany(Request $r){ $d=$r->validate(['name'=>'required|max:255','description'=>'nullable|string','industry'=>'nullable|max:100','location'=>'nullable|max:255','email'=>'nullable|email','phone'=>'nullable|max:50','website'=>'nullable|max:255']); Company::create($d); return back()->with('success','Perusahaan ditambahkan.'); }
    public function destroyCompany(Company $company){ $company->delete(); return back()->with('success','Perusahaan dihapus.'); }
    public function uploadCompanyLogo(Request $r, Company $company){ $r->validate(['logo'=>'required|image|mimes:jpg,jpeg,png,webp|max:2048']); if($company->logo) Storage::disk('public')->delete($company->logo); $company->update(['logo'=>$r->file('logo')->store('company-logos','public')]); return back()->with('success','Logo perusahaan diperbarui.'); }
    public function vacancies(Request $r){ $q=JobVacancy::with('company')->withCount('applications'); if($s=$r->query('search')) $q->where('title','like',"%$s%"); if($st=$r->query('status')) $q->where('status',$st); return view('admin.vacancies',['vacancies'=>$q->latest()->paginate(12)->withQueryString()]); }
    public function cvs(Request $r){ $q=Cv::with('user'); if($s=$r->query('search')) $q->whereHas('user',fn($x)=>$x->where('name','like',"%$s%")); return view('admin.cvs',['cvs'=>$q->latest()->paginate(15)->withQueryString()]); }
    public function applications(Request $r){ return redirect()->route('applicants.index'); }
}
