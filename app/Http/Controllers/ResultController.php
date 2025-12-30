<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExamResult;
use App\Models\ExamQuestion;
use Barryvdh\DomPDF\Facade\Pdf; // Install barryvdh/laravel-dompdf for PDF export

class ResultController extends Controller
{
    public function show($resultId)
    {
        $result = ExamResult::with('user')->findOrFail($resultId);

        $questions = ExamQuestion::all();

        $userAnswers = $result->answers;
        $evaluation  = $result->evaluation;

        // Calculate additional metrics
        $correctCount = collect($evaluation)->filter(fn($val) => $val)->count();
        $incorrectCount = count($evaluation) - $correctCount;
        $totalQuestions = count($questions);
        $percentage = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) : 0;

        return view('summary', compact(
            'result', 'questions', 'userAnswers', 'evaluation',
            'correctCount', 'incorrectCount', 'totalQuestions', 'percentage'
        ));
    }

    // PDF download
    public function downloadPdf($resultId)
{
    $result = ExamResult::with('user')->findOrFail($resultId);
    $percentage = $result->total_questions > 0
        ? round(($result->correct / $result->total_questions) * 100, 2)
        : 0;

    $pdf = Pdf::loadView('summary-pdf', [
        'result' => $result,
        'percentage' => $percentage,
    ]);

    return $pdf->download('result_summary_'.$result->user->id.'.pdf');
}
}
