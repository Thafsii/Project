<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// Import your models
use App\Models\User;
use App\Models\Resume;
use App\Models\ExamResult;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard with statistics and latest activities
     */
    public function index()
    {
        // 1️⃣ User statistics
        $totalUsers = User::count();
        $recentUsers = User::latest()->limit(5)->get(); // Last 5 registered users

        // 2️⃣ Resume statistics
        $totalResumes = Resume::count();
        $recentResumes = Resume::latest()->limit(5)->get();

        // 3️⃣ Exam results summary
        $totalResults = ExamResult::count();
        $passedCount = ExamResult::where('correct', '>=', 10)->count(); // Assuming pass mark is 10
        $failedCount = $totalResults - $passedCount;

        // 4️⃣ Optional: calculate pass rate percentage
        $passRate = $totalResults > 0 ? round(($passedCount / $totalResults) * 100, 2) : 0;

        // 5️⃣ Prepare data for charts (example: last 7 days exam results)
        $last7DaysResults = ExamResult::where('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        // Pass all data to the dashboard view
        return view('admin.dashboard', compact(
            'totalUsers',
            'recentUsers',
            'totalResumes',
            'recentResumes',
            'totalResults',
            'passedCount',
            'failedCount',
            'passRate',
            'last7DaysResults'
        ));
    }
}
