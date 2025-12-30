<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Resume PDF</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.6;
        }
        h1 {
            font-size: 20px;
            margin-bottom: 10px;
        }
        .section {
            margin-bottom: 15px;
        }
        .label {
            font-weight: bold;
        }
        .box {
            border: 1px solid #ccc;
            padding: 10px;
        }
    </style>
</head>
<body>

    <h1>Resume</h1>

    <div class="section">
        <span class="label">Name:</span>
        {{ $resume->user->name ?? 'N/A' }}
    </div>

    <div class="section">
        <span class="label">Email:</span>
        {{ $resume->email }}
    </div>

    <div class="section">
        <span class="label">Eligibility:</span>
        {{ ucfirst($resume->eligibility_status ?? 'N/A') }}
    </div>

    <div class="section">
        <span class="label">Score:</span>
        {{ $resume->score ?? 'N/A' }}
    </div>

    <div class="section box">
        <span class="label">Parsed Resume Text:</span><br>
        {!! nl2br(e($resume->text)) !!}
    </div>

</body>
</html>
