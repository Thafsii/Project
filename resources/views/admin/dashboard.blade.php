<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | SkillUp</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        // Check for saved theme or default to system preference
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .theme-transition { transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 antialiased theme-transition">

<div class="flex min-h-screen">

    <aside class="w-72 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 flex flex-col sticky top-0 h-screen transition-colors duration-300">
        <div class="p-8">
            <h2 class="text-xl font-extrabold bg-gradient-to-r from-indigo-600 to-blue-500 bg-clip-text text-transparent tracking-tight">
                SkillUp Admin
            </h2>
        </div>
        
        <nav class="flex flex-col gap-1 px-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl bg-indigo-50 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-400">
                Dashboard
            </a>
            <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 text-sm font-medium text-slate-600 dark:text-slate-400 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all">
                Users
            </a>
            <a href="{{ route('resumes.index') }}" class="flex items-center px-4 py-3 text-sm font-medium text-slate-600 dark:text-slate-400 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all">
                Resumes
            </a>
            <a href="{{ route('admin.settings') }}" class="flex items-center px-4 py-3 text-sm font-medium text-slate-600 dark:text-slate-400 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all">
                Settings
            </a>
            <a href="{{ route('admin.notifications') }}" class="flex items-center px-4 py-3 text-sm font-medium text-slate-600 dark:text-slate-400 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all">
                Notifications
            </a>
        </nav>
    </aside>

    <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
        <header class="mb-10 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">Dashboard</h1>
                <p class="text-slate-500 dark:text-slate-400 mt-1">Manage your platform statistics and users.</p>
            </div>

            <button id="theme-toggle" class="p-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-sm hover:bg-slate-50 dark:hover:bg-slate-700 transition-all">
                <svg id="theme-toggle-light-icon" class="hidden w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"></path></svg>
                <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5 text-slate-500" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
            </button>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
            <div class="bg-white dark:bg-slate-900 p-8 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all duration-300">
                <h2 class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase tracking-widest">Total Users</h2>
                <p class="text-4xl font-extrabold text-indigo-600 dark:text-indigo-400 mt-4">{{ $totalUsers ?? 0 }}</p>
            </div>
            <div class="bg-white dark:bg-slate-900 p-8 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all duration-300">
                <h2 class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase tracking-widest">Total Resumes</h2>
                <p class="text-4xl font-extrabold text-indigo-600 dark:text-indigo-400 mt-4">{{ $totalResumes ?? 0 }}</p>
            </div>
            <div class="bg-white dark:bg-slate-900 p-8 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all duration-300">
                <h2 class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase tracking-widest">Exam Pass Rate</h2>
                <div class="flex items-baseline gap-2 mt-4">
                    <p class="text-4xl font-extrabold text-indigo-600 dark:text-indigo-400">{{ $passRate ?? 0 }}%</p>
                </div>
                <div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full mt-4 overflow-hidden">
                    <div class="bg-indigo-500 h-full" style="width: {{ $passRate ?? 0 }}%"></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden transition-all duration-300">
                <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800 bg-slate-50/30 dark:bg-slate-800/20">
                    <h2 class="font-bold text-slate-800 dark:text-slate-100">Recent Users</h2>
                </div>
                <table class="w-full text-left">
                    <thead class="text-[11px] uppercase tracking-widest text-slate-400 font-bold border-b border-slate-100 dark:border-slate-800">
                        <tr>
                            <th class="px-6 py-4">Name</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Registered</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($recentUsers as $user)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-6 py-4 text-sm font-semibold text-slate-700 dark:text-slate-300">{{ $user->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400">{{ $user->email ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400">{{ optional($user->created_at)->format('d M, Y') ?? 'N/A' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-6 py-10 text-center text-slate-400">No users found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden transition-all duration-300">
                <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800 bg-slate-50/30 dark:bg-slate-800/20">
                    <h2 class="font-bold text-slate-800 dark:text-slate-100">Recent Resumes</h2>
                </div>
                <table class="w-full text-left">
                    <thead class="text-[11px] uppercase tracking-widest text-slate-400 font-bold border-b border-slate-100 dark:border-slate-800">
                        <tr>
                            <th class="px-6 py-4">Candidate</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Uploaded</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($recentResumes as $resume)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                            <td class="px-6 py-4 text-sm font-semibold text-slate-700 dark:text-slate-300">{{ $resume->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400">{{ $resume->email ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400">{{ optional($resume->created_at)->format('d M, Y') ?? 'N/A' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-6 py-10 text-center text-slate-400">No resumes found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 p-8 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all duration-300">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white mb-6">Activity (Last 7 Days)</h2>
            <div class="h-80">
                <canvas id="examChart"></canvas>
            </div>
        </div>
    </main>
</div>

@php
    $chartLabels = [];
    $chartData   = [];
    foreach ($last7DaysResults as $row) {
        $chartLabels[] = \Carbon\Carbon::parse($row->date)->format('d M');
        $chartData[]   = (int) ($row->total ?? 0);
    }
@endphp

<script>
    // Theme Toggle Logic
    const themeToggleBtn = document.getElementById('theme-toggle');
    const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
    const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

    // Show correct icon on load
    if (document.documentElement.classList.contains('dark')) {
        themeToggleLightIcon.classList.remove('hidden');
    } else {
        themeToggleDarkIcon.classList.remove('hidden');
    }

    themeToggleBtn.addEventListener('click', function() {
        themeToggleDarkIcon.classList.toggle('hidden');
        themeToggleLightIcon.classList.toggle('hidden');

        if (document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('color-theme', 'light');
        } else {
            document.documentElement.classList.add('dark');
            localStorage.setItem('color-theme', 'dark');
        }
        
        // Refresh chart colors
        if(window.myChart) {
            const isDark = document.documentElement.classList.contains('dark');
            window.myChart.options.scales.y.grid.color = isDark ? 'rgba(255, 255, 255, 0.05)' : 'rgba(0, 0, 0, 0.05)';
            window.myChart.options.scales.y.ticks.color = isDark ? '#94a3b8' : '#64748b';
            window.myChart.options.scales.x.ticks.color = isDark ? '#94a3b8' : '#64748b';
            window.myChart.update();
        }
    });

    // Chart Logic
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('examChart').getContext('2d');
        const isDark = document.documentElement.classList.contains('dark');
        
        window.myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Exams Taken',
                    data: @json($chartData),
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    borderColor: '#6366f1',
                    borderWidth: 3,
                    pointBackgroundColor: '#6366f1',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        grid: { color: isDark ? 'rgba(255, 255, 255, 0.05)' : 'rgba(0, 0, 0, 0.05)' },
                        ticks: { color: isDark ? '#94a3b8' : '#64748b' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: isDark ? '#94a3b8' : '#64748b' }
                    }
                }
            }
        });
    });
</script>
</body>
</html>