<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Resume;
use Illuminate\Support\Facades\Auth;

class ResumeController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'resume' => 'required|mimes:pdf,docx|max:2048'
        ]);

        $file = $request->file('resume');

        // Store file
        $path = $file->store('resumes', 'public');

        // Send file to FastAPI
        $response = Http::attach(
            'resume',
            file_get_contents($file->getRealPath()),
            $file->getClientOriginalName()
        )->post('http://host.docker.internal:8003/parse-resume');

        $data = $response->json();

        $resumeText = $data['text'] ?? '';

        // 🔴 THIS WAS MISSING
       $resume = Resume::create([
    'user_id'   => Auth::id(),          // ✅ THIS FIXES THE ERROR
    'email'     => Auth::user()->email,
    'file_path'=> $path,
    'text'     => $resumeText,
]);


        return redirect()->route('resume.eligibility', $resume->id);
    }
}
