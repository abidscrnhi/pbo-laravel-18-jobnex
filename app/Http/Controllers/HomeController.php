<?php
namespace App\Http\Controllers;
use App\Models\{JobVacancy,Company,Application};
use Illuminate\Http\Request;
class HomeController extends Controller {
    public function index(Request $request) {
        $vacancies = JobVacancy::with('company')->where('status','open')->latest()->take(6)->get();
        return view('homepage.index', [
            'vacancies' => $vacancies,
            'stats' => ['lowongan'=>JobVacancy::count(),'perusahaan'=>Company::count(),'pelamar'=>Application::count()],
            'locations' => JobVacancy::where('status','open')->select('location')->distinct()->orderBy('location')->pluck('location'),
            'types' => JobVacancy::where('status','open')->select('job_type')->distinct()->orderBy('job_type')->pluck('job_type'),
        ]);
    }
}
