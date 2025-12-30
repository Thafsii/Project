<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Resume;
use App\Models\ResumeEligibility;
use App\Models\ExamResult;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1️⃣ Find resume using user email
        $resume = Resume::where('email', $user->email)->first();

        // 2️⃣ Get eligibility only if resume exists
        $eligibility = null;
        if ($resume) {
            $eligibility = ResumeEligibility::where('resume_id', $resume->id)->first();
        }

        // 3️⃣ Get exam results for logged-in user
        $examResults = ExamResult::where('user_id', $user->id)
                            ->latest()
                            ->get();

        return view('user-page', compact(
            'user',
            'eligibility',
            'examResults'
        ));
    }
}
