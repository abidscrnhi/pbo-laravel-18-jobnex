<?php
namespace App\Http\Controllers;
use App\Models\{User,Company,ApplicantProfile};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,Hash};
class AuthController extends Controller {
    public function showLogin(){ return view('auth.login'); }
    public function showRegister(){ return view('auth.register'); }
    public function register(Request $request) {
        $data = $request->validate([
            'name'=>'required|string|max:255','email'=>'required|email|unique:users,email',
            'password'=>'required|min:8|confirmed','role'=>'required|in:pelamar,hrd',
        ]);
        $user = User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password']),'role'=>$data['role']]);
        if ($data['role']==='pelamar') ApplicantProfile::create(['user_id'=>$user->id]);
        if ($data['role']==='hrd') Company::create(['user_id'=>$user->id,'name'=>$data['name'],'email'=>$data['email']]);
        Auth::login($user);
        return redirect()->route('dashboard')->with('success','Selamat datang di JOBNEX, '.$user->name.'!');
    }
    public function login(Request $request) {
        $cred = $request->validate(['email'=>'required|email','password'=>'required']);
        if (!Auth::attempt($cred)) return back()->with('error','Email atau kata sandi salah.')->withInput();
        $request->session()->regenerate();
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }
    public function logout(Request $request) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect('/'); }
}
