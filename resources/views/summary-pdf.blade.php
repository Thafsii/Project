<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Result Summary PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Assessment Result Summary</h1>

    <p><strong>Candidate Name:</strong> {{ $result->user->name }}</p>
    <p><strong>Candidate ID:</strong> {{ $result->user->id }}</p>
    <p><strong>Score:</strong> {{ $result->correct }} / {{ $result->total_questions }}</p>
    <p><strong>Percentage:</strong> {{ $percentage }}%</p>
    <p><strong>Status:</strong> {{ $result->status }}</p>

    <table>
        <thead>
            <tr>
                <th>Total Questions</th>
                <th>Correct Answers</th>
                <th>Wrong Answers</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $result->total_questions }}</td>
                <td>{{ $result->correct }}</td>
                <td>{{ $result->total_questions - $result->correct }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
