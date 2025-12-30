<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Upload</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary: #6366f1;
            --secondary: #ec4899;
            --success: #10b981;
            --danger: #dc2626;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --bg-body: #f8fafc;
        }

        body {
            background-color: var(--bg-body);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', sans-serif;
        }

        /* The Form Container */
        .resume-form {
            max-width: 500px;
            width: 90%;
            padding: 40px;
            border-radius: 24px;
            background: #ffffff;
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            border: 1px solid rgba(0,0,0,0.05);
            text-align: center;
        }

        /* Header Styling */
        .form-header h2 {
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 8px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-header p {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-bottom: 30px;
        }

        /* Upload Box / Drop Zone */
        .upload-container {
            position: relative;
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            padding: 35px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #fcfdfe;
            margin-bottom: 25px;
        }

        .upload-container:hover, .upload-container.drag-over {
            border-color: var(--primary);
            background: #f1f5f9;
            transform: translateY(-2px);
        }

        /* Visual Error State for Input */
        .upload-container.is-invalid {
            border-color: var(--danger);
            background: #fef2f2;
        }

        .icon-box {
            width: 54px;
            height: 54px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 8px 15px rgba(99, 102, 241, 0.2);
        }

        .main-text {
            display: block;
            font-weight: 600;
            color: var(--text-main);
        }

        .file-info-text {
            font-size: 0.85rem;
            color: var(--primary);
            margin-top: 8px;
            display: block;
            font-weight: 500;
        }

        /* Hidden Original Input */
        #resume { display: none; }

        /* Progress Bar Animation */
        .progress-wrapper {
            display: none;
            margin-top: 20px;
        }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transition: width 0.3s ease;
        }

        .progress-status {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 8px;
            display: block;
        }

        /* Laravel Error Message */
        .error-message {
            color: var(--danger);
            font-size: 0.8rem;
            margin: -15px 0 20px;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Submit Button */
        .btn-upload {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
        }

        .btn-upload:hover {
            background: #4f46e5;
            transform: translateY(-2px);
        }

        .btn-upload:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            box-shadow: none;
        }

        /* Alerts (Flash Messages) */
        .alert {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alert-danger { background: #fef2f2; color: var(--danger); border: 1px solid #fecaca; }
        .alert-success { background: #f0fdf4; color: var(--success); border: 1px solid #bbf7d0; }
        /* Top Bar */
.top-bar {
    position: fixed;
    top: 20px;
    right: 30px;
    display: flex;
    align-items: center;
    gap: 14px;
    z-index: 1000;
}

.user-text {
    font-size: 0.85rem;
    color: var(--text-muted);
}

/* Logout Button */
.logout-btn {
    background: #fff;
    color: var(--danger);
    border: 1px solid #fecaca;
    padding: 8px 14px;
    border-radius: 10px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}

.logout-btn:hover {
    background: #fef2f2;
    transform: translateY(-1px);
}


    </style>
</head>
<body>
    <!-- Top Header -->
<div class="top-bar">
    <span class="user-text">
        Logged in as <strong>{{ Auth::user()->name }}</strong>
    </span>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn">
            <i data-lucide="log-out" size="16"></i>
            Sign Out
        </button>
    </form>
</div>




<form action="{{ route('resume.upload') }}" method="POST" enctype="multipart/form-data" class="resume-form" id="main-form">
    @csrf

    @if(session('error'))
        <div class="alert alert-danger">
            <i data-lucide="alert-circle" size="18"></i> {{ session('error') }}
        </div>
    @endif

    <div class="form-header">
        <h2>Upload Your Resume</h2>
        <p>Accepted formats: <strong>PDF</strong> or <strong>DOCX</strong> (Max size: 2MB)</p>
    </div>

    <div class="upload-container {{ $errors->has('resume') ? 'is-invalid' : '' }}" id="drop-zone" onclick="document.getElementById('resume').click()">
        <div class="icon-box">
            <i data-lucide="upload-cloud"></i>
        </div>
        <div class="upload-text">
            <span class="main-text">Click to upload or drag and drop</span>
            <span class="file-info-text" id="file-name-display">No file selected</span>
        </div>
        
        <input type="file" name="resume" id="resume" required accept=".pdf,.docx">
        
        <div class="progress-wrapper" id="progress-wrapper">
            <div class="progress-bar">
                <div class="progress-fill" id="progress-fill"></div>
            </div>
            <span class="progress-status" id="progress-status">Processing...</span>
        </div>
    </div>

    @error('resume')
        <div class="error-message">
            <i data-lucide="info" size="14"></i> {{ $message }}
        </div>
    @enderror

    <button type="submit" class="btn-upload" id="submit-btn">
        <i data-lucide="check-circle-2" size="18"></i>
        <span>Upload Resume</span>
    </button>
</form>

<script>
    lucide.createIcons();

    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('resume');
    const fileNameDisplay = document.getElementById('file-name-display');
    const progressWrapper = document.getElementById('progress-wrapper');
    const progressFill = document.getElementById('progress-fill');
    const progressStatus = document.getElementById('progress-status');
    const submitBtn = document.getElementById('submit-btn');

    // Handle Visual Drag states
    ['dragenter', 'dragover'].forEach(eName => {
        dropZone.addEventListener(eName, (e) => { e.preventDefault(); dropZone.classList.add('drag-over'); });
    });
    ['dragleave', 'drop'].forEach(eName => {
        dropZone.addEventListener(eName, (e) => { e.preventDefault(); dropZone.classList.remove('drag-over'); });
    });

    // File Selection
    dropZone.addEventListener('drop', (e) => {
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            processFile(e.dataTransfer.files[0]);
        }
    });

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length) processFile(e.target.files[0]);
    });

    function processFile(file) {
        // Simple Client-side check
        if(file.size > 2 * 1024 * 1024) {
            alert("File too large! Max 2MB.");
            return;
        }

        fileNameDisplay.textContent = "Selected: " + file.name;
        progressWrapper.style.display = 'block';
        submitBtn.disabled = true;
        
        let prog = 0;
        let timer = setInterval(() => {
            prog += 20;
            progressFill.style.width = prog + '%';
            if(prog >= 100) {
                clearInterval(timer);
                progressStatus.textContent = "Ready!";
                progressStatus.style.color = "var(--success)";
                submitBtn.disabled = false;
            }
        }, 200);
        lucide.createIcons();

    }
</script>
</body>
</html>