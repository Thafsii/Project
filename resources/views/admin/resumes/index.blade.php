@extends('layouts.admin')

@section('content')
{{-- Theme Script: Ensures no flickering between modes --}}
<script>
    if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
</script>

<div class="min-h-screen p-4 lg:p-10 bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 transition-colors duration-300">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <nav class="flex items-center gap-2 text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em] mb-2">
                <span>Admin</span>
                <span class="text-slate-300 dark:text-slate-700">/</span>
                <span class="text-slate-400">Resumes</span>
            </nav>
            <h1 class="text-4xl font-black tracking-tighter text-slate-900 dark:text-white">
                Application <span class="text-indigo-600 dark:text-indigo-400">Management</span>
            </h1>
        </div>

        <div class="flex items-center gap-4">
            <div class="hidden sm:flex flex-col items-end">
                <span class="text-[10px] font-bold text-slate-400 uppercase">System Status</span>
                <span class="text-xs font-bold text-emerald-500 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span> Live Database
                </span>
            </div>
            {{-- Theme Toggle Button --}}
            <button id="theme-toggle" class="p-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl hover:scale-110 transition-transform">
                <span id="theme-toggle-dark-icon" class="hidden text-xl">🌙</span>
                <span id="theme-toggle-light-icon" class="hidden text-xl">☀️</span>
            </button>
        </div>
    </div>

    {{-- Colorful Filter Panel --}}
    <div class="relative group mb-10">
        <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-3xl blur opacity-25 group-hover:opacity-40 transition duration-1000"></div>
        <div class="relative bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden">
            <form method="GET" class="flex flex-col lg:flex-row items-stretch">
                <div class="flex-1 flex items-center px-6 py-4 border-b lg:border-b-0 lg:border-r border-slate-100 dark:border-slate-800">
                    <span class="text-2xl mr-4 opacity-50">🔍</span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search candidate names, emails, or IDs..." 
                        class="w-full bg-transparent border-none focus:ring-0 text-sm font-semibold placeholder-slate-400 dark:text-white">
                </div>
                
                <div class="lg:w-72 px-6 py-4 border-b lg:border-b-0 lg:border-r border-slate-100 dark:border-slate-800 flex items-center">
                    <span class="text-lg mr-3 opacity-50">⚖️</span>
                    <select name="eligibility" class="w-full bg-transparent border-none focus:ring-0 text-sm font-bold text-slate-600 dark:text-slate-300 cursor-pointer">
                        <option value="">All Candidates</option>
                        <option value="eligible" {{ request('eligibility')=='eligible' ? 'selected' : '' }}>Eligible Only</option>
                        <option value="not_eligible" {{ request('eligibility')=='not_eligible' ? 'selected' : '' }}>Not Eligible</option>
                    </select>
                </div>

                <button type="submit" class="px-10 py-5 bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs uppercase tracking-[0.2em] transition-all active:scale-95">
                    Filter Results
                </button>
            </form>
        </div>
    </div>

    {{-- Premium Table Card --}}
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-50 dark:border-slate-800 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/30">
            <h2 class="text-sm font-black uppercase tracking-widest text-slate-400">Candidate Directory</h2>
            <span class="px-4 py-1 bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 rounded-full text-[10px] font-black uppercase">
                {{ $resumes->total() }} Profiles Found
            </span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50 dark:border-slate-800">
                        <th class="px-8 py-5">Candidate</th>
                        <th class="px-8 py-5 text-center">Score</th>
                        <th class="px-8 py-5 text-center">Eligibility</th>
                        <th class="px-8 py-5 text-right">Operations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-800">
                    @forelse($resumes as $resume)
                        <tr class="hover:bg-indigo-50/30 dark:hover:bg-indigo-500/5 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 rounded-2xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center text-white font-black text-lg shadow-lg shadow-indigo-200 dark:shadow-none">
                                        {{ strtoupper(substr($resume->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="text-base font-bold text-slate-900 dark:text-white group-hover:text-indigo-600 transition-colors">
                                            {{ $resume->user->name ?? 'User Not Found' }}
                                        </div>
                                        <div class="text-xs font-medium text-slate-400 dark:text-slate-500">
                                            {{ $resume->user->email ?? 'no-email@system.com' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-8 py-6 text-center">
                                <div class="inline-flex flex-col items-center">
                                    <span class="text-xl font-black text-slate-900 dark:text-white">{{ $resume->user->examResult->correct ?? '0' }}</span>
                                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">Points</span>
                                </div>
                            </td>

                            @php
    $score = $resume->user->examResult->correct ?? 0;
@endphp

<td class="px-8 py-6 text-center">
    @if($score > 10)
        <span class="px-4 py-2 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 rounded-xl text-[10px] font-black uppercase border border-emerald-500/20">
            ✅ Eligible
        </span>
    @else
        <span class="px-4 py-2 bg-rose-500/10 text-rose-600 dark:text-rose-400 rounded-xl text-[10px] font-black uppercase border border-rose-500/20">
            ❌ Rejected
        </span>
    @endif
</td>


                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="{{ route('resumes.pdf', $resume->id) }}" 
                                        class="px-4 py-2 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 rounded-xl text-[10px] font-black uppercase hover:bg-indigo-600 hover:text-white transition-all">
                                        View PDF
                                    </a>
                                    
                                    <form action="{{ route('resumes.destroy', $resume->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Archive record?')" 
                                            class="w-10 h-10 flex items-center justify-center bg-slate-100 dark:bg-slate-800 text-slate-400 hover:bg-rose-500 hover:text-white rounded-xl transition-all">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center opacity-40 font-bold italic">
                                No applications found in the records.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-10">
        {{ $resumes->links() }}
    </div>
</div>

<script>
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