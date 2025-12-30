<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Assessment | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #64748b;
            --success: #22c55e;
            --danger: #ef4444;
            --background: #f8fafc;
            --card-bg: #ffffff;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--background);
            color: #1e293b;
            overflow-x: hidden;
        }

        .wrapper { display: flex; min-height: 100vh; }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            background: #fff;
            border-right: 1px solid #e2e8f0;
            padding: 2rem 1.5rem;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        .nav-link {
            color: var(--secondary);
            padding: 0.8rem 1rem;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
        }

        #content {
            margin-left: var(--sidebar-width);
            width: 100%;
            padding: 2.5rem;
        }

        .glass-card {
            background: var(--card-bg);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }

        /* Circular progress */
        .progress-circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            background: radial-gradient(closest-side, white 79%, transparent 80% 100%);
            position: relative;
        }

        .progress-circle span {
            position: absolute;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary);
        }

        .progress-circle::before {
            content: '';
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: conic-gradient(var(--primary) 0%, #e2e8f0 0%);
            position: absolute;
            top: 0;
            left: 0;
            animation: fillProgress 1.5s ease-out forwards;
        }

        @keyframes fillProgress {
            from { background: conic-gradient(var(--primary) 0%, #e2e8f0 0%); }
            to { background: conic-gradient(var(--primary) var(--progress), #e2e8f0 0%); }
        }

        .skill-tag {
            background: #eef2ff;
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            margin: 4px;
            transition: 0.3s;
        }

        .skill-tag:hover {
            transform: scale(1.1);
            background-color: #c7d2fe;
            color: #1e293b;
        }

        .btn-logout {
            background: #fff;
            border: 1px solid #fee2e2;
            color: #ef4444;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-logout:hover { background: #fef2f2; }

        @media (max-width: 768px) {
            #sidebar { display: none; }
            #content { margin-left: 0; padding: 1.5rem; }
        }
    </style>
</head>
<body>
<div class="wrapper">
    <nav id="sidebar">
        <h4 class="mb-5 fw-bold text-primary"><i class="fas fa-rocket me-2"></i>SkillUp</h4>
        <div class="nav flex-column">
            <a href="#" class="nav-link active"><i class="fas fa-th-large me-2"></i> Dashboard</a>
            <a href="#" class="nav-link"><i class="fas fa-file-alt me-2"></i> My Assessments</a>
            <a href="#" class="nav-link"><i class="fas fa-graduation-cap me-2"></i> Learning Path</a>
            <a href="#" class="nav-link"><i class="fas fa-user-circle me-2"></i> Profile</a>
            <a href="#" class="nav-link"><i class="fas fa-cog me-2"></i> Settings</a>
        </div>
        <div class="mt-auto pt-5">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-logout w-100"><i class="fas fa-sign-out-alt me-2"></i> Sign Out</button>
            </form>
        </div>
    </nav>

    <div id="content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold mb-1">Hello, {{ $user->name }}! 👋</h2>
                <p class="text-secondary">{{ $user->email }}</p>
            </div>
            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6366f1&color=fff" class="rounded-circle shadow-sm" width="50" alt="Profile">
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="glass-card text-center">
                    <h5 class="fw-bold mb-4">Overall Eligibility</h5>
                    <div class="progress-circle" style="--progress: {{ $eligibility->total_points ?? 0 }}%">
                        <span>{{ $eligibility->total_points ?? 0 }}%</span>
                    </div>
                    <p class="text-secondary small mb-3">Target Pass: {{ $eligibility->pass_mark ?? 0 }} pts</p>
                    <span class="badge {{ ($eligibility->eligible ?? false) ? 'bg-success' : 'bg-danger' }} p-2 px-3 rounded-pill">
                        {{ ($eligibility->eligible ?? false) ? 'Ready for Hire' : 'Needs Improvement' }}
                    </span>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="glass-card h-100">
                    <h5 class="fw-bold mb-4">Key Qualifications</h5>
                    <div class="mb-4">
                        <label class="text-secondary small d-block mb-2">Matched Skills</label>
                        @forelse($eligibility->matched_skills ?? [] as $skill)
                            <span class="skill-tag"><i class="fas fa-check-circle me-1"></i> {{ $skill }}</span>
                        @empty
                            <p class="text-muted small">No skills matched yet.</p>
                        @endforelse
                    </div>
                    <div>
                        <label class="text-secondary small d-block mb-2">Academic Validation</label>
                        @foreach($eligibility->matched_degrees ?? [] as $degree)
                            <span class="badge bg-light text-dark p-2 me-2 border"><i class="fas fa-certificate text-warning me-1"></i> {{ $degree }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="glass-card">
                    <h5 class="fw-bold mb-4">Improvement Tips</h5>
                    <div class="d-flex mb-3">
                        <div class="bg-primary text-white p-2 rounded me-3" style="height: fit-content;"><i class="fas fa-lightbulb"></i></div>
                        <p class="small mb-0">Based on your score, we recommend taking the <strong>Advanced System Design</strong> module.</p>
                    </div>
                    <div class="d-flex">
                        <div class="bg-success text-white p-2 rounded me-3" style="height: fit-content;"><i class="fas fa-book"></i></div>
                        <p class="small mb-0">Update your portfolio with your recent project to increase visibility by 20%.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-12 mt-4">
                <div class="glass-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold">Assessment History</h5>
                        <button class="btn btn-outline-primary btn-sm rounded-pill">View All</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Assessment</th>
                                    <th class="border-0 text-center">Score</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($examResults as $exam)
                                <tr>
                                    <td><strong>Exam #{{ $exam->id }}</strong></td>
                                    <td class="text-center">
    <div class="fw-bold text-primary">{{ $exam->correct ?? 0 }}/{{ $exam->total_questions ?? 0 }}</div>
</td>
<td>
    <span class="badge {{ ($exam->correct ?? 0) >= 10 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} rounded-pill px-3">
        {{ ($exam->correct ?? 0) >= 10 ? 'Success' : 'Retake Required' }}
    </span>
</td>

                                    <td class="text-secondary small">{{ $exam->created_at->format('M d, Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
