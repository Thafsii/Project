@extends('layouts.admin')

@section('content')
{{-- Theme Script: Prevents flickering --}}
<script>
    if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
</script>

<div class="min-h-screen p-6 lg:p-10 bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 transition-colors duration-300">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <nav class="flex items-center gap-2 text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em] mb-2">
                <span>Admin</span>
                <span class="text-slate-300 dark:text-slate-700">/</span>
                <span class="text-slate-400">Settings</span>
            </nav>
            <h1 class="text-4xl font-black tracking-tighter text-slate-900 dark:text-white">
                System <span class="text-indigo-600 dark:text-indigo-400">Configuration</span>
            </h1>
        </div>

        {{-- Theme Toggle --}}
        <button id="theme-toggle" class="p-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl hover:scale-110 transition-transform">
            <span id="theme-toggle-dark-icon" class="hidden text-xl">🌙</span>
            <span id="theme-toggle-light-icon" class="hidden text-xl">☀️</span>
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1 space-y-6">
            <div class="relative group">
                <div class="absolute -inset-0.5 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-3xl blur opacity-20 group-hover:opacity-40 transition duration-1000"></div>
                <div class="relative bg-white dark:bg-slate-900 p-8 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-black text-xs uppercase tracking-widest text-slate-400">Exam Pass Mark</h2>
                        <span class="text-2xl">🎯</span>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-5xl font-black text-emerald-600 dark:text-emerald-400">{{ $passMark }}</span>
                        <span class="text-sm font-bold text-slate-400">Points Required</span>
                    </div>
                    <div class="mt-6 p-3 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-dashed border-slate-200 dark:border-slate-700">
                        <p class="text-[10px] leading-relaxed text-slate-500 dark:text-slate-400 font-medium">
                            ⚠️ This value is currently read-only. To modify the threshold, please update the System Controller.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-indigo-600 rounded-2xl p-8 text-white shadow-2xl shadow-indigo-500/20 relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="font-black text-lg mb-2">Scoring Engine</h3>
                    <p class="text-indigo-100 text-sm leading-relaxed opacity-90">
                        Adjust the point weights below to tune how the algorithm evaluates candidate resumes.
                    </p>
                </div>
                <div class="absolute -right-4 -bottom-4 text-8xl opacity-10 select-none">⚙️</div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-8">
                @csrf

                <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-50 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30 flex items-center gap-3">
                        <span class="text-xl">🛠️</span>
                        <h2 class="text-sm font-black uppercase tracking-widest text-slate-700 dark:text-slate-200">Skill Scoring Weights</h2>
                    </div>
                    <div class="p-0">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50 dark:border-slate-800">
                                    <th class="px-8 py-4">Skill Name</th>
                                    <th class="px-8 py-4 text-right">Point Allocation</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 dark:divide-slate-800">
                                @foreach($skills as $skill)
                                    <tr class="group hover:bg-indigo-50/30 dark:hover:bg-indigo-500/5 transition-colors">
                                        <td class="px-8 py-4 text-sm font-bold text-slate-700 dark:text-slate-300">{{ $skill->name }}</td>
                                        <td class="px-8 py-4 text-right">
                                            <input type="number"
                                                   name="skills[{{ $skill->id }}]"
                                                   value="{{ $skill->points }}"
                                                   class="w-24 px-4 py-2 bg-slate-100 dark:bg-slate-800 border-none rounded-xl text-center font-black text-indigo-600 dark:text-indigo-400 focus:ring-2 focus:ring-indigo-500 transition-all">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-50 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30 flex items-center gap-3">
                        <span class="text-xl">🎓</span>
                        <h2 class="text-sm font-black uppercase tracking-widest text-slate-700 dark:text-slate-200">Degree Scoring Weights</h2>
                    </div>
                    <div class="p-0">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50 dark:border-slate-800">
                                    <th class="px-8 py-4">Educational Level</th>
                                    <th class="px-8 py-4 text-right">Point Allocation</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 dark:divide-slate-800">
                                @foreach($degrees as $degree)
                                    <tr class="group hover:bg-indigo-50/30 dark:hover:bg-indigo-500/5 transition-colors">
                                        <td class="px-8 py-4 text-sm font-bold text-slate-700 dark:text-slate-300">{{ $degree->name }}</td>
                                        <td class="px-8 py-4 text-right">
                                            <input type="number"
                                                   name="degrees[{{ $degree->id }}]"
                                                   value="{{ $degree->points }}"
                                                   class="w-24 px-4 py-2 bg-slate-100 dark:bg-slate-800 border-none rounded-xl text-center font-black text-indigo-600 dark:text-indigo-400 focus:ring-2 focus:ring-indigo-500 transition-all">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4">
                    <button type="reset" class="px-6 py-3 text-xs font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                        Discard Changes
                    </button>
                    <button type="submit"
                            class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs uppercase tracking-[0.2em] rounded-2xl transition-all active:scale-95 shadow-xl shadow-indigo-500/20">
                        Save Global Settings
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    // Theme Switcher Logic
    const themeToggleBtn = document.getElementById('theme-toggle');
    const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
    const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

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
    });
</script>
@endsection