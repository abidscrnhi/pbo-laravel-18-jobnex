<?php
namespace App\Http\Controllers;
use App\Models\{User,Company,JobVacancy,Application,SelectionResult};
class DashboardController extends Controller {
    public function index() {
        $user = auth()->user();
        if ($user->isAdmin()) return view('admin.dashboard', [
            'totalUsers'=>User::count(),'totalCompanies'=>Company::count(),
            'totalVacancies'=>JobVacancy::count(),'totalApplications'=>Application::count(),
            'recentApplications'=>Application::with(['user','jobVacancy.company'])->latest()->take(8)->get(),
        ]);
        if ($user->isHrd()) {
            $company = $user->company;
            $vacancyIds = $company ? $company->vacancies()->pluck('id') : [];
            return view('company.dashboard', [
                'company'=>$company,
                'totalVacancies'=>$vacancyIds->count(),
                'totalApplicants'=>Application::whereIn('job_vacancy_id',$vacancyIds)->count(),
                'pending'=>Application::whereIn('job_vacancy_id',$vacancyIds)->where('status','applied')->count(),
                'recent'=>Application::with(['user','jobVacancy'])->whereIn('job_vacancy_id',$vacancyIds)->latest()->take(8)->get(),
            ]);
        }
        return view('applicant.dashboard', [
            'myApplications'=>Application::with(['jobVacancy.company','selectionResult'])->where('user_id',$user->id)->latest()->get(),
            'recommendations'=>JobVacancy::with('company')->where('status','open')->latest()->take(4)->get(),
        ]);
    }
}
