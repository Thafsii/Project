<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CDN (CORRECT WAY) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            fontFamily: {
              sans: ['Inter', 'system-ui', 'sans-serif'],
            }
          }
        }
      }
    </script>
</head>

<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 transition-colors">

    {{-- Notification --}}
    @if(session('system_notification'))
        @php $n = session('system_notification'); @endphp
        <div class="fixed top-5 right-5 px-4 py-3 rounded-xl shadow-xl z-50
            @if($n['type']=='success') bg-green-600
            @elseif($n['type']=='info') bg-blue-600
            @elseif($n['type']=='warning') bg-yellow-500
            @else bg-red-600 @endif
            text-white">
            {{ $n['message'] }}
        </div>
    @endif

    <div class="min-h-screen flex flex-col">
        <header class="bg-indigo-600 text-white px-6 py-4 shadow-md">
            <h1 class="text-xl font-black tracking-tight">Admin Panel</h1>
        </header>

        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="bg-slate-100 dark:bg-slate-900 text-center p-4 text-sm text-slate-500 dark:text-slate-400">
            &copy; {{ date('Y') }} My Application
        </footer>
    </div>

</body>
</html>
