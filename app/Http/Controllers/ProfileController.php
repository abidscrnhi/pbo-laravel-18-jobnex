<?php
namespace App\Http\Controllers;
use App\Models\Cv;
use App\Domain\Applicant\Applicant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash,Storage};
class ProfileController extends Controller {
    public function edit() {
        $user = auth()->user();
        return view('applicant.profile', ['user'=>$user,'profile'=>$user->applicantProfile,'company'=>$user->company,'cvs'=>$user->cvs]);
    }
    public function update(Request $request) {
        $user = auth()->user();
        $request->validate(['name'=>'required|string|max:255']);
        $user->update(['name'=>$request->name]);
        if ($user->isPelamar()) {
            $p = $user->applicantProfile ?? $user->applicantProfile()->create([]);
            $p->update($request->validate(['phone'=>'nullable|string|max:50','address'=>'nullable|string|max:500','education'=>'nullable|string|max:255','skills'=>'nullable|string|max:1000','experience_years'=>'nullable|integer|min:0|max:60','summary'=>'nullable|string|max:2000']));
        }
        if ($user->isHrd() && $user->company) {
            $user->company->update($request->validate(['name'=>'sometimes|string|max:255','description'=>'nullable|string','industry'=>'nullable|string|max:100','location'=>'nullable|string|max:255','email'=>'nullable|email','phone'=>'nullable|string|max:50','website'=>'nullable|string|max:255']));
        }
        return back()->with('success','Profil berhasil diperbarui.');
    }
    public function updatePassword(Request $request) {
        $request->validate(['current_password'=>'required','password'=>'required|min:8|confirmed']);
        if (!Hash::check($request->current_password, auth()->user()->password)) return back()->with('error','Kata sandi saat ini salah.');
        auth()->user()->update(['password'=>Hash::make($request->password)]);
        return back()->with('success','Kata sandi diperbarui.');
    }
    public function uploadCompanyLogo(Request $request) {
        abort_unless(auth()->user()->isHrd() && auth()->user()->company, 403);
        $request->validate(['logo'=>'required|image|mimes:jpg,jpeg,png,webp|max:2048']);
        $company = auth()->user()->company;
        if ($company->logo) Storage::disk('public')->delete($company->logo);
        $company->update(['logo'=>$request->file('logo')->store('company-logos','public')]);
        return back()->with('success','Logo perusahaan berhasil diperbarui.');
    }
    /** Upload CV PDF (validasi + Domain Applicant) */
    public function uploadCv(Request $request) {
        $request->validate(['cv'=>'required|file|mimes:pdf|max:2048']);
        $user = auth()->user();
        $path = $request->file('cv')->store('cvs/'.auth()->id(), 'public');
        $cv = Cv::create(['user_id'=>$user->id,'file_name'=>$request->file('cv')->getClientOriginalName(),'file_path'=>$path,'file_size'=>$request->file('cv')->getSize()]);
        $a = new Applicant($user->name,$user->email); $a->setCvPath($path);
        return back()->with('success','CV berhasil diunggah: '.$cv->file_name);
    }
    public function uploadApplicantPhoto(Request $request) {
        abort_unless(auth()->user()->isPelamar(), 403);
        $request->validate(['photo'=>'required|image|mimes:jpg,jpeg,png,webp|max:2048']);
        $profile = auth()->user()->applicantProfile ?? auth()->user()->applicantProfile()->create([]);
        if ($profile->photo) Storage::disk('public')->delete($profile->photo);
        $source = $request->file('photo')->store('applicant-photos/source','public');
        $profile->update(['photo'=>$source]);
        // Simpan langsung agar upload tidak menunggu model AI lokal.
        $profile->update(['photo'=>$source]);
        return back()->with('success','Foto profil berhasil diperbarui.');
    }
    public function downloadOwn(Cv $cv) {
        abort_unless($cv->user_id===auth()->id() || auth()->user()->isAdmin() || auth()->user()->isHrd(),403);
        abort_unless(Storage::disk('public')->exists($cv->file_path),404,'File CV tidak ditemukan.');
        return Storage::disk('public')->download($cv->file_path, $cv->file_name);
    }
    public function deleteCv(Cv $cv) {
        abort_unless($cv->user_id===auth()->id() || auth()->user()->isAdmin(),403);
        Storage::disk('public')->delete($cv->file_path); $cv->delete();
        return back()->with('success','CV dihapus.');
    }
}
