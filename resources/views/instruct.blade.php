<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Assessment Instructions</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary: #6366f1;
    --danger: #dc2626;
    --success: #16a34a;
    --warning: #f59e0b;
    --text-main: #1e293b;
    --text-muted: #64748b;
    --bg-body: #f8fafc;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: var(--bg-body);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

/* Main Card */
.instructions-card {
    background: #fff;
    max-width: 700px;
    width: 92%;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}

/* Header */
.instructions-header {
    text-align: center;
    margin-bottom: 30px;
}

.instructions-header h1 {
    font-size: 2rem;
    font-weight: 700;
    background: linear-gradient(90deg, var(--primary), #ec4899);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 10px;
}

.instructions-header p {
    color: var(--text-muted);
    font-size: 0.95rem;
}

/* Section */
.section {
    margin-bottom: 25px;
}

.section h3 {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--text-main);
    margin-bottom: 10px;
}

.section ul {
    padding-left: 20px;
    margin: 0;
}

.section ul li {
    font-size: 0.9rem;
    color: var(--text-muted);
    margin-bottom: 8px;
    line-height: 1.5;
}

/* Alerts */
.alert {
    padding: 14px;
    border-radius: 12px;
    font-size: 0.9rem;
    margin-bottom: 20px;
}

.alert-warning {
    background: #fffbeb;
    border: 1px solid #fde68a;
    color: #92400e;
}

.alert-danger {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: var(--danger);
}

/* Footer */
.footer {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    margin-top: 30px;
}

/* Checkbox */
.footer label {
    font-size: 0.9rem;
    color: var(--text-main);
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Button */
.start-btn {
    width: 100%;
    padding: 16px;
    background: var(--primary);
    color: #fff;
    font-weight: 600;
    font-size: 1rem;
    border: none;
    border-radius: 14px;
    cursor: pointer;
    transition: 0.3s ease;
}

.start-btn:hover {
    background: #4f46e5;
}
</style>
</head>

<body>

<div class="instructions-card">

    <!-- Header -->
    <div class="instructions-header">
        <h1>Assessment Instructions</h1>
        <p>Please read all instructions carefully before starting the assessment</p>
    </div>

    <!-- Timing Rules -->
    <div class="section">
        <h3>⏱ Timing & Submission</h3>
        <ul>
            <li>Total duration of the assessment is <strong>60 minutes</strong>.</li>
            <li>The timer starts immediately after clicking <strong>Start Assessment</strong>.</li>
            <li>Once time is over, the test will be submitted automatically.</li>
            <li>No extra time will be provided under any circumstances.</li>
        </ul>
    </div>

    <!-- General Instructions -->
    <div class="section">
        <h3>📝 General Instructions</h3>
        <ul>
            <li>Ensure a stable internet connection throughout the test.</li>
            <li>Do not refresh, close, or navigate away from the test page.</li>
            <li>Each question carries equal marks unless stated otherwise.</li>
            <li>Attempt all questions before submitting.</li>
        </ul>
    </div>

    <!-- Malpractice -->
    <div class="alert alert-danger">
        🚫 <strong>Malpractice Warning:</strong>
        Any form of cheating, tab switching, screen sharing, or use of external help will result in immediate disqualification.
    </div>

    <!-- System Guidelines -->
    <div class="alert alert-warning">
        ⚠️ <strong>System Instructions:</strong>
        Use a laptop or desktop. Mobile devices are not recommended for this assessment.
    </div>

    <!-- Footer -->
    <div class="footer">
        <label>
            <input type="checkbox" required>
            I have read and understood all the instructions
        </label>

        <div class="text-center mt-4">
            <a href="{{ route('test.start') }}" class="btn-start">
                Start Assessment
            </a>
        </div>
    </div>

</div>

</body>
</html>
