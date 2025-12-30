<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Eligibility Result</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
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
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
            padding: 40px;
            max-width: 650px;
            width: 100%;
            position: relative;
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logout-btn {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 9999;
        }

        .btn-logout {
            background: #f3f4f6;
            color: #374151;
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .btn-logout:hover {
            background: #e5e7eb;
        }

        .title {
            font-weight: 700;
            color: #1f2937;
            text-align: center;
        }

        .subtitle {
            text-align: center;
            color: #6b7280;
            margin-bottom: 30px;
        }

        .score-box {
            background: #f8fafc;
            border-radius: 14px;
            padding: 20px;
            text-align: center;
            margin-bottom: 25px;
        }

        .score {
            font-size: 36px;
            font-weight: 700;
            color: #4f46e5;
        }

        .progress {
            height: 12px;
            border-radius: 10px;
            background-color: #e5e7eb;
        }

        .progress-bar {
            background: linear-gradient(90deg, #6366f1, #22d3ee);
            border-radius: 10px;
        }

        .status {
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            margin-top: 20px;
        }

        .status.success {
            color: #16a34a;
        }

        .status.fail {
            color: #dc2626;
        }

        .section-title {
            font-weight: 600;
            margin-top: 30px;
            margin-bottom: 12px;
            color: #374151;
        }

        .tag {
            display: inline-block;
            background: #eef2ff;
            color: #4338ca;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 14px;
            margin: 5px 5px 0 0;
        }

        .btn-start {
            background: linear-gradient(90deg, #4f46e5, #6366f1);
            color: #ffffff;
            border-radius: 12px;
            padding: 12px 28px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .btn-start:hover {
            color: #ffffff;
        }
    </style>
</head>
<body>

<div class="result-card">

    <!-- 🔐 Sign Out -->
    <div class="logout-btn">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Sign Out</button>
        </form>
    </div>

    <h2 class="title">Assessment Eligibility Result</h2>
    <p class="subtitle">Based on your resume evaluation</p>

    <!-- Score -->
    <div class="score-box">
        <div class="score">{{ $totalPoints }} / 50</div>
        <small class="text-muted">Total Score</small>

        <div class="progress mt-3">
            <div class="progress-bar"
                 style="width: {{ min(100, ($totalPoints / 50) * 100) }}%">
            </div>
        </div>
    </div>

    <!-- Status -->
    @if($eligible)
        <div class="status success">
            ✅ Congratulations! You are eligible for the assessment
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('instructions') }}" class="btn-start">
                Start Assessment → Instructions
            </a>
        </div>
    @else
        <div class="status fail">
            ❌ You are not eligible at this time
        </div>
    @endif

    <!-- Matched Skills -->
    <div>
        <div class="section-title">Matched Skills</div>
        @forelse($matchedSkills as $skill)
            <span class="tag">{{ $skill }}</span>
        @empty
            <p class="text-muted">No matching skills found</p>
        @endforelse
    </div>

    <!-- Matched Degrees -->
    <div>
        <div class="section-title">Matched Qualifications</div>
        @forelse($matchedDegrees as $degree)
            <span class="tag">{{ $degree }}</span>
        @empty
            <p class="text-muted">No matching qualifications found</p>
        @endforelse
    </div>

</div>

</body>
</html>
