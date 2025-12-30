<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assessment Instructions</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Reset & base */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: 80px auto;
            background-color: #fff;
            padding: 50px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        h1 {
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 20px;
            color: #1a1a1a;
        }

        p.intro {
            font-size: 1rem;
            margin-bottom: 30px;
            color: #555;
        }

        ul.instructions {
            list-style: none;
            margin-bottom: 40px;
        }

        ul.instructions li {
            position: relative;
            padding-left: 30px;
            margin-bottom: 15px;
            font-size: 1rem;
            color: #444;
        }

        ul.instructions li::before {
            content: '✔';
            position: absolute;
            left: 0;
            top: 0;
            color: #2a9d8f;
            font-weight: 700;
        }

        .btn-start {
            display: inline-block;
            background-color: #2a9d8f;
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
            padding: 14px 35px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-start:hover {
            background-color: #21867a;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
                margin: 50px 20px;
            }

            h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Assessment Instructions</h1>
        <p class="intro">Please read the instructions carefully before starting the assessment. Make sure you are in a distraction-free environment and have a stable internet connection.</p>

        <ul class="instructions">
            <li>Total number of questions: 10</li>
            <li>Time duration: 30 minutes</li>
            <li>Each question carries 1 mark</li>
            <li>No negative marking</li>
            <li>Ensure all answers are submitted before the time ends</li>
            <li>Click "Start Assessment" when you are ready</li>
        </ul>

        <a href="{{ route('exam') }}" class="btn-start">
    Start Assessment
</a>

    </div>
</body>
</html>
