<!DOCTYPE html>
<html>
<head>
    <title>Assessment Result</title>
    <style>
        body {
            font-family: Inter, sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }
        .box {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            max-width: 800px;
            margin: auto;
        }
        h2 {
            margin-bottom: 20px;
        }
        p {
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
<div class="box">
    <h2>Your Answers</h2>
    <div id="result"></div>
</div>

<script>
    const answers = JSON.parse(localStorage.getItem("examAnswers"));
    const resultDiv = document.getElementById("result");

    for (let q in answers) {
        resultDiv.innerHTML += `<p><strong>${q}:</strong> ${answers[q]}</p>`;
    }
</script>
</body>
</html>
        <!-- Questions will be dynamically inserted here -->
    </form>

    <button class="submit-btn" onclick="submitExam()">Submit Exam</button>