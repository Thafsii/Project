<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assessment Exam</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary:#6366f1;
    --success:#16a34a;
    --warning:#f59e0b;
    --danger:#dc2626;
    --bg:#f4f6f9;
    --card:#ffffff;
    --text:#1e293b;
    --muted:#64748b;
}
body.dark {
    --bg:#0f172a;
    --card:#1e293b;
    --text:#f8fafc;
    --muted:#94a3b8;
}
* { box-sizing:border-box; }
body {
    margin:0;
    font-family:'Inter', sans-serif;
    background:var(--bg);
    color:var(--text);
}
.exam-wrapper {
    display:grid;
    grid-template-columns: 1fr;
    max-width:900px;
    margin:30px auto;
    padding:0 16px;
}
.exam-container {
    background:var(--card);
    padding:30px;
    border-radius:16px;
    box-shadow:0 15px 35px rgba(0,0,0,0.1);
}
.question { display:none; }
.question.active { display:block; }
.option {
    display:flex;
    gap:10px;
    padding:14px;
    border-radius:12px;
    border:2px solid #e5e7eb;
    margin-bottom:12px;
    cursor:pointer;
}
.option.selected {
    border-color:var(--primary);
    background:#eef2ff;
}
.timer {
    font-weight:700;
    color:var(--danger);
    float:right;
}
</style>
</head>

<body>

<div class="exam-wrapper">
<div class="exam-container">

<h1>Assessment Exam <span class="timer">⏱ <span id="time">00:00</span></span></h1>

<form method="POST" action="{{ route('test.submit') }}" id="examForm">
@csrf

@foreach($questions as $index => $q)
<div class="question {{ $index===0?'active':'' }}" data-index="{{ $index }}">
    <p><strong>{{ $index+1 }}.</strong> {{ $q->question }}</p>

    @foreach(json_decode($q->options) as $option)
    <label class="option">
        <input type="radio" name="q{{ $q->id }}" value="{{ $option }}">
        {{ $option }}
    </label>
    @endforeach
</div>
@endforeach

<button type="submit">Submit Exam</button>
</form>

</div>
</div>

<!-- ================= SAFE REFRESH FLAG ================= -->
<script>
const SAFE_RELOAD_KEY = 'exam_safe_reload';

window.addEventListener('beforeunload', () => {
    localStorage.setItem(SAFE_RELOAD_KEY, '1');
});

window.addEventListener('load', () => {
    setTimeout(() => localStorage.removeItem(SAFE_RELOAD_KEY), 1000);
});

function isSafeReload() {
    return localStorage.getItem(SAFE_RELOAD_KEY) === '1';
}
</script>

<!-- ================= ANSWER PERSISTENCE ================= -->
<script>
const ANSWER_KEY = 'exam_answers';
const CURRENT_Q_KEY = 'exam_current_q';
const savedAnswers = JSON.parse(localStorage.getItem(ANSWER_KEY) || '{}');
const questions = document.querySelectorAll('.question');

questions.forEach((q, i) => {
    q.querySelectorAll('input').forEach(input => {
        if (savedAnswers[input.name] === input.value) {
            input.checked = true;
            input.closest('.option').classList.add('selected');
        }

        input.addEventListener('change', () => {
            savedAnswers[input.name] = input.value;
            localStorage.setItem(ANSWER_KEY, JSON.stringify(savedAnswers));

            q.querySelectorAll('.option').forEach(o => o.classList.remove('selected'));
            input.closest('.option').classList.add('selected');

            localStorage.setItem(CURRENT_Q_KEY, i);
        });
    });
});

const lastQ = localStorage.getItem(CURRENT_Q_KEY);
if (lastQ !== null) {
    questions.forEach(q => q.classList.remove('active'));
    questions[lastQ].classList.add('active');
}

document.getElementById('examForm').addEventListener('submit', () => {
    localStorage.removeItem(ANSWER_KEY);
    localStorage.removeItem(CURRENT_Q_KEY);
    localStorage.removeItem('exam_end_time');
});
</script>

<!-- ================= TIMER (REFRESH SAFE) ================= -->
<script>
const EXAM_DURATION = 5 * 60;
const TIMER_KEY = 'exam_end_time';

if (!localStorage.getItem(TIMER_KEY)) {
    localStorage.setItem(TIMER_KEY, Date.now() + EXAM_DURATION * 1000);
}

const timerEl = document.getElementById('time');

setInterval(() => {
    const remain = Math.floor((localStorage.getItem(TIMER_KEY) - Date.now()) / 1000);
    if (remain <= 0) document.getElementById('examForm').submit();

    timerEl.textContent =
        `${String(Math.floor(remain/60)).padStart(2,'0')}:${String(remain%60).padStart(2,'0')}`;
}, 1000);
</script>

<!-- ================= MALPRACTICE SYSTEM ================= -->
<script>
let violations = 0;
const MAX_VIOLATIONS = 3;
let terminated = false;

/* Warning Banner */
const warning = document.createElement('div');
warning.style.cssText = `
position:fixed;top:0;left:0;right:0;
background:#dc2626;color:white;
padding:10px;text-align:center;
display:none;z-index:9999;
`;
warning.innerHTML = `⚠️ Malpractice detected: <span id="vCount">0</span> / ${MAX_VIOLATIONS}`;
document.body.appendChild(warning);

function addViolation(reason){
    if (terminated) return;
    violations++;
    warning.style.display = 'block';
    document.getElementById('vCount').innerText = violations;

    console.warn('Violation:', reason);

    if (violations >= MAX_VIOLATIONS){
        terminated = true;
        alert('Maximum malpractice violations. Exam will be submitted.');
        document.getElementById('examForm').submit();
    }
}

/* Copy / Paste / Right click */
['copy','paste','cut','contextmenu'].forEach(e =>
    document.addEventListener(e, ev => {
        ev.preventDefault();
        addViolation(e.toUpperCase());
    })
);

/* Keyboard shortcuts */
document.addEventListener('keydown', e => {
    if (
        (e.ctrlKey && ['c','v','x','s','p','a'].includes(e.key.toLowerCase())) ||
        e.key === 'F12' ||
        (e.ctrlKey && e.shiftKey && ['i','j','c'].includes(e.key.toLowerCase()))
    ){
        e.preventDefault();
        addViolation('KEYBOARD');
    }
});

/* Tab switch */
document.addEventListener('visibilitychange', () => {
    if (document.hidden && !isSafeReload()) {
        addViolation('TAB SWITCH');
    }
});

/* Window blur */
window.addEventListener('blur', () => {
    if (!isSafeReload()) {
        addViolation('WINDOW BLUR');
    }
});
</script>

</body>
</html>
