<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ResumeController extends Controller
{
    /**
     * Display all resumes with search & filter
     */
   public function index(Request $request)
{
    $resumes = Resume::with(['user.examResult'])
        ->when($request->search, function ($q) use ($request) {
            $q->whereHas('user', function ($u) use ($request) {
                $u->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        })
        ->latest()
        ->paginate(10);

    return view('admin.resumes.index', compact('resumes'));
}


    /**
     * Show single resume
     */
    public function show($id)
    {
        $resume = Resume::findOrFail($id);
        return view('admin.resumes.show', compact('resume'));
    }

    /**
     * Delete resume
     */
    public function destroy($id)
    {
        Resume::findOrFail($id)->delete();

        return redirect()
            ->route('resumes.index')
            ->with('success', 'Resume deleted successfully');
    }

    /**
     * Download resume as PDF
     */
    public function downloadPdf($id)
    {
        $resume = Resume::findOrFail($id);

        $pdf = Pdf::loadView('admin.resumes.pdf', compact('resume'));
        return $pdf->download('resume_' . $resume->id . '.pdf');
    }
}
