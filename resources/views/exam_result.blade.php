<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exam Result</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f7faff, #eef2ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .result-card {
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            padding: 40px;
            max-width: 650px;
            width: 100%;
        }
        .score { font-size: 36px; font-weight: 700; color: #4f46e5; }
        .status.success { color: #16a34a; }
        .status.fail { color: #dc2626; }
        .section-title { font-weight: 600; margin-top: 30px; margin-bottom: 12px; color: #374151; }
    </style>
</head>
<body>

<div class="result-card">
    <h2 class="title">Exam Result</h2>
    <p class="subtitle">Here’s how you performed</p>

    <div class="score-box text-center mb-4">
        <div class="score">{{ $correct }} / {{ count($questions) }}</div>
        <small class="text-muted">Correct Answers</small>
        <div class="progress mt-3">
            <div class="progress-bar" style="width: {{ ($correct / count($questions)) * 100 }}%;"></div>
        </div>
    </div>

    @if($correct / count($questions) >= 0.5)
        <div class="status success">✅ Great job! You passed the exam.</div>
    @else
        <div class="status fail">❌ You did not pass this time. Try again!</div>
    @endif

    <div class="mt-4">
        <div class="section-title">Question Review</div>
        @foreach($questions as $q)
            <p><strong>{{ $loop->iteration }}. {{ $q->question }}</strong></p>
            <p>Your answer: {{ $evaluation['q'.$q->id] == 'correct' ? 'Correct' : 'Wrong' }} (Correct: {{ $q->correct_answer }})</p>
            <hr>
        @endforeach
    </div>

</div>

</body>
</html>
