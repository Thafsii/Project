<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExamQuestion;
use App\Models\ExamResult;
use Illuminate\Support\Facades\Auth;

class TestController extends Controller
{
    public function start()
    {
        // 🔒 Generate random questions ONLY once
        if (!session()->has('exam_questions')) {
            $questionIds = ExamQuestion::inRandomOrder()
                ->limit(20)
                ->pluck('id')
                ->toArray();

            session([
                'exam_questions' => $questionIds,
                'exam_start_time' => now()
            ]);
        }

        // 🔁 Always load same questions in same order
        $questions = ExamQuestion::whereIn(
            'id',
            session('exam_questions')
        )->get();

        return view('exam', compact('questions'));
    }

    public function submit(Request $request)
    {
        $questionIds = session('exam_questions', []);

        if (empty($questionIds)) {
            return redirect()->route('test.start')
                ->with('error', 'Exam session expired.');
        }

        $questions = ExamQuestion::whereIn('id', $questionIds)->get();

        $answers = [];
        $evaluation = [];
        $correct = 0;

        foreach ($questions as $question) {
            $qid = $question->id;
            $userAnswer = $request->input("q{$qid}");

            // Store answer
            $answers[$qid] = $userAnswer;

            // Evaluate
            if ($userAnswer !== null && $userAnswer === $question->correct_answer) {
                $evaluation[$qid] = true;
                $correct++;
            } else {
                $evaluation[$qid] = false;
            }
        }

        // ✅ Save exam result
        $result = ExamResult::create([
            'user_id'         => Auth::id(),
            'correct'         => $correct,
            'total_questions' => count($questions),
            'answers'         => $answers,
            'evaluation'      => $evaluation,
        ]);

        // 🧹 Clear exam session AFTER submit
        session()->forget(['exam_questions', 'exam_start_time']);

        return redirect()->route('summary', $result->id);
    }
}
