<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result Summary</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .card-shadow {
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .progress-bar {
            transition: width 1s ease-in-out;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white card-shadow rounded-2xl w-full max-w-3xl p-10">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800">Assessment Result Summary</h1>
            <p class="text-gray-500 mt-2">Overall Candidate Performance</p>
        </div>

        <!-- Candidate Info -->
        <div class="grid grid-cols-2 gap-6 mb-8 text-gray-700">
            <div>
                <p class="font-semibold">Candidate Name</p>
                <p class="text-lg font-medium">{{ $result->user->name }}</p>
            </div>
            <div>
                <p class="font-semibold">Candidate ID</p>
                <p class="text-lg font-medium">{{ $result->user_id }}</p>
            </div>
            <div>
                <p class="font-semibold">Time Taken</p>
                <p class="text-lg font-medium">{{ $result->time_taken ?? 'N/A' }} mins</p>
            </div>
            <div>
                <p class="font-semibold">Result</p>
                <span class="px-4 py-2 rounded-full text-white {{ $percentage >= 50 ? 'bg-green-500' : 'bg-red-500' }}">
                    {{ $percentage >= 50 ? 'Pass' : 'Fail' }}
                </span>
            </div>
        </div>

        <!-- Score -->
        <div class="mb-8">
            <div class="bg-gray-100 rounded-xl p-6 flex flex-col md:flex-row items-center justify-between">
                <div class="mb-4 md:mb-0">
                    <p class="font-semibold text-gray-600">Score</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $correctCount }} / {{ $totalQuestions }}</p>
                </div>
                <div class="w-full md:w-1/2">
                    <p class="font-semibold text-gray-600">Percentage</p>
                    <div class="w-full bg-gray-300 rounded-full h-6 mt-2 overflow-hidden">
                        <div class="bg-blue-500 h-6 rounded-full progress-bar" style="width: {{ $percentage }}%"></div>
                    </div>
                    <p class="text-gray-800 font-semibold mt-1">{{ $percentage }}%</p>
                </div>
            </div>
        </div>

        <!-- Footer / Analytics (Optional) -->
        <!-- Buttons Container -->
<div class="text-center mt-4 flex justify-center gap-4">
    <!-- Download PDF -->
    <a href="{{ route('result.download', $result->id) }}" class="px-6 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition">
        Download PDF
    </a>

    <!-- User Page -->
    <a href="{{ route('user.page') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">
        Go to User Page
    </a>
</div>

        </div>
    </div>

</body>
</html>



